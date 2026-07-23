<?php
include 'php_files/config.php';

if (isset($_POST['action']) && $_POST['action'] == 'delete_ad') {
    $aid = $_POST['aid'];

    // 1. Tirtir sawirka
    $img = $DB->single("SELECT featured_img FROM ads WHERE aid = :id", ['id' => $aid]);
    if ($img && file_exists('../post-images/' . $img)) {
        unlink('../post-images/' . $img);
    }

    // 2. Tirtir Database-ka
    $delete = $DB->query("DELETE FROM ads WHERE aid = :id", ['id' => $aid]);

    if ($delete) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
    exit;
}
