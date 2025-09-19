<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set("Asia/Manila");
	$barcode = $_POST['barcode1'];
	$barcode_key = $_POST['barcode_key'];
	$process = $_POST['process'];
	$so_number = $_POST['so_number'];
	$control_number = $_POST['ctrl'];
	$part_code = strtoupper($_POST['part_code']);
	$filename = strtoupper($_POST['filename']);
	$date = date('Y-m-d H:i:s');
	$qty = $_POST['qty'];
	$metal = false;
	$welding = false;
	$painting = false;
	$conveyor = false;
	$sql = "INSERT INTO parts (barcode,barcode_key,parts,qty,control_number,so_number,part_filename,date_created) VALUES ('$barcode','$barcode_key','$part_code','$qty','$control_number','$so_number','$filename','$date')";
	$sql_qry = mysqli_query($con,$sql);
	foreach($process as $value){
		switch($value){
			case 'metal_forming':
				  $sql_metal = "INSERT INTO metal_forming (barcode,control_number,so_number) VALUES ('$barcode','$control_number','$so_number')";
				  mysqli_query($con,$sql_metal);
				  $metal = true;	 
				  break;
			case 'welding':
				  $sql_welding1 = "INSERT INTO welding (barcode,control_number,so_number) VALUES ('$barcode','$control_number','$so_number')";
				  mysqli_query($con,$sql_welding1);
				  $welding = true;
				  break;
			case 'painting':
				  $sql_painting2 = "INSERT INTO painting (barcode,control_number,so_number) VALUES ('$barcode','$control_number','$so_number')";
				  mysqli_query($con,$sql_painting2);
				  $painting = true;
				  break;
			case 'receiving':
				  $sql_receiving6 = "INSERT INTO receiving (barcode,control_number,so_number) VALUES ('$barcode','$control_number','$so_number')";
				  mysqli_query($con,$sql_receiving6); 
				  break;	  
		}
	}
	if($metal==true&&$welding==true&&$painting==true){
	   $sql_receiving = "INSERT INTO barcode_destination (barcode,metal_process,welding_process,painting_process) VALUES ('$barcode','yes','yes','yes')";
	   mysqli_query($con,$sql_receiving);
	}else if($metal==true&&$welding==true){
	   $sql_receiving1 = "INSERT INTO barcode_destination (barcode,metal_process,welding_process) VALUES ('$barcode','yes','yes')";
	   mysqli_query($con,$sql_receiving1);
	}else if($metal==true&&$painting==true){
	   $sql_receiving2 = "INSERT INTO barcode_destination (barcode,metal_process,painting_process) VALUES ('$barcode','yes','yes')";
	   mysqli_query($con,$sql_receiving2);
	}else if($welding==true&&$painting==true){
	   $sql_receiving3 = "INSERT INTO barcode_destination (barcode,welding_process,painting_process) VALUES ('$barcode','yes','yes')";
	   mysqli_query($con,$sql_receiving3);
	}else if($metal){
	   $sql_receiving4 = "INSERT INTO barcode_destination (barcode,metal_process) VALUES ('$barcode','yes')";
	   mysqli_query($con,$sql_receiving4);
	}else if($welding){
	   $sql_receiving5 = "INSERT INTO barcode_destination (barcode,welding_process) VALUES ('$barcode','yes')";
	   mysqli_query($con,$sql_receiving5);
	}else if($painting){
	   $sql_receiving6 = "INSERT INTO barcode_destination (barcode,painting_process) VALUES ('$barcode','yes')";
	   mysqli_query($con,$sql_receiving6); 
	}
	