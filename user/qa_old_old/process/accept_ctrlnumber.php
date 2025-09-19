<?php
	session_start();
	include("../../../connection/connection.php");
		$ctrl_number = stripslashes($_POST['ctrl_number']);
		$remarks = stripslashes($_POST['remarks']);
		$user = $_SESSION['username'];
		$date = date("Y-m-d");
		$data = "yes";
		$sql = "UPDATE control_number SET is_approved='$data',mfg_approved='$user',mfg_remarks='$remarks',mfg_dateapproved='$date' WHERE ctrl_num='$ctrl_number'";
		if(mysqli_query($con,$sql)){
			header("location:../accept_ctrlnum.php");
		 }
		

		
?>

