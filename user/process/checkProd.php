<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$prod_line =  strtoupper($_POST['prod_line']);
		//$prod_line = mysqli_real_escape_string($con, $prod_line);
		$sql_checkSo = "SELECT prod_line FROM production_line WHERE prod_line = '$prod_line'";
		$result = mysqli_query($con,$sql_checkSo);
		$data = mysqli_fetch_row($result);
		echo $data[0];
	}
