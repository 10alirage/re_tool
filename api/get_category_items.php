<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

if (! file_exists('../admin/php_files/config.php')) {
    echo json_encode(["success" => false, "message" => "Config missing"]);
    exit;
}

include '../admin/php_files/config.php';

$cat_id = isset($_GET['cat_id']) ? intval($_GET['cat_id']) : 0;
$scheme   = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$host     = $_SERVER['HTTP_HOST'] ?? "localhost";
$base_url = "$scheme://$host/re_tool/";
$today    = date('Y-m-d');

try {
    $sql = "SELECT ads.aid, ads.ads_title, ads.price, ads.featured_img, ads.ads_date, ads.price_type, tbl_state.state_name, tbl_city.city_name, tbl_featured_ads.to_date
            FROM ads
            LEFT JOIN tbl_ui_login ON tbl_ui_login.id = ads.users
            LEFT JOIN tbl_state ON tbl_state.state_id = ads.ad_state
            LEFT JOIN tbl_city ON tbl_city.city_id = ads.ad_city
            LEFT JOIN tbl_featured_ads ON tbl_featured_ads.post = ads.aid AND (tbl_featured_ads.status = 1 OR tbl_featured_ads.status IS NULL)
            WHERE ads.cat_id = :id AND ads.ads_status = 1 AND ads.approve = 1 AND ads.hide_by_admin = 0
            ORDER BY (tbl_featured_ads.to_date IS NOT NULL AND tbl_featured_ads.to_date >= '$today') DESC, ads.aid DESC";

    $products = $DB->query($sql, ['id' => $cat_id]);
    $items    = [];

    if (! empty($products)) {
        foreach ($products as $row) {
            $image_url = ! empty($row["featured_img"])
                ? $base_url . "post-images/" . $row["featured_img"]
                : $base_url . "post-images/default.png";

            $location = trim(($row["state_name"] ?? "") . ", " . ($row["city_name"] ?? ""), ", ");
            if ($location === "") {
                $location = "Mogadishu";
            }

            $isFeatured = (! empty($row["to_date"]) && $row["to_date"] >= $today);

            $items[] = [
                "id"          => (string) $row["aid"],
                "aid"         => (string) $row["aid"],
                "title"       => $row["ads_title"] ?? "",
                "ads_title"   => $row["ads_title"] ?? "",
                "price"       => (string) ($row["price"] ?? "0"),
                "image"       => $image_url,
                "img"         => $image_url,
                "location"    => $location,
                "to_date"     => $row["to_date"] ?? null,
                "isfeatured"  => $isFeatured,
                "is_featured" => $isFeatured,
            ];
        }
    }

    echo json_encode([
        "success"  => true,
        "count"    => count($items),
        "products" => $items,
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
}
