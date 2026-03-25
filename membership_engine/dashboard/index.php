<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../includes/tier_check.php";

$user_id = (int)$_SESSION['user_id'];
$sub = getUserSubscriptionInfo($conn, $user_id);

$tier = $sub['tier'];
$pay = $sub['payment_status'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="/membership_engine/assets/css/style.css">
</head>
<body>

<?php include __DIR__ . "/../includes/header.php"; ?>

<div class="container">

    <div class="card">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?> 👋</h2>

        <div class="grid">

            <div class="card">
                <b>Plan:</b><br>
                <?php echo htmlspecialchars($sub['plan_name']); ?>
            </div>

            <div class="card">
                <b>Tier:</b><br>
                <?php echo htmlspecialchars($tier); ?>
            </div>

            <div class="card">
                <b>Payment:</b><br>
                <?php
                if ($pay === "PAID") {
                    echo "PAID ✅";
                } elseif ($pay === "PENDING") {
                    echo "PENDING ⏳";
                } elseif ($pay === "FAILED") {
                    echo "FAILED ❌";
                } else {
                    echo "NOT PURCHASED";
                }
                ?>
            </div>

            <div class="card">
                <b>Expiry:</b><br>
                <?php
                if (!$sub['end_date']) {
                    echo "No active subscription";
                } else {
                    echo $sub['end_date'] . "<br>";
                    echo $sub['days_left'] . " day(s) left";
                }
                ?>
            </div>

        </div>

        <br>

        <div style="margin-top:20px; display:flex; gap:10px;">
            <a class="btn primary" href="upgrade.php">Upgrade Plan</a>
            <a class="btn ghost" href="premium_feature.php">Premium Feature</a>
        </div>

    </div>

</div>

</body>
</html>