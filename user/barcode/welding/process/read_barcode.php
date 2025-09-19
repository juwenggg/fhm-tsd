<?php
	session_start();
	if(isset($_SESSION['username'])&&$_SESSION['department']=="welding"){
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
									//echo 1;
								}else{
									//echo 4;
									$error = true;
									$error_code[]="The item is not yet released!";
									$error_barcode[] = $barcode;
								}
								
							}else{
								//alread scanned
								//echo 2;
								$error = true;
								$error_code[]="Data was already in!";
								$error_barcode[] = $barcode;
							}
						}else{
							//The item is not yet finish in metal forming!
							//echo 3;
							$error = true;
							$error_code[]="The item is not yet finish in metal forming";
							$error_barcode[] = $barcode;
						}
					}else{
						if($startDate==''||$startDate==NULL){
							if(checkIfIsset($con,$barcode)=='yes'){
									updateWelding($con,$barcode,$today);
									
									if(checkCombine($con,$barcode)=='yes'){
										updateCombineParts($con,$barcode);
									}
									//successfully updated
									//echo 1;
								}else{
									//echo 4;
									$error = true;
									$error_code[]="The item is not yet released!";
									$error_barcode[] = $barcode;
								}
						}else{
							//Already Scanned
							//echo 2;
							$error = true;
							$error_code[]="Data was already in!";
							$error_barcode[] = $barcode;
						}
					}
				}else{
					//Not exist in database
					//echo 0;
					$error = true;	
					$error_code[]="Barcode is not exist in database!";
					$error_barcode[] = $barcode;
				}
			}	
			
	
			
		}else{
			while($row1 = fgetcsv($docu)){
				$barcode1 = $row1[0];
				$sql_getCode1 = "Select isCombine,isMain from parts WHERE barcode = '$barcode1'";
				$res_code1 = mysqli_query($con,$sql_getCode1);
				$count1 = mysqli_num_rows($res_code1);
				$data1 = mysqli_fetch_row($res_code1);
				$isCombine = $data1[0];
				$isMain = $data1[1];
				if($count1!=0){
					if($isMain=='yes'){
						//if there are combination
						if(checkAllCombine($con,$barcode1)==ifFound($con,$barcode1)){
							if(ifAlreadyScan($con,$barcode1)==true){
								// 'Already Scanned!';
								//echo '2';
								$error = true;	
								$error_code[]="Data was already scanned!";
								$error_barcode[] = $barcode1;
								
							}else{
								$sqlGetSubParts = "Select barcode_parts from combine_parts WHERE barcode_main = '$barcode1'";
								$subpartQry = mysqli_query($con,$sqlGetSubParts);
								while($row2 = mysqli_fetch_assoc($subpartQry)){
									$barcode_parts = $row2['barcode_parts'];
									updateEDate($con,$barcode_parts,$today);
									updateDestination($con,$barcode_parts);
								}
								updateDestination($con,$barcode1);
								//ok
								//echo 7;
							}
						}else{
							//incomplete parts
							//Error : Incomplete parts!';
							//echo 3;
							$error = true;	
							$error_code[]="Incomplete parts!";
							$error_barcode[] = $barcode1;
						}
					}else if($isCombine=="yes"){
						//echo 'Invalid barcode!';
						//echo 1;
						$error = true;	
						$error_code[]="Invalid Barcode!";
						$error_barcode[] = $barcode1;
					}else{
						if(ifExist($con,$barcode1)){
							//'existing';
							if(checkIFAlreadyIn($con,$barcode1)==true){
								//check if data are already in
								if(checkIfAlreadyOut($con,$barcode1)==true){
									//echo 'Barcode is already out!';
									//echo '4';
									$error = true;	
									$error_code[]="Barcode is Already Out!";
									$error_barcode[] = $barcode1;
								}else{
									updateEDate($con,$barcode1,$today);
									updateDestination($con,$barcode1);
									//ok
									//echo 7;
								}
							}else{
								//echo 'Barcode is not yet start!';
								//echo 5;
								$error = true;	
								$error_code[]="Barcode is not yet start!";
								$error_barcode[] = $barcode1;
							}
						}else{
							//echo 'Not Exist!';
							//echo 6;
							$error = true;	
							$error_code[]="Not Exist!";
							$error_barcode[] = $barcode1;
						}
					}
				
				}else{
					//not exist in database
					//echo 0;
					$error = true;	
					$error_code[]="Barcode is not exist in database!";
					$error_barcode[] = $barcode1;
				}
			}
		}
		
		if($error){
			$str = "1";
			echo $str."</br>";
			for($i=0;$i<count($error_barcode);$i++){
				echo $error_barcode[$i] . " : ".$error_code[$i]."</br>";
			}
		}	
		
		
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
	
		
		
	
		
?>


