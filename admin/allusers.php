<?php  if(!session_id()){ session_start(); }
$title = 'Users';
include('header.php');

// Handle Search Query securely with distinct parameter names to prevent SQLSTATE[HY093]
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$params = [];
$whereClause = "";

if (!empty($search)) {
    $whereClause = " WHERE (uname LIKE :s1 OR student_id LIKE :s2 OR id LIKE :s3 OR email LIKE :s4 OR phone LIKE :s5)";
    $term = '%' . $search . '%';
    $params = [
        's1' => $term,
        's2' => $term,
        's3' => $term,
        's4' => $term,
        's5' => $term
    ];
}

$query = "SELECT * FROM tbl_ui_login" . $whereClause . " ORDER BY id DESC";
?>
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
              <!-- Search Bar Form -->
              <div class="row" style="margin-bottom: 15px;">
                  <div class="col-md-6 col-sm-8 col-xs-12 pull-right">
                      <form method="GET" action="allusers.php" class="form-inline text-right">
                          <div class="input-group" style="width: 100%;">
                              <input type="text" name="search" id="userSearchInput" class="form-control" placeholder="Raadi Magaca, Student ID, Email ama Phone..." value="<?php echo htmlspecialchars($search); ?>">
                              <span class="input-group-btn">
                                  <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Raadi</button>
                                  <?php if(!empty($search)){ ?>
                                      <a href="allusers.php" class="btn btn-default" title="Clear Search"><i class="fa fa-times text-danger"></i> Clear</a>
                                  <?php } ?>
                              </span>
                          </div>
                      </form>
                  </div>
              </div>

              <div class="widget stacked widget-table action-table">
                  <div class="widget-content table-responsive">
                      <?php
                          $result = $DB->query($query." LIMIT ".$start.",".$limit, $params);
                      ?>
                      <table class="table table-striped table-bordered" id="usersTable">
                        <thead>
                            <tr>
                              <th>Sr No.</th>
                              <th>Student ID</th>
                              <th>Name</th>
                              <th>Email</th>
                              <th>Phone No.</th>
                              <th>Join Date</th>
                              <th>Image</th>
                              <th>Status</th>
                              <th>Verification</th>
                              <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if($result && count($result) > 0){
                                $i = $start;
                                foreach($result as $row){ $i++; ?>
                                <tr>
                                    <td><?php echo $i;?></td>
                                    <td><strong><span class="label label-default" style="font-size: 12px;"><?php echo !empty($row['student_id']) ? htmlspecialchars($row['student_id']) : 'N/A';?></span></strong></td>
                                    <td><?php echo htmlspecialchars($row['uname']);?></td>
                                    <td><?php echo htmlspecialchars($row['email']);?></td>
                                    <td><?php echo htmlspecialchars($row['phone']);?></td>
                                    <td><?php echo (!empty($row['join_date']) && strtotime($row['join_date']) > 0) ? date('d M, Y - H:i', strtotime($row['join_date'])) : 'N/A';?></td>
                                    <td>
                                      <?php if($row['profile_img'] == ''){ ?>
                                        <img src="../upload/user-images/default-user-default.png" width="50">
                                      <?php }else{ ?>
                                        <img src="../upload/user-images/<?php echo htmlspecialchars($row['profile_img']); ?>" width="50">
                                      <?php } ?>
                                    </td>
                                    <td>
                                    <?php if($row['status'] == '1'){ ?>
                                      <span class="label label-success">Active</span>
                                    <?php }else{ ?>
                                      <span class="label label-danger">Blocked</span>
                                    <?php } ?>
                                  </td>
                                  <td>
                                    <?php if(isset($row['is_verified']) && $row['is_verified'] == '1'){ ?>
                                      <span class="label label-success">Verified</span>
                                    <?php }else{ ?>
                                      <span class="label label-warning">Pending</span>
                                    <?php } ?>
                                  </td>
                                    <td class="td-actions">
                                        <?php if($row['status'] == '1'){ ?>
                                        <button class="btn btn-sm btn-danger changeStatus" data-user="<?php echo $row['id']; ?>" data-status='1'>Block</button>
                                      <?php }else{ ?>
                                        <button class="btn btn-sm btn-success changeStatus" data-user="<?php echo $row['id']; ?>" data-status='0'>Unblock</button>
                                      <?php } ?>

                                      <?php if(isset($row['is_verified']) && $row['is_verified'] == '1'){ ?>
                                        <button class="btn btn-sm btn-warning verifyStudent" data-user="<?php echo $row['id']; ?>" data-status='1'>Unverify</button>
                                      <?php }else{ ?>
                                        <button class="btn btn-sm btn-info verifyStudent" data-user="<?php echo $row['id']; ?>" data-status='0'>Verify</button>
                                      <?php } ?>
                                    </td>
                                </tr>
                                <?php } 
                            } else { ?>
                                <tr>
                                    <td colspan="10" class="text-center" style="padding: 30px;">
                                        <i class="fa fa-search fa-2x text-muted" style="margin-bottom: 10px; display: block;"></i>
                                        <strong style="font-size: 15px; color: #555;">Lama helin xogtaan (No records found)</strong>
                                        <?php if(!empty($search)){ ?>
                                            <p class="text-muted" style="margin-top: 5px;">Wax xog ah u ma dhigma raadinta: "<strong><?php echo htmlspecialchars($search); ?></strong>"</p>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                      </table>
                      <?php 
                        if($result && count($result) > 0){
                            pagination($DB,$query,$params,$limit);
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
<script>
document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('userSearchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            var filter = this.value.toLowerCase().trim();
            var rows = document.querySelectorAll('#usersTable tbody tr');
            rows.forEach(function(row) {
                var text = row.textContent.toLowerCase();
                if (text.indexOf(filter) > -1) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});
</script>
<?php include('footer.php');?>

















