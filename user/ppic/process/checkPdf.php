<?php
	session_start();
	include("../../../connection/connection.php");
	
	$so_number = $_POST['so_number'];
	$item_number = $_POST['item_number'];
	$sql = "Select mo_file from mo_number WHERE so_number = '$so_number' and item_number = '$item_number'";
	$result1 = mysqli_query($con,$sql);
	$data = mysqli_fetch_row($result1);
	echo $data[0];
	
	