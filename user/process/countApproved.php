<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$sql_checkSo = "
					SELECT 
						a.approved_id 
					FROM 
						approved_item a
					LEFT JOIN
						item i 
					ON 
						a.`item_number` = i.`item_number` AND a.`so_number` = i.`so_number`
					WHERE 
						isSet = 'no' AND i.`status` = 'pending'
						AND i.item_type is NULL
		";
		$result = mysqli_query($con,$sql_checkSo);
		$count = mysqli_num_rows($result);
		echo $count;
	}

