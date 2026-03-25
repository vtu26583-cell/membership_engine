<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link rel="stylesheet" href="/membership_engine/assets/css/style.css">

<div class="navbar">
  <div class="brand">
    <span>🎬 Movie Membership Engine</span>
  </div>

  <div class="nav-links">
    <a href="/membership_engine/index.php">Home</a>
    <a href="/membership_engine/dashboard/upgrade.php">Plans</a>

    <?php if(isset($_SESSION['user_id'])) { ?>
        <a href="/membership_engine/dashboard/index.php">Dashboard</a>

        <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin') { ?>
            <a href="/membership_engine/admin/index.php">Admin</a>
        <?php } ?>

        <a href="/membership_engine/auth/logout.php">Logout</a>
    <?php } else { ?>
        <a href="/membership_engine/auth/login.php">Login</a>
        <a href="/membership_engine/auth/register.php">Register</a>
    <?php } ?>
  </div>
</div>

<!-- Global Animated Backgrounds -->
<div class="poster-bg"></div>
<div class="blob b1"></div>
<div class="blob b2"></div>
<div class="blob b3"></div>
