<?php
if(!session_id()){ session_start(); }
$title = 'Dashboard';
include('header.php');?>
<article class="wrapper toggled">
<?php include('sidebar.php');
    $showcount = "SELECT (SELECT COUNT(cat_name) FROM `tbl_category`) AS cat1, 
                         (SELECT COUNT(subcat_name) FROM `tbl_subcategory`) AS subcat2, 
                         (SELECT COUNT(uname) FROM `tbl_ui_login`) AS user3,
                         (SELECT COUNT(sub_id) FROM `tbl_subscriptions` WHERE status = 'active') AS sub4,
                         (SELECT COUNT(id) FROM `tbl_ui_login` WHERE is_verified = 0) AS pending_verifications";
    $result = $DB->query($showcount);
    foreach($result as $row){
        /*$row = $result->fetch_assoc();*/
?>
 <section class="main">
    <section class="tab-content">
       <section class="tab-pane active fade in content" id="dashboard">
          <div class="row">
              <div class="col-xs-12 col-sm-3">
                  <div class="card-counter primary">
                      <i class="fa fa-th-large"></i>
                      <span class="count-numbers"><?php echo $row['cat1'];?></span>
                      <span class="count-name">Total Categories</span>
                  </div>
              </div>
              <div class="col-xs-12 col-sm-3">
                  <div class="card-counter danger">
                      <i class="fa fa-th"></i>
                      <span class="count-numbers"><?php echo $row['subcat2'];?></span>
                      <span class="count-name">Total Subcategories</span>
                  </div>
              </div>
              <div class="col-xs-12 col-sm-3">
                  <div class="card-counter success">
                      <i class="fa fa-users"></i>
                      <span class="count-numbers"><?php echo $row['user3'];?></span>
                      <span class="count-name">Total Users</span>
                  </div>
              </div>
              <div class="col-xs-12 col-sm-3">
                  <div class="card-counter info">
                      <i class="fa fa-credit-card"></i>
                      <span class="count-numbers"><?php echo $row['sub4'];?></span>
                      <span class="count-name">Active Subscriptions</span>
                  </div>
              </div>
          </div>
          <div class="row" style="margin-top: 15px;">
              <div class="col-xs-12 col-sm-3">
                  <div class="card-counter danger">
                      <i class="fa fa-user-times"></i>
                      <span class="count-numbers"><?php echo $row['pending_verifications'];?></span>
                      <span class="count-name">Pending Verifications</span>
                  </div>
              </div>
          </div>
              <div class="col-xs-12 col-sm-12 top1">
                  <div class="panel panel-default">
                      <div class="panel-heading clearfix">
                          <h4 class="pull-left">Latest Posts</h4>
                          <a href="posts.php" class="pull-right btn btn-primary">Show All</a>
                      </div>
                      <div class="panel-body table-responsive">
                      <?php
                        $query = "SELECT ads.aid,ads.ads_title,ads.featured_img,ads.price,ads.ads_date,ads.price_type,ads.ads_status,tbl_ui_login.uname,tbl_state.state_name,tbl_city.city_name,tbl_featured_ads.to_date FROM ads LEFT JOIN tbl_ui_login ON tbl_ui_login.id = ads.users LEFT JOIN tbl_state ON tbl_state.state_id = ads.ad_state LEFT JOIN tbl_city ON tbl_city.city_id = ads.ad_city LEFT JOIN tbl_featured_ads ON tbl_featured_ads.post = ads.aid ORDER BY ads.aid desc";
                        $result = $DB->query($query." LIMIT 0,5"); ?>
                            <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Sr No.</th>
                                    <th>Image</th>
                                    <th>Post Title</th>
                                    <th>Price</th>
                                    <th>Date</th>
                                    <th>User</th>
                                    <th>Location</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php  if(!empty($result)){
                                $i = $start;
                                foreach($result as $row){ $i++; ?>
                                    <tr>
                                        <td><?php echo $i;?></td>
                                        <td><img src="<?php echo '../post-images/'.$row['featured_img'];?>" alt="" width="100px"></td>
                                        <td><?php echo $row['ads_title'];?></td>
                                        <td><?php echo $cur_format.' '.$row['price'];?></td>
                                        <td><?php echo date('d M, Y',strtotime($row['ads_date']));?></td>
                                        <td><?php echo $row['uname'];?></td>
                                        <td><?php echo $row['state_name'].', '.$row['city_name'];?></td>
                                        <td>
                                        <?php if($row['to_date'] != '' && $row['to_date'] > date('Y-m-d')){
                                                    echo '<span class="badge">Featured</span> Upto : <br>'.date('d M, Y',strtotime($row['to_date']));
                                                }else{
                                                    echo 'Regular';
                                                } ?>
                                        </td>
                                        <td>
                                            <?php
                                                if($row['ads_status'] == '1'){
                                                    echo 'Active';
                                                }else{
                                                    echo 'Inactive';
                                                }
                                            ?>
                                        </td>
                                    </tr>
                                <?php }
                                }else{
                                    echo '<tr><td colspan="9">No Posts Found.</td></tr>';
                                } ?>
                            </tbody>
                            </table>
                            <?php 
                            $DB->closeConnection();
                        ?>
                      </div>
                  </div>
              </div>
          </div>
       </section>
    </section>
 </section>
 </article>
<?php include('footer.php');
}
?>
















