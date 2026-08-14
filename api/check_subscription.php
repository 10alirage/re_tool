<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");

if (! file_exists('../admin/php_files/config.php')) {
    echo json_encode(["success" => false, "message" => "Config missing"]);
    exit;
}

include '../admin/php_files/config.php';

$uid = isset($_REQUEST['user_id']) ? intval($_REQUEST['user_id']) : (isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0);

if ($uid <= 0) {
    echo json_encode([
        "success" => false,
        "is_verified" => 0,
        "has_active_subscription" => false,
        "message" => "Invalid User ID"
    ]);
    exit;
}

try {
    // 1. Check user verification status
    $userStmt = $DB->query("SELECT id, uname, email, student_id, is_verified, phone FROM tbl_ui_login WHERE id = :uid", ['uid' => $uid]);
    
    if (empty($userStmt)) {
        echo json_encode([
            "success" => false,
            "is_verified" => 0,
            "has_active_subscription" => false,
            "message" => "User not found"
        ]);
        exit;
    }

    $userData = $userStmt[0];
    $is_verified = isset($userData['is_verified']) ? intval($userData['is_verified']) : 0;

    // 2. Check subscription status in tbl_subscriptions
    $subStmt = $DB->query(
        "SELECT sub_id, user_id, phone, txn_id, amount, payment_method, start_date, expiry_date, status,
                DATEDIFF(expiry_date, NOW()) AS days_remaining
         FROM tbl_subscriptions 
         WHERE user_id = :uid AND status = 'active' AND expiry_date >= NOW()
         ORDER BY sub_id DESC LIMIT 1",
        ['uid' => $uid]
    );

    $has_active = false;
    $subscription_data = null;

    if (!empty($subStmt)) {
        $has_active = true;
        $sub = $subStmt[0];
        $subscription_data = [
            "sub_id"          => $sub['sub_id'],
            "user_id"         => $sub['user_id'],
            "phone"           => $sub['phone'],
            "txn_id"          => $sub['txn_id'],
            "amount"          => $sub['amount'],
            "payment_method"  => $sub['payment_method'],
            "start_date"      => $sub['start_date'],
            "expiry_date"     => $sub['expiry_date'],
            "status"          => $sub['status'],
            "days_remaining"  => intval($sub['days_remaining'] ?? 0)
        ];
    }

    echo json_encode([
        "success"                 => true,
        "is_verified"             => $is_verified,
        "has_active_subscription" => $has_active,
        "user"                    => [
            "id"          => $userData['id'],
            "name"        => $userData['uname'],
            "email"       => $userData['email'],
            "phone"       => $userData['phone'],
            "is_verified" => $is_verified
        ],
        "subscription"            => $subscription_data,
        "message"                 => $has_active ? "Active subscription found" : "No active subscription found"
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

} catch (Exception $e) {
    echo json_encode([
        "success"                 => false,
        "is_verified"             => 0,
        "has_active_subscription" => false,
        "message"                 => "Database Error: " . $e->getMessage()
    ]);
}
