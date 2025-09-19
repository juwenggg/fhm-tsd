<?php
	session_start();
	include("../../connection/connection.php");
		$sql_checkSo = "SELECT count(i.item_number) FROM item AS i
							LEFT JOIN delivery AS d ON i.item_number = d.item_number and i.so_number = d.so_number WHERE i.is_mockup = 'yes' and d.ismockup_approve = 'no' 
							";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];

