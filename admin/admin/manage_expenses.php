<?php
ob_start();
session_start();
require __DIR__ . '/../php/db.php';

// ===================== DELETE EXPENSE =====================
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM expenses WHERE id=$id");
    header("Location: /xpenzo-project/admin/manage_expenses.php");
    exit();
}

// ===================== FETCH EXPENSES =====================
$expenses = $conn->query("SELECT e.*, g.name AS group_name, u.name AS user_name 
                          FROM expenses e 
                          LEFT JOIN groups g ON e.group_id = g.id
                          LEFT JOIN users u ON e.user_id = u.id");

// ===================== EDIT MODE =====================
$editExpense = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $editExpense = $conn->query("SELECT * FROM expenses WHERE id=$id")->fetch_assoc();
}

// ===================== UPDATE EXPENSE =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id       = (int)$_POST['id'];
    $desc     = $_POST['description'];
    $amount   = $_POST['amount'];
    $paid_by  = $_POST['paid_by'];

    $stmt = $conn->prepare("UPDATE expenses SET description=?, amount=?, paid_by=? WHERE id=?");
    $stmt->bind_param("sdsi", $desc, $amount, $paid_by, $id);
    $stmt->execute();

    header("Location: /xpenzo-project/admin/manage_expenses.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Expenses - Admin</title>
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

<h2>💸 Manage Expenses</h2>

<!-- Expenses List -->
<table>
  <tr>
    <th>ID</th>
    <th>Description</th>
    <th>Amount</th>
    <th>Paid By</th>
    <th>User</th>
    <th>Group</th>
    <th>Actions</th>
  </tr>
  <?php while($e = $expenses->fetch_assoc()): ?>
    <tr>
      <td><?= $e['id'] ?></td>
      <td><?= htmlspecialchars($e['description']) ?></td>
      <td><?= $e['amount'] ?></td>
      <td><?= htmlspecialchars($e['paid_by']) ?></td>
      <td><?= htmlspecialchars($e['user_name']) ?></td>
      <td><?= htmlspecialchars($e['group_name']) ?></td>
      <td>
        <a href="/xpenzo-project/admin/manage_expenses.php?edit=<?= $e['id'] ?>" class="edit">✏️ Edit</a>
        <a href="/xpenzo-project/admin/manage_expenses.php?delete=<?= $e['id'] ?>" class="delete" onclick="return confirm('Delete expense?')">🗑️ Delete</a>
      </td>
    </tr>
  <?php endwhile; ?>
</table>

<!-- Edit Expense Form -->
<?php if ($editExpense): ?>
  <h3>✏️ Edit Expense</h3>
  <form method="POST">
    <input type="hidden" name="id" value="<?= $editExpense['id'] ?>">
    <input type="text" name="description" value="<?= htmlspecialchars($editExpense['description']) ?>" required>
    <input type="number" step="0.01" name="amount" value="<?= $editExpense['amount'] ?>" required>
    <input type="text" name="paid_by" value="<?= htmlspecialchars($editExpense['paid_by']) ?>" required>
    <button type="submit" name="update">Update Expense</button>
  </form>
<?php endif; ?>

</body>
</html>
