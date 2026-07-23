<?php 
if(!session_id()){ session_start(); } //check session start
if(!file_exists('admin/php_files/config.php')){
    header('Location: install/');
    die();
  }
ob_start();
include('admin/php_files/config.php');
$title = 'User Messages on Post';
include('header.php');

if(!isset($_SESSION['uid'])){
  header("Location: ".siteUrl);
}

?>

<div id="main-content">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <?php
                $aid = isset($_GET['aid']) ? intval($_GET['aid']) : 0;
                $postRow = $DB->row('SELECT aid, users, ads_title FROM ads WHERE aid=:aid',array('aid'=>$aid));
                $postTitle = $postRow ? $postRow['ads_title'] : '';
                // If post exists, redirect to conversation view (create conversation if needed)
                if($postRow && isset($_SESSION['uid'])){
                    $recipient = intval($postRow['users']);
                    $uid = intval($_SESSION['uid']);
                    if($recipient !== $uid){
                        $u1 = min($uid,$recipient); $u2 = max($uid,$recipient);
                        $conv = $DB->single('SELECT id FROM tbl_conversations WHERE user1=:u1 AND user2=:u2', ['u1'=>$u1,'u2'=>$u2]);
                        if(!$conv){
                            $conv = $DB->insert('tbl_conversations',['user1'=>$u1,'user2'=>$u2,'last_message_at'=>date('Y-m-d H:i:s')]);
                        }
                        header('Location: messages.php?conv='.$conv); exit;
                    }
                }
                ?>
                <div class="page-heading">
                    <h3>Post Title : <strong><?php echo htmlspecialchars($postTitle); ?></strong></h3>
                </div>
                <div class="single-box">
                <?php
                    $result = $DB->query('SELECT tbl_messages.s_no,tbl_messages.post_id,tbl_messages.message,tbl_messages.m_date,tbl_ui_login.uname FROM tbl_messages LEFT JOIN tbl_ui_login ON tbl_ui_login.id=tbl_messages.user_id WHERE post_id=:aid',array('aid'=>$aid));
                    if(isset($result) && !empty($result)){
                        foreach($result as $row){ ?>
                            <div class="pills-box">
                                <h4><b><?php echo $row['uname']; ?> > </b></h4>
                                <p><?php echo $row['message'] ?></p>
                                <small><i class="fa fa-clock-o"></i> : <?php echo date('d M, Y',strtotime($row['m_date'])); ?></small>
                            </div>
                        <?php }
                    }else{
                        echo 'no messages found';
                    }
                ?>
                </div>
            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="myPostModal" role="dialog">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title"><center><img src="images/logo1.png" width="170" height="50"></center></h4>
                    </div>
                    <div class="modal-body">

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</div>
<!-- category section -->
<?php include('footer.php');?>
</body>
</html>
