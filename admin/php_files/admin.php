<?php 
if(!session_id()){ session_start(); }
include 'config.php';


if(isset($_POST['login'])){
	$username = validate($_POST['username']);
	$password = md5(validate($_POST['password']));

	$login = $DB->query('SELECT id,uname FROM tbl_user WHERE uname=:uname AND pass=:pass',array('uname'=>$username,'pass'=>$password));
	if(!empty($login)){
		// ob_start();
		
		foreach($login as $row){
			$_SESSION['userid'] = $row['id'];
	        $_SESSION['fname'] = $row['uname'];
		}
		echo 'true'; exit;
	}else{
		echo 'false'; exit;
	}
}

if(isset($_POST['logout'])){

	if(!session_id()){ session_start(); }

	//remove all session variables

	session_unset();

	//destroy the session

	session_destroy();

	echo 'true'; exit;
}

// ob_flush_end();
 ?>