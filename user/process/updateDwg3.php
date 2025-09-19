<?php
	session_start();
	include("../../connection/connection.php");
		$ctrl_num = $_POST['ctrl_num'];
		$file=$_FILES['file2']['name'];
		$dwg2 = $_POST['dwg2'];
		$target_dir = "../upload1/";
		$target_file = $target_dir . basename($file);
		$fileType = pathinfo($target_file,PATHINFO_EXTENSION);	
		$sql = "update control_number set dwg2 = '$file' WHERE ctrl_num = '$ctrl_num'";
		if(mysqli_query($con,$sql)){
			move_uploaded_file($_FILES["file2"]["tmp_name"], $target_file);
			unlink("../upload1/".$dwg2);
		}
	
		
		
	
		
?>
