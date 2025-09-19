<?php
	session_start();
	include("../../connection/connection.php");
		$so = $_POST['sonum'];
		$file=$_FILES['file']['name'];
		$target_dir = "../boc_pdf/";
		$target_file = $target_dir . basename($file);
		$fileType = pathinfo($target_file,PATHINFO_EXTENSION);	
		
		$sql_so = "SELECT item_number FROM boc WHERE boc_file IS NULL OR boc_file=''";
		$result = mysqli_query($con,$sql_so);
		$count = mysqli_num_rows($result);
		if($count!=0){
			while($row = mysqli_fetch_assoc($result));
			$item_number = $row['item_number'];
			
			$sql = "update boc set boc_file	= '$file' WHERE item_number = '$item_number' and so_number = '$so'";
			if(mysqli_query($con,$sql)){
				move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
				echo '1';
			}
		}
		
		
		
	
		
?>
