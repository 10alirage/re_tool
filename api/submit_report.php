<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

if (! file_exists('../admin/php_files/config.php')) {
    echo json_encode(["success" => false, "message" => "Config missing"]);
    exit;
}

include '../admin/php_files/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ad_id   = isset($_POST['ad_id']) ? $_POST['ad_id'] : '';
    $user_id = isset($_POST['user_id']) ? $_POST['user_id'] : '';
    $reason  = isset($_POST['report_reason']) ? $_POST['report_reason'] : '';
    $desc    = isset($_POST['report_desc']) ? $_POST['report_desc'] : '';
    $date    = date("Y-m-d");

    if (empty($ad_id) || empty($user_id) || empty($reason)) {
        echo json_encode(["success" => false, "message" => "Fadlan buuxi xogta muhiimka ah"]);
        exit;
    }

    $sql = "INSERT INTO reports (post_id, user_id, report_reason, report_desc, report_date)
            VALUES (:pid, :uid, :reason, :rdesc, :rdate)";

    try {
        $result = $DB->query($sql, [
            'pid'    => $ad_id,
            'uid'    => $user_id,
            'reason' => $reason,
            'rdesc'  => $desc,
            'rdate'  => $date,
        ]);

        if ($result) {
            echo json_encode(["success" => true, "message" => "Dacwadaada si guul leh ayaa loo gudbiyay."]);
        } else {
            echo json_encode(["success" => false, "message" => "Waxaa dhacay khalad xagga database-ka ah."]);
        }
    } catch (Exception $e) {
        echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
}
