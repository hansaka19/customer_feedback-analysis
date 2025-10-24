<?php
session_start();
require_once '../config.php';

if(!isset($_SESSION['admin_username'])){
    header('Location: ../public/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$feedback_id = isset($_POST['feedback_id']) ? (int)$_POST['feedback_id'] : 0;
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

if ($feedback_id <= 0) {
    $_SESSION['error'] = 'Invalid feedback id.';
    header('Location: dashboard.php');
    exit;
}

$stmt = $conn->prepare('DELETE FROM feedback WHERE feedback_id = ? LIMIT 1');
$stmt->bind_param('i', $feedback_id);
if ($stmt->execute()) {
    $_SESSION['success'] = 'Feedback deleted.';
} else {
    $_SESSION['error'] = 'Failed to delete feedback.';
}
$stmt->close();

// Redirect back to product reviews if provided
if ($product_id > 0) {
    header('Location: product_reviews.php?product_id=' . $product_id);
} else {
    header('Location: dashboard.php');
}
exit;
?>
