<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
							$sql = "
									SELECT 
									  mq.`so_number`,
									  s.`cust_name`,
									  s.`prject_name`,
									  mq.`item_number`,
									  IFNULL(SUM(mq.`qty`), 0) AS qty_defective,
									  mq.`fpft_date`,
									  GROUP_CONCAT(md.`logs`) AS qa_logs,
									  i.`item_number`,
									  i.`panel_desc`,
									  i.`prod_line`,
									  m.`mo_number` 
									FROM
									  merchandising_qatested mq 
									  LEFT JOIN merchandising_defectivelogs md 
										ON mq.`item_number` = md.`item_number` 
										AND mq.`so_number` = md.`so_number` 
									  LEFT JOIN item i 
										ON mq.`item_number` = i.`item_number` 
										AND mq.`so_number` = i.`so_number` 
									  LEFT JOIN so_number s 
										ON mq.`so_number` = s.`so_number` 
									  LEFT JOIN mo_number m 
										ON mq.`so_number` = m.`so_number` 
										AND mq.`item_number` = m.`item_number` 
									WHERE mq.`status` = 'defective' 
									  AND i.`status` = 'pending' 
									  AND s.`status` = 'pending' 
									GROUP BY mq.`item_number`,
									  mq.`so_number` 
									HAVING IFNULL(SUM(mq.`qty`), 0) > 0  
								";
							$result = $con->query($sql);
							
							
							echo $result->num_rows;
	}
