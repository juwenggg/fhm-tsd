<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$so = $_POST['sonum'];
		$file=cleanVariable($con,$_FILES['file']['name']);
		$user =  $_POST['user'];
		$target_dir = "../bom_pdf/";
		$target_file = $target_dir . basename($file);
		$fileType = pathinfo($target_file,PATHINFO_EXTENSION);	
		$sql = "update bom set bom_file	= '$file' WHERE bom_file IS NULL and  so_number = '$so' and bom_user = '$user'";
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
			$data =  stripslashes($data);
			$data = strip_tags($data);
			$data = trim($data);
			$data = html_entity_decode($data);
			$data = mysqli_real_escape_string($con, $data);
			$data =  htmlspecialchars($data);
			return $data;
		}
		
		
	
		
?>
