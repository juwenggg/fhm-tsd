<?php
	session_start();
	include("../../../connection/connection.php");
	
		$mo_num = $_POST['mo_num'];
		$component = $_POST['component'];
		$compdesc = $_POST['compdesc'];
		$qty = $_POST['qty'];
		$status = $_POST['status'];
		$pr = $_POST['pr'];
		$po = $_POST['po'];
		$etac = $_POST['etac'];
		$remarks = $_POST['remarks'];
		$file=$_FILES['file']['name'];
		$target_dir = "../../upload_mo/";
		$target_file = $target_dir . basename($file);
		$fileType = pathinfo($target_file,PATHINFO_EXTENSION);	
		$uploadOk = 1;
		$user = $_SESSION['id'] ;
		
		if($fileType != "pdf") {
			$uploadOk = 0;
		}
		
		if($uploadOk==0){
			echo 0;
		}else{
				$sql = "INSERT INTO mo_component (mo_number, component_code, component_desc, comp_status, qty_req, pr_number, po_number, etac, df_file, remarks) VALUES ('$mo_num', '$component', '$compdesc', '$status', '$qty', '$pr', '$po', '$etac','$file', '$remarks')";
				if(mysqli_query($con,$sql)){
					move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
					echo 1;
				}
				
				
		}
	
	
		
?>
