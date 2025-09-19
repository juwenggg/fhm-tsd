<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
							$sql = "
									SELECT 
									  m.*,
									  s.*,
									  i.*,
									  md.* 
									FROM
									  merchandising_deliverysched md 
									  LEFT JOIN mo_number m 
										ON md.`so_number` = m.`so_number` 
										AND md.`item_number` = m.`item_number` 
									  LEFT JOIN so_number s 
										ON m.`so_number` = s.`so_number` 
									  LEFT JOIN item i 
										ON m.`item_number` = i.item_number 
										AND m.`so_number` = i.`so_number` 
									WHERE s.`status` = 'pending' 
									  AND m.`stock_update` = 1 
									  AND has_stock = 'yes' 
									  AND has_schedule = 1 
									  AND mis_created = 0
								";
							$result = $con->query($sql);
							
							
							echo $result->num_rows;
	}
