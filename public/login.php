<?php
session_start();
include 'includes/config.php';

// Redirect if already logged in
if (isset($_SESSION['customer_id'])) {
    header("Location: index.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);

  if (empty($email) || empty($password)) {
    $message = "Please enter both email and password.";
  } else {
    // 1) Try admins first (admins.username stores admin email in seed)
    $adminStmt = $conn->prepare("SELECT * FROM admins WHERE username = ? LIMIT 1");
    $adminStmt->bind_param('s', $email);
    $adminStmt->execute();
    $adminRes = $adminStmt->get_result();

    if ($adminRes && $adminRes->num_rows === 1) {
      $adminRow = $adminRes->fetch_assoc();
      $stored = $adminRow['password'];

      // Support both password_hash() and legacy SHA-256 stored via SQL seed
      $isAdminPass = false;
      if (password_needs_rehash($stored, PASSWORD_DEFAULT) === false) {
        // If stored looks like a PHP password_hash value, use password_verify
        if (password_verify($password, $stored)) {
          $isAdminPass = true;
        }
      }
      // Fallback: check SHA-256 match (legacy)
      if (!$isAdminPass && hash('sha256', $password) === $stored) {
        $isAdminPass = true;
      }

      if ($isAdminPass) {
        // Admin authenticated
        $_SESSION['admin_id'] = $adminRow['admin_id'];
        $_SESSION['admin_username'] = $adminRow['username'];
        $_SESSION['admin_logged_in'] = true;
        header('Location: ../admin/dashboard.php');
        exit();
      } else {
        $message = "Invalid credentials.";
      }
    } else {
      // 2) Not an admin, try customers
      $stmt = $conn->prepare("SELECT * FROM customers WHERE email=? LIMIT 1");
      $stmt->bind_param("s", $email);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
          // Set session for customer
          $_SESSION['customer_id'] = $row['customer_id'];
          $_SESSION['customer_name'] = $row['name'];
          $_SESSION['customer_email'] = $row['email'];

          header("Location: index.php");
          exit();
        } else {
          $message = "Invalid credentials.";
        }
      } else {
        $message = "No account found with that email.";
      }
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Login | Customer Feedback System</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <header class="navbar">
    <div class="logo">Customer Feedback System</div>
    <nav>
      <a href="login.php" class="active">Login</a>
      <a href="register.php">Register</a>
    </nav>
  </header>

  <section class="form-container">
    <h2>Customer Login</h2>
    <?php if ($message) echo "<p class='msg'>$message</p>"; ?>

    <form method="POST" action="">
      <label>Email Address:</label>
      <input type="email" name="email" placeholder="Enter your email" required>

      <label>Password:</label>
      <input type="password" name="password" placeholder="Enter your password" required>

  <button type="submit" class="btn-primary">Login</button>
    </form>

    <p>Don’t have an account? <a href="register.php">Register here</a></p>
  </section>

</body>
</html>
