<?php
	session_start();
	include("../../../connection/connection.php");
	
	$items = $_POST['items'];
	$so = $_POST['so'];
	$qty = $_POST['qty'];
	$remaining = $_POST['remaining'];
	$date = date('y-m-d');
		
	$sql = "INSERT INTO mfg_qty_made (item_done, item_remaining, item_number, so_number,date_fabricated) VALUES ('$qty', '$remaining', '$items', '$so','$date')";
	
	
	if(mysqli_query($con,$sql)){
		echo '1';
	}
	