<?php
	session_start();
	include("../../../../connection/connection.php");
	date_default_timezone_set('Asia/Manila');
	$barcode = $_POST['barcode'];
	$today = date('Y-m-d H:i:s');
	
	
	$sql_getCode = "Select isCombine,isMain from parts WHERE barcode = '$barcode'";
	$res_code = mysqli_query($con,$sql_getCode);
	$count = mysqli_num_rows($res_code);
	$data = mysqli_fetch_row($res_code);
	$isCombine = $data[0];
	$isMain = $data[1];
	if($count!=0){
		if($isMain=='yes'){
			//if there are combination
			if(checkAllCombine($con,$barcode)==ifFound($con,$barcode)){
				if(ifAlreadyScan($con,$barcode)==true){
					// 'Already Scanned!';
					echo '2';
					
				}else{
					$sqlGetSubParts = "Select barcode_parts from combine_parts WHERE barcode_main = '$barcode'";
					$subpartQry = mysqli_query($con,$sqlGetSubParts);
					while($row = mysqli_fetch_assoc($subpartQry)){
						$barcode_parts = $row['barcode_parts'];
						updateEDate($con,$barcode_parts,$today);
						updateDestination($con,$barcode_parts);
					}
					updateDestination($con,$barcode);
					//ok
					echo 7;
				}
			}else{
				//incomplete parts
				//Error : Incomplete parts!';
				echo 3;
			}
		}else if($isCombine=="yes"){
			//echo 'Invalid barcode!';
			echo 1;
		}else{
			if(ifExist($con,$barcode)){
				//'existing';
			  	if(checkIFAlreadyIn($con,$barcode)==true){
					//check if data are already in
					if(checkIfAlreadyOut($con,$barcode)==true){
						//echo 'Barcode is already out!';
						echo '4';
					}else{
						updateEDate($con,$barcode,$today);
						updateDestination($con,$barcode);
						//ok
						echo 7;
					}
				}else{
					//echo 'Barcode is not yet start!';
					echo 5;
				}
			}else{
				//echo 'Not Exist!';
				echo 6;
				
			}
		}
	
	}else{
		//not exist in database
		echo 0;
	}
	
	function ifExist($con,$barcode){
		$sql_getCode = "Select welding_id from welding WHERE barcode = '$barcode'";
		$res_code = mysqli_query($con,$sql_getCode);
		$count = mysqli_num_rows($res_code);
		if($count!=0){
			return true;
		}else{
			return false;
		}
		
	}
	function checkAllCombine($con,$barcode){
		$sql = "SELECT barcode_main FROM combine_parts WHERE barcode_main = '$barcode'";
		$query = mysqli_query($con,$sql);
		$count = mysqli_num_rows($query);
		if($count!=0){
			return $count;
		}
	}
	function ifFound($con,$barcode){
		$sql = "SELECT barcode_main FROM combine_parts WHERE barcode_main = '$barcode' AND isFound = 'yes'";
		$query = mysqli_query($con,$sql);
		$count = mysqli_num_rows($query);
		if($count!=0){
			return $count;
		}
	}
	function updateEDate($con,$barcode,$today){
		$sql = "Update welding SET end_date = '$today' WHERE barcode = '$barcode'";
		mysqli_query($con,$sql);
	}
	function updateDestination($con,$barcode){
		$sql = "Update barcode_destination SET welding_scan = 'yes' WHERE barcode = '$barcode'";
		mysqli_query($con,$sql);
	}
	function checkIfAlreadyOut($con,$barcode){
		$sql = "SELECT end_date FROM welding WHERE barcode = '$barcode'";
		$query = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($query);
		$endDate = $data[0];
		if($endDate==NULL || $endDate==''){
			return false;
		}else{
			return true;
		}
	}
	function checkIFAlreadyIn($con,$barcode){
		$sql = "SELECT start_date FROM welding WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($qry);
		$startDate = $data[0];
		if($startDate==NULL || $startDate==''){
			return false;
		}else{
			return true;
		}
	}
	function ifAlreadyScan($con,$barcode){
		$sql = "SELECT welding_scan FROM barcode_destination WHERE barcode = '$barcode'";
		$query = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($query);
		$isScan = $data[0];
		if($isScan=='no'){
			return false;
		}else{
			return true;
		}
	}
	
	