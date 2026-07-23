<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "ads";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit();
}

$response = [];

// 1. ALL CATEGORIES
$cat_query              = "SELECT cid AS id, cat_name AS name, cat_img AS img FROM tbl_category ORDER BY cid DESC";
$cat_result             = $conn->query($cat_query);
$response['categories'] = [];

if ($cat_result) {
    while ($row = $cat_result->fetch_assoc()) {
        array_push($response['categories'], $row);
    }
}

// 2. JUST ADDED PRODUCTS (Muuqaalka Xaafada waxaa laga keenayaa tbl_city)
$prod_query           = "SELECT a.aid AS id, a.ads_title AS title, a.price, a.featured_img AS img, c.city_name AS location, a.ads_date AS date, a.ads_status AS status FROM ads a LEFT JOIN tbl_city c ON a.ad_city = c.city_id ORDER BY a.aid DESC LIMIT 10";
$prod_result          = $conn->query($prod_query);
$response['products'] = [];

if ($prod_result) {
    while ($row = $prod_result->fetch_assoc()) {
        array_push($response['products'], $row);
    }
}

echo json_encode($response, JSON_PRETTY_PRINT);

$conn->close();
