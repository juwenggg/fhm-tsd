<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="mfg"){
		$ctrl_number = stripslashes($_POST['ctrl']);
		$remarks = stripslashes($_POST['remarks']);
		$user = $_SESSION['username'];
		$userId = $_SESSION['id'];
		$date = date("Y-m-d");
		//$data = "yes";
		$sql = "UPDATE control_number SET is_approved='yes',mfg_approved='$user',mfg_remarks='$remarks',mfg_approvedBY='$userId',mfg_dateapproved='$date' WHERE ctrl_num='$ctrl_number'";
		if(mysqli_query($con,$sql)){
			echo 1;
		 }
	}

?>
