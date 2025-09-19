<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
		$drnum = $_POST['drnum'];
		$si_num = $_POST['si_num'];
		$so_num = $_POST['so_num'];
		$date = date('y-m-d');
		$person = $_SESSION['username'];
			
		$sql = "INSERT INTO sales_invoice (si_number, dr_number, si_date, accountant,so_number) VALUES ('$si_num', '$drnum', '$date', '$person', '$so_num')";
		if(mysqli_query($con,$sql)){
			echo '1';
		}
	}
	