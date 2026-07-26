<?php
    if (! session_id()) {session_start();} //check session start

    if (! file_exists('admin/php_files/config.php')) {
    header('Location: install/');
    die();
    }
    include 'admin/php_files/config.php'; // db connection

    if (isset($_GET['t'])) {
    $search = validate($_GET['t']);
    }
    $query_string = '';
?>
 <?php
     $city_id = '';
     if (isset($_GET['c'])) {
         $query_string .= 'c=' . $_GET['c'];
         $city_id       = $_GET['c'];
         $city_name     = $DB->single('SELECT city_name FROM tbl_city WHERE city_id=:id', ['id' => $_GET['c']]);
     }

     $state_id = '';
     if (isset($_GET['s'])) {
         $query_string .= '&s=' . $_GET['s'];
         $state_id      = $_GET['s'];
         $state_name    = $DB->single('SELECT state_name FROM tbl_state WHERE state_id=:id', ['id' => $_GET['s']]);
     }

     $subcat_id = '';
     if (isset($_GET['sca'])) {
         $query_string .= '&sca=' . $_GET['sca'];
         $subcat_id     = $_GET['sca'];
         $subcat_name   = $DB->single('SELECT subcat_name FROM tbl_subcategory WHERE sid=:id', ['id' => $_GET['sca']]);
     }

     $cat_id = '';
     if (isset($_GET['ca'])) {
         $query_string .= '&ca=' . $_GET['ca'];
         $cat_id        = $_GET['ca'];
         $cat_name      = $DB->single('SELECT cat_name FROM tbl_category WHERE cid=:id', ['id' => $_GET['ca']]);
     }

     if (isset($search)) {
         $query_string .= '&t=' . $_GET['t'];
         $title         = $search;
     } else if (isset($subcat_name) && isset($cat_name)) {
         $title = $subcat_name;
     } else if (isset($cat_name)) {
         $title = $cat_name;
     } else {
         $title = $DB->single('SELECT site_title FROM tbl_settings'); // fetch title
     }
     $params = [];
     $where  = '';

     if (isset($_GET['c']) && $_GET['c'] != '') {
         $where          .= 'WHERE ads.ad_city=:city';
         $params['city']  = $_GET['c'];
     }
     if (isset($_GET['s']) && $_GET['s'] != '') {
         if ($where != '') {
        $where .= ' AND ads.ad_state=:state';
         } else {
        $where .= 'WHERE ads.ad_state= :state';
         }

         $params['state'] = $_GET['s'];
     }
     if (isset($_GET['ca']) && $_GET['ca'] != '') {
         if ($where != '') {
        $where .= ' AND ads.cat_id=:cat';
         } else {
        $where .= 'WHERE ads.cat_id=:cat';
         }

         $params['cat'] = $_GET['ca'];
     }
     if (isset($_GET['sca']) && $_GET['sca'] != '') {
         if ($where != '') {
        $where .= ' AND ads.subcat_id=:subcat';
         } else {
        $where .= 'WHERE ads.subcat_id=:subcat';
         }

         $params['subcat'] = $_GET['sca'];
     }
     if (isset($search) && !empty($search)) {
         if ($where != '') {
             $where .= ' AND ads.ads_title LIKE :search';
         } else {
             $where .= ' WHERE ads.ads_title LIKE :search';
         }

         $params['search'] = "%{$search}%";
     }
     $date  = date('Y-m-d');
     $limit = ROW_PER_PAGE;
     if (isset($_GET['page'])) {
         $page = $_GET['page'];
     } else {
         $page = 1;
     }
     $offset        = ($page - 1) * $limit;
     $total_records = $DB->column('SELECT count(ads.aid) as count FROM ads ' . $where . ' AND ads.ads_status=1 AND ads.approve=1 AND ads.hide_by_admin=0', $params);

     $products = $DB->query('SELECT ads.aid,ads.ads_title,ads.price,ads.featured_img,ads.ads_date,ads.cat_id,ads.subcat_id,ads.ad_state,ads.ad_city,ads.price_type,tbl_state.state_name,tbl_city.city_name,tbl_featured_ads.to_date FROM ads LEFT JOIN tbl_ui_login ON tbl_ui_login.id=ads.users LEFT JOIN tbl_state ON tbl_state.state_id=ads.ad_state LEFT JOIN tbl_city ON tbl_city.city_id=ads.ad_city LEFT JOIN tbl_featured_ads ON tbl_featured_ads.post = ads.aid ' . $where . ' AND ads.ads_status=1 AND ads.approve=1 AND ads.hide_by_admin=0 ORDER BY ads.price_type DESC LIMIT ' . $offset . ',' . $limit, $params);
 include 'header.php'; // include header ?>
<div id="main-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-3 col-md-4">
        <div class="filter-sidebar">
          <h4><i class="fa fa-filter"></i> Filters</h4>
          <div class="filter-box">
            <h5><i class="glyphicon glyphicon-th"></i>Categories</h5>
            <ul>
              <li><a href="category.php">All Categories</a>
              <?php if (isset($cat_name)) {?>
                <li><a class="active" href="category.php?cid=<?php echo $cat_id; ?>"><?php echo $cat_name; ?></a>
                  <?php
                      $subcategory = $DB->query('SELECT tbl_subcategory.sid,tbl_subcategory.subcat_name,count(ads.aid) as count FROM tbl_subcategory JOIN ads ON ads.subcat_id = tbl_subcategory.sid WHERE tbl_subcategory.cat_id=:id AND ads.ads_status=1 AND ads.approve=1 AND ads.hide_by_admin=0 GROUP BY tbl_subcategory.sid', ['id' => $cat_id]);
                      if (isset($subcategory) && ! empty($subcategory)) {?>
                      <ul>
                      <?php foreach ($subcategory as $sub) {
                                  if ($sub['sid'] == $subcat_id) {
                                      $active = 'class="active"';
                                  } else {
                                      $active = '';
                              }?>
                          <li><a <?php echo $active; ?> href="sub-category.php?scid=<?php echo $sub['sid']; ?>"><?php echo $sub['subcat_name']; ?>(<?php echo $sub['count'] ?>)</a></li>
                      <?php }?>
                    </ul>
                    <?php }
                        ?>
                </li>
              <?php } else {
                      $categories = $DB->query('SELECT tbl_category.cid,tbl_category.cat_name,count(ads.aid) as count FROM tbl_category JOIN ads ON ads.cat_id = tbl_category.cid WHERE ads.ads_title LIKE :search GROUP BY tbl_category.cid', ['search' => "%{$_GET['t']}%"]);
              }?>
            </ul>
          </div>
          <div class="filter-box">
            <h5><i class="glyphicon glyphicon-map-marker"></i>Locations</h5>
            <?php
            if (isset($state_name)) {?>
              <ul>
                <li>
                    <input type="radio" class="state" name="state-id"  id="check<?php echo $state_id; ?>" value="<?php echo $state_id; ?>" checked>
                    <label for="check<?php echo $state_id; ?>"><?php echo $state_name ?></label>
                </li>
              </ul>
            <?php } else {
                    if (isset($search)) {
                        $states = $DB->query('SELECT tbl_state.state_id,tbl_state.state_name,count(ads.aid) as count FROM tbl_state JOIN ads ON ads.ad_state = tbl_state.state_id WHERE ads.ads_title LIKE :search AND ads.ads_status=1 AND ads.approve=1 AND ads.hide_by_admin=0 GROUP BY tbl_state.state_id', ['search' => "%$search%"]);
                    } elseif (isset($cat_name) && ! isset($subcat_name)) {
                        $states = $DB->query('SELECT tbl_state.state_id,tbl_state.state_name,count(ads.aid) as count FROM tbl_state JOIN ads ON ads.ad_state = tbl_state.state_id WHERE ads.cat_id = :search AND ads.ads_status=1 AND ads.approve=1 AND ads.hide_by_admin=0 GROUP BY tbl_state.state_id', ['search' => $cat_id]);
                    } elseif (isset($subcat_name)) {
                        $states = $DB->query('SELECT tbl_state.state_id,tbl_state.state_name,count(ads.aid) as count FROM tbl_state JOIN ads ON ads.ad_state = tbl_state.state_id WHERE ads.subcat_id = :search AND ads.ads_status=1 AND ads.approve=1 AND ads.hide_by_admin=0 GROUP BY tbl_state.state_id', ['search' => $subcat_id]);
                    } else {
                        $states = $DB->query('SELECT tbl_state.state_id,tbl_state.state_name,count(ads.aid) as count FROM tbl_state JOIN ads ON ads.ad_state = tbl_state.state_id WHERE ads.ads_status=1 AND ads.approve=1 AND ads.hide_by_admin=0 GROUP BY tbl_state.state_id');
                    }
                if (isset($states) && ! empty($states)) {?>
            <ul>
              <?php foreach ($states as $row) {?>
                  <li>
                      <input type="radio" class="state" name="state-id"  id="check<?php echo $row['state_id']; ?>" value="<?php echo $row['state_id']; ?>">
                      <label for="check<?php echo $row['state_id']; ?>"><?php echo $row['state_name'] ?>(<?php echo $row['count'] ?>)</label>
                  </li>
              <?php }?>
            </ul>
            <?php }
            }?>
          </div>
          <div class="filter-box">
            <h5><i class="glyphicon glyphicon-cog"></i>Budget</h5>
            <div class="input-group input-group-sm">
              <input type="number" class="form-control min-budget" min="0" max="1000000" placeholder="min">
              <input type="number" class="form-control max-budget" min="0" max="1000000" placeholder="max">
              <span class="input-group-btn">
                  <button class="btn btn-primary apply-budget">Apply</button>
              </span>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-9 col-md-8">
        <div class="page-heading clearfix">
          <h4 class="pull-left">Search Results</h4>
          <ol class="breadcrumb pull-right">
              <li><a href="<?php echo siteUrl; ?>">Home</a></li>
              <li>Search</li>
          </ol>
        </div>
        <div class="site-content">
          <div class="clearfix">
          <?php
              $location = '';
              if (isset($city_name)) {
                  $location .= 'in ' . $city_name;
              } else if (isset($city_name) && isset($state_name)) {
                  $location .= 'in ' . $city_name;
              } else if (isset($state_name)) {
                  $location .= 'in ' . $state_name;
              }
          ?>
            <span class="total-records"><span class="count"><?php //echo count($products); ?></span><b><?php echo $title; ?></b> <?php echo $location; ?></span>
            <div class="form-group">
              <label for="">Sort By :</label>
              <select class="form-control sort-by">
                  <option value="all" selected="">Date Published</option>
                  <option value="l-h">Price : Low to High</option>
                  <option value="h-l">Price: High to Low</option>
              </select>
              <input type="hidden" class="cat" value="<?php echo $cat_id; ?>">
              <input type="hidden" class="subcat" value="<?php echo $subcat_id; ?>">
            </div>
          </div>
          <div class="products-list row">
          <?php
              if (isset($_SESSION['uid'])) {
                  $uid       = $_SESSION['uid'];
                  $favorites = $DB->single('SELECT fav FROM tbl_ui_login WHERE id=:id', ['id' => $uid]);
              }
          if (isset($products) && ! empty($products)) {?>
            <?php foreach ($products as $showrow) {?>
            <div class="col-md-4 col-sm-6">
              <a href="single.php?ad_id=<?php echo (int)$showrow['aid']; ?>" class="product-grid">
                <div class="img-wrap">
                <?php echo($showrow['to_date'] != '' && $showrow['to_date'] > date('Y-m-d')) ? '<small class="feature-title">Featured</small>' : ''; ?>
                  <img class="thumbnail-img" src="post-images/<?php echo $showrow['featured_img']; ?>">
                  <?php if (isset($favorites)) {
                          $fav = array_filter(explode(',', $favorites));
                      if (in_array($showrow['aid'], $fav)) {?>
                        <span class="icon-fav active" data-id="<?php echo $showrow['aid']; ?>" id="hearticon"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
                    <?php } else {?>
                        <span class="icon-fav" data-id="<?php echo $showrow['aid']; ?>" id="hearticon"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
                    <?php }
                    } else {?>
                        <span class="icon-fav" data-id="<?php echo $showrow['aid']; ?>" id="hearticon"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
                    <?php }?>
                </div>
                <div class="product-caption">
                  <h4><?php echo $cur_format . ' ' . number_format($showrow['price']); ?></h4>
                  <span class="title"><?php echo substr($showrow['ads_title'], 0, 32); ?>...</span>
                  <span class="location"><?php echo $showrow['state_name'] . ',' . $showrow['city_name']; ?></span>
                  <span class="product-date"><?php echo date('d M, Y', strtotime($showrow['ads_date'])); ?></span>
                </div>
              </a>
            </div>
          <?php }?>
          <?php }?>
          </div>
          <?php
              if ($total_records[0] > 0) {
                  $total_page = ceil($total_records[0] / $limit);

                  echo '<ul class="pagination admin-pagination">';
                  if ($page > 1) {
                      echo '<li><a href="search.php?' . $query_string . '&page=' . ($page - 1) . '">Prev</a></li>';
                  }
                  for ($i = 1; $i <= $total_page; $i++) {
                      if ($i == $page) {
                          $active = "active";
                      } else {
                          $active = "";
                      }
                      if ($total_page > 1) {
                          echo '<li class="' . $active . '"><a href="search.php?' . $query_string . '&page=' . $i . '">' . $i . '</a></li>';
                      }
                  }
                  if ($total_page > $page) {
                      echo '<li><a href="search.php?cid=' . $query_string . '&page=' . ($page + 1) . '">Next</a></li>';
                  }

                  echo '</ul>';
          }?>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- category section -->
<?php include 'footer.php'; ?>
</body>
</html>