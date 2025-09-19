<?php
	session_start();
	include("../../../connection/connection.php");
		$sql_checkSo = "Select count(boc_id) from boc  WHERE is_accept = 'no' and isAdd_Dec = 'no' ";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];

