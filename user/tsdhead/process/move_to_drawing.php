<?php
	session_start();
	include("../../../connection/connection.php");
	
	$i=0;
		while(isset($_POST['myCheckboxes'][$i])){
			$item_num = $_POST['myCheckboxes'][$i];	
			$so_number = $_POST['sonum'];
			
			$sql = "UPDATE item SET is_approve = 'no' , send_date = NULL  WHERE item_number = '$item_num' and so_number = '$so_number'";
			if(mysqli_query($con,$sql)){
				$data =  '1';
			}
			//echo $item_num;
			$i++;
		}
		
		echo $data;
		
	
	