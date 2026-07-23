<?php
include '../admin/php_files/config.php';
header('Content-Type: application/json');

// 1. Qaybta States: Haddii loo soo diro get_states=1
if (isset($_GET['get_states']) && $_GET['get_states'] == 1) {
    $sql    = "SELECT state_id, state_name FROM tbl_state";
    $result = $DB->query($sql);

    $states = [];
    if ($result) {
        foreach ($result as $row) {
            $states[] = [
                "state_id"   => $row['state_id'],
                "state_name" => $row['state_name'],
            ];
        }
    }
    echo json_encode($states);
    exit; // Waa muhiim in la joojiyo ka dib markii xogta la soo saaro
}

// 2. Qaybta Cities: Haddii loo soo diro state_id
if (isset($_GET['state_id']) && ! empty($_GET['state_id'])) {
    $state_id = $_GET['state_id'];
    $sql      = "SELECT city_id, city_name FROM tbl_city WHERE state_id = ?";
    $result   = $DB->query($sql, [$state_id]);

    $cities = [];
    if ($result) {
        foreach ($result as $row) {
            $cities[] = [
                "id"   => $row['city_id'],
                "name" => $row['city_name'],
            ];
        }
    }
    echo json_encode($cities);
    exit;
}

// Haddii kale, soo celi liis madhan
echo json_encode([]);
