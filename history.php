<?php
    if (! session_id()) { session_start(); }

    if (! file_exists('admin/php_files/config.php')) {
        header("Location: install/");
        die();
    }
    include 'admin/php_files/config.php';

    if (! isset($_SESSION['uid']) || empty($_SESSION['uid'])) {
        header("Location: " . siteUrl);
        exit;
    }

    $user_id = intval($_SESSION['uid']);

    $title = $DB->single('SELECT site_title FROM tbl_settings');
    $title = (isset($_SESSION['username']) ? $_SESSION['username'] : 'User') . ' | Activity History | ' . $title;

    include 'header.php';

    // Summary statistics
    $total_posts_count = $DB->single('SELECT COUNT(*) FROM ads WHERE users = :uid', ['uid' => $user_id]);
    $active_posts_count = $DB->single('SELECT COUNT(*) FROM ads WHERE users = :uid AND ads_status = 1 AND approve = 1 AND hide_by_admin = 0', ['uid' => $user_id]);
    $sold_posts_count = $DB->single('SELECT COUNT(*) FROM ads WHERE users = :uid AND (ads_status = 0 OR deactive_date IS NOT NULL)', ['uid' => $user_id]);
    $total_value_sum = $DB->single('SELECT SUM(price) FROM ads WHERE users = :uid', ['uid' => $user_id]);
    $total_value_sum = $total_value_sum ? $total_value_sum : 0;

    // Filters and search
    $status_filter = isset($_GET['status']) ? trim($_GET['status']) : 'all';
    $search_q = isset($_GET['q']) ? trim($_GET['q']) : '';

    $where = ["ads.users = :uid"];
    $params = ['uid' => $user_id];

    if ($status_filter === 'active') {
        $where[] = "(ads.ads_status = 1 AND ads.approve = 1 AND ads.hide_by_admin = 0)";
    } elseif ($status_filter === 'sold') {
        $where[] = "(ads.ads_status = 0 OR ads.deactive_date IS NOT NULL)";
    } elseif ($status_filter === 'pending') {
        $where[] = "(ads.approve != 1)";
    }

    if (! empty($search_q)) {
        $where[] = "ads.ads_title LIKE :search";
        $params['search'] = '%' . $search_q . '%';
    }

    $sql = "SELECT ads.aid, ads.ads_title, ads.ads_img, ads.featured_img, ads.description, ads.price, ads.ads_date, ads.deactive_date, ads.ads_status, ads.users, ads.hide_by_admin, ads.approve, tbl_category.cat_name, tbl_subcategory.subcat_name, tbl_featured_ads.to_date 
            FROM ads 
            LEFT JOIN tbl_category ON tbl_category.cid = ads.cat_id
            LEFT JOIN tbl_subcategory ON tbl_subcategory.sid = ads.subcat_id
            LEFT JOIN tbl_featured_ads ON tbl_featured_ads.post = ads.aid 
            WHERE " . implode(' AND ', $where) . " 
            ORDER BY ads.aid DESC";

    $history_items = $DB->query($sql, $params);
?>

<style>
.history-stats-card {
    background: #ffffff;
    border: 1px solid #e1e8ed;
    border-radius: 8px;
    padding: 18px 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.03);
    display: flex;
    align-items: center;
}
.history-stats-card .icon-box {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    margin-right: 15px;
}
.icon-box-primary { background: #ebf5ff; color: #007bff; }
.icon-box-success { background: #e6f9ed; color: #28a745; }
.icon-box-warning { background: #fff8e6; color: #ffc107; }
.icon-box-info { background: #e0f7fa; color: #17a2b8; }
.history-stats-card h4 {
    margin: 0;
    font-weight: 700;
    font-size: 22px;
    color: #333;
}
.history-stats-card p {
    margin: 0;
    color: #6c757d;
    font-size: 13px;
}
.history-filter-bar {
    background: #fff;
    border: 1px solid #e1e8ed;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 25px;
}
.badge-status {
    padding: 5px 10px;
    font-size: 11px;
    font-weight: 600;
    border-radius: 4px;
    text-transform: uppercase;
    display: inline-block;
}
.badge-active { background-color: #28a745; color: #fff; }
.badge-sold { background-color: #6c757d; color: #fff; }
.badge-pending { background-color: #ffc107; color: #212529; }
.badge-hidden { background-color: #dc3545; color: #fff; }
.badge-featured { background-color: #ffc107; color: #000; margin-left: 5px; }
.history-table img {
    border-radius: 6px;
    object-fit: cover;
}
</style>

<div id="main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="page-heading" style="margin-bottom: 25px; border-bottom: 2px solid #007bff; padding-bottom: 10px;">
                    <h3 style="margin: 0; font-weight: 700; color: #222;">
                        <i class="fa fa-history" style="color: #007bff;"></i> User Activity & Post History
                    </h3>
                    <p style="margin: 5px 0 0 0; color: #777;">Tirada iyo taariikhda dhammaan aug-yadii/post-yadii aad soo gelisay website-ka.</p>
                </div>
            </div>
        </div>

        <!-- Metric Statistics Cards -->
        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="history-stats-card">
                    <div class="icon-box icon-box-primary">
                        <i class="fa fa-list-alt"></i>
                    </div>
                    <div>
                        <h4><?php echo number_format($total_posts_count); ?></h4>
                        <p>Total Posts History</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="history-stats-card">
                    <div class="icon-box icon-box-success">
                        <i class="fa fa-check-circle"></i>
                    </div>
                    <div>
                        <h4><?php echo number_format($active_posts_count); ?></h4>
                        <p>Active Ads</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="history-stats-card">
                    <div class="icon-box icon-box-warning">
                        <i class="fa fa-tag"></i>
                    </div>
                    <div>
                        <h4><?php echo number_format($sold_posts_count); ?></h4>
                        <p>Sold / Deactivated</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="history-stats-card">
                    <div class="icon-box icon-box-info">
                        <i class="fa fa-money"></i>
                    </div>
                    <div>
                        <h4><?php echo $cur_format . ' ' . number_format($total_value_sum); ?></h4>
                        <p>Total Listed Value</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="row">
            <div class="col-md-12">
                <div class="history-filter-bar">
                    <form method="GET" action="history.php" class="form-inline" style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;">
                        <div class="form-group" style="margin-bottom: 5px;">
                            <label style="margin-right: 10px; font-weight: 600;">Status Filter:</label>
                            <a href="history.php?status=all<?php echo !empty($search_q) ? '&q='.urlencode($search_q) : ''; ?>" class="btn btn-sm <?php echo $status_filter === 'all' ? 'btn-primary' : 'btn-default'; ?>">All (<?php echo $total_posts_count; ?>)</a>
                            <a href="history.php?status=active<?php echo !empty($search_q) ? '&q='.urlencode($search_q) : ''; ?>" class="btn btn-sm <?php echo $status_filter === 'active' ? 'btn-success' : 'btn-default'; ?>">Active (<?php echo $active_posts_count; ?>)</a>
                            <a href="history.php?status=sold<?php echo !empty($search_q) ? '&q='.urlencode($search_q) : ''; ?>" class="btn btn-sm <?php echo $status_filter === 'sold' ? 'btn-warning' : 'btn-default'; ?>">Sold / Inactive (<?php echo $sold_posts_count; ?>)</a>
                        </div>
                        <div class="form-group" style="margin-bottom: 5px;">
                            <input type="hidden" name="status" value="<?php echo htmlspecialchars($status_filter); ?>">
                            <div class="input-group">
                                <input type="text" name="q" class="form-control input-sm" placeholder="Search title..." value="<?php echo htmlspecialchars($search_q); ?>">
                                <span class="input-group-btn">
                                    <button class="btn btn-sm btn-primary" type="submit"><i class="fa fa-search"></i> Search</button>
                                </span>
                            </div>
                            <?php if (!empty($search_q) || $status_filter !== 'all') { ?>
                                <a href="history.php" class="btn btn-sm btn-danger" style="margin-left: 5px;"><i class="fa fa-times"></i> Reset</a>
                            <?php } ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- History Records Table -->
        <div class="row">
            <div class="col-md-12">
                <div class="single-box" style="background:#fff; border:1px solid #e1e8ed; border-radius:8px; padding:20px; box-shadow:0 2px 5px rgba(0,0,0,0.03);">
                    <?php if (isset($history_items) && ! empty($history_items)) { ?>
                        <div class="table-responsive">
                            <table class="table table-hover history-table" style="margin-bottom: 0;">
                                <thead>
                                    <tr style="background:#f8f9fa;">
                                        <th style="width:140px;">Date Posted</th>
                                        <th style="width:90px;">Image</th>
                                        <th>Title & Details</th>
                                        <th style="width:120px;">Price</th>
                                        <th style="width:140px;">Status</th>
                                        <th style="width:160px; text-align:center;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($history_items as $row) { ?>
                                        <tr>
                                            <td>
                                                <i class="fa fa-calendar-o text-muted"></i> <b><?php echo date('d M, Y', strtotime($row['ads_date'])); ?></b>
                                                <?php if (! empty($row['deactive_date'])) { ?>
                                                    <br><small class="text-muted">Deactivated: <?php echo date('d M, Y', strtotime($row['deactive_date'])); ?></small>
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <?php if (! empty($row['featured_img'])) { ?>
                                                    <img src="post-images/<?php echo htmlspecialchars($row['featured_img']); ?>" width="75" height="60">
                                                <?php } else { ?>
                                                    <img src="images/default-img.png" width="75" height="60">
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <h5 style="margin: 0 0 5px 0; font-weight: 700;">
                                                    <a href="single.php?id=<?php echo $row['aid']; ?>" style="color:#222; text-decoration:none;">
                                                        <?php echo htmlspecialchars($row['ads_title']); ?>
                                                    </a>
                                                    <?php if ($row['to_date'] != '' && $row['to_date'] > date('Y-m-d')) { ?>
                                                        <span class="badge badge-featured"><i class="fa fa-star"></i> Featured</span>
                                                    <?php } ?>
                                                </h5>
                                                <small class="text-muted">
                                                    Category: <b><?php echo htmlspecialchars(isset($row['cat_name']) ? $row['cat_name'] : 'General'); ?></b>
                                                    <?php if (!empty($row['subcat_name'])) { echo ' &rarr; ' . htmlspecialchars($row['subcat_name']); } ?>
                                                </small>
                                            </td>
                                            <td>
                                                <h4 style="margin: 0; font-weight: 700; color: #28a745;">
                                                    <?php echo $cur_format . ' ' . number_format($row['price']); ?>
                                                </h4>
                                            </td>
                                            <td>
                                                <?php if ($row['hide_by_admin'] == '1') { ?>
                                                    <span class="badge-status badge-hidden"><i class="fa fa-ban"></i> Hidden</span>
                                                <?php } elseif ($row['approve'] != '1') { ?>
                                                    <span class="badge-status badge-pending"><i class="fa fa-clock-o"></i> Pending</span>
                                                <?php } elseif ($row['ads_status'] == '1') { ?>
                                                    <span class="badge-status badge-active"><i class="fa fa-check"></i> Active</span>
                                                <?php } else { ?>
                                                    <span class="badge-status badge-sold"><i class="fa fa-times"></i> Sold/Inactive</span>
                                                <?php } ?>
                                            </td>
                                            <td style="text-align: center; vertical-align: middle;">
                                                <a href="single.php?id=<?php echo $row['aid']; ?>" class="btn btn-xs btn-default" title="View Ad"><i class="fa fa-eye"></i></a>
                                                <a href="edit-post.php?id=<?php echo $row['aid']; ?>" class="btn btn-xs btn-info" title="Edit Ad"><i class="fa fa-pencil"></i></a>
                                                <a href="delete-post.php?id=<?php echo $row['aid']; ?>" class="btn btn-xs btn-danger" title="Delete Post" onclick="return confirm('Ma meel-marisaa in aad tirtirto post-gan taariikhdaada?');"><i class="fa fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } else { ?>
                        <div style="text-align: center; padding: 40px 20px;">
                            <i class="fa fa-history" style="font-size: 48px; color: #ccc; margin-bottom: 15px;"></i>
                            <h4>Wax taariikh ama post ah oo la helay ma jiro</h4>
                            <p class="text-muted">Weli ma aadan soo gelin wax post ah ama raadintaada waxba kuma so bixin.</p>
                            <a href="add_post.php" class="btn btn-success" style="margin-top: 10px;"><i class="fa fa-plus"></i> Ku dar Post Cusub</a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
