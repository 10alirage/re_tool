<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$host     = "localhost";
$db_name  = "re_tool_db";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=" . $host . ";dbname=" . $db_name, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Filtered strictly by Admin decisions
    $sql = "SELECT aid, ads_title, price, featured_img FROM ads
            WHERE ads_status = 1
            AND approve = 1
            AND hide_by_admin = 0
            ORDER BY aid DESC LIMIT 20";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $products = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // We structure keys to explicitly match what Flutter builds expect
        $products[] = [
            "aid"   => $row['aid'],
            "title" => $row['ads_title'],
            "price" => $row['price'],
            "image" => ! empty($row['featured_img']) ? $row['featured_img'] : 'default.png',
        ];
    }

    echo json_encode($products);

} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
