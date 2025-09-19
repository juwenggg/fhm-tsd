<?php
	session_start();
	include("../../../connection/connection.php");
		$component = strtoupper($_POST['component']);
		$sql_checkSo = "Select component_desc from component WHERE component_code = '$component' ";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];

