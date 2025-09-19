<?php
	session_start();
	date_default_timezone_set("Asia/Manila");
	include("../../../connection/connection.php");
	include("../../include/function.php");
	function __autoload($class_name){
		include '../../class/class.'.$class_name.'.php';
			
	 }
	if(isset($_SESSION['username'])&&$_SESSION['department']=="warehouse"){
		$user = cleanVariable($con,$_SESSION['id']);
		$today = date("Y-m-d H:i:s");
		$isvalid = 0;
		$process = cleanVariable($con,$_POST['process']);
		switch($process){
			case 1:	
				$sql = "
								SELECT 
									  mmp.*,
									  m.`mo_number` AS curr_mo,
									  i.*,
									  s.`cust_name`,
									  s.`prject_name` ,
									  IFNULL(mr.mr_qty,0) AS mr_qty
									FROM
									  merchandising_mopo mmp 
									  LEFT JOIN mo_number m 
										ON mmp.`so_number` = m.`so_number` 
										AND mmp.`item_number` = m.`item_number` 
									  LEFT JOIN item i 
										ON mmp.`so_number` = i.`so_number` 
										AND mmp.`item_number` = i.`item_number` 
									  LEFT JOIN so_number s 
										ON i.`so_number` = s.`so_number` 
									  LEFT JOIN 
										(SELECT 
										  mr.`so_number`,
										  mr.`item_number`,
										  SUM(mr.`qty`) AS mr_qty 
										FROM
										  merchandising_rr mr 
										GROUP BY mr.`so_number`,
										  mr.`item_number`) mr
										ON 
										mmp.`so_number` = mr.so_number AND mmp.`item_number` = mr.item_number  
									WHERE m.`has_stock` = 'no' 
									  AND i.`status` = 'pending' 
									  AND s.`status` = 'pending' 
									GROUP BY mmp.`so_number`,
									  mmp.`item_number` 
																
								
							   ";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						echo $count;
			break;	
			case 2:	
				$sql = "
								SELECT 
								  m.*,
								  s.*,
								  i.*,
								  md.`delivery_schedule`,
								  mm.* 
								FROM
								  merchandising_mis mm 
								  LEFT JOIN merchandising_deliverysched md 
									ON mm.`so_number` = md.`so_number` 
									AND mm.`item_number` = md.`item_number` 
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
								  AND mis_created = 1 
								  AND mm.`is_recieved` = 0
								
							   ";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						echo $count;
			break;	
			
			
			
		}
		
		
		
	
		
		
		
		
		
		
	}

?>
