<?php
	session_start();
	include("../../../connection/connection.php");
		$ccode = $_POST['ccode'];
		$sql_checkSo = "Select component_code from component WHERE component_code = '$ccode' ";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];

