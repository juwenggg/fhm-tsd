<?php
	session_start();
	if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
		include("../../../connection/connection.php");
		$sql_m = "Select count(item_number) from item  WHERE item_type = 'm' and dr_input = 'no' ";
		$result = mysqli_query($con,$sql_m);
		$row = mysqli_fetch_row($result);
		echo $row[0];
	}

