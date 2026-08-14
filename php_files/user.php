<?php
if(!session_id()){ session_start(); }
include 'config.php';

//function for validate input
// function test_input($data) {
//     $data = trim($data);
//     $data = stripslashes($data);
//     $data = htmlspecialchars($data);
//     // $data = preg_replace('/[^A-Za-z0-9\-]/', '', $data);
//     return $data;
// }

if(isset($_POST['Ulogin'])){
    if(!isset($_POST['Uname']) || empty($_POST['Uname'])){
        $errors = json_encode(array('error'=>'User Email is Empty.'));
        die($errors);
    }elseif(!isset($_POST['Upass']) || empty($_POST['Upass'])){
        $errors = json_encode(array('error'=>'Password is Empty.'));
        die($errors);
    }else{
        $useremail = test_input($_POST['Uname']);
        $userpass = md5(test_input($_POST['Upass']));

        $params = array('name'=>$useremail,'pass'=>$userpass);
        $result = $DB->query("SELECT * FROM tbl_ui_login WHERE email=:name AND pass=:pass AND status=1",$params);
        if(isset($result) && !empty($result)){
            $row = $result[0];
            if(isset($row['is_verified']) && $row['is_verified'] != 1){
                $errors = json_encode(array('error'=>'Account-kaaga waa Pending Verification. Admin-ku weli ma ansixin aqoonsigaaga ardaynimo (Student ID: '.($row['student_id'] ? $row['student_id'] : 'N/A').').'));
                die($errors);
            }
            $_SESSION['uid'] = $row['id'];
            $_SESSION['username'] = $row['uname'];
            $_SESSION['uemail'] = $row['email'];
            $_SESSION['student_id'] = isset($row['student_id']) ? $row['student_id'] : '';
            $_SESSION['is_verified'] = isset($row['is_verified']) ? $row['is_verified'] : 0;
            $_SESSION['state'] = $row['state_id'];
            $_SESSION['city'] = $row['city_id'];
            
            session_regenerate_id(true);
            $success = json_encode(array('success'=>'Success!'));
            echo $success; exit;

        }else{
            $errors = json_encode(array('error'=>'User Email and Password are Not Matched.'));
            die($errors);
        }
    }
}


if(isset($_POST['getCity']) && !empty($_POST['getCity'])){
    $id = test_input($_POST['getCity']);
    $cities = $DB->query("SELECT * FROM tbl_city WHERE state_id=:id",array('id'=>$id));
    $output = '';
    if(isset($cities) && !empty($cities)){
        foreach($cities as $c){
            $output .= '<option value="'.$c['city_id'].'">'.$c['city_name'].'</option>';
        }
    }else{
        $output .= '<option value="">No Cities Found</option>';
    }
    echo $output; exit;
}




if(isset($_POST['register'])){
    if(!isset($_POST['user-name']) || empty($_POST['user-name'])){
        $errors = json_encode(array('error'=>'Full Name is Empty.'));
        die($errors);
    }elseif(!isset($_POST['student_id']) || empty($_POST['student_id'])){
        $errors = json_encode(array('error'=>'Student ID is Empty.'));
        die($errors);
    }elseif(!isset($_POST['user-pass']) || empty($_POST['user-pass'])){
        $errors = json_encode(array('error'=>'Password is Empty.'));
        die($errors);
    }elseif(!isset($_POST['user-phone']) || empty($_POST['user-phone'])){
        $errors = json_encode(array('error'=>'Phone Number is Empty.'));
        die($errors);
    }elseif(!isset($_POST['user-email']) || empty($_POST['user-email'])){
        $errors = json_encode(array('error'=>'Email Address is Empty.'));
        die($errors);
    }elseif(!isset($_POST['rstate']) || empty($_POST['rstate'])){
        $errors = json_encode(array('error'=>'Select State.'));
        die($errors);
    }elseif(!isset($_POST['rcity']) || empty($_POST['rcity'])){
        $errors = json_encode(array('error'=>'Select City.'));
        die($errors);
    }else{
        $name = test_input($_POST['user-name']);
        $student_id = test_input($_POST['student_id']);
        $pass = md5(test_input($_POST['user-pass']));
        $phone = test_input($_POST['user-phone']);
        $email = test_input($_POST['user-email']);
        $state = test_input($_POST['rstate']);
        $city = test_input($_POST['rcity']);
        $join_date = test_input(date('Y-m-d H:i:s'));

        $check_email = $DB->query('SELECT id FROM tbl_ui_login WHERE email=:email',array('email'=>$email));
        if(isset($check_email) && !empty($check_email)){
            $errors = json_encode(array('error'=>'Email Address Already Exists.'));
            die($errors);
        }

        $check_sid = $DB->query('SELECT id FROM tbl_ui_login WHERE student_id=:sid',array('sid'=>$student_id));
        if(isset($check_sid) && !empty($check_sid)){
            $errors = json_encode(array('error'=>'Student ID Already Registered.'));
            die($errors);
        }

        $params = array('name'=>$name,'student_id'=>$student_id,'pass'=>$pass,'phone'=>$phone,'email'=>$email,'state'=>$state,'city'=>$city,'join_date'=>$join_date);
        $result = $DB->query("INSERT INTO tbl_ui_login(uname,student_id,pass,phone,email,state_id,city_id,join_date,is_verified) VALUES(:name,:student_id,:pass,:phone,:email,:state,:city,:join_date,0)",$params);
        if(isset($result) && !empty($result)){
            $new_id = $DB->lastInsertId();
            $_SESSION['uid'] = $new_id;
            $_SESSION['username'] = $name;
            $_SESSION['uemail'] = $email;
            $_SESSION['student_id'] = $student_id;
            $_SESSION['is_verified'] = 0;
            $_SESSION['state'] = $state;
            $_SESSION['city'] = $city;

            $success = json_encode(array('success'=>'Registered Successfully! Verification is Pending Admin Approval.'));
            echo $success; exit;

        }else{
            $errors = json_encode(array('error'=>'Registration Failed. Please try again.'));
            die($errors);
        }
    }
}

if(isset($_FILES['userImg'])){
    // print_r($_FILES); exit;
    if(!empty($_POST['old-image'])  && empty($_FILES['userImg']['name'])){
        $image = $_POST['old-image'];

    }else if(!empty($_POST['old-image']) && !empty($_FILES['userImg']['name'])){
        $errors= array();
         /* get details of the uploaded file */
        $file_name = $_FILES['userImg']['name'];
        $file_size =$_FILES['userImg']['size'];
        $file_tmp =$_FILES['userImg']['tmp_name'];
        $file_type=$_FILES['userImg']['type'];
        $file_name = str_replace(array(',',' '),'',$file_name);
        $file_ext=explode('.',$file_name);
        $file_ext=strtolower(end($file_ext));
        $extensions= array("jpeg","jpg","png");
        if(in_array($file_ext,$extensions)=== false){
            $errors[]="extension not allowed, please choose a JPEG or PNG file.";
        }
        if($file_size > 2097152){
            $errors[]='File size must be excately 2 MB';
        }
        if(file_exists('../upload/user-images/'.$_POST['old-image'])){
            unlink('../upload/user-images/'.$_POST['old-image']);
        }

        if(empty($errors)==true){
            $file_name = test_input(str_replace(',','',$file_name));
            $file_name = time().'-'.$file_name;
            move_uploaded_file($file_tmp,"../upload/user-images/".$file_name);
        }

        $image = $file_name;

    }else if(empty($_POST['old-image']) && !empty($_FILES['userImg']['name'])){
        $errors= array();
         /* get details of the uploaded file */
        $file_name = $_FILES['userImg']['name'];
        $file_size =$_FILES['userImg']['size'];
        $file_tmp =$_FILES['userImg']['tmp_name'];
        $file_type=$_FILES['userImg']['type'];
        $file_name = str_replace(array(',',' '),'',$file_name);
        $file_ext=explode('.',$file_name);
        $file_ext=strtolower(end($file_ext));
        $extensions= array("jpeg","jpg","png");
        if(in_array($file_ext,$extensions)=== false){
            $errors[]="extension not allowed, please choose a JPEG or PNG file.";
        }
        if($file_size > 2097152){
            $errors[]='File size must be excately 2 MB';
        }

        if(empty($errors)==true){
            $file_name = test_input(str_replace(',','',$file_name));
            $file_name = time().'-'.$file_name;
            move_uploaded_file($file_tmp,"../upload/user-images/".$file_name);
        }

        $image = $file_name;
    }else if(empty($_POST['old-image']) && empty($_FILES['userImg']['name'])){
        $image = ' ';
    }
    if(empty($errors)==true){

        // if(!session_id()){ session_start(); }
        $update = $DB->query('UPDATE tbl_ui_login SET profile_img=:image WHERE id=:id',array('id'=>$_SESSION['uid'],'image'=>$image));
        if($update == TRUE){
            echo 'true'; exit;
        }

    }else{
        $error = implode(',',$errors);
        $error_img = json_encode(array('error'=>$error));
        die($error_img);
    }
}

if(isset($_POST['myNostatus'])){
    $status = $_POST['myNostatus'];
    // if(!session_id()){ session_start(); }
    $update = $DB->query('UPDATE tbl_ui_login SET show_phone=:status WHERE id=:id',array('id'=>$_SESSION['uid'],'status'=>$status));
    if($update == TRUE){
        echo 'true'; exit;
    }
}

if(isset($_POST['profileUpdate'])){
    // print_r($_POST); exit;
    // if(!session_id()){ session_start(); }

        $id = test_input($_SESSION['uid']);
        $name = test_input($_POST['u_name']);
        $about = test_input($_POST['u_about']);
        $phone = test_input($_POST['u_phone']);
        $state = test_input($_POST['u_state']);
        $city = test_input($_POST['u_city']);   

        $params = array(
            'id' => $id,
            'name' => $name,
            'about' => $about,
            'phone' => $phone,
            'state' => $state,
            'city' => $city,
        );

        $update = $DB->query('UPDATE tbl_ui_login SET uname=:name,aboutme=:about,phone=:phone,state_id=:state,city_id=:city WHERE id=:id',$params);
        if($update == TRUE){
            echo 'true'; exit;
        }
}

if(isset($_POST['newpass'])){
    // echo '1';
    if(!isset($_POST['currpass']) || empty($_POST['currpass'])){
        die('cur_empty');
    }elseif(!isset($_POST['newpass']) || empty($_POST['newpass'])){
        die('new_empty');
    }elseif(!isset($_POST['conpass']) || empty($_POST['conpass'])){
        die('con_empty');
    }elseif($_POST['conpass'] !== $_POST['newpass']){
        die('not_matched');
    }else{
        $params = array(
            'currpass' => md5(test_input($_POST['currpass'])),
            'newpass' => md5(test_input($_POST['newpass']))
        );

        $update = $DB->query('UPDATE tbl_ui_login SET pass=:newpass WHERE pass=:currpass',$params);
        // print_r($update); exit;
        if($update){
            echo 'true'; exit;
        }else{
            die('false');
        }
    }
}


if(isset($_POST['followUser'])){
    $user = test_input($_POST['followUser']);

    // if(!session_id()){ session_start(); }
    $id = $_SESSION['uid'];

    $insert = $DB->query('INSERT INTO tbl_follower(user_id,follower) VALUES(:user,:id)',array('user'=>$user,'id'=>$id));
    $insert1 = $DB->query('INSERT INTO tbl_following(user_id,following) VALUES(:id,:user)',array('user'=>$user,'id'=>$id));

    if(($insert && $insert1) == TRUE){
        echo $insert; exit;
    }
}

if(isset($_POST['unfollowUser'])){
    $user = test_input($_POST['unfollowUser']);
    // echo $user;
    // if(!session_id()){ session_start(); }
    $id = $_SESSION['uid'];
    // echo $id; exit;

    $delete = $DB->query('DELETE FROM tbl_follower WHERE user_id=:user AND follower=:id',array('user'=>$user,'id'=>$id));
    $delete1 = $DB->query('DELETE FROM tbl_following WHERE user_id=:id AND following=:user',array('id'=>$id,'user'=>$user));

    if(($delete && $delete1) == TRUE){
        echo $delete; exit;
    }
}


if(isset($_POST['messageToUser'])){
    if(!isset($_POST['messageToUser']) && empty($_POST['messageToUser'])){
        die('message_empty');
    }else{
        $params = array(
            'post_id' => test_input($_POST['post_id']),
            'user_id' => test_input($_POST['user_id']),
            'message' => test_input($_POST['messageToUser']),
            'm_date' => date('Y-m-d')
        );

        // Prefer new conversation-based storage. Try to create/find conversation with post owner and insert message.
        $poster = $DB->row('SELECT users FROM ads WHERE aid=:aid', ['aid'=>$params['post_id']]);
        $recipient = $poster ? intval($poster['users']) : 0;
        $sender = isset($_SESSION['uid']) ? intval($_SESSION['uid']) : 0;
        if($recipient && $sender && $recipient !== $sender){
            $u1 = min($sender,$recipient); $u2 = max($sender,$recipient);
            $conv = $DB->single('SELECT id FROM tbl_conversations WHERE user1=:u1 AND user2=:u2', ['u1'=>$u1,'u2'=>$u2]);
            if(!$conv){
                $conv = $DB->insert('tbl_conversations',['user1'=>$u1,'user2'=>$u2,'last_message_at'=>date('Y-m-d H:i:s')]);
            }
            $DB->query('INSERT INTO tbl_conversation_messages(conversation_id,sender_id,message) VALUES(:conv,:sender,:msg)', ['conv'=>$conv,'sender'=>$sender,'msg'=>$params['message']]);
            $DB->query('UPDATE tbl_conversations SET last_message_at=NOW() WHERE id=:id', ['id'=>$conv]);
            echo 1; exit;
        }

        // Fallback to legacy table if conversation cannot be created
        $insert = $DB->query('INSERT INTO tbl_messages(post_id,user_id,message,m_date) VALUES(:post_id,:user_id,:message,:m_date)',$params);
        echo $insert; exit;
    }
}


if(isset($_POST['deactivate'])){
    $uid = $_SESSION['uid'];

    $update = $DB->query('UPDATE tbl_ui_login SET status=0 WHERE id=:uid',array('uid'=>$uid));
    if($update){
        echo 'true'; exit;
    }
}


