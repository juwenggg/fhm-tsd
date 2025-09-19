<?php
	session_start();
	include("../../../connection/connection.php");
		 $actual =  $_POST['actual'];
		 $remaining =  stripslashes($_POST['remaining']); 
		 $sonum =  stripslashes($_POST['sonum']);
		 $item_number =  stripslashes($_POST['item_number']); 
		 
		 $ctrl_num = $_POST['ctrl'];
		$ctrl_num = mysqli_real_escape_string($con,$ctrl_num);
		 $date = date('y-m-d');
		 
		 
		 $sql = "UPDATE item_balance SET actual_qty = '$actual', remaining_qty = '$remaining' WHERE so_num = '$sonum' and item_number='$item_number' and ctrl_number = '$ctrl_num'";
		if(mysqli_query($con,$sql)){
			echo 'Successfully Submitted';
		}
		
		
		
?>
        