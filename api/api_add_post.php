<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

include '../admin/php_files/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id   = $_POST['user_id'] ?? '';
    $cat       = $_POST['cat'] ?? $_POST['category_id'] ?? '';
    $subcat    = $_POST['subcat'] ?? $_POST['subcategory_id'] ?? '';
    $brand     = $_POST['brand'] ?? null;
    $title     = $_POST['title'] ?? '';
    $desc      = $_POST['desc'] ?? $_POST['description'] ?? '';
    $price     = $_POST['price'] ?? '';
    $state     = $_POST['state'] ?? $_POST['state_id'] ?? '';
    $city      = $_POST['city'] ?? $_POST['city_id'] ?? '';
    $ad_images = $_POST['ad_images'] ?? '';

    // Handle image file upload if uploaded directly via multipart form
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_name = time() . '_' . basename($_FILES['image']['name']);
        $target_dir = "../post-images/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($file_tmp, $target_file)) {
            $ad_images = $file_name;
        }
    } else if (isset($_FILES['ad_images']) && $_FILES['ad_images']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['ad_images']['tmp_name'];
        $file_name = time() . '_' . basename($_FILES['ad_images']['name']);
        $target_dir = "../post-images/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($file_tmp, $target_file)) {
            $ad_images = $file_name;
        }
    }

    if (! empty($user_id) && ! empty($title) && ! empty($price)) {
        // Hubi in isticmaalaha la xaqiijiyay (is_verified == 1)
        $userCheck = $DB->query("SELECT is_verified FROM tbl_ui_login WHERE id = :uid", ['uid' => $user_id]);
        if (empty($userCheck) || (string)($userCheck[0]['is_verified'] ?? '0') !== '1') {
            echo json_encode([
                "status"  => "error",
                "message" => "Account-kaaga weli ma xaqiijin maamulaha (Verification Pending). Ma soo dhigi kartid post ilaa laga ansixiyo."
            ]);
            exit();
        }

        // Hubi in ardaygu leeyahay Active Subscription (tbl_subscriptions)
        $subCheck = $DB->query(
            "SELECT sub_id FROM tbl_subscriptions WHERE user_id = :uid AND status = 'active' AND expiry_date >= NOW() LIMIT 1",
            ['uid' => $user_id]
        );
        if (empty($subCheck)) {
            echo json_encode([
                "status"      => "error",
                "require_sub" => true,
                "message"     => "Waxaad u baahan tahay Rukumashada Sanadlaha ah ($2.00) si aad post cusub u soo dhigto. Fadlan bixi lacagta rukumashada."
            ]);
            exit();
        }

        // Nadiifi oo ka saar URL-kasta oo dheeraad ah haddii uu soo raaco
        $clean_img_input = trim($ad_images);

        // Kala sooc sawirada haddii ay badan yihiin (comma-separated)
        $images_arr    = explode(',', rtrim($clean_img_input, ','));
        $first_img_raw = $images_arr[0] ?? '';

        // Isticmaal basename si loo hubiyo in magaca saafi ah oo kaliya (tusaale: file.jpg) la keydiyo
        $featured_img = basename($first_img_raw);

        $processed_images = [];
        foreach ($images_arr as $img) {
            if (! empty(trim($img))) {
                $processed_images[] = basename(trim($img));
            }
        }
        $ads_img = implode(',', $processed_images);

        // Galiya xogta miiska 'ads' adigoo adeegsanaya tiirarkaaga saxda ah
        $sql = "INSERT INTO ads (ads_title, ads_img, featured_img, description, price, ads_date, cat_id, subcat_id, brand_id, users, ad_state, ad_city, ads_status, approve, hide_by_admin)
                VALUES (:title, :ads_img, :featured_img, :description, :price, CURDATE(), :cat_id, :subcat_id, :brand_id, :users, :ad_state, :ad_city, 1, 1, 0)";

        try {
            $result = $DB->query($sql, [
                'title'        => $title,
                'ads_img'      => $ads_img,
                'featured_img' => $featured_img,
                'description'  => $desc,
                'price'        => $price,
                'cat_id'       => $cat,
                'subcat_id'    => $subcat,
                'brand_id'     => $brand,
                'users'        => $user_id,
                'ad_state'     => $state,
                'ad_city'      => $city,
            ]);

            if ($result !== false && $result !== null) {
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

