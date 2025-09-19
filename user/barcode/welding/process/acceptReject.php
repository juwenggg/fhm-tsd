<?php
	session_start();
	include("../../../../connection/connection.php");
	include("../include/welding_functions.php");
	date_default_timezone_set('Asia/Manila');
	$barcode = $_POST['barcode'];
	$department = $_POST['department'];
	$today = date('Y-m-d H:i:s');
	$from = $_SESSION['department'];
	$user = $_SESSION['id'];
    $msg = $_POST['msg'];
	$reportedBy = $_POST['reportedBy'];
	$queryDel = deleteReport($con,$barcode); 
	
	notif($con,$from,$department,2,$barcode,$today);
	
	insertReject($con,$barcode,$msg,$today,$user,$from,$reportedBy,$department);
	
	
	 
	
	

	