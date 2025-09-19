<?php
	session_start();
	include("../../../connection/connection.php");
		$sql_checkSo = "Select count(approved_id) from approved_item where process = 'mfg' and isSet = 'yes' and isMfgComplete = 'no' ";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];

