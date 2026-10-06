<?php
session_start();
require "db.php";

/* 🔐 Auth check */
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit;
}

/* 📦 Fetch products */
$result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ===== DASHBOARD CONTAINER ===== -->
<div class="page-container">

    <!-- Header -->
    <header class="dashboard-header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h1>
        <p>Manage and explore your products</p>
    </header>

    <!-- Actions -->
    <nav class="dashboard-actions">

        <a href="add_product.php">➕ Add Product</a>
        <a href="search.php">🔍 Search Products</a>
        <a href="logout.php" class="logout-btn">🚪 Logout</a>
        <a href="cart.php">🛒 View Cart</a>
    </nav>

    <!-- Products Section -->
    <section class="products-section">
        <h2>📦 Your Products</h2>

        <?php if ($result->num_rows > 0): ?>
            <div class="product-grid">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <a href="product.php?id=<?php echo $row['id']; ?>" class="product-card" >
                        <h3 class="product-name"><?php echo htmlspecialchars($row['name']); ?></h3>
                        <span class="product-category">
                            <?php echo htmlspecialchars($row['category']); ?>
                        </span>
                        <p class="product-desc">
                            <strong>Description:</strong>
                            <?php echo substr(htmlspecialchars($row['description']), 0, 80); ?>...
                        </p>
                    </a>

                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="empty-state">No products yet. Click <b>Add Product</b> to get started 🚀</p>
        <?php endif; ?>
    </section>

</div>

</body>
</html>
