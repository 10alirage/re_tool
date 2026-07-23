<?php
include 'config.php';
//function for validate input
// function test_input($data) {
//     $data = trim($data);
//     $data = stripslashes($data);
//     $data = htmlspecialchars($data);
//     return $data; 
// }


if(isset($_POST['valLocation'])){
	$val =  test_input($_POST['valLocation']);
	$states = $DB->query('SELECT * FROM tbl_state WHERE state_name LIKE :val',array('val'=>"{$val}%"));

	$cities = $DB->query('SELECT tbl_city.city_id,tbl_city.city_name,tbl_city.state_id,tbl_state.state_name FROM tbl_city LEFT JOIN tbl_state ON tbl_city.state_id=tbl_state.state_id WHERE city_name LIKE :val',array('val'=>"{$val}%"));
	$output = '';
	if(!empty($states)){
		foreach($states as $s){
			$output .= '<li data-state='.$s['state_id'].'><span>'.$s['state_name'].'</span></li>';
		}
	}
	if(!empty($cities)){
		foreach($cities as $c){
			$output .= '<li data-state='.$c['state_id'].' data-city='.$c['city_id'].'><span>'.$c['city_name'].'</span>, <small>'.$c['state_name'].'</small></li>';
		}
	}
	echo $output; exit;
}

if(isset($_POST['valSearch'])){
	$val =  test_input($_POST['valSearch']);
	$category = $DB->query('SELECT * FROM tbl_category WHERE cat_name LIKE :val',array('val'=>"{$val}%"));

	$subcategory = $DB->query('SELECT tbl_subcategory.sid,tbl_subcategory.subcat_name,tbl_subcategory.cat_id,tbl_category.cat_name FROM tbl_subcategory LEFT JOIN tbl_category ON tbl_subcategory.cat_id=tbl_category.cid WHERE subcat_name LIKE :val',array('val'=>"%{$val}%"));
	$title = $DB->query('SELECT ads_title FROM ads WHERE ads_title LIKE :val GROUP BY ads_title',array('val'=>"{$val}%"));
	// print_r($category);
	// print_r($subcategory);
	$output = '';
	if(!empty($category)){
		foreach($category as $c){
			$output .= '<li data-cat="'.$c['cid'].'"><span>'.$c['cat_name'].'</span></li>';
		}
	}
	if(!empty($subcategory)){
		foreach($subcategory as $s){
			$output .= '<li data-cat="'.$s['cat_id'].'" data-subcat="'.$s['sid'].'"><span>'.$s['subcat_name'].'</span>, <small>'.$s['cat_name'].'</small></li>';
		}
	}
	if(!empty($title)){
		foreach($title as $t){
			$output .= '<li><span>'.$t['ads_title'].'</span></li>';
		}
	}
	echo $output; exit;
}


// if(isset($_POST['sTitle'])){

// 	$search = test_input($_POST['sTitle']);
// 	$location = test_input($_POST['sLocation']);

// 	if($location == ''){

// 		$result = $DB->query('SELECT * FROM ads WHERE ads_title LIKE :search',array('search'=>"%$search%"));

// 	}else{
// 		$result = $DB->query('SELECT * FROM ads WHERE ads_title LIKE :search',array('search'=>"%$search%"));
// 	}

// 	print_r($result); exit;
// }
