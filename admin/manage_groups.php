<?php
ob_start();
session_start();
require __DIR__ . '/../php/db.php';

// ===================== DELETE GROUP =====================
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM groups WHERE id=$id");
    header("Location: /xpenzo-project/admin/manage_groups.php");
    exit();
}

// ===================== FETCH GROUPS =====================
$groups = $conn->query("SELECT * FROM groups");

// ===================== EDIT MODE =====================
$editGroup = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $editGroup = $conn->query("SELECT * FROM groups WHERE id=$id")->fetch_assoc();
}

// ===================== UPDATE GROUP =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id   = (int)$_POST['id'];
    $name = $_POST['name'];

    $stmt = $conn->prepare("UPDATE groups SET name=? WHERE id=?");
    $stmt->bind_param("si", $name, $id);
    $stmt->execute();

    header("Location: /xpenzo-project/admin/manage_groups.php");
    exit();
}

// ===================== ADD GROUP =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = $_POST['name'];
    $created_by = 1; // default admin user id

    $stmt = $conn->prepare("INSERT INTO groups (name, created_by) VALUES (?, ?)");
    $stmt->bind_param("si", $name, $created_by);
    $stmt->execute();

    header("Location: /xpenzo-project/admin/manage_groups.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Groups - Admin</title>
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

<h2>👥 Manage Groups</h2>

<!-- Groups List -->
<table>
  <tr>
    <th>ID</th>
    <th>Group Name</th>
    <th>Actions</th>
  </tr>
  <?php while($g = $groups->fetch_assoc()): ?>
    <tr>
      <td><?= $g['id'] ?></td>
      <td><?= htmlspecialchars($g['name']) ?></td>
      <td>
        <a href="/xpenzo-project/admin/manage_groups.php?edit=<?= $g['id'] ?>" class="edit">✏️ Edit</a>
        <a href="/xpenzo-project/admin/manage_groups.php?delete=<?= $g['id'] ?>" class="delete" onclick="return confirm('Delete this group?')">🗑️ Delete</a>
      </td>
    </tr>
  <?php endwhile; ?>
</table>

<!-- Edit Group Form -->
<?php if ($editGroup): ?>
  <h3>✏️ Edit Group</h3>
  <form method="POST">
    <input type="hidden" name="id" value="<?= $editGroup['id'] ?>">
    <input type="text" name="name" value="<?= htmlspecialchars($editGroup['name']) ?>" required>
    <button type="submit" name="update">Update Group</button>
  </form>
<?php endif; ?>

<!-- Add Group Form -->
<h3>➕ Add New Group</h3>
<form method="POST">
  <input type="text" name="name" placeholder="Group Name" required>
  <button type="submit" name="add">Add Group</button>
</form>

</body>
</html>
