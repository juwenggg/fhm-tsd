<?php
	session_start();
	include("../../connection/connection.php");
			
			$cname = $_POST['cname'];
			$sql1 = "SELECT cust_name from customer  WHERE cust_name = '$cname'";
			$result1 = mysqli_query($con,$sql1);
			$data = mysqli_fetch_row($result1);
	 		echo $data[0];
	?>