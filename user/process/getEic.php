<?php
	session_start();
	include("../../connection/connection.php");
			
			$sonum = $_GET['sonum'];
			$sql1 = "SELECT eic from item  WHERE so_number = '$sonum'";
			$result1 = mysqli_query($con,$sql1);
			$data = mysqli_fetch_row($result1);
	 		echo $data[0];
	?>