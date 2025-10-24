<?php
// Database configuration
$host = "localhost";       // Usually localhost
$username = "root";        // Your MySQL username
$password = "";            // Your MySQL password
$database = "customer_feedback_db"; // Database name

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set charset to avoid encoding issues
$conn->set_charset("utf8");

// You can now include this file in other PHP scripts using:
// include 'config.php';
?>
