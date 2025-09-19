<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set("Asia/Manila");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		if(isset($_POST['process'])){
			$process = $_POST['process'];
			$today = date("Y-m-d");
			$person = $_SESSION['id'];
			switch($process){
				case 1:
					
					
					$mdl_po_num = $_POST['mdl_po_num'];
					$mdl_remarks = $_POST['mdl_remarks'];
					$mdl_duedate = $_POST['mdl_duedate'];
					
					
					if(checkIfPoExist($con,$mdl_po_num)==0){
						$sql = "INSERT INTO merchandising_po(po_number,po_dueDate,remarks,addedBy,transaction_date)
									VALUES('$mdl_po_num','$mdl_duedate','$mdl_remarks','$person','$today')";
								$con->query($sql);
						foreach($_POST['myCheckboxes'] as $key){
										
							$so_number = $key['so_number'];
							$item_num = $key['item_num'];
							$mo_num = $key['mo_num'];
							
							
							
							
							if(checkIfAssign($con,$mo_num,$mdl_po_num)==0){
								
								
								
								$sql1 = "UPDATE mo_number SET stock_update = 1 WHERE mo_number = '$mo_num' ";
								$con->query($sql1);
								
								$sql_insert = "INSERT INTO merchandising_mopo(mo_number,po_number,so_number,item_number)
												VALUES('$mo_num','$mdl_po_num','$so_number','$item_num')";
								$con->query($sql_insert);				
								
								
							}
						}
						echo 1;
					}else{
						echo 2;
					}
				break;
				case 2:
					if(isset($_POST['po_number'])){
						$po_number = $_POST['po_number'];
						
						foreach($_POST['myCheckboxes'] as $key){
										
							$so_number = $key['so_number'];
							$item_num = $key['item_num'];
							$mo_num = $key['mo_num'];
							
							
							if(checkIfAssign($con,$mo_num,$po_number)==0){
								
								
								
								$sql1 = "UPDATE mo_number SET stock_update = 1 WHERE mo_number = '$mo_num' ";
								$con->query($sql1);
								
								$sql_insert = "INSERT INTO merchandising_mopo(mo_number,po_number,so_number,item_number)
												VALUES('$mo_num','$po_number','$so_number','$item_num')";
								$con->query($sql_insert);				
								
								
							}
						}
						
					}
				break;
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
								<td><?php echo strtoupper($row['status']); ?></td>
								<td><a onClick="deleteAssigned('<?php echo $row['mp_id']; ?>')" class="btn btn-danger icon-trash"></a></td>
							</tr>	
						<?php	
							}
						}
						
					}
				break;
				case 4:
					if(isset($_POST['mpid'])){
						$mpid = $_POST['mpid'];
						
						$sql = "
								DELETE 
								FROM
								  merchandising_mopo 
								WHERE mp_id = '$mpid' 
								";
						if($con->query($sql)){
							echo 1;
						}							
					}
				break;
				case 5:
					if(isset($_POST['po_number'])){
						$po_number = $_POST['po_number'];
						
						foreach($_POST['myCheckboxes'] as $key){
										
							$so_number = $key['so_number'];
							$item_num = $key['item_num'];
							$mo_num = $key['mo_num'];
							
							
							if(checkIfAssign($con,$mo_num,$po_number)==0){
								
								
								$sql_insert = "INSERT INTO merchandising_mopo(mo_number,po_number,so_number,item_number)
												VALUES('$mo_num','$po_number','$so_number','$item_num')";
								$con->query($sql_insert);				
								
								
							}
						}
					}
				break;
				case 6:
					if(isset($_POST['po_number'])){
						$po_number = $_POST['po_number'];
						$sql = "
								DELETE 
								FROM
								  merchandising_po 
								WHERE po_number = '$po_number' 
								";
						if($con->query($sql)){
							$sql1 = "
									DELETE 
									FROM
									  merchandising_mopo 
									WHERE po_number = '$po_number' 
								";
							if($con->query($sql1)){
								echo 1;
							}								
						}
					}
				break;
				case 7:
					foreach($_POST['myCheckboxes'] as $key){
										
						$so_number = $key['so_number'];
						$item_num = $key['item_num'];
						$item_qty = $key['item_qty'];
						$mo_num = $key['mo_num'];
						$stock_qty = $key['stock_qty'];
						$rrnum = "stocked";
						$qty_received = getTotalMr($con,$so_number,$item_num);
						$total = $qty_received+$stock_qty;
						
						
						if($total<=$item_qty){
							$sql_logs = "INSERT INTO merchandising_rr(rr_number,rr_date,qty	,so_number,item_number,transaction_date,transacted_by)
										                       VALUES('$rrnum','$today','$stock_qty','$so_number','$item_num','$today','$person')";
							$con->query($sql_logs);
							if($total==$item_qty){
								$sqlupdate = "UPDATE mo_number SET has_stock = 'yes' WHERE mo_number = '$mo_num'";
								$con->query($sqlupdate);
							}	
								
						}
						
						
					}							
				break;
				case 8:
					if(isset($_POST['sonumber'])&&isset($_POST['itemnumber'])){
						$sonumber = $_POST['sonumber'];
						$itemnumber = $_POST['itemnumber'];
						
						$sql = "
								SELECT 
								  mr.*
								FROM
								  merchandising_rr mr 
								WHERE mr.`so_number` = '$sonumber' 
								  AND mr.`item_number` = '$itemnumber' 
 
								";
						
						$res = $con->query($sql);
						if($res->num_rows>0){
							while($row = $res->fetch_assoc()){
						?>
							<tr id="<?php echo $row['logs_id']; ?>">
								<td><?php echo strtoupper($row['rr_number']) ?></td>
								<td><?php echo $row['rr_date'] ?></td>
								<td><?php echo $row['qty'] ?></td>
								<td>
									<?php if($row['rr_number']=='stocked'){?>
											<a onClick="deleteRr('<?php echo $row['logs_id']; ?>','<?php echo $sonumber; ?>','<?php echo $itemnumber ?>')" class="btn btn-danger icon-trash"></a>
									<?php } ?>
								</td>
							</tr>	
						<?php	
							}
						}
					}
				break;
				case 9:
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
				case 10:
					if(isset($_POST['sonumber'])&&isset($_POST['itemnumber'])){
						$sonumber = $_POST['sonumber'];
						$itemnumber = $_POST['itemnumber'];
						
						$sql = "
								
								SELECT
									md.*
								FROM 
									merchandising_defectivelogs md
								WHERE 
								   md.`item_number` = '$itemnumber' 
								  AND md.`so_number` = '$sonumber' 
 
								";
						
						$res = $con->query($sql);
						if($res->num_rows>0){
							while($row = $res->fetch_assoc()){
						?>
							<tr>
								<td><?php echo $row['so_number'] ?></td>
								<td><?php echo $row['item_number'] ?></td>
								<td><?php echo $row['qty'] ?></td>
								<td><?php echo $row['transaction_date'] ?></td>
								<td><?php echo $row['logs'] ?></td>
							</tr>	
						<?php	
							}
						}
					}
				break;
				case 11:
					if(isset($_POST['po_num'])){
						$po_num = $_POST['po_num'];
						$sql= "SELECT po_dueDate from merchandising_po WHERE po_number = '$po_num'";
						$query = $con->query($sql);
						if($query->num_rows > 0){
							$data = $query->fetch_row();
							echo $data[0];
						}
					}
				break;
				case 12:
					if(isset($_POST['po_number'])){
						$po_number = $_POST['po_number'];
						
						if($po_number!=''||$po_number!='addPo'){
							foreach($_POST['myCheckboxes'] as $key){
												
								$mo_number = $key['mo_number'];
								$so_number = $key['so_number'];
								$item_num = $key['item_num'];
								$qty = -$key['qty'];
								$assigned = 'dly';
							  	if($qty!=0){
									
									if(checkIfAssign($con,$mo_number,$po_number)==0){
										
										$sql_mopo = "
													INSERT INTO merchandising_mopo(mo_number,po_number,so_number,item_number)
																		    VALUES('$mo_number','$po_number','$so_number','$item_num')
													";
										$con->query($sql_mopo);		
									}										
										
										$sql = "INSERT INTO merchandising_rr(rr_number,rr_date,qty,remarks,so_number,item_number,transaction_date,transacted_by)
														VALUES('defective','$today','$qty','defective','$so_number','$item_num','$today','$person')";
										$con->query($sql);
										
										$sql2 = "INSERT INTO merchandising_assigned(so_number,item_number,qty,assigned_to,date_assigned,assigned_by)
																				VALUES('$so_number','$item_num','$qty','$assigned','$today','$person')";
										$con->query($sql2);
										
										$sql3 = "
												INSERT INTO merchandising_fpft(so_number,item_number,qty,date_assigned,transaction_date,transacted_by)
																		VALUES('$so_number','$item_num','$qty','$today','$today','$person')
												";
										$con->query($sql3);		
										
										$sql4 = "SELECT * FROM merchandising_qatested WHERE so_number = '$so_number' AND item_number = '$item_num' AND status = 'defective'";
										$query = $con->query($sql4);
										if($query->num_rows>0){
											while($row = $query->fetch_assoc()){
												$qa_testedid = $row['qa_testedid'];
												$qty_tested = -$row['qty'];
												
												$sql_qa = "UPDATE merchandising_qatested SET qty = '$qty_tested' WHERE qa_testedid = '$qa_testedid' ";
												$con->query($sql_qa);
											}
										}
									//}
									
								}								
							
							}
						}
					}
				break;
				case 13:
					
					if(isset($_POST['mdl_po_num'])||isset($_POST['mdl_duedate)'])){
					
						$mdl_po_num = $_POST['mdl_po_num'];
						$mdl_remarks = $_POST['mdl_remarks'];
						$mdl_duedate = $_POST['mdl_duedate'];
						
						if(checkIfPoExist($con,$mdl_po_num)==0){
							$sql = "INSERT INTO merchandising_po(po_number,po_dueDate,remarks,addedBy,transaction_date)
										VALUES('$mdl_po_num','$mdl_duedate','$mdl_remarks','$person','$today')";
									$con->query($sql);
							foreach($_POST['myCheckboxes'] as $key){
											
								$mo_number = $key['mo_number'];
								$so_number = $key['so_number'];
								$item_num = $key['item_num'];
								$qty = -$key['qty'];
								
								$assigned = 'dly';
								
								
								if(checkIfAssign($con,$mo_number,$mdl_po_num)==0){
									
										
									
										$sql_mopo = "
													INSERT INTO merchandising_mopo(mo_number,po_number,so_number,item_number)
																		    VALUES('$mo_number','$mdl_po_num','$so_number','$item_num')
													";
										$con->query($sql_mopo);			
										
										$sql5 = "INSERT INTO merchandising_rr(rr_number,rr_date,qty,remarks,so_number,item_number,transaction_date,transacted_by)
														VALUES('defective','$today','$qty','defective','$so_number','$item_num','$today','$person')";
										$con->query($sql5);
										
										$sql2 = "INSERT INTO merchandising_assigned(so_number,item_number,qty,assigned_to,date_assigned,assigned_by)
																				VALUES('$so_number','$item_num','$qty','$assigned','$today','$person')";
										$con->query($sql2);
										
										$sql3 = "
												INSERT INTO merchandising_fpft(so_number,item_number,qty,date_assigned,transaction_date,transacted_by)
																		VALUES('$so_number','$item_num','$qty','$today','$today','$person')
												";
										$con->query($sql3);		
										
										$sql4 = "SELECT * FROM merchandising_qatested WHERE so_number = '$so_number' AND item_number = '$item_num' AND status = 'defective'";
										$query = $con->query($sql4);
										if($query->num_rows>0){
											while($row = $query->fetch_assoc()){
												$qa_testedid = $row['qa_testedid'];
												$qty_tested = -$row['qty'];
												
												$sql_qa = "UPDATE merchandising_qatested SET qty = '$qty_tested' WHERE qa_testedid = '$qa_testedid' ";
												$con->query($sql_qa);
											}
										}		
									
									
								}
							}
							echo 1;
						}else{
							echo 2;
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