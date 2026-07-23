<?php
include('config.php');
header('Content-Type: application/json');
session_start();
// DEBUG: enable errors to be visible in response during troubleshooting
ini_set('display_errors',1); ini_set('display_startup_errors',1); error_reporting(E_ALL);
set_exception_handler(function($e){ error_log('CHAT EXC: '.$e->getMessage()); echo json_encode(['status'=>'error','message'=>$e->getMessage()]); exit; });
set_error_handler(function($errno,$errstr,$errfile,$errline){ $msg = "Error [$errno] $errstr in $errfile:$errline"; error_log('CHAT ERR: '.$msg); echo json_encode(['status'=>'error','message'=>$msg]); exit; });

error_log('CHAT API start');
$log = __DIR__.'/../class/logs/chat-'.date('Y-m-d').'.txt';
function clog($m){ global $log; @file_put_contents($log, date('c').' '.$m."\n", FILE_APPEND); }
// Test helper: if running locally, allow test_uid to set session for debugging only
if(isset($_REQUEST['test_uid']) && (strpos($_SERVER['HTTP_HOST'],'localhost')!==false)){
    $_SESSION['uid'] = intval($_REQUEST['test_uid']);
    clog('test_uid injected: '.$_SESSION['uid']);
}

if(!isset($_SESSION['uid'])){ echo json_encode(['status'=>'error','message'=>'Login required']); exit; }
$uid = intval($_SESSION['uid']);
clog('uid resolved: '.$uid);

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
try{
    if($action === 'list'){
        // list conversations for user
        $uidInt = intval($uid);
        $rows = $DB->query("SELECT c.id,c.user1,c.user2,c.last_message_at, u.uname, u.profile_img, (SELECT m.message FROM tbl_conversation_messages m WHERE m.conversation_id=c.id ORDER BY m.created_at DESC LIMIT 1) as last_message FROM tbl_conversations c JOIN tbl_ui_login u ON (CASE WHEN c.user1={$uidInt} THEN c.user2 ELSE c.user1 END)=u.id WHERE c.user1={$uidInt} OR c.user2={$uidInt} ORDER BY c.last_message_at DESC");
        // unread counts
        foreach($rows as &$r){
            $r['unread'] = $DB->single('SELECT COUNT(*) FROM tbl_conversation_messages WHERE conversation_id=:cid AND sender_id!=:uid AND is_read=0', ['cid'=>$r['id'],'uid'=>$uid]);
        }
        // log for debugging
        clog('list called by uid='.$uid.' rows='.count($rows));
        echo json_encode(['status'=>'ok','conversations'=>$rows]); exit;
    }
    if($action === 'get_messages'){
        $conv = intval($_GET['conversation_id']);
        // verify participant
        $ok = $DB->single('SELECT id FROM tbl_conversations WHERE id=:id AND (user1=:uid1 OR user2=:uid2)', ['id'=>$conv,'uid1'=>$uid,'uid2'=>$uid]);
        if(!$ok){ echo json_encode(['status'=>'error','message'=>'Conversation not found']); exit; }
        $msgs = $DB->query('SELECT m.*, u.uname,u.profile_img FROM tbl_conversation_messages m LEFT JOIN tbl_ui_login u ON u.id=m.sender_id WHERE m.conversation_id=:cid ORDER BY m.created_at ASC', ['cid'=>$conv]);
        // mark as read
        $DB->query('UPDATE tbl_conversation_messages SET is_read=1 WHERE conversation_id=:cid AND sender_id!=:uid', ['cid'=>$conv,'uid'=>$uid]);
        echo json_encode(['status'=>'ok','messages'=>$msgs]); exit;
    }
    if($action === 'send'){
        $conv = isset($_POST['conversation_id']) ? intval($_POST['conversation_id']) : 0;
        $recipient = isset($_POST['recipient_id']) ? intval($_POST['recipient_id']) : 0;
        $message = isset($_POST['message']) ? trim($_POST['message']) : '';
        if($message === ''){ echo json_encode(['status'=>'error','message'=>'Empty message']); exit; }
        if($conv === 0){
            // create or find conversation between uid and recipient
            if($recipient === 0){ echo json_encode(['status'=>'error','message'=>'recipient required']); exit; }
            // ensure ordering to match unique key
            $u1 = min($uid,$recipient); $u2 = max($uid,$recipient);
            $exist = $DB->single('SELECT id FROM tbl_conversations WHERE user1=:u1 AND user2=:u2', ['u1'=>$u1,'u2'=>$u2]);
            if($exist){ $conv = $exist; } else {
                $conv = $DB->insert('tbl_conversations',['user1'=>$u1,'user2'=>$u2,'last_message_at'=>date('Y-m-d H:i:s')]);
            }
        }
        // insert message
        $DB->query('INSERT INTO tbl_conversation_messages(conversation_id,sender_id,message) VALUES(:conv,:sender,:msg)', ['conv'=>$conv,'sender'=>$uid,'msg'=>$message]);
        $DB->query('UPDATE tbl_conversations SET last_message_at=NOW() WHERE id=:id', ['id'=>$conv]);
        clog("send conv={$conv} sender={$uid}");
        echo json_encode(['status'=>'ok','conversation_id'=>$conv]); exit;
    }

    if($action === 'create_with_post'){ // helper to create conversation between current user and post owner
        $aid = isset($_POST['aid']) ? intval($_POST['aid']) : 0;
        if($aid === 0) { echo json_encode(['status'=>'error','message'=>'post required']); exit; }
        $post = $DB->row('SELECT aid, users FROM ads WHERE aid=:id', ['id'=>$aid]);
        if(!$post){ echo json_encode(['status'=>'error','message'=>'post not found']); exit; }
        $recipient = intval($post['users']);
        if($recipient === $uid){ echo json_encode(['status'=>'error','message'=>'Cannot message yourself']); exit; }
        $u1 = min($uid,$recipient); $u2 = max($uid,$recipient);
        $exist = $DB->single('SELECT id FROM tbl_conversations WHERE user1=:u1 AND user2=:u2', ['u1'=>$u1,'u2'=>$u2]);
        if($exist){ echo json_encode(['status'=>'ok','conversation_id'=>$exist]); exit; }
        $conv = $DB->insert('tbl_conversations',['user1'=>$u1,'user2'=>$u2,'last_message_at'=>date('Y-m-d H:i:s')]);
        echo json_encode(['status'=>'ok','conversation_id'=>$conv]); exit;
    }

    if($action === 'create_with_user'){
        $recipient = isset($_POST['recipient_id']) ? intval($_POST['recipient_id']) : 0;
        if($recipient === 0) { echo json_encode(['status'=>'error','message'=>'recipient required']); exit; }
        if($recipient === $uid){ echo json_encode(['status'=>'error','message'=>'Cannot message yourself']); exit; }
        $u1 = min($uid,$recipient); $u2 = max($uid,$recipient);
        $exist = $DB->single('SELECT id FROM tbl_conversations WHERE user1=:u1 AND user2=:u2', ['u1'=>$u1,'u2'=>$u2]);
        if($exist){ echo json_encode(['status'=>'ok','conversation_id'=>$exist]); exit; }
        $conv = $DB->insert('tbl_conversations',['user1'=>$u1,'user2'=>$u2,'last_message_at'=>date('Y-m-d H:i:s')]);
        echo json_encode(['status'=>'ok','conversation_id'=>$conv]); exit;
    }

    echo json_encode(['status'=>'error','message'=>'Unknown action']); exit;
}catch(Exception $e){ clog('Exception: '.$e->getMessage()); echo json_encode(['status'=>'error','message'=>$e->getMessage()]); exit; }
?>