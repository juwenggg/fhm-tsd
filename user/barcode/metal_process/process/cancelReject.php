<?php
	session_start();
	include("../../../../connection/connection.php");
	include("../include/metal_functions.php");
	date_default_timezone_set('Asia/Manila');
	$barcode = $_POST['barcode'];
	$department = $_POST['department'];
	$today = date('Y-m-d H:i:s');
	$from = $_SESSION['department'];
	$type = 'yes';
	
	$queryDel = deleteReport($con,$barcode); 
	
	notif($con,$from,$department,1,$barcode,$today);
	
	updateisSet($con,$type,$barcode);
	
	
	