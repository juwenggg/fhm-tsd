<?php
	session_start();
	include("../../connection/connection.php");
		$ctrl_num = $_POST['ctrl_num1'];
		$file=$_FILES['file1']['name'];
		$project_name_dwg = $_POST['project_name_dwg'];
		$target_dir = "../upload/";
		$target_file = $target_dir . basename($file);
		$fileType = pathinfo($target_file,PATHINFO_EXTENSION);	
		$sql = "update control_number set dwg = '$file' WHERE ctrl_num = '$ctrl_num'";
		if(mysqli_query($con,$sql)){
			move_uploaded_file($_FILES["file1"]["tmp_name"], $target_file);
			unlink("../upload/".$project_name_dwg);
		}
	
		
		
	
		
?>
