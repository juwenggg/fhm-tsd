<?php
	session_start();
	include("../../connection/connection.php");
		$ctrl_num = $_POST['ctrl_num'];
		$file=$_FILES['file']['name'];
		$target_dir = "../upload_mfg_approved_dwg/";
		$mfg_dwg = $_POST['mfg_dwg'];
		
		$target_file = $target_dir . basename($file);
		$fileType = pathinfo($target_file,PATHINFO_EXTENSION);	
		$sql = "update control_number set dwg1	= '$file' WHERE ctrl_num = '$ctrl_num'";
		if(mysqli_query($con,$sql)){
			move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
			unlink("../upload_mfg_approved_dwg/".$mfg_dwg);
		}
	
		
		
	
		
?>
