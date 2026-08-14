<?php
    if (! session_id()) {session_start();}

    if (! isset($_SESSION['uid']) || empty($_SESSION['uid'])) {
    header("Location: index.php");
    exit;
    }

    if (! file_exists('admin/php_files/config.php')) {
    header('Location: install/');
    die();
    }

    include 'admin/php_files/config.php';

    $site_title = $DB->single('SELECT site_title FROM tbl_settings');
    $title      = 'Annual Subscription | ' . $site_title;

    include 'header.php';

    $uid              = $_SESSION['uid'];
    $user             = $DB->query("SELECT * FROM tbl_ui_login WHERE id = :uid", ['uid' => $uid]);
    $user_row         = ! empty($user) ? $user[0] : null;
    $user_is_verified = $user_row ? intval($user_row['is_verified']) : 0;
    $user_phone       = $user_row ? $user_row['phone'] : '';

    // Check active subscription
    $active_sub = $DB->query("SELECT * FROM tbl_subscriptions WHERE user_id = :uid AND status = 'active' AND expiry_date > NOW() ORDER BY sub_id DESC LIMIT 1", ['uid' => $uid]);
    $has_sub    = ! empty($active_sub);
    $sub_data   = $has_sub ? $active_sub[0] : null;
?>

<div id="main-content" style="padding: 40px 0; background: #f4f6f9; min-height: 80vh;">
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">

                <div class="page-heading text-center" style="margin-bottom: 30px;">
                    <h2><i class="fa fa-id-card-o" style="color: #27ae60;"></i> Annual Student Subscription</h2>
                    <p class="lead" style="color: #666; font-size: 16px;">Khidmadda Sanadlaha ah ee Ardayda ReTool</p>
                </div>

                <div id="subscriptionAlertBox"></div>

                <?php if (isset($_SESSION['subscription_success'])) {?>
                    <div class="alert alert-success alert-dismissible text-center" style="font-size: 16px; padding: 20px; border-radius: 8px;">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fa fa-check-circle fa-2x" style="vertical-align: middle; margin-right: 10px;"></i>
                        <strong><?php echo htmlspecialchars($_SESSION['subscription_success']);unset($_SESSION['subscription_success']); ?></strong>
                    </div>
                <?php }?>

                <?php if (isset($_SESSION['subscription_error'])) {?>
                    <div class="alert alert-danger alert-dismissible text-center" style="font-size: 15px; padding: 18px; border-radius: 8px;">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fa fa-exclamation-triangle fa-2x" style="vertical-align: middle; margin-right: 10px;"></i>
                        <strong><?php echo htmlspecialchars($_SESSION['subscription_error']);unset($_SESSION['subscription_error']); ?></strong>
                    </div>
                <?php }?>

                <?php if ($user_is_verified != 1) {?>
                    <div class="single-box text-center" style="background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                        <i class="fa fa-clock-o fa-4x" style="color: #f39c12; margin-bottom: 20px;"></i>
                        <h3 style="color: #d35400;">Verification Pending</h3>
                        <p style="font-size: 16px; color: #555; margin: 15px 0;">
                            Account-kaaga weli ma ansixin Admin-ka. Ma bixin kartid khidmadda sanadlaha ah ilaa aqoonsigaaga ardaynimo (Student ID) la xaqiijiyo.
                        </p>
                        <a href="edit-profile.php" class="btn btn-warning btn-lg"><i class="fa fa-user"></i> View Profile Status</a>
                    </div>

                <?php } elseif ($has_sub) {?>
                    <div class="single-box text-center" style="background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 5px solid #27ae60;">
                        <i class="fa fa-check-circle fa-4x" style="color: #27ae60; margin-bottom: 15px;"></i>
                        <h3 style="color: #27ae60; margin-top: 0;">Active Subscription Found!</h3>
                        <p style="font-size: 16px; color: #444; margin-top: 10px;">
                            Waxaad leedahay rukumasho sanadle ah oo active ah. Waxaad awood u leedahay in aad iibiso alaabtaada (Start Selling).
                        </p>

                        <div class="row" style="margin: 25px 0; background: #e8f8f5; padding: 20px; border-radius: 8px; border: 1px solid #a3e4d7;">
                            <div class="col-xs-6 col-sm-4 text-center">
                                <small class="text-muted" style="text-transform: uppercase;">Amount Paid</small>
                                <h4 style="color: #16a085; font-weight: bold; margin-top: 5px;">$<?php echo number_format($sub_data['amount'], 2); ?></h4>
                            </div>
                            <div class="col-xs-6 col-sm-4 text-center">
                                <small class="text-muted" style="text-transform: uppercase;">Activated On</small>
                                <h5 style="color: #2c3e50; font-weight: bold; margin-top: 5px;"><?php echo date('d M, Y', strtotime($sub_data['start_date'])); ?></h5>
                            </div>
                            <div class="col-xs-12 col-sm-4 text-center">
                                <small class="text-muted" style="text-transform: uppercase;">Expires On</small>
                                <h5 style="color: #c0392b; font-weight: bold; margin-top: 5px;"><?php echo date('d M, Y', strtotime($sub_data['expiry_date'])); ?></h5>
                            </div>
                        </div>

                        <a href="add_post.php" class="btn btn-success btn-lg" style="padding: 12px 35px; font-weight: bold; border-radius: 5px;">
                            <i class="fa fa-camera"></i> Start Selling Now
                        </a>
                    </div>

                <?php } else {?>
                    <div class="single-box" style="background: #fff; padding: 35px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border-top: 5px solid #2980b9;">

                        <div class="text-center" style="margin-bottom: 25px;">
                            <span class="badge" style="background: #e74c3c; font-size: 14px; padding: 8px 15px; border-radius: 20px; margin-bottom: 10px;">Membership Required</span>
                            <h3 style="margin-top: 5px; color: #2c3e50;">Unlock "Start Selling" Feature</h3>
                            <p style="font-size: 15px; color: #7f8c8d;">
                                Bixi khidmadda sanadlaha ah ee <strong>$2.00 / 1 Year (365 Days)</strong> si aad u hesho awoodda iibinta alaabta suuqa ReTool.
                            </p>
                        </div>

                        <div class="well text-center" style="background: #fcf8e3; border-color: #faebcc; color: #8a6d3b; padding: 15px; border-radius: 6px;">
                            <i class="fa fa-info-circle"></i> <strong>Sandbox / Test Mode Active:</strong>tijabo <strong>$0.01</strong>.
                        </div>

                        <form action="process_subscription.php" method="POST" id="subPaymentForm" style="margin-top: 25px;">
                            <div class="form-group">
                                <label style="font-size: 15px; color: #34495e;">EVC Plus Mobile Number:</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-phone"></i></span>
                                    <input type="number"
                                           name="phone"
                                           class="form-control input-lg"
                                           placeholder="e.g. 615XXXXXX ama 252615XXXXXX"
                                           value="<?php echo htmlspecialchars($user_phone); ?>"
                                           required>
                                </div>
                                <small class="text-muted">Waxaad fariin lacag-bixin EVC Plus ah ka heli doontaa taleefankaaga.</small>
                            </div>

                            <div class="panel panel-default" style="margin-top: 20px; border-radius: 6px;">
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-xs-6 text-left">
                                            <strong>Plan Type:</strong>
                                        </div>
                                        <div class="col-xs-6 text-right">
                                            <span>Annual Student Pass</span>
                                        </div>
                                    </div>
                                    <hr style="margin: 10px 0;">
                                    <div class="row">
                                        <div class="col-xs-6 text-left">
                                            <strong>Duration:</strong>
                                        </div>
                                        <div class="col-xs-6 text-right">
                                            <span>365 Days (1 Year)</span>
                                        </div>
                                    </div>
                                    <hr style="margin: 10px 0;">
                                    <div class="row" style="font-size: 18px; font-weight: bold; color: #27ae60;">
                                        <div class="col-xs-6 text-left">
                                            <span>Total Fee:</span>
                                        </div>
                                        <div class="col-xs-6 text-right">
                                            <span>$2.00 USD <small style="font-size:12px; color:#888;">($0.01 Test)</small></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" name="pay_subscription" class="btn btn-success btn-block btn-lg" style="padding: 14px; font-weight: bold; font-size: 18px; border-radius: 6px; margin-top: 20px;">
                                <i class="fa fa-lock"></i> Pay $2.00 via EVC Plus
                            </button>
                        </form>

                    </div>
                <?php }?>

            </div>
        </div>
    </div>
</div>

<!-- USSD Confirmation Loading Overlay -->
<div id="ussdLoadingModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.85); z-index:999999; text-align:center; padding-top:12vh;">
    <div style="background:#fff; color:#333; max-width:500px; margin:0 auto; padding:35px 25px; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,0.4); font-family:sans-serif;">
        <div style="width:80px; height:80px; background:#e8f8f5; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; margin-bottom:15px;">
            <i class="fa fa-mobile-phone fa-4x" style="color: #27ae60;"></i>
        </div>
        <h3 style="color:#2c3e50; font-weight:bold; margin-top:5px;">Fadlan eeg taleefankaaga!</h3>
        <p style="font-size:16px; color:#444; margin:15px 0; line-height:1.5;">
            Fariin USSD EVC Plus ah ayaa ku soo dhacday taleefankaaga.<br>
            <strong style="color:#c0392b;">Geli PIN-kaaga EVC Plus</strong> si aad u ansixiso lacag-bixinta ($0.01 Test).
        </p>
        <div style="margin:25px 0;">
            <i class="fa fa-spinner fa-spin fa-3x" style="color:#2980b9;"></i>
        </div>
        <div class="well well-sm" style="background:#f9f9f9; border-color:#eee; font-size:13px; color:#666; margin-bottom:0;">
            <i class="fa fa-clock-o"></i> Nidaamku wuxuu sugayaa xaqiijinta WaafiPay... (Fadlan bogga ha xirin)
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var $form = $('#subPaymentForm');
    if ($form.length) {
        $form.on('submit', function(e) {
            e.preventDefault();

            var $btn = $form.find('button[type="submit"]');
            var $modal = $('#ussdLoadingModal');
            var $alertBox = $('#subscriptionAlertBox');

            $alertBox.empty();
            $modal.show();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing USSD...');

            var formData = $form.serializeArray();
            formData.push({name: 'is_ajax', value: '1'});

            $.ajax({
                url: 'process_subscription.php',
                type: 'POST',
                data: $.param(formData),
                dataType: 'json',
                timeout: 45000,
                success: function(response) {
                    if (response && response.status === 'success') {
                        window.location.href = response.redirect || 'add_post.php';
                    } else {
                        $modal.hide();
                        $btn.prop('disabled', false).html('<i class="fa fa-lock"></i> Pay $2.00 via EVC Plus');

                        var msg = (response && response.message) ? response.message : 'Lacag-bixintu kuma guuleysan.';
                        var html = '<div class="alert alert-danger alert-dismissible text-center" style="font-size:15px; margin-bottom:20px; border-radius:8px;">' +
                                   '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                                   '<i class="fa fa-exclamation-triangle fa-lg" style="margin-right:8px;"></i>' +
                                   '<strong>' + msg + '</strong>' +
                                   '</div>';

                        $alertBox.html(html);
                        $('html, body').animate({ scrollTop: $alertBox.offset().top - 50 }, 'fast');
                    }
                },
                error: function(xhr, status, error) {
                    $modal.hide();
                    $btn.prop('disabled', false).html('<i class="fa fa-lock"></i> Pay $2.00 via EVC Plus');

                    var errorText = 'Waxaa dhacay khalad xagga xiriirka ah ama nambarka waa qalad.';
                    if (status === 'timeout') {
                        errorText = 'Waqtigii sugitaanka USSD waa ka dhacay (Timeout). Fadlan markale tijaabi adigoo PIN-ka si dhakhso ah u gelinaya.';
                    }

                    var html = '<div class="alert alert-danger alert-dismissible text-center" style="font-size:15px; margin-bottom:20px; border-radius:8px;">' +
                               '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                               '<i class="fa fa-exclamation-triangle fa-lg" style="margin-right:8px;"></i>' +
                               '<strong>' + errorText + '</strong>' +
                               '</div>';

                    $alertBox.html(html);
                    $('html, body').animate({ scrollTop: $alertBox.offset().top - 50 }, 'fast');
                }
            });
        });
    }
});
</script>

<?php include 'footer.php'; ?>
