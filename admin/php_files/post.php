<?php
include 'config.php';

if (isset($_POST['post_id'])) {
    $id     = $_POST['post_id'];
    $result = $DB->query('SELECT ads_img FROM ads WHERE aid=:id', ['id' => $id]);
    $output = '';
    if (! empty($result)) {
        foreach ($result as $row) {
            $images = array_filter(explode(',', $row['ads_img']));
            $count  = count($images);
            for ($i = 0; $i < $count; $i++) {
                $output .= '<img src="../post-images/' . $images[$i] . '">';
            }
        }
    }
    echo $output;exit;

} elseif (isset($_POST['user_id'])) {
    $id     = $_POST['user_id'];
    $result = $DB->query('SELECT tbl_ui_login.uname,tbl_ui_login.phone,tbl_ui_login.email,tbl_ui_login.join_date,tbl_state.state_name,tbl_city.city_name FROM tbl_ui_login LEFT JOIN tbl_state ON tbl_state.state_id = tbl_ui_login.state_id JOIN tbl_city ON tbl_city.city_id = tbl_ui_login.city_id  WHERE tbl_ui_login.id=:id', ['id' => $id]);
    $output = '';
    if (! empty($result)) {
        foreach ($result as $row) {
            $output .= '<table class="table table-bordered">
                        <tr>
                            <td>User Name</td>
                            <td>' . $row['uname'] . '</td>
                        </tr>
                        <tr>
                            <td>User Email</td>
                            <td>' . $row['email'] . '</td>
                        </tr>
                        <tr>
                            <td>User Phone</td>
                            <td>' . $row['phone'] . '</td>
                        </tr>
                        <tr>
                            <td>City</td>
                            <td>' . $row['city_name'] . '</td>
                        </tr>
                        <tr>
                            <td>State</td>
                            <td>' . $row['state_name'] . '</td>
                        </tr>
                        <tr>
                            <td>Join Date</td>
                            <td>' . date('d M, Y', strtotime($row['join_date'])) . '</td>
                        </tr>
                        </table>';
        }
    }
    echo $output;exit;

} elseif (isset($_POST['delete_ad'])) {
    $aid = intval($_POST['delete_ad']);
    if ($aid > 0) {
        // Get both featured_img and ads_img before deleting
        $row = $DB->query('SELECT featured_img, ads_img FROM ads WHERE aid=:id', ['id' => $aid]);

        $featured_img = '';
        $ads_imgs     = [];

        if (! empty($row)) {
            $featured_img = $row[0]['featured_img'];
            $ads_imgs     = array_filter(explode(',', $row[0]['ads_img']));
        }

        // Delete related featured ad first
        $DB->query('DELETE FROM tbl_featured_ads WHERE post=:id', ['id' => $aid]);

        // Delete the post
        $result = $DB->query('DELETE FROM ads WHERE aid=:id', ['id' => $aid]);

        if ($result) {
            // Delete featured image
            if (! empty($featured_img)) {
                $path = '../../post-images/' . $featured_img;
                if (file_exists($path)) {
                    unlink($path);
                }

            }
            // Delete all gallery images
            foreach ($ads_imgs as $img) {
                $path = '../../post-images/' . trim($img);
                if (file_exists($path)) {
                    unlink($path);
                }

            }
            echo 'true';
        } else {
            echo 'false';
        }
    } else {
        echo 'false';
    }
    exit;
}
