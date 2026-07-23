<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

if (! file_exists('../admin/php_files/config.php')) {
    echo json_encode([
        "success"  => false,
        "status"   => "error",
        "data"     => [],
        "products" => [],
        "count"    => 0,
        "message"  => "Database configuration file missing.",
    ]);
    exit;
}

include '../admin/php_files/config.php';

$base_url = "http://10.97.80.15/re_tool/";

try {
    $sql = "SELECT
                ads.aid,
                ads.cat_id,
                ads.ads_title,
                ads.description,
                ads.price,
                ads.price_type,
                ads.ads_date,
                ads.featured_img,
                ads.ads_status,
                ads.approve,
                ads.hide_by_admin,
                tbl_state.state_name,
                tbl_city.city_name,
                tbl_featured_ads.to_date
            FROM ads
            LEFT JOIN tbl_state
                ON tbl_state.state_id = ads.ad_state
            LEFT JOIN tbl_city
                ON tbl_city.city_id = ads.ad_city
            LEFT JOIN tbl_featured_ads
                ON tbl_featured_ads.post = ads.aid
                AND tbl_featured_ads.status = 1
            WHERE ads.ads_status = 1
              AND ads.approve = 1
              AND ads.hide_by_admin = 0
            ORDER BY ads.aid DESC";

    $result = $DB->query($sql);
    $items  = [];

    if (! empty($result)) {
        foreach ($result as $row) {
            $image_url = ! empty($row["featured_img"])
                ? $base_url . "post-images/" . $row["featured_img"]
                : $base_url . "post-images/default.png";

            $location = trim(($row["state_name"] ?? "") . ", " . ($row["city_name"] ?? ""), ", ");
            if ($location === "") {
                $location = "Mogadishu";
            }

            $isFeatured = (! empty($row["to_date"]) && $row["to_date"] >= date("Y-m-d"));

            $items[] = [
                "aid"            => (string) $row["aid"],
                "id"             => (string) $row["aid"],
                "catid"          => (string) ($row["cat_id"] ?? ""),
                "cat_id"         => (string) ($row["cat_id"] ?? ""),
                "title"          => $row["ads_title"] ?? "",
                "ads_title"      => $row["ads_title"] ?? "",
                "price"          => (string) ($row["price"] ?? "0"),
                "pricetype"      => isset($row["price_type"]) ? (string) $row["price_type"] : "",
                "price_type"     => isset($row["price_type"]) ? (string) $row["price_type"] : "",
                "description"    => $row["description"] ?? "",
                "adsdate"        => $row["ads_date"] ?? "",
                "ads_date"       => $row["ads_date"] ?? "",
                "img"            => $image_url,
                "image"          => $image_url,
                "full_image_url" => $image_url,
                "location"       => $location,
                "adcity"         => $row["city_name"] ?? "Mogadishu",
                "ad_city"        => $row["city_name"] ?? "Mogadishu",
                "isfeatured"     => $isFeatured,
                "is_featured"    => $isFeatured,
            ];
        }
    }

    echo json_encode([
        "success"  => true,
        "status"   => "success",
        "count"    => count($items),
        "data"     => $items,
        "products" => $items,
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

} catch (Exception $e) {
    echo json_encode([
        "success"  => false,
        "status"   => "error",
        "count"    => 0,
        "data"     => [],
        "products" => [],
        "message"  => "Database error",
        "debug"    => $e->getMessage(),
    ]);
}
