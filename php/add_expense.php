<?php
session_start();
require __DIR__ . '/db.php'; // db connection

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.html");
    exit();
}

$userId = (int)$_SESSION['user_id'];

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $groupId    = !empty($_POST['group_id']) ? (int)$_POST['group_id'] : NULL;
    $desc       = trim($_POST['description']);
    $amount     = (float)$_POST['amount'];
    $paidBy     = trim($_POST['paid_by']);

    if ($groupId === NULL) {
        // Insert personal expense (no group_id)
        $stmt = $conn->prepare("
            INSERT INTO expenses (user_id, description, amount, paid_by) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("isds", $userId, $desc, $amount, $paidBy);
    } else {
        // Insert group expense
        $stmt = $conn->prepare("
            INSERT INTO expenses (user_id, group_id, description, amount, paid_by) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("iisss", $userId, $groupId, $desc, $amount, $paidBy);
    }

    if ($stmt->execute()) {
        header("Location: ../php/expenses.php");
        exit();
    } else {
        die("❌ Error adding expense: " . $stmt->error);
    }
}

// Fetch groups for dropdown (for the form)
$groups = $conn->query("SELECT id, name FROM groups WHERE created_by = $userId");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Expense - Xpenzo</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body { font-family: "Poppins", sans-serif; background:#f9f9f9; }
    .container { max-width:600px; margin:40px auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.08);}
    .container h2 { margin-top:0; text-align:center; }
    form label { font-weight:600; display:block; margin:10px 0 5px; }
    form input, form select, form button {
      width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:6px;
    }
    form button { background:#2e8b57; color:#fff; border:none; cursor:pointer;}
    form button:hover { background:#246b44; }
  </style>
</head>
<body>
<div class="container">
  <h2>➕ Add New Expense</h2>
  <form method="POST">
    <label>Select Group (optional)</label>
    <select name="group_id">
      <option value="">-- Personal Expense --</option>
      <?php while($g = $groups->fetch_assoc()): ?>
        <option value="<?= $g['id']; ?>"><?= htmlspecialchars($g['name']); ?></option>
      <?php endwhile; ?>
    </select>

    <label>Description</label>
    <input type="text" name="description" placeholder="e.g. Dinner at Cafe" required>

    <label>Amount (₹)</label>
    <input type="number" step="0.01" name="amount" placeholder="Amount ₹" required>

    <label>Paid By</label>
    <input type="text" name="paid_by" placeholder="Name who paid" required>

    <button type="submit">Add Expense</button>
  </form>
</div>
</body>
</html>
