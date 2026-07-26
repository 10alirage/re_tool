<?php
    if (! session_id()) {session_start();} // check session started
    if (! isset($_SESSION['uid'])) {       // check session exists
    header("Location: " . siteUrl);
    }
    if (! file_exists('admin/php_files/config.php')) {
    header('Location: install/');
    die();
    }
    include 'admin/php_files/config.php'; // db connection

    $title = $DB->single('SELECT site_title FROM tbl_settings'); // fetch title
    $title = $_SESSION['username'] . ' | ' . $title;             // dynamic title

    include 'header.php'; // include header

    $shownum  = "SELECT * FROM tbl_ui_login WHERE id='{$_SESSION['uid']}'";
    $numquery = $DB->query($shownum) or die('Query Failed');
    //$numrow = $numquery->fetch_assoc();

?>
<?php
    $uid    = $_SESSION['uid'];
    $result = $DB->query('SELECT show_phone FROM tbl_ui_login WHERE id=:id', ['id' => $uid]);
?>
<div id="main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="page-heading clearfix">
                    <h3 class="pull-left">Settings</h3>
                    <button data-toggle="modal" data-target="#deactivate" type="button" class="btn btn-primary pull-right">Deactivate account and forget me</button>
                </div>
            </div>
            <div class="col-md-6">
                <div class="site-content">
                    <div class="show-no1"><b>Show my phone number on my ads</b>
                        <span style="float: right;">
                            <label class="switch">
                                <?php if ($result[0]['show_phone'] == '1') {?>
                                    <input type="checkbox" name="check" id="showMyNo" checked="checked" />
                                <?php } else {?>
                                    <input type="checkbox" name="check" id="showMyNo">
                                <?php }?>
                                <span class="slider round"></span>
                            </label>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="single-box">
                    <h4>Change Password</h4>
                    <form id="changePassword" class="form-horizontal" method="post">
                        <div class="form-group" style="margin: 0 0 15px;">
                            <input type="password" class="form-control" name="currpass" placeholder="Current Password">
                        </div>
                        <div class="form-group" style="margin: 0 0 15px;">
                            <input type="password" class="form-control" name="newpass" placeholder="New Password">
                        </div>
                        <div class="form-group" style="margin: 0 0 15px;">
                            <input type="password" class="form-control" name="conpass" placeholder="Confirm New Password">
                        </div>
                        <input type="submit" name="save" class="btn btn-success" value="CHANGE PASSWORD">
                    </form>
                </div>
            </div>
                <!-- modal -->
            <div class="modal fade" id="deactivate" role="dialog">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h4 class="modal-title"><b>Deactivate account and forget me</b></h4>
                    </div>
                    <div class="modal-body">
                      <p>Are you sure you want to deactivate your account? this action cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary deactivate-account">DEACTIVATE</button>
                      <button type="button" class="btn btn-default" data-dismiss="modal">CANCEL</button>
                    </div>
                  </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>