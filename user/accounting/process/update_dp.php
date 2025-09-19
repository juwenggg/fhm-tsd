<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set("Asia/Manila");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
		$so_number = $_POST['mdl_sonumber'];
		$dp_date = $_POST['dp_date'];
		$user = $_SESSION['id'];
		$today = date("Y-m-d H:i:s");
		$sql = "Select * from item where so_number = '$so_number' and is_dp_received = 'yes' ";
		$query = mysqli_query($con,$sql);
		$count = mysqli_num_rows($query);
		
		if($count!=0){
			while($row = mysqli_fetch_assoc($query)){
				$item_number = $row['item_number'];
				
				if($row['cust_approve']=='yes'){
					$date_approved = strtotime($row['date_approve']);
					$date_selected = strtotime($dp_date);
					if($date_approved>$date_selected){
						setDeliveryWeek($con,$row['lcf'],$row['date_approve'],$item_number,$so_number);
					}else if($date_approved<$date_selected){
						setDeliveryWeek($con,$row['lcf'],$dp_date,$item_number,$so_number);
					}else if($date_approved==$date_selected){
						setDeliveryWeek($con,$row['lcf'],$dp_date,$item_number,$so_number);
					}
				}
				$sql = "UPDATE item SET is_dp_received = 'yes',dp_user = '$user',dp_date = '$dp_date',dp_date_input = '$today' WHERE item_number = '$item_number' and so_number = '$so_number' ";
				if(mysqli_query($con,$sql)){
					echo 1;
				}
			}
		}
	
	}
	
		
		
	function setDeliveryWeek($con,$lcf,$myDate,$item_number,$so_number){
		switch($lcf){
				case 65:
				case 70:
						
						//Convert the date string into a unix timestamp.
						$unixTimestamp = strtotime($myDate);
						 
						//Get the day of the week using PHP's date function.
						$dayOfWeek = date("l", $unixTimestamp);
						 
						//Print out the day that our date fell on.
						if($dayOfWeek=='Monday'||$dayOfWeek=='Tuesday'){
							$edw =  date('Y-m-d', strtotime($myDate. ' + 77 days'));
							$date = new DateTime($edw);
							$week = $date->format("W");
							estimatedWeek($con,$item_number,$so_number,$week,$edw);
						}else{
							$edw =  date('Y-m-d', strtotime($myDate. ' + 84 days'));
							$date = new DateTime($edw);
							$week = $date->format("W");	
							estimatedWeek($con,$item_number,$so_number,$week,$edw);
						}
						break;
						
						
				case 72:
				case 78:
						//Convert the date string into a unix timestamp.
						$unixTimestamp = strtotime($myDate);
						 
						//Get the day of the week using PHP's date function.
						$dayOfWeek = date("l", $unixTimestamp);
						 
						//Print out the day that our date fell on.
						if($dayOfWeek=='Monday'||$dayOfWeek=='Tuesday'){
							$edw =  date('Y-m-d', strtotime($myDate. ' + 35 days'));
							$date = new DateTime($edw);
							$week = $date->format("W");	
							estimatedWeek($con,$item_number,$so_number,$week,$edw);
						}else{
							$edw =  date('Y-m-d', strtotime($myDate. ' + 42 days'));
							$date = new DateTime($edw);
							$week = $date->format("W");	
							estimatedWeek($con,$item_number,$so_number,$week,$edw);
						}
						break;
			}
	}
	function estimatedWeek($con,$item_number,$so_number,$value,$date){
		$sql1 = "UPDATE item SET edw = '$value', delivery_date = '$date' WHERE item_number = '$item_number' and so_number = '$so_number'";
		$result1 = mysqli_query($con,$sql1);	
	}	
	