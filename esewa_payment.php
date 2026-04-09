<?php
session_start();

if (!isset($_POST['amount']) || $_POST['amount'] <= 0) {
    die("Invalid payment amount");
}

$amount = $_POST['amount'];
$tax_amount = 0;
$total_amount = number_format((float)$amount, 2, '.', '');
$transaction_uuid = uniqid();
$product_code = "EPAYTEST";

$message = "total_amount={$total_amount},transaction_uuid={$transaction_uuid},product_code={$product_code}";
$secret = "8gBm/:&EnhH.1/q";

$hash = hash_hmac('sha256', $message, $secret, true);
$signature = base64_encode($hash);
?>

<form id="esewaForm" action="https://rc-epay.esewa.com.np/api/epay/main/v2/form" method="POST">
    <input type="hidden" name="amount" value="<?= $amount ?>">
    <input type="hidden" name="tax_amount" value="<?= $tax_amount ?>">
    <input type="hidden" name="total_amount" value="<?= $total_amount ?>">
    <input type="hidden" name="transaction_uuid" value="<?= $transaction_uuid ?>">
    <input type="hidden" name="product_code" value="<?= $product_code ?>">
    <input type="hidden" name="product_service_charge" value="0">
    <input type="hidden" name="product_delivery_charge" value="0">

    <input type="hidden" name="success_url" value="http://localhost/LAB1/success.php">
    <input type="hidden" name="failure_url" value="http://localhost/LAB1/failure.php">

    <input type="hidden" name="signed_field_names" value="total_amount,transaction_uuid,product_code">
    <input type="hidden" name="signature" value="<?= $signature ?>">

</form>

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("esewaForm").submit();
});
</script>
