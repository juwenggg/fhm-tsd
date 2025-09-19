<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set("Asia/Manila");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="qa"){
		if(isset($_POST['qaqty'])&&isset($_POST['pic'])&&isset($_POST['ctrl_num']))
		$qaqty = $_POST['qaqty'];
		$pic = $_POST['pic'];
		$ctrl_num = $_POST['ctrl_num'];
		$date = date('y-m-d');
		$date_input = date('Y-m-d H:i:s');
		
		$sql = "UPDATE 	fpft SET fpft_actual ='$qaqty',pic = '$pic',date = '$date',date_input = '$date_input' WHERE ctrl_num = '$ctrl_num'";
		if(mysqli_query($con,$sql)){
			echo '1';
		}
	}