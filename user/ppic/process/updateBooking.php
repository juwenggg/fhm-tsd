<?php
	session_start();
	include("../../../connection/connection.php");
		$mo_data = $_POST['mo_data'];
		$status = 'ordered';
		$po = $_POST['po_num'];
		$sql_checkSo = "UPDATE mo_component SET comp_status='$status',po_number = '$po' WHERE mo_componentId = '$mo_data'";
		$result = mysqli_query($con,$sql_checkSo);
		if($result){
			echo 1;
		}
