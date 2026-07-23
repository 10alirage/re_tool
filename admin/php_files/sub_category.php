<?php
    include('../config.php');

    if(isset($_POST['create'])){
        // print_r($_POST); exit;
        $cat = $_POST['cat'];
        $name = $_POST['subcat'];
        if(isset($_POST['fields'])){
            $fields = implode(',',$_POST['fields']);
        }else{
            $fields = '';
        }
        

        $sql = $DB->query("SELECT * FROM tbl_subcategory WHERE subcat_name IN (:subcat_name) and cat_id IN (:id) ", array("subcat_name"=>"$name","id"=>"$cat"));
        if(isset($sql) && !empty($sql)){
            echo 'Name Already Exists'; exit;
        }else{
            $sql = $DB->query("INSERT INTO tbl_subcategory(subcat_name,cat_id,cus_fields) VALUES(:subcat_name,:id,:fields)", array("subcat_name"=>"$name","id"=>"$cat","fields"=>$fields));
            if(isset($sql)){
                echo 'true';exit;
            }else{
               echo 'Data not Submitted'; exit;
            }
        }
    }

    if(isset($_POST['update'])){
       
        $id = $_POST['s_id'];
        $cat = $_POST['cat'];
        $subcat = $_POST['subcat'];
        if(isset($_POST['fields'])){
            $fields = implode(',',$_POST['fields']);
        }else{
            $fields = '';
        }

        $sql = $DB->query("UPDATE tbl_subcategory SET subcat_name = :subcat_name,cat_id=:cat_id,cus_fields=:fields WHERE sid =:id", array("subcat_name"=>"$subcat","cat_id"=>"$cat","fields"=>"$fields","id"=>"$id"));
        if(isset($sql)){
            echo 'true'; exit;
        }else{
            echo 'Data not Modified'; exit;
        }
    }

    if(isset($_POST['deleteSubCat'])){
        $subcat_id = $_POST['deleteSubCat'];

            $sql = $DB->query("DELETE FROM tbl_subcategory WHERE sid = :id", array("id"=>"$subcat_id"));
            if($sql > 0){
                echo "true";
            }
    }


    if(isset($_POST['inHeader'])){
        $sql = $DB->query("UPDATE tbl_subcategory SET show_in_header=:status WHERE sid = :id", array("status"=>$_POST['inHeader'],"id"=>$_POST['id']));
            if($sql > 0){
                echo "true";
            }
    }


    if(isset($_POST['inFooter'])){
        $sql = $DB->query("UPDATE tbl_subcategory SET show_in_footer=:status WHERE sid = :id", array("status"=>$_POST['inFooter'],"id"=>$_POST['id']));
            if($sql > 0){
                echo "true";
            }
    }
?>