<?php
	session_start();
	include("../../../../connection/connection.php");
	include("../include/metal_functions.php");
	date_default_timezone_set('Asia/Manila');
	if(isset($_SESSION['username'])&&$_SESSION['department']=="metal"){
		$barcode = $_POST['barcode'];
		$today = date('Y-m-d H:i:s');
		
		
		$sql_getCode = "Select * from metal_forming WHERE barcode = '$barcode'";
		$res_code = mysqli_query($con,$sql_getCode);
		$count = mysqli_num_rows($res_code);
		$data = mysqli_fetch_row($res_code);
		$endDate = $data[5];
		$startDate = $data[4];
		if($count!=0){
			if($endDate==''||$endDate==NULL){
				if($startDate==''||$startDate==NULL){
					echo 3;
				}else{
					if(checkIfIsset($con,$barcode)=='yes'){
						$sql = "UPDATE metal_forming set end_date = '$today' WHERE barcode = '$barcode'";
						mysqli_query($con,$sql);
						$sql1 = "UPDATE barcode_destination set metal_scan = 'yes' WHERE barcode = '$barcode'";
						mysqli_query($con,$sql1);
						echo 1;
					}else{
						echo 4;
					}
				}
			}else{
				echo 2;
			}
		}else{
			echo 0;
		}
	}
	
	