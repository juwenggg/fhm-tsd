<?php
	session_start();
	include("../../connection/connection.php");
			if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
				$cust_id = $_POST['cust_id'];
				$sql1 = "SELECT cust_name from customer  WHERE cust_id = '$cust_id'";
				$result1 = mysqli_query($con,$sql1);
				$data = mysqli_fetch_row($result1);
				echo $data[0];
			}
	?>