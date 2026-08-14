<?php
include '../config.php';

if (isset($_POST['user']) && isset($_POST['userSt'])) {
    $id     = validate($_POST['user']);
    $status = validate($_POST['userSt']);

    if ($status == '1') {
        $result = $DB->query('UPDATE tbl_ui_login SET status=:status WHERE id=:id', ['status' => '0', 'id' => $id]);
    } else {
        $result = $DB->query('UPDATE tbl_ui_login SET status=:status WHERE id=:id', ['status' => '1', 'id' => $id]);
    }
    if ($result == '1') {
        echo 'true';exit;
    } else {
        echo 'Data Not Modified';exit;
    }
}

if (isset($_POST['verifyStudent']) && isset($_POST['user'])) {
    $id     = validate($_POST['user']);
    $status = isset($_POST['status']) ? validate($_POST['status']) : null;

    if ($status !== null) {
        $new_status = ($status == '1') ? 0 : 1;
    } else {
        $current = $DB->single('SELECT is_verified FROM tbl_ui_login WHERE id=:id', ['id' => $id]);
        $new_status = ($current == 1) ? 0 : 1;
    }

    $result = $DB->query('UPDATE tbl_ui_login SET is_verified=:status WHERE id=:id', ['status' => $new_status, 'id' => $id]);
    if ($result == '1') {
        echo 'true'; exit;
    } else {
        echo 'Data Not Modified'; exit;
    }
}
