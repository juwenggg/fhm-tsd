<?php
	session_start();
	include("../../../connection/connection.php");
			
			$uname = $_POST['uname'];
			$uid = $_POST['uid'];
			$sql1 = "UPDATE user SET username = '$uname' WHERE user_id = '$uid' ";
			mysqli_query($con,$sql1);
				
?>