<?php
session_start();

// Unset all admin-related session variables (match names set in process_login.php)
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);
unset($_SESSION['admin_logged_in']);

// Destroy the session completely
session_destroy();

// Redirect to the unified public login page (admin login was removed)
header("Location: ../public/login.php");
exit();
?>
