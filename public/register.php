<?php
session_start();
include 'includes/config.php';

// Redirect to home if already logged in
if (isset($_SESSION['customer_id'])) {
    header("Location: index.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $contact = trim($_POST['contact']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm_password']);

    // Validation
    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        $message = "Please fill all required fields!";
    } elseif ($password !== $confirm) {
        $message = "Passwords do not match!";
    } else {
        // Check if email exists
        $check = $conn->prepare("SELECT * FROM customers WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "Email already registered!";
        } else {
            // Insert customer
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO customers (name, email, contact, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $contact, $hashed);

            if ($stmt->execute()) {
                $message = "Registration successful! Please <a href='login.php'>login</a>.";
            } else {
                $message = "Registration failed. Try again.";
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
  <title>Customer Registration | Customer Feedback System</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <header class="navbar">
    <div class="logo">Customer Feedback System</div>
    <nav>
      <a href="login.php">Login</a>
      <a href="register.php" class="active">Register</a>
    </nav>
  </header>

  <section class="form-container">
    <h2>Customer Registration</h2>
    <?php if ($message) echo "<p class='msg'>$message</p>"; ?>

    <form method="POST" action="">
      <label>Full Name:</label>
      <input type="text" name="name" placeholder="Enter your name" required>

      <label>Email Address:</label>
      <input type="email" name="email" placeholder="Enter your email" required>

      <label>Contact Number:</label>
      <input type="text" name="contact" placeholder="e.g. 0771234567">

      <label>Password:</label>
      <input type="password" name="password" placeholder="Create password" required>

      <label>Confirm Password:</label>
      <input type="password" name="confirm_password" placeholder="Confirm password" required>

      <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
  </section>

</body>
</html>
