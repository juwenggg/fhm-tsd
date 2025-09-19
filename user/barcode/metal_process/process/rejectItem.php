<?php
	session_start();
	include("../../../../connection/connection.php");
	include("../include/metal_functions.php");
	date_default_timezone_set('Asia/Manila');
	$barcode = $_POST['barcode'];
	$today = date('Y-m-d H:i:s');
	$remarks = $_POST['remarks']; 
	$user = $_SESSION['id'];
	$department = getDept($con,$user);
	$sql_getCode = "Select * from metal_forming WHERE barcode = '$barcode'";
	$res_code = mysqli_query($con,$sql_getCode);
	$count = mysqli_num_rows($res_code);
	$data = mysqli_fetch_row($res_code);
	$startDate = $data[4];
	$endDate = $data[5];
	if($count!=0){
		if($startDate==''||$startDate==NULL){
			//echo 'Barcode should be scan in, before you reject this!';
			echo 2;
		}else{
			if($endDate!=''){
				echo 4;
			}else{
				if(checkIfIsset($con,$barcode)=='yes'){
					$sql = "UPDATE parts set isSet = 'no' WHERE barcode = '$barcode'";
					mysqli_query($con,$sql);
					$sql1 = "INSERT INTO reject_history (barcode,remarks,reject_date,reject_by,department,reported_by,reported_dpt) VALUES ('$barcode','$remarks','$today','$user','$department','$user','$department')";
					mysqli_query($con,$sql1);
					echo 1;
				}else{
					echo '3';
				}
			}
		}
	}else{
		echo 0;
	}
	
