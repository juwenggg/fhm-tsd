<?php
	session_start();
	include("../../../connection/connection.php");
	$sql_checkSo = "SELECT COUNT(reject_id) FROM reject_history ";
	$result = mysqli_query($con,$sql_checkSo);
	$row = mysqli_fetch_row($result);
	echo $row[0];
		 
?>
        