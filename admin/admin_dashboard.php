<?php
session_start();
require __DIR__ . '/../php/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Xpenzo</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body { font-family:"Poppins", sans-serif; margin:0; background:#f8f9fa; }
    header { background:#2e8b57; color:#fff; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
    header h1 { margin:0; }
    header .profile { display:flex; align-items:center; gap:15px; font-size:14px; }
    header .profile span { font-weight:600; }
    header button { background:#fff; color:#2e8b57; border:none; padding:8px 15px; border-radius:6px; cursor:pointer; }
    header button:hover { background:#ddd; }
    .container { padding:20px; }
    h2 { margin-top:30px; color:#2e8b57; }
    table { width:100%; border-collapse:collapse; background:#fff; margin-top:15px; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.05); }
    th, td { padding:12px; border-bottom:1px solid #eee; text-align:left; }
    th { background:#2e8b57; color:#fff; }
    tr:hover { background:#f1f1f1; }
    .btn { padding:6px 12px; border-radius:5px; text-decoration:none; color:#fff; font-size:13px; }
    .edit { background:#007bff; }
    .delete { background:#dc3545; }
  </style>
</head>
<body>

<header>
  <h1>Xpenzo Admin Panel</h1>
  <div class="profile">
    <span>
      👤 <?= htmlspecialchars($_SESSION['admin_name']); ?>
      <?php if (!empty($_SESSION['admin_email'])): ?>
        (<?= htmlspecialchars($_SESSION['admin_email']); ?>)
      <?php endif; ?>
    </span>
    <form action="admin_logout.php" method="POST" style="display:inline;">
      <a href="./admin/admin_logout.php"><button type="submit">Logout</button></a>
    </form>
  </div>
</header>


<div class="container">

  <!-- USERS -->
  <h2>👥 Users</h2>
  <table>
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Action</th></tr>
    <?php
    $users = $conn->query("SELECT * FROM users");
    while($u = $users->fetch_assoc()):
    ?>
    <tr>
      <td><?= $u['id']; ?></td>
      <td><?= htmlspecialchars($u['name']); ?></td>
      <td><?= htmlspecialchars($u['email']); ?></td>
      <td>
        <a class="btn edit" href="manage_users.php?edit=<?= $u['id']; ?>">Edit</a>
        <a class="btn delete" href="manage_users.php?delete=<?= $u['id']; ?>" onclick="return confirm('Delete user?')">Delete</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>

  <!-- GROUPS -->
  <h2>👥 Groups</h2>
  <table>
    <tr><th>ID</th><th>Name</th><th>Created By</th><th>Action</th></tr>
    <?php
    $groups = $conn->query("SELECT g.*, u.name AS owner FROM groups g LEFT JOIN users u ON g.created_by=u.id");
    while($g = $groups->fetch_assoc()):
    ?>
    <tr>
      <td><?= $g['id']; ?></td>
      <td><?= htmlspecialchars($g['name']); ?></td>
      <td><?= htmlspecialchars($g['owner']); ?></td>
      <td>
        <a class="btn edit" href="manage_groups.php?edit=<?= $g['id']; ?>">Edit</a>
        <a class="btn delete" href="manage_groups.php?delete=<?= $g['id']; ?>" onclick="return confirm('Delete group?')">Delete</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>

  <!-- EXPENSES -->
  <h2>💸 Expenses</h2>
  <table>
    <tr><th>ID</th><th>Description</th><th>Amount</th><th>Paid By</th><th>Group</th><th>Action</th></tr>
    <?php
    $expenses = $conn->query("SELECT e.*, g.name AS gname FROM expenses e LEFT JOIN groups g ON e.group_id=g.id");
    while($e = $expenses->fetch_assoc()):
    ?>
    <tr>
      <td><?= $e['id']; ?></td>
      <td><?= htmlspecialchars($e['description']); ?></td>
      <td>₹<?= number_format($e['amount'],2); ?></td>
      <td><?= htmlspecialchars($e['paid_by']); ?></td>
      <td><?= $e['gname'] ?: 'Personal'; ?></td>
      <td>
        <a class="btn edit" href="manage_expenses.php?edit=<?= $e['id']; ?>">Edit</a>
        <a class="btn delete" href="manage_expenses.php?delete=<?= $e['id']; ?>" onclick="return confirm('Delete expense?')">Delete</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>

</div>
</body>
</html>
