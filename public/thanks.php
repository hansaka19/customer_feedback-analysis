<?php
session_start();

// Check if user came from a feedback submission
if (!isset($_SESSION['feedback_submitted'])) {
    header("Location: index.php");
    exit();
}

// Clear the feedback flag so refreshing doesn't repeat
unset($_SESSION['feedback_submitted']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thank You!</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Thank You for Your Feedback!</h2>
    <p>We appreciate your time and input. Your feedback helps us improve our products and services.</p>
    <a href="index.php">Submit Another Feedback</a> | 
    <a href="logout.php">Logout</a>
</body>
</html>
