<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");

if (!file_exists('../admin/php_files/config.php')) {
    echo json_encode(["status" => "error", "message" => "Config file missing"]);
    exit;
}

include '../admin/php_files/config.php';

$action = $_REQUEST['action'] ?? '';
$user_id = $_REQUEST['user_id'] ?? $_REQUEST['id'] ?? '';

if (empty($user_id)) {
    echo json_encode(["status" => "error", "message" => "User ID is required"]);
    exit;
}

// 1. GET SETTINGS
if ($action === 'get_settings' || $_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $result = $DB->query("SELECT show_phone FROM tbl_ui_login WHERE id = :id", ['id' => $user_id]);
        if (!empty($result)) {
            echo json_encode([
                "status" => "success",
                "show_phone" => $result[0]['show_phone'] ?? "0"
            ]);
        } else {
            echo json_encode(["status" => "error", "message" => "User not found"]);
        }
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "DB Error: " . $e->getMessage()]);
    }
    exit;
}

// 2. TOGGLE PHONE VISIBILITY
if ($action === 'toggle_phone') {
    $show_phone = $_POST['show_phone'] ?? '0';
    try {
        $update = $DB->query(
            "UPDATE tbl_ui_login SET show_phone = :show_phone WHERE id = :id",
            [
                'show_phone' => $show_phone,
                'id' => $user_id
            ]
        );
        echo json_encode(["status" => "success", "message" => "Phone number visibility updated"]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "DB Error: " . $e->getMessage()]);
    }
    exit;
}

// 3. CHANGE PASSWORD
if ($action === 'change_password') {
    $currpass = $_POST['currpass'] ?? '';
    $newpass = $_POST['newpass'] ?? '';

    if (empty($currpass) || empty($newpass)) {
        echo json_encode(["status" => "error", "message" => "Fadlan buuxi dhammaan meelaha banaan"]);
        exit;
    }

    try {
        $user = $DB->query(
            "SELECT id FROM tbl_ui_login WHERE id = :id AND pass = :pass",
            [
                'id' => $user_id,
                'pass' => md5($currpass)
            ]
        );

        if (empty($user)) {
            echo json_encode(["status" => "error", "message" => "Password-ka aad hadda isticmaasho waa qalad"]);
            exit;
        }

        $DB->query(
            "UPDATE tbl_ui_login SET pass = :pass WHERE id = :id",
            [
                'pass' => md5($newpass),
                'id' => $user_id
            ]
        );

        echo json_encode(["status" => "success", "message" => "Password-ka si guul leh ayaa loo baddalay"]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "DB Error: " . $e->getMessage()]);
    }
    exit;
}

// 4. DEACTIVATE ACCOUNT
if ($action === 'deactivate') {
    try {
        $DB->query("UPDATE tbl_ui_login SET status = 0 WHERE id = :id", ['id' => $user_id]);
        echo json_encode(["status" => "success", "message" => "Account deactivated successfully"]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "DB Error: " . $e->getMessage()]);
    }
    exit;
}

echo json_encode(["status" => "error", "message" => "Invalid action"]);
