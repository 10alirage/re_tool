<?php
    if (! session_id()) {session_start();} //check session start
    if (! isset($_GET['scid']) || ! is_numeric($_GET['scid'])) {
    header('Location: ' . siteUrl);exit;
    }
    if (! file_exists('admin/php_files/config.php')) {
    header('Location: install/');
    die();
    }
    include 'admin/php_files/config.php'; //db connection
    $query_string = 'scid=' . $_GET['scid'];
    $cat_details  = $DB->query('SELECT tbl_subcategory.subcat_name,tbl_category.cid,tbl_category.cat_name FROM tbl_subcategory JOIN tbl_category ON tbl_category.cid = tbl_subcategory.cat_id WHERE sid=:id', ['id' => $_GET['scid']]);
    $subcat_name  = $cat_details[0]['subcat_name'];
    $cat_id       = $cat_details[0]['cid'];
    $cat_name     = $cat_details[0]['cat_name'];
    // dynamic title
    $title = $cat_name . ' - ' . $subcat_name;
    include 'header.php'; //include header
?>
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
                            <li><a href="category.php?cid=<?php echo $cat_id; ?>" class="active"><?php echo $cat_name; ?></a>
                            <?php
                            $sub_cat = $DB->query('SELECT tbl_subcategory.sid,tbl_subcategory.subcat_name,count(ads.aid) as count FROM tbl_subcategory JOIN ads ON ads.subcat_id = tbl_subcategory.sid WHERE tbl_subcategory.cat_id=:id GROUP BY tbl_subcategory.sid', ['id' => $cat_id]); ?>

                                <?php if (isset($sub_cat) && ! empty($sub_cat)) {?>
                                <ul>
                                    <?php foreach ($sub_cat as $row) {
                                        if ($row['sid'] == $_GET['scid']) {$active = 'class="active"';} else { $active = '';}?>
                                        <li><a href="sub-category.php?scid=<?php echo $row['sid']; ?>" <?php echo $active; ?> ><?php echo $row['subcat_name'] ?>(<?php echo $row['count'] ?>)</a></li>
                                    <?php }?>
                                </ul>
                                <?php }?>
                            </li>
                        </ul>
                    </div>
                    <?php
                        $states = $DB->query('SELECT tbl_state.state_id,tbl_state.state_name,count(ads.aid) as count FROM tbl_state JOIN ads ON ads.ad_state = tbl_state.state_id WHERE ads.subcat_id=:id GROUP BY tbl_state.state_id', ['id' => $_GET['scid']]);
                    ?>
                    <div class="filter-box">
                        <h5><i class="glyphicon glyphicon-map-marker"></i>Locations</h5>
                        <?php if (isset($states) && ! empty($states)) {?>
                        <ul>
                            <?php foreach ($states as $row) {?>
                                <li>
                                    <input type="radio" class="state" name="state-id"  id="check<?php echo $row['state_id']; ?>" value="<?php echo $row['state_id']; ?>">
                                    <label for="check<?php echo $row['state_id']; ?>"><?php echo $row['state_name'] ?>(<?php echo $row['count'] ?>)</label>
                                </li>
                            <?php }?>
                        </ul>
                        <?php }?>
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
                    <h4 class="pull-left"><?php echo $subcat_name; ?></h4>
                    <ol class="breadcrumb pull-right">
                        <li><a href="<?php echo siteUrl; ?>">Home</a></li>
                        <li><a href="category.php?cid=<?php echo $cat_id; ?>"><?php echo $cat_name ?></a></li>
                        <li><?php echo $subcat_name; ?></li>
                    </ol>

                </div>
                <?php
                    $limit = ROW_PER_PAGE;
                    if (isset($_GET['page'])) {
                        $page = $_GET['page'];
                    } else {
                        $page = 1;
                    }
                    $offset = ($page - 1) * $limit;

                    $total_records = $DB->column('SELECT count(ads.aid) as count FROM ads WHERE ads.subcat_id=:id AND ads.ads_status=1 AND ads.approve=1 AND ads.hide_by_admin=0 ORDER BY ads.aid DESC', ['id' => $_GET['scid']]);
                    $products      = $DB->query('SELECT ads.aid,ads.ads_title,ads.price,ads.featured_img,ads.ads_date,ads.price_type,tbl_state.state_name,tbl_city.city_name,tbl_featured_ads.to_date FROM ads LEFT JOIN tbl_ui_login ON tbl_ui_login.id=ads.users LEFT JOIN tbl_state ON tbl_state.state_id=ads.ad_state LEFT JOIN tbl_city ON tbl_city.city_id=ads.ad_city LEFT JOIN tbl_featured_ads ON tbl_featured_ads.post = ads.aid WHERE ads.subcat_id=:id AND ads.ads_status=1 AND ads.approve=1 AND ads.hide_by_admin=0 ORDER BY ads.aid DESC LIMIT ' . $offset . ', ' . $limit, ['id' => $_GET['scid']]);
                ?>
                <div class="site-content">
                    <div class="clearfix">
                        <span class="total-records"><?php //echo count($products); ?> <b><?php echo $subcat_name; ?></b></span>
                        <div class="form-group">
                            <label for="">Sort By :</label>
                            <select class="form-control sort-by">
                                <option value="all" selected="">Date Published</option>
                                <option value="l-h">Price : Low to High</option>
                                <option value="h-l">Price: High to Low</option>
                            </select>
                            <input type="hidden" class="subcat" value="<?php echo $_GET['scid']; ?>">
                            <input type="hidden" class="cat" value="<?php echo $cat_id; ?>">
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
                    </div>
                    <?php
                        if ($total_records[0] > 0) {
                            $total_page = ceil($total_records[0] / $limit);

                            echo '<ul class="pagination admin-pagination">';
                            if ($page > 1) {
                                echo '<li><a href="sub-category.php?' . $query_string . '&page=' . ($page - 1) . '">Prev</a></li>';
                            }
                            for ($i = 1; $i <= $total_page; $i++) {
                                if ($i == $page) {
                                    $active = "active";
                                } else {
                                    $active = "";
                                }
                                if ($total_page > 1) {
                                    echo '<li class="' . $active . '"><a href="sub-category.php?' . $query_string . '&page=' . $i . '">' . $i . '</a></li>';
                                }
                            }
                            if ($total_page > $page) {
                                echo '<li><a href="sub-category.php?' . $query_string . '&page=' . ($page + 1) . '">Next</a></li>';
                            }
                            echo '</ul>';
                    }?>
                <?php }?>
            </div>
		</div>
	</div>
</div>

</div>
</div>
</div>

</div>
<!-- category section -->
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