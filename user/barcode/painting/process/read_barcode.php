<?php
	session_start();
	if(isset($_SESSION['username'])&&$_SESSION['department']=="painting"){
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
									//echo 0;
								}else{
									//echo 8;
									$error = true;
									$error_code[]="This barcode is not yet release!";
									$error_barcode[] = $barcode;
								}
							}else{
								//echo 'Oops, this barcode was already scanned!';
								//echo 1;
								$error = true;
								$error_code[]="Oops, this barcode was already scanned!";
								$error_barcode[] = $barcode;
							}
							
						}else if($metal_scan=='no'&&$welding_scan=='no'){
							//not yet started!
							//echo 'This barcode is not yet scan in Metal and Welding process!';
							//echo 3;
								$error = true;
								$error_code[]="This barcode is not yet scan in Metal and Welding process!";
								$error_barcode[] = $barcode;							
						}else if($metal_scan=='no'){
							//not yet started!
							//echo 'This barcode is not yet scan in Metal!';	
							//echo 4;
							$error = true;
							$error_code[]="This barcode is not yet scan in Metal!";
							$error_barcode[] = $barcode;
						}else if($metal_scan=='yes'&&$welding_scan=='no'){
							//not yet started!
							//echo 'This barcode is not yet scan in Welding process!';	
							//echo 5;
							$error = true;
							$error_code[]="This barcode is not yet scan in Welding process!";
							$error_barcode[] = $barcode;
						}
					}else if($metal_process=='no'&&$welding_process=='yes'){
						if($welding_scan=='yes'){
							//scan
							if($startDate==''||$startDate==NULL){
								if(checkIfIsset($con,$barcode)=='yes'){
									updatePainting($con,$barcode,$today);
									//echo 0;
								}else{
									//echo 8;
									$error = true;
									$error_code[]="This barcode is not yet release!";
									$error_barcode[] = $barcode;
								}
							}else{
								//echo 'Oops, this barcode was already scanned!';
								//echo 1;
								$error = true;
								$error_code[]="Oops, this barcode was already scanned!";
								$error_barcode[] = $barcode;
							}
						}else{
							//echo 'This barcode is not yet scan in Welding process!';	
							//echo 6;
							$error = true;
							$error_code[]="This barcode is not yet scan in Welding process!";
							$error_barcode[] = $barcode;
						}
					}else if($metal_process=='yes'&&$welding_process=='no'){
						if($metal_scan=='yes'){
							if($startDate==''||$startDate==NULL){
								if(checkIfIsset($con,$barcode)=='yes'){
									updatePainting($con,$barcode,$today);
									//echo 0;
								}else{
									//echo 8;
									$error = true;
									$error_code[]="This barcode is not yet release!";
									$error_barcode[] = $barcode;
								}
							}else{
								//echo 'Oops, this barcode was already scanned!';
								//echo 1;
								$error = true;
								$error_code[]="Oops, this barcode was already scanned!";
								$error_barcode[] = $barcode;
							}
						}else{
							//echo 'This barcode is not yet scan in Metal!';
							//echo 7;
							$error = true;
							$error_code[]="This barcode is not yet scan in Metal!";
							$error_barcode[] = $barcode;
						}
					}else if($metal_process=='no'&&$welding_process=='no'){
						if($startDate==''||$startDate==NULL){
							if(checkIfIsset($con,$barcode)=='yes'){
									updatePainting($con,$barcode,$today);
								//echo 0;
							}else{
								//echo 8;
								$error = true;
								$error_code[]="This barcode is not yet release!";
								$error_barcode[] = $barcode;
							}
						}else{
							//echo 'Oops, this barcode was already scanned!';
							//echo 1;
							$error = true;
							$error_code[]="Oops, this barcode was already scanned!";
							$error_barcode[] = $barcode;
							
						}
					}
				}else{
					//Not exist in database
					//echo 2;
					$error = true;
					$error_code[]="Not Exist in database!";
					$error_barcode[] = $barcode;
				}
			}
				
		}else if($type=="out"){
			while($row1 = fgetcsv($docu)){
				$barcode1 = $row1[0];
				$sql_getCode1 = "Select * from painting WHERE barcode = '$barcode1'";
				$res_code1 = mysqli_query($con,$sql_getCode1);
				$count1 = mysqli_num_rows($res_code1);
				$data1 = mysqli_fetch_row($res_code1);
				$endDate1 = $data1[5];
				$startDate1 = $data1[4];
				if($count1!=0){
					if($endDate1==''||$endDate1==NULL){
						if($startDate1==''||$startDate1==NULL){
							//echo 3;
							$error = true;
							$error_code[]="Barcode should be Scan In before it will out in the system!";
							$error_barcode[] = $barcode1;
						}else{
							$sql2 = "UPDATE painting set end_date = '$today' WHERE barcode = '$barcode1'";
							mysqli_query($con,$sql2);
							$sql3 = "UPDATE barcode_destination set painting_scan = 'yes' WHERE barcode = '$barcode1'";
							mysqli_query($con,$sql3);
							//echo 1;
						}
					}else{
						//echo 2;
						$error = true;
						$error_code[]="Barcode was already scanned!";
						$error_barcode[] = $barcode1;
					}
				}else{
					//echo 0;
					$error = true;
					$error_code[]="Barcode is not exist in database!";
					$error_barcode[] = $barcode1;
				}
			}
		}else{
			while($row2 = fgetcsv($docu)){
				$barcode2 = $row2[0];
				$sql_getCode2 = "Select * from painting WHERE barcode = '$barcode2'";
				$res_code2 = mysqli_query($con,$sql_getCode2);
				$count2 = mysqli_num_rows($res_code2);
				$data2 = mysqli_fetch_row($res_code2);
				$endDate2 = $data2[5];
				$startDate2 = $data2[4];
				if($count2!=0){
					if($startDate2==''||$startDate2==NULL){
						//echo 'Barcode should scan in!';
						//echo 2;
						$error = true;
						$error_code[]="Barcode should scan in!";
						$error_barcode[] = $barcode2;
					}else{
						if($endDate2==''||$endDate2==NULL){
							$sql4 = "UPDATE painting set end_date = '$today' WHERE barcode = '$barcode2'";
							mysqli_query($con,$sql4);
							$sql5 = "UPDATE barcode_destination set painting_scan = 'yes' WHERE barcode = '$barcode2'";
							mysqli_query($con,$sql5);
							$so_number =  getSoNumber($con,$barcode2);
							$control_number = getControlNumber($con,$barcode2);
							$sql6 = "INSERT INTO conveyor (barcode,so_number,control_number,start_date) VALUES ('$barcode2','$so_number','$control_number','$today')";
							mysqli_query($con,$sql6);
							$sql7 = "UPDATE barcode_destination set conveyor_process = 'yes' WHERE barcode = '$barcode2'";
							mysqli_query($con,$sql7);
							
							//echo 1;
						}else{
							//echo 'The item cant move to conveyor!';
							//echo 3;
							$error = true;
							$error_code[]="The item cant move to conveyor!";
							$error_barcode[] = $barcode2;
						}
					}
				}else{
					//echo 0;
					$error = true;
					$error_code[]="Barcode is not exist in database!";
					$error_barcode[] = $barcode2;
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
	function getSoNumber($con,$barcode){
		$sql = "Select so_number from parts WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		return $rs[0];
	}
	function getControlNumber($con,$barcode){
		$sql = "Select control_number from parts WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		return $rs[0];
	}
	
?>


