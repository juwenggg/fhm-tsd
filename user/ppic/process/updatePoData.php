<?php
	session_start();
	include("../../../connection/connection.php");
		$po_number = $_POST['po_number'];
		$po_status = $_POST['po_status'];
		$remarks = $_POST['remarks'];
		
		$file=$_FILES['file2']['name'];
		$target_dir = "../../uploaded_po_file/";
		$target_file = $target_dir . basename($file);
		$fileType = pathinfo($target_file,PATHINFO_EXTENSION);	
		$uploadOk = 1;
		if($fileType != "pdf") {
			$uploadOk = 0;
		}
		if($uploadOk==0){
			echo 0;
		}else{
			unlink("../../uploaded_po_file/".getPOFile($con,$po_number));
			move_uploaded_file($_FILES["file2"]["tmp_name"], $target_file);
			$sql_checkSo = "update po_number set po_pdfFile = '$file', remarks = '$remarks' , status = '$po_status' WHERE po_number = '$po_number'";
			$result = mysqli_query($con,$sql_checkSo);
			if($result){
				echo 1;
			}
			
		}
function getPOFile($con,$po_number){
	$sql = "Select po_pdfFile FROM po_number WHERE po_number = '$po_number'";
	$query = mysqli_query($con,$sql);
	$data = mysqli_fetch_row($query);
	
	return $data[0];
}
?>

