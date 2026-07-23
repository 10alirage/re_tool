<?php
/**
 * Banner upload and management handler
 * Handles update/insert and removal of banner slides.
 */
include('config.php');

header('Content-Type: application/json');

$logFile = __DIR__ . '/../class/logs/banner-upload-' . date('Y-m-d') . '.txt';
function dbg($msg){ global $logFile; @file_put_contents($logFile, $msg . "\n", FILE_APPEND); }

try{
    // Remove slide
    if(isset($_POST['removeId'])){
        $id = intval($_POST['removeId']);
        $image = isset($_POST['removeImg']) ? $_POST['removeImg'] : '';
        $res = $DB->query("DELETE FROM tbl_banner WHERE id=:id", array('id'=>$id));
        if($res){
            $targetDir = realpath(__DIR__ . '/../../images/banner-images');
            if($targetDir === false) $targetDir = __DIR__ . '/../../images/banner-images';
            $old = $targetDir . DIRECTORY_SEPARATOR . $image;
            if(!empty($image) && file_exists($old)) @unlink($old);
            echo json_encode(['status'=>'ok','deleted'=>true]);
            exit;
        }
        echo json_encode(['status'=>'error','message'=>'Could not delete row']);
        exit;
    }

    // Main update/insert handler
    if(!isset($_POST['update'])){
        echo json_encode(['status'=>'error','message'=>'Invalid request']);
        exit;
    }

    $targetDir = realpath(__DIR__ . '/../../images/banner-images');
    if($targetDir === false) $targetDir = __DIR__ . '/../../images/banner-images';

    $DB->beginTransaction();

    $processed = [];
    $count = isset($_POST['title']) ? count($_POST['title']) : 0;

    for($i=0;$i<$count;$i++){
        $id = isset($_POST['id'][$i]) && $_POST['id'][$i] !== '' ? intval($_POST['id'][$i]) : null;
        $oldImage = isset($_POST['old-images'][$i]) ? $_POST['old-images'][$i] : '';
        $title = isset($_POST['title'][$i]) ? validate($_POST['title'][$i]) : '';
        $descr = isset($_POST['desc'][$i]) ? validate($_POST['desc'][$i]) : '';
        $align = isset($_POST['align'][$i]) ? validate($_POST['align'][$i]) : 'left';
        $newImageName = $oldImage;

        // handle uploaded file for this index
        if(isset($_FILES['images']) && isset($_FILES['images']['name'][$i]) && $_FILES['images']['name'][$i] !== ''){
            $orig = $_FILES['images']['name'][$i];
            $tmp = $_FILES['images']['tmp_name'][$i];
            $size = $_FILES['images']['size'][$i];
            $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png'];
            if(!in_array($ext, $allowed)) throw new Exception('Invalid file type');
            if($size > 2097152) throw new Exception('File too large');
            $safe = preg_replace('/[^A-Za-z0-9._-]/', '-', $orig);
            $newImageName = time() . '-' . bin2hex(random_bytes(4)) . '-' . $safe;
            $dest = $targetDir . DIRECTORY_SEPARATOR . $newImageName;
            if(!move_uploaded_file($tmp, $dest)){
                dbg('move_uploaded_file failed for: ' . $orig . ' dest:' . $dest);
                throw new Exception('Failed to move uploaded file');
            }
            // remove old image if exists and different
            if(!empty($oldImage) && $oldImage !== $newImageName){
                $oldPath = $targetDir . DIRECTORY_SEPARATOR . $oldImage;
                if(file_exists($oldPath)) @unlink($oldPath);
            }
        }

        if($id){
            $params = ['title'=>$title,'descr'=>$descr,'align'=>$align,'image'=>$newImageName,'id'=>$id];
            $affected = $DB->query("UPDATE tbl_banner SET title=:title,descr=:descr,align=:align,image=:image WHERE id=:id", $params);
            dbg('Update id='.$id.' affected='.$affected.' params='.var_export($params,true));
        }else{
            if($title !== '' || $newImageName !== ''){
                $params = ['title'=>$title,'descr'=>$descr,'align'=>$align,'image'=>$newImageName];
                $affected = $DB->query("INSERT INTO tbl_banner(title,descr,align,image) VALUES(:title,:descr,:align,:image)", $params);
                dbg('Insert affected='.$affected.' params='.var_export($params,true));
            }
        }

        $processed[] = ['title'=>$title,'image'=>$newImageName,'id'=>$id];
    }

    $DB->commit();
    echo json_encode(['status'=>'ok','processed'=>$processed]);
    exit;

}catch(Exception $e){
    if(isset($DB) && $DB->inTransaction()) $DB->rollBack();
    dbg('Exception: '.$e->getMessage());
    echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
    exit;
}

?>
					?>