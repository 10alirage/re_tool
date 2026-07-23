<?php
    include('config.php');

    if( isset($_POST['create'])){
        
        
        $pack_name = validate($_POST['packname']);
        $pack_price = validate($_POST['packprice']);
        $pack_duration = validate($_POST['packduration']);
        $pack_status = validate($_POST['packstatus']);

        $sql = $DB->query("SELECT * FROM tbl_package WHERE title=:title", array("title"=>"$pack_name"));
        if(isset($sql) && !empty($sql)){
            echo 'exists'; exit;
        }else{
            $sql = $DB->query("INSERT INTO tbl_package(title,price,duration,status) VALUES(:title,:price,:duration,:status)", array("title"=>"$pack_name","price"=>"$pack_price","duration"=>"$pack_duration","status"=>"$pack_status"));//Parameters order free
            if(isset($sql)){
                echo 'true';exit;
            }else{
               echo 'Error in Data Submition'; exit;
            }
        }

    }

    if(isset($_POST['update'])){

        $id = validate($_POST['id']);
        $pack_name = validate($_POST['packname']);
        $pack_price = validate($_POST['packprice']);
        $pack_duration = validate($_POST['packduration']);
        $pack_status = validate($_POST['packstatus']);

        $sql = $DB->query("SELECT * FROM tbl_package WHERE title=:title AND NOT id=:id", array("title"=>"$pack_name","id"=>"$id"));
        if(isset($sql) && !empty($sql)){
            echo 'exists'; exit;
        }else{
            $update = $DB->query("UPDATE tbl_package SET title = :title,price=:price,duration=:duration,status=:status WHERE id =:id", array("title"=>"$pack_name","price"=>"$pack_price","duration"=>"$pack_duration","status"=>"$pack_status","id"=>"$id"));
            if(isset($update)){
                echo 'true'; exit;
            }else{
                echo 'Data not Modified'; exit;
            }
        }

        
        
    }

    if(isset($_POST['deletePack'])){
        $id = validate($_POST['deletePack']);
        // $check = $DB->single('SELECT count(cat_id) FROM tbl_subcategory WHERE cat_id=:cat_id',array('cat_id'=>$cat_id));
        // $check2 = $DB->single('SELECT count(aid) FROM ads WHERE cat_id=:cat_id',array('cat_id'=>$cat_id));
        
        // if($check == '0' && $check2 == '0'){
            $sql1 = $DB->query("DELETE FROM tbl_package WHERE id = :id", array("id"=>"$id"));
            if($sql1 > 0){
                echo "true"; exit;
            }
        // }else{
            // echo 'You do not delete this category'; exit;
        // }
       
    }
?>