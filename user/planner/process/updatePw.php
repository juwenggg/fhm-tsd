<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="planner"){		
			$npw = $_POST['npw'];
			$uid = $_POST['uid'];
			$sql1 = "UPDATE user SET password = '$npw' WHERE user_id = '$uid' ";
			if(mysqli_query($con,$sql1)){
				echo '1';
			}
	}
				
?>
