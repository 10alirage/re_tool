<?php 
// print_r($_FILES); exit;
if($_FILES){
if($_FILES['upload_file']['name'] != ''){

	$file_names = '';

	// $total = count($_FILES['upload_file']['name']);

	// for($i = 0;$i<$total;$i++){

		$filename = $_FILES['upload_file']['name']; // Get the Uploaded file Name.
		$extension = pathinfo($filename,PATHINFO_EXTENSION); //Get the Extension of uploded file.

		$valid_extensions = array("jpg","jpeg","png");

		if(in_array($extension, $valid_extensions)){ // check if upload file is a valid image file.
			$new_name = $_FILES['upload_file']['name'];
			$path = "../post-images/" . $new_name;

			move_uploaded_file($_FILES['upload_file']['tmp_name'], $path);

			$file_names .= $new_name;

		}else{
			echo 'Image Format Not Supported.';
		}
		
	// }
	echo $file_names; exit;
}
}


if($_POST['request'] == 'delete'){
	$fileName = '../post-images/'.$_POST['name'];  
	if(file_exists($fileName)){
		unlink($fileName); 
	}
    
    echo 'true'; exit;
}


// Read files from 
if($_POST['request'] == 'show'){
	$images = array_filter(explode(',',$_POST['images']));



  $file_list = array();

  $target_dir = "../post-images/";
  // Target directory
  $dir = $target_dir;
  if (is_dir($dir)){

    if ($dh = opendir($dir)){

      // Read files
      while (($file = readdir($dh)) !== false){

        if($file != '' && $file != '.' && $file != '..'){
        	if(in_array($file,$images)){
	          // File path
	          $file_path = $target_dir.$file;

	          // Check its not folder
	          if(!is_dir($file_path)){

	             $size = filesize($file_path);

	             $file_list[] = array('name'=>$file,'size'=>$size,'path'=>'post-images/'.$file);

	          }
            }
        }

      }
      closedir($dh);
    }
  }

  echo json_encode($file_list);
  exit;

}


 ?>