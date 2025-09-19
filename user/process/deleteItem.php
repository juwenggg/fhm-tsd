<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		 $sonum =  stripslashes($_GET['sonum']);
		 $item_num =  stripslashes($_GET['item_num']);
		 $sonum = mysqli_real_escape_string($con, $sonum);
		 $item_num = mysqli_real_escape_string($con, $item_num);
		 $sql_deleteItem = "DELETE FROM item WHERE item_number='$item_num' and so_number = '$sonum'";
		 if(mysqli_query($con,$sql_deleteItem)){
			 header("location:../addItem.php");
		 }
	}
		 
		
?>
