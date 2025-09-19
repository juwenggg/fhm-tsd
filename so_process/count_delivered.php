<?php
		include("../connection/connection.php");
		$sql_checkSo = "Select count(i.item_number) from item i  WHERE i.status='ok'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];

