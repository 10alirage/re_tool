<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");

if (!file_exists('../admin/php_files/config.php')) {
    echo json_encode(["status" => "error", "success" => false, "message" => "Config missing"]);
    exit;
}

include '../admin/php_files/config.php';

$user_id = isset($_REQUEST['user_id']) ? intval($_REQUEST['user_id']) : 0;

if ($user_id <= 0) {
    echo json_encode(["status" => "error", "success" => false, "message" => "Invalid User ID"]);
    exit;
}

$fav_str = $DB->single('SELECT fav FROM tbl_ui_login WHERE id = :uid', ['uid' => $user_id]);
$fav_arr = [];
if (!empty($fav_str)) {
    $raw_arr = array_filter(explode(',', $fav_str));
    foreach ($raw_arr as $item) {
        $val = intval(trim($item));
        if ($val > 0 && !in_array($val, $fav_arr)) {
            $fav_arr[] = $val;
        }
    }
}

if (empty($fav_arr)) {
    echo json_encode([
        "status"     => "success",
        "success"    => true,
        "favourites" => [],
        "fav_ids"    => []
    ]);
    exit;
}

// Fetch products matching fav_ids
$base_url = "http://10.124.247.15:8000/re_tool/";
$today = date('Y-m-d');

// Build clean integer list for SQL query
$clean_ids = implode(',', array_map('intval', $fav_arr));
$sql = "SELECT ads.aid, ads.cat_id, ads.ads_title, ads.description, ads.price, ads.price_type,
               ads.ads_date, ads.featured_img, ads.ads_img, ads.ads_status, ads.approve, ads.hide_by_admin,
               tbl_state.state_name, tbl_city.city_name, tbl_featured_ads.to_date
        FROM ads
        LEFT JOIN tbl_state ON tbl_state.state_id = ads.ad_state
        LEFT JOIN tbl_city ON tbl_city.city_id = ads.ad_city
        LEFT JOIN tbl_featured_ads ON tbl_featured_ads.post = ads.aid
        WHERE ads.aid IN ($clean_ids) AND ads.ads_status = 1 AND ads.approve = 1 AND ads.hide_by_admin = 0
        ORDER BY ads.aid DESC";

$rows = $DB->query($sql);

$favourites = [];
if (!empty($rows)) {
    foreach ($rows as $row) {
        $f_img = !empty($row["featured_img"]) ? $row["featured_img"] : (!empty($row["ads_img"]) ? explode(',', $row["ads_img"])[0] : 'default.png');
        $image_url = $base_url . "post-images/" . trim($f_img);

        $location = trim(($row["state_name"] ?? "") . ", " . ($row["city_name"] ?? ""), ", ");
        if (empty($location)) {
            $location = "Mogadishu";
        }

        $isFeatured = false;
        if (!empty($row['to_date'])) {
            $toDateStr = date('Y-m-d', strtotime($row['to_date']));
            if ($toDateStr >= $today) {
                $isFeatured = true;
            }
        }

        $favourites[] = [
            "aid"            => (string)$row["aid"],
            "id"             => (string)$row["aid"],
            "cat_id"         => (string)($row["cat_id"] ?? ""),
            "title"          => $row["ads_title"] ?? "",
            "ads_title"      => $row["ads_title"] ?? "",
            "price"          => (string)($row["price"] ?? "0"),
            "price_type"     => isset($row["price_type"]) ? (string)$row["price_type"] : "",
            "description"    => $row["description"] ?? "",
            "ads_date"       => $row["ads_date"] ?? "",
            "date"           => $row["ads_date"] ?? "",
            "img"            => trim($f_img),
            "image"          => trim($f_img),
            "full_image_url" => $image_url,
            "location"       => $location,
            "ad_city"        => $row["city_name"] ?? "Mogadishu",
            "to_date"        => $row["to_date"] ?? null,
            "isfeatured"     => $isFeatured,
            "is_featured"    => $isFeatured,
            "is_favorite"    => true
        ];
    }
}

echo json_encode([
    "status"     => "success",
    "success"    => true,
    "favourites" => $favourites,
    "fav_ids"    => array_map('intval', $fav_arr)
]);
