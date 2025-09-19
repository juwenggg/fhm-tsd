<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		
		$availabilty = $_POST['availabilty'];
		
		foreach($_POST['myCheckboxes'] as $key){
			$mo_num = $key['mo_num'];
			
			$sql = "UPDATE mo_number SET stock_update = 1 , has_stock = '$availabilty' WHERE mo_number = '$mo_num' ";
			$con->query($sql);
		}
	}
