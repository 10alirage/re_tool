<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");

$host     = 'localhost';
$db_name  = 'ads'; // Beddel magaca database-kaaga hadduu ka duwan yahay
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Hubi in la keenay aid iyo status labadaba
    if (isset($_POST['aid']) && isset($_POST['status'])) {
        $aid    = $_POST['aid'];
        $status = $_POST['status'];

        // Cusboonaysii status-ka xayeysiiska
        $stmt = $pdo->prepare("UPDATE ads SET ads_status = ? WHERE aid = ?");
        $stmt->execute([$status, $aid]);

        if ($stmt->rowCount() > 0) {
            echo json_encode([
                "status"  => true,
                "message" => "Status-ka xayeysiiska si guul leh ayaa loo beddelay!",
            ]);
        } else {
            echo json_encode([
                "status"  => false,
                "message" => "Wax isbeddel ah ma dhicin ama ID-ga lama helin.",
            ]);
        }
    } else {
        echo json_encode([
            "status"  => false,
            "message" => "Fadlan soo gudbi aid iyo status labadaba.",
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        "status"  => false,
        "message" => "Database connection failed: " . $e->getMessage(),
    ]);
}
