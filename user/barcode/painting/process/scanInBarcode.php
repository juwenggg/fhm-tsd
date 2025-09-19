<?php
	session_start();
	include("../../../../connection/connection.php");
	date_default_timezone_set('Asia/Manila');
	$barcode = $_POST['barcode'];
	$today = date('Y-m-d H:i:s');
	
	$sql_getCode = "Select * from painting WHERE barcode = '$barcode'";
	$res_code = mysqli_query($con,$sql_getCode);
	$count = mysqli_num_rows($res_code);
	$data = mysqli_fetch_row($res_code);
	$startDate = $data[4];
	if($count!=0){
		$sql = "Select metal_process, metal_scan,welding_process,welding_scan from barcode_destination WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		$metal_process = $rs[0];
		$metal_scan = $rs[1];
		$welding_process = $rs[2];
		$welding_scan = $rs[3];
		
		if($metal_process=='yes'&&$welding_process=='yes'){
			if($metal_scan=='yes'&&$welding_scan=='yes'){
				//scan
				if($startDate==''||$startDate==NULL){
					if(checkIfIsset($con,$barcode)=='yes'){
						updatePainting($con,$barcode,$today);
						echo 0;
					}else{
						echo 8;
					}
				}else{
					//echo 'Oops, this barcode was already scanned!';
					echo 1;
				}
				
			}else if($metal_scan=='no'&&$welding_scan=='no'){
				//not yet started!
				//echo 'This barcode is not yet scan in Metal and Welding process!';
				echo 3;	
			}else if($metal_scan=='no'){
				//not yet started!
				//echo 'This barcode is not yet scan in Metal!';	
				echo 4;
			}else if($metal_scan=='yes'&&$welding_scan=='no'){
				//not yet started!
				//echo 'This barcode is not yet scan in Welding process!';	
				echo 5;
			}
		}else if($metal_process=='no'&&$welding_process=='yes'){
			if($welding_scan=='yes'){
				//scan
				if($startDate==''||$startDate==NULL){
					if(checkIfIsset($con,$barcode)=='yes'){
						updatePainting($con,$barcode,$today);
						echo 0;
					}else{
						echo 8;
					}
				}else{
					//echo 'Oops, this barcode was already scanned!';
					echo 1;
				}
			}else{
				//echo 'This barcode is not yet scan in Welding process!';	
				echo 6;
			}
		}else if($metal_process=='yes'&&$welding_process=='no'){
			if($metal_scan=='yes'){
				if($startDate==''||$startDate==NULL){
					if(checkIfIsset($con,$barcode)=='yes'){
						updatePainting($con,$barcode,$today);
						echo 0;
					}else{
						echo 8;
					}
				}else{
					//echo 'Oops, this barcode was already scanned!';
					echo 1;
				}
			}else{
				//echo 'This barcode is not yet scan in Metal!';
				echo 7;	
			}
		}else if($metal_process=='no'&&$welding_process=='no'){
			if($startDate==''||$startDate==NULL){
				if(checkIfIsset($con,$barcode)=='yes'){
						updatePainting($con,$barcode,$today);
					echo 0;
				}else{
					echo 8;
				}
			}else{
				//echo 'Oops, this barcode was already scanned!';
				echo 1;
			}
		}
	}else{
		//Not exist in database
		echo 2;
	}
	
	function updatePainting($con,$barcode,$date){
		$sql = "UPDATE painting set start_date = '$date' WHERE barcode = '$barcode'";
		mysqli_query($con,$sql);
	}
	function checkIfIsset($con,$barcode){
		$sql = "Select isSet from parts WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		return $rs[0];
	}

	
	
	
	