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
