<?php
	session_start();
	include("../../../connection/connection.php");
	
	date_default_timezone_set("Asia/Manila");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="warehouse"){
		if(isset($_POST['process'])){
			$process = $_POST['process'];
			
			switch($process){
				
				case 3:
					if(isset($_POST['mo_number'])){
						$mo_number = $_POST['mo_number'];
						$sql = "
								SELECT 
								  mmp.*,
								  mp.* 
								FROM
								  merchandising_mopo mmp 
								  LEFT JOIN merchandising_po mp 
									ON mmp.`po_number` = mp.`po_number` 
								WHERE mmp.`mo_number` = '$mo_number'    
								";
						
						$res = $con->query($sql);
						if($res->num_rows>0){
							while($row = $res->fetch_assoc()){
						?>
							<tr id="<?php echo $row['mp_id']; ?>">
								<td><?php echo $row['po_number'] ?></td>
								<td><?php echo $row['po_dueDate'] ?></td>
								<td><?php echo $row['remarks'] ?></td>
							</tr>	
						<?php	
							}
						}
						
					}
				break;
				case 4:
					if(isset($_POST['sonumber'])&&isset($_POST['itemnumber'])){
						$sonumber = $_POST['sonumber'];
						$itemnumber = $_POST['itemnumber'];
						
						$sql = "
								SELECT 
								  mr.*,
								  IFNULL(ma.qty_assigned, 0) AS qty_assigned ,
								  IFNULL(mrr.qty_rr,0) AS qty_rr
								FROM
								  merchandising_rr mr 
								  LEFT JOIN 
									(SELECT 
									  ma.`so_number`,
									  ma.`item_number`,
									  IFNULL(SUM(ma.`qty`), 0) AS qty_assigned 
									FROM
									  merchandising_assigned ma 
									GROUP BY ma.`so_number`,
									  ma.`item_number`) ma 
									ON mr.`so_number` = ma.so_number 
									AND mr.`item_number` = ma.item_number 
								   LEFT JOIN(
									SELECT 
									  mr.`so_number`,
									  mr.`item_number`,
									  IFNULL(SUM(mr.`qty`), 0) AS qty_rr 
									FROM
									  merchandising_rr mr 
									GROUP BY mr.`item_number`,
									  mr.`so_number` 	
								   )mrr ON 
									mr.`so_number` = mrr.so_number AND mr.`item_number` = mrr.item_number
									
								WHERE mr.`so_number` = '$sonumber' 
								  AND mr.`item_number` = '$itemnumber' 
 
								";
						
						$res = $con->query($sql);
						$total = 0;
						if($res->num_rows>0){
							while($row = $res->fetch_assoc()){
								$total = $row['qty_rr']-$row['qty_assigned'];
						?>
							<tr id="<?php echo $row['logs_id']; ?>">
								<td><?php echo $row['rr_number'] ?></td>
								<td><?php echo $row['rr_date'] ?></td>
								<td><?php echo $row['qty'] ?></td>
								<td>
									<?php if($row['rr_number']!='stocked'){
											if($row['qty']<=$total){
												if($row['qty']>0){
										?>
													<a onClick="deleteRr('<?php echo $row['logs_id']; ?>','<?php echo $sonumber ?>','<?php echo $itemnumber ?>')" class="btn btn-danger icon-trash"></a>
									<?php
												}
											}									
										   } ?>
								</td>
								
							</tr>	
						<?php	
							}
						}
					}
				break;
				case 5:
					if(isset($_POST['rr'])&&isset($_POST['sonumber'])&&isset($_POST['itemnumber'])){
						$sonumber = $_POST['sonumber'];
						$itemnumber = $_POST['itemnumber'];
						$rr = $_POST['rr'];
						$sql = "DELETE FROM merchandising_rr WHERE logs_id = '$rr'";
						if($con->query($sql)){
							if(getTotalMr($con,$sonumber,$itemnumber)==0){
								$sqlupdate = "UPDATE mo_number SET has_stock = 'no' WHERE so_number = '$sonumber' AND item_number = '$itemnumber'";
								$con->query($sqlupdate);
							}
							echo 1;
						}
					}						
				break;
				
				
			}
			
		}
		
	}
	
	function checkIfPoExist($con,$ponumber){
		$sql = "SELECT mp.* FROM merchandising_po mp where mp.`po_number` = '$ponumber' ";
		$query = $con->query($sql);
		return $query->num_rows;	
	}
	function checkIfAssign($con,$mo_number,$po_number){
		$sql = "SELECT mp.* FROM merchandising_mopo  mp where mp.`mo_number` = '$mo_number'  AND mp.`po_number` = '$po_number'";
		$query = $con->query($sql);
		return $query->num_rows;	
	}
	function getTotalMr($con,$so_number,$item_number){
		$sql = "
				SELECT 
				  IFNULL(mr.mr_qty,0)
				FROM
				  mo_number mn 
				  LEFT JOIN 
					(SELECT 
					  mr.`so_number`,
					  mr.`item_number`,
					  IFNULL(SUM(mr.`qty`), 0) AS mr_qty 
					FROM
					  merchandising_rr mr 
					GROUP BY mr.`so_number`,
					  mr.`item_number`) mr
				   ON 
				   mn.`so_number` = mr.so_number AND mn.`item_number` = mr.item_number
				WHERE mn.`so_number` = '$so_number' 
				  AND mn.`item_number` = '$item_number'  
			   ";
		$query = $con->query($sql);
		$data = $query->fetch_row();
		
		return $data[0];
	}