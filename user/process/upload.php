<?php
date_default_timezone_set('Asia/Manila');
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		if(isset($_POST['so_number'])&&isset($_POST['reference'])){
			$err=false;
			$file=cleanVariable($con,$_FILES['file']['name']);
			$so_number = cleanVariable($con,$_POST['so_number']);
			$myDate = cleanVariable($con,$_POST['myDate']);
			$reference = cleanVariable($con,$_POST['reference']);
			$target_dir = "../approved_pdf/";
			$target_file = $target_dir . basename($file);
			$fileType = pathinfo($target_file,PATHINFO_EXTENSION);	
			$items = explode(",",$_GET['myCheckboxes']);
			$user_id=$_SESSION['id'];
			$interaction_date=date('Y-m-d H:i:s');
			$today=date('Y-m-d');
			$str2 = date('Y-m-d', strtotime('-6 days', strtotime($today))); 
			move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
			if($myDate>=$str2 && $myDate<=$today){
				if(file_exists($target_dir.$file)){
					foreach($items as $i){


						$sql_chk = "SELECT * FROM approved_item where so_number = '$so_number' and item_number = '$i'";
						$query_chk = $con->query($sql_chk);

						if($query_chk->num_rows < 1){
							$sql = "UPDATE item SET date_approve = '$myDate',cust_approve = 'yes',approved_dateinput = '$interaction_date' WHERE item_number = '$i' and so_number = '$so_number'";
							$sql1 = "INSERT INTO approved_item (ref_num, so_number, item_number, date,pdf_file) VALUES ('$reference', '$so_number', '$i', '$myDate','$file')";
							$sql2 = "UPDATE item SET is_New = 'yes' WHERE item_number = '$i' and so_number = '$so_number'";
							mysqli_query($con,$sql2);
							mysqli_query($con,$sql1);

							$user_interact = "INSERT INTO user_interaction(user_id,so_number,item_number,last_updated,interaction_type) VALUES ('$user_id','$so_number','$i','$interaction_date','approving so item')";
							mysqli_query($con,$user_interact);

							$log_forapproval = "INSERT INTO log_forapproval(so_number,item_number,input_by,input_date) VALUES ('$so_number','$i','$user_id','$interaction_date')";
							mysqli_query($con,$log_forapproval);
							
							$acctg_dp_date = selectDpdate($con,$i,$so_number);
							if($acctg_dp_date!=''||$acctg_dp_date!=NULL){
								//query to insert user interaction data
									$date_approved = strtotime($myDate);
									$date_selected = strtotime($acctg_dp_date);
									$lt = get_lead_time($con,$i,$so_number);
									//$dp_date = selectDpdate($con,$item_num,$so_number);
									if($date_approved>$date_selected){
										setDeliveryWeek($con,$lt,$myDate,$i,$so_number);
									}else if($date_approved<$date_selected){
										setDeliveryWeek($con,$lt,$acctg_dp_date,$i,$so_number);
									}else if($date_approved==$date_selected){
										setDeliveryWeek($con,$lt,$acctg_dp_date,$i,$so_number);
									}
							}
							if(mysqli_query($con,$sql)){
								echo 1;
								
							}
						}
						

					
					}	
				}else{
					echo 2;
				}
			}else{
				$err=true;
			}
		}
		if($err){
			echo "Your approved date must not be greater than today's date and not less than 7 days before the date today";
		}else{
			$err=false;
		}
	
	}
	function cleanVariable($con,$data){
		$data = str_replace("/","",$data);
		$data = str_replace('""',"",$data);
		$data = str_replace('&',"",$data);
		$data = str_replace('^',"",$data);
		$data = str_replace('<',"",$data);
		$data = str_replace('>',"",$data);
		$data = str_replace(',',"",$data);
		$data = str_replace('{',"",$data);
		$data = str_replace('}',"",$data);
		$data = str_replace('`',"",$data);
		$data = str_replace('*',"",$data);
		$data = str_replace('[',"",$data);
		$data = str_replace(']',"",$data);
		$data = str_replace('{',"",$data);
		$data = str_replace('}',"",$data);
		$data =  stripslashes($data);
		$data = strip_tags($data);
		$data = trim($data);
		$data = html_entity_decode($data);
		$data = mysqli_real_escape_string($con, $data);
		$data =  htmlspecialchars($data);
		return $data;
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

	function get_lead_time($con,$item,$so){
		$sql1 = "Select lead_time from item_lead_time WHERE item_number ='$item' and so_number = '$so'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];	
	}
?>
