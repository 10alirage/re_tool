<!-- Modal -->
<div class="modal fade" data-backdrop="static" data-keyboard="false" id="myModal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <!-- <h4 class="modal-title"><center><img src="images/logo1.png" width="170" height="50"></center></h4> -->
            </div>
            <div class="modal-body">
                <div class="logreg-forms">
                    <div class="alert alert-danger login-error"></div>
                    <div class="alert alert-success login-success"></div>
                    <form method="post" class="form-signin">
                        <h1 class="h3 mb-3 font-weight-normal" style="text-align: center">Sign in</h1>

                        <div class="form-group">
                            <input type="email" id="inputEmail" class="form-control" placeholder="User Email" autofocus="">
                        </div>
                        <div class="form-group">
                            <input type="password" id="inputPassword" class="form-control" placeholder="Password">
                        </div>
                        <input value="Sign in" class="btn btn-primary btn-block" type="submit">
                        <div style="text-align:center; margin: 20px 0; color: var(--text-muted);">or</div>
                        <button class="btn btn-default btn-block" type="button" data-toggle="modal" data-target="#registerModal" id="btn-signup" style="background: var(--gray-mid); border: none;"><i class="fa fa-user-plus" aria-hidden="true"></i> Create New Account</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" data-backdrop="static" data-keyboard="false" id="registerModal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="logreg-forms">
                    <div class="alert alert-danger signup-error"></div>
                    <div class="alert alert-success signup-success"></div>
                    <form method="post" class="form-signup">
                        <h1 class="h3 mb-3 font-weight-normal" style="text-align: center">Sign Up</h1>
                        <input type="text" name="user-name" class="form-control user-name" placeholder="Full name">
                        <input type="password" name="user-pass" class="form-control user-pass" placeholder="Password">
                        <input type="tel" name="user-phone" class="form-control user-phone" placeholder="Mobile No. (e.g. 061XXXXXXX)" pattern="[0-9]{10}">
                        <input type="email" name="user-email" class="form-control user-email" placeholder="Email address">
                        <div class="form-group">
                            <?php
                                $s_sql    = "SELECT * FROM tbl_state";
                                $s_result = $DB->query($s_sql);
                                if (count($s_result) > 0) {
                                ?>
                                <select class="form-control user-state" name="rstate">
                                    <option value="">Select State...</option>
                                    <?php
                                        foreach ($s_result as $s_row) {
                                            ?>
                                        <option value="<?php echo $s_row['state_id']; ?>"><?php echo $s_row['state_name']; ?></option>
                                    <?php }?>
                                </select>
                            <?php }?>
                                <select class="form-control user-city" name="rcity">
                                    <option value="">First Select State</option>
                                </select>
                        </div>
                        <input class="btn btn-primary btn-block" type="submit" name="signup" value="Create Account" />
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>