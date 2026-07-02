<?php
session_start();
require __DIR__ . '/../php/db.php';

// REGISTER ADMIN
if (isset($_POST['register'])) {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO admins (name,email,password) VALUES (?,?,?)");
    $stmt->bind_param("sss", $name, $email, $pass);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Admin Registered Successfully. Please login now.'); window.location.href='admin.php';</script>";
        exit();
    } else {
        echo "<script>alert('❌ Registration Failed: ".$stmt->error."');</script>";
    }
}

// LOGIN ADMIN
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password FROM admins WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $name, $hash);

    if ($stmt->num_rows > 0) {
        $stmt->fetch();
        if (password_verify($pass, $hash)) {
            $_SESSION['admin_id']   = $id;
            $_SESSION['admin_name'] = $name;
            $_SESSION['admin_email']= $email;
            header("Location: admin_dashboard.php");
            exit();
        } else {
            echo "<script>alert('❌ Wrong Password');</script>";
        }
    } else {
        echo "<script>alert('❌ No Admin Found with this Email');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login - Xpenzo</title>
  <style>
    body { font-family:"Poppins",sans-serif; background:#f0f2f5; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
    .box { background:#fff; padding:25px; border-radius:10px; width:360px; box-shadow:0 4px 12px rgba(0,0,0,0.15); }
    h2 { color:#2e8b57; text-align:center; margin-bottom:20px; }
    input { width:100%; padding:10px; margin-bottom:12px; border:1px solid #ccc; border-radius:6px; }
    button { width:100%; padding:10px; border:none; border-radius:6px; background:#2e8b57; color:#fff; font-weight:bold; cursor:pointer; }
    button:hover { background:#246b44; }
    .toggle { margin-top:15px; text-align:center; color:#2e8b57; cursor:pointer; font-size:14px; }
    .toggle:hover { text-decoration:underline; }
  </style>
</head>
<body>
<div class="box">
  <h2> Admin Panel</h2>

  <!-- LOGIN FORM -->
  <form method="POST" id="loginForm">
    <input type="email" name="email" placeholder="Admin Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
  </form>

  <!-- REGISTER FORM -->
  <form method="POST" id="registerForm" style="display:none;">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Admin Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="register">Register</button>
  </form>

  <div class="toggle" onclick="toggleForms()">New Admin? Register here</div>
</div>

<script>
function toggleForms(){
  const login = document.getElementById('loginForm');
  const reg   = document.getElementById('registerForm');
  const toggle = document.querySelector('.toggle');

  if(login.style.display === "none"){
    login.style.display = "block";
    reg.style.display   = "none";
    toggle.innerText = "New Admin? Register here";
  } else {
    login.style.display = "none";
    reg.style.display   = "block";
    toggle.innerText = "Already Registered? Login here";
  }
}
</script>
</body>
</html>
