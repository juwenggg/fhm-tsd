<?php
	session_start();
	include("../../../connection/connection.php");
		$sql_checkSo = "Select count(b.boc_id) from boc b
						LEFT JOIN so_number s ON b.so_number = s.so_number
						WHERE b.isAdd_Dec = 'yes' and
						b.isAdd_Dec_accept = 'no' and 
						s.status = 'pending'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];

