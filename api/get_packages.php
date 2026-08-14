<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

if (!file_exists('../admin/php_files/config.php')) {
    echo json_encode(["status" => "error", "message" => "Config missing"]);
    exit;
}

include '../admin/php_files/config.php';

$packages = $DB->query("SELECT id, title, price, duration FROM tbl_package WHERE status = '1' ORDER BY price ASC");

echo json_encode([
    "status" => "ok",
    "packages" => $packages ? $packages : []
]);
