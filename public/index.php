<?php
session_start();
include 'includes/config.php';

// Redirect if not logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all products
$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");

// Array of product images
$productImages = [
    "product1.jpg",
    "product2.jpg",
    "product3.jpg",
    "product4.jpg",
    "product5.jpg"
];
$imageIndex = 0; // To loop through images
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Feedback System</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <header class="navbar">
    <div class="logo">Customer Feedback System</div>
    <nav>
      <a href="index.php">Home</a>
      <a href="view_feedback.php">My Feedback</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>

  <section class="container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['customer_name']); ?>!</h2>
    <p>Rate your purchased fashion items below</p>

    <div class="products-grid">
      <?php while ($row = $products->fetch_assoc()) { ?>
        <div class="product-card">
          <!-- Use images from array -->
    <img src="assets/images/<?php echo $productImages[$imageIndex % count($productImages)]; ?>" 
      alt="<?php echo htmlspecialchars($row['product_name']); ?>"
      width="200" height="200" loading="lazy">
          
          <h3><?php echo htmlspecialchars($row['product_name']); ?></h3>
          <p><?php echo htmlspecialchars($row['description']); ?></p>
          <p class="price">LKR <?php echo number_format($row['price'], 2); ?></p>

          <form action="submit_feedback.php" method="POST" class="feedback-form">
            <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
            
            <label for="rating">Rating (1–5):</label>
            <select name="rating" required>
              <option value="">Select</option>
              <option>1</option>
              <option>2</option>
              <option>3</option>
              <option>4</option>
              <option>5</option>
            </select>

            <label for="comments">Comments:</label>
            <textarea name="comments" placeholder="Write your review..." required></textarea>

            <button type="submit" name="submit_feedback">Submit Feedback</button>
          </form>
        </div>
        <?php $imageIndex++; // Move to next image ?>
      <?php } ?>
    </div>
  </section>

  <footer>
    <p>© <?php echo date('Y'); ?> Customer Feedback System | All rights reserved</p>
  </footer>

</body>
</html>
