<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
		$inv = $_POST['inv'];
		$sql = "Select si_number from sales_invoice WHERE si_number = '$inv'";
		$result1 = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($result1);
		echo $data[0];
	}
	
	