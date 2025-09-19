<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$i=0;
		while(isset($_POST['myCheckboxes'][$i])){
			$item_num = $_POST['myCheckboxes'][$i];	
			$so_number = $_POST['so_number'];
			$myDate = $_POST['myDate'];
			
			$sql = "UPDATE item SET is_approve = 'yes', send_date = '$myDate'  WHERE item_number = '$item_num' and so_number = '$so_number'";
			if(mysqli_query($con,$sql)){
				$data =  'Successfully Submitted!';
			}
			
			$i++;
		}
		
		echo $data;
	}