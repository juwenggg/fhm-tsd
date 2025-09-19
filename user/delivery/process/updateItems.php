<?php
	session_start();
	include("../../../connection/connection.php");
	
	$items = $_POST['items'];
	$so = $_POST['so'];
	
	$sql = "UPDATE 	item SET status ='ok' WHERE item_number = '$items' and so_number = '$so' ";
	if(mysqli_query($con,$sql)){
		echo '1';
	}
	