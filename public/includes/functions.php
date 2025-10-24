<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if customer is logged in
 */
function isCustomerLoggedIn() {
    return isset($_SESSION['customer_id']);
}

/**
 * Check if admin is logged in
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

/**
 * Redirect to a given page
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Sanitize input data
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Display flash messages (success/error)
 */
function displayFlash() {
    if (isset($_SESSION['success'])) {
        echo '<div class="flash success">' . sanitize($_SESSION['success']) . '</div>';
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        echo '<div class="flash error">' . sanitize($_SESSION['error']) . '</div>';
        unset($_SESSION['error']);
    }
}

/**
 * Example function: Get all products from DB
 */
function getProducts($conn) {
    $result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
    $products = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    return $products;
}
?>
