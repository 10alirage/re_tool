<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "ads";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    echo json_encode(["status" => false, "message" => "Database connection failed"]);
    exit();
}

$cat_id = isset($_GET['cat_id']) ? intval($_GET['cat_id']) : 0;

$query = "SELECT * FROM tbl_subcategory WHERE cat_id = ?";
$stmt  = $conn->prepare($query);
$stmt->bind_param("i", $cat_id);
$stmt->execute();
$result = $stmt->get_result();

$subcategories = [];
while ($row = $result->fetch_assoc()) {
    $subcategories[] = $row;
}

echo json_encode(["status" => true, "subcategories" => $subcategories], JSON_PRETTY_PRINT);

$conn->close();
