<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set("Asia/Manila");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
		$so_number = $_POST['so_number'];
		$dp_date = $_POST['dp_date'];
		$user = $_SESSION['id'];
		$today = date("Y-m-d H:i:s");
		$i=0;
		if(count($_POST['myCheckboxes'])>0){
			while(isset($_POST['myCheckboxes'][$i])){
				$itemid = $_POST['myCheckboxes'][$i];

				$sql = "Select * from item where item_id = '$itemid' and is_dp_received = 'no' ";
				$query = mysqli_query($con,$sql);
				$count = mysqli_num_rows($query);
				
				if($count!=0){
					while($row = mysqli_fetch_assoc($query)){
						$item_number = $row['item_number'];
						if($row['cust_approve']=='yes'){
							$date_approved = strtotime($row['date_approve']);
							$date_selected = strtotime($dp_date);
							$lt = get_lead_time($con,$item_number,$so_number);
							if($date_approved>$date_selected){
								setDeliveryWeek($con,$lt,$row['date_approve'],$item_number,$so_number);
							}else if($date_approved<$date_selected){
								setDeliveryWeek($con,$lt,$dp_date,$item_number,$so_number);
							}else if($date_approved==$date_selected){
								setDeliveryWeek($con,$lt,$dp_date,$item_number,$so_number);
							}
						}
						$sql = "UPDATE item SET is_dp_received = 'yes',dp_user = '$user',dp_date = '$dp_date',dp_date_input = '$today' WHERE item_number = '$item_number' and so_number = '$so_number' ";
						if(mysqli_query($con,$sql)){
							echo 1;
						}

					}
					
				}
				
				$i++;	
			}
		}




		/*$sql = "Select * from item where so_number = '$so_number' and is_dp_received = 'no' ";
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
		}*/
	
	}
	
		
		
	/*function setDeliveryWeek($con,$lcf,$myDate,$item_number,$so_number){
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
				case 85:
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
	}*/

	function setDeliveryWeek($con,$lt,$myDate,$item_number,$so_number){
		$sql='Select * from lcf_lead_time';
		$result = mysqli_query($con,$sql);
		while($row = mysqli_fetch_assoc($result)){
			switch($lt){
				case $row['lead_time']:
										//Convert the date string into a unix timestamp.
										$unixTimestamp = strtotime($myDate);
										
										//Get the day of the week using PHP's date function.
										$dayOfWeek = date("l", $unixTimestamp);
										
										//Print out the day that our date fell on.
										if($dayOfWeek=='Monday'||$dayOfWeek=='Tuesday'){
											$edw =  date('Y-m-d', strtotime($myDate. " + ".($row['counting_days']-7)." days"));
											$date = new DateTime($edw);
											$week = $date->format("W");
											estimatedWeek($con,$item_number,$so_number,$week,$edw);
										}else{
											$edw =  date('Y-m-d', strtotime($myDate. " + ".$row['counting_days']." days"));
											$date = new DateTime($edw);
											$week = $date->format("W");	
											estimatedWeek($con,$item_number,$so_number,$week,$edw);
										}
										break;
			}
		}
	}


	function estimatedWeek($con,$item_number,$so_number,$value,$date){
		$sql1 = "UPDATE item SET edw = '$value', delivery_date = '$date' WHERE item_number = '$item_number' and so_number = '$so_number'";
		$result1 = mysqli_query($con,$sql1);	
	}
	
	
	function get_lead_time($con,$item,$so){
		$sql1 = "Select lead_time from item_lead_time WHERE item_number ='$item' and so_number = '$so'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];	
	}

	/*function selectLcf($con,$item,$so){
		$sql1 = "Select lcf from item WHERE item_number ='$item' and so_number = '$so'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	function estimatedWeek($con,$item_number,$so_number,$value,$date){
		$sql1 = "UPDATE item SET edw = '$value', delivery_date = '$date' WHERE item_number = '$item_number' and so_number = '$so_number'";
		$result1 = mysqli_query($con,$sql1);	
	}
	function getSoItem($con,$item_id){
	  $sql = "Select so_number,item_number from approved_item WHERE approved_id = '$item_id'";
	  $qry = mysqli_query($con,$sql);
	  $rs = mysqli_fetch_row($qry);
	  $data['so_number'] = $rs[0];
	  $data['item_number'] = $rs[1];
	  return $data;
 	 }*/ 
  