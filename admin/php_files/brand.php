<?php
    include('config.php');

    if(isset($_POST['create'])){
        $cat = $_POST['cat'];
        $name = $_POST['brand'];

        $sql = $DB->query("SELECT * FROM tbl_brand WHERE bname IN (:bname) and bcat IN (:bcat) ", array("bname"=>"$name","bcat"=>"$cat"));
            if(isset($sql) && !empty($sql)){
                echo 'exists'; exit;
        }else{
            $sql = $DB->query("INSERT INTO tbl_brand(bname,bcat) VALUES(:bname,:bcat)", array("bname"=>"$name","bcat"=>"$cat"));
                if(isset($sql)){
                echo 'true'; exit;
            }else{
                echo 'Data not Inserted'; exit;
            }
        }
    }

    if(isset($_POST['update'])){
        $id = $_POST['b_id'];
        $cat = $_POST['cat'];
        $name = $_POST['brand'];

        $sql = $DB->query("UPDATE tbl_brand SET bname = :bname,bcat=:bcat WHERE bid =:id",array("bname"=>"$name","bcat"=>"$cat","id"=>"$id"));
        if(isset($sql)){
            echo 'true'; exit;
        }else{
            echo 'Data not Submitted'; exit;
        }
    }

    if(isset($_POST['deletebrand'])){
        $brand_id = $_POST['deletebrand'];
        $sql = $DB->query("DELETE FROM tbl_brand WHERE bid = :id", array("id"=>"$brand_id"));
        if($sql > 0){
            echo "true";
        }
    }
?>