<?php
	session_start();
	if(isset($_SESSION['username'])&&$_SESSION['department']=="cad"){
	include("../../connection/connection.php");
		$user_id = $_SESSION['id'];
		$sql_checkSo = "SELECT ctrl_num FROM control_number  WHERE is_Disapprove ='yes' AND user_id = '$user_id' GROUP BY ctrl_num";
		$result = mysqli_query($con,$sql_checkSo);
		$count = mysqli_num_rows($result);
		echo $count;
	}

