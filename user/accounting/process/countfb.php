<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
		$sql = "
									SELECT 
									  md.`so_number`,
									  md.`item_number`,
									  s.`cust_name`,
									  s.`prject_name`,
									  md.`dr_number`,
									  md.`date_delivered`,
									  IFNULL(SUM(md.`qty`), 0) AS md_qty 
									FROM
									  merchandising_dr md 
									  LEFT JOIN so_number s 
										ON md.`so_number` = s.`so_number` 
									  LEFT JOIN item i 
										ON md.`so_number` = i.`so_number` 
										AND md.`item_number` = i.`item_number` 
									WHERE md.`is_delivered` = 1 
									  AND md.is_billed = 0
									  AND s.`status` = 'pending' 
									  AND i.`status` = 'pending' 
									GROUP BY md.`dr_number`
		
		
		
			   ";
		$result = $con->query($sql);
		
		echo $result->num_rows;
	}

