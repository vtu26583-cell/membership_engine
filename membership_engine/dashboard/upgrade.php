<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$message = "";

if (isset($_GET['plan_id'])) {
    $plan_id = (int)$_GET['plan_id'];

    // Get plan details
    $planRes = $conn->query("SELECT * FROM plans WHERE id = $plan_id LIMIT 1");
    if ($planRes && $planRes->num_rows == 1) {
        $plan = $planRes->fetch_assoc();

        // Deactivate old subscriptions
        $conn->query("UPDATE subscriptions SET is_active = 0 WHERE user_id = $user_id");

        // Create new subscription (Demo: payment_status = PAID)
        $start = date("Y-m-d H:i:s");
        $end   = date("Y-m-d H:i:s", strtotime("+".$plan['duration_days']." days"));

        $ins = $conn->query("
            INSERT INTO subscriptions (user_id, plan_id, start_date, end_date, is_active, payment_status)
            VALUES ($user_id, $plan_id, '$start', '$end', 1, 'PAID')
        ");

        if ($ins) {
            $message = "Plan activated successfully!";
        } else {
            $message = "Error activating plan: " . $conn->error;
        }
    } else {
        $message = "Invalid plan selected!";
    }
}

// Fetch plans to display
$plans = $conn->query("SELECT * FROM plans ORDER BY price ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Upgrade Plan | Movie Membership Engine</title>
</head>
<body>

<?php include __DIR__ . "/../includes/header.php"; ?>

<div class="container">
    <div class="topbar" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2 style="margin:0;">Choose a Plan</h2>
        <a class="btn ghost" href="index.php">Back to Dashboard</a>
    </div>

    <?php if($message != ""){ ?>
        <p class="badge paid"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <div class="grid">
        <?php while($p = $plans->fetch_assoc()){ 
            $isHot = ($p['tier'] === 'PRO' || $p['tier'] === 'PREMIUM');
        ?>
            <div class="card plan <?php echo $isHot ? 'highlight' : ''; ?>">
                <span class="tag"><?php echo htmlspecialchars($p['tier']); ?></span>
                <h3 style="margin:10px 0 0;"><?php echo htmlspecialchars($p['plan_name']); ?></h3>
                <div class="price">₹<?php echo $p['price']; ?></div>
                <div class="small">Duration: <?php echo (int)$p['duration_days']; ?> days</div>
                <ul class="list">
                  <li><?php echo htmlspecialchars($p['features']); ?></li>
                  <li>HD streaming (tier-based)</li>
                  <li>Multiple devices</li>
                </ul>

                <a class="btn primary" style="margin-top:12px;" href="checkout.php?plan_id=<?php echo $p['id']; ?>">
                    Choose Plan
                </a>
            </div>
        <?php } ?>
    </div>

</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>

</body>
</html>