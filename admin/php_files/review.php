<?php
include('config.php');
header('Content-Type: application/json');

// Simple logger
$log = __DIR__ . '/../class/logs/review-' . date('Y-m-d') . '.txt';
function rlog($m){ global $log; @file_put_contents($log, date('c')." " . $m . "\n", FILE_APPEND); }

try{
    // GET: fetch reviews for a seller
    if($_SERVER['REQUEST_METHOD'] === 'GET'){
        if(!isset($_GET['seller_id'])){ echo json_encode(['status'=>'error','message'=>'seller_id required']); exit; }
        $seller = intval($_GET['seller_id']);
        $avg = $DB->single('SELECT AVG(rating) FROM tbl_seller_reviews WHERE seller_id=:s', ['s'=>$seller]);
        $count = $DB->single('SELECT COUNT(*) FROM tbl_seller_reviews WHERE seller_id=:s', ['s'=>$seller]);
        $reviews = $DB->query('SELECT r.*, u.uname, u.profile_img FROM tbl_seller_reviews r LEFT JOIN tbl_ui_login u ON u.id=r.buyer_id WHERE r.seller_id=:s ORDER BY r.created_at DESC', ['s'=>$seller]);
        echo json_encode(['status'=>'ok','average'=>($avg !== null ? round((float)$avg,2) : 0),'count'=>intval($count),'reviews'=>$reviews]);
        exit;
    }

    // POST: create or update review (must be logged in)
    session_start();
    if(!isset($_SESSION['uid'])){ echo json_encode(['status'=>'error','message'=>'Login required']); exit; }
    $buyer = intval($_SESSION['uid']);
    $seller = isset($_POST['seller_id']) ? intval($_POST['seller_id']) : 0;
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';

    if($seller <= 0 || $rating < 1 || $rating > 5){ echo json_encode(['status'=>'error','message'=>'Invalid input']); exit; }

    // check existing
    $exists = $DB->single('SELECT id FROM tbl_seller_reviews WHERE seller_id=:s AND buyer_id=:b', ['s'=>$seller,'b'=>$buyer]);
    if($exists){
        $params = ['rating'=>$rating,'comment'=>$comment,'id'=>$exists];
        $res = $DB->query('UPDATE tbl_seller_reviews SET rating=:rating, comment=:comment, created_at=NOW() WHERE id=:id', $params);
        rlog("update review id={$exists} buyer={$buyer} seller={$seller} rating={$rating}");
    }else{
        $params = ['seller_id'=>$seller,'buyer_id'=>$buyer,'rating'=>$rating,'comment'=>$comment];
        $res = $DB->query('INSERT INTO tbl_seller_reviews (seller_id,buyer_id,rating,comment) VALUES(:seller_id,:buyer_id,:rating,:comment)',$params);
        rlog("insert review buyer={$buyer} seller={$seller} rating={$rating}");
    }

    echo json_encode(['status'=>'ok']);
    exit;

}catch(Exception $e){
    rlog('Exception: '. $e->getMessage());
    echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
    exit;
}
?>