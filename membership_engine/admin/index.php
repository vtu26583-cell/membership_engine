<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Only admin can access
if ($_SESSION['role'] !== 'admin') {
    die("<h2 style='color:var(--bad);text-align:center;margin-top:80px;'>Access Denied! Admin only.</h2>");
}

// Block/Unblock action
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action == "block") {
        $conn->query("UPDATE users SET status='blocked' WHERE id=$id");
    }
    if ($action == "unblock") {
        $conn->query("UPDATE users SET status='active' WHERE id=$id");
    }

    header("Location: index.php");
    exit;
}

$users = $conn->query("SELECT id, full_name, email, role, status, created_at FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard | Membership Engine</title>
</head>
<body>

<?php include __DIR__ . "/../includes/header.php"; ?>

<div class="container">
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h2 style="margin:0;">User Management</h2>
            <div style="display:flex; gap:10px;">
                <a class="btn ghost" href="subscriptions.php">View Subscriptions</a>
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($u = $users->fetch_assoc()){ 
                        $statusClass = $u['status'] === 'active' ? 'paid' : 'failed';
                    ?>
                    <tr>
                        <td><?php echo $u['id']; ?></td>
                        <td><?php echo htmlspecialchars($u['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                        <td><span class="badge" style="background:rgba(255,255,255,0.1);"><?php echo strtoupper($u['role']); ?></span></td>
                        <td><span class="badge <?php echo $statusClass; ?>"><?php echo strtoupper($u['status']); ?></span></td>
                        <td class="small"><?php echo date('M j, Y', strtotime($u['created_at'])); ?></td>
                        <td>
                            <?php if($u['status'] == 'active'){ ?>
                                <a class="btn primary" style="padding:4px 10px; font-size:12px; background:var(--bad);" href="index.php?action=block&id=<?php echo $u['id']; ?>">Block</a>
                            <?php } else { ?>
                                <a class="btn primary" style="padding:4px 10px; font-size:12px; background:var(--good);" href="index.php?action=unblock&id=<?php echo $u['id']; ?>">Unblock</a>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>

</body>
</html>