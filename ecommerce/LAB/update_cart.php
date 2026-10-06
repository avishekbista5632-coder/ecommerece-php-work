<?php
session_start();

if (isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        $_SESSION['cart'][$id] = max(1, (int)$qty);
    }
}

header("Location: cart.php");
exit;
?>