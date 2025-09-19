<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		 $so_number =  stripslashes($_POST['so_number']);
		 $sql = "DELETE FROM  so_number WHERE so_number = '$so_number'";
		 $result = mysqli_query($con,$sql);
		 if($result){
			 echo 1;
		 }
	}
		
		 
		
?>
