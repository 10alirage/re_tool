<?php
    $directoryURI = $_SERVER['REQUEST_URI'];
    $path         = parse_url($directoryURI, PHP_URL_PATH);
    $last_part    = basename($path);

    // Fetch dynamic counts for sidebar badges
    $count_all_users = 0;
    $count_pending_verifications = 0;
    $count_active_subscriptions = 0;

    if (isset($DB) && is_object($DB)) {
        try {
            $count_all_users = (int)$DB->single("SELECT COUNT(*) FROM tbl_ui_login");
        } catch (Exception $e) {
            $count_all_users = 0;
        }

        try {
            $count_pending_verifications = (int)$DB->single("SELECT COUNT(*) FROM tbl_ui_login WHERE is_verified = 0 OR is_verified IS NULL");
        } catch (Exception $e) {
            $count_pending_verifications = 0;
        }

        try {
            // Count active subscriptions created/registered within the last 7 days (new payments)
            $count_active_subscriptions = (int)$DB->single("SELECT COUNT(*) FROM tbl_subscriptions WHERE status = 'active' AND start_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
        } catch (Exception $e) {
            $count_active_subscriptions = 0;
        }
    }
?>
<aside class="sidebar">
    <ul class="sidebar-nav active">
    <li class="<?php echo($last_part == 'dashboard.php') ? 'active' : ''; ?>"><a href="dashboard.php"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>
    <li class="<?php echo($last_part == 'posts.php') ? 'active' : ''; ?>"><a href="posts.php"><i class="fa fa-cube"></i> <span>Posts</span></a></li>
    <li >
      <a href="#" data-toggle="collapse" data-target="#submenu-1" class="<?php echo($last_part == 'allcat.php' || $last_part == 'addcat.php') ? '' : 'collapsed'; ?>"><i class="fa fa-th-large" aria-hidden="true"></i> <span>Categories</span> <span class="pull-right down-arrow"><i class="fa fa-fw fa-angle-down"></i></span></a>
        <ul id="submenu-1" class="collapse <?php echo($last_part == 'allcat.php' || $last_part == 'addcat.php') ? 'in' : ''; ?>">
          <li class="<?php echo($last_part == 'allcat.php') ? 'active' : ''; ?>"><a href="allcat.php"><i class="fa fa-angle-double-right"></i> All Category</a></li>
          <li class="<?php echo($last_part == 'addcat.php') ? 'active' : ''; ?>"><a href="addcat.php"><i class="fa fa-angle-double-right"></i> Add Category</a></li>
        </ul>
    </li>
    <li><a href="#" data-toggle="collapse" data-target="#submenu-2" class="<?php echo($last_part == 'allsubcat.php' || $last_part == 'addsubcat.php') ? '' : 'collapsed'; ?>"><i class="fa fa-th" aria-hidden="true"></i> <span>Subcategory</span> <span class="pull-right down-arrow"><i class="fa fa-fw fa-angle-down"></i></span></a>
      <ul id="submenu-2" class="collapse <?php echo($last_part == 'allsubcat.php' || $last_part == 'addsubcat.php') ? 'in' : ''; ?>">
          <li class="<?php echo($last_part == 'allsubcat.php') ? 'active' : ''; ?>"><a href="allsubcat.php"><i class="fa fa-angle-double-right"></i> All Subcategory</a></li>
          <li class="<?php echo($last_part == 'addsubcat.php') ? 'active' : ''; ?>"><a href="addsubcat.php"><i class="fa fa-angle-double-right"></i> Add Subcategory</a></li>
          <!-- <li><a href="#"><i class="fa fa-angle-double-right"></i> SUBMENU 1.3</a></li> -->
         </ul>
    </li>
    <li><a href="#" data-toggle="collapse" data-target="#submenu-6" class="<?php echo($last_part == 'allbrand.php' || $last_part == 'addbrand.php') ? '' : 'collapsed'; ?>"><i class="fa fa-tags" aria-hidden="true"></i> <span>Brand</span> <span class="pull-right down-arrow"><i class="fa fa-fw fa-angle-down"></i></span></a>
      <ul id="submenu-6" class="collapse <?php echo($last_part == 'allbrand.php' || $last_part == 'addbrand.php') ? 'in' : ''; ?>">
          <li class="<?php echo($last_part == 'allbrand.php') ? 'active' : ''; ?>"><a href="allbrand.php"><i class="fa fa-angle-double-right"></i> All Brand</a></li>
          <li class="<?php echo($last_part == 'addbrand.php') ? 'active' : ''; ?>"><a href="addbrand.php"><i class="fa fa-angle-double-right"></i> Add Brand</a></li>
          <!-- <li><a href="#"><i class="fa fa-angle-double-right"></i> SUBMENU 1.3</a></li> -->
         </ul>
    </li>
    <li><a href="#" data-toggle="collapse" data-target="#submenu-3" class="<?php echo($last_part == 'allusers.php' || $last_part == 'student_verification.php' || $last_part == 'subscriptions.php') ? '' : 'collapsed'; ?>"><i class="fa fa-users"></i> <span>Users</span> <span class="pull-right down-arrow"><i class="fa fa-fw fa-angle-down"></i></span></a>
      <ul id="submenu-3" class="collapse <?php echo($last_part == 'allusers.php' || $last_part == 'student_verification.php' || $last_part == 'subscriptions.php') ? 'in' : ''; ?>">
          <li class="<?php echo($last_part == 'allusers.php') ? 'active' : ''; ?>"><a href="allusers.php"><i class="fa fa-angle-double-right"></i> All Users <span class="badge pull-right" style="background-color: #d9534f; margin-top: 10px; margin-right: 10px;"><?php echo $count_all_users; ?></span></a></li>
          <li class="<?php echo($last_part == 'student_verification.php') ? 'active' : ''; ?>"><a href="student_verification.php"><i class="fa fa-angle-double-right"></i> Student Verifications <span class="badge pull-right" style="background-color: #d9534f; margin-top: 10px; margin-right: 10px;"><?php echo $count_pending_verifications; ?></span></a></li>
          <li class="<?php echo($last_part == 'subscriptions.php') ? 'active' : ''; ?>"><a href="subscriptions.php"><i class="fa fa-angle-double-right"></i> Subscriptions & Payments <span class="badge pull-right" style="background-color: #d9534f; margin-top: 10px; margin-right: 10px;"><?php echo $count_active_subscriptions; ?></span></a></li>
         </ul>
    </li>


    <li><a href="#" data-toggle="collapse" data-target="#submenu-5" class="<?php echo($last_part == 'allcustomFields.php' || $last_part == 'addcustomFields.php') ? '' : 'collapsed'; ?>"><i class="fa fa-users"></i> <span>AllcustomFields</span> <span class="pull-right down-arrow"><i class="fa fa-fw fa-angle-down"></i></span></a>
        <ul id="submenu-5" class="collapse <?php echo($last_part == 'allcustomFields.php' || $last_part == 'addcustomFields.php') ? 'in' : ''; ?>">
            <li class="<?php echo($last_part == 'allcustomFields.php') ? 'active' : ''; ?>"><a href="allcustomFields.php"><i class="fa fa-angle-double-right"></i> all customFields</a></li>
            <li class="<?php echo($last_part == 'addcustomFields.php') ? 'active' : ''; ?>"><a href="addcustomFields.php"><i class="fa fa-angle-double-right"></i> Add customFields</a></li>
        </ul>
    </li>
    <li><a href="#" data-toggle="collapse" data-target="#submenu-7" class="<?php echo($last_part == 'allstate.php' || $last_part == 'addstate.php') ? '' : 'collapsed'; ?>"><i class="fa fa-building-o" aria-hidden="true"></i> <span>States</span> <span class="pull-right down-arrow"><i class="fa fa-fw fa-angle-down"></i></span></a>
      <ul id="submenu-7" class="collapse <?php echo($last_part == 'allstate.php' || $last_part == 'addstate.php') ? 'in' : ''; ?>">
          <li class="<?php echo($last_part == 'allstate.php') ? 'active' : ''; ?>"><a href="allstate.php"><i class="fa fa-angle-double-right"></i> All State</a></li>
          <li class="<?php echo($last_part == 'addstate.php') ? 'active' : ''; ?>"><a href="addstate.php"><i class="fa fa-angle-double-right"></i> Add State</a></li>
         </ul>
    </li>
    <li><a href="#" data-toggle="collapse" data-target="#submenu-8" class="<?php echo($last_part == 'allcity.php' || $last_part == 'addcity.php') ? '' : 'collapsed'; ?>"><i class="fa fa-building-o" aria-hidden="true"></i> <span>Cities</span> <span class="pull-right down-arrow"><i class="fa fa-fw fa-angle-down"></i></span></a>
      <ul id="submenu-8" class="collapse <?php echo($last_part == 'allcity.php' || $last_part == 'addcity.php') ? 'in' : ''; ?>">
          <li class="<?php echo($last_part == 'allcity.php') ? 'active' : ''; ?>"><a href="allcity.php"><i class="fa fa-angle-double-right"></i> All City</a></li>
          <li class="<?php echo($last_part == 'addcity.php') ? 'active' : ''; ?>"><a href="addcity.php"><i class="fa fa-angle-double-right"></i> Add City</a></li>
         </ul>
    <li>
    <a href="reports.php">
        <i class="fa fa-flag"></i>
        <span>Reports</span>
    </a>
</li>
        </li>
    <li><a href="#" data-toggle="collapse" data-target="#submenu-settings" class="<?php echo($last_part == 'setting.php' || $last_part == 'banner-settings.php') ? '' : 'collapsed'; ?>"><i class="fa fa-building-o" aria-hidden="true"></i> <span>Settings</span> <span class="pull-right down-arrow"><i class="fa fa-fw fa-angle-down"></i></span></a>
      <ul id="submenu-settings" class="collapse <?php echo($last_part == 'setting.php' || $last_part == 'banner-settings.php') ? 'in' : ''; ?>">
          <li class="<?php echo($last_part == 'setting.php') ? 'active' : ''; ?>"><a href="setting.php"><i class="fa fa-angle-double-right"></i> General Settings</a></li>
          <li class="<?php echo($last_part == 'banner-settings.php') ? 'active' : ''; ?>"><a href="banner-settings.php"><i class="fa fa-angle-double-right"></i> Banner Settings</a></li>
         </ul>
    </li>
  </ul>
</aside>

