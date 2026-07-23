<?php
    if (! session_id()) {session_start();}
    if (! file_exists('php_files/config.php')) {
    header('Location: ../install/');
    die();
    }
    if (isset($_SESSION['userid'])) {header("Location: dashboard.php");}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" type="text/css" href="css/fontawesome-4.7.0.min.css">
</head>
<style type="text/css">
    body{ background-image: url('images/background1.jpg'); }
</style>
<body>
    <div class="container">
        <div class="login-form">
            <div class="main-div">
                <div class="panel" style="background:none;">
                    <h2>Admin Login</h2>
                    <p>Please enter your username and password</p>
                </div>
                <form id="adminLogin" method="post">
                    <div class="input-group bottom-div">
                        <span class="input-group-addon iconlogin"><i class="fa fa-user"></i></span>
                        <input type="text" name="username" class="form-control"  placeholder="Enter Username" >
                    </div>
                    <div class="input-group">
                        <span class="input-group-addon iconlogin"><i class="fa fa-key icon"></i></span>
                        <input type="password" name="password" class="form-control"  placeholder="Password" >
                    </div>
                    <br>
                    <input type="submit" name="login" value="Login" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
    <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
    <script src="js/jquery-validation-v1.19.2.min.js"></script>
    <script src="js/bootstrap.min.js" type="text/javascript"></script>
    <script src="js/action.js" type="text/javascript"></script>
</body>
</html>
