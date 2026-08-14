<?php
    if (! session_id()) {session_start();} // check session started
    if (! file_exists('admin/php_files/config.php')) {
    header("Location: install/");
    die();
    }
    include 'admin/php_files/config.php'; // db connection

    if (! isset($_SESSION['uid']) || empty($_SESSION['uid'])) { // check session exists
    header("Location: " . siteUrl);
    exit;
    }

    $title = $DB->single('SELECT site_title FROM tbl_settings');                               // fetch title
    $title = (isset($_SESSION['username']) ? $_SESSION['username'] : 'User') . ' | ' . $title; // dynamic title

    include 'header.php'; // include header
?>
<div id="main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="page-heading">
                    <h3>My Ads</h3>
                </div>
                <div class="single-box">
                    <?php if (isset($_SESSION['payment_success'])) { ?>
                        <div class="alert alert-success">
                            <i class="fa fa-check-circle"></i> <?php echo htmlspecialchars($_SESSION['payment_success']); unset($_SESSION['payment_success']); ?>
                        </div>
                    <?php } ?>
                    <?php if (isset($_SESSION['payment_error'])) { ?>
                        <div class="alert alert-danger">
                            <i class="fa fa-exclamation-triangle"></i> <?php echo htmlspecialchars($_SESSION['payment_error']); unset($_SESSION['payment_error']); ?>
                        </div>
                    <?php } ?>
                    <?php
                        $result = $DB->query('SELECT ads.aid,ads.ads_title,ads.ads_img,ads.featured_img,ads.description,ads.price,ads.ads_date,ads.deactive_date,ads.ads_status,ads.users,ads.hide_by_admin,ads.approve,tbl_featured_ads.to_date FROM ads LEFT JOIN tbl_featured_ads ON tbl_featured_ads.post = ads.aid WHERE users=:user ORDER BY aid DESC', ['user' => $_SESSION['uid']]);
                        if (isset($result) && ! empty($result)) {
                        foreach ($result as $row) {?>
                    <table class="table table-bordered">
                        <thead>
                            <tr class="active">
                                <th style="width:180px;">Date</th>
                                <th style="width:100px;">Image</th>
                                <th>Title</th>
                                <th style="width:150px;">Price</th>
                                <th style="width:100px;">Messages</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <p>From: <b><?php echo date('d M, Y', strtotime($row['ads_date'])); ?></b></p>
                                    <?php if (! empty($row['deactive_date'])) {?>
                                        <p>To: <b><?php echo date('d M, Y', strtotime($row['deactive_date'])); ?></b></p>
                                  <?php }?>
                                  <?php if ($row['to_date'] != '' && $row['to_date'] > date('Y-m-d')) {?>
                                        <p class="text-success"><b>Featured Until: <?php echo date('d M, Y', strtotime($row['to_date'])); ?></b></p>
                                        <?php }?>
                                </td>
                                <td>
                                    <img src="post-images/<?php echo $row['featured_img']; ?>" width="100">
                                </td>
                                <td>
                                    <p><b><?php echo $row['ads_title']; ?></b>
                                    <?php if ($row['to_date'] != '' && $row['to_date'] > date('Y-m-d')) {?>
                                         <label for="" class="badge badge-success"><i class="fa fa-star"></i> Featured</label>
                                    <?php }?>
                                </p>
                                    <p>
                                        <a href="single.php?id=<?php echo $row['aid']; ?>" data-id="<?php echo $row['aid']; ?>" ><i class="fa fa-eye"></i> Preview</a>

                                        <a href="edit-post.php?id=<?php echo $row['aid']; ?>" class="editMypost btn btn-xs btn-info" ><i class="fa fa-pencil"></i> Edit</a>

                                        <?php if ($row['to_date'] == '' || $row['to_date'] <= date('Y-m-d')) {?>
                                            <a href="packages.php?aid=<?php echo $row['aid']; ?>" class="btn btn-xs btn-success"><i class="fa fa-rocket"></i> EVC Plus </a>
                                        <?php }?>

                                        <?php if ($row['ads_status'] == '1') {?>
                                            <a href="#" class="deactivateMyPost btn btn-xs btn-danger" data-id="<?php echo $row['aid']; ?>" data-status="<?php echo $row['ads_status']; ?>"><i class="fa fa-times"></i> Sold</a>
                                        <?php } else {?>
                                            <a href="#" class="deactivateMyPost btn btn-xs btn-warning" data-id="<?php echo $row['aid']; ?>" data-status="<?php echo $row['ads_status']; ?>"><i class="fa fa-check"></i> Activate</a>
                                        <?php }?>

                                        <?php
                                            if ($row['approve'] != '1') {echo '<br><small class="text-warning">Pending Approval</small>';}
                                                    if ($row['hide_by_admin'] == '1') {echo '<br><small class="text-danger">Hidden by Admin</small>';}
                                                ?>
                                    </p>
                                </td>
                                <td>
                                    <h4><?php echo $cur_format . ' ' . $row['price'] ?></h4>
                                </td>
                                <td>
                                    <?php
                                        $uid       = intval($_SESSION['uid']);
                                                $convCount = $DB->single('SELECT COUNT(*) FROM tbl_conversations WHERE user1=:uid1 OR user2=:uid2', ['uid1' => $uid, 'uid2' => $uid]);
                                            ?>
                                    <a href="messages.php" class="btn btn-primary"><i class="fa fa-envelope"></i> <?php echo $convCount; ?></a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <?php }
                    } else {?>
                          <span>No ads Available</span>
                          <a href="add_post.php" class="btn btn-success">Start Selling</a>
                    <?php }?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>