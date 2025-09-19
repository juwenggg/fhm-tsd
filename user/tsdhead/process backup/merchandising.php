
<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set('Asia/Manila');
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsdhead"){
		if(isset($_POST['process'])){
			$person = $_SESSION['id'];
			$process = $_POST['process'];
			$today = date("Y-m-d");
			switch($process){
				case 1:
					if(isset($_POST['dept'])){
						$dept = $_POST['dept'];
						$totalassigned = 0;		
						foreach($_POST['myCheckboxes'] as $key){
									
								$so_number = $key['so_number'];
								$item_num = $key['item_num'];
								$qty =  $key['qty'];
								$qty_input = $key['qty_input'];
								$totalassigned = $qty_input+getTotalAssigned($con,$so_number,$item_num);
								if(isset($qty_input)){
									if($qty_input <= getTotalRR($con,$so_number,$item_num)){
										if($qty_input<=$qty){
											if($totalassigned<=getTotalRR($con,$so_number,$item_num)){
												if($totalassigned<=$qty){
													$sql_insert = "INSERT INTO merchandising_assigned(so_number,item_number,qty,assigned_to,date_assigned,assigned_by)
																					   VALUES('$so_number','$item_num','$qty_input','$dept','$today','$person')";
													$con->query($sql_insert);
													if($totalassigned==$qty){
														$sql_update = "UPDATE mo_number SET tsd_assigned = 1 WHERE so_number = '$so_number' AND item_number = '$item_num'";
														$con->query($sql_update);
														
													}
												}
											}
											
											
										}
									}
								}
								
														
								
								
									
						}
					}
				break;
				case 2:
					if(isset($_POST['sonumber'])&&isset($_POST['itemnumber'])){
						$sonumber = $_POST['sonumber'];
						$itemnumber = $_POST['itemnumber'];
						
						
						$sql = "
								SELECT 
								  ma.*,
								  IFNULL(mr.qty_a, 0) qty_assigned,
								  IFNULL(mm.qty_mis, 0) qty_mis,
								  ifnull(mf.allocated_fpft, 0) as qty_fpftallocated 
								FROM
								  merchandising_assigned ma 
								  LEFT JOIN 
									(SELECT 
									  mr.`so_number`,
									  mr.`item_number`,
									  IFNULL(SUM(mr.`qty`), 0) AS qty_a 
									FROM
									  merchandising_assigned mr 
									GROUP BY mr.`item_number`,
									  mr.`so_number`) mr 
									ON ma.`so_number` = mr.so_number 
									and ma.`item_number` = mr.item_number 
								  LEFT JOIN 
									(SELECT 
									  mm.`so_number`,
									  mm.`item_number`,
									  IFNULL(SUM(mm.`qty`), 0) AS qty_mis 
									FROM
									  merchandising_mis mm 
									GROUP BY mm.`so_number`,
									  mm.`item_number`) mm 
									ON ma.`so_number` = mm.so_number 
									and ma.`item_number` = mm.item_number 
								  LEFT JOIN 
									(SELECT 
									  mf.`so_number`,
									  mf.`item_number`,
									  SUM(IFNULL(mf.`qty`, 0)) AS allocated_fpft 
									FROM
									  merchandising_fpft mf 
									GROUP BY mf.`item_number`,
									  mf.`so_number`) mf 
									On ma.`so_number` = mf.so_number 
									and ma.`item_number` = mf.item_number  
								WHERE ma.`so_number` = '$sonumber' 
								  AND ma.`item_number` = '$itemnumber' 
								";
						
						$res = $con->query($sql);
						$total = 0;
						
						if($res->num_rows>0){
							while($row = $res->fetch_assoc()){
								$total = ($row['qty_assigned']-($row['qty_mis']+$row['qty_fpftallocated']));
						?>
							<tr>
								<td><?php echo $row['date_assigned'] ?></td>
								<td><?php echo $row['qty'] ?></td>
								<td><?php echo ($row['assigned_to']=='mfg'?"Manufacturing":($row['assigned_to']=='dly'?"Delivery":'Delivery/Defective')); ?></td>
								<td>
									<?php
									if($row['qty']<=$total){
												if($row['qty']>0){ ?>
									<a onClick="deleteT('<?php echo $row['merchandising_assignedid']; ?>')" class="btn btn-danger icon-trash"></a>
									<?php
												}
									}?>
								</td>
								
							</tr>	
						<?php	
							}
						}
					}
				break;
				case 3:
					if(isset($_POST['id'])){
						$id = $_POST['id'];
						
						$sql = "DELETE FROM merchandising_assigned where merchandising_assignedid = '$id'";
						$con->query($sql);
					}
				break;
				case 4:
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
								  AND m.`tsd_assigned` = 0 
								GROUP BY mrr.`so_number`,
								  mrr.`item_number` 
																
							   ";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						if($count!=0){	
							$perc = 0;
							while($row = mysqli_fetch_assoc($query)){
								$perc = ($row['qty_assigned']>0?($row['qty_assigned']/$row['qty'])*100:0);
						?>
							 <li> <span class="icon24 icomoon-icon-arrow-up-2 green"></span> <strong><?php echo number_format($perc,0); ?>%</strong> <p>Assigned in SO Number : <?php echo $row['so_number'] ?> | Item Number: <?php echo $row['item_number'] ?></p><span class="pull-right strong"><strong>100%</strong></span>
								<div class="progress <?php echo ($perc<50?"progress-danger":"progress-info"); ?>  progress-striped">
								  <div style="width: <?php echo $perc ?>%;" class="bar"></div>
								</div>
							  </li>
						<?php		
							}
						}
				break;
				
			}
			
		}	
	}
	function checkIfMisExist($con,$mis){
		$sql = "SELECT * FROM merchandising_receiving where mis_number = '$mis' ";
		$query = $con->query($sql);
		return $query->num_rows;	
	}
	function getTotalRR($con,$so_number,$item_number){
		$sql = "
				SELECT 
				  IFNULL(SUM(mr.`qty`), 0) AS mr_qty 
				FROM
				  merchandising_rr mr 
				WHERE mr.`so_number` = '$so_number' 
				  AND mr.`item_number` = '$item_number' 
				GROUP BY mr.`so_number`,
				  mr.`item_number` 
			   ";
		$query = $con->query($sql);
		$data = $query->fetch_row();
		
		return $data[0];
	}
	function getTotalAssigned($con,$so_number,$item_number){
		$sql = "
				SELECT 
				  IFNULL(SUM(ma.`qty`), 0) AS qty_assigned 
				FROM
				  merchandising_assigned ma 
				WHERE ma.`so_number` = '$so_number' 
				  AND ma.`item_number` = '$item_number' 
				GROUP BY ma.`so_number`,
				  ma.`item_number`  
			   ";
		$query = $con->query($sql);
		$data = $query->fetch_row();
		
		return $data[0];
	}
	
	
				
?>