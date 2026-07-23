<?php
include 'config.php'; // Hubi inuu xiriirka database-ka halkan jiro

if (isset($_GET['id'])) {
    $report_id = $_GET['id'];

    // SQL-ka tirtirista dacwada gaarka ah
    $sql = "DELETE FROM reports WHERE report_id = :rid";

    $result = $DB->query($sql, ['rid' => $report_id]);

    if ($result) {
        // Markay tirtiranto, dib ugu celi boggii reports.php
        header("Location: ../reports.php?msg=success");
    } else {
        echo "Cillad ayaa dhacday intii tirtirista lagu jiray.";
    }
} else {
    // Haddii si toos ah loo soo galo faylka, dib u celi
    header("Location: ../reports.php");
}
