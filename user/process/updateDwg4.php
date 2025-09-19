<?php
	session_start();
	include("../../connection/connection.php");
		$ctrl_num = $_POST['ctrl_num'];
		$file=$_FILES['file3']['name'];
		$target_dir = "../dxf_file/";
		$dxf_file_dwg = $_POST['dxf_file_dwg'];
		$target_file = $target_dir . basename($file);
		$fileType = pathinfo($target_file,PATHINFO_EXTENSION);	
		$sql = "update control_number set dxf_file = '$file' WHERE ctrl_num = '$ctrl_num'";
		if(mysqli_query($con,$sql)){
			move_uploaded_file($_FILES["file3"]["tmp_name"], $target_file);
			unlink("../dxf_file/".$dxf_file_dwg);
		}
	
		
		
	
		
?>
