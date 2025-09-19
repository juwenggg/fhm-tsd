<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		$mo_number = $_POST['mo_number'];
		$po_number = $_POST['po_number'];
		
		$sql = "DELETE from mo_po WHERE mo_number = '$mo_number' and po_number = '$po_number' ";
		$result = mysqli_query($con,$sql);
		if($result){
			echo 1;
		}
	}

