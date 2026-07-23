<?php
    include('../config.php');

    if( isset($_POST['create']) ){
        
        $state = validate($_POST['state']);

        $sql = $DB->query("SELECT * FROM tbl_state WHERE state_name=:state_name", array("state_name"=>"$state"));
        if(isset($sql) && !empty($sql)){
            echo 'State Name [ '.$_POST['state'].' ] Already Exists'; exit;
        }else{
            $sql = $DB->query("INSERT INTO tbl_state(state_name) VALUES(:state_name)", array("state_name"=>"$state"));
            if(isset($sql)){
                echo 'true';exit;
            }else{
                echo 'Data not Submitted'; exit;
            }
        }
    }

    if(isset($_POST['update'])){
      
        $id = validate($_POST['id']);
        $state = validate($_POST['state']);

        $sql = $DB->query("UPDATE tbl_state SET state_name = :state_name WHERE state_id =:id", array("state_name"=>" $state","id"=>"$id"));
        if(isset($sql)){
            echo 'true'; exit;
        }else{
            echo 'Data not Updated'; exit;
        }
    }

    if(isset($_POST['deletestate'])){
        $state_id = validate($_POST['deletestate']);
        $sql = $DB->query("DELETE FROM tbl_state WHERE state_id = :id", array("id"=>"$state_id"));
        if($sql > 0){
            echo "true";
        }
    }
?>