<?php
session_start();
require "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$product_id = $_POST['product_id'];
$rating     = $_POST['rating'];
$comment    = trim($_POST['comment']);
$user_id    = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "INSERT INTO reviews (product_id, user_id, rating, comment)
     VALUES (?, ?, ?, ?)"
);

$stmt->bind_param("iiis", $product_id, $user_id, $rating, $comment);
$stmt->execute();

header("Location: product.php?id=" . $product_id);
exit;
?>