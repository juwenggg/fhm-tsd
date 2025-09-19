<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$sql_checkSo = "SELECT 
COUNT(i.item_number)
 FROM item i 
  LEFT JOIN so_number s ON i.so_number = s.so_number
   WHERE i.item_type = 'm' 
   AND s.status = 'pending' 
   AND i.status = 'pending'
   AND i.is_bocUpload = 'no' AND i.is_bomUpload = 'no' ";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];
	}
