<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){		
		if(isset($_POST['project_name'])){
			$cname = $_POST['project_name'];
			$sql1 = "SELECT project_name from project  WHERE project_name<> '$cname'";
			$result1 = mysqli_query($con,$sql1);
			while($row = mysqli_fetch_assoc($result1)){
				echo '<option>'.$row['project_name'].'</option>';
			}
		}
	}
	?>