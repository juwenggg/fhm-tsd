<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$sql_checkSo = "
						SELECT 
							* 
						FROM
							item i 
							LEFT JOIN so_number s 
							ON i.so_number = s.so_number 
						WHERE i.is_bomUpload = 'no' 
							and s.status = 'pending' 
							and i.status = 'pending' 
							and i.`item_type` is null 
		
		
						";
		$result = $con->query($sql_checkSo);
		echo $result->num_rows;
	}
