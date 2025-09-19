<?php
	session_start();
	include("../../../../connection/connection.php");
	$sql_checkSo = "SELECT COUNT(report_id) FROM reject_report WHERE submitTo = 'metal_forming' ";
	$result = mysqli_query($con,$sql_checkSo);
	$row = mysqli_fetch_row($result);
	echo $row[0];
		 
?>
        