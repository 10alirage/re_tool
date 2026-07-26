<?php
header("Content-Type: application/json");

// Ku hagaaji waddadan halka uu dhab ahaantii ku jiro folder-ka admin ama class-kaaga
// Tusaale ahaan haddii admin uu toos ugu jiro re_tool/admin:
include "../admin/class/Config.class.php";
include "../admin/class/Database.class.php";

// Waxaan ka helaynaa user_id-ga mobile app-ku soo dirayo
$user_id = isset($_POST['user_id']) ? $_POST['user_id'] : (isset($_GET['user_id']) ? $_GET['user_id'] : null);

if (! $user_id) {
    echo json_encode(["status" => "error", "message" => "User ID is required"]);
    exit();
}

$db = new Database();
// Weydii database-ka alaabta uu user-kani soo geliyay (Hubi in magaca miiskaagu yahay tbl_ads ama mid kale oo sax ah)
$ads = $db->select("SELECT * FROM tbl_ads WHERE user_id = ?", [$user_id]);

if ($ads && count($ads) > 0) {
    echo json_encode(["status" => "success", "data" => $ads]);
} else {
    echo json_encode(["status" => "empty", "message" => "No ads found"]);
}
