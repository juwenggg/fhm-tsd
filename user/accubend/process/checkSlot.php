<?php
	session_start();
	include("../../../connection/connection.php");
		 $so =  stripslashes($_POST['sonum']);
		 $itemnum =  stripslashes($_POST['item_number']);
		  $ctrl =  stripslashes($_POST['ctrl']);
		 
		 $sql = "SELECT balance_id from item_balance WHERE so_num = '$so' and item_number = '$itemnum' and ctrl_number = '$ctrl'";
		 $result1 = mysqli_query($con,$sql);
		 $data = mysqli_fetch_row($result1);
	 	 echo $data[0];
?>
        