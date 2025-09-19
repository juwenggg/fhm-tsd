<?php
	session_start();
	include("../../../../connection/connection.php");
	
	$sql_checkSo = "Select count(notifId) from notification  WHERE notifTo = 'receiving' and ifView = 'no' ";
	$result = mysqli_query($con,$sql_checkSo);
	$row = mysqli_fetch_row($result);
	echo $row[0];