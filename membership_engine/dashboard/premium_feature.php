<?php
session_start();

require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../includes/auth_guard.php";

requireLogin();
requireTier($conn, "PREMIUM");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Premium Feature | Movie Membership Engine</title>
</head>
<body>

<?php include __DIR__ . "/../includes/header.php"; ?>

<div class="container" style="max-width:600px; margin-top:8vh; text-align:center;">
    <div class="card highlight">
        <h2 style="margin-bottom:10px;">🎉 Premium Feature Page</h2>
        <p style="color:var(--muted); margin-bottom:20px;">
            Only <span class="badge paid">PREMIUM</span> tier users can access this page. Your tier logic is working correctly!
        </p>
        
        <p style="margin-bottom:30px;">
            Here is where exclusive 4K HDR streams, early access content, and VIP support would be located.
        </p>

        <a class="btn ghost" href="index.php">Back to Dashboard</a>
    </div>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>

</body>
</html>