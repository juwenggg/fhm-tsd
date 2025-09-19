<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$sql_checkSo = "
						SELECT 
							COUNT(item_number) 
						FROM
							item 
						WHERE is_approve = 'yes' 
							AND cust_approve = 'no' 
							AND STATUS = 'pending' 
							AND item_type IS NULL 
						";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];
	}

