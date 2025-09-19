<?php
	session_start();
	include("../../../connection/connection.php");
		$sql_checkSo = "

						SELECT 
						count(b.bom_id)
									FROM
									  bom b 
									  LEFT JOIN so_number s 
										ON b.so_number = s.so_number 
									  LEFT JOIN item i 
										ON b.`so_number` = i.`so_number` 
										AND b.`item_number` = i.`item_number`  
									WHERE b.is_accept = 'yes' 
									  AND b.is_moCreated = 'no' 
									  AND s.status = 'pending' 
									  and i.status = 'pending'
									  and i.`item_type` IS NULL 
				
						";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];

