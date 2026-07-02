<?php
session_start();
require __DIR__ . '/../php/db.php';  // db.php ka sahi path

// ===================== DELETE =====================
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: /xpenzo-project/admin/manage_users.php");
    exit();
}

// ===================== FETCH USERS =====================
$users = $conn->query("SELECT * FROM users");

// ===================== EDIT MODE =====================
$editUser = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $editUser = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
}

// ===================== UPDATE USER =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id    = (int)$_POST['id'];
    $name  = $_POST['name'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $email, $id);
    $stmt->execute();

    header("Location: /xpenzo-project/admin/manage_users.php");
    exit();
}

// ===================== ADD NEW USER =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $password);
    $stmt->execute();

    header("Location: /xpenzo-project/admin/manage_users.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Users - Admin</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f9f9f9; margin:20px; }
    h2 { color:#2e8b57; }
    table { width:100%; border-collapse:collapse; margin-top:20px; background:#fff; }
    table, th, td { border:1px solid #ddd; }
    th, td { padding:10px; text-align:left; }
    a { text-decoration:none; margin:0 5px; }
    .edit { color:blue; }
    .delete { color:red; }
    form { background:#fff; padding:15px; margin-top:20px; border-radius:6px; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
    input, button { padding:10px; margin:5px 0; width:100%; }
    button { background:#2e8b57; color:#fff; border:none; cursor:pointer; }
    button:hover { background:#246b44; }
  </style>
</head>
<body>

<h2>👥 Manage Users</h2>

<!-- Users List -->
<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Actions</th>
  </tr>
  <?php while($u = $users->fetch_assoc()): ?>
    <tr>
      <td><?= $u['id'] ?></td>
      <td><?= htmlspecialchars($u['name']) ?></td>
      <td><?= htmlspecialchars($u['email']) ?></td>
      <td>

      <a href="/xpenzo-project/admin/manage_users.php?edit=<?= $u['id'] ?>" class="edit">✏️ Edit</a>
      <a href="/xpenzo-project/admin/manage_users.php?delete=<?= $u['id'] ?>" class="delete" onclick="return confirm('Delete this user?')">🗑️ Delete</a>

      </td>
    </tr>
  <?php endwhile; ?>
</table>

<!-- Edit User Form -->
<?php if ($editUser): ?>
  <h3>✏️ Edit User</h3>
  <form method="POST">
    <input type="hidden" name="id" value="<?= $editUser['id'] ?>">
    <input type="text" name="name" value="<?= htmlspecialchars($editUser['name']) ?>" required>
    <input type="email" name="email" value="<?= htmlspecialchars($editUser['email']) ?>" required>
    <button type="submit" name="update">Update User</button>
  </form>
<?php endif; ?>

<!-- Add New User Form -->
<h3>➕ Add New User</h3>
<form method="POST">
  <input type="text" name="name" placeholder="Full Name" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <button type="submit" name="add">Add User</button>
</form>

</body>
</html>
