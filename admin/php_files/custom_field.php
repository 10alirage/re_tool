<?php
include('config.php');

if(isset($_POST['create'])){
        $name = validate($_POST['field_name']);
        $type = validate($_POST['field_type']);
        if($type == ''){
            $type = 'text';
        }
        if(isset($_POST['options'])){
            $options = validate($_POST['options']);
        }else{ $options = ''; }
        $length = validate($_POST['field_length']);
        $default = validate($_POST['field_def_value']);
        if(isset($_POST['field_required']) && $_POST['field_required'] != ''){
            $required = '1';
        }else{
            $required = '0';
        }
        
        $params = array(
            'name'=> $name,
            'type'=> $type,
            'options'=> $options,
            'length'=> $length,
            'default'=> $default,
            'required'=> $required
        );

        $insert = $DB->query('INSERT INTO tbl_custom_fields(cf_name,cf_type,cf_options,cf_length,cf_default,cf_required) VALUES(:name,:type,:options,:length,:default,:required)',$params);
        if($insert == '1'){
            echo 'true'; exit;
        }else{
            echo 'Data Not Submitted'; exit;
        }
    
}

if(isset($_POST['update'])){
   
    $name = validate($_POST['field_name']);
    $type = validate($_POST['field_type']);
    if($type == ''){
        $type = 'text';
    }
    if(isset($_POST['options'])){
        $options = validate($_POST['options']);
    }else{ $options = ''; }
    $length = validate($_POST['field_length']);
    $default = validate($_POST['field_def_value']);
    if(isset($_POST['field_required'])){
        $required = '1';
    }else{
        $required = '0';
    }
    
    $id = validate($_POST['id']);
    $params = array(
        'id'=> $id,
        'name'=> $name,
        'type'=> $type,
        'options'=> $options,
        'length'=> $length,
        'default'=> $default,
        'required'=> $required,
    );

    $update = $DB->query('UPDATE tbl_custom_fields SET cf_name=:name,cf_type=:type,cf_options=:options,cf_length=:length,cf_default=:default,cf_required=:required WHERE cfid=:id',$params);
    if($update == '1'){
        echo 'true'; exit;
    }else{
        echo 'Data Not Modified'; exit;
    }
}


//=====================
//Delete Custom Field
//=====================

if(isset($_POST['deleteCfield'])){
    $cat_id = $_POST['deleteCfield'];
      $check = $DB->single('SELECT count(sid) FROM tbl_subcategory WHERE cus_fields LIKE :cid',array('cid'=>"%$cat_id%"));
    if($check == '0'){
        $sql = $DB->query("DELETE FROM tbl_custom_fields WHERE cfid =:id", array("id"=>"$cat_id"));
        if($sql > 0){
            echo "true"; exit;
        }
    }else{
        echo "You won't delete this field"; exit; 
    }

}