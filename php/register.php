<?php
session_start();
require 'db.php';

$name     = $_POST['name'] ?? '';
$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm'] ?? '';

// Password match check
if ($password !== $confirm) {
    die("❌ Passwords do not match!");
}

// Password hash for security
$hash = password_hash($password, PASSWORD_DEFAULT);


// Prepare insert query
$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $hash);

if ($stmt->execute()) {
    // Save session
    $_SESSION['user_id'] = $stmt->insert_id;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;

    // Redirect to dashboard
    header("Location: ../login.html");
    exit;
} else {
    echo "❌ Error: " . $stmt->error;
}
?>
