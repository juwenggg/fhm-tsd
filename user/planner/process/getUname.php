<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="planner"){		
			$id = $_POST['id'];
			$sql1 = "SELECT username from user  WHERE username = '$id'";
			$result1 = mysqli_query($con,$sql1);
			$count = mysqli_num_rows($result1);
			if($count!=0){
				echo '1';
			}else{
				echo '2';
			}
	}
	?>