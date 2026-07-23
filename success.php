<?php 
if(!session_id()){ session_start(); } //check session start
if(!file_exists('admin/php_files/config.php')){
	header('Location: install/');
	die();
  }
include 'admin/php_files/config.php';
?>
<?php
if(($_GET['payment_request_id'] == $_SESSION['TID']) && $_GET['payment_status'] == 'Credit'){
	$title = 'Payment Successful';
	$response = '<div class="panel-body">
				  	<i class="fa fa-check-circle text-success"></i>
				    <h3>Payment Successful</h3>
				    <p>Your post will be shown at the top of all posts in search</p>
				  	<a href="myads.php" class="btn btn-md btn-primary">My Ads</a>
				  </div>';
	// $params

	$days = $DB->single('SELECT duration FROM tbl_package WHERE id=:id',array('id'=>$_SESSION['package']));
	// var_dump($days); exit;
	$date = date('Y-m-d');
	$to_date = date('Y-m-d',strtotime("+{$days} day",strtotime($date)));
	$params = [
		'post'=> $_SESSION['post'],
		'package'=> $_SESSION['package'],
		'from'=> $date,
		'to'=> $to_date
	];
	$check = $DB->single('SELECT id FROM tbl_featured_ads WHERE post=:id',array('id'=>$params['post']));
	if($check == ''){
		$update = $DB->query('INSERT INTO tbl_featured_ads(post,package,from_date,to_date) VALUES(:post,:package,:from,:to)',$params);
	}else{
		$update = $DB->query('UPDATE tbl_featured_ads SET post=:post,package=:package,from_date=:from,to_date=:to WHERE id=:id',array('post'=>$params['post'],'package'=>$params['package'],'from'=>$params['from'],'to'=>$params['to'],'id'=>$check));
	}
	
	unset($_SESSION['TID']);
	unset($_SESSION['post']);
	unset($_SESSION['package']);
}else{
	$title = 'Payment UnSuccessful';
	$response = '<div class="panel-body">
				  	<i class="fa fa-times-circle text-danger"></i>
				    <h3>Payment Unsuccessful</h3>
				  	<a href="myads.php" class="btn btn-md btn-primary">My Posts</a>
				  </div>';
}
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $title; ?></title>
	<link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="assets/css/font-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="assets/css/style.css">
</head>
<body>
	<div class="payment-response">
		<div class="container">
			<div class="row">
				<div class="col-md-offset-3 col-md-6">
					<div class="panel panel-default message-panel">
					  <?php echo $response; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>
</html>


