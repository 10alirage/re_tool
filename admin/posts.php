<?php
    if (! session_id()) {session_start();}
    $title = 'Posts';
    include 'header.php';
?>
<article class="wrapper toggled">
    <?php include 'sidebar.php'; ?>
    <section class="main">
        <section class="tab-content">
            <section class="tab-pane active fade in content" id="dashboard">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="panel panel-primary">
                            <div class="panel-body">
                                <span><i class="fa fa-th-large"></i> POSTS</span>
                                <ol class="breadcrumb pull-right">
                                    <li><a href="dashboard.php">Dashboard</a></li>
                                    <li class="active">Posts</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-12">
                        <div class="panel panel-default">
                            <div class="panel-body">
                                <div class="widget-content table-responsive">
                                    <?php
                                        // Pagination variables (Hubi in kuwani qeexan yihiin)
                                        $limit = 10;
                                        $page  = isset($_GET['page']) ? $_GET['page'] : 1;
                                        $start = ($page - 1) * $limit;

                                        $query = "SELECT ads.aid, ads.ads_title, ads.featured_img, ads.price, ads.ads_date, ads.users, ads.ads_status, ads.approve, ads.hide_by_admin, tbl_ui_login.uname, tbl_state.state_name, tbl_city.city_name, tbl_featured_ads.to_date
                                                  FROM ads
                                                  LEFT JOIN tbl_ui_login ON tbl_ui_login.id = ads.users
                                                  LEFT JOIN tbl_state ON tbl_state.state_id = ads.ad_state
                                                  LEFT JOIN tbl_city ON tbl_city.city_id = ads.ad_city
                                                  LEFT JOIN tbl_featured_ads ON tbl_featured_ads.post = ads.aid
                                                  ORDER BY ads.aid DESC";

                                        $result = $DB->query($query . " LIMIT " . $start . "," . $limit);
                                    ?>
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
                                                <th>Status</th>
                                                <th>Approved</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (! empty($result)) {
                                                    $i = $start;
                                                foreach ($result as $row) {$i++; ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td>
                                                        <img src="../post-images/<?php echo $row['featured_img']; ?>" width="60px">
                                                    </td>
                                                    <td><?php echo $row['ads_title']; ?></td>
                                                    <td>$ <?php echo number_format($row['price']); ?></td>
                                                    <td><?php echo date('d M, Y', strtotime($row['ads_date'])); ?></td>
                                                    <td><?php echo $row['uname']; ?></td>
                                                    <td><?php echo $row['state_name']; ?></td>
                                                    <td><?php echo($row['ads_status'] == '1') ? 'Active' : 'Inactive'; ?></td>
                                                    <td><?php echo($row['approve'] == '1') ? 'Yes' : 'No'; ?></td>
                                                    <td>
                                                        <button class="btn btn-danger btn-sm delete_ad"
                                                                data-id="<?php echo $row['aid']; ?>"
                                                                data-title="<?php echo htmlspecialchars($row['ads_title']); ?>">
                                                            <i class="fa fa-trash"></i> Delete
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php }
                                            } else {echo "<tr><td colspan='10'>No Posts Found</td></tr>";}?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </section>
    </section>

    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Confirm Delete</h4>
                </div>
                <div class="modal-body">
                    <p>Ma hubtaa inaad tirtirto: <strong id="delete_post_title"></strong>?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Jooji</button>
                    <button type="button" class="btn btn-danger" id="confirm_delete">Haa, Tirtir</button>
                </div>
            </div>
        </div>
    </div>
</article>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="js/bootstrap.min.js"></script>

<script type="text/javascript">
    $(document).ready(function() {
        var deletePostId = null;

        // Marka la riixo badhanka Delete
        $(document).on('click', '.delete_ad', function () {
            deletePostId = $(this).data('id');
            var title = $(this).data('title');
            $('#delete_post_title').text(title);
            $('#deleteModal').modal('show');
        });

        // Marka la xaqiijiyo tirtirista
        $('#confirm_delete').on('click', function () {
            if (deletePostId != null) {
                $.ajax({
                    url: 'ajax.php',
                    type: 'POST',
                    data: { action: 'delete_ad', aid: deletePostId },
                    success: function (response) {
                        $('#deleteModal').modal('hide');
                        // Haddii tirtiristu guulaysato, safka qari
                        $('button[data-id="' + deletePostId + '"]').closest('tr').fadeOut();
                    },
                    error: function() {
                        alert("Cilad ayaa dhacday!");
                    }
                });
            }
        });
    });
</script>

<?php include 'footer.php'; ?>