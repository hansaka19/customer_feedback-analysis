<?php
session_start();
require_once "../config.php";

// Check if admin is logged in
if (!isset($_SESSION['admin_username'])) {
    // Redirect to unified public login
    header("Location: ../public/login.php");
    exit;
}

$message = "";

// Handle form submission
if (isset($_POST['submit'])) {
    $product_name = $conn->real_escape_string($_POST['product_name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);

    if (!empty($product_name) && !empty($description) && $price >= 0) {
        // Use correct table name `products`
        $insertQuery = "INSERT INTO products (product_name, description, price) VALUES ('$product_name', '$description', '$price')";
        if ($conn->query($insertQuery)) {
            $message = "Product added successfully!";
        } else {
            $message = "Error: " . $conn->error;
        }
    } else {
        $message = "Please fill in all fields correctly.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Add New Product</h1>
        <a href="products.php">Back to Products</a> |
        <a href="dashboard.php">Dashboard</a> |
        <a href="logout.php">Logout</a>
    </header>

    <main>
        <?php if($message != ""): ?>
            <p><?php echo $message; ?></p>
        <?php endif; ?>

        <form action="" method="POST">
            <label for="product_name">Product Name:</label><br>
            <input type="text" id="product_name" name="product_name" required><br><br>

            <label for="description">Description:</label><br>
            <textarea id="description" name="description" rows="4" required></textarea><br><br>

            <label for="price">Price:</label><br>
            <input type="number" id="price" name="price" step="0.01" min="0" required><br><br>

            <input type="submit" name="submit" value="Add Product">
        </form>
    </main>
</body>
</html>
