<?php
// Migration: move legacy tbl_messages -> tbl_conversation_messages
// Run from CLI: php migrate_messages.php
// or via browser with ?confirm=1 (not recommended for public servers)
include(__DIR__.'/config.php');
ini_set('max_execution_time', 0);
$log = __DIR__.'/../class/logs/migrate-messages-'.date('Y-m-d').'.txt';
function clog($m){ global $log; @file_put_contents($log, date('c').' '.$m."\n", FILE_APPEND); }

// Safety: require CLI or explicit confirm
if(php_sapi_name() !== 'cli'){
    if(!isset($_GET['confirm']) || $_GET['confirm'] != '1'){
        echo "This script migrates legacy messages (tbl_messages) to conversations (tbl_conversation_messages).\n";
        echo "To run, call this script from CLI or append ?confirm=1 to the URL.\n";
        exit;
    }
}

clog("Migration started by " . (php_sapi_name()==='cli' ? 'CLI' : 'WEB') );

try{
    // 1) Backup legacy table (safe, quick)
    $bk = 'tbl_messages_backup_'.date('Ymd_His');
    $DB->query("CREATE TABLE IF NOT EXISTS {$bk} AS SELECT * FROM tbl_messages");
    clog("Backup created as {$bk}");

    // 2) Add migrated flag to legacy table if not exists
    try{
        $DB->query("ALTER TABLE tbl_messages ADD COLUMN IF NOT EXISTS migrated TINYINT(1) NOT NULL DEFAULT 0");
    }catch(Exception $e){
        // Some MySQL versions don't support IF NOT EXISTS in ALTER ADD COLUMN; try detection
        clog("ALTER TABLE (first attempt) failed: " . $e->getMessage());
        try{
            $col = $DB->single("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='tbl_messages' AND COLUMN_NAME='migrated'");
            if(!$col){ $DB->query("ALTER TABLE tbl_messages ADD COLUMN migrated TINYINT(1) NOT NULL DEFAULT 0"); clog('Added migrated column'); }
            else clog('migrated column already exists');
        }catch(Exception $e2){ clog('Could not add/check migrated column: '.$e2->getMessage()); }
    }

    // 3) Fetch rows that are not migrated
    $rows = $DB->query('SELECT * FROM tbl_messages WHERE (migrated IS NULL OR migrated=0) ORDER BY s_no ASC');
    $count = 0;
    foreach($rows as $r){
        $sno = isset($r['s_no']) ? $r['s_no'] : (isset($r['id']) ? $r['id'] : null);
        $post_id = isset($r['post_id']) ? intval($r['post_id']) : 0;
        $sender = isset($r['user_id']) ? intval($r['user_id']) : 0;
        $message = isset($r['message']) ? $r['message'] : '';
        $m_date = isset($r['m_date']) ? $r['m_date'] : date('Y-m-d H:i:s');

        if(!$post_id || !$sender){ clog("Skipping row s_no={$sno} because missing post_id or user_id"); continue; }

        $post = $DB->row('SELECT users FROM ads WHERE aid=:aid', ['aid'=>$post_id]);
        if(!$post){ clog("Post not found for s_no={$sno}, post_id={$post_id} - skipping"); continue; }
        $recipient = intval($post['users']);
        if($recipient === $sender){ clog("Skipping s_no={$sno}: sender == recipient");
            $DB->query('UPDATE tbl_messages SET migrated=1 WHERE s_no=:s', ['s'=>$sno]);
            continue;
        }

        $u1 = min($sender,$recipient); $u2 = max($sender,$recipient);
        $conv = $DB->single('SELECT id FROM tbl_conversations WHERE user1=:u1 AND user2=:u2', ['u1'=>$u1,'u2'=>$u2]);
        if(!$conv){
            $conv = $DB->insert('tbl_conversations',['user1'=>$u1,'user2'=>$u2,'last_message_at'=>date('Y-m-d H:i:s', strtotime($m_date))]);
            clog("Created conv {$conv} for users {$u1},{$u2}");
        }

        // insert message into conversation messages
        try{
            $DB->query('INSERT INTO tbl_conversation_messages(conversation_id,sender_id,message,created_at,is_read) VALUES(:conv,:sender,:msg,:created,0)', ['conv'=>$conv,'sender'=>$sender,'msg'=>$message,'created'=>$m_date]);
        }catch(Exception $e){ clog('Insert message failed for s_no='.$sno.' : '.$e->getMessage()); continue; }

        // attempt to update last_message_at to this message timestamp (best effort)
        try{
            $DB->query('UPDATE tbl_conversations SET last_message_at = :t WHERE id=:id', ['t'=>$m_date,'id'=>$conv]);
        }catch(Exception $e){ clog('Update last_message_at failed for conv='.$conv.' : '.$e->getMessage()); }

        // mark legacy row migrated
        if($sno !== null){ try{ $DB->query('UPDATE tbl_messages SET migrated=1 WHERE s_no=:s', ['s'=>$sno]); }catch(Exception $e){ clog('Mark migrated failed for s_no='.$sno.' : '.$e->getMessage()); } }

        $count++;
    }

    // Recompute last_message_at for conversations from migrated messages
    try{
        $DB->query('UPDATE tbl_conversations SET last_message_at = (SELECT MAX(created_at) FROM tbl_conversation_messages WHERE conversation_id = tbl_conversations.id)');
        clog('Recomputed conversation last_message_at');
    }catch(Exception $e){ clog('Could not recompute last_message_at: '.$e->getMessage()); }

    clog("Migration completed. Rows migrated: {$count}");
    echo "Migration completed. Rows migrated: {$count}\n";
}catch(Exception $e){
    clog('Exception: '.$e->getMessage());
    echo "Error: " . $e->getMessage() . "\n";
}

?>