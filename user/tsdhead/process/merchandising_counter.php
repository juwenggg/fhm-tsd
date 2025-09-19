<?php
	session_start();
	date_default_timezone_set("Asia/Manila");
	include("../../../connection/connection.php");
	include("../../include/function.php");
	
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsdhead"){
		$user = cleanVariable($con,$_SESSION['id']);
		$today = date("Y-m-d H:i:s");
		$isvalid = 0;
		$process = cleanVariable($con,$_POST['process']);
		switch($process){
			case 1:	
				$sql = "
								SELECT 
								  mrr.`so_number`,
								  s.`cust_name`,
								  s.`prject_name`,
								  mrr.`item_number`,
								  i.`panel_desc`,
								  i.`prod_line`,
								  i.`unit_price`,
								  i.qty,
								  IFNULL(SUM(mrr.`qty`), 0) AS onhand ,
								  IFNULL(ma.`qty_assigned`, 0) AS qty_assigned
								FROM
								  merchandising_rr mrr 
								  LEFT JOIN so_number s 
									ON mrr.`so_number` = s.`so_number` 
								  LEFT JOIN item i 
									ON mrr.`item_number` = i.`item_number` 
									AND mrr.`so_number` = i.`so_number` 
								  LEFT JOIN mo_number m 
									ON mrr.`so_number` = m.`so_number` 
									AND mrr.`item_number` = m.`item_number` 
								  LEFT JOIN 
									(SELECT 
									  ma.`so_number`,
									  ma.`item_number`,
									  IFNULL(SUM(ma.`qty`), 0) AS qty_assigned 
									FROM
									  merchandising_assigned ma 
									GROUP BY ma.`so_number`,
									  ma.`item_number`) ma
									  ON mrr.`so_number` = ma.so_number AND mrr.`item_number` = ma.item_number
								WHERE s.`status` = 'pending' 
								  AND i.`status` = 'pending' 
								GROUP BY mrr.`so_number`,
								  mrr.`item_number` 
								
							   ";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						$i = 0;
						if($count!=0){	
							while($row = mysqli_fetch_assoc($query)){
								if($row['onhand']!=$row['qty_assigned']){
									$i++;
								}
							}
						}
						echo $i;
			break;	
			
			
			
			
		}
		
		
		
	
		
		
		
		
		
		
	}

?>
