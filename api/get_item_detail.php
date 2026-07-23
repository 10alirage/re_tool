<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Ku xir config-ga dhabta ah ee adiga kuu jooga
include '../admin/php_files/config.php';

if (! isset($_GET['ad_id']) || ! is_numeric($_GET['ad_id'])) {
    echo json_encode(["status" => "error", "message" => "Ad ID is missing or invalid."]);
    exit();
}

$ad_id = $_GET['ad_id'];

// 1. Soo qaad xogta xayeysiiska oo dhammaystiran
$single_sql = "SELECT ads.*, tbl_state.state_name, tbl_city.city_name, tbl_brand.bname
               FROM ads
               INNER JOIN tbl_state ON ads.ad_state = tbl_state.state_id
               INNER JOIN tbl_city ON ads.ad_city = tbl_city.city_id
               LEFT JOIN tbl_brand ON ads.brand_id = tbl_brand.bid
               WHERE ads.aid = :id";

$squery = $DB->query($single_sql, ['id' => $ad_id]);

if (empty($squery)) {
    echo json_encode(["status" => "error", "message" => "Badeecada lama helin."]);
    exit();
}

$product = $squery[0];

// 2. Soo qaad xogta Seller-ka (Sida magaca, telka, iyo goorta uu ku soo biiray)
$seller_sql = "SELECT id, uname, phone, show_phone, join_date, profile_img FROM tbl_ui_login WHERE id = :user_id";
$seller     = $DB->row($seller_sql, ['user_id' => $product['users']]);

echo json_encode([
    "status"  => "ok",
    "product" => $product,
    "seller"  => $seller ? $seller : null,
]);
