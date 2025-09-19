<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
		$i= 0;
		while(isset($_POST['item_parts'][$i])){
			$so_number = $_POST['so_number'];
			$ctrl = $_POST['ctrl'];
			$items = $_POST['items'];
			$item_parts = $_POST['item_parts'][$i];
			$setNumber = $_POST['setNumber'];
			
			$sql = "INSERT INTO item_parts(control_number,so_number,item_number,barcode_parts,set_number) VALUES ('$ctrl','$so_number','$items','$item_parts','$setNumber')";
			$result = mysqli_query($con,$sql);
			
			$update_sql = "Update parts set isSet = 'yes' WHERE barcode = '$item_parts'";
			mysqli_query($con,$update_sql);
			
			if(checkIfMain($con,$item_parts)=='yes'){
				$sqlGetIem = "Select barcode_parts from combine_parts WHERE barcode_main = '$item_parts'";
				$result_parts = mysqli_query($con,$sqlGetIem);
				while($row = mysqli_fetch_assoc($result_parts)){
					$barcode_parts = $row['barcode_parts'];
					
					$sqlUpdateSet = "Update parts set isSet = 'yes' WHERE barcode = '$barcode_parts'";
					mysqli_query($con,$sqlUpdateSet);
				}
					
				
			}
			
			
			$i++;
		}
	}
	function checkIfMain($con,$barcode){
		$sql1 = "SELECT isMain from parts WHERE barcode = '$barcode' ";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	