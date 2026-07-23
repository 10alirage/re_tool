<?php
include 'config.php';

if (isset($_POST['img_name']) && isset($_POST['post_id'])) {
    $img_name = $_POST['img_name'];
    $post_id  = $_POST['post_id'];

    // 1. Soo saar sawiradii hore
    $res        = $DB->query('SELECT ads_img FROM ads WHERE aid=:id', ['id' => $post_id]);
    $old_images = explode(',', $res[0]['ads_img']);

    // 2. Ka saar sawirka aan rabno inaan tirtirno
    $new_images         = array_diff($old_images, [$img_name]);
    $updated_img_string = implode(',', $new_images);

    // 3. Update Database-ka
    $DB->query('UPDATE ads SET ads_img=:img WHERE aid=:id',
        ['img' => $updated_img_string, 'id' => $post_id]);

    // 4. Ka tirtir folder-ka
    if (file_exists("../post-images/" . $img_name)) {
        unlink("../post-images/" . $img_name);
    }

    echo "success";
}
