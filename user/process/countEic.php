<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$sql_checkSo = "Select count(i.item_number) from item i  LEFT JOIN so_number s ON i.so_number = s.so_number WHERE i.eic IS NULL and s.status = 'pending' and i.status = 'pending' ";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];
	}
