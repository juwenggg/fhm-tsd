<?php
	session_start();
	include("../../../connection/connection.php");
		$id_value = $_POST['id_value'];
		
		$sql_checkSo = "update mo_component set comp_status = 'ordered' WHERE mo_componentId = '$id_value'";
		$result = mysqli_query($con,$sql_checkSo);
		if($result){
			echo 1;
		}

