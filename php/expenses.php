<?php
session_start();
require __DIR__ . '/db.php'; // adjust path if needed

// 🧠 User login check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.html");
    exit();
}

$userId = (int)$_SESSION['user_id'];

// 🗑 Delete expense
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = (int)$_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM expenses WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $deleteId, $userId);
    $stmt->execute();
}

// ✏️ Edit expense (update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
    $editId = (int)$_POST['edit_id'];
    $desc = trim($_POST['description']);
    $amount = (float)$_POST['amount'];
    $paidBy = trim($_POST['paid_by']);

    $stmt = $conn->prepare("UPDATE expenses SET description=?, amount=?, paid_by=? WHERE id=? AND user_id=?");
    $stmt->bind_param("sdsii", $desc, $amount, $paidBy, $editId, $userId);
    $stmt->execute();
}

// 🧾 Fetch personal expenses
$personalExpenses = $conn->query("
    SELECT id, description, amount, paid_by, created_at 
    FROM expenses 
    WHERE user_id = $userId AND group_id IS NULL 
    ORDER BY created_at DESC
");

// 👥 Fetch group expenses
$groupExpenses = $conn->query("
    SELECT e.id, e.description, e.amount, e.paid_by, g.name AS group_name, e.created_at
    FROM expenses e
    JOIN groups g ON e.group_id = g.id
    WHERE e.user_id = $userId
    ORDER BY e.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Expenses - Xpenzo</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>         body {
            margin: 0;
            font-family: "Poppins", sans-serif;
            background: #f8f9fa;
        }

        .dashboard { display: flex; height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 220px;
            background: #2e8b57;
            color: #fff;
            padding: 20px;
        }
        .sidebar h2 { margin-bottom: 20px; }
        .sidebar a {
            display: block;
            padding: 10px;
            color: #fff;
            text-decoration: none;
            margin-bottom: 8px;
            border-radius: 6px;
        }
        .sidebar a:hover { background: #246b44; }

        /* Main */
        .main {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        /* Form */
        form input {
            padding: 10px;
            margin-right: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        form button {
            padding: 10px 16px;
            background: #2e8b57;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }
        form button:hover { background: #246b44; }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }
        th {
            background: #f0fdf4;
            color: #2e8b57;
        }
        tr:hover { background: #f9f9f9; }

        .back-link {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #2e8b57;
            font-weight: 600;
        }</style>
    
</head>
<body>
<div class="dashboard">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Xpenzo</h2>
        <a href="../dashboard.php">🏠 Dashboard</a>
        <a href="groups.php">👥 Groups</a>
        <a href="expenses.php" class="active">💸 All Expenses</a>
        <a href="incomes.php">💰 All Incomes</a>
        <a href="settle.php">⚖️ Settle Up</a>
    </div>

    <!-- Main Content -->
    <div class="main">
        <h2>💸 All Expenses</h2>

        <!-- Personal Expenses -->
        <div class="card">
            <h3>My Personal Expenses</h3>
            <ul class="expenses">
                <?php if($personalExpenses && $personalExpenses->num_rows>0): ?>
                    <?php while($e = $personalExpenses->fetch_assoc()): ?>
                        <li>
                            <div>
                                <strong><?= htmlspecialchars($e['description']); ?></strong><br>
                                <small>Paid by: <?= htmlspecialchars($e['paid_by']); ?> | Date: <?= $e['created_at']; ?></small>
                            </div>
                            <div>
                                <div class="amount">₹<?= number_format($e['amount'],2); ?></div>
                                <div class="actions">
                                    <button class="edit-btn" onclick="editExpense('<?= $e['id'] ?>','<?= htmlspecialchars($e['description']) ?>','<?= $e['amount'] ?>','<?= htmlspecialchars($e['paid_by']) ?>')">✏️ Edit</button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this expense?');">
                                        <input type="hidden" name="delete_id" value="<?= $e['id']; ?>">
                                        <button type="submit" class="delete-btn">🗑 Delete</button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <li>No personal expenses yet.</li>
                <?php endif; ?>
            </ul>
        </div>

        <!-- Group Expenses -->
        <div class="card">
            <h3>Group Expenses</h3>
            <ul class="expenses">
                <?php if($groupExpenses && $groupExpenses->num_rows>0): ?>
                    <?php while($g = $groupExpenses->fetch_assoc()): ?>
                        <li>
                            <div>
                                <strong><?= htmlspecialchars($g['description']); ?></strong><br>
                                <small>Group: <?= htmlspecialchars($g['group_name']); ?> | Paid by: <?= htmlspecialchars($g['paid_by']); ?> | Date: <?= $g['created_at']; ?></small>
                            </div>
                            <div>
                                <div class="amount">₹<?= number_format($g['amount'],2); ?></div>
                                <div class="actions">
                                    <button class="edit-btn" onclick="editExpense('<?= $g['id'] ?>','<?= htmlspecialchars($g['description']) ?>','<?= $g['amount'] ?>','<?= htmlspecialchars($g['paid_by']) ?>')">✏️ Edit</button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this expense?');">
                                        <input type="hidden" name="delete_id" value="<?= $g['id']; ?>">
                                        <button type="submit" class="delete-btn">🗑 Delete</button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <li>No group expenses yet.</li>
                <?php endif; ?>
            </ul>
        </div>

        <!-- Hidden Edit Form -->
        <div id="editFormBox" class="card" style="display:none;">
            <h3>Edit Expense</h3>
            <form method="POST" class="edit-form">
                <input type="hidden" id="edit_id" name="edit_id">
                <input type="text" id="edit_desc" name="description" placeholder="Description" required>
                <input type="number" id="edit_amount" name="amount" placeholder="Amount" step="0.01" required>
                <input type="text" id="edit_paidBy" name="paid_by" placeholder="Paid by" required>
                <button type="submit">💾 Save</button>
                <button type="button" onclick="cancelEdit()">Cancel</button>
            </form>
        </div>
    </div>
</div>

    <script src="./assets/js/expenses.js"></script>

</body>
</html>