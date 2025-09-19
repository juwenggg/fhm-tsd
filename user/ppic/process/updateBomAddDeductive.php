<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		$so = $_POST['so_number'];
		$item = $_POST['item_number'];
		$date = date('y-m-d');
		$sql_checkSo = "UPDATE bom SET is_accept='yes',date_accepted = '$date', is_moCreated = 'yes' ,isAdd_Dec_accept='yes',add_deduct_date = '$date' WHERE item_number = '$item' AND so_number = '$so' and isAdd_Dec = 'yes' ";
		$result = mysqli_query($con,$sql_checkSo);
		if($result){
			echo 1;
		}
	}
