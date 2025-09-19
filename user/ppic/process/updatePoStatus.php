<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		$po_number = $_POST['po_number'];
		$po_status = $_POST['po_status'];
		$remarks = $_POST['remarks'];
		$sql_checkSo = "update po_number set remarks = '$remarks' , status = '$po_status' WHERE po_number = '$po_number'";
		$result = mysqli_query($con,$sql_checkSo);
		if($result){
			echo 1;
		}
	}
		

