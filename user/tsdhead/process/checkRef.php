<?php 
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsdhead"){
		$ref_num = $_POST['reference'];
		$sql1 = "SELECT ref_num from approved_item WHERE ref_num = '$ref_num'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		 echo  $data[0];
	}

