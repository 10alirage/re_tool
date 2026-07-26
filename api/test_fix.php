<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include '../admin/php_files/config.php';

try {
    $rows = $DB->query("SELECT id, uname, email FROM tbl_ui_login");
    echo json_encode(["status" => "ok", "rows" => $rows]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
