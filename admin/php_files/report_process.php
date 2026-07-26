<?php
include 'config.php'; // Xiriirka database-ka

if (isset($_POST['submit_report'])) {
    $ad_id   = $_POST['ad_id'];
    $user_id = $_POST['user_id'];
    $reason  = $_POST['report_reason'];
    $desc    = $_POST['report_desc'];
    $date    = date("Y-m-d");

    // Hubi haddii table-ka 'reports' uu jiro, haddii kale waa inaad ku darto PHPMyAdmin
    $sql = "INSERT INTO reports (post_id, user_id, report_reason, report_desc, report_date)
        VALUES (:pid, :uid, :reason, :rdesc, :rdate)";

    $result = $DB->query($sql, [
        'pid'    => $ad_id,
        'uid'    => $user_id,
        'reason' => $reason,
        'rdesc'  => $desc,
        'rdate'  => $date,
    ]);

    if ($result) {
        // Dib ugu celi bogga ad-ka markay guulaysato
        header("Location: ../../single.php?ad_id=" . (int)$ad_id);
        exit;
    } else {
        echo "Waxaa dhacay khalad xagga database-ka ah.";
    }
}
