<?php
header('Content-Type: application/json');

include '../admin/php_files/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Invalid request method',
    ]);
    exit;
}

$userId   = $_POST['id'] ?? '';
$currPass = $_POST['currpass'] ?? '';
$newPass  = $_POST['newpass'] ?? '';

if (empty($userId) || empty($currPass) || empty($newPass)) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'All fields are required',
    ]);
    exit;
}

try {
    // Hubi user-ka iyo password-ka hadda jira (iyadoo la isticmaalayo md5)
    $user = $DB->single(
        "SELECT * FROM tbl_ui_login
         WHERE id = :id
         AND pass = :pass",
        [
            'id'   => $userId,
            'pass' => md5($currPass),
        ]
    );

    if (! $user || ! is_array($user)) {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Current password is incorrect',
        ]);
        exit;
    }

    // Cusboonaysii password-ka cusub ee database-ka (oo loo badalay md5)
    $DB->query(
        "UPDATE tbl_ui_login
         SET pass = :pass
         WHERE id = :id",
        [
            'pass' => md5($newPass),
            'id'   => $userId,
        ]
    );

    echo json_encode([
        'status'  => 'success',
        'message' => 'Password changed successfully',
    ]);

} catch (Exception $e) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Database error: ' . $e->getMessage(),
    ]);
}
