<?php
session_start();
include 'includes/config.php'; // Use your actual DB connection file

// Check if customer is logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_SESSION['customer_id'];
    $product_id = $_POST['product_id'] ?? '';
    $rating = $_POST['rating'] ?? '';
    $comments = $_POST['comments'] ?? '';

    // Basic validation
    if (empty($product_id) || empty($rating)) {
        $_SESSION['error'] = "Please select a product and rating.";
        header("Location: index.php");
        exit();
    }

    // Prepare and execute insert query
    // Note: the `feedback` table uses `feedback_date` (DEFAULT CURRENT_TIMESTAMP)
    // so we omit the timestamp column here and let the DB set it automatically.
    $stmt = $conn->prepare("INSERT INTO feedback (customer_id, product_id, rating, comments) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $customer_id, $product_id, $rating, $comments);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Feedback submitted successfully!";
    } else {
        $_SESSION['error'] = "Failed to submit feedback. Try again.";
    }

    $stmt->close();
    header("Location: index.php");
    exit();
} else {
    // If not POST request, redirect
    header("Location: index.php");
    exit();
}
?>
