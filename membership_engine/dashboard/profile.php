<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$userRes = $conn->query("SELECT * FROM users WHERE id=$user_id LIMIT 1");
$user = $userRes->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile | Movie Membership Engine</title>
</head>
<body>

<?php include __DIR__ . "/../includes/header.php"; ?>

<div class="container" style="max-width:500px; margin-top:6vh;">
    <div class="card">
        <h2 style="text-align:center; margin-bottom: 20px;">User Profile</h2>

        <div style="margin-bottom:15px;">
            <p class="small">Full Name</p>
            <h3 style="margin:0;"><?php echo htmlspecialchars($user['full_name']); ?></h3>
        </div>
        
        <div style="margin-bottom:15px;">
            <p class="small">Email Address</p>
            <p style="margin:0; font-weight:600;"><?php echo htmlspecialchars($user['email']); ?></p>
        </div>
        
        <div style="margin-bottom:15px;">
            <p class="small">Phone Number</p>
            <p style="margin:0; font-weight:600;"><?php echo htmlspecialchars($user['phone'] ? $user['phone'] : 'N/A'); ?></p>
        </div>

        <div style="margin-bottom:25px;">
            <p class="small">Account Status</p>
            <span class="badge <?php echo $user['status'] === 'active' ? 'paid' : 'failed'; ?>">
                <?php echo strtoupper(htmlspecialchars($user['status'])); ?>
            </span>
        </div>

        <div style="text-align:center; display:flex; gap:10px; justify-content:center;">
            <a class="btn primary" href="index.php">Dashboard</a>
            <a class="btn ghost" href="../auth/logout.php">Logout</a>
        </div>
    </div>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>

</body>
</html>
