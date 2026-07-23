<?php  if(!session_id()){ session_start(); }
$title = 'Users';
include('header.php');?>
<article class="wrapper toggled">
<?php include('sidebar.php');?>
  <section class="main">
    <div class="row">
      <div class="col-xs-12 col-sm-12">
        <div class="panel panel-primary">
          <div class="panel-body">
              <span><i class="fa fa-users"></i> USERS</span>
              <ol class="breadcrumb pull-right">
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li class="active">Users</li>
                </ol>
          </div>
        </div>
        <div class="panel panel-default">
          <div class="panel-body">
              <div class="widget stacked widget-table action-table">
                  <div class="widget-content table-responsive">
                      <?php
                          $query = "SELECT * FROM tbl_ui_login ORDER BY id DESC";
                          $result = $DB->query($query." LIMIT ".$start.",".$limit);
                          if($result > 0){
                      ?>
                      <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                              <th>Sr No.</th>
                              <th>Name</th>
                              <th>Email</th>
                              <th>Phone No.</th>
                              <th>Join Date</th>
                              <th>Image</th>
                              <th>Status</th>
                              <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = $start;
                            foreach($result as $row){ $i++; ?>
                            <tr>
                                <td><?php echo $i;?></td>
                                <td><?php echo $row['uname'];?></td>
                                <td><?php echo $row['email'];?></td>
                                <td><?php echo $row['phone'];?></td>
                                <td><?php echo date('d M, Y',strtotime($row['join_date']));?></td>
                                <td>
                                  <?php if($row['profile_img'] == ''){ ?>
                                    <img src="../upload/user-images/default-user-default.png" width="50">
                                  <?php }else{ ?>
                                    <img src="../upload/user-images/<?php echo $row['profile_img']; ?>" width="50">
                                  <?php } ?>
                                </td>
                                <td>
                                <?php if($row['status'] == '1'){ ?>
                                  <span class="label label-success">Active</span>
                                <?php }else{ ?>
                                  <span class="label label-danger">Blocked</span>
                                <?php } ?>
                              </td>
                                <td class="td-actions">
                                    <?php if($row['status'] == '1'){ ?>
                                    <button class="btn btn-sm btn-danger changeStatus" data-user="<?php echo $row['id']; ?>" data-status='1'>Block</button>
                                  <?php }else{ ?>
                                    <button class="btn btn-sm btn-success changeStatus" data-user="<?php echo $row['id']; ?>" data-status='0'>Unblock</button>
                                  <?php } ?>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                      </table>
                      <?php pagination($DB,$query,null,$limit);
                    }else{
                          echo "<h1>No Record Found</h1>";
                          }
                          $DB->closeConnection();
                      ?>
                  </div> <!-- /widget-content -->
              </div> <!-- /widget -->
          </div>
        </div>
      </div>
    </div>
  </section>
</article>
<?php include('footer.php');?>

















