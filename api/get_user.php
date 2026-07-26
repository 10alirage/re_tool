<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

if (! file_exists('../admin/php_files/config.php')) {
    echo json_encode(["success" => false, "message" => "Config missing"]);
    exit;
}

include '../admin/php_files/config.php';

$uid = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($uid > 0) {
    try {
        $result = $DB->query("SELECT id,uname,email,aboutme,phone,state_id,city_id,profile_img FROM tbl_ui_login WHERE id=:uid", ['uid' => $uid]);

        if (! empty($result)) {
            // Xogta user-ka ayaa si toos ah loo dirayaa si foomka Flutter loogu shubo
            echo json_encode($result[0], JSON_UNESCAPED_SLASHES);
        } else {
            echo json_encode(["success" => false, "message" => "User not found"]);
        }
    } catch (Exception $e) {
        echo json_encode(["success" => false, "message" => "DB Error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid ID"]);
}
