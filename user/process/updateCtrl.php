<?php
	session_start();
	include("../../connection/connection.php");
		$ctrl_num = $_POST['ctrl_num'];
		$remarks = $_POST['remarks'];
		$date = date('y-m-d');
		$sql = "update control_number set mfg_remarks = '$remarks', date = '$date', is_Disapprove = 'no' WHERE ctrl_num = '$ctrl_num'";
		if(mysqli_query($con,$sql)){
			echo '1';
		}
	
		
		
	
		
?>
