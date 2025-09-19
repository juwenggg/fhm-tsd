<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$sql_checkSo = "
							Select 
								*
							from
								item i 
								LEFT JOIN so_number s 
								ON i.so_number = s.so_number 
							WHERE i.is_bocUpload = 'no' 
								and s.status = 'pending' 
								and i.status = 'pending' 
								AND i.`item_type` IS NULL 
					
		
						";
		$result = $con->query($sql_checkSo);
		
		echo $result->num_rows;
	}

