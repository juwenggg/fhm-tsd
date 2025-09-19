<?php
	session_start();
	include("../../../../connection/connection.php");
	date_default_timezone_set('Asia/Manila');
	$barcode = $_POST['barcode'];
	$today = date('Y-m-d H:i:s');
	
	$sql_getCode = "Select * from welding WHERE barcode = '$barcode'";
	$res_code = mysqli_query($con,$sql_getCode);
	$count = mysqli_num_rows($res_code);
	$data = mysqli_fetch_row($res_code);
	$startDate = $data[4];
	if($count!=0){
		$sql = "Select metal_process, metal_scan from barcode_destination WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		$process = $rs[0];
		$process_scan = $rs[1];
		
		if($process=='yes'){
			if($process_scan=='yes'){
				//scan
				if($startDate==''||$startDate==NULL){
					if(checkIfIsset($con,$barcode)=='yes'){
						updateWelding($con,$barcode,$today);
						
						if(checkCombine($con,$barcode)=='yes'){
							updateCombineParts($con,$barcode);
						}
						//successfully updated
						echo 1;
					}else{
						echo 4;
					}
					
				}else{
					//alread scanned
					echo 2;
				}
			}else{
				//The item is not yet finish in metal forming!
				echo 3;
			}
		}else{
			if($startDate==''||$startDate==NULL){
				if(checkIfIsset($con,$barcode)=='yes'){
						updateWelding($con,$barcode,$today);
						
						if(checkCombine($con,$barcode)=='yes'){
							updateCombineParts($con,$barcode);
						}
						//successfully updated
						echo 1;
					}else{
						echo 4;
					}
			}else{
				//Already Scanned
				echo 2;
			}
		}
	}else{
		//Not exist in database
		echo 0;
	}
	

	
	
	
	function updateWelding($con,$barcode,$date){
		$sql = "UPDATE welding set start_date = '$date' WHERE barcode = '$barcode'";
		mysqli_query($con,$sql);
	}
	function checkCombine($con,$barcode){
		$sql = "Select isCombine from parts WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		return $rs[0];
	}
	function updateCombineParts($con,$barcode){
		$sql = "UPDATE combine_parts set isFound = 'yes' WHERE barcode_parts = '$barcode'";
		mysqli_query($con,$sql);
	}
	function checkIfIsset($con,$barcode){
		$sql = "Select isSet from parts WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		return $rs[0];
	}
	
	