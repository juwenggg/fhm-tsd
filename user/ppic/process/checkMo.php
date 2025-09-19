<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		$mo_number = $_POST['mo_number'];
		$sql = "Select mo_number from mo_number WHERE mo_number = '$mo_number'";
		$result1 = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($result1);
		echo $data[0];
	}
	
	