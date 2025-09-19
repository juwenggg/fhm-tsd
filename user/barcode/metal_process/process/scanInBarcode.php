<?php
	session_start();
	include("../../../../connection/connection.php");
	include("../include/metal_functions.php");
	date_default_timezone_set('Asia/Manila');
	$barcode = $_POST['barcode'];
	$today = date('Y-m-d H:i:s');
	
	
	$sql_getCode = "Select * from metal_forming WHERE barcode = '$barcode'";
	$res_code = mysqli_query($con,$sql_getCode);
	$count = mysqli_num_rows($res_code);
	$data = mysqli_fetch_row($res_code);
	$startDate = $data[4];
	if($count!=0){
		if($startDate==''||$startDate==NULL){
			if(checkIfIsset($con,$barcode)=='yes'){
				$sql = "UPDATE metal_forming set start_date = '$today' WHERE barcode = '$barcode'";
				mysqli_query($con,$sql);
				echo 1;
			}else{
				echo 3;
			}
			
		}else{
			echo 2;
		}
	}else{
		echo 0;
	}
	
