<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="mfg"){
		$remarks = $_POST['remarks'];
		$ctrl = $_POST['ctrl'];
		$user = $_SESSION['id'];
		$date = date('y-m-d');
		
		
		$sql = "UPDATE control_number SET  mfg_remarks = '$remarks',is_Disapprove = 'yes',date_Disapprove = '$date',disapproved_By='$user' WHERE ctrl_num = '$ctrl' ";
		if(mysqli_query($con,$sql)){
			echo '1';
		}
	}