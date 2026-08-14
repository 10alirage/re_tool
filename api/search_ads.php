<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");

if (!file_exists('../admin/php_files/config.php')) {
    echo json_encode([
        "success" => false,
        "message" => "Config missing"
    ]);
    exit;
}

include '../admin/php_files/config.php';

$query_param = isset($_GET['query']) ? trim($_GET['query']) : (isset($_GET['q']) ? trim($_GET['q']) : (isset($_POST['query']) ? trim($_POST['query']) : ''));

$scheme   = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$host     = $_SERVER['HTTP_HOST'] ?? "localhost";
$base_url = "$scheme://$host/re_tool/";
$today    = date('Y-m-d');

if (empty($query_param)) {
    echo json_encode([
        "success"  => true,
        "query"    => "",
        "count"    => 0,
        "products" => []
    ]);
    exit;
}

try {
    $search_term = "%" . $query_param . "%";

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
                tbl_category.cat_name,
                tbl_featured_ads.to_date
            FROM ads
            LEFT JOIN tbl_state 
                ON tbl_state.state_id = ads.ad_state
            LEFT JOIN tbl_city 
                ON tbl_city.city_id = ads.ad_city
            LEFT JOIN tbl_category 
                ON tbl_category.cid = ads.cat_id
            LEFT JOIN tbl_subcategory 
                ON tbl_subcategory.sid = ads.subcat_id
            LEFT JOIN tbl_featured_ads 
                ON tbl_featured_ads.post = ads.aid 
               AND (tbl_featured_ads.status = 1 OR tbl_featured_ads.status IS NULL)
            WHERE ads.ads_status = 1 
              AND ads.approve = 1 
              AND ads.hide_by_admin = 0
              AND (
                  ads.ads_title LIKE :search1 OR 
                  ads.description LIKE :search2 OR 
                  tbl_category.cat_name LIKE :search3 OR
                  tbl_subcategory.subcat_name LIKE :search4
              )
            ORDER BY (tbl_featured_ads.to_date IS NOT NULL AND tbl_featured_ads.to_date >= '$today') DESC, ads.aid DESC";

    $params = [
        'search1' => $search_term,
        'search2' => $search_term,
        'search3' => $search_term,
        'search4' => $search_term
    ];

    $products = $DB->query($sql, $params);
    $items    = [];

    if (!empty($products)) {
        foreach ($products as $row) {
            $first_img = !empty($row["featured_img"]) ? trim(explode(',', $row["featured_img"])[0]) : '';
            $image_url = !empty($first_img)
                ? $base_url . "post-images/" . $first_img
                : $base_url . "post-images/default.png";

            $location = trim(($row["state_name"] ?? "") . ", " . ($row["city_name"] ?? ""), ", ");
            if ($location === "") {
                $location = "Mogadishu";
            }

            $isFeatured = (!empty($row["to_date"]) && $row["to_date"] >= $today);

            $items[] = [
                "id"          => (string) $row["aid"],
                "aid"         => (string) $row["aid"],
                "cat_id"      => (string) ($row["cat_id"] ?? ""),
                "title"       => $row["ads_title"] ?? "",
                "ads_title"   => $row["ads_title"] ?? "",
                "price"       => (string) ($row["price"] ?? "0"),
                "description" => $row["description"] ?? "",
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
        "query"    => $query_param,
        "count"    => count($items),
        "products" => $items,
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

} catch (Exception $e) {
    echo json_encode([
        "success" => false, 
        "message" => "Database search error: " . $e->getMessage()
    ]);
}
