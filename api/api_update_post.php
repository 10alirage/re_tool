<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

include '../admin/php_files/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aid       = $_POST['aid'] ?? $_POST['id'] ?? '';
    $user_id   = $_POST['user_id'] ?? '';
    $cat       = $_POST['cat'] ?? $_POST['category_id'] ?? null;
    $subcat    = $_POST['subcat'] ?? $_POST['subcategory_id'] ?? null;
    $brand     = $_POST['brand'] ?? $_POST['brand_id'] ?? null;
    $title     = $_POST['title'] ?? $_POST['ads_title'] ?? '';
    $desc      = $_POST['desc'] ?? $_POST['description'] ?? '';
    $price     = $_POST['price'] ?? '';
    $state     = $_POST['state'] ?? $_POST['state_id'] ?? null;
    $city      = $_POST['city'] ?? $_POST['city_id'] ?? null;

    if (empty($aid) || empty($user_id)) {
        echo json_encode(["status" => "error", "message" => "Xayeysiiska ID ama User ID waa la waayay."]);
        exit();
    }

    if (empty($title) || empty($price)) {
        echo json_encode(["status" => "error", "message" => "Magaca iyo Qiimaha waa lagama maarmaan."]);
        exit();
    }

    // Hubi in xayeysiiska uu jiro kana pertenecen yahay user-kan
    $existing = $DB->query("SELECT aid, ads_img, featured_img FROM ads WHERE aid = :aid AND users = :uid", [
        'aid' => $aid,
        'uid' => $user_id
    ]);

    if (empty($existing)) {
        echo json_encode(["status" => "error", "message" => "Xayeysiiska lama helin ama ma lehid ruhsad aad ku bedesho."]);
        exit();
    }

    $ad_images    = $existing[0]['ads_img'] ?? '';
    $featured_img = $existing[0]['featured_img'] ?? '';

    // Handling new image upload if provided
    $uploaded_img = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploaded_img = $_FILES['image'];
    } elseif (isset($_FILES['ad_images']) && $_FILES['ad_images']['error'] === UPLOAD_ERR_OK) {
        $uploaded_img = $_FILES['ad_images'];
    }

    if ($uploaded_img) {
        $file_tmp   = $uploaded_img['tmp_name'];
        $file_name  = time() . '_' . basename($uploaded_img['name']);
        $target_dir = "../post-images/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($file_tmp, $target_file)) {
            $featured_img = $file_name;
            $ad_images    = $file_name;
        }
    }

    // Build update query dynamically or with nullable values
    $sql = "UPDATE ads SET 
                ads_title = :title,
                description = :desc,
                price = :price,
                featured_img = :featured_img,
                ads_img = :ads_img";

    $params = [
        'title'        => $title,
        'desc'         => $desc,
        'price'        => $price,
        'featured_img' => $featured_img,
        'ads_img'      => $ad_images,
        'aid'          => $aid,
        'uid'          => $user_id
    ];

    if ($cat !== null && $cat !== '') {
        $sql .= ", cat_id = :cat";
        $params['cat'] = $cat;
    }
    if ($subcat !== null && $subcat !== '') {
        $sql .= ", subcat_id = :subcat";
        $params['subcat'] = $subcat;
    }
    if ($brand !== null && $brand !== '') {
        $sql .= ", brand_id = :brand";
        $params['brand'] = $brand;
    }
    if ($state !== null && $state !== '') {
        $sql .= ", ad_state = :state";
        $params['state'] = $state;
    }
    if ($city !== null && $city !== '') {
        $sql .= ", ad_city = :city";
        $params['city'] = $city;
    }

    $sql .= " WHERE aid = :aid AND users = :uid";

    try {
        $result = $DB->query($sql, $params);
        if ($result !== false) {
            echo json_encode([
                "status"  => "success",
                "message" => "Xayeysiiska waa la cusboonaysiiyay si guul leh!"
            ]);
        } else {
            echo json_encode([
                "status"  => "error",
                "message" => "Waa lagu guuldareystay in la cusboonaysiiyo xayeysiiska."
            ]);
        }
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
