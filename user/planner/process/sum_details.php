<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="planner"){
		$sql = "
				SELECT SUM(i.`qty`*i.`unit_price`)
				FROM planning p
				LEFT JOIN item i ON p.item_id = i.`item_id`
				WHERE  p.is_mfg_plan = 0
				AND p.date_created > DATE_SUB(CURDATE(), INTERVAL 7 DAY)
		";
		$query = mysqli_query($con,$sql);
		$row = mysqli_fetch_row($query);
		echo number_format($row[0],2);
		
	}