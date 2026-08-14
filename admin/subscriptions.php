<?php 
if(!session_id()){ session_start(); }
$title = 'Annual Subscriptions & Payments';
include('header.php');

// Fetch summary metrics
$total_subs = $DB->single("SELECT COUNT(*) FROM tbl_subscriptions");
$active_subs = $DB->single("SELECT COUNT(*) FROM tbl_subscriptions WHERE status = 'active' AND expiry_date >= NOW()");
$total_revenue = $DB->single("SELECT SUM(amount) FROM tbl_subscriptions WHERE status = 'active'");
$total_revenue = $total_revenue ? number_format($total_revenue, 2) : '0.00';

// Handle Search Query securely with distinct parameter names to prevent SQLSTATE[HY093]
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$params = [];
$whereClause = "";

if (!empty($search)) {
    $whereClause = " WHERE (u.uname LIKE :s1 OR u.student_id LIKE :s2 OR u.email LIKE :s3 OR sub.phone LIKE :s4 OR sub.txn_id LIKE :s5)";
    $term = '%' . $search . '%';
    $params = [
        's1' => $term,
        's2' => $term,
        's3' => $term,
        's4' => $term,
        's5' => $term
    ];
}

$query = "SELECT sub.*, u.uname, u.email, u.student_id 
          FROM tbl_subscriptions sub 
          LEFT JOIN tbl_ui_login u ON sub.user_id = u.id 
          " . $whereClause . "
          ORDER BY sub.sub_id DESC";
?>
<article class="wrapper toggled">
<?php include('sidebar.php');?>
  <section class="main">
    <div class="row">
      <div class="col-xs-12 col-sm-12">
        
        <div class="panel panel-primary">
          <div class="panel-body">
              <span><i class="fa fa-id-card-o"></i> ANNUAL STUDENT SUBSCRIPTIONS</span>
              <ol class="breadcrumb pull-right">
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li class="active">Subscriptions</li>
                </ol>
          </div>
        </div>

        <!-- Metric Stat Cards -->
        <div class="row" style="margin-bottom: 20px;">
          <div class="col-md-4 col-sm-6">
            <div class="panel panel-success text-center" style="box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
              <div class="panel-body">
                <i class="fa fa-check-circle fa-3x" style="color: #27ae60; margin-bottom: 10px;"></i>
                <h3 style="margin: 0; font-weight: bold; color: #27ae60;"><?php echo $active_subs; ?></h3>
                <p class="text-muted" style="margin-top: 5px; font-weight: 600;">Active Subscriptions</p>
              </div>
            </div>
          </div>

          <div class="col-md-4 col-sm-6">
            <div class="panel panel-info text-center" style="box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
              <div class="panel-body">
                <i class="fa fa-dollar fa-3x" style="color: #2980b9; margin-bottom: 10px;"></i>
                <h3 style="margin: 0; font-weight: bold; color: #2980b9;">$<?php echo $total_revenue; ?></h3>
                <p class="text-muted" style="margin-top: 5px; font-weight: 600;">Total Revenue Collected</p>
              </div>
            </div>
          </div>

          <div class="col-md-4 col-sm-12">
            <div class="panel panel-default text-center" style="box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
              <div class="panel-body">
                <i class="fa fa-list-alt fa-3x" style="color: #7f8c8d; margin-bottom: 10px;"></i>
                <h3 style="margin: 0; font-weight: bold; color: #34495e;"><?php echo $total_subs; ?></h3>
                <p class="text-muted" style="margin-top: 5px; font-weight: 600;">Total Records</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Subscriptions Table -->
        <div class="panel panel-default">
          <div class="panel-body">
              <!-- Search Bar Form -->
              <div class="row" style="margin-bottom: 15px;">
                  <div class="col-md-6 col-sm-8 col-xs-12 pull-right">
                      <form method="GET" action="subscriptions.php" class="form-inline text-right">
                          <div class="input-group" style="width: 100%;">
                              <input type="text" name="search" id="subSearchInput" class="form-control" placeholder="Raadi Magaca, Student ID, Txn ID ama Phone..." value="<?php echo htmlspecialchars($search); ?>">
                              <span class="input-group-btn">
                                  <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Raadi</button>
                                  <?php if(!empty($search)){ ?>
                                      <a href="subscriptions.php" class="btn btn-default" title="Clear Search"><i class="fa fa-times text-danger"></i> Clear</a>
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
                      <table class="table table-striped table-bordered" id="subTable">
                        <thead>
                            <tr>
                              <th>Sr No.</th>
                              <th>Student ID</th>
                              <th>Student Name</th>
                              <th>Email</th>
                              <th>EVC / Phone</th>
                              <th>Transaction ID</th>
                              <th>Amount ($)</th>
                              <th>Payment Method</th>
                              <th>Activated Date</th>
                              <th>Expiry Date (+1 Yr)</th>
                              <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if($result && count($result) > 0){
                                $i = $start;
                                foreach($result as $row){ 
                                    $i++; 
                                    $is_active = ($row['status'] == 'active' && strtotime($row['expiry_date']) >= time());
                                ?>
                                <tr>
                                    <td><?php echo $i;?></td>
                                    <td><strong><span class="label label-default" style="font-size: 12px;"><?php echo !empty($row['student_id']) ? htmlspecialchars($row['student_id']) : 'N/A';?></span></strong></td>
                                    <td><strong><?php echo htmlspecialchars($row['uname'] ?? 'Unknown User');?></strong></td>
                                    <td><?php echo htmlspecialchars($row['email'] ?? 'N/A');?></td>
                                    <td><i class="fa fa-phone text-muted"></i> <?php echo htmlspecialchars($row['phone'] ?? 'N/A');?></td>
                                    <td><code><?php echo htmlspecialchars($row['txn_id']);?></code></td>
                                    <td style="font-weight: bold; color: #27ae60;">$<?php echo number_format($row['amount'], 2);?></td>
                                    <td><span class="label label-info"><?php echo htmlspecialchars($row['payment_method']);?></span></td>
                                    <td><?php echo date('d M, Y - H:i', strtotime($row['start_date']));?></td>
                                    <td><strong><?php echo date('d M, Y', strtotime($row['expiry_date']));?></strong></td>
                                    <td>
                                    <?php if($is_active){ ?>
                                      <span class="label label-success"><i class="fa fa-check-circle"></i> Active</span>
                                    <?php } else { ?>
                                      <span class="label label-danger"><i class="fa fa-times-circle"></i> Expired</span>
                                    <?php } ?>
                                    </td>
                                </tr>
                                <?php } 
                            } else { ?>
                                <tr>
                                    <td colspan="11" class="text-center" style="padding: 30px;">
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
    var searchInput = document.getElementById('subSearchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            var filter = this.value.toLowerCase().trim();
            var rows = document.querySelectorAll('#subTable tbody tr');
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
