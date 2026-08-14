<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$host     = 'localhost';
$db_name  = 'ads';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_GET['user_id']) && !empty($_GET['user_id'])) {
        $user_id = $_GET['user_id'];

        $sql = "SELECT 
                    ads.aid, 
                    ads.ads_title, 
                    ads.ads_img, 
                    ads.featured_img, 
                    ads.description, 
                    ads.price, 
                    ads.ads_date, 
                    ads.deactive_date, 
                    ads.cat_id,
                    ads.subcat_id,
                    ads.brand_id,
                    ads.ad_state,
                    ads.ad_city,
                    ads.ads_status, 
                    ads.users, 
                    ads.hide_by_admin, 
                    ads.approve,
                    tbl_featured_ads.from_date,
                    tbl_featured_ads.to_date
                FROM ads 
                LEFT JOIN tbl_featured_ads ON tbl_featured_ads.post = ads.aid
                WHERE ads.users = ? 
                ORDER BY ads.aid DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $ads = [];
        $today = date('Y-m-d');

        foreach ($rows as $row) {
            $is_featured = false;
            if (!empty($row['to_date'])) {
                $toDateStr = date('Y-m-d', strtotime($row['to_date']));
                if ($toDateStr >= $today) {
                    $is_featured = true;
                }
            }
            $row['is_featured'] = $is_featured;
            $row['isfeatured']  = $is_featured;
            $ads[] = $row;
        }

        if ($ads) {
            echo json_encode([
                "status" => true,
                "data"   => $ads,
            ]);
        } else {
            echo json_encode([
                "status"  => false,
                "message" => "No ads found for this user",
                "data"    => [],
            ]);
        }
    } else {
        echo json_encode([
            "status"  => false,
            "message" => "User ID is required",
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        "status"  => false,
        "message" => "Database connection failed: " . $e->getMessage(),
    ]);
}
