<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set("Asia/Manila");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="planner"){		
			$id = $_POST['id'];
			$sql1 = "SELECT password from user  WHERE user_id = '$id'";
			$result1 = mysqli_query($con,$sql1);
			$data = mysqli_fetch_row($result1);
	 		echo $data[0];
	}
	?>