<?php
session_start();
require 'db.php';

// If user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.html");
    exit();
}

$userId = $_SESSION['user_id'];

// ➕ Add Settlement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_settlement'])) {
    $friendEmail = trim($_POST['friend_email']);
    $amount = $_POST['amount'];

    if (!empty($friendEmail) && $amount > 0) {
        $stmt = $conn->prepare("INSERT INTO settlements (user_id, friend_email, amount) VALUES (?, ?, ?)");
        $stmt->bind_param("isd", $userId, $friendEmail, $amount);
        $stmt->execute();
        header("Location: settle.php");
        exit();
    }
}

// ✏️ Edit Settlement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_id'])) {
    $editId = $_POST['edit_id'];
    $friendEmail = trim($_POST['friend_email']);
    $amount = $_POST['amount'];

    if (!empty($friendEmail) && $amount > 0) {
        $stmt = $conn->prepare("UPDATE settlements SET friend_email=?, amount=? WHERE id=? AND user_id=?");
        $stmt->bind_param("sdii", $friendEmail, $amount, $editId, $userId);
        $stmt->execute();
        header("Location: settle.php");
        exit();
    }
}

// 🗑 Delete Settlement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_id'])) {
    $deleteId = $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM settlements WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $deleteId, $userId);
    $stmt->execute();
    header("Location: settle.php");
    exit();
}

// Fetch all settlements
$stmt = $conn->prepare("SELECT id, friend_email, amount, created_at FROM settlements WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$settlements = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settle Up - Xpenzo</title>
    <style>
        body {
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
    <div class="sidebar">
        <h2>Xpenzo</h2>
        <a href="../dashboard.php">🏠 Dashboard</a>
        <a href="groups.php">👥 Groups</a>
        <a href="expenses.php">💸 Expenses</a>
        <a href="incomes.php">💰 All Incomes</a>
        <a href="settle.php" class="active">⚖️ Settle Up</a>
    </div>

    <div class="main">
        <div class="topbar" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;">
            <h2>⚖️ Settle Up</h2>
            <form action="logout.php" method="POST">
                <button type="submit">Logout</button>
            </form>
        </div>

        <!-- Add Settlement -->
        <div class="card">
            <h3>➕ Record a New Settlement</h3>
            <form method="POST">
                <input type="hidden" name="add_settlement" value="1">
                <input type="email" name="friend_email" placeholder="Friend's Email" required>
                <input type="number" step="0.01" name="amount" placeholder="Amount" required>
                <button type="submit">✔ Save</button>
            </form>
        </div>

        <!-- Edit Settlement -->
        <div class="card" id="editBox">
            <h3>✏️ Edit Settlement</h3>
            <form method="POST">
                <input type="hidden" id="edit_id" name="edit_id">
                <input type="email" id="edit_email" name="friend_email" required>
                <input type="number" step="0.01" id="edit_amount" name="amount" required>
                <button type="submit">💾 Update</button>
                <button type="button" onclick="cancelEdit()">Cancel</button>
            </form>
        </div>

        <!-- Settlements Table -->
        <div class="card">
            <h3>🧾 Past Settlements</h3>
            <table>
                <tr>
                    <th>Friend</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
                <?php if($settlements->num_rows > 0): ?>
                    <?php while($s = $settlements->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['friend_email']); ?></td>
                            <td>₹<?= number_format($s['amount'],2); ?></td>
                            <td><?= $s['created_at']; ?></td>
                            <td class="action-buttons">
                                <button class="edit-btn" onclick="editSettlement('<?= $s['id'] ?>','<?= htmlspecialchars($s['friend_email']); ?>','<?= $s['amount']; ?>')">✏️ Edit</button>
                                <form method="POST" onsubmit="return confirm('Are you sure to delete this record?');">
                                    <input type="hidden" name="delete_id" value="<?= $s['id']; ?>">
                                    <button type="submit" class="delete-btn">🗑 Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4">No settlements yet.</td></tr>
                <?php endif; ?>
            </table>
        </div>

        <a href="../dashboard.php" class="back-link">⬅ Back to Dashboard</a>
    </div>
</div>

<script src="./assets/js/settle.js"></script>

</body>
</html>