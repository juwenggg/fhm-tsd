<?php
	session_start();
	include("../../../connection/connection.php");



	$so =  stripslashes($_POST['so']);
	$items =  stripslashes($_POST['items']);
	$ctrl =  stripslashes($_POST['ctrl']);
	$sql1 = "SELECT actual_qty from item_balance WHERE so_num = '$so' and item_number = '$items' and ctrl_number = '$ctrl'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	 echo $data[0];