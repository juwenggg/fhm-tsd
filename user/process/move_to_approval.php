<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
	$i=0;
		while(isset($_POST['myCheckboxes'][$i])){
			$item_num = $_POST['myCheckboxes'][$i];	
			$so_number = $_POST['sonum'];
			
			$sql_del = "DELETE FROM approved_item where so_number = '$so_number' and item_number = '$item_num'";
			mysqli_query($con,$sql_del);
			
			$sql = "UPDATE item SET date_approve = NULL , cust_approve = 'no', edw = NULL,delivery_date = NULL  WHERE item_number = '$item_num' and so_number = '$so_number'";
			if(mysqli_query($con,$sql)){
				$data =  '1';
			}
			//echo $item_num;
			$i++;
		}
		
		echo $data;
	}
		
	
	