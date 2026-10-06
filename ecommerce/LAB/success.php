<?php
session_start();

// clear cart after success
unset($_SESSION['cart']);
?>

<div class="payment-box success">
    <h2>✅ Payment Successful</h2>
</div>
<a href="dashboard.php">Go Back</a>