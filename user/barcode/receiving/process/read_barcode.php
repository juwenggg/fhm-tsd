<?php
	session_start();
	if(isset($_SESSION['username'])&&$_SESSION['department']=="receiving"){
	include("../../../../connection/connection.php");
	date_default_timezone_set('Asia/Manila');
		$today = date('Y-m-d H:i:s');
		$file=$_FILES["file_data"]["name"];
		$docu = fopen($_FILES["file_data"]["tmp_name"],'r');
		$type = $_POST['transaction_type'];
		fgetcsv($docu);
		$error = false;
		$error_code = array();
		$error_barcode = array();
		
		if($type=="in"){
			while($row = fgetcsv($docu)){
				$barcode = $row[0];
				$sql_getCode = "Select * from receiving WHERE barcode = '$barcode'";
				$res_code = mysqli_query($con,$sql_getCode);
				$count = mysqli_num_rows($res_code);
				$data = mysqli_fetch_row($res_code);
				$receive_date = $data[4];
				if($count!=0){
					$sql = "Select * from barcode_destination WHERE barcode = '$barcode'";
					$qry = mysqli_query($con,$sql);
					$rs = mysqli_fetch_row($qry);
					$metal_process = $rs[2];
					$metal_scan = $rs[3];
					$welding_process = $rs[4];
					$welding_scan = $rs[5];
					$painting_process = $rs[6];
					$painting_scan	= $rs[7];
					$conveyor_process = $rs[8];
					$conveyor_scan = $rs[9];
					//echo $barcode;
					//echo $barcode ."---------------".$metal_process.' '.$metal_scan.' '.$welding_process.' '.$welding_scan.' '.$painting_process.' '.$painting_scan.' '.$conveyor_process.' '.$conveyor_scan.'<br/>';
					if($metal_process=='yes'&&$welding_process=='yes'&&$painting_process=='yes'&&$conveyor_process=='yes'){
						if($metal_scan=='yes'&&$welding_scan=='yes'&&$painting_scan=='yes'&&$conveyor_scan=='yes'){
							//scan
							if($receive_date==""||$receive_date==NULL){
								if(checkIfIsset($con,$barcode)=='yes'){
									updateReceiving($con,$barcode,$today);
									//echo 2;
									
								}else{
									//echo 4;
									$error = true;
									$error_code[]="The barcode is not yes released!";
									$error_barcode[] = $barcode;
								}
							}else{
								//echo 1;
								$error = true;
								$error_code[]="Barcode was already received!";
								$error_barcode[] = $barcode;
							}
							
						}else{
							//echo 3;
							$error = true;
							$error_code[]="'Error :The item is not yet scan in other process";
							$error_barcode[] = $barcode;
						}
					}else if($metal_process=='no'&&$welding_process=='yes'&&$painting_process=='yes'&&$conveyor_process=='yes'){
						if($metal_scan=='no'&&$welding_scan=='yes'&&$painting_scan=='yes'&&$conveyor_scan=='yes'){
							//scan
							if($receive_date==""||$receive_date==NULL){
								if(checkIfIsset($con,$barcode)=='yes'){
									updateReceiving($con,$barcode,$today);
									//echo 2;
								}else{
									//echo 4;
									$error = true;
									$error_code[]="The barcode is not yes released!";
									$error_barcode[] = $barcode;
								}
							}else{
								//echo 1;
								$error = true;
								$error_code[]="Barcode was already received!";
								$error_barcode[] = $barcode;
							}
						
						}else{
							//echo 3;
							$error = true;
							$error_code[]="Error :The item is not yet scan in other process";
							$error_barcode[] = $barcode;
						}
					}else if($metal_process=='no'&&$welding_process=='no'&&$painting_process=='yes'&&$conveyor_process=='yes'){
						if($metal_scan=='no'&&$welding_scan=='no'&&$painting_scan=='yes'&&$conveyor_scan=='yes'){
							//scan 
							if($receive_date==""||$receive_date==NULL){
								if(checkIfIsset($con,$barcode)=='yes'){
									updateReceiving($con,$barcode,$today);
									//echo 2;
								}else{
									//echo 4;
									$error = true;
									$error_code[]="The barcode is not yes released!";
									$error_barcode[] = $barcode;
								}
							}else{
								//echo 1;
								$error = true;
								$error_code[]="Barcode was already received!";
								$error_barcode[] = $barcode;
							}
							
						}else{
							//echo 3;
							$error = true;
							$error_code[]="Error :The item is not yet scan in other process";
							$error_barcode[] = $barcode;
						}
					}else if($metal_process=='no'&&$welding_process=='no'&&$painting_process=='yes'&&$conveyor_process=='no'){
						if($metal_scan=='no'&&$welding_scan=='no'&&$painting_scan=='yes'&&$conveyor_scan=='no'){
							//scan 
							if($receive_date==""||$receive_date==NULL){
								if(checkIfIsset($con,$barcode)=='yes'){
									updateReceiving($con,$barcode,$today);
									//echo 2;
								}else{
									//echo 4;
									$error = true;
									$error_code[]="The barcode is not yes released!";
									$error_barcode[] = $barcode;
								}
							}else{
								//echo 1;
								$error = true;
								$error_code[]="Barcode was already received!";
								$error_barcode[] = $barcode;
							}
						}else{
							//echo 3;
							$error = true;
							$error_code[]="Error :The item is not yet scan in other process";
							$error_barcode[] = $barcode;
						}
					}else if($metal_process=='no'&&$welding_process=='yes'&&$painting_process=='yes'&&$conveyor_process=='no'){
						if($metal_scan=='no'&&$welding_scan=='yes'&&$painting_scan=='yes'&&$conveyor_scan=='no'){
							//scan 
							if($receive_date==""||$receive_date==NULL){
								if(checkIfIsset($con,$barcode)=='yes'){
									updateReceiving($con,$barcode,$today);
									//echo 2;
								}else{
									//echo 4;
									$error = true;
									$error_code[]="The barcode is not yes released!";
									$error_barcode[] = $barcode;
								}
							}else{
								//echo 1;
								$error = true;
								$error_code[]="Barcode was already received!";
								$error_barcode[] = $barcode;
							}
							
						}else{
							//echo 3;
							$error = true;
							$error_code[]="Error :The item is not yet scan in other process";
							$error_barcode[] = $barcode;
						}
					}else if($metal_process=='yes'&&$welding_process=='yes'&&$painting_process=='yes'&&$conveyor_process=='no'){
						if($metal_scan=='yes'&&$welding_scan=='yes'&&$painting_scan=='yes'&&$conveyor_scan=='no'){
							//scan 
							if($receive_date==""||$receive_date==NULL){
								if(checkIfIsset($con,$barcode)=='yes'){
									updateReceiving($con,$barcode,$today);
									//echo 2;
								}else{
									//echo 4;
									$error = true;
									$error_code[]="The barcode is not yes released!";
									$error_barcode[] = $barcode;
								}
							}else{
								//echo 1;
								$error = true;
								$error_code[]="Barcode was already received!";
								$error_barcode[] = $barcode;
							}
						}else{
							//echo 3;
							$error = true;
							$error_code[]="Error :The item is not yet scan in other process";
							$error_barcode[] = $barcode;
						}
					}else if($metal_process=='yes'&&$welding_process=='yes'&&$painting_process=='no'&&$conveyor_process=='no'){
						if($metal_scan=='yes'&&$welding_scan=='yes'&&$painting_scan=='no'&&$conveyor_scan=='no'){
							//scan 
							if($receive_date==""||$receive_date==NULL){
								if(checkIfIsset($con,$barcode)=='yes'){
									updateReceiving($con,$barcode,$today);
									//echo 2;
								}else{
									//echo 4;
									$error = true;
									$error_code[]="The barcode is not yes released!";
									$error_barcode[] = $barcode;
								}
							}else{
								//echo 1;
								$error = true;
								$error_code[]="Barcode was already received!";
								$error_barcode[] = $barcode;
							}
						}else{
							//echo 3;
							$error = true;
							$error_code[]="Error :The item is not yet scan in other process";
							$error_barcode[] = $barcode;
						}
					}else if($metal_process=='yes'&&$welding_process=='no'&&$painting_process=='no'&&$conveyor_process=='no'){
						if($metal_scan=='yes'&&$welding_scan=='no'&&$painting_scan=='no'&&$conveyor_scan=='no'){
							//scan 
							if($receive_date==""||$receive_date==NULL){
								if(checkIfIsset($con,$barcode)=='yes'){
									updateReceiving($con,$barcode,$today);
									//echo 2;
								}else{
									//echo 4;
									$error = true;
									$error_code[]="The barcode is not yes released!";
									$error_barcode[] = $barcode;
								}
							}else{
								//echo 1;
								$error = true;
								$error_code[]="Barcode was already received!";
								$error_barcode[] = $barcode;
							}
						}else{
							//echo 3;
							$error = true;
							$error_code[]="Error :The item is not yet scan in other process";
							$error_barcode[] = $barcode;
						}
					}else if($metal_process=='yes'&&$welding_process=='no'&&$painting_process=='yes'&&$conveyor_process=='yes'){
						if($metal_scan=='yes'&&$welding_scan=='no'&&$painting_scan=='yes'&&$conveyor_scan=='yes'){
							//scan 
							if($receive_date==""||$receive_date==NULL){
								if(checkIfIsset($con,$barcode)=='yes'){
									updateReceiving($con,$barcode,$today);
									//echo 2;
								}else{
									//echo 4;
									$error = true;
									$error_code[]="The barcode is not yes released!";
									$error_barcode[] = $barcode;
								}
							}else{
								//echo 1;
								$error = true;
								$error_code[]="Barcode was already received!";
								$error_barcode[] = $barcode;
							}
							
						}else{
							//echo 3;
							$error = true;
							$error_code[]="Error :The item is not yet scan in other process";
							$error_barcode[] = $barcode;
						}
					}else if($metal_process=='no'&&$welding_process=='yes'&&$painting_process=='no'&&$conveyor_process=='no'){
						if($metal_scan=='no'&&$welding_scan=='yes'&&$painting_scan=='no'&&$conveyor_scan=='no'){
							//scan 
							if($receive_date==""||$receive_date==NULL){
								if(checkIfIsset($con,$barcode)=='yes'){
									updateReceiving($con,$barcode,$today);
									//echo 2;
								}else{
									//echo 4;
									$error = true;
									$error_code[]="The barcode is not yes released!";
									$error_barcode[] = $barcode;
								}
							}else{
								//echo 1;
								$error = true;
								$error_code[]="Barcode was already received!";
								$error_barcode[] = $barcode;
							}
						}else{
							//echo 3;
							$error = true;
							$error_code[]="Error :The item is not yet scan in other process";
							$error_barcode[] = $barcode;
						}
					}else if($metal_process=='no'&&$welding_process=='no'&&$painting_process=='yes'&&$conveyor_process=='no'){
						if($metal_scan=='no'&&$welding_scan=='no'&&$painting_scan=='yes'&&$conveyor_scan=='no'){
							//scan 
							if($receive_date==""||$receive_date==NULL){
								if(checkIfIsset($con,$barcode)=='yes'){
									updateReceiving($con,$barcode,$today);
									//echo 2;
								}else{
									//echo 4;
									$error = true;
									$error_code[]="The barcode is not yes released!";
									$error_barcode[] = $barcode;
								}
							}else{
								//echo 1;
								$error = true;
								$error_code[]="Barcode was already received!";
								$error_barcode[] = $barcode;
							}
						}else{
							//echo 3;
							$error = true;
							$error_code[]="Error :The item is not yet scan in other process";
							$error_barcode[] = $barcode;
						}
					}else if($metal_process=='yes'&&$welding_process=='no'&&$painting_process=='yes'&&$conveyor_process=='no'){
						if($metal_scan=='yes'&&$welding_scan=='no'&&$painting_scan=='yes'&&$conveyor_scan=='no'){
							//scan 
							if($receive_date==""||$receive_date==NULL){
								if(checkIfIsset($con,$barcode)=='yes'){
									updateReceiving($con,$barcode,$today);
									//echo 2;
								}else{
									//echo 4;
									$error = true;
									$error_code[]="The barcode is not yes released!";
									$error_barcode[] = $barcode;
								}
							}else{
								//echo 1;
								$error = true;
								$error_code[]="Barcode was already received!";
								$error_barcode[] = $barcode;
							}
						}else{
							//echo 3;
							$error = true;
							$error_code[]="Error :The item is not yet scan in other process";
							$error_barcode[] = $barcode;
						}
					}
												
				}
				else{
					//Not exist in database
					//echo 0;
					$error = true;
					$error_code[]="Barcode is not exist in database!";
					$error_barcode[] = $barcode;
				}
			}
		}
		if($error){
			$str = "1";
			echo $str."</br>";
			for($i=0;$i<count($error_barcode);$i++){
				echo $error_barcode[$i] . " : ".$error_code[$i].'</br>';
			}
		}
		
		
		
		
		
		
}
/*************FUNCTION*****************/
		function updateReceiving($con,$barcode,$date){
		$sql = "UPDATE receiving set receive_date = '$date' WHERE barcode = '$barcode'";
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
	
?>


