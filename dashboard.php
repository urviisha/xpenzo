<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xpenzo - Dashboard</title>
    <link rel="stylesheet" href="./assets/css/style.css">
</head>

<body>

    <header class="site-header">
        <div class="container header-inner">
            <div class="brand">
                <img src="./xpenzo.jpg" alt="Xpenzo logo" class="logo">
                <div class="brand-text">
                    <div class="brand-name">Xpenzo</div>
                    <div class="brand-tag">Know Where Your Money Goes</div>
                </div>
            </div>
            <div class="profile">
                <span id="userName">
                    <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                </span>
                <form action="php/logout.php" method="POST" style="display:inline;">
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <!-- LAYOUT -->
    <div class="dashboard">

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <nav>
                <ul>
                    <li><a href="#">📊 Dashboard</a></li>
                    <li><a href="./php/recent_activity.php">🕘 Recent Activity</a></li>
                    <li><a href="./php/expenses.php">📋 All Expenses</a></li>
                    <li><a href="./php/incomes.php">💰 All Incomes</a></li> <!-- ✅ Added All Incomes -->
                </ul>
            </nav>

            <div class="groups">
                <a href="./php/groups.php">
                    <h4>Groups</h4>
                </a>
            </div>

            <div class="friends">
                <a href="./php/friends.php">
                    <h4>Friends</h4>
                </a>
            </div>

            <div class="invite">
                <h4>Invite Friends</h4>
                <input type="email" placeholder="Enter email">
                <button>Send Invite</button>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <div class="actions">
                <a href="./php/add_expense.php"><button class="btn add-expense">+ Add Expense</button></a>
                <a href="./php/add_income.php"><button class="btn add-income">+ Add Income</button></a>
                <a href="./php/settle.php"><button class="btn settle">⚖️ Settle Up</button></a>
            </div>

            <div class="welcome-box">
                <h2>Welcome to Xpenzo, <?php echo htmlspecialchars($_SESSION['user_name']); ?> 🎉</h2>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                <p>
                    Keep track of your shared expenses and balances with housemates, trips, groups, friends, and family.
                </p>
                <button class="btn orange">+ Add Friends on Xpenzo</button>
            </div>
        </main>

    </div>

</body>

</html>
