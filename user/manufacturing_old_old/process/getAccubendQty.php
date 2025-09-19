<?php
	session_start();
	include("../../../connection/connection.php");
	
	$items = $_POST['items'];
	$so = $_POST['so'];
	
	
	$sql = "SELECT MIN(actual_qty) from item_balance WHERE so_num = '$so' and item_number = '$items'";
	$result1 = mysqli_query($con,$sql);
	$data = mysqli_fetch_row($result1);
	echo $data[0];
	
	