<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
	$i=0;
		while(isset($_POST['myCheckboxes'][$i])){
			$item_num = $_POST['myCheckboxes'][$i];	
			$so_number = $_POST['so_number'];
			$myDate = $_POST['myDate'];
			$reference = $_POST['reference'];
			$sql = "UPDATE item SET date_approve = '$myDate',cust_approve = 'yes' WHERE item_number = '$item_num' and so_number = '$so_number'";
			$sql1 = "INSERT INTO approved_item (ref_num, so_number, item_number, date) VALUES ('$reference', '$so_number', '$item_num', '$myDate')";
			$sql2 = "UPDATE item SET is_New = 'yes' WHERE item_number = '$item_num' and so_number = '$so_number'";
			mysqli_query($con,$sql2);
			mysqli_query($con,$sql1);
			$acctg_dp_date = selectDpdate($con,$item_num,$so_number);
			if($acctg_dp_date!=''||$acctg_dp_date!=NULL){
					$date_approved = strtotime($myDate);
					$date_selected = strtotime($acctg_dp_date);
					$lcf = selectLcf($con,$item_num,$so_number);
					//$dp_date = selectDpdate($con,$item_num,$so_number);
					if($date_approved>$date_selected){
						setDeliveryWeek($con,$lcf,$myDate,$item_num,$so_number);
					}else if($date_approved<$date_selected){
						setDeliveryWeek($con,$lcf,$acctg_dp_date,$item_num,$so_number);
					}else if($date_approved==$date_selected){
						setDeliveryWeek($con,$lcf,$acctg_dp_date,$item_num,$so_number);
					}
			}
			if(mysqli_query($con,$sql)){
				$data =  '1';
			}
			$i++;
		}
		
		echo $data;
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
				case 85:	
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
					case 75:
					case 79:
							$unixTimestamp = strtotime($myDate);
						 
							//Get the day of the week using PHP's date function.
							$dayOfWeek = date("l", $unixTimestamp);
									if($dayOfWeek=='Monday'||$dayOfWeek=='Tuesday'){
										$edw =  date('Y-m-d', strtotime($myDate. ' + 119 days'));
										$date = new DateTime($edw);
										$week = $date->format("W");
										estimatedWeek($con,$item_number,$so_number,$week,$edw);
									}else{
										$edw =  date('Y-m-d', strtotime($myDate. ' + 126 days'));
										$date = new DateTime($edw);
										$week = $date->format("W");	
										estimatedWeek($con,$item_number,$so_number,$week,$edw);
									}
									break;
					case 92:
							$unixTimestamp = strtotime($myDate);
						 
							//Get the day of the week using PHP's date function.
							$dayOfWeek = date("l", $unixTimestamp);
							if($dayOfWeek=='Monday'||$dayOfWeek=='Tuesday'){
								$edw =  date('Y-m-d', strtotime($myDate. ' + 49 days'));
								$date = new DateTime($edw);
								$week = $date->format("W");
								estimatedWeek($con,$item_number,$so_number,$week,$edw);
							}else{
								$edw =  date('Y-m-d', strtotime($myDate. ' + 56 days'));
								$date = new DateTime($edw);
								$week = $date->format("W");	
								estimatedWeek($con,$item_number,$so_number,$week,$edw);
							}
							break;		
				case 95:
							//Convert the date string into a unix timestamp.
							$unixTimestamp = strtotime($myDate);
							 
							//Get the day of the week using PHP's date function.
							$dayOfWeek = date("l", $unixTimestamp);
							 
							//Print out the day that our date fell on.
							if($dayOfWeek=='Monday'||$dayOfWeek=='Tuesday'){
								$edw =  date('Y-m-d', strtotime($myDate. ' + 14 days'));
								$date = new DateTime($edw);
								$week = $date->format("W");	
								estimatedWeek($con,$item_number,$so_number,$week,$edw);
							}else{
								$edw =  date('Y-m-d', strtotime($myDate. ' + 21 days'));
								$date = new DateTime($edw);
								$week = $date->format("W");	
								estimatedWeek($con,$item_number,$so_number,$week,$edw);
							}
							break;
					case 81:
								//Convert the date string into a unix timestamp.
								$unixTimestamp = strtotime($myDate);
								 
								//Get the day of the week using PHP's date function.
								$dayOfWeek = date("l", $unixTimestamp);
								 
								//Print out the day that our date fell on.
								if($dayOfWeek=='Monday'||$dayOfWeek=='Tuesday'){
									$edw =  date('Y-m-d', strtotime($myDate. ' + 105 days'));
									$date = new DateTime($edw);
									$week = $date->format("W");	
									estimatedWeek($con,$item_number,$so_number,$week,$edw);
								}else{
									$edw =  date('Y-m-d', strtotime($myDate. ' + 112 days'));
									$date = new DateTime($edw);
									$week = $date->format("W");	
									estimatedWeek($con,$item_number,$so_number,$week,$edw);
								}
								break;		
						case 80:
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
			}
	}
	function estimatedWeek($con,$item_number,$so_number,$value,$date){
		$sql1 = "UPDATE item SET edw = '$value', delivery_date = '$date' WHERE item_number = '$item_number' and so_number = '$so_number'";
		$result1 = mysqli_query($con,$sql1);	
	}
	function selectLcf($con,$item,$so){
		$sql1 = "Select lcf from item WHERE item_number ='$item' and so_number = '$so'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	function selectCustapprove($con,$item,$so){
		$sql1 = "Select cust_approve from item WHERE item_number ='$item' and so_number = '$so'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];	
	}
	function selectDpdate($con,$item,$so){
		$sql1 = "Select dp_date from item WHERE item_number ='$item' and so_number = '$so'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];	
	}
	
		
	
	