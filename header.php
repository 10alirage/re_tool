<?php
    if (! session_id()) {session_start();}

    // fetch site details
    $site_details = $DB->query('SELECT site_logo, favicon, site_name, site_desc, cur_format FROM tbl_settings');
    // set currency format
    if (isset($site_details[0]['cur_format']) && $site_details[0]['cur_format'] != '') {
    $cur_format = $site_details[0]['cur_format'];
    } else {
    $cur_format = '$';
    }
?>
<!DOCTYPE html>
<html>
<head>
  <title><?php echo isset($title) ? $title : 'ReTool'; ?></title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?php echo isset($site_details[0]['site_desc']) ? $site_details[0]['site_desc'] : ''; ?>">
  <link rel="icon" href="images/site-images/<?php echo isset($site_details[0]['favicon']) ? $site_details[0]['favicon'] : ''; ?>" type="image/png" sizes="16x16">
  <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="assets/css/style.css">
  <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.min.css">
  <link rel="stylesheet" href="assets/css/animate.min.css">
  <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
  <link rel="stylesheet" href="assets/css/owl.theme.default.css">
  <link rel="stylesheet" href="assets/css/easy-autocomplete.min.css">
  <link rel="stylesheet" href="assets/css/validationEngine.jquery.min.css">
  <link rel="stylesheet" href="assets/css/dropzone.css">
</head>
<body>
  <div id="wrapper">
    <header id="header" class="container-fluid">
        <div class="row">
            <div class="col-md-2 col-sm-3">
            <a class="logo" href="index.php">
              <?php
                  $logoFile = isset($site_details[0]['site_logo']) ? trim($site_details[0]['site_logo']) : '';
                  if ($logoFile !== '') {
                      $logoRel = 'images/site-images/' . $logoFile;
                      $logoFs  = __DIR__ . '/' . $logoRel;
                      if (file_exists($logoFs)) {
                          $mime        = function_exists('mime_content_type') ? mime_content_type($logoFs) : 'image/png';
                          $data        = base64_encode(file_get_contents($logoFs));
                          $logoDataUrl = 'data:' . $mime . ';base64,' . $data;
                          echo '<img src="' . $logoDataUrl . '" alt="' . htmlspecialchars($site_details[0]['site_name']) . '" style="max-width:100%;height:auto;">';
                      } else {
                          echo '<h1 class="site-title" style="margin:0;font-size:18px;line-height:1;">' . htmlspecialchars($site_details[0]['site_name']) . '</h1>';
                      }
                  } else {
                      echo '<h1 class="site-title" style="margin:0;font-size:18px;line-height:1;">' . htmlspecialchars($site_details[0]['site_name']) . '</h1>';
                  }
              ?>
            </a>
          </div>
          <div class="col-md-2 col-sm-3 location-box">
            <div class="input-group">
              <span class="input-group-addon iconmap" id="basic-addon1"><span class="glyphicon glyphicon-map-marker" aria-hidden="true"></span></span>
              <input type="text" id="searchLocation" class="form-control inputlocation" placeholder="Location" aria-describedby="basic-addon1">
            </div>
            <ul class="location-list"></ul>
          </div>
          <div class="col-md-6 col-sm-3 search-box">
            <div class="input-group">
              <input type="text" id="titleSearch" name="search" class="form-control inputsearch" placeholder="Find Car, Mobile Phones and more...">
              <span class="input-group-btn">
                <button class="btn btn-primary btnsearch" id="submitSearch" type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
              </span>
            </div>
            <ul class="search-response"></ul>
          </div>
          <div class="col-md-2 col-sm-3">
          <?php if (isset($_SESSION['uid'])) {?>
            <div class="dropdown">
              <div class="account" id="dLabel" type="button" data-toggle="dropdown" aria-haspopup="true">
                 <img src="images/default-user-default.png" class="profile-circle"/>
                <span class="caret"></span>
              </div>
              <ul class="dropdown-menu" aria-labelledby="dLabel">
                <li><a href="edit-profile.php"><img src="images/caticons/profile.svg" width="15px" height="15px"> Profile</a></li>
                <li><a href="myads.php"><img src="images/caticons/file.svg" width="15px" height="20px"> My Ads</a></li>
                <li><a href="history.php"><img src="images/caticons/history.svg" width="15px" height="20px"> History</a></li>
                <li><a href="messages.php"><img src="images/caticons/chat.svg" width="15px" height="20px"> Messages <span id="unread-count-header" class="badge" style="background:#d9534f;margin-left:6px;display:none;"></span></a></li>
                <li><a href="myfav.php"><img src="images/caticons/fav.svg" width="15px" height="20px"> Favourites</a></li>
                <li><a href="setting.php"><img src="images/caticons/setting.svg" width="20px" height="20px"> Settings</a></li>
                <li><a href="logout.php"><img src="images/caticons/exit.svg" width="15px" height="20px"> Logout</a></li>
              </ul>
            </div>
            <a class="btn btn-primary login-btn" href="add_post.php"><i class="fa fa-camera" aria-hidden="true"></i> SELL</a>
          <?php } else {?>
            <button data-toggle="modal" data-target="#myModal" class="btn btn-primary login-btn" type="button">Login</button>
            <button data-toggle="modal" data-target="#myModal" class="btn btn-primary login-btn" type="button"><i class="fa fa-camera" aria-hidden="true"></i> SELL</button>
          <?php include 'login_modal.php';}?>
          </div>
        </div>
    </header>

    <script>
    // fetch unread count for messages
    <?php if (isset($_SESSION['uid'])) {?>
    fetch('admin/php_files/chat.php?action=list').then(r=>r.json()).then(data=>{
      if(data.status=='ok'){
        var unread = 0;
        data.conversations.forEach(function(c){ unread += parseInt(c.unread); });
        if(unread>0){ var el = document.getElementById('unread-count-header'); el.style.display='inline-block'; el.innerText = unread; }
      }
    });
    <?php }?>
    </script>

    <?php
        // Soo jiido kaliya Mobile Phones iyo Computers & Laptops
        $menu_items = $DB->query("SELECT sid, subcat_name FROM tbl_subcategory WHERE subcat_name IN ('Mobile Phones', 'Computers & Laptops')");
        if (isset($menu_items) && ! empty($menu_items)) {
        ?>
      <div id="menuBar" class="bg-primary">
          <div class="container">
            <div class="row">
              <div class="col-md-12">
                <ul class="menu-list">
                  <?php foreach ($menu_items as $r) {?>
                    <li><a href="sub-category.php?scid=<?php echo $r['sid']; ?>"><?php echo $r['subcat_name']; ?></a></li>
                  <?php }?>
                </ul>
              </div>
            </div>
          </div>
      </div>
    <?php }?>
