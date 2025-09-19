<?php
	session_start();
	include("../../../connection/connection.php");
	
		$mo_num = $_POST['mo_num'];
		$file=$_FILES['file']['name'];
		$target_dir = "../../upload_mo/";
		$target_file = $target_dir . basename($file);
		$fileType = pathinfo($target_file,PATHINFO_EXTENSION);	
		$uploadOk = 1;
		$user = $_SESSION['id'] ;
		$date = date("y-m-d");
		
		if($fileType != "pdf") {
			$uploadOk = 0;
		}
		
		if($uploadOk==0){
			echo 0;
		}else{
				$sql = "INSERT INTO mo_file (pdf_file,date_uploaded,uploaded_by,mo_number) VALUES ('$file','$date','$user','$mo_num')";
				if(mysqli_query($con,$sql)){
					move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
					echo 1;
				}else{
					echo 2;
				}
				
				
		}
	
	
		
?>
