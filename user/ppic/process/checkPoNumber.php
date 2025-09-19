<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		$po_number = $_POST['po_number'];
		$sql = "Select po_number from po_number WHERE po_number = '$po_number'";
		$result1 = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($result1);
		echo $data[0];
	}
	
	