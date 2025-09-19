<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="qa"){
		$ctrl = $_POST['ctrl'];
		
		$sql = "Select ctrl_num from fpft WHERE ctrl_num = '$ctrl'";
		$result1 = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($result1);
		echo $data[0];
	}
	
	