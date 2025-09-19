<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
			$so = $_POST['so'];
			$sql1 = "SELECT item_number from item  WHERE so_number = '$so' ORDER BY item_number *1  DESC LIMIT 1 ";
			$result1 = mysqli_query($con,$sql1);
			$data = mysqli_fetch_row($result1);
	 		echo $data[0];
	}
	?>