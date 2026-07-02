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
    <link rel="stylesheet" href="./assets/css/style.css">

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
