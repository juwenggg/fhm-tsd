<?php
	session_start();
	if(isset($_SESSION['username'])&&$_SESSION['department']=="conveyor"){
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
		
		if($type=="out"){
			while($row = fgetcsv($docu)){
				$barcode = $row[0];
				$sql_getCode = "Select * from conveyor WHERE barcode = '$barcode'";
				$res_code = mysqli_query($con,$sql_getCode);
				$count = mysqli_num_rows($res_code);
				$data = mysqli_fetch_row($res_code);
				$endDate = $data[5];
				$startDate = $data[4];
				if($count!=0){
					if($endDate==''||$endDate==NULL){
						if($startDate==''||$startDate==NULL){
							//echo 3;
							$error = true;
							$error_code[]="Barcode is not yes scan in!";
							$error_barcode[] = $barcode;
						}else{
							$sql = "UPDATE conveyor set end_date = '$today' WHERE barcode = '$barcode'";
							mysqli_query($con,$sql);
							$sql = "UPDATE barcode_destination set conveyor_scan = 'yes' WHERE barcode = '$barcode'";
							mysqli_query($con,$sql);
							//echo 1;
						}
					}else{
						//echo 2;
						$error = true;
						$error_code[]="Barcode is Already Out!";
						$error_barcode[] = $barcode;
					}
				}else{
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
				echo $error_barcode[$i] . " : ".$error_code[$i]."</br>";
			}
		}
		
}
	
	
?>


