<?php
session_start();
require_once "../config.php";

// Check if admin is logged in
if(!isset($_SESSION['admin_username'])) {
    // Redirect to the unified public login
    header("Location: ../public/login.php");
    exit;
}

// Handle deletion
if(isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    // Use the correct table name `products`
    $conn->query("DELETE FROM products WHERE product_id = $delete_id");
    header("Location: products.php");
    exit;
}

// Fetch all products
$productQuery = "SELECT * FROM products ORDER BY product_id DESC";
$productResult = $conn->query($productQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Product Management</h1>
        <a href="dashboard.php">Dashboard</a> | 
        <a href="logout.php">Logout</a>
    </header>

    <main>
        <section>
            <h2>Products</h2>
            <a href="add_product.php">Add New Product</a>
            <table border="1" cellpadding="10">
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
                <?php if($productResult->num_rows > 0): ?>
                    <?php while($row = $productResult->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['product_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['description']); ?></td>
                            <td><?php echo number_format($row['price'], 2); ?></td>
                            <td>
                                <a href="edit_product.php?id=<?php echo $row['product_id']; ?>">Edit</a> | 
                                <a href="products.php?delete_id=<?php echo $row['product_id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No products available.</td>
                    </tr>
                <?php endif; ?>
            </table>
        </section>
    </main>
</body>
</html>
