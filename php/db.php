<?php
$host = "localhost";   // XAMPP server
$user = "root";        // default username
$pass = "";            // default password (khali rehta hai XAMPP me)
$db   = "xpenzo_db";   // tumhara database naam

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
