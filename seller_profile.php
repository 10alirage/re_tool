<?php
    if (! session_id()) {session_start();} //check session start
    if (! file_exists('admin/php_files/config.php')) {
    header('Location: install/');
    die();
    }
    include 'admin/php_files/config.php'; //db connection
    if (! isset($_GET['user']) || $_GET['user'] == '') {
    header('Location: ' . siteUrl);
    }

    $uid    = $_GET['user'];
    $result = $DB->query("SELECT * FROM tbl_ui_login WHERE id=:id", ['id' => $uid]);
    if (empty($result)) {
    // redirect back
    header("location:javascript://history.go(-1)");
    }
    $title = $DB->single('SELECT site_title FROM tbl_settings'); // fetch title
    $title = $result[0]['uname'] . ' | ' . $title;               // dynamic title
    include 'header.php';                                        //include header

if (isset($result) && ! empty($result)) {?>
<div id="main-content" class="container-fluid">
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
        <?php if (isset($_SESSION['uid']) && $_SESSION['uid'] != $uid) {
                $user      = $result[0]['id'];
                $following = $DB->query('SELECT user_id FROM tbl_following WHERE user_id=:id AND following=:user', ['id' => $_SESSION['uid'], 'user' => $user]);
            if (isset($following) && ! empty($following)) {?>
              <a href="javascript:void(0)" data-id="<?php echo $result[0]['id']; ?>" class="unfollow btn btn-primary btn-block">Unfollow</a>
            <?php } else {?>
              <a href="javascript:void(0)" data-id="<?php echo $result[0]['id']; ?>" class="follow btn btn-primary btn-block">Follow</a>
            <?php }
                // Chat button
                ?><a href="javascript:void(0)" class="btn btn-default btn-block start-chat" data-user="<?php echo $result[0]['id']; ?>">Message Seller</a><?php
                    }?>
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
        <h3 class="name"><?php echo $result[0]['uname'] ?></h3>
        <?php
            // fetch average rating and review count
                $avg    = $DB->single('SELECT AVG(rating) FROM tbl_seller_reviews WHERE seller_id=:s', ['s' => $uid]);
                $rcount = $DB->single('SELECT COUNT(*) FROM tbl_seller_reviews WHERE seller_id=:s', ['s' => $uid]);
                $avg    = ($avg !== null) ? round((float) $avg, 2) : 0;
            ?>
        <div class="seller-rating" style="margin:8px 0;">
          <span class="stars" data-avg="<?php echo $avg; ?>">
            <?php for ($si = 1; $si <= 5; $si++) {echo '<i class="fa fa-star" style="color:' . ($si <= round($avg) ? '#f1c40f' : '#ddd') . '; margin-right:2px"></i>';}?>
          </span>
          <small>(<?php echo intval($rcount); ?> reviews)</small>
        </div>
        <p><?php echo $result[0]['aboutme']; ?></p>
        <br>
        <div class="product-list row">
          <!-- Review box: visible to logged-in buyers who are not the seller -->
          <?php if (isset($_SESSION['uid']) && $_SESSION['uid'] != $uid) {?>
            <div class="col-md-12">
              <div class="single-box">
                <h4>Leave a review</h4>
                <div id="review-form">
                  <div id="star-input">
                    <?php for ($s = 1; $s <= 5; $s++) {echo '<i class="fa fa-star rating-star" data-value="' . $s . '" style="font-size:22px; color:#ddd; cursor:pointer; margin-right:4px"></i>';}?>
                  </div>
                  <textarea id="review-comment" class="form-control" placeholder="Write a short review (optional)" style="margin-top:8px"></textarea>
                  <button id="submit-review" class="btn btn-primary" style="margin-top:8px">Submit Review</button>
                </div>
                <div id="review-msg" style="margin-top:8px"></div>
              </div>
            </div>
          <?php }?>
          <!-- Reviews list -->
          <div class="col-md-12" id="reviews-list" style="margin-top:12px"></div>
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
              <h4><?php echo $cur_format . ' ' . number_format($row['price']); ?></h4>
              <span class="title"><?php echo substr($row['ads_title'], 0, 32); ?>...</span>
              <span class="location"><?php echo $row['state_name'] . ',' . $row['city_name']; ?></span>
              <span class="product-date"><?php echo $row['ads_date']; ?></span>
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
</div>
<?php }?>
<?php include 'footer.php'; ?>
<script>
// Reviews JS: fetch and submit
function fetchReviews(){
  fetch('admin/php_files/review.php?seller_id=<?php echo $uid; ?>')
    .then(r=>r.json()).then(data=>{
      if(data.status=='ok'){
        var out='';
        if(!data.reviews || data.reviews.length==0) out='<p>No reviews yet.</p>';
        (data.reviews||[]).forEach(function(rv){
          var img = rv.profile_img ? 'upload/user-images/'+rv.profile_img : 'upload/user-images/default-user-default.png';
          out += '<div class="media" style="margin-bottom:10px"><img src="'+img+'" width="48" height="48" style="object-fit:cover; margin-right:8px;" class="pull-left">';
          out += '<div class="media-body"><strong>'+ (rv.uname?rv.uname:'User') +'</strong><br>';
          for(var i=1;i<=5;i++){ out += '<i class="fa fa-star" style="color:'+(i<=rv.rating? '#f1c40f':'#ddd')+'; margin-right:2px"></i>'; }
          if(rv.comment) out += '<div style="margin-top:4px">'+rv.comment+'</div>';
          out += '<small class="text-muted">'+rv.created_at+'</small></div></div>';
        });
        document.getElementById('reviews-list').innerHTML = out;
      }
    }).catch(console.error);
}

document.addEventListener('DOMContentLoaded', function(){
  fetchReviews();
  var selectedRating = 0;
  document.querySelectorAll('.rating-star').forEach(function(st){
    st.addEventListener('click', function(){
      selectedRating = parseInt(this.getAttribute('data-value'));
      document.querySelectorAll('.rating-star').forEach(function(x){ x.style.color = (parseInt(x.getAttribute('data-value')) <= selectedRating) ? '#f1c40f' : '#ddd'; });
    });
  });
  var btn = document.getElementById('submit-review');
  if(btn){ btn.addEventListener('click', function(){
    var comment = document.getElementById('review-comment').value;
    if(selectedRating < 1){ document.getElementById('review-msg').innerText = 'Please select a rating.'; return; }
    var form = new FormData();
    form.append('seller_id', '<?php echo $uid; ?>');
    form.append('rating', selectedRating);
    form.append('comment', comment);
    fetch('admin/php_files/review.php', { method:'POST', body: form }).then(r=>r.json()).then(d=>{
      if(d.status=='ok'){ document.getElementById('review-msg').innerText='Review submitted.'; fetchReviews(); }else{ document.getElementById('review-msg').innerText=d.message || 'Error'; }
    });
  }); }
});// start chat from seller profile
document.querySelectorAll('.start-chat').forEach(function(btn){
  btn.addEventListener('click', function(){
    var user = this.getAttribute('data-user');
    var form = new FormData(); form.append('recipient_id', user);
    fetch('admin/php_files/chat.php?action=create_with_user', { method:'POST', body: form }).then(r=>r.json()).then(d=>{
      if(d.status=='ok' && d.conversation_id){ window.location.href = 'messages.php?conv='+d.conversation_id; } else { alert('Could not start conversation'); }
    });
  });
});</script>
</body>
</html>