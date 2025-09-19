<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="planner"){
		$sql = "SELECT COUNT(temp_d) FROM planning WHERE  is_mfg_plan = 0 and date_created > DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
		$query = mysqli_query($con,$sql);
		$row = mysqli_fetch_row($query);
		echo $row[0];
		
	}