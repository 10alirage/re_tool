<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");

// Ku xirnaanshaha Database-ka si toos ah (Beddel magaca database-ka haddii uusan aheyn 'ads')
$host     = 'localhost';
$db_name  = 'ads';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_GET['user_id']) && ! empty($_GET['user_id'])) {
        $user_id = $_GET['user_id'];

        // Query sahlan oo soo jiidaya xayeysiisyada user-ka adigoo ka badbaadaya JOIN-ka dhibka wata
        $stmt = $pdo->prepare("SELECT aid, ads_title, ads_img, featured_img, description, price, ads_date, deactive_date, ads_status, users, hide_by_admin, approve FROM ads WHERE users = ? ORDER BY aid DESC");
        $stmt->execute([$user_id]);
        $ads = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
