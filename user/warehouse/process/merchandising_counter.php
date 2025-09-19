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
									  s.`prject_name`,
									  IFNULL(mr.mr_qty, 0) AS mr_qty 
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
										ON mmp.`so_number` = mr.so_number 
										AND mmp.`item_number` = mr.item_number 
									WHERE 
									   i.`status` = 'pending' 
									  AND s.`status` = 'pending' 
									GROUP BY mmp.`so_number`,
									  mmp.`item_number`  
																										";
							$result = $con->query($sql);
							$count = mysqli_num_rows($result);
							$i = 0;
							if($result->num_rows>0){
								while($row = $result->fetch_assoc()){
									if($row['item_type']=='m'){
										if($row['qty']!=$row['mr_qty']){
											$i++;
										}
									}
								}
							}
							echo $i;
			break;	
			case 2:	
				$sql = "
								SELECT 
								  mm.`so_number`,
								  mm.`item_number`,
								  GROUP_CONCAT(mm.`mis_number`) AS mis_number,
								  s.`cust_name`,
								  s.`prject_name`,
								  i.`prod_line`,
								  i.`panel_desc`,
								  i.`qty`,
								  IFNULL(SUM(CASE WHEN mm.`assigned_to` = 'mfg' THEN mm.`qty` ELSE 0 END), 0) AS mis_qty,
								  IFNULL(mr.qty_released,0) AS qty_released 
								FROM
								  merchandising_mis mm 
								  LEFT JOIN so_number s 
									ON mm.`so_number` = s.`so_number` 
								  LEFT JOIN item i 
									ON mm.`item_number` = i.`item_number` 
									AND mm.`so_number` = i.`so_number` 
								  LEFT JOIN (
									SELECT 
									  mr.`so_number`,
									  mr.`item_number`,
									  
									  IFNULL(SUM(mr.`qty_released`), 0) AS qty_released 
									FROM
									  merchandising_released mr 
									GROUP BY mr.`so_number`,
									  mr.`item_number` 
								  )mr 
								  ON 
								  mm.`item_number` = mr.item_number AND mm.`so_number` = mr.so_number  
								WHERE s.`status` = 'pending' 
								  AND i.`status` = 'pending' 
								  AND mm.`assigned_to` = 'mfg' 
								GROUP BY mm.`so_number`,
								  mm.`item_number` 
								
							   ";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						$i = 0;
						if($count!=0){	
							while($row = mysqli_fetch_assoc($query)){
								if($row['mis_qty']!=$row['qty_released']){
									$i++;
								}
							}
						}
						echo $i;
			break;	
			case 3:
				$sql = "
								SELECT 
								  ma.`so_number`,
								  ma.`item_number`,
								  s.`cust_name`,
								  s.`prject_name`,
								  i.`prod_line`,
								  i.`panel_desc`,
								  i.`qty`,
								  IFNULL(SUM(ma.`qty`), 0) AS fpft_qty,
								  IFNULL(mf.allocated_fpft, 0) AS allocated_fpft 
								FROM
								  merchandising_assigned ma 
								  LEFT JOIN so_number s 
									ON ma.`so_number` = s.`so_number` 
								  LEFT JOIN item i 
									ON ma.`item_number` = i.`item_number` 
									AND ma.`so_number` = i.`so_number` 
								  LEFT JOIN 
									(SELECT 
									  mf.`so_number`,
									  mf.`item_number`,
									  SUM(IFNULL(mf.`qty`, 0)) AS allocated_fpft 
									FROM
									  merchandising_fpft mf 
									GROUP BY mf.`item_number`,
									  mf.`so_number`) mf 
									ON ma.`so_number` = mf.so_number 
									AND ma.`item_number` = mf.item_number 
								WHERE s.`status` = 'pending' 
								  AND i.`status` = 'pending' 
								  AND ma.`assigned_to` = 'dly' 
								GROUP BY ma.`so_number`,
								  ma.`item_number`   
								
							   ";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						$i = 0;
						if($count!=0){	
							while($row = mysqli_fetch_assoc($query)){
								if($row['fpft_qty']!=$row['allocated_fpft']){
									$i++;
								}
							}
						}
						echo $i;
						
			break;
			case 4:
						$sql = "
								SELECT 
								  mf.`so_number`,
								  mf.`item_number`,
								  s.`cust_name`,
								  s.`prject_name`,
								  IFNULL(SUM(CASE WHEN mf.status = 'good' THEN mf.qty ELSE 0 END),0) AS qa_qty,
								  i.`prod_line`,
								  i.`panel_desc`,
								  i.`qty`,
								  IFNULL(mr.rfd_qty,0) AS rfd_qty 
								FROM
								  merchandising_qatested mf 
								  LEFT JOIN so_number s 
									ON mf.`so_number` = s.`so_number` 
								  LEFT JOIN item i 
									ON mf.`item_number` = i.`item_number` 
									AND mf.`so_number` = i.`so_number` 
								  LEFT JOIN 
									(SELECT 
									  mr.`so_number`,
									  mr.`item_number`,
									  IFNULL(SUM(mr.`qty`), 0) AS rfd_qty 
									FROM
									  merchandising_rfd mr 
									GROUP BY mr.`item_number`,
									  mr.`so_number`) mr
									 ON 
									 mf.`so_number` = mr.so_number AND mf.`item_number`  = mr.item_number
								WHERE s.`status` = 'pending' 
								  AND i.`status` = 'pending' 
								  AND mf.`status` = 'good' 
								GROUP BY mf.`item_number`,
								  mf.`so_number`  
								
							   ";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						$i = 0;
						if($count!=0){	
						
							while($row = mysqli_fetch_assoc($query)){
								if($row['qa_qty']!=$row['rfd_qty']){
									$i++;
								}
							}
						}
						echo $i;
			break;
			
			
		}
		
		
		
	
		
		
		
		
		
		
	}

?>
