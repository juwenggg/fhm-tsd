<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		date_default_timezone_set('Asia/Manila');
		$mo_num = $_POST['mo_num'];
		$po_number = $_POST['po_number'];
		$remarks = $_POST['remarks'];
		$duedate = $_POST['duedate'];
		$date = date('y-m-d');
		$user = $_SESSION['id'];
		$status = 'ordered';
		
			$sql = "Insert into po_number (po_number,po_dueDate,remarks,status,addedBy) VALUES ('$po_number','$duedate','$remarks','$status','$user')";
			$query = mysqli_query($con,$sql);
			if($query){
				$sqlMoPo = "Insert into mo_po (mo_number,po_number) VALUES ('$mo_num','$po_number')";
				mysqli_query($con,$sqlMoPo);
				echo 1;
			}
	}
			

		