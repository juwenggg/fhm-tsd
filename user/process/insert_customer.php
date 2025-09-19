<?php
	session_start();
	include("../../connection/connection.php");
		$cust_name =  stripslashes($_POST['cust_name']);
		$cust_name = mysqli_real_escape_string($con, $cust_name);
		
		$cust = strtoupper($cust_name);
		$sql_insertso = "INSERT INTO customer(cust_name) VALUES ('$cust')";
		if(mysqli_query($con,$sql_insertso)){
			 header("location:../index.php");
		}
?>
