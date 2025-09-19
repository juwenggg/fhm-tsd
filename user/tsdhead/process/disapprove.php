<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsdhead"){
	$i=0;
		while(isset($_POST['myCheckboxes'][$i])){
			$item_num = $_POST['myCheckboxes'][$i];	
			$so_number = $_POST['so_number'];
			$date_disapprove = $_POST['date_disapprove'];
			$remarks = $_POST['remarks'];
			
			$sql = "UPDATE item SET is_approve = 'no',send_date='' WHERE item_number = '$item_num' and so_number = '$so_number'";
			$sql1 = "INSERT INTO disapprove_items (so_number, item_number, date_disapprove, remarks) VALUES ('$so_number', '$item_num', '$date_disapprove', '$remarks');";
			mysqli_query($con,$sql1);
			
			if(mysqli_query($con,$sql)){
				$data =  'Successfully Submitted!';
			}
			
			$i++;
		}
		
		echo $data;
	}