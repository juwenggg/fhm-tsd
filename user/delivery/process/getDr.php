<?php
	session_start();
	include("../../../connection/connection.php");
	
	$drnum = $_POST['drnum'];
	
	$sql = "Select dr_number from delivery_receipt WHERE dr_number = '$drnum'";
	$result1 = mysqli_query($con,$sql);
	$data = mysqli_fetch_row($result1);
	echo $data[0];
	
	