<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		$sonum =  stripslashes($_POST['sonum']);
		$sonum = mysqli_real_escape_string($con, $sonum);
		$sql_checkSo = "SELECT so_number FROM so_number WHERE so_number = '$sonum'";
		$result = mysqli_query($con,$sql_checkSo);
		$count = mysqli_num_rows($result);
		echo $count;
	}		
		
	

