<?php
	session_start();
	include("../../../connection/connection.php");
	include('../include/functions.php');
	date_default_timezone_set("Asia/Manila");
	$barcode = $_POST['barcode'];
	$remarks = $_POST['remarks'];	
	$department = $_POST['department'];
	$reportedBy = $_POST['reportedBy'];
	$today = date('y-m-d H:i:s');
	addRejected($con,$barcode,$remarks,$today,$department,$reportedBy);
	deleteHistory($con,$barcode);
	//updateStatus($con,$barcode,'ERROR');
	$key = getBarcodeKey($con,$barcode);
	$sql = "Delete from parts WHERE barcode_key = '$key'";
	mysqli_query($con,$sql);
	
	
	
	
