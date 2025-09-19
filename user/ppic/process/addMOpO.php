<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		$poNumberList = $_POST['poNumberList'];
		$mo_num = $_POST['mo_num'];
		
		$sql = "INSERT INTO mo_po(mo_number,po_number) VALUES ('$mo_num','$poNumberList')";
		$query = mysqli_query($con,$sql);
		if($sql){
			echo 1;
		}else{
			echo 2;
		}
	}
	