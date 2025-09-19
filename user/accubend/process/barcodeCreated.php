<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
		$ctrl_num = stripslashes($_POST['ctrl_number']);
		$ctrl_num = mysqli_real_escape_string($con,$ctrl_num);
		
		$sql = "UPDATE control_number set isBarcode_Created = '0' WHERE 
ctrl_num = '$ctrl_num'";

		if(mysqli_query($con,$sql)){
			echo 1;
		}
	}
		
	

	
		
?>

