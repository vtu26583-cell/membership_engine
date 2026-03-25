<?php
require_once __DIR__ . "/config/db.php";
include __DIR__ . "/includes/header.php";

$plans = $conn->query("SELECT * FROM plans ORDER BY price ASC");
?>

<div class="container">

  <div class="hero">
    <div class="card">
      <h1>Unlimited Movies, Channels & Live Sports 🎬</h1>
      <p>
        Welcome to our Subscription-Based Membership Engine. Users can choose a plan,
        pay, and access features based on tier (FREE / BASIC / PRO / PREMIUM).
      </p>

      <div style="margin-top:14px;display:flex;gap:10px;flex-wrap:wrap;">
        <a class="btn primary" href="/membership_engine/dashboard/upgrade.php">Explore Plans</a>
        <a class="btn ghost" href="/membership_engine/auth/login.php">Login</a>
        <a class="btn ghost" href="/membership_engine/auth/register.php">Register</a>
      </div>

      <div class="grid" style="margin-top:18px;">
        <div class="card" style="padding:16px;">
          <b>Channels We Offer</b>
          <ul class="list">
            <li>Movies: Hindi / Telugu / Tamil / English</li>
            <li>Kids: Cartoons, Anime, Learning</li>
            <li>Sports: Cricket, Football highlights</li>
            <li>Live TV: News + Entertainment</li>
          </ul>
        </div>
        <div class="card" style="padding:16px;">
          <b>Why Choose Us?</b>
          <ul class="list">
            <li>Tiered access & secure login</li>
            <li>Plan expiry + access control</li>
            <li>Admin can monitor payments</li>
            <li>Modern UI with animations</li>
          </ul>
        </div>
      </div>
    </div>

    <div class="card" style="text-align:center;">
      <img class="float-img" src="/membership_engine/assets/images/hero.gif"
           onerror="this.src='/membership_engine/assets/images/cartoon.png';" alt="Animated">
      <p class="small">Animated hero image (GIF). Put <b>hero.gif</b> in assets/images.</p>
    </div>
  </div>

  <div style="margin-top:22px;">
    <h2 style="margin:0 0 10px;">Plans & Pricing</h2>
    <p class="small">Choose a plan. After selection, you’ll go to checkout to confirm details & payment method.</p>

    <div class="grid">
      <?php while($p = $plans->fetch_assoc()){ 
        $isHot = ($p['tier'] === 'PRO');
      ?>
        <div class="card plan <?php echo $isHot ? 'highlight' : ''; ?>">
          <span class="tag"><?php echo htmlspecialchars($p['tier']); ?></span>
          <h3 style="margin:10px 0 0;"><?php echo htmlspecialchars($p['plan_name']); ?></h3>
          <div class="price">₹<?php echo $p['price']; ?></div>
          <div class="small">Duration: <?php echo (int)$p['duration_days']; ?> days</div>
          <ul class="list">
            <li><?php echo htmlspecialchars($p['features']); ?></li>
            <li>HD streaming (tier-based)</li>
            <li>Multiple devices (tier-based)</li>
          </ul>

          <a class="btn primary" style="margin-top:12px;"
             href="/membership_engine/dashboard/checkout.php?plan_id=<?php echo (int)$p['id']; ?>">
             Choose Plan
          </a>
        </div>
      <?php } ?>
    </div>
  </div>

</div>

<?php include __DIR__ . "/includes/footer.php"; ?>