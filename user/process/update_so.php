<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		date_default_timezone_set('Asia/Manila');
		if(isset($_POST['sonum'])&& isset($_POST['sonum']) && isset($_POST['customer']) && isset($_POST['sodate']) && isset($_POST['date_needed'])){
			$sonum = cleanVariable($con,$_POST['sonum']);
			$project = cleanVariable($con,$_POST['project']);
			$customer = $_POST['customer'];
			$sodate = cleanVariable($con,$_POST['sodate']);
			$date_needed =  cleanVariable($con,$_POST['date_needed']);
			
			$osonum = cleanVariable($con,$_POST['osonum']);
			
			$sql = "UPDATE so_number SET so_number ='$sonum',prject_name='$project',cust_name='$customer',so_date='$sodate',customer_dateneeded = '$date_needed' WHERE so_number = '$osonum'";
			if($con->query($sql)){
				echo 1;
			}
		}
		
	}

?>
