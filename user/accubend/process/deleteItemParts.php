<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
		$i= 0;
		while(isset($_POST['itemParts'][$i])){
			$itemParts = $_POST['itemParts'][$i];
			$sql = "DELETE FROM item_parts WHERE barcode_parts = '$itemParts'";
			$result = mysqli_query($con,$sql);
			$update_sql = "Update parts set isSet = 'no' WHERE barcode = '$item_parts'";
			mysqli_query($con,$update_sql);
			$i++;
		}
	}
	