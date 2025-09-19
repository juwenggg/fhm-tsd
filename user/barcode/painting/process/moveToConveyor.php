<?php
	session_start();
	include("../../../../connection/connection.php");
	date_default_timezone_set('Asia/Manila');
	$barcode = $_POST['barcode'];
	$today = date('Y-m-d H:i:s');
	
	
	$sql_getCode = "Select * from painting WHERE barcode = '$barcode'";
	$res_code = mysqli_query($con,$sql_getCode);
	$count = mysqli_num_rows($res_code);
	$data = mysqli_fetch_row($res_code);
	$endDate = $data[5];
	$startDate = $data[4];
	if($count!=0){
		if($startDate==''||$startDate==NULL){
			//echo 'Barcode should scan in!';
			echo 2;
		}else{
			if($endDate==''||$endDate==NULL){
				$sql1 = "UPDATE painting set end_date = '$today' WHERE barcode = '$barcode'";
				mysqli_query($con,$sql1);
				$sql2 = "UPDATE barcode_destination set painting_scan = 'yes' WHERE barcode = '$barcode'";
				mysqli_query($con,$sql2);
				$so_number =  getSoNumber($con,$barcode);
				$control_number = getControlNumber($con,$barcode);
				$sql3 = "INSERT INTO conveyor (barcode,so_number,control_number,start_date) VALUES ('$barcode','$so_number','$control_number','$today')";
				mysqli_query($con,$sql3);
				$sql4 = "UPDATE barcode_destination set conveyor_process = 'yes' WHERE barcode = '$barcode'";
				mysqli_query($con,$sql4);
				
				echo 1;
			}else{
				//echo 'The item cant move to conveyor!';
				echo 3;
			}
		}
	}else{
		echo 0;
	}
	function getSoNumber($con,$barcode){
		$sql = "Select so_number from parts WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		return $rs[0];
	}
	function getControlNumber($con,$barcode){
		$sql = "Select control_number from parts WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		return $rs[0];
	}