<?php
    include('config.php');

    if(isset($_POST['create'])){
        
        $state = validate($_POST['state']);
        $name = validate($_POST['city']);

        $sql = $DB->query("SELECT * FROM tbl_city WHERE city_name IN (:city_name) and state_id IN (:id) ", array("city_name"=>"$name","id"=>"$state"));
        if(isset($sql) && !empty($sql)){
            echo 'City Name Already Exists'; exit;
        }else{
            $sql = $DB->query("INSERT INTO tbl_city(city_name,state_id) VALUES(:city_name,:id)", array("city_name"=>"$name","id"=>"$state"));
            if(isset($sql)){
                echo 'true'; 
                exit;
            }else{
                echo 'Data not Submitted'; exit;
            }
        }
    }

    if(isset($_POST['update'])){
       
        $id = validate($_POST['id']);
        $state = validate($_POST['state']);
        $name = validate($_POST['city']);

        $sql = $DB->query("UPDATE tbl_city SET city_name =:city_name,state_id=:state_id WHERE city_id  =:id", array("city_name"=>"$name","state_id"=>"$state","id"=>"$id"));
        if(isset($sql)){
            echo 'true'; 
            exit;
        }else{
            echo 'Data not Modified'; exit;
        }
    }

    if(isset($_POST['deletecity'])){
        $city_id = $_POST['deletecity'];
        $sql = $DB->query("DELETE FROM tbl_city WHERE city_id = :id", array("id"=>"$city_id"));
        if($sql > 0){
            echo "true";
            exit;
        }
    }
?>