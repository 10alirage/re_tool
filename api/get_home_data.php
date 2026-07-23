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

// Waxaan halkan ku dhex daayay $base_url-kaaga rasmiga ah
$base_url = "http://10.210.243.15/re_tool/";

$response = [
    "success"    => true,
    "status"     => "success",
    "banners"    => [], // Halkan waxaa ku dhacaya xogta banner-ka
    "categories" => [],
    "products"   => [],
    "count"      => 0,
];

try {
    // 1. QUERY-KA BANNERS (MIIISKA tbl_banner)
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
                "image" => $row["image"] ?? "", // Magaca sawirka oo kaliya (sida: 1766123945...jpg)
                "align" => $row["align"] ?? "left",
            ];
        }
    }

    // 2. QUERY-KA CATEGORIES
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

    // 3. QUERY-KA PRODUCTS / ADS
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
                    tbl_city.city_name
                  FROM ads
                  LEFT JOIN tbl_state
                    ON tbl_state.state_id = ads.ad_state
                  LEFT JOIN tbl_city
                    ON tbl_city.city_id = ads.ad_city
                  WHERE ads.ads_status = 1
                    AND ads.approve = 1
                    AND ads.hide_by_admin = 0
                  ORDER BY ads.aid DESC
                  LIMIT 10";

    $prod_result = $conn->query($prod_query);

    if ($prod_result) {
        while ($row = $prod_result->fetch_assoc()) {
            $image_url = ! empty($row["featured_img"])
                ? $base_url . "post-images/" . $row["featured_img"]
                : $base_url . "post-images/default.png";

            $location = trim(($row["state_name"] ?? "") . ", " . ($row["city_name"] ?? ""), ", ");
            if ($location === "") {
                $location = "Mogadishu";
            }

            $response["products"][] = [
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
                "isfeatured"     => false,
                "is_featured"    => false,
            ];
        }
    }

    $response["count"] = count($response["products"]);

    echo json_encode($response, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

} catch (Exception $e) {
    echo json_encode([
        "success"    => false,
        "status"     => "error",
        "banners"    => [],
        "categories" => [],
        "products"   => [],
        "count"      => 0,
        "message"    => "Database error",
        "debug"      => $e->getMessage(),
    ]);
}

$conn->close();
