<?php
	session_start();
	include("../../../connection/connection.php");
		$sql_checkSo = "Select count(so_number) from delivery_receipt  WHERE is_approved = 'no' ";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];

