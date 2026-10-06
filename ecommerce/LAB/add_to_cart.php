<?php
session_start();
require "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$product_id = $_POST['product_id'];
$quantity   = $_POST['quantity'];

/* Initialize cart if not exists */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* If product already in cart → increase quantity */
if (isset($_SESSION['cart'][$product_id])) {
    $_SESSION['cart'][$product_id] += $quantity;
} else {
    $_SESSION['cart'][$product_id] = $quantity;
}

header("Location: cart.php");
exit;
?>