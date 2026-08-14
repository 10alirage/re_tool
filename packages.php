<?php
    if (! session_id()) {session_start();}

    if (! file_exists('admin/php_files/config.php')) {
        header('Location: install/');
        die();
    }

    include 'admin/php_files/config.php';

    $site_title = $DB->single('SELECT site_title FROM tbl_settings');
    $title      = 'Promote Ad | ' . $site_title;

    include 'header.php';

    $packages = $DB->query("SELECT * FROM tbl_package WHERE status = '1'");
    $post_id  = isset($_GET['aid']) ? intval($_GET['aid']) : 0;

    // Automatic Phone Number Injection from logged-in user profile or session
    $user_phone = '';
    if (isset($_SESSION['uid'])) {
        $u_res = $DB->query("SELECT phone FROM tbl_ui_login WHERE id = :id", ['id' => $_SESSION['uid']]);
        if (! empty($u_res) && ! empty($u_res[0]['phone'])) {
            $user_phone = $u_res[0]['phone'];
        }
    }
    if (empty($user_phone) && isset($_SESSION['user_phone'])) {
        $user_phone = $_SESSION['user_phone'];
    }
    if (empty($user_phone) && isset($_SESSION['phone'])) {
        $user_phone = $_SESSION['phone'];
    }
?>

<div id="main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">

                <div class="page-heading clearfix">
                    <h3 class="pull-left">Select Promotion Package</h3>
                    <a href="myads.php" class="btn btn-primary pull-right">Back to My Ads</a>
                </div>

                <div class="single-box">
                    <?php if (isset($_SESSION['payment_error'])) { ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($_SESSION['payment_error']); unset($_SESSION['payment_error']); ?>
                        </div>
                    <?php } ?>

                    <?php if ($post_id <= 0) { ?>
                        <div class="alert alert-warning">
                            Please select an ad to promote from your <a href="myads.php" class="alert-link">My Ads</a> page.
                        </div>
                    <?php } elseif (empty($packages)) {?>
                        <div class="alert alert-warning">No promotion packages available at the moment.</div>
                    <?php } else {?>

                    <form action="process_payment.php" method="POST" id="paymentForm">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Package Name</th>
                                    <th>Price (<?php echo $cur_format; ?>)</th>
                                    <th>Duration</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $first_price = 0;
                                    foreach ($packages as $i => $package) {
                                        if ($i == 0) {
                                            $first_price = $package['price'];
                                        }
                                ?>
                                <tr>
                                    <td>
                                        <input type="radio"
                                               name="package_id"
                                               class="package-radio"
                                               value="<?php echo $package['id']; ?>"
                                               data-price="<?php echo $package['price']; ?>"
                                               <?php echo ($i == 0) ? 'checked' : ''; ?>>
                                    </td>
                                    <td><?php echo htmlspecialchars($package['title']); ?></td>
                                    <td><?php echo $cur_format . ' ' . $package['price']; ?></td>
                                    <td><?php echo $package['duration']; ?> Days</td>
                                </tr>
                                <?php }?>
                            </tbody>
                        </table>

                        <div class="row" style="padding: 20px; background: #f9f9f9; border-radius: 5px; border: 1px solid #ddd;">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>EVC Plus Number:</label>
                                    <input type="number"
                                           name="phone"
                                           class="form-control"
                                           placeholder="e.g. 615XXXXXX"
                                           value="<?php echo htmlspecialchars($user_phone); ?>"
                                           required>
                                    <small class="text-muted">You will receive a payment prompt on your phone.</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <input type="hidden" name="post_id" value="<?php echo $post_id; ?>">
                                <input type="hidden" name="price" id="selected_price" value="<?php echo $first_price; ?>">
                                <br>
                                <button type="submit" name="pay_now" class="btn btn-lg btn-success btn-block">
                                    Pay Now via EVC Plus
                                </button>
                            </div>
                        </div>
                    </form>

                    <?php }?>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('.package-radio').on('change', function() {
        $('#selected_price').val($(this).data('price'));
    });
});
</script>

<?php include 'footer.php'; ?>