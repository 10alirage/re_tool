<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "ads"; // Hubi magaca database-kaaga

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    echo json_encode(["status" => false, "message" => "Database connection failed"]);
    exit();
}

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

$query = "SELECT a.aid, a.ads_title, a.ads_img, a.featured_img, a.description, a.price, a.ads_date, a.deactive_date, a.ads_status, a.users, a.hide_by_admin, a.approve, c.to_date
          FROM ads a
          LEFT JOIN tbl_featured_ads c ON c.post = a.aid
          WHERE a.users = ?
          ORDER BY a.aid DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$ads = [];
while ($row = $result->fetch_assoc()) {
    $ads[] = $row;
}

echo json_encode(["status" => true, "data" => $ads], JSON_PRETTY_PRINT);

$conn->close();
