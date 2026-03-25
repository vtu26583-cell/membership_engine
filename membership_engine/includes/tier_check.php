<?php

function getUserSubscriptionInfo($conn, $user_id) {

    $sql = "
        SELECT p.plan_name, p.tier,
               s.start_date, s.end_date,
               s.is_active, s.payment_status
        FROM subscriptions s
        JOIN plans p ON p.id = s.plan_id
        WHERE s.user_id = $user_id
        ORDER BY s.id DESC
        LIMIT 1
    ";

    $res = $conn->query($sql);

    $data = [
        "plan_name" => "Free",
        "tier" => "FREE",
        "start_date" => null,
        "end_date" => null,
        "is_active" => 0,
        "payment_status" => "NONE",
        "days_left" => null,
        "expired" => false
    ];

    if ($res && $res->num_rows === 1) {
        $row = $res->fetch_assoc();

        $data["plan_name"] = $row["plan_name"];
        $data["tier"] = $row["tier"];
        $data["start_date"] = $row["start_date"];
        $data["end_date"] = $row["end_date"];
        $data["is_active"] = $row["is_active"];
        $data["payment_status"] = $row["payment_status"] ?? "PENDING";

        if (!empty($row["end_date"])) {
            $end = strtotime($row["end_date"]);
            $now = time();

            if ($end < $now) {
                $data["expired"] = true;
                $data["days_left"] = 0;
                $data["tier"] = "FREE";
                $data["plan_name"] = "Free";

                $conn->query("UPDATE subscriptions SET is_active=0 WHERE user_id=$user_id");
            } else {
                $data["days_left"] = ceil(($end - $now) / 86400);
            }
        }
    }

    return $data;
}

function getUserTier($conn, $user_id) {
    $info = getUserSubscriptionInfo($conn, $user_id);
    return $info['tier'];
}