<?php
session_start();
include 'includes/config.php';

// Require customer to be logged in
if (!isset($_SESSION['customer_id'])) {
    header('Location: login.php');
    exit();
}

$customer_id = (int)$_SESSION['customer_id'];

// Fetch customer's feedback with product info
$stmt = $conn->prepare(
    'SELECT f.feedback_id, f.product_id, f.rating, f.comments, f.feedback_date, p.product_name
     FROM feedback f
     LEFT JOIN products p ON p.product_id = f.product_id
     WHERE f.customer_id = ?
     ORDER BY f.feedback_date DESC'
);
$stmt->bind_param('i', $customer_id);
$stmt->execute();
$res = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>My Feedback</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    table { width:100%; border-collapse:collapse; }
    th, td { padding:8px; border-bottom:1px solid #eee; }
  </style>
</head>
<body>
  <header class="navbar">
    <div class="logo">Customer Feedback System</div>
    <nav>
      <a href="index.php">Home</a>
      <a href="view_feedback.php" class="active">My Feedback</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>

  <section class="container">
    <h2>My Feedback</h2>

    <?php if ($res && $res->num_rows > 0): ?>
      <table>
        <thead>
          <tr><th>Product</th><th>Rating</th><th>Comments</th><th>Date</th></tr>
        </thead>
        <tbody>
          <?php while ($r = $res->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($r['product_name'] ?? 'Unknown Product'); ?></td>
              <td><?php echo (int)$r['rating']; ?>/5</td>
              <td><?php echo nl2br(htmlspecialchars($r['comments'])); ?></td>
              <td><?php echo htmlspecialchars($r['feedback_date']); ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>You haven't submitted any feedback yet.</p>
    <?php endif; ?>
  </section>
</body>
</html>
