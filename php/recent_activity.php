<?php
session_start();
require 'db.php';

// Agar user login nahi hai to redirect
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$userId = $_SESSION['user_id'];

// ✅ Fetch last 10 expenses
$expenses = $conn->query("
    SELECT e.description, e.amount, g.name AS group_name, e.created_at
    FROM expenses e
    JOIN groups g ON e.group_id = g.id
    WHERE e.user_id = $userId
    ORDER BY e.created_at DESC
    LIMIT 5
");

// ✅ Fetch last 5 groups created
$groups = $conn->query("
    SELECT name, created_at 
    FROM groups 
    WHERE created_by = $userId
    ORDER BY created_at DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Recent Activity - Xpenzo</title>
    <link rel="stylesheet" href="./assets/css/style.css">
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: #f4f8fb;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        h2 {
            color: #2a7f62;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2rem;
        }

        .activity-container {
            max-width: 900px;
            margin: auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .card {
            background: #fff;
            border-radius: 15px;
            padding: 20px 25px;
            box-shadow: 0 8px 18px rgba(0,0,0,0.08);
            transition: transform 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            margin-top: 0;
            color: #444;
            font-size: 1.3rem;
            margin-bottom: 15px;
            border-bottom: 2px solid #eaeaea;
            padding-bottom: 8px;
        }

        ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        li {
            background: #f9fdfb;
            border-left: 5px solid #2a7f62;
            margin-bottom: 12px;
            padding: 12px 15px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        li strong {
            color: #222;
        }

        .amount {
            font-weight: bold;
            color: #ff5722;
        }

        .date {
            font-size: 0.85em;
            color: #777;
            margin-top: 5px;
        }

        /* Empty state */
        .empty {
            text-align: center;
            color: #888;
            font-style: italic;
        }
    </style>
</head>
<body>

    <h2>⚡ Recent Activity</h2>

    <div class="activity-container">

        <!-- Recent Expenses -->
        <div class="card">
            <h3>💸 Latest Expenses</h3>
            <ul>
                <?php if ($expenses->num_rows > 0): ?>
                    <?php while($e = $expenses->fetch_assoc()): ?>
                        <li>
                            <strong><?php echo htmlspecialchars($e['description']); ?></strong> 
                            (₹<span class="amount"><?php echo $e['amount']; ?></span>)
                            in <b><?php echo htmlspecialchars($e['group_name']); ?></b>
                            <div class="date">📅 <?php echo $e['created_at']; ?></div>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="empty">No expenses added yet.</p>
                <?php endif; ?>
            </ul>
        </div>

        <!-- Recent Groups -->
        <div class="card">
            <h3>👥 Latest Groups</h3>
            <ul>
                <?php if ($groups->num_rows > 0): ?>
                    <?php while($g = $groups->fetch_assoc()): ?>
                        <li>
                            Group <b><?php echo htmlspecialchars($g['name']); ?></b>
                            <div class="date">📅 <?php echo $g['created_at']; ?></div>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="empty">No groups created yet.</p>
                <?php endif; ?>
            </ul>
        </div>

    </div>

</body>
</html>
