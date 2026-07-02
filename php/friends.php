<?php
session_start();
require 'db.php';

// ✅ Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.html");
    exit();
}

$userId = $_SESSION['user_id'];

// 🗑 DELETE Friend
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = (int)$_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM friends WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $deleteId, $userId);
    $stmt->execute();
}

// ✏️ EDIT Friend
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
    $editId = (int)$_POST['edit_id'];
    $newEmail = trim($_POST['friend_email']);
    if (!empty($newEmail)) {
        $stmt = $conn->prepare("UPDATE friends SET friend_email = ? WHERE id = ? AND user_id = ?");
        $stmt->bind_param("sii", $newEmail, $editId, $userId);
        $stmt->execute();
    }
}

// ➕ ADD Friend
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_friend_email'])) {
    $friendEmail = trim($_POST['new_friend_email']);
    if (!empty($friendEmail)) {
        $stmt = $conn->prepare("INSERT INTO friends (user_id, friend_email) VALUES (?, ?)");
        $stmt->bind_param("is", $userId, $friendEmail);
        $stmt->execute();
    }
}

// 📋 Fetch all user’s friends
$result = $conn->query("SELECT * FROM friends WHERE user_id = $userId ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Friends - Xpenzo</title>
    <link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>
<div class="dashboard">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Xpenzo</h2>
        <a href="../dashboard.php">🏠 Dashboard</a>
        <a href="groups.php">👥 Groups</a>
        <a href="expenses.php">💸 Expenses</a>
        <a href="incomes.php">💰 All Incomes</a>
        <a href="friends.php" class="active">🤝 Friends</a>
    </div>

    <!-- Main Content -->
    <div class="main">
        <div class="topbar">
            <h2>🤝 Friends</h2>
            <form action="logout.php" method="POST">
                <button type="submit">Logout</button>
            </form>
        </div>

        <!-- Invite Friend -->
        <div class="card">
            <h3>Add a Friend</h3>
            <form method="POST">
                <input type="email" name="new_friend_email" placeholder="Enter friend's email" required>
                <button type="submit">➕ Add</button>
            </form>
        </div>

        <!-- Friend List -->
        <div class="card">
            <h3>Your Friends</h3>
            <ul class="friend-list">
                <?php if($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <li>
                            <div>
                                <strong><?= htmlspecialchars($row['friend_email']); ?></strong><br>
                                <small>Added on: <?= $row['created_at']; ?></small>
                            </div>
                            <div class="actions">
                                <button class="edit-btn" onclick="editFriend('<?= $row['id'] ?>', '<?= htmlspecialchars($row['friend_email']); ?>')">✏️ Edit</button>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this friend?');">
                                    <input type="hidden" name="delete_id" value="<?= $row['id']; ?>">
                                    <button type="submit" class="delete-btn">🗑 Delete</button>
                                </form>
                            </div>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <li>No friends added yet.</li>
                <?php endif; ?>
            </ul>
        </div>

        <!-- Hidden Edit Form -->
        <div id="editFormBox" class="card" style="display:none;">
            <h3>Edit Friend</h3>
            <form method="POST" class="edit-form">
                <input type="hidden" id="edit_id" name="edit_id">
                <input type="email" id="edit_email" name="friend_email" placeholder="Friend's Email" required>
                <button type="submit">💾 Save</button>
                <button type="button" onclick="cancelEdit()">Cancel</button>
            </form>
        </div>
    </div>
</div>

<script src="./accets/js/friend.js"></script>
</body>
</html>