<?php
session_start();
require "db.php";

/* 🔐 Auth check */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category    = trim($_POST['category'] ?? '');

    if ($name === '' || $description === '') {
        $error = "Name and description are required.";
    } else {
        $price = floatval($_POST['price']);

        $userId = $_SESSION['user_id'];

        $stmt = $conn->prepare(
            "INSERT INTO products (user_id, name, description, category, price)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param("isssd", $userId, $name, $description, $category, $price);
        $stmt->execute();

        $newProductId = $stmt->insert_id;

        $stmt->close();
        $conn->close();

        header("Location: product.php?id=" . $newProductId);
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="center">
        <div class="container">
            <h2>➕ Add New Product</h2>

            <form method="POST">
                <input type="text" name="name" placeholder="Product Name" required>
                <textarea name="description" placeholder="Product Description" required></textarea>
                <input type="text" name="category" placeholder="Category" required>
                <input type="number" name="price" step="0.01" placeholder="Product Price" required>
                <button type="submit">Save Product</button>
            </form>

            <p><a href="dashboard.php">← Back to Dashboard</a></p>
        </div>
    </div>
</body>
</html>
