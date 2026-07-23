<?php

session_start();

include 'config.php';

/* CHECK ID */
if (! isset($_GET['id']) || ! is_numeric($_GET['id'])) {
    die("Invalid Ad ID");
}

$ad_id = (int) $_GET['id'];

/* GET IMAGE FIRST */
$getAd = $DB->row(
    "SELECT featured_img, ads_img FROM ads WHERE aid = :id",
    ['id' => $ad_id]
);

if ($getAd) {

    /* DELETE FEATURE IMAGE */
    if (! empty($getAd['featured_img'])) {

        $featurePath = "../../post-images/" . $getAd['featured_img'];

        if (file_exists($featurePath)) {
            unlink($featurePath);
        }
    }

    /* DELETE MULTIPLE IMAGES */
    if (! empty($getAd['ads_img'])) {

        $images = explode(",", $getAd['ads_img']);

        foreach ($images as $img) {

            $img = trim($img);

            $imgPath = "../../post-images/" . $img;

            if (file_exists($imgPath)) {
                unlink($imgPath);
            }
        }
    }

    /* DELETE DATABASE RECORD */
    $DB->query(
        "DELETE FROM ads WHERE aid = :id",
        ['id' => $ad_id]
    );
}

/* REDIRECT */
header("Location: ../post.php?msg=deleted");
exit;
