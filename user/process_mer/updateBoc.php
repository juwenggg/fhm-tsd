<?php
	session_start();
	include("../../connection/connection.php");
	date_default_timezone_set("Asia/Manila");
	/* if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$so = $_POST['sonum'];
		$file=cleanVariable($con,$_FILES['file']['name']);
		$user =  $_POST['user'];
		$target_dir = "../boc_mer_files/";
		$target_file = $target_dir . basename($file);
		$fileType = pathinfo($target_file,PATHINFO_EXTENSION);		*/
//		$sql = "update boc set boc_file	= '$file' WHERE boc_file IS NULL and  so_number = '$so' and boc_user = '$user'";
	//		



	/*	if(mysqli_query($con,$sql)){
			move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
			echo '1';
		}
	
	} */
if (isset($_SESSION['username']) && $_SESSION['department'] == "tsd") {
    $so = cleanVariable($con, $_POST['sonum']);
    $user = cleanVariable($con, $_POST['user']);
    $num_item = $_POST['myCheckboxes'];
    $target_dir = "../boc_mer_files/";
    //var_dump($test);
    $fileCount = count($_FILES['file']['name']);
    for ($i = 0; $i < $fileCount; $i++) {
        $file = cleanVariable($con, $_FILES['file']['name'][$i]);
      //  $timestamp = time();
        $target_file = $target_dir . $timestamp . '_' . basename($file);
        $fileType = pathinfo($target_file, PATHINFO_EXTENSION);

        if ($fileType == "pdf" || $fileType == "xlsx") {
        	//'$timestamp" . '_' . "$file'
            $sql = "UPDATE boc_mer SET mer_boc_file = '$file' WHERE mer_boc_file IS NULL AND so_number = '$so' AND mer_boc_user = '$user'";

            if (mysqli_query($con, $sql)) {
                move_uploaded_file($_FILES["file"]["tmp_name"][$i], $target_file);
                echo '1';
                 //   var_dump($test);
            }
        }
    }
}



/*
if (isset($_SESSION['username']) && $_SESSION['department'] == "tsd") {
    $so = cleanVariable($con, $_POST['sonum']);
    $user = cleanVariable($con, $_POST['user']);
    $num_item = $_POST['myCheckboxes']; //an dito yun item number kuha nalang dito
   // $num_get = (int)$num_item[0];
    $target_dir = "../boc_mer_files/";
    $fileCount = count($_FILES['file']['name']);
    $boc_date_time = date('Y-m-d H:i:s');//sinama ko na time dito para sure
    for ($i = 0; $i < $fileCount && $i < $num_item; $i++) {
        $file = cleanVariable($con, $_FILES['file']['name'][$i]);
        $timestamp = time();
        $target_file = $target_dir . $timestamp . '_' . basename($file);
        $fileType = pathinfo($target_file, PATHINFO_EXTENSION);

        if ($fileType == "pdf" || $fileType == "xlsx") {
        //di ko alam bat update eto dati pero d napasok multiple data sa update
        $sql = "UPDATE boc_mer SET mer_boc_file = '$file' WHERE mer_boc_file IS NULL AND so_number = '$so' AND mer_boc_user = '$user'";
           //$sql = "INSERT INTO boc_mer (mer_boc_file, mer_date_time, mer_boc_user, so_number) VALUES ('$file', '$boc_date_time' , '$user', '$so')";
if (mysqli_query($con, $sql)) {
    move_uploaded_file($_FILES["file"]["tmp_name"][$i], $target_file);
    echo '1';
   //var_dump($num_item);
   //var_dump($num_get);
}
        }
    }
}



*/












		
	function cleanVariable($con,$data){
		$data = str_replace("/","",$data);
		$data = str_replace('""',"",$data);
		$data = str_replace('&',"",$data);
		$data = str_replace('^',"",$data);
		$data = str_replace('<',"",$data);
		$data = str_replace('>',"",$data);
		$data = str_replace(',',"",$data);
		$data = str_replace('{',"",$data);
		$data = str_replace('}',"",$data);
		$data = str_replace('`',"",$data);
		$data = str_replace('*',"",$data);
		$data = str_replace('[',"",$data);
		$data = str_replace(']',"",$data);
		$data = str_replace('{',"",$data);
		$data = str_replace('}',"",$data);
		$data =  stripslashes($data);
		$data = strip_tags($data);
		$data = trim($data);
		$data = html_entity_decode($data);
		$data = mysqli_real_escape_string($con, $data);
		$data =  htmlspecialchars($data);
		return $data;
	}

		
?>
