<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){		
			$uname = $_POST['uname'];
			$uid = $_POST['uid'];
			$sql1 = "UPDATE user SET username = '$uname' WHERE user_id = '$uid' ";
			mysqli_query($con,$sql1);
	}
				
?>