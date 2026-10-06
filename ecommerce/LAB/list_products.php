<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

/* Fetch only logged-in user's products */
$stmt = $conn->prepare(
    "SELECT id, name, category, description 
     FROM products 
     WHERE user_id = ? 
     ORDER BY created_at DESC"
);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>📦 My Products</h2>

<table class="product-table">
    <tr>
        <th>Name</th>
        <th>Category</th>
        <th>Description</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr class="clickable-row"
                onclick="window.location='product.php?id=<?php echo $row['id']; ?>'">
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['category']); ?></td>
                <td>
                    <?php echo substr(htmlspecialchars($row['description']), 0, 60); ?>...
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="3" style="text-align:center;">No products found</td>
        </tr>
    <?php endif; ?>
</table>

<p>
    <a href="dashboard.php">← Back to Dashboard</a>
</p>

</body>
</html>
