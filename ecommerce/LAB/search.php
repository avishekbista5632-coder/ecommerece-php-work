<?php
require "db.php";
$results = null;

if (isset($_GET['q'])) {
    $q = "%" . $_GET['q'] . "%";
    $stmt = $conn->prepare(
        "SELECT * FROM products WHERE name LIKE ? OR category LIKE ?"
    );
    $stmt->bind_param("ss", $q, $q);
    $stmt->execute();
    $results = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="center">
<div class="container">
    <h2>🔍 Search Products</h2>

    <form method="GET">
        <input type="text" name="q" placeholder="Search by name or category..." required>
        <button type="submit">Search</button>
    </form>

    <div class="search-results">
        <?php if ($results && $results->num_rows > 0): ?>
            <div class="product-grid">
                <?php while ($row = $results->fetch_assoc()): ?>
                    <a href="product.php?id=<?= $row['id'] ?>" class="product-card">
                        <h3 class="product-name"><?= htmlspecialchars($row['name']) ?></h3>
                        <span class="product-category"><?= htmlspecialchars($row['category']) ?></span>
                        <p class="product-desc"><strong>Description: </strong><?= substr(htmlspecialchars($row['description']), 0, 80) ?>...</p>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php elseif(isset($_GET['q'])): ?>
            <p class="empty-state">❌ Product does not exist</p>
        <?php endif; ?>
    </div>
</div>
</div>

</body>
</html>
