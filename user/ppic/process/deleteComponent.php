<?php
	session_start();
	include("../../../connection/connection.php");
		$id_value = $_POST['id_value'];
		$sql_checkSo = "DELETE from component WHERE component_code = '$id_value'";
		$result = mysqli_query($con,$sql_checkSo);
		if($result){
			echo 1;
		}

