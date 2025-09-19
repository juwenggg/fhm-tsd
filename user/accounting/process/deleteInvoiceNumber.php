<?php
	session_start();
	date_default_timezone_set("Asia/Manila");
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
		if(isset($_POST['si_id'])){
			 $mdl_sinum =  stripslashes($_POST['si_id']); 
			
			 
			 
			 $sql = "DELETE FROM sales_invoice where si_id = '$mdl_sinum'";
			if(mysqli_query($con,$sql)){
				echo 1;
			}
		}
	}
		
		
		
?>
        