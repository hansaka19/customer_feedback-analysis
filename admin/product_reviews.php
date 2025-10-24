<?php
session_start();
require_once __DIR__ . '/../config.php';

// Require admin session
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: ../public/login.php');
    exit;
}

$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
if ($product_id <= 0) {
    echo 'Invalid product ID.';
    exit;
}

// Fetch product info
$pstmt = $conn->prepare('SELECT product_name, category, price FROM products WHERE product_id = ? LIMIT 1');
$pstmt->bind_param('i', $product_id);
$pstmt->execute();
$pinfoRs = $pstmt->get_result();
if ($pinfoRs->num_rows === 0) {
    echo 'Product not found.';
    exit;
}
$pinfo = $pinfoRs->fetch_assoc();
$pstmt->close();

// Fetch reviews with customer info
$stmt = $conn->prepare(
    'SELECT f.feedback_id, f.customer_id, f.rating, f.comments, f.feedback_date, c.name AS customer_name, c.email
     FROM feedback f
     LEFT JOIN customers c ON c.customer_id = f.customer_id
     WHERE f.product_id = ?
     ORDER BY f.feedback_date DESC'
);
$stmt->bind_param('i', $product_id);
$stmt->execute();
$reviews = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Product Reviews - <?php echo htmlspecialchars($pinfo['product_name']); ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .low-rating { background: rgba(255,200,200,0.6); }
        .review-actions { display:flex; gap:8px; }
        .msg { padding:10px;border-radius:6px;margin-bottom:12px; }
        .msg.success{background:#e6ffef;border:1px solid #b8f0c7}
        .msg.error{background:#ffecec;border:1px solid #f2c3c3}
        table { width:100%; border-collapse: collapse; }
        table th, table td { padding:8px; border-bottom:1px solid #eaeaea; vertical-align:top; }
        .btn-primary{ display:inline-block; padding:6px 10px; background:#3b82f6; color:#fff; text-decoration:none; border-radius:4px; border:none; cursor:pointer }
    </style>
</head>
<body>
    <header>
        <h1>Reviews for: <?php echo htmlspecialchars($pinfo['product_name']); ?></h1>
        <p>Category: <?php echo htmlspecialchars($pinfo['category']); ?> | Price: LKR <?php echo number_format($pinfo['price'],2); ?></p>
        <a href="dashboard.php" class="logout-btn">Back to dashboard</a>
    </header>

    <main>
        <?php if (!empty($_SESSION['success'])): ?>
            <div class="msg success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (!empty($_SESSION['error'])): ?>
            <div class="msg error"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <?php if ($reviews && $reviews->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Rating</th>
                        <th>Comments</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($r = $reviews->fetch_assoc()): ?>
                    <tr class="<?php echo ((int)$r['rating'] <= 2) ? 'low-rating' : ''; ?>">
                        <td><?php echo (int)$r['rating']; ?></td>
                        <td><?php echo nl2br(htmlspecialchars($r['comments'])); ?></td>
                        <td>
                            <?php echo htmlspecialchars($r['customer_name']); ?><br>
                            <?php if (!empty($r['email'])): ?>
                                <a href="mailto:<?php echo htmlspecialchars($r['email']); ?>?subject=<?php echo rawurlencode('Regarding your review for ' . $pinfo['product_name']); ?>"><?php echo htmlspecialchars($r['email']); ?></a>
                            <?php else: ?>
                                <small>(no email)</small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($r['feedback_date']); ?></td>
                        <td>
                            <div class="review-actions">
                                <form action="delete_feedback.php" method="post" onsubmit="return confirm('Delete this feedback?');">
                                    <input type="hidden" name="feedback_id" value="<?php echo $r['feedback_id']; ?>">
                                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                    <button type="submit" class="btn-primary">Delete</button>
                                </form>

                                <?php if (!empty($r['email'])): ?>
                                    <a class="btn-primary" href="mailto:<?php echo htmlspecialchars($r['email']); ?>?subject=<?php echo rawurlencode("We'd like to follow up on your review"); ?>&body=<?php echo rawurlencode('Hi ' . ($r['customer_name'] ?? '') . ',\r\n\r\nWe saw your review for ' . $pinfo['product_name'] . ' and would like to follow up...'); ?>">Contact</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No reviews for this product yet.</p>
        <?php endif; ?>
    </main>
</body>
</html>
