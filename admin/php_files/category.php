<?php
    include('config.php');

    if( isset($_POST['create'])){
        if(isset($_FILES['fileimg']) && !empty($_FILES['fileimg']['name'])){
            $errors= array();
            /* get details of the uploaded file */
            $file_name =$_FILES['fileimg']['name'];
            $file_size =$_FILES['fileimg']['size'];
            $file_tmp =$_FILES['fileimg']['tmp_name'];
            $file_type=$_FILES['fileimg']['type'];
            $file_ext=explode('.',$file_name);
            $file_ext=strtolower(end($file_ext));
            $extensions= array("jpeg","jpg","png","svg");

            if(in_array($file_ext,$extensions)=== false){
                $errors[]='<div class="alert alert-danger"> extension not allowed, please choose a JPEG or PNG file.</div>';
            }
            if($file_size > 2097152){
                $errors[]='<div class="alert alert-danger">File size must be exactely 2 MB</div>';
            }
            /* directory in which the uploaded file will be moved */
            if(empty($errors)==true){
                $file_name=time().str_replace(array(' ','_'),'',$file_name);
                move_uploaded_file($file_tmp,"../../images/cat-images/".$file_name);
            }else{
                $error = implode(',',$errors);
                echo $error; exit;
            }
        }else{
            $file_name = '';
        }
        
        $cat = $_POST['catname'];

        $sql = $DB->query("SELECT * FROM tbl_category WHERE cat_name=:cat_name", array("cat_name"=>"$cat"));
        if(isset($sql) && !empty($sql)){
            echo 'exists'; exit;
        }else{
            $sql = $DB->query("INSERT INTO tbl_category(cat_name,cat_img) VALUES(:cat_name,:image)", array("cat_name"=>"$cat","image"=>"$file_name"));//Parameters order free

            if(isset($sql)){
                echo 'true';exit;
            }else{
               echo 'Data not Submitted'; exit;
            }
        }

    }

    if(isset($_POST['update'])){
       
        if(!empty($_POST['old-image'])  && empty($_FILES['new-image']['name'])){
            $image = $_POST['old-image'];
        }else if(!empty($_POST['old-image']) && !empty($_FILES['new-image']['name'])){
            $errors= array();
            /* get details of the uploaded file */
            $file_name = $_FILES['new-image']['name'];
            $file_size =$_FILES['new-image']['size'];
            $file_tmp =$_FILES['new-image']['tmp_name'];
            $file_type=$_FILES['new-image']['type'];
            $file_ext=explode('.',$file_name);
            $file_ext=strtolower(end($file_ext));
            $extensions= array("jpeg","jpg","png","svg");
            if(in_array($file_ext,$extensions)=== false){
                $errors[]='<div class="alert alert-danger"> extension not allowed, please choose a JPEG or PNG file.</div>';
            }
            if($file_size > 2097152){
                $errors[]='<div class="alert alert-danger">File size must be exactely 2 MB</div>';
            }
            /* directory in which the uploaded file will be moved */
            if(empty($errors)==true){
                $file_name=time().str_replace(array(' ','_'),'',$file_name);
                move_uploaded_file($file_tmp,"../../images/cat-images/".$file_name);
                // delete old image
                if(file_exists('../../images/cat-images/'.$_POST['old-image'])){
                    unlink('../../images/cat-images/'.$_POST['old-image']);
                }
            }else{
                $error = implode(',',$errors);
                echo $error; exit;
            }
            $image = $file_name;

        }else if(empty($_POST['old-image']) && !empty($_FILES['new-image']['name'])){
            $errors= array();
            /* get details of the uploaded file */
            $file_name = $_FILES['new-image']['name'];
            $file_size =$_FILES['new-image']['size'];
            $file_tmp =$_FILES['new-image']['tmp_name'];
            $file_type=$_FILES['new-image']['type'];
            $file_ext=strtolower(end(explode('.',$file_name)));
            $extensions= array("jpeg","jpg","png");
            if(in_array($file_ext,$extensions)=== false){
                $errors[]="extension not allowed, please choose a JPEG or PNG file.";
            }
            if($file_size > 2097152){
                $errors[]='File size must be excately 2 MB';
            }
            /* directory in which the uploaded file will be moved */
            if(empty($errors)==true){
                $file_name=time().str_replace(array(' ','_'),'',$file_name);
                move_uploaded_file($file_tmp,"../../images/cat-images/".$file_name);
            }else{
                $error = implode(',',$errors);
                echo $error; exit;
            }
            $image = $file_name;
        }else if(empty($_POST['old-image']) && empty($_FILES['new-image']['name'])){
            $image = '';
        }

        $id = $_POST['cat_id'];
        $cat = $_POST['catname'];

        $sql = $DB->query("UPDATE tbl_category SET cat_name = :cat_name,cat_img=:image WHERE cid =:id", array("cat_name"=>"$cat","image"=>"$image","id"=>"$id"));
            if(isset($sql)){
                echo 'true'; exit;
            }else{
                echo 'Data not Modified'; exit;
            }
        
    }

    if(isset($_POST['deleteCat'])){
        $cat_id = $_POST['deleteCat'];
        $check = $DB->single('SELECT count(cat_id) FROM tbl_subcategory WHERE cat_id=:cat_id',array('cat_id'=>$cat_id));
        $check2 = $DB->single('SELECT count(aid) FROM ads WHERE cat_id=:cat_id',array('cat_id'=>$cat_id));
        
        if($check == '0' && $check2 == '0'){
            $sql1 = $DB->query("DELETE FROM tbl_category WHERE cid = :id", array("id"=>"$cat_id"));
            if($sql1 > 0){
                echo "true"; exit;
            }
        }else{
            echo 'You do not delete this category'; exit;
        }
       
    }
?>