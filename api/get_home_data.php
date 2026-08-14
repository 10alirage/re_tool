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
    echo json_encode([
        "success" => false,
        "status"  => "error",
        "message" => "Database connection failed",
    ]);
    exit();
}

$scheme   = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$host     = $_SERVER['HTTP_HOST'] ?? "localhost";
$base_url = "$scheme://$host/re_tool/";

$response = [
    "success"           => true,
    "status"            => "success",
    "banners"           => [],
    "categories"        => [],
    "featured_products" => [],
    "products"          => [],
    "count"             => 0,
];

try {
    // 1. QUERY BANNERS
    $banner_query = "SELECT id, title, descr, image, align, status
                     FROM tbl_banner
                     WHERE status = 1
                     ORDER BY id DESC";
    $banner_result = $conn->query($banner_query);

    if ($banner_result) {
        while ($row = $banner_result->fetch_assoc()) {
            $response["banners"][] = [
                "id"    => (string) $row["id"],
                "title" => $row["title"] ?? "",
                "descr" => $row["descr"] ?? "",
                "image" => $row["image"] ?? "",
                "align" => $row["align"] ?? "left",
            ];
        }
    }

    // 2. QUERY CATEGORIES
    $cat_query = "SELECT
                    cid AS id,
                    cat_name AS name,
                    cat_img AS img
                  FROM tbl_category
                  ORDER BY cid DESC";
    $cat_result = $conn->query($cat_query);

    if ($cat_result) {
        while ($row = $cat_result->fetch_assoc()) {
            $response["categories"][] = [
                "id"   => (string) $row["id"],
                "name" => $row["name"] ?? "",
                "img"  => $row["img"] ?? "",
            ];
        }
    }

    // 3. QUERY PRODUCTS (Prioritizing Active Featured Ads)
    $today = date('Y-m-d');
    $prod_query = "SELECT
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
                   AND (tbl_featured_ads.status = 1 OR tbl_featured_ads.status IS NULL)
                  WHERE ads.ads_status = 1
                    AND ads.approve = 1
                    AND ads.hide_by_admin = 0
                  ORDER BY (tbl_featured_ads.to_date IS NOT NULL AND tbl_featured_ads.to_date >= '$today') DESC, ads.aid DESC
                  LIMIT 20";

    $prod_result = $conn->query($prod_query);

    if ($prod_result) {
        while ($row = $prod_result->fetch_assoc()) {
            $image_url = !empty($row["featured_img"])
                ? $base_url . "post-images/" . $row["featured_img"]
                : $base_url . "post-images/default.png";

            $location = trim(($row["state_name"] ?? "") . ", " . ($row["city_name"] ?? ""), ", ");
            if ($location === "") {
                $location = "Mogadishu";
            }

            $isFeatured = false;
            if (!empty($row['to_date'])) {
                $toDateStr = date('Y-m-d', strtotime($row['to_date']));
                if ($toDateStr >= $today) {
                    $isFeatured = true;
                }
            }

            $productItem = [
                "aid"            => (string) $row["aid"],
                "id"             => (string) $row["aid"],
                "cat_id"         => (string) ($row["cat_id"] ?? ""),
                "title"          => $row["ads_title"] ?? "",
                "ads_title"      => $row["ads_title"] ?? "",
                "price"          => (string) ($row["price"] ?? "0"),
                "price_type"     => isset($row["price_type"]) ? (string) $row["price_type"] : "",
                "description"    => $row["description"] ?? "",
                "ads_date"       => $row["ads_date"] ?? "",
                "date"           => $row["ads_date"] ?? "",
                "img"            => $image_url,
                "image"          => $image_url,
                "full_image_url" => $image_url,
                "location"       => $location,
                "ad_city"        => $row["city_name"] ?? "Mogadishu",
                "to_date"        => $row["to_date"] ?? null,
                "isfeatured"     => $isFeatured,
                "is_featured"    => $isFeatured,
            ];

            $response["products"][] = $productItem;

            if ($isFeatured) {
                $response["featured_products"][] = $productItem;
            }
        }
    }

    $response["count"] = count($response["products"]);

    echo json_encode($response, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

} catch (Exception $e) {
    echo json_encode([
        "success"           => false,
        "status"            => "error",
        "banners"           => [],
        "categories"        => [],
        "featured_products" => [],
        "products"          => [],
        "count"             => 0,
        "message"           => "Database error",
        "debug"             => $e->getMessage(),
    ]);
}

$conn->close();
