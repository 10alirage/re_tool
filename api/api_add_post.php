<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

include '../admin/php_files/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id   = $_POST['user_id'] ?? '';
    $cat       = $_POST['cat'] ?? '';
    $subcat    = $_POST['subcat'] ?? '';
    $brand     = $_POST['brand'] ?? null;
    $title     = $_POST['title'] ?? '';
    $desc      = $_POST['desc'] ?? '';
    $price     = $_POST['price'] ?? '';
    $state     = $_POST['state'] ?? '';
    $city      = $_POST['city'] ?? '';
    $ad_images = $_POST['ad_images'] ?? '';

    if (! empty($user_id) && ! empty($title) && ! empty($price)) {
        // Sawirka koowaad ka soo qaado liiska haddii sawiro badan la geliyo
        $images_arr   = explode(',', rtrim($ad_images, ','));
        $featured_img = $images_arr[0] ?? '';
        $ads_img      = $ad_images; // Halka gawaarida/alaabta sawiradooda lagu kaydiyo

        // Galiya xogta miiska 'ads' adigoo adeegsanaya tiirarkaaga saxda ah
        $sql = "INSERT INTO ads (ads_title, ads_img, featured_img, description, price, ads_date, cat_id, subcat_id, brand_id, users, ad_state, ad_city, ads_status)
                VALUES (:title, :ads_img, :featured_img, :description, :price, CURDATE(), :cat_id, :subcat_id, :brand_id, :users, :ad_state, :ad_city, 1)";

        try {
            $stmt   = $DB->getConnection()->prepare($sql);
            $result = $stmt->execute([
                ':title'        => $title,
                ':ads_img'      => $ads_img,
                ':featured_img' => $featured_img,
                ':description'  => $desc,
                ':price'        => $price,
                ':cat_id'       => $cat,
                ':subcat_id'    => $subcat,
                ':brand_id'     => $brand,
                ':users'        => $user_id,
                ':ad_state'     => $state,
                ':ad_city'      => $city,
            ]);

            if ($result) {
                echo json_encode(["status" => "success", "message" => "Ad posted successfully"]);
            } else {
                echo json_encode(["status" => "failed", "message" => "Failed to post ad"]);
            }
        } catch (Exception $e) {
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Required fields are missing"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
