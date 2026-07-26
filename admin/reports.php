<?php
    if (! session_id()) {session_start();}
    $title = 'User Reports';
    include 'header.php';
?>

<article class="wrapper toggled">
    <?php include 'sidebar.php'; ?>
    <section class="main">
        <div class="row">
            <div class="col-xs-12 col-sm-12">
                <div class="panel panel-primary">
                    <div class="panel-body">
                        <span><i class="fa fa-flag" aria-hidden="true"></i> USER REPORTS</span>
                        <ol class="breadcrumb pull-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li class="active">Reports</li>
                        </ol>
                    </div>
                </div>

                <div class="panel panel-default">
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Ad Title</th>
                                        <th>Reporter</th>
                                        <th>Reason</th>
                                        <th>Description</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $sql = "SELECT reports.*, ads.ads_title, tbl_ui_login.uname
                                            FROM reports
                                            LEFT JOIN ads ON reports.post_id = ads.aid
                                            LEFT JOIN tbl_ui_login ON reports.user_id = tbl_ui_login.id
                                            ORDER BY reports.report_id DESC";

                                        $result = $DB->query($sql);

                                        if (! empty($result)) {
                                        foreach ($result as $row) {?>
                                            <tr>
                                                <td><?php echo $row['report_id']; ?></td>
                                                <td>
                                                    <a href="../single.php?ad_id=<?php echo (int)$row['post_id']; ?>" target="_blank">
                                                        <?php echo $row['ads_title']; ?>
                                                    </a>
                                                </td>
                                                <td><?php echo $row['uname']; ?></td>
                                                <td><span class="label label-danger"><?php echo $row['report_reason']; ?></span></td>
                                                <td><?php echo $row['report_desc']; ?></td>
                                                <td><?php echo date('d M, Y', strtotime($row['report_date'])); ?></td>
                                                <td>
                                                    <a href="php_files/delete_report.php?id=<?php echo $row['report_id']; ?>" class="btn btn-xs btn-danger">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php }
                                            } else {
                                                echo "<tr><td colspan='7' class='text-center'>No reports found.</td></tr>";
                                        }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</article>

<?php include 'footer.php'; ?>