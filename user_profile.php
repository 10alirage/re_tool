<?php
    if (! session_id()) {session_start();} // check session started
    if (! file_exists('admin/php_files/config.php')) {
    header('Location: install/');
    die();
    }
    include 'admin/php_files/config.php'; // db connection

    if (! isset($_SESSION['uid'])) {
    header("Location: " . siteUrl);
    }

    $title = $DB->single('SELECT site_title FROM tbl_settings'); // fetch title
    $title = $_SESSION['username'] . ' | ' . $title;             // dynamic title

    include 'header.php'; // include header

    $uid    = $_SESSION['uid'];
    $result = $DB->query("SELECT * FROM tbl_ui_login WHERE id=:id", ['id' => $uid]);
?>
<article id="main-content" class="container-fluid">
  <div class="row">
    <div class="col-md-3">
      <div class="single-box">
        <?php if ($result[0]['profile_img'] != '') {?>
        <center><img src="upload/user-images/<?php echo $result[0]['profile_img']; ?>"class="img-circle" width="200px" height="200px;" style="object-fit: cover;"></center>
        <?php } else {?>
        <center><img src="upload/user-images/default-user-default.png" width="200px" height="200px;" style="object-fit: cover;"></center>
        <?php }?>
      </div>
      <div class="single-box">
        <h4><i class="fa fa-user"></i> Friends</h4>
        <table class="table table-bordered">
          <?php
              $user          = $result[0]['id'];
              $follower      = $DB->query('SELECT follower FROM tbl_follower WHERE user_id=:user', ['user' => $user]);
              $follwer_count = count($follower);

              $following      = $DB->query('SELECT following FROM tbl_following WHERE user_id=:user', ['user' => $user]);
              $follwing_count = count($following);
          ?>
          <tr>
            <td>
              <span><a style="text-decoration: none;" class="colorlink" href="#">FOLLOWERS</a></span><span class="link-seller2"><?php echo $follwer_count; ?></span>
            </td>
          </tr>
          <tr>
            <td>
              <span><a style="text-decoration: none;" class="colorlink" href="#">FOLLOWING</a></span><span class="link-seller2"><?php echo $follwing_count; ?></span>
            </td>
          </tr>
        </table>
      </div>
    </div>
    <div class="col-md-9">
      <div class="single-box">
        <h3 class="name" style="display: inline-block; margin-right: 10px;"><?php echo htmlspecialchars($result[0]['uname']); ?></h3>
        <?php if (isset($result[0]['is_verified']) && $result[0]['is_verified'] == 1) { ?>
            <span class="label label-success" style="font-size: 13px; vertical-align: middle;"><i class="fa fa-check-circle"></i> Waa La Ansixiyay (Verified)</span>
        <?php } else { ?>
            <span class="label label-warning" style="font-size: 13px; vertical-align: middle;"><i class="fa fa-clock-o"></i> Sugaya Ansixin (Pending Verification)</span>
        <?php } ?>
        <p style="margin-top: 8px;">
            <strong>Student ID:</strong> 
            <span class="label label-default" style="font-size: 13px; background-color: #6c757d;"><?php echo !empty($result[0]['student_id']) ? htmlspecialchars($result[0]['student_id']) : 'N/A'; ?></span>
        </p>
        <p><?php echo htmlspecialchars($result[0]['aboutme']); ?></p>
        <br>
        <div class="product-list row">
          <?php
              $result = $DB->query('SELECT ads.aid,ads.ads_title,ads.price,ads.featured_img,ads.ads_date,tbl_state.state_name,tbl_city.city_name,tbl_featured_ads.to_date FROM ads LEFT JOIN tbl_ui_login ON tbl_ui_login.id=ads.users LEFT JOIN tbl_state ON tbl_state.state_id=ads.ad_state LEFT JOIN tbl_city ON tbl_city.city_id=ads.ad_city LEFT JOIN tbl_featured_ads ON tbl_featured_ads.post = ads.aid WHERE ads.users=:id AND ads.ads_status=1 AND ads.approve=1 AND ads.hide_by_admin=0 ORDER BY ads.aid DESC', ['id' => $uid]);
              if (isset($result) && ! empty($result)) {
              foreach ($result as $row) {?>
          <div class="col-md-4 col-sm-6">
          <a href="single.php?ad_id=<?php echo (int)$row['aid']; ?>" class="product-grid">
            <div class="img-wrap">
            <?php echo($row['to_date'] != '' && $row['to_date'] > date('Y-m-d')) ? '<small class="feature-title">Featured</small>' : ''; ?>
              <img class="thumbnail-img" src="post-images/<?php echo $row['featured_img']; ?>">
            </div>
            <div class="product-caption">
              <h4>&#8377;<?php echo number_format($row['price']); ?></h4>
              <span class="title"><?php echo substr($row['ads_title'], 0, 32); ?>...</span>
              <span class="location"><?php echo $row['state_name'] . ',' . $row['city_name']; ?></span>
              <span class="product-date"><?php echo date('d M, Y', strtotime($row['ads_date'])); ?></span>
            </div>
          </a>
          </div>
      <?php }
      } else {?>
        <div class="col-md-12">
          <span>No ads Available</span>
          <a href="add_post.php" class="btn btn-success">Start Selling</a>
        </div>
      <?php }?>
        </div>
      </div>

    </div>
  </div>
</article>


<?php include 'footer.php'; ?>

<script>
// Get the elements with class="column"
var elements = document.getElementsByClassName("column");

// Declare a loop variable
var i;

// List View
function listView() {
  for (i = 0; i < elements.length; i++) {
    elements[i].style.width = "100%";
  }
}

// Grid View
function gridView() {
  for (i = 0; i < elements.length; i++) {
    elements[i].style.width = "50%";
  }
}

/* Optional: Add active class to the current button (highlight it) */
var container = document.getElementById("btnContainer");
var btns = container.getElementsByClassName("btn");
for (var i = 0; i < btns.length; i++) {
  btns[i].addEventListener("click", function() {
    var current = document.getElementsByClassName("active");
    current[0].className = current[0].className.replace(" active", "");
    this.className += " active";
  });
}
</script>
</body>
</html>