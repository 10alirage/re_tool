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

        $scheme   = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
        $host     = $_SERVER['HTTP_HOST'] ?? "localhost";
        $base_url = "$scheme://$host/re_tool/";

        $new_image_name = null;
        $file_key = isset($_FILES['profile_img']) ? 'profile_img' : (isset($_FILES['userImg']) ? 'userImg' : null);

        if ($file_key && ! empty($_FILES[$file_key]['name']) && $_FILES[$file_key]['error'] === UPLOAD_ERR_OK) {
            $file_tmp  = $_FILES[$file_key]['tmp_name'];
            $file_name = $_FILES[$file_key]['name'];
            $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed   = ['jpg', 'jpeg', 'png', 'webp'];

            if (! in_array($file_ext, $allowed)) {
                echo json_encode(["success" => false, "message" => "Formaalka sawirka la ogolyahay waa JPG, JPEG, PNG ama WEBP."]);
                exit;
            }

            $target_dir = "../upload/user-images/";
            if (! is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $clean_name = preg_replace('/[^a-zA-Z0-9\._-]/', '', basename($file_name));
            $new_image_name = time() . '-' . $clean_name;
            $target_file = $target_dir . $new_image_name;

            if (move_uploaded_file($file_tmp, $target_file)) {
                // Fetch existing image to delete if replacing
                $old_user = $DB->single("SELECT profile_img FROM tbl_ui_login WHERE id = :uid", ['uid' => $uid]);
                if (! empty($old_user) && ! empty($old_user['profile_img'])) {
                    $old_file = $target_dir . $old_user['profile_img'];
                    if (file_exists($old_file) && ! str_contains($old_user['profile_img'], 'default')) {
                        @unlink($old_file);
                    }
                }
            } else {
                echo json_encode(["success" => false, "message" => "Waa la awoodi waayay in sawirka lagu kaydiyo server-ka."]);
                exit;
            }
        }

        try {
            if ($new_image_name !== null) {
                $sql = "UPDATE tbl_ui_login
                        SET uname = :uname,
                            aboutme = :aboutme,
                            phone = :phone,
                            state_id = :state_id,
                            city_id = :city_id,
                            profile_img = :profile_img
                        WHERE id = :uid";
                $params = [
                    'uname'       => $uname,
                    'aboutme'     => $aboutme,
                    'phone'       => $phone,
                    'state_id'    => $state_id,
                    'city_id'     => $city_id,
                    'profile_img' => $new_image_name,
                    'uid'         => $uid,
                ];
            } else {
                $sql = "UPDATE tbl_ui_login
                        SET uname = :uname,
                            aboutme = :aboutme,
                            phone = :phone,
                            state_id = :state_id,
                            city_id = :city_id
                        WHERE id = :uid";
                $params = [
                    'uname'    => $uname,
                    'aboutme'  => $aboutme,
                    'phone'    => $phone,
                    'state_id' => $state_id,
                    'city_id'  => $city_id,
                    'uid'      => $uid,
                ];
            }

            $DB->query($sql, $params);

            $user_rows = $DB->query("SELECT id, uname, email, student_id, is_verified, aboutme, phone, state_id, city_id, profile_img FROM tbl_ui_login WHERE id = :uid", ['uid' => $uid]);
            $updated_user = ! empty($user_rows) ? $user_rows[0] : [];
            if (! empty($updated_user['profile_img'])) {
                $updated_user['profile_img_url'] = $base_url . "upload/user-images/" . $updated_user['profile_img'];
            }

            echo json_encode([
                "success" => true,
                "message" => "Profile-ka waa la cusbooneysiiyay!",
                "user"    => $updated_user,
            ], JSON_UNESCAPED_SLASHES);

        } catch (Exception $e) {
            echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "User ID is missing"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid Request"]);
}
