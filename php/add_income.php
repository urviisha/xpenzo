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
    $source     = trim($_POST['source']);
    $amount     = (float)$_POST['amount'];
    $receivedBy = trim($_POST['received_by']);
    $date       = $_POST['date'];

    if (!empty($source) && $amount > 0 && !empty($receivedBy) && !empty($date)) {
        $stmt = $conn->prepare("
            INSERT INTO incomes (user_id, source, amount, received_by, income_date)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("isdss", $userId, $source, $amount, $receivedBy, $date);

        if ($stmt->execute()) {
            header("Location: ../php/incomes.php"); // redirect to list page (you can create this)
            exit();
        } else {
            die("❌ Error adding income: " . $stmt->error);
        }
    } else {
        $error = "⚠️ Please fill in all fields correctly.";
    }
}
$groups = $conn->query("SELECT id, name FROM groups WHERE created_by = $userId");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Income - Xpenzo</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body { font-family: "Poppins", sans-serif; background:#f9f9f9; }
    .container { max-width:600px; margin:40px auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.08);}
    .container h2 { margin-top:0; text-align:center; }
    form label { font-weight:600; display:block; margin:10px 0 5px; }
    form input, form button {
      width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:6px;
    }
    form button { background:#2e8b57; color:#fff; border:none; cursor:pointer;}
    form button:hover { background:#246b44; }
    .error { text-align:center; color:#d9534f; margin-bottom:10px; font-weight:500; }
  </style>
</head>
<body>
<div class="container">
  <h2>💰 Add New Income</h2>
  <?php if (!empty($error)): ?>
    <p class="error"><?= htmlspecialchars($error); ?></p>
  <?php endif; ?>
  <form method="POST">
    <label>Income Source</label>
    <input type="text" name="source" placeholder="e.g. Salary, Freelance Project" required>

    <label>Amount (₹)</label>
    <input type="number" step="0.01" name="amount" placeholder="Enter amount ₹" required>

    <label>Received By</label>
    <input type="text" name="received_by" placeholder="e.g. Bank Transfer, Cash" required>

    <label>Date</label>
    <input type="date" name="date" required>

    <button type="submit">Add Income</button>
  </form>
</div>
</body>
</html>
