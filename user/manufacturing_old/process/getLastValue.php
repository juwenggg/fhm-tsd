<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="mfg"){
		$so =  stripslashes($_POST['so']);
		$items =  stripslashes($_POST['items']);
		$sql1 = "SELECT item_done from mfg_qty_made WHERE  item_number = '$items' and so_number = '$so'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		 echo $data[0];
	}