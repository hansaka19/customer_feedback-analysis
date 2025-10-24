<?php
session_start();
require_once "../config.php";

// Check if admin is logged in
if (!isset($_SESSION['admin_username'])) {
    // Redirect to unified public login
    header("Location: ../public/login.php");
    exit;
}

// Get product ID from query string
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$product_id = intval($_GET['id']);
$message = "";

// Fetch existing product details
$result = $conn->query("SELECT * FROM products WHERE product_id = $product_id");
if ($result->num_rows == 0) {
    header("Location: products.php");
    exit;
}
$product = $result->fetch_assoc();

// Handle form submission
if (isset($_POST['submit'])) {
    $product_name = $conn->real_escape_string($_POST['product_name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);

    if (!empty($product_name) && !empty($description) && $price >= 0) {
        $updateQuery = "UPDATE products 
                        SET product_name='$product_name', description='$description', price='$price' 
                        WHERE product_id=$product_id";
        if ($conn->query($updateQuery)) {
            $message = "Product updated successfully!";
            // Refresh product info
            $result = $conn->query("SELECT * FROM products WHERE product_id = $product_id");
            $product = $result->fetch_assoc();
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
    <title>Edit Product - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Edit Product</h1>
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
            <input type="text" id="product_name" name="product_name" value="<?php echo htmlspecialchars($product['product_name']); ?>" required><br><br>

            <label for="description">Description:</label><br>
            <textarea id="description" name="description" rows="4" required><?php echo htmlspecialchars($product['description']); ?></textarea><br><br>

            <label for="price">Price:</label><br>
            <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo $product['price']; ?>" required><br><br>

            <input type="submit" name="submit" value="Update Product">
        </form>
    </main>
</body>
</html>

