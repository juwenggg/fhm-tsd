<?php
	session_start();
	include("../../../connection/connection.php");
		$ccode = strtoupper($_POST['ccode']);
		$cdesc = strtoupper($_POST['cdesc']);
		$sql_checkSo = "INSERT INTO component (component_code, component_desc) VALUES ('$ccode', '$cdesc') ";
		$result = mysqli_query($con,$sql_checkSo);
		if($result){
			echo 1;
		}

