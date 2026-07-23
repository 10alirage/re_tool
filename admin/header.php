<?php
    if (! file_exists('php_files/config.php')) {
    header('Location: ../install/');
    die();
    }
    include 'php_files/config.php';

    if (! isset($_SESSION['userid'])) {header("Location:" . siteUrl);}
    $site_details = $DB->query('SELECT * FROM tbl_settings');
    $cur_format   = $site_details[0]['cur_format'];
?>
<!DOCTYPE html>
<html>
<head>
    <?php if (isset($title) && ! empty($title)) {?>
        <title><?php echo $title . ' > ' . $site_details[0]['site_title']; ?></title>
    <?php } else {?>
        <title><?php echo $site_details[0]['site_title']; ?></title>
    <?php }?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $site_details[0]['site_desc']; ?>">
    <link rel="icon" href="../images/site-images/<?php echo $site_details[0]['favicon']; ?>" type="image/png" sizes="16x16">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/fontawesome-4.7.0.min.css">
    <link rel="stylesheet" type="text/css" href="css/select2.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> -->
</head>
<body>
    <nav class="navbar navbar-fixed-top topbar container-fluid">
        <div class="row">
            <div class="col-lg-2 col-md-3">
                <div class="navbar-brand">
                    <a href="dashboard.php">
                        <?php if (! empty($site_details[0]['site_logo'])) {?>
                            <img src="../images/site-images/<?php echo $site_details[0]['site_logo']; ?>" width="150" >
                        <?php } else {
                                echo $site_details[0]['site_name'];
                        }?>
                    </a>
                </div>
            </div>
            <div class="col-lg-10 col-md-9">
                <p class="navbar-text">
                    <a href="#" class="sidebar-toggle">
                        <i class="fa fa-bars"></i>
                    </a>
                </p>
                <ul class="nav navbar-nav navbar-right">
                    <li>
                        <button class="navbar-btn logout">
                            <i class="fa fa-sign-out"></i>
                            Logout
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
