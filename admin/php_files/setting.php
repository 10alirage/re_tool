<?php
    include('config.php');
        if(isset($_POST['approve_id'])){
            $id = $_POST['approve_id'];
            $sql = $DB->query('UPDATE ads SET approve=:approve WHERE aid=:id',array('id'=>$id,'approve'=>1));
            if($sql == '1'){
                echo 'true'; exit;
            }

        }elseif(isset($_POST['hide_id'])){
            $id = $_POST['hide_id'];
            $status = $_POST['status'];
            $sql = $DB->query('UPDATE ads SET hide_by_admin=:status WHERE aid=:id',array('id'=>$id,'status'=>$status));
            if($sql == '1'){
                echo 'true'; exit;
            }
        }else{
            // upload logo
            if(!empty($_POST['old-logo'])  && empty($_FILES['logo']['name'])){
                $image = $_POST['old-logo'];

            }else if(!empty($_POST['old-logo']) && !empty($_FILES['logo']['name'])){
                $errors= array();
                /* get details of the uploaded file */
                $file_name = $_FILES['logo']['name'];
                $file_size =$_FILES['logo']['size'];
                $file_tmp =$_FILES['logo']['tmp_name'];
                $file_type=$_FILES['logo']['type'];
                $file_ext=explode('.',$file_name);
                $file_ext=strtolower(end($file_ext));
                $extensions= array("jpeg","jpg","png");
                if(in_array($file_ext,$extensions)=== false){
                    $errors[]="extension not allowed, please choose a JPEG or PNG file.";
                }
                if($file_size > 2097152){
                    $errors[]='File size must be excately 2 MB';
                }
                /* directory in which the uploaded file will be moved */
                if(empty($errors)==true){
                    $file_name = time().str_replace(array(' ','_'),'',strtolower($file_name));
                    move_uploaded_file($file_tmp,"../../images/site-images/".$file_name);

                    // delete old image
                    if(file_exists('../../images/site-images/'.$_POST['old-logo'])){
                        unlink('../../images/site-images/'.$_POST['old-logo']);
                    }
                }else{
                    $error = implode(',',$errors);
                    echo $error; exit;
                }
                $image = $file_name;

            }else if(empty($_POST['old-logo']) && !empty($_FILES['logo']['name'])){
                $errors= array();
                /* get details of the uploaded file */
                $file_name = $_FILES['logo']['name'];
                $file_size =$_FILES['logo']['size'];
                $file_tmp =$_FILES['logo']['tmp_name'];
                $file_type=$_FILES['logo']['type'];
                $file_ext=explode('.',$file_name);
                $file_ext=strtolower(end($file_ext));
                $extensions= array("jpeg","jpg","png");
                if(in_array($file_ext,$extensions)=== false){
                    $errors[]="extension not allowed, please choose a JPEG or PNG file.";
                }
                if($file_size > 2097152){
                    $errors[]='File size must be excately 2 MB';
                }
                /* directory in which the uploaded file will be moved */
                if(empty($errors)==true){
                    $file_name = time().str_replace(array(' ','_'),'',strtolower($file_name));
                    move_uploaded_file($file_tmp,"../../images/site-images/".$file_name);
                }else{
                    $error = implode(',',$errors);
                    echo $error; exit;
                }
                $image = $file_name;
            }else if(empty($_POST['old-logo']) && empty($_FILES['logo']['name'])){
                $image = '';
            }

            // upload favicon
            if(!empty($_POST['old-icon'])  && empty($_FILES['favicon']['name'])){
                $favicon = $_POST['old-icon'];

            }else if(!empty($_POST['old-icon']) && !empty($_FILES['favicon']['name'])){
                $errors= array();
                /* get details of the uploaded file */
                $file_name = $_FILES['favicon']['name'];
                $file_size =$_FILES['favicon']['size'];
                $file_tmp =$_FILES['favicon']['tmp_name'];
                $file_type=$_FILES['favicon']['type'];
                $file_ext=explode('.',$file_name);
                $file_ext=strtolower(end($file_ext));
                $extensions= array("jpeg","jpg","png");
                if(in_array($file_ext,$extensions)=== false){
                    $errors[]="extension not allowed, please choose a JPEG or PNG file.";
                }
                if($file_size > 2097152){
                    $errors[]='File size must be excately 2 MB';
                }
                /* directory in which the uploaded file will be moved */
                if(empty($errors)==true){
                    $file_name = time().str_replace(array(' ','_'),'',strtolower($file_name));
                    move_uploaded_file($file_tmp,"../../images/site-images/".$file_name);

                    // delete old image
                    if(file_exists('../../images/site-images/'.$_POST['old-icon'])){
                        unlink('../../images/site-images/'.$_POST['old-icon']);
                    }
                }else{
                    $error = implode(',',$errors);
                    echo $error; exit;
                }
                $favicon = $file_name;

            }else if(empty($_POST['old-icon']) && !empty($_FILES['favicon']['name'])){
                $errors= array();
                /* get details of the uploaded file */
                $file_name = $_FILES['favicon']['name'];
                $file_size =$_FILES['favicon']['size'];
                $file_tmp =$_FILES['favicon']['tmp_name'];
                $file_type=$_FILES['favicon']['type'];
                $file_ext=explode('.',$file_name);
                $file_ext=strtolower(end($file_ext));
                $extensions= array("jpeg","jpg","png");
                if(in_array($file_ext,$extensions)=== false){
                    $errors[]="extension not allowed, please choose a JPEG or PNG file.";
                }
                if($file_size > 2097152){
                    $errors[]='File size must be excately 2 MB';
                }
                /* directory in which the uploaded file will be moved */
                if(empty($errors)==true){
                    $file_name = time().str_replace(array(' ','_'),'',strtolower($file_name));
                    move_uploaded_file($file_tmp,"../../images/site-images/".$file_name);
                }else{
                    $error = implode(',',$errors);
                    echo $error; exit;
                }
                $favicon = $file_name;
            }else if(empty($_POST['old-icon']) && empty($_FILES['favicon']['name'])){
                $favicon = '';
            }
            $id = validate($_POST['setting_id']);
            $name = validate($_POST['site_name']);
            $title = validate($_POST['site_title']);
            $desc = validate($_POST['site_desc']);
            $facebook = validate($_POST['facebook']);
            $twitter = validate($_POST['twitter']);
            $instagram = validate($_POST['instagram']);
            $cur_format = validate($_POST['cur_format']);
            $foot_text = validate($_POST['footer_text']);
            $approve_ad = 0;
            if(isset($_POST['approve_ad']) && $_POST['approve_ad'] == 'on'){
                $approve_ad = 1;    
            }
            
            $sql = $DB->query("UPDATE tbl_settings SET site_name=:site_name,site_logo=:logo,favicon=:favicon,site_title=:site_title,site_desc=:site_desc,facebook_url=:facebook,twitter_url=:twitter,instagram_url=:instagram,cur_format=:cur_format,approve_ad=:approve_ad WHERE id=:id ",array("id"=>"$id","site_name"=>"$name","site_title"=>"$title","site_desc"=>"$desc","logo"=>"$image","favicon"=>"$favicon","facebook"=>"$facebook","twitter"=>"$twitter","instagram"=>"$instagram","cur_format"=>"$cur_format","approve_ad"=>$approve_ad));
            if($sql == '1'){
            echo 'true'; exit;
            }else{
            echo'<div class="alert-alert-danger">Data not Submitted</div>'; exit;
            }
        }
?>