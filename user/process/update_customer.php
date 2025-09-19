<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		$update_cust = strtoupper($_POST['update_cust']);
		$cust_id = $_POST['cust_id'];
		
		$sql = "UPDATE customer SET cust_name = '$update_cust' WHERE cust_id = '$cust_id'";
		$query = mysqli_query($con,$sql);
		if($query){
			echo 1;
		}
	}
		
	
		
		
	
		
?>
