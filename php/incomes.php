<?php
session_start();
require __DIR__ . '/db.php'; // db connection

// ✅ Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.html");
    exit();
}

$userId = (int)$_SESSION['user_id'];

// 🗑 Delete income
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = (int)$_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM incomes WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $deleteId, $userId);
    $stmt->execute();
}

// ✏️ Edit income (update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
    $editId = (int)$_POST['edit_id'];
    $source = trim($_POST['source']);
    $amount = (float)$_POST['amount'];
    $receivedBy = trim($_POST['received_by']);
    $date = $_POST['income_date'];

    $stmt = $conn->prepare("UPDATE incomes SET source=?, amount=?, received_by=?, income_date=? WHERE id=? AND user_id=?");
    $stmt->bind_param("sdssii", $source, $amount, $receivedBy, $date, $editId, $userId);
    $stmt->execute();
}

// 🧾 Fetch all incomes
$incomes = $conn->query("
    SELECT id, source, amount, received_by, income_date, created_at
    FROM incomes
    WHERE user_id = $userId
    ORDER BY income_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Incomes - Xpenzo</title>
<style>        body {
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
        }
    </style>
</head>
<body>
<div class="dashboard">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Xpenzo</h2>
        <a href="../dashboard.php">🏠 Dashboard</a>
        <a href="groups.php">👥 Groups</a>
        <a href="expenses.php">💸 All Expenses</a>
        <a href="incomes.php" class="active">💰 All Incomes</a>
        <a href="settle.php">⚖️ Settle Up</a>
    </div>

    <!-- Main Content -->
    <div class="main">
        <h2>💰 All Incomes</h2>

        <div class="card">
            <h3>My Incomes</h3>
            <ul class="incomes">
                <?php if($incomes && $incomes->num_rows > 0): ?>
                    <?php while($i = $incomes->fetch_assoc()): ?>
                        <li>
                            <div>
                                <strong><?= htmlspecialchars($i['source']); ?></strong><br>
                                <small>Received By: <?= htmlspecialchars($i['received_by']); ?> | Date: <?= htmlspecialchars($i['income_date']); ?></small>
                            </div>
                            <div>
                                <div class="amount">₹<?= number_format($i['amount'],2); ?></div>
                                <div class="actions">
                                    <button class="edit-btn" onclick="editIncome('<?= $i['id'] ?>','<?= htmlspecialchars($i['source']) ?>','<?= $i['amount'] ?>','<?= htmlspecialchars($i['received_by']) ?>','<?= $i['income_date'] ?>')">✏️ Edit</button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this income?');">
                                        <input type="hidden" name="delete_id" value="<?= $i['id']; ?>">
                                        <button type="submit" class="delete-btn">🗑 Delete</button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <li>No incomes recorded yet.</li>
                <?php endif; ?>
            </ul>
        </div>

        <!-- Hidden Edit Form -->
        <div id="editFormBox" class="card" style="display:none;">
            <h3>Edit Income</h3>
            <form method="POST" class="edit-form">
                <input type="hidden" id="edit_id" name="edit_id">
                <input type="text" id="edit_source" name="source" placeholder="Source" required>
                <input type="number" id="edit_amount" name="amount" placeholder="Amount" step="0.01" required>
                <input type="text" id="edit_received_by" name="received_by" placeholder="Received By" required>
                <input type="date" id="edit_date" name="income_date" required>
                <button type="submit">💾 Save</button>
                <button type="button" onclick="cancelEdit()">Cancel</button>
            </form>
        </div>
    </div>
</div>

<script src="./accets/js/income.js"></script>
</body>
</html>
