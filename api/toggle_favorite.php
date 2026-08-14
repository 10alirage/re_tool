<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET");

if (!file_exists('../admin/php_files/config.php')) {
    echo json_encode(["status" => "error", "success" => false, "message" => "Config missing"]);
    exit;
}

include '../admin/php_files/config.php';

$user_id = isset($_REQUEST['user_id']) ? intval($_REQUEST['user_id']) : 0;
$post_id = isset($_REQUEST['post_id']) ? intval($_REQUEST['post_id']) : (isset($_REQUEST['ad_id']) ? intval($_REQUEST['ad_id']) : 0);

if ($user_id <= 0 || $post_id <= 0) {
    echo json_encode(["status" => "error", "success" => false, "message" => "Invalid User ID or Post ID"]);
    exit;
}

// Fetch current fav string from database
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

$is_favorite = false;
if (in_array($post_id, $fav_arr)) {
    // Remove post_id
    $fav_arr = array_values(array_diff($fav_arr, [$post_id]));
    $is_favorite = false;
    $message = "Xayeysiiska waa ka saartay Favourites-kaaga.";
} else {
    // Add post_id
    $fav_arr[] = $post_id;
    $is_favorite = true;
    $message = "Xayeysiiska waa ku dartay Favourites-kaaga.";
}

// Save back to DB
$new_fav_str = !empty($fav_arr) ? implode(',', $fav_arr) . ',' : '';
$DB->query('UPDATE tbl_ui_login SET fav = :fav WHERE id = :id', [
    'fav' => $new_fav_str,
    'id'  => $user_id
]);

echo json_encode([
    "status"      => "success",
    "success"     => true,
    "is_favorite" => $is_favorite,
    "message"     => $message,
    "fav_ids"     => array_map('intval', $fav_arr)
]);
