<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		 $cust_id =  stripslashes($_POST['cust_id']);
		 $sql = "DELETE FROM  customer WHERE cust_id = '$cust_id'";
		 $result = mysqli_query($con,$sql);
		 if($result){
			 echo 1;
		 }
	}
		
		 
		
?>
