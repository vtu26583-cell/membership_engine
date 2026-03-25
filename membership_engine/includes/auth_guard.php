<?php
// No session_start() here (pages already start session)
require_once __DIR__ . "/tier_check.php";

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../auth/login.php");
        exit;
    }
}

function tierRank($tier) {
    $map = [
        "FREE" => 0,
        "BASIC" => 1,
        "PRO" => 2,
        "PREMIUM" => 3
    ];
    return $map[$tier] ?? 0;
}

function requireTier($conn, $minTier) {
    $user_id = (int)$_SESSION['user_id'];
    $currentTier = getUserTier($conn, $user_id);

    if (tierRank($currentTier) < tierRank($minTier)) {
        header("Location: ../dashboard/upgrade.php?msg=Upgrade required to access this feature");
        exit;
    }
}
?>