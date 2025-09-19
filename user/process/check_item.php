<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		 $sonum =  stripslashes($_POST['sonum']);
		 $item_num =  stripslashes($_POST['item_number']);
		 $sonum = mysqli_real_escape_string($con, $sonum);
		 $item_num = mysqli_real_escape_string($con, $item_num);
		 $sql_checkSo = "SELECT * FROM item WHERE item_number='$item_num' and so_number = '$sonum'";
		 $result = mysqli_query($con,$sql_checkSo);
		 $count = mysqli_num_rows($result);

		 echo $count;
	}
?>
