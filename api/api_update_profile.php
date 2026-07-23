<?php
header('Content-Type: application/json');
include 'db.php'; // Faylkaaga xirriirka Database-ka

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userId    = $_POST['id'] ?? '';
    $showPhone = $_POST['show_phone'] ?? '';

    if (! empty($userId)) {
        // Beddel magaca 'users' iyo 'show_phone' haddii ay kaga duwan yihiin database-kaaga
        $sql = "UPDATE users SET show_phone = '$showPhone' WHERE id = '$userId'";

        if ($conn->query($sql) === true) {
            echo json_encode(["status" => "success", "message" => "Phone setting updated successfully!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Database error: " . $conn->error]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "User ID is missing!"]);
    }
}
