<?php
	session_start();
	include("../../../connection/connection.php");
		$ctrl_num = stripslashes($_GET['ctrl']);
		$ctrl_num = mysqli_real_escape_string($con,$ctrl);
		$item_number = stripslashes($_GET['item_number']);
		$item_number = mysqli_real_escape_string($con,$item_number);
		$so_number = stripslashes($_GET['sonum']);
		$so_number = mysqli_real_escape_string($con,$sonum);
		$date = date('y-m-d');
		$sql = "UPDATE control_number set ctrl_status = 'ok' WHERE 
ctrl_num = '$ctrl_num' and item_number = '$item_number' and so_number = '$so_number'";

		$sql1 = "INSERT INTO accubend_finish_ctrlnum (ctrl_num, item_number, so_number, date_finished) VALUES ('$ctrl_num', '$item_number', '$so_number', '$date')";
		mysqli_query($con,$sql1);
		if(mysqli_query($con,$sql)){
		}
		
	

	
		
?>

