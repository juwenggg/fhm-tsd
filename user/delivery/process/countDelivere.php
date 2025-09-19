<?php
	session_start();
	if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
		include("../../../connection/connection.php");
		$sql_checkSo = "Select count(so_number) from delivery_receipt  WHERE is_delivered = 'no' and is_approved = 'yes' ";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];
	}

