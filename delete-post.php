<?php
if (! session_id()) {session_start();}

if (! isset($_SESSION['uid'])) {
    header("Location: index.php");
    exit;
}

include 'admin/php_files/config.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $ad_id   = intval($_GET['id']);
    $user_id = $_SESSION['uid'];

    // delete only if owner
    $DB->query("DELETE FROM ads WHERE aid=:aid AND users=:uid", [
        'aid' => $ad_id,
        'uid' => $user_id,
    ]);
}

header("Location: my-ads.php");
