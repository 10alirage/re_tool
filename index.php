<?php
    if (! session_id()) {session_start();} //check session start
    if (! file_exists('admin/php_files/config.php')) {
    header('Location: install/');
    die();
    }
    include 'admin/php_files/config.php';                        // db connection
    $title = $DB->single('SELECT site_title FROM tbl_settings'); // fetch title
    include 'header.php';                                        // include header
    $banner = $DB->query("SELECT * FROM tbl_banner");            // fetch banner details

if (isset($banner) && ! empty($banner)) {?>
<div id="banner" class="container-fluid">
  <div class="row">
    <div class="col-md-12 banner-carousel owl-carousel owl-theme">
        <?php foreach ($banner as $row) {?>
        <div class="item">
          <?php
              $bannerImage = ! empty($row['image']) ? $row['image'] : '';
                  $bannerPath  = 'images/banner-images/' . $bannerImage;
                  if ($bannerImage != '' && file_exists($bannerPath)) {
                  ?>
            <img src="<?php echo $bannerPath; ?>" alt="">
          <?php } else {?>
            <img src="images/banner-images/default.png" alt="">
          <?php }?>
          <div class="cover">
            <div class="container">
              <div class="header-content">
                <div class="line"></div>

                <?php if ($row['title'] != '') {?>
                <h1><?php echo $row['title']; ?></h1>
                <?php }
                    if ($row['descr'] != '') {?>
                <h4><?php echo $row['descr']; ?></h4>
                <?php }?>
              </div>
            </div>
          </div>
        </div>
      <?php }?>
      </div>
    </div>
</div>
<?php }?>
<?php
    $sql    = "SELECT tbl_category.cid,tbl_category.cat_name,tbl_category.cat_img,count(ads.aid) as ad_count FROM tbl_category LEFT JOIN ads ON ads.cat_id=tbl_category.cid GROUP BY tbl_category.cid";
    $result = $DB->query($sql);
if (count($result) > 0) {?>
    <section id="category-section" class="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <h3 class="section-head">All Categories</h3>
          </div>
          <div class="col-md-12 category-carousel owl-carousel owl-theme">
          <?php foreach ($result as $row) {
              if ($row['ad_count'] > 0) {?>
            <div class="item">
              <a class="iconlink" href="category.php?cid=<?php echo $row['cid']; ?>">
                <div class="iconbox">
                  <img src="images/cat-images/<?php echo $row['cat_img']; ?>">
                  <h5 class="catname"><?php echo $row['cat_name']; ?></h5>
                </div>
              </a>
            </div>
          <?php }
          }?>
          </div>
        </div>
      </div>
    </section>
<?php }?> <section class="container ptb-30">
  <div class="row">
    <div class="col-md-12">
      <h3 class="section-head">Just Added</h3>
    </div>
      <?php
          if (isset($_SESSION['uid'])) {
              $uid       = $_SESSION['uid'];
              $favorites = $DB->single('SELECT fav FROM tbl_ui_login WHERE id=:id', ['id' => $uid]);
          }
          $today = date('Y-m-d');
          $showquery = $DB->query("SELECT ads.aid,ads.ads_title,ads.price,ads.featured_img,ads.ads_date,ads.price_type,tbl_state.state_name,tbl_city.city_name,tbl_featured_ads.to_date FROM ads LEFT JOIN tbl_ui_login ON tbl_ui_login.id=ads.users LEFT JOIN tbl_state ON tbl_state.state_id=ads.ad_state LEFT JOIN tbl_city ON tbl_city.city_id=ads.ad_city LEFT JOIN tbl_featured_ads ON tbl_featured_ads.post = ads.aid AND (tbl_featured_ads.status=1 OR tbl_featured_ads.status IS NULL) WHERE ads.ads_status=1 AND ads.approve=1 AND ads.hide_by_admin=0 ORDER BY (tbl_featured_ads.to_date IS NOT NULL AND tbl_featured_ads.to_date >= '$today') DESC, ads.aid DESC LIMIT 0," . ROW_PER_PAGE);
      if (isset($showquery) && ! empty($showquery)) {?>
        <?php foreach ($showquery as $showrow) {?>
          <div class="col-md-3">
          <a href="single.php?ad_id=<?php echo $showrow['aid']; ?>" class="swiper-slide product-grid">
            <div class="img-wrap">
              <?php echo($showrow['to_date'] != '' && $showrow['to_date'] >= date('Y-m-d')) ? '<small class="feature-title">Featured</small>' : ''; ?>
              <img class="thumbnail-img" src="post-images/<?php echo $showrow['featured_img']; ?>">
              <?php if (isset($favorites)) {
                      $fav = array_filter(explode(',', $favorites));
                  if (in_array($showrow['aid'], $fav)) {?>
                    <span class="icon-fav active" data-id=\"<?php echo $showrow['aid']; ?>\" id="hearticon"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
                <?php } else {?>
                    <span class="icon-fav" data-id=\"<?php echo $showrow['aid']; ?>\" id="hearticon"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
                <?php }
                } else {?>
                    <span class="icon-fav" data-id=\"<?php echo $showrow['aid']; ?>\" id="hearticon"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
                <?php }?>
            </div>
            <div class="product-caption">
              <h4><?php echo $cur_format . ' ' . number_format($showrow['price']); ?></h4>
              <span class="title"><?php echo substr($showrow['ads_title'], 0, 30); ?>...</span>
              <span class="location"><?php echo $showrow['state_name'] . ',' . $showrow['city_name']; ?></span>
              <span class="product-date"><?php echo date('d M,Y', strtotime($showrow['ads_date'])); ?></span>
            </div>
          </a>
          </div>
        <?php }?>
        <div class="col-md-12 load-button">
          <button class="btn btn-primary load-latest" data-offset="<?php echo ROW_PER_PAGE ?>" data-limit="<?php echo ROW_PER_PAGE ?>">Load More....</button>
        </div>
      <?php }?>
  </div>
</section>
<?php include 'footer.php'; ?>
</body>
</html>