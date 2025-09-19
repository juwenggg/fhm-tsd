<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set("Asia/Manila");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		$today = date("Y-m-d");
		if(isset($_POST['process'])){
			$process = $_POST['process'];
			switch($process){
				case 1:
					$i= 0 ;
					while(isset($_POST['myCheckboxes'][$i])){
						
						$id =  $_POST['myCheckboxes'][$i];
						$sql = "UPDATE boc SET is_accept='yes',date_accepted = '$date' WHERE boc_id = '$id'";
						$con->query($sql);
						$i++;
					}
				break;
				case 2:
					$i= 0 ;
					while(isset($_POST['myCheckboxes'][$i])){
						
						$id =  $_POST['myCheckboxes'][$i];
						$sql = "UPDATE bom SET is_accept='yes',date_accepted = '$date' WHERE bom_id = '$id'";
						$con->query($sql);
						$i++;
					}
				break;
			}
			
		}
		/*$so = $_POST['so_number'];
		$item = $_POST['item_number'];
		$date = date('y-m-d');
		$sql_checkSo = "UPDATE boc SET is_accept='yes',date_accepted = '$date' WHERE item_number = '$item' AND so_number = '$so' ";
		$result = mysqli_query($con,$sql_checkSo);
		if($result){
			echo 1;
		}*/
	}
