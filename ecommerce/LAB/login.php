<?php
session_start();
require "db.php";

/* Ensure form is submitted */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit;
}

$username = trim($_POST['username']);
$password = trim($_POST['password']);

/* Prepare query */
$stmt = $conn->prepare(
    "SELECT id, username, password FROM users WHERE username = ?"
);

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

/* Check user */
if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        /* ✅ Store session data */
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];

        header("Location: dashboard.php");
        exit;

    } else {
        echo "❌ Invalid password.";
    }

} else {
    echo "❌ User not found.";
}

$stmt->close();
$conn->close();
?>
