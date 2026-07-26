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
    $uid = isset($_POST['id']) ? (int) $_POST['id'] : 0;

    if ($uid > 0) {
        $uname    = $_POST['uname'] ?? '';
        $aboutme  = $_POST['aboutme'] ?? '';
        $phone    = $_POST['phone'] ?? '';
        $state_id = ! empty($_POST['state_id']) ? (int) $_POST['state_id'] : 0;
        $city_id  = ! empty($_POST['city_id']) ? (int) $_POST['city_id'] : 0;

        try {
            $sql = "UPDATE tbl_ui_login
                    SET uname = :uname,
                        aboutme = :aboutme,
                        phone = :phone,
                        state_id = :state_id,
                        city_id = :city_id
                    WHERE id = :uid";

            $update = $DB->query($sql, [
                'uname'    => $uname,
                'aboutme'  => $aboutme,
                'phone'    => $phone,
                'state_id' => $state_id,
                'city_id'  => $city_id,
                'uid'      => $uid,
            ]);

            echo json_encode(["success" => true, "message" => "Profile updated successfully!"]);
        } catch (Exception $e) {
            echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "User ID is missing"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid Request"]);
}
