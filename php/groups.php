<?php
session_start();
require 'db.php';

// 🔒 User login check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.html");
    exit();
}

$userId = $_SESSION['user_id'];

// ➕ Create new group
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['group_name']) && empty($_POST['edit_id'])) {
    $groupName = trim($_POST['group_name']);
    if (!empty($groupName)) {
        $stmt = $conn->prepare("INSERT INTO groups (name, created_by) VALUES (?, ?)");
        $stmt->bind_param("si", $groupName, $userId);
        $stmt->execute();
    }
}

// ✏️ Edit group name
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_id']) && !empty($_POST['group_name'])) {
    $groupId = intval($_POST['edit_id']);
    $groupName = trim($_POST['group_name']);
    $stmt = $conn->prepare("UPDATE groups SET name = ? WHERE id = ? AND created_by = ?");
    $stmt->bind_param("sii", $groupName, $groupId, $userId);
    $stmt->execute();
}

// ❌ Delete group (and related expenses)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_id'])) {
    $groupId = intval($_POST['delete_id']);

    // Delete related expenses to avoid foreign key error
    $conn->query("DELETE FROM expenses WHERE group_id = $groupId");

    // Delete group
    $conn->query("DELETE FROM groups WHERE id = $groupId AND created_by = $userId");
}

// 🔽 Fetch all groups
$result = $conn->query("SELECT * FROM groups WHERE created_by = $userId ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Groups - Xpenzo</title>
    <link rel="stylesheet" href="./assets/css/style.css">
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
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Xpenzo</h2>
        <a href="../dashboard.php">🏠 Dashboard</a>
        <a href="groups.php" style="background:#246b44;">👥 Groups</a>
        <a href="expenses.php">💸 Expenses</a>
        <a href="incomes.php">💰 All Incomes</a>
        <a href="./settle.php">⚖️ Settle Up</a>
    </div>

    <!-- Main Content -->
    <div class="main">
        <div class="topbar">
            <h2>👥 My Groups</h2>
            <form action="logout.php" method="POST">
                <button type="submit">Logout</button>
            </form>
        </div>

        <!-- Create/Edit Group -->
        <div class="card">
            <h3 id="formTitle">Create New Group</h3>
            <form method="POST" id="groupForm">
                <input type="hidden" name="edit_id" id="edit_id">
                <input type="text" name="group_name" id="group_name" placeholder="Enter Group Name" required>
                <button type="submit"> Save</button>
                <button type="button" id="cancelEdit" style="display:none;">Cancel</button>
            </form>
        </div>

        <!-- Group List -->
        <div class="card">
            <h3>Your Groups</h3>
            <ul class="groups">
                <?php while($row = $result->fetch_assoc()): ?>
                    <li>
                        <div>
                            <strong><?php echo htmlspecialchars($row['name']); ?></strong><br>
                            <small>Created on: <?php echo $row['created_at']; ?></small>
                        </div>
                        <div>
                            <button class="edit-btn" 
                                    onclick="editGroup('<?php echo $row['id']; ?>', '<?php echo htmlspecialchars($row['name']); ?>')">✏️ Edit</button>
                            <form method="POST" onsubmit="return confirm('Delete this group and its expenses?');" style="display:inline;">
                                <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="delete-btn">🗑 Delete</button>
                            </form>
                        </div>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>
</div>

<script>
function editGroup(id, name) {
    document.getElementById('edit_id').value = id;
    document.getElementById('group_name').value = name;
    document.getElementById('formTitle').textContent = "Edit Group";
    document.getElementById('cancelEdit').style.display = 'inline';
}
document.getElementById('cancelEdit').addEventListener('click', function() {
    document.getElementById('edit_id').value = '';
    document.getElementById('group_name').value = '';
    document.getElementById('formTitle').textContent = "Create New Group";
    this.style.display = 'none';
});
</script>
</body>
</html>