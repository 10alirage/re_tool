<?php 

include 'config.php';
//function for validate input
// function test_input($data) {
//     $data = trim($data);
//     $data = stripslashes($data);
//     $data = htmlspecialchars($data);
//     return $data;
// }

$site_details = $DB->query('SELECT cur_format FROM tbl_settings');
if($site_details[0]['cur_format'] != ''){
  $cur_format = $site_details[0]['cur_format'];
}else{
  $cur_format = '$';
}


if(isset($_POST['filter'])){
  $where = '';

  $params = [];

  if($_POST['f_cat'] != ''){
    $where .= "WHERE ads.cat_id=:cat_id";
    $params['cat_id'] = $_POST['f_cat'];
  }

  if($_POST['f_subcat'] != ''){
    if($where == ''){
      $where .= "WHERE ads.subcat_id=:subcat_id";
    }else{
      $where .= " AND ads.subcat_id=:subcat_id";
    }
    $params['subcat_id'] = $_POST['f_subcat'];
  }

  if($_POST['f_state'] != ''){
    if($where == ''){
      $where .= 'WHERE ads.ad_state=:state_id';
    }else{
      $where .= " AND ads.ad_state=:state_id";
    }
    $params['state_id'] = $_POST['f_state'];
  }

  if($_POST['f_minPrice'] != '' && $_POST['f_maxPrice'] != ''){
    if($where == ''){
        $where .= 'WHERE ads.price BETWEEN '.$_POST['f_minPrice'].' AND '.$_POST['f_maxPrice'];
    }else{ 
      $where .= ' AND (ads.price BETWEEN '.$_POST['f_minPrice'].' AND '.$_POST['f_maxPrice'].')';
    }
  }
  // echo $where; exit;
	$order = '';
	if($_POST['f_sort'] == 'l-h'){
		$order .= 'ads.price ASC';
	}else if($_POST['f_sort'] == 'h-l'){
		$order .= 'ads.price DESC';
	}else{
		$order .= 'ads.aid DESC';
	}
    if(empty($params)){
      $products = $DB->query('SELECT ads.aid,ads.ads_title,ads.price,ads.featured_img,ads.ads_date,tbl_state.state_name,tbl_city.city_name FROM ads LEFT JOIN tbl_ui_login ON tbl_ui_login.id=ads.users LEFT JOIN tbl_state ON tbl_state.state_id=ads.ad_state LEFT JOIN tbl_city ON tbl_city.city_id=ads.ad_city WHERE ads.ads_status=1 AND ads.approve=1 AND ads.hide_by_admin=0 ORDER BY '.$order);
    }else{
        $products = $DB->query('SELECT ads.aid,ads.ads_title,ads.price,ads.featured_img,ads.ads_date,tbl_state.state_name,tbl_city.city_name FROM ads LEFT JOIN tbl_ui_login ON tbl_ui_login.id=ads.users LEFT JOIN tbl_state ON tbl_state.state_id=ads.ad_state LEFT JOIN tbl_city ON tbl_city.city_id=ads.ad_city '.$where.' AND ads.ads_status=1 AND ads.approve=1 AND ads.hide_by_admin=0 ORDER BY '.$order,$params);
    }
		
	if(isset($products) && !empty($products)){ 
       foreach($products as $showrow){ ?>
        <div class="col-md-4 col-sm-6">
        <a href="single.php?ad_id=<?php echo (int)$showrow['aid'];?>" class="product-grid">
          <div class="img-wrap">
            <img class="thumbnail-img" src="post-images/<?php echo $showrow['featured_img']; ?>">
            <?php if(isset($favorites)){
                $fav = array_filter(explode(',',$favorites));
                if(in_array($showrow['aid'],$fav)){ ?>
                  <span class="icon-fav active" data-id="<?php echo $showrow['aid'];?>" id="hearticon"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
              <?php }else{ ?>
                  <span class="icon-fav" data-id="<?php echo $showrow['aid'];?>" id="hearticon"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
              <?php }
                }else{ ?>
                  <span class="icon-fav" data-id="<?php echo $showrow['aid'];?>" id="hearticon"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
              <?php } ?>
          </div>
          <div class="product-caption">
            <h4><?php echo $cur_format.' '. number_format($showrow['price']); ?></h4>
            <span class="title"><?php echo substr($showrow['ads_title'], 0, 32);?>...</span>
            <span class="location"><?php echo $showrow['state_name'].','.$showrow['city_name'];?></span>
            <span class="product-date"><?php echo $showrow['ads_date'];?></span>
          </div>
        </a>
        </div>
      <?php } ?>
  </div>  
</div>
<?php }else{
  echo 'No Ads Found.';
}
}


if(isset($_POST['loadLatest'])){
  $offset = $_POST['offset'];
  $showquery = $DB->query('SELECT ads.aid,ads.ads_title,ads.price,ads.featured_img,ads.ads_date,tbl_state.state_name,tbl_city.city_name,tbl_featured_ads.to_date FROM ads LEFT JOIN tbl_ui_login ON tbl_ui_login.id=ads.users LEFT JOIN tbl_state ON tbl_state.state_id=ads.ad_state LEFT JOIN tbl_city ON tbl_city.city_id=ads.ad_city LEFT JOIN tbl_featured_ads ON tbl_featured_ads.post = ads.aid WHERE ads.ads_status=1 AND ads.approve=1 AND ads.hide_by_admin=0 ORDER BY ads.aid DESC LIMIT '.$offset.','.ROW_PER_PAGE);


  if(isset($showquery) && !empty($showquery)){ ?>
        <?php foreach($showquery as $showrow){ ?>
          <div class="col-md-3">
          <a href="single.php?ad_id=<?php echo (int)$showrow['aid'];?>" class="swiper-slide product-grid">
            <div class="img-wrap">
            <?php echo ($showrow['to_date'] != '' && $showrow['to_date'] > date('Y-m-d')) ? '<small class="feature-title">Featured</small>' : ''; ?>
              <img class="thumbnail-img" src="post-images/<?php echo $showrow['featured_img']; ?>">
              <?php if(isset($favorites)){
                  $fav = array_filter(explode(',',$favorites));
                  if(in_array($showrow['aid'],$fav)){ ?>
                    <span class="icon-fav active" data-id="<?php echo $showrow['aid'];?>" id="hearticon"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
                <?php }else{ ?>
                    <span class="icon-fav" data-id="<?php echo $showrow['aid'];?>" id="hearticon"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
                <?php }
                  }else{ ?>
                    <span class="icon-fav" data-id="<?php echo $showrow['aid'];?>" id="hearticon"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
                <?php } ?>
            </div>
            <div class="product-caption">
              <h4><?php echo $cur_format.' '. number_format($showrow['price']); ?></h4>
              <span class="title"><?php echo substr($showrow['ads_title'], 0, 32);?>...</span>
              <span class="location"><?php echo $showrow['state_name'].','.$showrow['city_name'];?></span>
              <span class="product-date"><?php echo $showrow['ads_date'];?></span>
            </div>
          </a>
          </div>
        <?php } ?>
      <?php } 
}


 ?>