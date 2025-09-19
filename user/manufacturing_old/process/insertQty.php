<?php
	session_start();
	date_default_timezone_set("Asia/Manila");
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="mfg"){
		include("../include/functions.php");
		if(isset($_POST['items'])&&isset($_POST['so'])&&isset($_POST['qty'])){
			$items = cleanVariable($con,$_POST['items']);
			$so =cleanVariable($con,$_POST['so']);
			$qty = cleanVariable($con,$_POST['qty']);
			$date = date("Y-m-d");
			
			$sql_checkaccu = "
								SELECT 
									i.so_number,
									i.item_number,
									i.qty,
									i.unit_price,
									i.qty*i.unit_price AS total_price,
									((i.qty * i.unit_price)*IFNULL(perc.percentage,0)) * (perc.accu_accepted / perc.total_ctrl) AS accu_done,
									(((i.qty * i.unit_price)-((i.qty * i.unit_price)*IFNULL(perc.percentage,0))) ) * (perc.accu_accepted / perc.total_ctrl)   AS accu_pending,
									(perc.accu_accepted / perc.total_ctrl) AS accu,
									((i.qty * i.unit_price)*IFNULL(perc.percentage,0)) * (perc.accu_accepted / perc.total_ctrl)
									- (IFNULL(mfg.item_done, 0) * i.unit_price)
									AS mfg_pending,
									IFNULL(mfg.item_done * unit_price,0) AS mfg_done,
									IFNULL(mfg.item_done,0) AS item_done
									
								FROM
									item i 
									LEFT JOIN 
									(SELECT 
										c.so_number,
										c.item_number,
										SUM(r.c_ave) / COUNT(c.ctrl_num) AS percentage,
										GROUP_CONCAT(c.ctrl_num) AS control_number,
										GROUP_CONCAT(c.date) AS cad_date_upload,
										GROUP_CONCAT(c.date_accepted) AS accu_date_approved,
										GROUP_CONCAT(c.mfg_dateapproved) AS mfg_date_approved,
										COUNT(c.ctrl_num) AS total_ctrl,
										SUM(IF(c.is_approved = 'yes', 1, 0)) AS accu_accepted,
										MAX(r.date_received) AS mfg_datereceived
									FROM
										control_number c 
										LEFT JOIN 
										(SELECT 
											r.`control_number`,
											SUM(IF(r.`receive_date` != '', 1, '')) / IFNULL(COUNT(r.`barcode`), 0) AS c_ave,
											MAX(DATE(r.receive_date)) AS date_received 
										FROM
											receiving r 
										GROUP BY r.`control_number`) r 
										ON c.`ctrl_num` = r.control_number 
									GROUP BY c.`item_number`,
										c.`so_number`) perc 
									ON i.so_number = perc.so_number 
									AND i.item_number = perc.item_number 
									LEFT JOIN 
									(SELECT 
										a.`so_number`,
										a.`item_number`,
										a.`process` AS metal_process,
										u.`fullname` AS cadincharge 
									FROM
										approved_item a 
										LEFT JOIN USER u 
										ON a.`cadInCharge` = u.`user_id` 
									GROUP BY a.`so_number`,
										a.`item_number`) aitem 
									ON i.item_number = aitem.item_number 
									AND aitem.so_number = i.so_number 
									LEFT JOIN so_number s 
									ON i.`so_number` = s.`so_number` 
									LEFT JOIN 
									(SELECT 
										m.`so_number`,
										m.`item_number`,
										SUM(m.`item_done`) AS item_done 
									FROM
										mfg_qty_made m 
									GROUP BY m.`so_number`,
										m.`item_number`) AS mfg 
									ON i.item_number = mfg.item_number 
									AND i.so_number = mfg.so_number 
								WHERE i.`status` = 'pending' 
									AND i.date_approve IS NOT NULL 
									AND aitem.`metal_process` = 'cad' 
									AND i.so_number = '$so'
									AND i.item_number  = '$items'
					
			";
			$query_accu = $con->query($sql_checkaccu);
			$data_accu = $query_accu->fetch_assoc();
			$input = $qty*$data_accu['unit_price'];
			if($data_accu['accu_done']<$input){
				//echo 'The metal parts is not yet complete!';
				echo 1;
			}else{
				if($qty<=$data_accu['qty']){
					if($data_accu['item_done']<$data_accu['qty']){
						if($data_accu['item_done'] > 0){
							
							if($data_accu['item_done']>=$qty){
								//"Input must be higher than the current manufacturing completed!";
								echo 2;
							}else{
								$sql_u = "UPDATE mfg_qty_made SET item_done ='$qty',date_fabricated = '$date' WHERE item_number = '$items' and so_number = '$so' ";
								if(mysqli_query($con,$sql_u)){
									echo '4';
								}
								
							}
						}else{
							$sql_i = "INSERT into mfg_qty_made(item_done,item_number,so_number,date_fabricated) VALUES('$qty','$items','$so','$date')";
							if(mysqli_query($con,$sql_i)){
								echo '4';
							}
							
						}	
					}else{
						//already done
						echo 5;
					}
				
				}else{
					//item was too large
					echo 3;
					
				}
			}
			/*if($data_accu[5]<$input){
				//The metal parts is not yet complete!
				echo 1;
			}else{
				if($qty<=$data_accu[3]){
					$sql_checkmfgrecords = "SELECT IFNULL(SUM(m.`item_done`),0) FROM mfg_qty_made m WHERE m.so_number = '$so' AND m.item_number = '$items'";
					$query_mfgrecords = $con->query($sql_checkmfgrecords);
					$c_qty =  $query_mfgrecords->fetch_row();
					if($c╪_qty[0]<=$data_accu[3]){
						if($c_qty[0] > 0){
							
							if($c_qty[0]>=$qty){
								//"Input must be higher than the current manufacturing completed!";
								echo 2;
							}else{
								$sql_u = "UPDATE mfg_qty_made SET item_done ='$qty',date_fabricated = '$date' WHERE item_number = '$items' and so_number = '$so' ";
								if(mysqli_query($con,$sql_u)){
									echo '4';
								}
								
							}
						}else{
							$sql_i = "INSERT into mfg_qty_made(item_done,item_number,so_number,date_fabricated) VALUES('$qty','$items','$so','$date')";
							if(mysqli_query($con,$sql_i)){
								echo '4';
							}
							
						}
					}else{
						//already done
						echo 5;
					}
				}else{
					//item was too large
					echo $data_accu[3];
					
				}
				
			}*/
			
			
			
			
			
			
			
			
		}
		
		
		
		
		

	}
	