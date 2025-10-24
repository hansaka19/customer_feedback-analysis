<?php
session_start();
require_once "../config.php";

// Check if admin is logged in
if(!isset($_SESSION['admin_username'])) {
    header("Location: ../public/login.php");
    exit;
}

// Build filters from GET params
$category = isset($_GET['category']) ? $_GET['category'] : '';
$min_rating = isset($_GET['min_rating']) ? (float)$_GET['min_rating'] : 0;
$rating_op = isset($_GET['rating_op']) ? $_GET['rating_op'] : 'gte'; // 'gte' or 'lt'
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Prepare base query: left join so products w/o feedback still show
$sql = "SELECT p.product_id, p.product_name, p.category, p.price,
               COUNT(f.feedback_id) AS total_feedback,
               IFNULL(ROUND(AVG(f.rating),2), 0) AS avg_rating
        FROM products p
        LEFT JOIN feedback f ON f.product_id = p.product_id";

// Where clauses for filters
$conditions = [];
if (!empty($category)) {
    $conditions[] = "p.category = '" . $conn->real_escape_string($category) . "'";
}
// Date range filter applies to feedback timestamp (feedback_date)
if (!empty($start_date)) {
    $sd = $conn->real_escape_string($start_date);
    $conditions[] = "f.feedback_date >= '" . $sd . " 00:00:00'";
}
if (!empty($end_date)) {
    $ed = $conn->real_escape_string($end_date);
    $conditions[] = "f.feedback_date <= '" . $ed . " 23:59:59'";
}

// product name search
if (!empty($search)) {
    $s = $conn->real_escape_string($search);
    $conditions[] = "p.product_name LIKE '%" . $s . "%'";
}

if (!empty($conditions)) {
    // ON clause already included in the JOIN above; only append WHERE conditions here
    $sql .= " WHERE " . implode(' AND ', $conditions);
}

$sql .= " GROUP BY p.product_id";

// Having filter for minimum/maximum average rating
if ($min_rating > 0) {
    if ($rating_op === 'lt') {
        $sql .= " HAVING avg_rating < " . floatval($min_rating);
    } else {
        $sql .= " HAVING avg_rating >= " . floatval($min_rating);
    }
}

// Default sort by avg_rating desc then total_feedback desc
$sql .= " ORDER BY avg_rating DESC, total_feedback DESC";

$result = $conn->query($sql);

// Fetch categories for filter dropdown
$catsRs = $conn->query("SELECT DISTINCT category FROM products ORDER BY category ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Customer Feedback</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Welcome, <?php echo $_SESSION['admin_username']; ?>!</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </header>

    <main>
        <h2>Product Feedback Analytics</h2>

        <?php
        // Flash messages
        if (!empty($_SESSION['success'])) {
            echo '<div class="msg success">' . htmlspecialchars($_SESSION['success']) . '</div>';
            unset($_SESSION['success']);
        }
        if (!empty($_SESSION['error'])) {
            echo '<div class="msg error">' . htmlspecialchars($_SESSION['error']) . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <!-- Filters UI -->
        <section class="filters" style="margin-bottom:18px;">
            <form method="GET" action="dashboard.php" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                <label>Category:
                    <select name="category">
                        <option value="">All</option>
                        <?php if($catsRs && $catsRs->num_rows>0) { $catsRs->data_seek(0); }
                        while($c = $catsRs->fetch_assoc()): ?>
                            <option value="<?php echo htmlspecialchars($c['category']); ?>" <?php echo ($category===$c['category'])? 'selected':'';?>><?php echo htmlspecialchars($c['category']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </label>

                <label>Search:
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Product name">
                </label>

                <label>Rating filter:
                    <select name="rating_op">
                        <option value="gte" <?php echo ($rating_op==='gte')? 'selected':'';?>>Average ≥</option>
                        <option value="lt" <?php echo ($rating_op==='lt')? 'selected':'';?>>Average &lt;</option>
                    </select>
                </label>

                <label>
                    <input type="number" step="0.1" min="0" max="5" name="min_rating" value="<?php echo ($min_rating>0)?htmlspecialchars($min_rating):''; ?>" placeholder="e.g. 3.0">
                </label>

                <label>From: <input type="date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>"></label>
                <label>To: <input type="date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>"></label>

                <button type="submit" class="btn-primary">Apply</button>
                <a href="dashboard.php" class="logout-btn">Reset</a>
            </form>
        </section>

        <table border="1" cellpadding="10">
            <tr>
                <th>Product Name</th>
                <th>Total Feedback</th>
                <th>Average Rating</th>
            </tr>
            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <a href="product_reviews.php?product_id=<?php echo (int)$row['product_id']; ?>"><?php echo htmlspecialchars($row['product_name']); ?></a>
                            <br>
                            <a href="product_reviews.php?product_id=<?php echo (int)$row['product_id']; ?>" class="btn-primary" style="display:inline-block;margin-top:6px;padding:6px 10px;">View Reviews</a>
                        </td>
                        <td><?php echo (int)$row['total_feedback']; ?></td>
                        <td><?php echo number_format((float)$row['avg_rating'], 2); ?>/5.00</td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3">No feedback yet.</td>
                </tr>
            <?php endif; ?>
        </table>
    </main>
</body>
</html>
