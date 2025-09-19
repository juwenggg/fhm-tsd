<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
		$i= 0;
		$create = false;
		while(isset($_POST['subparts'][$i])){
			$main_barcode = $_POST['main_barcode'];
			$subparts = $_POST['subparts'][$i];
			$ctrl = $_POST['ctrl'];
			$so_number = $_POST['so_number'];
			$sql = "INSERT INTO combine_parts(barcode_main,control_number,so_number,barcode_parts) VALUES ('$main_barcode','$ctrl','$so_number','$subparts')";
			$result = mysqli_query($con,$sql);
			if($result){
				$create = true;
			}
			$update_sql = "Update parts set isCombine = 'yes' WHERE barcode = '$subparts'";
			mysqli_query($con,$update_sql);
			$update_sql2 = "Update parts set isMain = 'yes' WHERE barcode = '$main_barcode'";
			mysqli_query($con,$update_sql2);
			$update_sql3 = "Update barcode_destination set welding_process = 'yes' WHERE barcode = '$main_barcode'";
			mysqli_query($con,$update_sql3);
			$i++;
		}
		if($create){
			echo '1';
		}
	}