<?php
if(!session_id()){ session_start(); }
include 'config.php';


if(isset($_POST['postSubmit'])){

    $uid = $_SESSION['uid'];
    $user_ver = $DB->single('SELECT is_verified FROM tbl_ui_login WHERE id=:uid', ['uid' => $uid]);
    if($user_ver != '1'){
        die('Account-kaaga waa Pending Verification. Admin-ku weli ma ansixin aqoonsigaaga ardaynimo. Ma dhajin kartid post cusub.');
    }

    $sub_count = $DB->single("SELECT COUNT(*) FROM tbl_subscriptions WHERE user_id = :uid AND status = 'active' AND expiry_date >= NOW()", ['uid' => $uid]);
    if(intval($sub_count) == 0){
        die('Rukumashadaada sanadlaha ah waa dhacday ama ma shaqaynayso. Fadlan bixi khidmadda sanadlaha ah ($2.00) si aad post cusub u samayso.');
    }

    if(!isset($_POST['cat']) || empty($_POST['cat'])){
        die('Select Category');
    }elseif(!isset($_POST['subcat']) || empty($_POST['subcat'])){
        die('Select Sub-Category');
    }elseif(!isset($_POST['title']) || empty($_POST['title'])){
        die('Title is Empty');
    }elseif(!isset($_POST['price']) || empty($_POST['price'])){
        die('Price is Empty');
    }elseif(!isset($_POST['state']) || empty($_POST['state'])){
        die('State is Empty');
    }elseif(!isset($_POST['city']) || empty($_POST['city'])){
        die('City is Empty');
    }else{
        
        
        $uid = $_SESSION['uid'];

        $ads_img = test_input($_POST['ad_images']);
        $featured = array_filter(explode(',',$ads_img));
        $featured_img = $featured[0];

        if(isset($_POST['brand']) && !empty($_POST['brand'])){
            $brand = test_input($_POST['brand']);
        }else{
            $brand = NULL;
        }

        $cat = test_input($_POST['cat']);
        $sub_cat = test_input($_POST['subcat']);
        $title = test_input($_POST['title']);
        $desc = test_input($_POST['desc']);
        $price = test_input($_POST['price']);
        $ad_img = test_input($ads_img);
        $user = test_input($uid);
        $date = date('Y-m-d');
        $f_img = test_input($featured_img);
        $custom = test_input($_POST['customInfo']);
        $state = test_input($_POST['state']);
        $city = test_input($_POST['city']);

        $approve_by_admin = $DB->column('SELECT approve_ad FROM tbl_settings');
        if($approve_by_admin[0] == '1'){
            $approve = '0';
        }else{
            $approve = '1';
        }

        $params = array('title'=>$title,'img'=>$ad_img,'f_img'=>$f_img,'des'=>$desc,'price'=>$price,'post_date'=>$date,'cat'=>$cat,'sub_cat'=>$sub_cat,'brand'=>$brand,'custom'=>$custom,'post_user'=>$user,'state'=>$state,'city'=>$city,'approve'=>$approve);
        
        $insert = $DB->query('INSERT INTO ads(ads_title,ads_img,featured_img,description,price,ads_date,cat_id,subcat_id,brand_id,custom_info,users,ad_state,ad_city,approve) VALUES(:title,:img,:f_img,:des,:price,:post_date,:cat,:sub_cat,:brand,:custom,:post_user,:state,:city,:approve)',$params);
        if($insert == TRUE){
            echo 'success'; exit;
        }
    }
}




if(isset($_POST['Pfav'])){
    $fav =  $_POST['Pfav'];
    $id =  $_POST['Pid'];

    // if(!session_id()){ session_start(); }
    $uid = $_SESSION['uid'];

    $result = $DB->single('SELECT fav FROM tbl_ui_login WHERE id=:uid',array('uid'=>$uid));
    $post_fav = '';
    if($result == ''){
        $post_fav = $id.',';
    }else{
        $res = array_filter(explode(',',$result));
        if(in_array($id,$res)){
            for($i=0;$i<count($res);$i++){
                if($res[$i] == $id){
                    unset($res[$i]);
                }
            }
            if(empty($res)){
                $post_fav = '';
            }else{
                $post_fav = implode(',',$res).',';
            }
        }else{
            $post_fav = $result.$id.',';
        }
    }
    $update = $DB->query('UPDATE tbl_ui_login SET fav=:fav WHERE id=:id',array('fav'=>$post_fav,'id'=>$uid));
    if($update == TRUE){
        echo 'success'; exit;
    }
}

if(isset($_POST['postUpdate'])){
    if(!isset($_POST['cat']) || empty($_POST['cat'])){
        die('Select Category');
    }elseif(!isset($_POST['subcat']) || empty($_POST['subcat'])){
        die('Select Sub-Category');
    }elseif(!isset($_POST['title']) || empty($_POST['title'])){
        die('Title is Empty');
    }elseif(!isset($_POST['price']) || empty($_POST['price'])){
        die('Price is Empty');
    }elseif(!isset($_POST['state']) || empty($_POST['state'])){
        die('Select State');
    }elseif(!isset($_POST['city']) || empty($_POST['city'])){
        die('Select City');
    }else{

        $ads_img = test_input($_POST['ad_images']);
        $featured = array_filter(explode(',',$ads_img));
        $featured_img = $featured[0];

        if(isset($_POST['brand']) && !empty($_POST['brand'])){
            $brand = test_input($_POST['brand']);
        }else{
            $brand = NULL;
        }

        $id = test_input($_POST['id']);
        $cat = test_input($_POST['cat']);
        $sub_cat = test_input($_POST['subcat']);
        $title = test_input($_POST['title']);
        $desc = test_input($_POST['desc']);
        $price = test_input($_POST['price']);
        $ad_img = test_input($ads_img);
        $f_img = test_input($featured_img);
        $custom = test_input($_POST['customInfo']);
        $state = test_input($_POST['state']);
        $city = test_input($_POST['city']);
       


        $params = array('id'=>$id,'title'=>$title,'des'=>$desc,'price'=>$price,'cat'=>$cat,'sub_cat'=>$sub_cat,'brand'=>$brand,'ads_img'=>$ad_img,'featured_img'=>$f_img,'custom'=>$custom,'state'=>$state,'city'=>$city);
        
        $update = $DB->query('UPDATE ads SET ads_title=:title,description=:des,price=:price,cat_id=:cat,subcat_id=:sub_cat,brand_id=:brand,ads_img=:ads_img,featured_img=:featured_img,custom_info=:custom,ad_state=:state,ad_city=:city WHERE aid=:id',$params);
        if($update == TRUE){
            echo 'success'; exit;
        }
    }
}

if(isset($_POST['previewId'])){
    $id = $_POST['previewId'];
    $result = $DB->query('SELECT ads.ads_title,ads.price,ads.description,ads.ads_img,tbl_category.cat_name,tbl_subcategory.subcat_name FROM ads LEFT JOIN tbl_category ON tbl_category.cid=ads.cat_id LEFT JOIN tbl_subcategory ON tbl_subcategory.sid=ads.subcat_id WHERE ads.aid=:id',array('id'=>$id));
    if(isset($result) && !empty($result)){ ?>
        <table class="table table-bordered">
        <?php foreach($result as $res){ ?>
            <tr>
                <td><b>Title</b></td>
                <td><?php echo $res['ads_title']; ?></td>
            </tr>
            <tr>
                <td><b>Category</b></td>
                <td><?php echo $res['cat_name']; ?></td>
            </tr>
            <tr>
                <td><b>Sub-Category</b></td>
                <td><?php echo $res['subcat_name']; ?></td>
            </tr>
            <tr>
                <td><b>Description</b></td>
                <td><?php echo $res['description']; ?></td>
            </tr>
            <tr>
                <td><b>Price</b></td>
                <td><?php echo $res['price']; ?></td>
            </tr>
            <tr>
                <td><b>Images</b></td>
                <td>
                    <?php $images = array_filter(explode(',',$res['ads_img']));
                    for($i=0;$i<count($images);$i++){ ?>
                        <img src="post-images/<?php echo $images[$i]; ?>" alt="" width="24%"/>
                    <?php }
                    ?>
                </td>
            </tr>
       <?php } ?>
        </table>
    <?php }
}

if(isset($_POST['deactivateId'])) {
    $id = $_POST['deactivateId'];
    $status = $_POST['status'];
    if($status == '1'){
        $date = NULL;
    }else{
        $date = date('Y-m-d');
    }
    $result = $DB->query('UPDATE ads SET ads_status=:status,deactive_date=:d_date WHERE aid=:id',array('id'=>$id,'status'=>$status,'d_date'=>$date));
    if($result == TRUE){
        
        $select = $DB->query('SELECT ads.ads_title,ads.cat_id,tbl_category.cat_name FROM ads LEFT JOIN tbl_category ON tbl_category.cid=ads.cat_id');
            if(isset($select) && !empty($select)){
                $json_data = json_encode($select);
                $file_name = "ad_title.json";
                file_put_contents("../json/{$file_name}", $json_data);
            }

        echo 'success!'; exit;
        
    }
}

if(isset($_POST['postCat'])){
    $scat = $_POST['postCat'];

    $psql = "SELECT * FROM tbl_subcategory WHERE cat_id='{$scat}'";
    $presult = $DB->query($psql);

    $str = "<option selected disabled>Select</option>";
//echo "<option>Select Subcat</option>";
    foreach($presult as $prow){
        $subcat = $prow['subcat_name'];
        $subcatid = $prow['sid'];
        $fields = $prow['cus_fields'];
        $str .= '<option value="'.$subcatid.'" data-fields="'.$fields.'">'.$subcat.'</option>';
    }

    echo $str; 
}


    if(isset($_POST['getBrands'])){
        $cat = $_POST['getBrands'];
        // echo $cat; exit;
        $psql = "SELECT * FROM tbl_brand WHERE bcat='{$cat}'";
        $presult = $DB->query($psql);
        if(!empty($presult)){
            $str = "<option selected disabled>Select</option>";
            foreach($presult as $prow){
                $name = $prow['bname'];
                $id = $prow['bid'];
                $str .= '<option value="'.$id.'">'.$name.'</option>';
            }
        }else{
            $str = '';
        }
        echo $str;  exit;
    }


if(isset($_POST['catField'])){
    $field = $_POST['catField'];
    $fields = array_filter(explode(',',$field));
    $psql = "SELECT * FROM tbl_custom_fields WHERE cfid IN(:name1)";
    $presult = $DB->query($psql,array('name1'=>$fields));
    // print_r($presult); exit;
    foreach($presult as $row){ ?>
        <div class="form-group">
            <label for=""><?php echo $row['cf_name'] ?></label>
            <?php if($row['cf_type'] == 'select'){ ?>
                <select name="<?php echo $row['cfid']; ?>" class="form-control" <?php echo $row['cf_required'] == '1' ? 'required' : ''; ?> >
                <?php  $options = array_filter(explode(',',$row['cf_options']));
                for($i=0;$i<count($options);$i++){ ?>
                    <option value="<?php echo $options[$i]; ?>"><?php echo $options[$i]; ?></option>
                <?php } ?>
                </select>
            <?php }elseif($row['cf_type'] == 'text'){ ?>
                <input type="text" class="form-control" name="<?php echo $row['cfid']; ?>" <?php echo $row['cf_required'] == '1' ? 'required' : ''; ?> />
            <?php }
            ?>
        </div>
    <?php }

    //print_r($presult);
}
