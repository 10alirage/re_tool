<?php
    if (! session_id()) {session_start();} // check session started

    if (! isset($_SESSION['uid'])) { // check session exists
    header("Location: " . siteUrl);
    }
    // echo $_SESSION['uid']; exit;
    if (! file_exists('admin/php_files/config.php')) {
    header('Location: install/');
    die();
    }
    include 'admin/php_files/config.php'; // db connection

    $title = $DB->single('SELECT site_title FROM tbl_settings'); // fetch title
    $title = $_SESSION['username'] . ' | ' . $title;             // dynamic title

    include 'header.php'; // include header
    $uid    = $_SESSION['uid'];
    $result = $DB->query("SELECT id,uname,student_id,is_verified,email,aboutme,phone,state_id,city_id,profile_img FROM tbl_ui_login WHERE tbl_ui_login.id=:uid", ['uid' => $uid]);
?>
<div id="main-content">
  <div class="container">
    <div class="row">
      <div class="col-md-3">
        <div class="single-box">
          <h4>Change Image</h4>
          <?php if ($result[0]['profile_img'] != '') {?>
          <img  src="upload/user-images/<?php echo $result[0]['profile_img']; ?>" alt="" class="profile-image">
          <?php } else {?>
          <img  src="upload/user-images/default-user-default.png" alt="" class="profile-image">
          <?php }?>
          <input type="hidden" class="old_image" value="<?php echo $result[0]['profile_img']; ?>">
          <input type="file" name="file_img" onchange="readURL(this)" id="file-1" class="inputfile inputfile-1">
          <label for="file-1"><span>Choose a file…</span></label>
        </div>
        <div class="single-box">
          <a href="user_profile.php" class="btn btn-primary btn-block">View Profile</a>
        </div>
      </div>
      <div class="col-md-9">
        <form id="update-userProfile" method="post" enctype="multipart/form-data">
        <div class="single-box">
          <h4 class=""><b>Edit Profile</b></h4>

          <div class="form-group">
            <p><label>Your Name</label></p>
            <input type="text" name="u_name" class="form-control" value="<?php echo htmlspecialchars($result[0]['uname']); ?>">
          </div>
          <div class="form-group">
            <p><label>Student ID</label></p>
            <input type="text" class="form-control" value="<?php echo !empty($result[0]['student_id']) ? htmlspecialchars($result[0]['student_id']) : 'N/A'; ?>" disabled />
          </div>
          <div class="form-group">
            <p><label>Verification Status</label></p>
            <?php if (isset($result[0]['is_verified']) && $result[0]['is_verified'] == 1) { ?>
                <span class="label label-success" style="font-size: 13px;"><i class="fa fa-check-circle"></i> Waa La Ansixiyay (Verified)</span>
            <?php } else { ?>
                <span class="label label-warning" style="font-size: 13px;"><i class="fa fa-clock-o"></i> Sugaya Ansixin (Pending Verification)</span>
            <?php } ?>
          </div>
          <div class="form-group">
            <p><label>Your Username / Email Address</label></p>
            <input type="text" name="u_email" class="form-control" value="<?php echo htmlspecialchars($result[0]['email']) ?>" disabled />
          </div>
        </div>

        <div class="single-box">
          <div class="form-group">
            <label for="pwd">About Me (Optional)</label>
            <textarea rows="3" type="text" class="form-control" name="u_about"><?php echo $result[0]['aboutme']; ?></textarea>
          </div>
          <div class="form-group">
            <label for="pwd">Phone Number</label>
            <input type="text" class="form-control" name="u_phone" placeholder="Phone Number..." value="<?php echo $result[0]['phone']; ?>">
          </div>
          <div class="form-group">
            <label>Select State</label>
            <?php $sql1 = "SELECT * FROM tbl_state";
                $result1                = $DB->query($sql1);
            if (count($result1) > 0) {?>
              <select class="form-control user-state" name="u_state">
              <?php
                  foreach ($result1 as $row1) {
                      if ($result[0]['state_id'] == $row1['state_id']) {
                          $select = "SELECTED";
                      } else {
                          $select = "";
                  }?>
              <option <?php echo $select; ?> value="<?php echo $row1['state_id']; ?>"><?php echo $row1['state_name']; ?></option>
              <?php }?>
              </select>
            <?php }?>
          </div>
          <div class="form-group">
            <label>Select City</label>
            <?php
                $sql2    = "SELECT * FROM tbl_city WHERE state_id = {$result[0]['state_id']}";
                $result2 = $DB->query($sql2);
                if (count($result2) > 0) {
                ?>
            <select class="form-control user-city" name="u_city">
            <?php
                foreach ($result2 as $row2) {
                        if ($result[0]['city_id'] == $row2['city_id']) {
                            $select = "SELECTED";
                        } else {
                            $select = "";
                        }
                    ?>
            <option <?php echo $select; ?> value="<?php echo $row2['city_id']; ?>"><?php echo $row2['city_name']; ?></option>
            <?php }?>
            </select>
            <?php }?>
          </div>
          <input type="submit" name="profileUpdate" class="btn btn-success" value="UPDATE">
        </div>
      </form>
      </div>
    </div>
  </div>
</div>


<?php include 'footer.php'; ?>
</body>
</html>