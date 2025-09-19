<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set('Asia/Manila');
	if(isset($_SESSION['username'])&&$_SESSION['department']=="warehouse"){
		if(isset($_POST['m'])){
			$m = $_POST['m'];
			
			$sql = "DELETE FROM merchandising WHERE m_id = '$m'";
			if(mysqli_query($con,$sql)){
				echo 1;
			}
		}
	}
				
?>