<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		if(isset($_POST['itemid'])){
			 $itemid =  stripslashes($_POST['itemid']);
			 $sonum =  stripslashes($_POST['sonum']);
			 $itemnum =  stripslashes($_POST['itemnum']);
			 //eto pala yun item lead time
			 $sql_ilt=mysqli_query($con,"Delete from item_lead_time where so_number ='$sonum' and item_number = '$itemnum'");
			//eto rin yun sa delete nan merchandising_task
			 $sql_task=mysqli_query($con,"Delete from merchandising_task where so_number='$sonum' and item_number = '$itemnum'");
 			//eto naman sa item
			 $sql_deleteitem = "DELETE FROM item WHERE item_id='$itemid'";
			 if(mysqli_query($con,$sql_deleteitem)){
				echo 1;
			 }
		}
	}		
?>
