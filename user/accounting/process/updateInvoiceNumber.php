<?php
	session_start();
	date_default_timezone_set("Asia/Manila");
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
		if(isset($_POST['mdl_sinum'])&&isset($_POST['mdl_salesid'])){
			 $mdl_sinum =  stripslashes($_POST['mdl_sinum']); 
			 $mdl_salesid =  stripslashes($_POST['mdl_salesid']);
			 $date = date('y-m-d');
			 
			 
			 $sql = "UPDATE sales_invoice SET si_number = '$mdl_sinum', si_date = '$date' WHERE si_id = '$mdl_salesid'";
			if(mysqli_query($con,$sql)){
				echo 1;
			}
		}
	}
		
		
		
?>
        