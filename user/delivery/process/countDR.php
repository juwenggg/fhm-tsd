<?php
	session_start();
	include("../../../connection/connection.php");
		$sql_checkSo = "SELECT 
							COUNT(f.so_number) 
						FROM
							fpft f 
							LEFT JOIN item i 
							ON f.`so_number` = i.`so_number` 
							AND f.`item_number` = i.`item_number` 
						WHERE is_dr = 'no' 
							AND i.`status` = 'pending'  ";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];

