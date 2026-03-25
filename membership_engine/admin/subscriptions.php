<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit; }
if ($_SESSION['role'] !== 'admin') { die("<h2 style='color:var(--bad);text-align:center;margin-top:80px;'>Admin only.</h2>"); }

$q = $conn->query("
  SELECT s.id, u.full_name, u.email, p.plan_name, p.tier, s.start_date, s.end_date,
         s.payment_status, s.payment_method, s.payment_ref, s.is_active
  FROM subscriptions s
  JOIN users u ON u.id = s.user_id
  JOIN plans p ON p.id = s.plan_id
  ORDER BY s.id DESC
");

?>
<!DOCTYPE html>
<html>
<head>
    <title>Subscription Management | Membership Engine</title>
</head>
<body>

<?php include __DIR__ . "/../includes/header.php"; ?>

<div class="container">
  <div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2 style="margin:0;">Subscription & Payment Status</h2>
        <a class="btn ghost" href="/membership_engine/admin/index.php">Back to Users</a>
    </div>

    <p class="small" style="margin-bottom:20px;">Monitor all active and pending user subscriptions across all plans.</p>

    <div style="overflow-x:auto;">
      <table>
        <thead>
            <tr>
            <th>User</th>
            <th>Email</th>
            <th>Plan</th>
            <th>Tier</th>
            <th>End Date</th>
            <th>Payment</th>
            <th>Method</th>
            <th>Active</th>
            </tr>
        </thead>
        <tbody>
            <?php while($r = $q->fetch_assoc()){
            $ps = strtolower($r['payment_status']);
            ?>
            <tr>
                <td><?php echo htmlspecialchars($r['full_name']); ?></td>
                <td><?php echo htmlspecialchars($r['email']); ?></td>
                <td><?php echo htmlspecialchars($r['plan_name']); ?></td>
                <td><span class="badge" style="background:rgba(255,255,255,0.1);"><?php echo htmlspecialchars($r['tier']); ?></span></td>
                <td class="small"><?php echo date('M j, Y', strtotime($r['end_date'])); ?></td>
                <td>
                <span class="badge <?php echo $ps; ?>"><?php echo htmlspecialchars($r['payment_status']); ?></span>
                </td>
                <td class="small"><?php echo htmlspecialchars($r['payment_method'] ?? '-'); ?></td>
                <td><span class="badge <?php echo $r['is_active'] ? "paid" : "failed"; ?>"><?php echo $r['is_active'] ? "YES" : "NO"; ?></span></td>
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