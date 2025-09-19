<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsdhead"){
		$i=0;
		while(isset($_POST['myCheckboxes'][$i])){
			$item_num = $_POST['myCheckboxes'][$i];	
			$so_number = $_POST['so_number'];
			$myDate = $_POST['myDate'];
			
			$user_id=$_SESSION['id'];
			$interaction_date=date('Y-m-d H:i:s');

				$user_interact = "INSERT INTO user_interaction(user_id,so_number,item_number,last_update,interaction_type) VALUES ('$user_id','$so_number','$item_num','$interaction_date','add date of drawing pass to customer')";
				mysqli_query($con,$user_interact);

				$log_fordrawing = "INSERT INTO log_fordrawing(so_number,item_number,input_by,input_date) VALUES ('$so_number','$item_num','$user_id','$interaction_date')";
				mysqli_query($con,$log_fordrawing);

				$sql = "UPDATE item SET is_approve = 'yes', send_date = '$myDate'  WHERE item_number = '$item_num' and so_number = '$so_number'";
				if(mysqli_query($con,$sql)){
					$data =  'Successfully Submitted!';
				}
			
			
			$i++;
		}
		
		echo $data;
		
		
		
	}