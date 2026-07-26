<?php
    if (! session_id()) {session_start();} //check session start
    if (! file_exists('admin/php_files/config.php')) {
    header('Location: install/');
    die();
    }
    include 'admin/php_files/config.php'; // db connection
    $ad_id = null;
    if (isset($_GET['ad_id']) && is_numeric($_GET['ad_id'])) {
        $ad_id = intval($_GET['ad_id']);
    } elseif (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $ad_id = intval($_GET['id']);
    }

    if ($ad_id === null || $ad_id < 0) {
        header('Location: ' . siteUrl);
        exit;
    }

    $single_sql = "SELECT ads.*, tbl_state.state_name, tbl_city.city_name, tbl_brand.bname FROM ads
                 LEFT JOIN tbl_state ON ads.ad_state=tbl_state.state_id
                 LEFT JOIN tbl_brand ON ads.brand_id=tbl_brand.bid
                 LEFT JOIN tbl_city ON ads.ad_city=tbl_city.city_id WHERE ads.aid=:id";
    $squery = $DB->query($single_sql, ['id' => $ad_id]);
    if (! $squery || empty($squery)) {
        header('Location: ' . siteUrl);
        exit;
    }
    $title = isset($squery[0]['ads_title']) ? $squery[0]['ads_title'] : 'Ad Details'; // dynamic title
include 'header.php';                                                             // include header ?>
<div id="main-content" class="single-product-view">
    <div class="container-fluid">
       <div class="row">
             <div class="col-sm-12">  <?php $q = "SELECT tbl_category.cid,tbl_category.cat_name FROM tbl_category JOIN ads ON ads.cat_id = tbl_category.cid WHERE ads.aid = :id";
                                         $cat_name                                     = $DB->query($q, ['id' => $ad_id]);
                                         $q                                            = "SELECT tbl_subcategory.sid,tbl_subcategory.subcat_name FROM tbl_subcategory JOIN ads ON ads.subcat_id = tbl_subcategory.sid WHERE ads.aid = :id";
                                         $subcat_name                                  = $DB->query($q, ['id' => $ad_id]);
                                         $q                                            = "SELECT ads_title FROM ads WHERE aid = :id";
                                         $t                                            = $DB->single($q, ['id' => $ad_id]);
                                         $cat_cid = (!empty($cat_name) && isset($cat_name[0]['cid'])) ? $cat_name[0]['cid'] : '';
                                         $cat_cname = (!empty($cat_name) && isset($cat_name[0]['cat_name'])) ? $cat_name[0]['cat_name'] : '';
                                         $subcat_sid = (!empty($subcat_name) && isset($subcat_name[0]['sid'])) ? $subcat_name[0]['sid'] : '';
                                         $subcat_sname = (!empty($subcat_name) && isset($subcat_name[0]['subcat_name'])) ? $subcat_name[0]['subcat_name'] : '';
                                         ?>
                <ol class="breadcrumb">
                    <li><a href="<?php echo siteUrl; ?>">Home</a></li>
                    <?php if(!empty($cat_cid)){ ?>
                    <li><a href="category.php?cid=<?php echo $cat_cid; ?>"><?php echo $cat_cname; ?></a></li>
                    <?php } ?>
                    <?php if(!empty($subcat_sid)){ ?>
                    <li><a href="sub-category.php?scid=<?php echo $subcat_sid; ?>"><?php echo $subcat_sname; ?></a></li>
                    <?php } ?>
                    <li><?php echo $t ? $t : ''; ?></li>
                </ol>
            </div> <div class="col-sm-8">
                <div id="myCarousel" class="carousel slide single-box" data-ride="carousel">
                    <div class="carousel-inner">
                    <?php
                        $aryimg = array_filter(explode(",", $squery[0]['ads_img']));
                        $j      = 0;
                        for ($i = 0; $i < count($aryimg); $i++) {
                        if ($i == $j) {?>
                        <div class="item active">
                            <img class="carousel-img" src="post-images/<?php echo $aryimg[$i]; ?>" style="height: 400px;">
                        </div>
                    <?php } else {?>
                        <div class="item">
                            <img class="carousel-img" src="post-images/<?php echo $aryimg[$i]; ?>" style="height: 400px;">
                        </div>
                    <?php }
                    }?>
                    </div>
                    <ul class="nav nav-pills nav-justified">
                    <?php for ($i = 0; $i < count($aryimg); $i++) {
                        if ($i == $j) {?>
                                <li data-target="#myCarousel" data-slide-to="<?php echo $i ?>" class="active"><a href="#"><img class="pills-img" src="post-images/<?php echo $aryimg[$i]; ?>"></a></li>
                            <?php } else {?>
                                <li data-target="#myCarousel" data-slide-to="<?php echo $i ?>"><a href="#"><img class="pills-img" src="post-images/<?php echo $aryimg[$i]; ?>"></a></li>
                            <?php }
                            }?>
                    </ul>
                </div>
                <?php if ($squery[0]['brand_id'] != '' && $squery[0]['brand_id'] != '0' || $squery[0]['custom_info'] != '') {?>
                <div class="single-box">
                    <h4 class="item-title">Details</h4>
                    <div class="row details-list">
                        <?php
                        if ($squery[0]['brand_id'] != '' && $squery[0]['brand_id'] != '0') {?>
                            <div class="col-sm-6 d-item">Brand : <b><?php echo $squery[0]['bname']; ?></b></div>
                        <?php }
                                if ($squery[0]['custom_info'] != '') {
                                    $c_fields = array_filter(explode('|', $squery[0]['custom_info']));
                                    $fields   = [];
                                    foreach ($c_fields as $r) {
                                        $field             = array_filter(explode(':', $r));
                                        $fields[$field[0]] = $field[1];
                                    }
                                    $f_ids        = implode(',', array_keys($fields));
                                    $custom_names = $DB->query("SELECT cfid,cf_name FROM tbl_custom_fields WHERE cfid IN($f_ids)");
                                    $c_name       = [];
                                    foreach ($custom_names as $name) {
                                        $c_name[$name['cfid']] = $name['cf_name'];
                                    }
                                foreach ($c_name as $key => $value) {?>
                                <div class="col-sm-6 d-item"><?php echo $value; ?> : <b><?php echo $fields[$key]; ?></b></div>
                        <?php }
                            }?>
                    </div>
                </div>
                <?php }?>
                <div class="single-box">
                    <h4 class="item-title">Description</b></h4>
                    <p><?php echo $squery[0]['description']; ?></p>
                </div>
                <?php
                    $related = $DB->query('SELECT ads.aid,ads.ads_title,ads.price,ads.featured_img,ads.ads_date,ads.price_type,tbl_state.state_name,tbl_city.city_name,tbl_featured_ads.to_date FROM ads LEFT JOIN tbl_ui_login ON tbl_ui_login.id=ads.users LEFT JOIN tbl_state ON tbl_state.state_id=ads.ad_state LEFT JOIN tbl_city ON tbl_city.city_id=ads.ad_city LEFT JOIN tbl_featured_ads ON tbl_featured_ads.post = ads.aid WHERE ads.subcat_id=:subcat AND NOT ads.aid=:id AND ads.ads_status=1 AND ads.approve=1 AND ads.hide_by_admin=0 ORDER BY ads.aid DESC LIMIT 5', ['subcat' => $squery[0]['subcat_id'], 'id' => $squery[0]['aid']]);
                if (isset($related) && ! empty($related)) {?>
                    <div class="single-box">
                        <h4 class="item-title">Related</h4>
                        <div class="swiper-container">
                            <div class="swiper-wrapper">
                                <?php foreach ($related as $row) {?>
                                    <a href="single.php?ad_id=<?php echo (int)$row['aid']; ?>" class="swiper-slide product-grid">
                                      <div class="img-wrap">
                                      <?php echo($row['to_date'] != '' && $row['to_date'] > date('Y-m-d')) ? '<small class="feature-title">Featured</small>' : ''; ?>
                                        <img class="thumbnail-img" src="post-images/<?php echo $row['featured_img']; ?>">
                                      </div>
                                      <div class="product-caption">
                                        <h4>$<?php echo number_format($row['price']); ?></h4>
                                        <span class="title"><?php echo substr($row['ads_title'], 0, 32); ?>...</span>
                                        <span class="location"><?php echo $row['state_name'] . ',' . $row['city_name']; ?></span>
                                        <span class="product-date"><?php echo $row['ads_date']; ?></span>
                                      </div>
                                    </a>
                                <?php }?>
                            </div>
                        </div>
                    </div>
                <?php }?>
           </div>

            <div class="col-sm-4 ">
                <div class="single-box">
                    <h3 class="item-price"><?php echo $cur_format . ' ' . $squery[0]['price']; ?></h3>
                    <h5 class="item-title"><?php echo $squery[0]['ads_title']; ?></h5>
                    <span class="item-location"><?php echo $squery[0]['city_name'] . ', ' . $squery[0]['state_name']; ?></span>
                    <span class="item-date"><?php echo date('d M, Y', strtotime($squery[0]['ads_date'])); ?></span>
                </div>
                <div class="single-box seller-description">
                    <h4 class="item-title">Seller description</h4>
                    <?php
                        $seller = $DB->row("SELECT tbl_ui_login.id,tbl_ui_login.uname,tbl_ui_login.phone,tbl_ui_login.show_phone,tbl_ui_login.join_date,tbl_ui_login.profile_img,tbl_state.state_name,tbl_city.city_name FROM tbl_ui_login LEFT JOIN tbl_state ON tbl_state.state_id = tbl_ui_login.state_id LEFT JOIN tbl_city ON tbl_city.city_id = tbl_ui_login.city_id WHERE id=" . $squery[0]['users']);
                        if (!$seller || !is_array($seller)) {
                            $seller = [
                                'id' => 0,
                                'uname' => 'Seller',
                                'phone' => '',
                                'show_phone' => '0',
                                'join_date' => date('Y-m-d'),
                                'profile_img' => ''
                            ];
                        }
                    ?>
                    <a href="seller_profile.php?user=<?php echo $seller['id']; ?>">
                        <?php if (empty($seller['profile_img'])) {?>
                            <img class="profile-img" src="upload/user-images/default-user-default.png">
                        <?php } else {?>
                            <img class="profile-img" src="upload/user-images/<?php echo $seller['profile_img']; ?>">
                        <?php }?>
                    </a>
                    <div class="profile-content">
                        <span>
                            <a href="seller_profile.php?user=<?php echo $seller['id']; ?>">
                        <?php echo $seller['uname']; ?></a>
                        </span>
                        <span>Member since <?php echo date('M Y', strtotime($seller['join_date'])); ?></span>
                        <?php if ($seller['show_phone'] == '1') {?>
                            <span><i class="fa fa-phone"></i> : <?php echo $seller['phone']; ?></span>
                        <?php }?>
                    </div>
                    <div class="hidden-xs">
                        <?php if (isset($_SESSION['uid'])) {?>
                            <button type="button" class="chat-button" data-post="<?php echo $squery[0]['aid']; ?>" data-id="<?php echo $_SESSION['uid']; ?>" id="leaveMessage">CHAT WITH SELLER</button>
                        <?php } else {?>
                            <button type="button" class="chat-button" id="leaveMessage">CHAT WITH SELLER</button>
                        <?php }?>
                    </div>

                    <!-- Mobile Sticky Chat Bar -->
                    <div class="chat-section-mobile visible-xs">
                        <?php if (isset($_SESSION['uid'])) {?>
                            <button type="button" class="chat-button" data-post="<?php echo $squery[0]['aid']; ?>" data-id="<?php echo $_SESSION['uid']; ?>" id="leaveMessageMobile">CHAT</button>
                        <?php } else {?>
                            <button type="button" class="chat-button" id="leaveMessageMobile">CHAT</button>
                        <?php }?>
                        <a href="tel:<?php echo $seller['phone']; ?>" class="chat-button" style="background:#2ecc71 !important; display:flex; align-items:center; justify-content:center; text-decoration:none;">CAlL</a>
                    </div>

                    <?php
                        // seller rating summary
                        $savg   = $DB->single('SELECT AVG(rating) FROM tbl_seller_reviews WHERE seller_id=:s', ['s' => $seller['id']]);
                        $scount = $DB->single('SELECT COUNT(*) FROM tbl_seller_reviews WHERE seller_id=:s', ['s' => $seller['id']]);
                        $savg   = ($savg !== null) ? round((float) $savg, 2) : 0;
                    ?>
                    <div class="seller-rating" style="margin-top:10px">
                      <span>
                        <?php for ($ssi = 1; $ssi <= 5; $ssi++) {echo '<i class="fa fa-star" style="color:' . ($ssi <= round($savg) ? '#f1c40f' : '#ddd') . '; margin-right:2px"></i>';}?>
                      </span>
                      <small>(<?php echo intval($scount); ?> reviews)</small>
                    </div>

                    <?php if (isset($_SESSION['uid']) && $_SESSION['uid'] != $seller['id']) {?>
                    <div class="seller-review-form" style="margin-top:10px">
                      <div id="star-input-single">
                        <?php for ($ss = 1; $ss <= 5; $ss++) {echo '<i class="fa fa-star rating-star-single" data-value="' . $ss . '" style="font-size:20px; color:#ddd; cursor:pointer; margin-right:4px"></i>';}?>
                      </div>
                      <textarea id="review-comment-single" class="form-control" placeholder="Write a short review (optional)" style="margin-top:6px"></textarea>
                      <button id="submit-review-single" class="btn btn-primary" style="margin-top:6px">Submit Review</button>
                      <div id="review-msg-single" style="margin-top:6px"></div>
                    </div>
                    <?php }?>

                    <div id="reviews-list-single" style="margin-top:10px"></div>

                    <div style="margin-top:20px; border-top:1px solid #eee; padding-top:15px;">
                        <?php if (isset($_SESSION['uid'])) {?>
                            <button type="button" class="btn btn-danger btn-sm btn-block" data-toggle="modal" data-target="#reportModal">
                                <i class="fa fa-flag"></i> Report this Ad
                            </button>
                        <?php } else {?>
                            <p class="text-center"><small><a href="#" data-toggle="modal" data-target="#login_modal">Login</a> si aad dacwad uga gudbiso.</small></p>
                        <?php }?>
                    </div>
             <div class="single-box">
     <h4><b>Posted in</b></h4>
     <p><small><?php echo $squery[0]['city_name'] . ', ' . $squery[0]['state_name']; ?></small></p>
        <?php
            $address = $squery[0]['city_name'] . ', ' . $squery[0]['state_name'];
            // Line 216 waa kan hoose ee URL-ka saxda ah leh:
            echo '<iframe frameborder="0" src="https://maps.google.com/maps?q=' . urlencode($address) . '&t=&z=13&ie=UTF8&iwloc=&output=embed" width="100%" height="200"></iframe>';
        ?>
</div>
            </div>
       </div>
    </div>
</div>

<div class="modal fade" id="reportModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Report this Advertisement</h4>
      </div>
      <form action="admin/php_files/report_process.php" method="POST">
        <div class="modal-body">
            <input type="hidden" name="ad_id" value="<?php echo $ad_id; ?>">
            <input type="hidden" name="user_id" value="<?php echo $_SESSION['uid']; ?>">

            <div class="form-group">
                <label>Maxay tahay sababta aad u dacwaynayso?</label>
                <select name="report_reason" class="form-control" required>
                    <option value="">-- Dooro Sababta --</option>
                    <option value="Spam">Waa Spam / Xayeysiis aan jirin</option>
                    <option value="Fraud">Waa Khayaano / Scam</option>
                    <option value="Illegal">Waxyaabo sharci darro ah</option>
                    <option value="Sold">Waa la iibiyay horay</option>
                    <option value="Other">Sabab kale</option>
                </select>
            </div>
            <div class="form-group">
                <label>Faahfaahin dheeraad ah (Optional):</label>
                <textarea name="report_desc" class="form-control" rows="3"></textarea>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">close</button>
          <button type="submit" name="submit_report" class="btn btn-danger">enter repotr</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

<script>
// Reviews on single.php
function fetchReviewsSingle(){
  fetch('admin/php_files/review.php?seller_id=<?php echo $seller['id']; ?>')
    .then(r=>r.json()).then(data=>{
      if(data.status=='ok'){
        var out='';
        if(!data.reviews || data.reviews.length==0) out='<p>No reviews yet.</p>';
        (data.reviews||[]).forEach(function(rv){
          var img = rv.profile_img ? 'upload/user-images/'+rv.profile_img : 'upload/user-images/default-user-default.png';
          out += '<div class="media" style="margin-bottom:10px"><img src="'+img+'" width="40" height="40" style="object-fit:cover; margin-right:8px;" class="pull-left">';
          out += '<div class="media-body"><strong>'+ (rv.uname?rv.uname:'User') +'</strong><br>';
          for(var i=1;i<=5;i++){ out += '<i class="fa fa-star" style="color:'+(i<=rv.rating? '#f1c40f':'#ddd')+'; margin-right:2px"></i>'; }
          if(rv.comment) out += '<div style="margin-top:4px">'+rv.comment+'</div>';
          out += '<small class="text-muted">'+rv.created_at+'</small></div></div>';
        });
        var cont = document.getElementById('reviews-list-single');
        if(cont) cont.innerHTML = out;
      }
    }).catch(console.error);
}

document.addEventListener('DOMContentLoaded', function(){
  fetchReviewsSingle();
  var selectedRating = 0;
  document.querySelectorAll('.rating-star-single').forEach(function(st){
    st.addEventListener('click', function(){
      selectedRating = parseInt(this.getAttribute('data-value'));
      document.querySelectorAll('.rating-star-single').forEach(function(x){ x.style.color = (parseInt(x.getAttribute('data-value')) <= selectedRating) ? '#f1c40f' : '#ddd'; });
    });
  });
  var btn = document.getElementById('submit-review-single');
  if(btn){ btn.addEventListener('click', function(){
    var comment = document.getElementById('review-comment-single').value;
    if(selectedRating < 1){ document.getElementById('review-msg-single').innerText = 'Please select a rating.'; return; }
    var form = new FormData();
    form.append('seller_id', '<?php echo $seller['id']; ?>');
    form.append('rating', selectedRating);
    form.append('comment', comment);
    fetch('admin/php_files/review.php', { method:'POST', body: form }).then(r=>r.json()).then(d=>{
      if(d.status=='ok'){ document.getElementById('review-msg-single').innerText='Review submitted.'; fetchReviewsSingle(); }else{ document.getElementById('review-msg-single').innerText=d.message || 'Error'; }
    });
  }); }

  // Mobile Chat Button Trigger
  var mobileChatBtn = document.getElementById('leaveMessageMobile');
  if(mobileChatBtn){
      mobileChatBtn.addEventListener('click', function(){
          var desktopBtn = document.getElementById('leaveMessage');
          if(desktopBtn) desktopBtn.click();
      });
  }
});
</script>
</body>
</html>