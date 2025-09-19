<?php
		include("../connection/connection.php");
		$sql_checkSo = "SELECT COUNT(item_id)  FROM item WHERE delivery_date IS NOT NULL AND DATEDIFF(delivery_date,CURDATE()) < 14 AND STATUS='pending'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];

