<?php
session_start();
require "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit;
}

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "Invalid product.";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    echo "Product not found.";
    exit;
}
?>


<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($product['name']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="product-page">


<div class="page-container">
    <h1 class="product-name"><?= htmlspecialchars($product['name']) ?></h1>
    <span class="badge"><?= htmlspecialchars($product['category']) ?></span><br><br>
    <p class="product-desc"><strong>Description: </strong><?= nl2br(htmlspecialchars($product['description'])) ?></p>
    <?php
$stmt = $conn->prepare(
    "SELECT AVG(rating) as avg_rating, COUNT(*) as total
     FROM reviews WHERE product_id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();

$avg = !is_null($res['avg_rating']) ? round($res['avg_rating'], 1) : 0;
$total = $res['total'];
?>

<h3>
⭐ Average Rating: <?= $avg ? $avg : 0 ?> / 5 
(<?= $total ?> reviews)
</h3>
    <h3>⭐ Add Review</h3>

<form class="review-form" method="POST" action="add_review.php">
    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

    <label>Rating:</label>
    <select name="rating" required>
        <option value="">Select Rating</option>
        <option value="5">⭐⭐⭐⭐⭐ (5)</option>
        <option value="4">⭐⭐⭐⭐ (4)</option>
        <option value="3">⭐⭐⭐ (3)</option>
        <option value="2">⭐⭐ (2)</option>
        <option value="1">⭐ (1)</option>
    </select>

    <textarea name="comment" placeholder="Write your review..." required></textarea>

    <button type="submit">Submit Review</button>
</form>
<h3>📝 Reviews</h3>

<?php
$stmt = $conn->prepare(
    "SELECT r.rating, r.comment, r.created_at, u.username
     FROM reviews r
     JOIN users u ON r.user_id = u.id
     WHERE r.product_id = ?
     ORDER BY r.created_at DESC"
);

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0):
    while ($row = $result->fetch_assoc()):
?>

<div class="review-box">
    <strong><?= htmlspecialchars($row['username']) ?></strong>
    <div class="review-stars">
        <?= str_repeat("⭐", $row['rating']) ?>
    </div>
    <p class="review-comment"><?= htmlspecialchars($row['comment']) ?></p>
    <small class="review-date"><?= $row['created_at'] ?></small>
</div>

<?php endwhile; else: ?>
    <p>No reviews yet.</p>
<?php endif; ?>
<form method="POST" action="add_to_cart.php">
    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
    <input type="number" name="quantity" value="1" min="1" required>
    <button type="submit">🛒 Add to Cart</button>
</form>
    <a class="back-link" href="dashboard.php">⬅ Back to Dashboard</a>
</div>

</body>
</html>
