<?php
    if (! session_id()) {session_start();} // check session started
    if (! isset($_SESSION['uid'])) {       // check session exists
    header("Location: " . siteUrl);
    }
    if (! file_exists('admin/php_files/config.php')) {
    header('Location: install/');
    die();
    }
    include 'admin/php_files/config.php'; // db connection

    $title = $DB->single('SELECT site_title FROM tbl_settings'); // fetch title
    $title = $_SESSION['username'] . ' | ' . $title;             // dynamic title

    include 'header.php'; // include header
?>
<div id="main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="page-heading">
                    <h3>My Favourites</h3>
                </div>
                <div class="site-content">
                <?php
                    $result = $DB->single('SELECT fav FROM tbl_ui_login WHERE id=:id', ['id' => $_SESSION['uid']]);
                    if (! empty($result)) {
                        $res        = array_filter(explode(',', $result));
                        $get_result = $DB->query('SELECT ads.aid,ads.ads_title,ads.price,ads.featured_img,ads.ads_date,tbl_state.state_name,tbl_city.city_name,tbl_featured_ads.to_date FROM ads LEFT JOIN tbl_ui_login ON tbl_ui_login.id=ads.users LEFT JOIN tbl_state ON tbl_state.state_id=ads.ad_state LEFT JOIN tbl_city ON tbl_city.city_id=ads.ad_city LEFT JOIN tbl_featured_ads ON tbl_featured_ads.post = ads.aid WHERE ads.aid IN(:id) AND ads.ads_status=1 AND ads.approve=1 AND ads.hide_by_admin=0 ORDER BY ads.aid DESC', ['id' => $res]);
                    if (isset($get_result) && ! empty($get_result)) {?>
                            <div class="product-list row">
                            <?php
                            foreach ($get_result as $row) {?>
                                <div class="col-md-3">
                                <a href="single.php?ad_id=<?php echo (int)$row['aid']; ?>" class="swiper-slide product-grid">
                                  <div class="img-wrap">
                                  <?php echo($row['to_date'] != '' && $row['to_date'] > date('Y-m-d')) ? '<small class="feature-title">Featured</small>' : ''; ?>
                                    <img class="thumbnail-img" src="post-images/<?php echo $row['featured_img']; ?>">
                                    <?php
                                        $uid       = $_SESSION['uid'];
                                                $favorites = $DB->single('SELECT fav FROM tbl_ui_login WHERE id=:id', ['id' => $uid]);
                                                if (isset($favorites)) {
                                                    $fav = array_filter(explode(',', $favorites));
                                                if (in_array($row['aid'], $fav)) {?>
                                          <span class="icon-fav active" data-id="<?php echo $row['aid']; ?>" id="hearticon"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
                                      <?php } else {?>
                                          <span class="icon-fav" data-id="<?php echo $row['aid']; ?>" id="hearticon"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
                                      <?php }
                                              } else {?>
                                          <span class="icon-fav" data-id="<?php echo $row['aid']; ?>" id="hearticon"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
                                      <?php }?>
                                  </div>
                                  <div class="product-caption">
                                    <h4><?php echo $cur_format . ' ' . number_format($row['price']); ?></h4>
                                    <span class="title"><?php echo substr($row['ads_title'], 0, 32); ?>...</span>
                                    <span class="location"><?php echo $row['state_name'] . ',' . $row['city_name']; ?></span>
                                    <span class="product-date"><?php echo date('d M, Y', strtotime($row['ads_date'])); ?></span>
                                  </div>
                                </a>
                            </div>
                        <?php }?>
                        </div>
                        <?php }
                            } else {
                                echo 'Your Favourites List is Empty.';
                        }?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>