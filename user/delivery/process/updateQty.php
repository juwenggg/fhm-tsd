<?php
	session_start();
	include("../../../connection/connection.php");
	
	$items = $_POST['items'];
	$so = $_POST['so'];
	$qty = $_POST['qty'];
	$remaining = $_POST['remaining'];
	$date = date('y-m-d');
	
	$sql = "UPDATE 	mfg_qty_made SET item_done ='$qty', item_remaining = '$remaining',date_fabricated = '$date' WHERE item_number = '$items' and so_number = '$so' ";
	if(mysqli_query($con,$sql)){
		echo '1';
	}
	