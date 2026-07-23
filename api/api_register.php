<?php
include '../admin/php_files/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Xogta laga keenay Flutter
    $uname    = $_POST['uname'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $pass     = md5($_POST['password']);
    $state_id = $_POST['state_id'];
    $city_id  = $_POST['city_id'];

    // Hubi haddii email-ku horey u jiray
    $check_sql = "SELECT id FROM tbl_ui_login WHERE email = :email";
    $exists    = $DB->row($check_sql, ['email' => $email]);

    if ($exists) {
        echo json_encode(["status" => "error", "message" => "Email-kan horey ayaa loo isticmaalay"]);
    } else {
        // Geli xogta cusub ee diiwaangelinta
        $sql = "INSERT INTO tbl_ui_login (uname, email, phone, pass, state_id, city_id, status)
                VALUES (:uname, :email, :phone, :pass, :state_id, :city_id, 1)";

        $result = $DB->query($sql, [
            'uname'    => $uname,
            'email'    => $email,
            'phone'    => $phone,
            'pass'     => $pass,
            'state_id' => $state_id,
            'city_id'  => $city_id,
        ]);

        if ($result) {
            echo json_encode(["status" => "success", "message" => "Diiwaangelintu way guulaysatay"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Khalad ayaa dhacay, isku day mar kale"]);
        }
    }
}
