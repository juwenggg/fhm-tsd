<?php
	session_start();
	include("../../connection/connection.php");
	date_default_timezone_set("Asia/Manila");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		$sonum =  stripslashes($_POST['sonum']);
		$project = stripslashes($_POST['project']);
		$customer = stripslashes($_POST['customer']);
		$sale_eng = stripslashes($_POST['se']);
		$pro_type = stripslashes($_POST['pt']);

		$sonum = mysqli_real_escape_string($con, $sonum);
		$project = mysqli_real_escape_string($con, $project);
		$customer = mysqli_real_escape_string($con, $customer);
		$sodate = mysqli_real_escape_string($con,$_POST['sodate']);
		$today = date("Y-m-d H:i:s");

		$user =  stripslashes($_SESSION['id']);
		
		$sql_insertso = "INSERT INTO so_number(so_number,prject_name,cust_name,so_date,sales_incharge,project_type,date_created,created_by) VALUES ('$sonum','$project','$customer','$sodate','$sale_eng','$pro_type','$today','$user')";
		mysqli_query($con,$sql_insertso);	
	}

?>