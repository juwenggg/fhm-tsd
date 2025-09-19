<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		$sonum =  stripslashes($_POST['sonum']);
		 $project = stripslashes($_POST['project']);
		 $customer = stripslashes($_POST['customer']);
		 
		$sonum = mysqli_real_escape_string($con, $sonum);
		$project = mysqli_real_escape_string($con, $project);
		$customer = mysqli_real_escape_string($con, $customer);
		$sodate = mysqli_real_escape_string($con,$_POST['sodate']);
		
		$sql_insertso = "INSERT INTO so_number(so_number,prject_name,cust_name,so_date) VALUES ('$sonum','$project','$customer','$sodate')";
		mysqli_query($con,$sql_insertso);	
	}

?>
