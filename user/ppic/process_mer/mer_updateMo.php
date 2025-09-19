<?php
	session_start();
	include("../../../connection/connection.php");
		$mdl_mo_num = $_POST['mdl_mo_num'];
		$mo_num = $_POST['mo_num'];
		
		$sql = "update mo_number set mo_number = '$mdl_mo_num' WHERE mo_number = '$mo_num'";
		$result = mysqli_query($con,$sql);
		if($result){
			echo 1;
		}

