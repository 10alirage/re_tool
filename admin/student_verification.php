<?php 
if(!session_id()){ session_start(); }
$title = 'Student Verifications';
include('header.php');

// Handle Search Query securely with distinct parameter names to prevent SQLSTATE[HY093]
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$params = [];
$whereClause = "";

if (!empty($search)) {
    $whereClause = " WHERE (u.uname LIKE :s1 OR u.student_id LIKE :s2 OR u.id LIKE :s3 OR u.email LIKE :s4 OR u.phone LIKE :s5)";
    $term = '%' . $search . '%';
    $params = [
        's1' => $term,
        's2' => $term,
        's3' => $term,
        's4' => $term,
        's5' => $term
    ];
}

$query = "SELECT u.*, s.state_name, c.city_name 
          FROM tbl_ui_login u 
          LEFT JOIN tbl_state s ON u.state_id = s.state_id 
          LEFT JOIN tbl_city c ON u.city_id = c.city_id 
          " . $whereClause . "
          ORDER BY u.is_verified ASC, u.id DESC";
?>
<article class="wrapper toggled">
<?php include('sidebar.php');?>
  <section class="main">
    <div class="row">
      <div class="col-xs-12 col-sm-12">
        <div class="panel panel-primary">
          <div class="panel-body">
              <span><i class="fa fa-graduation-cap"></i> STUDENT VERIFICATIONS</span>
              <ol class="breadcrumb pull-right">
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li class="active">Student Verifications</li>
                </ol>
          </div>
        </div>
        <div class="panel panel-default">
          <div class="panel-body">
              <!-- Search Bar Form -->
              <div class="row" style="margin-bottom: 15px;">
                  <div class="col-md-6 col-sm-8 col-xs-12 pull-right">
                      <form method="GET" action="student_verification.php" class="form-inline text-right">
                          <div class="input-group" style="width: 100%;">
                              <input type="text" name="search" id="verificationSearchInput" class="form-control" placeholder="Raadi Magaca, Student ID, Email ama Phone..." value="<?php echo htmlspecialchars($search); ?>">
                              <span class="input-group-btn">
                                  <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Raadi</button>
                                  <?php if(!empty($search)){ ?>
                                      <a href="student_verification.php" class="btn btn-default" title="Clear Search"><i class="fa fa-times text-danger"></i> Clear</a>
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
                      <table class="table table-striped table-bordered" id="verificationTable">
                        <thead>
                            <tr>
                              <th>Sr No.</th>
                              <th>Student ID</th>
                              <th>Name</th>
                              <th>Email</th>
                              <th>Phone No.</th>
                              <th>State / City</th>
                              <th>Join Date</th>
                              <th>Verification Status</th>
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
                                    <td><strong><span class="label label-default" style="font-size: 13px; font-weight: bold;"><?php echo !empty($row['student_id']) ? htmlspecialchars($row['student_id']) : 'N/A';?></span></strong></td>
                                    <td><?php echo htmlspecialchars($row['uname']);?></td>
                                    <td><?php echo htmlspecialchars($row['email']);?></td>
                                    <td><?php echo htmlspecialchars($row['phone']);?></td>
                                    <td><?php echo htmlspecialchars(($row['state_name'] ?? 'N/A') . ' / ' . ($row['city_name'] ?? 'N/A'));?></td>
                                    <td><?php echo (!empty($row['join_date']) && strtotime($row['join_date']) > 0) ? date('d M, Y - H:i', strtotime($row['join_date'])) : 'N/A';?></td>
                                    <td>
                                    <?php if(isset($row['is_verified']) && $row['is_verified'] == '1'){ ?>
                                      <span class="label label-success"><i class="fa fa-check-circle"></i> Verified</span>
                                    <?php }else{ ?>
                                      <span class="label label-warning"><i class="fa fa-clock-o"></i> Pending Verification</span>
                                    <?php } ?>
                                  </td>
                                    <td class="td-actions">
                                        <?php if(isset($row['is_verified']) && $row['is_verified'] == '1'){ ?>
                                          <button class="btn btn-sm btn-danger verifyStudent" data-user="<?php echo $row['id']; ?>" data-status='1'><i class="fa fa-times"></i> Unverify</button>
                                        <?php }else{ ?>
                                          <button class="btn btn-sm btn-success verifyStudent" data-user="<?php echo $row['id']; ?>" data-status='0'><i class="fa fa-check"></i> Verify Student</button>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <?php } 
                            } else { ?>
                                <tr>
                                    <td colspan="9" class="text-center" style="padding: 30px;">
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
                            pagination($DB, $query, $params, $limit);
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
    var searchInput = document.getElementById('verificationSearchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            var filter = this.value.toLowerCase().trim();
            var rows = document.querySelectorAll('#verificationTable tbody tr');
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
