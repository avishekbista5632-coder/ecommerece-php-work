<?php
$conn = new mysqli("localhost", "root", "", "UserSystemDB");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
