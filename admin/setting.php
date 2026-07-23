<?php if (! session_id()) {session_start();}
    $title = 'General Settings';
include 'header.php'; ?>
<article class="wrapper toggled">
<?php include 'sidebar.php'; ?>
<section class="main">
   <div class="row">
      <div class="col-xs-12 col-sm-12">
         <div class="panel panel-primary">
            <div class="panel-body">
               <span><i class="fa fa-cog" aria-hidden="true"></i> GENERAL SETTINGS</span>
               <ol class="breadcrumb pull-right">
                  <li><a href="dashboard.php">Dashboard</a></li>
                  <li class="active">Settings</li>
               </ol>
            </div>
         </div>
         <div class="panel panel-default">
            <div class="panel-body">
               <?php
                   $sql    = "SELECT * FROM tbl_settings";
                   $result = $DB->query($sql);
                   if ($result > 0) {
                       foreach ($result as $row) {
                       ?>
               <div class="form-sec">
                  <form id="modify_setting" class="row" method="post" enctype="multipart/form-data">
                     <input type="hidden" class="id" name="setting_id" value="<?php echo $row['id']; ?>">
                     <div class="form-group col-md-6">
                        <div class="col-md-6">
                        <label>Site Logo:</label>
                        <input name="old-logo" type="hidden" value="<?php echo $row['site_logo']; ?>" />
                        </div>
                        <input id="file" name="logo" class="col-md-6" onChange="readURL(this);" type="file"/>
                        <?php if ($row['site_logo'] == '') {?>
                              <img id="image" class="col-md-4" src="../images/site-images/default.png" alt="" width="85px" />
                        <?php } else {?>
                              <img id="image" class="col-md-4" src="../images/site-images/<?php echo $row['site_logo']; ?>" width="85px" alt=""/>
                        <?php }?>
                     </div>
                     <div class="form-group col-md-6">
                        <div class="col-md-6">
                        <label>Favicon:</label>
                        <input name="old-icon" type="hidden" value="<?php echo $row['favicon']; ?>" />
                        </div>
                        <input id="file" name="favicon" class="col-md-6" onChange="readURL(this);" type="file"/>
                        <?php if ($row['site_logo'] == '') {?>
                              <img id="image" class="col-md-6" src="../images/site-images/default.png" alt="" width="50" />
                        <?php } else {?>
                              <img id="image" class="col-md-2" src="../images/site-images/<?php echo $row['favicon']; ?>" height="40px" alt=""/>
                        <?php }?>
                     </div>
                     <div class="form-group col-md-6">
                        <label>Site Name:</label>
                        <input type="text" class="form-control" value="<?php echo $row['site_name']; ?>" placeholder="Site Name" name="site_name">
                     </div>
                     <div class="form-group col-md-6">
                        <label>Site Title:</label>
                        <input type="text" class="form-control" value="<?php echo $row['site_title']; ?>" placeholder="Site Title" name="site_title">
                     </div>
                     <div class="form-group col-md-6">
                        <label>Site Description</label>
                        <textarea name="site_desc" class="form-control" cols="30" rows="4" placeholder="Site Description"><?php echo $row['site_desc']; ?></textarea>
                     </div>

                     <div class="form-group col-md-6">
                        <label>Facebook</label>
                        <input type="text" class="form-control" value="<?php echo $row['facebook_url']; ?>" placeholder="Facebook Link" name="facebook">
                     </div>
                     <div class="form-group col-md-6">
                        <label>Twitter</label>
                        <input type="text" class="form-control" value="<?php echo $row['twitter_url']; ?>" placeholder="Twitter Link" name="twitter">
                     </div>
                     <div class="form-group col-md-6">
                        <label>Instagram</label>
                        <input type="text" class="form-control" value="<?php echo $row['instagram_url']; ?>" placeholder="Intragram Link" name="instagram">
                     </div>
                     <div class="form-group col-md-3">
                        <label>Currency Format</label>
                        <input type="text" class="form-control" name="cur_format" value="<?php echo $row['cur_format']; ?>" placeholder="Currency Format"/>
                     </div>
                     <div class="form-group col-md-3">
                        <label>Admin Approve Ads</label>
                        <div class="checkbox">
                           <?php $checked = ($row['approve_ad'] == '1') ? 'checked' : ''; ?>
                           <input type="checkbox" id="approve" name="approve_ad" <?php echo $checked; ?> >
                           <label for="approve"></label>
                        </div>
                     </div>
                     <div class="form-group col-md-6">
                        <label>Footer Text</label>
                        <input type="text" class="form-control" name="footer_text" value="<?php echo $row['footer_text']; ?>" placeholder="Footer Text"/>
                     </div>
                     <div class="form-actions col-md-12">
                        <input type="submit" name="submit" class="btn btn-success set_submit" value="Submit">
                     </div>
                  </form>
            </div>
            <?php }
            }?>
            </div>
         </div>
      </div>
   </div>
</section>
</article>
<?php include 'footer.php'; ?>





