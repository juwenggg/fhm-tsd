<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){		
			$tablevalue = $_POST['tablevalue'];
			$sql1 = "SELECT project_name from project  WHERE project_name = '$tablevalue'";
			$result1 = mysqli_query($con,$sql1);
			$data = mysqli_fetch_row($result1);
	 		echo $data[0];
	}
	?>