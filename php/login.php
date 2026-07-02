<?php
session_start();
require 'db.php';

$email = $_POST['email'] ?? '';
$pass  = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($id, $name, $email_db, $hash);

if ($stmt->num_rows > 0) {
    $stmt->fetch();
    if (password_verify($pass, $hash)) {
        $_SESSION['user_id'] = $id;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email_db;

        header("Location: ../dashboard.php");
        exit();
    } else {
        echo "❌ Invalid password!";
    }
} else {
    echo "❌ No account found!";
}
