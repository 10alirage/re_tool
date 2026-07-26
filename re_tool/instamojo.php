<?php 
if(!session_id()){ session_start(); } //check session start
if(!file_exists('admin/php_files/config.php')){
    header('Location: install/');
    die();
  }
include 'admin/php_files/config.php';


$user = $_SESSION['username'];

$title = $DB->single('SELECT site_name FROM tbl_settings'); // fetch title


$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, 'https://test.instamojo.com/api/1.1/payment-requests/');
curl_setopt($ch, CURLOPT_HEADER, FALSE);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
curl_setopt($ch, CURLOPT_HTTPHEADER,
            array("X-Api-Key:test_f95508c7ff3dc44e5240321ee4c",
                  "X-Auth-Token:test_6a29ac898bb6e073597e3c1ed8a"));
$payload = Array(
    'purpose' => 'Payment to '.$title,
    'amount' => $_POST['price'],
    // 'phone' => '',
    'buyer_name' => $user,
    'redirect_url' => 'http://localhost/olxclone-yb/success.php',
    // 'send_email' => true,
    // 'webhook' => 'http://www.example.com/webhook/',
    // 'send_sms' => true,
    // 'email' => '',
    'allow_repeated_payments' => false
);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
$response = curl_exec($ch);
curl_close($ch);
$response = json_decode($response); 
//  echo '<pre>';
//  print_r($response);
// exit;
$_SESSION['TID'] = $response->payment_request->id;
$_SESSION['post'] = $_POST['post_id'];
$_SESSION['package'] = $_POST['package_id'];
$params1 = [
    'post_id' => $_POST['post_id'],
    'txn_id' => $response->payment_request->id,
    'payment_gross' => $_POST['price'],
    'payment_status' => 'credit',
    'payment_date' => date('Y-m-d'),
];

$insert = $DB->query('INSERT INTO tbl_payments(post_id,txn_id,payment_gross,payment_status,date) VALUES(:post_id,:txn_id,:payment_gross,:payment_status,:payment_date)',$params1);
$update = $DB->query('UPDATE ads SET price_type="1" WHERE aid=:id',array('id'=>$_POST['post_id']));

header('Location: '.$response->payment_request->longurl);

?>