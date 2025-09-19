<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
		$i= 0;
		while(isset($_POST['parts'][$i])){
			$itemParts = $_POST['parts'][$i];
			$sql = "SELECT barcode_key from parts WHERE barcode = '$itemParts'";
			$result = mysqli_query($con,$sql);
			$barcode_key = mysqli_fetch_row($result);
			$part = $barcode_key[0];
			
			$delete = "Delete from parts WHERE barcode_key = '".$part."'";
			mysqli_query($con,$delete);
			
			
			
			
			$i++;
		}
	}
	