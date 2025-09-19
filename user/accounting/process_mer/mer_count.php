<?php
	session_start();
	include("../../../connection/connection.php");
		$sql_checkSo = "SELECT COUNT(so_number) FROM item  WHERE is_dp_received = 'no' AND item_type = 'm'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];

