<?php
include '../admin/php_files/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Xogta laga keenay Flutter
    $uname      = $_POST['uname'] ?? '';
    $student_id = trim($_POST['student_id'] ?? '');
    $email      = $_POST['email'] ?? '';
    $phone      = $_POST['phone'] ?? '';
    $pass       = md5($_POST['password'] ?? '');
    $state_id   = $_POST['state_id'] ?? '';
    $city_id    = $_POST['city_id'] ?? '';

    if (empty($student_id)) {
        echo json_encode(["status" => "error", "message" => "Fadlan soo geli Student ID-gaaga"]);
        exit();
    }

    // Hubi haddii email-ku ama student_id-ku horey u jiray
    $check_sql = "SELECT id FROM tbl_ui_login WHERE email = :email OR student_id = :student_id";
    $exists    = $DB->row($check_sql, ['email' => $email, 'student_id' => $student_id]);

    if ($exists) {
        echo json_encode(["status" => "error", "message" => "Email-kan ama Student ID-kan horey ayaa loo isticmaalay"]);
    } else {
        // Geli xogta cusub ee diiwaangelinta (is_verified = 0, join_date = NOW)
        $join_date = date('Y-m-d H:i:s');
        $sql = "INSERT INTO tbl_ui_login (uname, student_id, email, phone, pass, state_id, city_id, status, is_verified, join_date)
                VALUES (:uname, :student_id, :email, :phone, :pass, :state_id, :city_id, 1, 0, :join_date)";

        $result = $DB->query($sql, [
            'uname'      => $uname,
            'student_id' => $student_id,
            'email'      => $email,
            'phone'      => $phone,
            'pass'       => $pass,
            'state_id'   => $state_id,
            'city_id'    => $city_id,
            'join_date'  => $join_date,
        ]);

        if ($result) {
            echo json_encode(["status" => "success", "message" => "Diiwaangelintu way guulaysatay. Qoontadaada waxay ku jirtaa ansixin (Pending Verification)."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Khalad ayaa dhacay, isku day mar kale"]);
        }
    }
}
