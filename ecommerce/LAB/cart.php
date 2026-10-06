<?php
session_start();
require "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
$tax_rate = 0.13; // 13% tax
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="cart-page">
<div class="page-container">
<h2>🛒 Shopping Cart</h2>

<?php if (empty($cart)): ?>
    <p>Your cart is empty.</p>
<?php else: ?>

<form method="POST" action="update_cart.php">
<table border="1" cellpadding="10" class="product-table">
<tr>
    <th>Product</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Subtotal</th>
    <th>Remove</th>
</tr>

<?php foreach ($cart as $id => $qty): 
    $stmt = $conn->prepare("SELECT name, price FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if (!$product) continue;

    $subtotal = $product['price'] * $qty;
    $total += $subtotal;
?>

<tr>
    <td><?= htmlspecialchars($product['name']) ?></td>
    <td>Rs <?= number_format($product['price'],2) ?></td>
    <td>
        <input type="number" name="quantities[<?= $id ?>]" value="<?= $qty ?>" min="1">
    </td>
    <td>Rs <?= number_format($subtotal,2) ?></td>
    <td>
        <a href="remove_item.php?id=<?= $id ?>">❌</a>
    </td>
</tr>

<?php endforeach; ?>
</table>

<div class="cart-bottom">

    <div class="cart-actions">
        <button type="submit">Update Cart</button>
        <a href="dashboard.php" class="continue-btn">⬅ Continue Shopping</a>
    </div>

    <?php 
    $tax = $total * $tax_rate;
    $grand_total = $total + $tax;
    ?>

    <div class="cart-summary">
        <h3>Order Summary</h3>
        <p>Subtotal <span>Rs <?= number_format($total,2) ?></span></p>
        <p>Tax (13%) <span>Rs <?= number_format($tax,2) ?></span></p>
        <hr>
        <h2>Total <span>Rs <?= number_format($grand_total,2) ?></span></h2>
    </div>

</div>

</form> <!-- update_cart form ends -->

<?php endif; ?>

<?php if (!empty($cart)): ?>
<form method="POST" action="esewa_payment.php">
    <input type="hidden" name="amount" value="<?= $grand_total ?>">
    <button type="submit" class="esewa-btn">💳 Pay with eSewa</button>
</form>
<?php endif; ?>      
</div>
</body>
</html>