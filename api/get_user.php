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
$scheme   = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$host     = $_SERVER['HTTP_HOST'] ?? "localhost";
$base_url = "$scheme://$host/re_tool/";

if ($uid > 0) {
    try {
        $result = $DB->query("SELECT id,uname,student_id,is_verified,email,aboutme,phone,state_id,city_id,profile_img FROM tbl_ui_login WHERE id=:uid", ['uid' => $uid]);

        if (! empty($result)) {
            $userData = $result[0];
            if (! empty($userData['profile_img'])) {
                $userData['profile_img_url'] = $base_url . "upload/user-images/" . $userData['profile_img'];
            } else {
                $userData['profile_img_url'] = "";
            }
            echo json_encode($userData, JSON_UNESCAPED_SLASHES);
        } else {
            echo json_encode(["success" => false, "message" => "User not found"]);
        }
    } catch (Exception $e) {
        echo json_encode(["success" => false, "message" => "DB Error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid ID"]);
}
