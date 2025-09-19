<?php
	session_start();
	include("../../connection/connection.php");
	date_default_timezone_set("Asia/Manila");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$so = $_POST['so_number_edit'];
		$file=cleanVariable($con,$_FILES['file']['name']);
		$target_dir = "../boc_mer_files/";
		$target_file = $target_dir . basename($file);
		$fileType = pathinfo($target_file,PATHINFO_EXTENSION);		
		//$sql = "update boc set boc_file	= '$file' WHERE boc_file = 'for_edit' and  so_number = '$so' ";
		$sql = "UPDATE boc_mer SET mer_boc_file = $file WHERE mer_boc_file = 'for_edit' AND so_number = $so ";
		if(mysqli_query($con,$sql)){
			move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
			echo '1';
		}
	}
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
			$data = str_replace(' ',"",$data);
			$data = str_replace('(',"",$data);
			$data = str_replace(')',"",$data);
			$data = strtoupper($data);
			$data =  stripslashes($data);
			$data = strip_tags($data);
			$data = trim($data);
			$data = html_entity_decode($data);
			$data = mysqli_real_escape_string($con, $data);
			$data =  htmlspecialchars($data);
			return $data;
		}
	
		
		
	
		
?>
