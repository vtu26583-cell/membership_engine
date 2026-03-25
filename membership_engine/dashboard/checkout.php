<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION['user_id'])) {
  // After login, user can come back to checkout
  header("Location: ../auth/login.php");
  exit;
}

$user_id = (int)$_SESSION['user_id'];
$plan_id = isset($_GET['plan_id']) ? (int)$_GET['plan_id'] : 0;

$planRes = $conn->query("SELECT * FROM plans WHERE id=$plan_id LIMIT 1");
if(!$planRes || $planRes->num_rows !== 1){
  die("Invalid plan selected.");
}
$plan = $planRes->fetch_assoc();

$message = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
  $full_name = $conn->real_escape_string($_POST['full_name']);
  $phone = $conn->real_escape_string($_POST['phone']);
  $payment_method = $conn->real_escape_string($_POST['payment_method']);
  $payment_ref = $conn->real_escape_string($_POST['payment_ref']);

  // Update user basic details (optional)
  $conn->query("UPDATE users SET full_name='$full_name', phone='$phone' WHERE id=$user_id");

  // Deactivate old subscriptions
  $conn->query("UPDATE subscriptions SET is_active=0 WHERE user_id=$user_id");

  $start = date("Y-m-d H:i:s");
  $end   = date("Y-m-d H:i:s", strtotime("+".$plan['duration_days']." days"));

  // Demo payment logic:
  // If method = CASH_ON_DELIVERY -> PENDING
  // Else -> PAID (simulation)
  $status = ($payment_method === "CASH_ON_DELIVERY") ? "PENDING" : "PAID";
  $active = ($status === "PAID") ? 1 : 0;

  $ins = $conn->query("
    INSERT INTO subscriptions (user_id, plan_id, start_date, end_date, is_active, payment_status, payment_method, payment_ref)
    VALUES ($user_id, $plan_id, '$start', '$end', $active, '$status', '$payment_method', '$payment_ref')
  ");

  if($ins){
    header("Location: index.php");
    exit;
  } else {
    $message = "Error: " . $conn->error;
  }
}

include __DIR__ . "/../includes/header.php";
?>

<div class="container">
  <div class="card">
    <h2 style="margin:0;">Checkout • Confirm Details & Pay</h2>
    <p class="small">Selected Plan: <b><?php echo htmlspecialchars($plan['plan_name']); ?></b> (<?php echo htmlspecialchars($plan['tier']); ?>)</p>

    <?php if($message){ ?>
      <p class="badge failed"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form class="form" method="POST">
      <div class="row">
        <div>
          <label>Full Name</label>
          <input name="full_name" required value="<?php echo htmlspecialchars($_SESSION['full_name'] ?? ''); ?>">
        </div>
        <div>
          <label>Phone</label>
          <input name="phone" required placeholder="10-digit mobile">
        </div>
      </div>

      <label>Payment Method</label>
      <select name="payment_method" required>
        <option value="UPI">UPI</option>
        <option value="CARD">Debit/Credit Card</option>
        <option value="NETBANKING">NetBanking</option>
        <option value="CASH_ON_DELIVERY">Cash / Pay Later (Pending)</option>
      </select>

      <label>Payment Reference (UPI Txn / Card last4 / optional)</label>
      <input name="payment_ref" placeholder="Ex: UPI12345 / 4587 / optional">

      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <button class="btn primary" type="submit">Confirm & Pay</button>
        <a class="btn ghost" href="upgrade.php">Back</a>
      </div>

      <p class="small" style="margin-top:12px;">
        Note: For demo, UPI/Card/Netbanking = <b>PAID</b> immediately. Cash/Pay Later = <b>PENDING</b>.
      </p>
    </form>
  </div>

  <div class="grid">
    <div class="card">
      <b>What you get in this plan</b>
      <ul class="list">
        <li><?php echo htmlspecialchars($plan['features']); ?></li>
        <li>Plan duration: <?php echo (int)$plan['duration_days']; ?> days</li>
        <li>Tier access control enabled</li>
      </ul>
    </div>
    <div class="card" style="text-align:center;">
      <img class="float-img" src="/membership_engine/assets/images/popcorn.gif"
           onerror="this.src='/membership_engine/assets/images/cartoon.png';" alt="Animated">
      <p class="small">Add <b>popcorn.gif</b> in assets/images for animation.</p>
    </div>
  </div>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>