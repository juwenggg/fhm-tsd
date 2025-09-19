<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="cad"){
		$ctrl_num = stripslashes($_POST['ctrl_num']);
		$sql_checkSo = "SELECT ctrl_num FROM control_number WHERE ctrl_num='$ctrl_num'";
		$result = mysqli_query($con,$sql_checkSo);
		$data = mysqli_fetch_row($result);
		echo $data[0];
	}
	
?>
