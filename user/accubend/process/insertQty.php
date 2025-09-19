<?php
	session_start();
	include("../../../connection/connection.php");
		 $iqty =  stripslashes($_POST['iqty']);
		 $actual =  stripslashes($_POST['actual']);
		 $remaining =  stripslashes($_POST['remaining']); 
		  $sonum =  stripslashes($_POST['sonum']);
		 $item_number =  stripslashes($_POST['item_number']); 
		 $ctrl_num = stripslashes($_POST['ctrl']);
		$ctrl_num = mysqli_real_escape_string($con,$ctrl_num);
		 $date = date('y-m-d');

	 $sql = "INSERT INTO item_balance (item_qty, actual_qty, remaining_qty, so_num, item_number,ctrl_number) VALUES ('$iqty', '$actual', '$remaining', '$sonum', '$item_number','$ctrl_num')";
		if(mysqli_query($con,$sql)){
			echo 'Successfully Submitted';
		}
?> 
        