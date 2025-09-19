<?php
	session_start();
	include("../../../connection/connection.php");
		$mo_componentId = $_POST['mo_componentId'];
		$qty_del = $_POST['qty_del'];
		$date = date('y-m-d');
		$sql_checkSo = "UPDATE mo_component SET qty_delivered='$qty_del',date_delivered = '$date' WHERE mo_componentId = '$mo_componentId'";
		$result = mysqli_query($con,$sql_checkSo);
		if($result){
			echo 1;
		}
		
		