<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		$id_value = $_POST['id_val'];
		$del_status = $_POST['del_status'];
		if($del_status=='complete'){
			$sql = "update mo_component set comp_status = 'Fully Recieved' WHERE mo_componentId = '$id_value'";
			mysqli_query($con,$sql);
		}
		$sql_checkSo = "update mo_component set del_status = '$del_status' WHERE mo_componentId = '$id_value'";
		$result = mysqli_query($con,$sql_checkSo);
		if($result){
			echo 1;
		}
	}
		

