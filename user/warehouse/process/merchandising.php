
<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set('Asia/Manila');
	if(isset($_SESSION['username'])&&$_SESSION['department']=="warehouse"){
		if(isset($_POST['process'])){
			$person = $_SESSION['id'];
			$process = $_POST['process'];
			$today = date("Y-m-d");
			switch($process){
				case 1:
					$date_r = $_POST['date_r'];
					foreach($_POST['myCheckboxes'] as $key){
										
							$so_number = $key['so_number'];
							$item_num = $key['item_num'];
							$mis_num =  $key['mis_num'];
							//if(checkIfHasMis($con,$so_number,$item_num)==0){
								$sql = "UPDATE merchandising_mis  SET is_recieved  = 1,date_released = '$date_r',releaased_by='$person',w_date_input='$today' WHERE mis_number = '$mis_num' and so_number = '$so_number' AND item_number = '$item_num'   	";
								$con->query($sql);
								
								/*$sql_insert = "INSERT INTO merchandising_receiving(date_received,mis_number,so_number,item_numer,date_input,input_by)
											   VALUES('$date_r','$mis_num','$so_number','$item_num','$today','$person')";
								$con->query($sql_insert);				
								*/
								
							//}	
					}
				break;
				case 2:
					$date_r = $_POST['date_r'];
					foreach($_POST['myCheckboxes'] as $key){
										
							$so_number = $key['so_number'];
							$item_num = $key['item_num'];
							$mis_num =  $key['mis_num'];
							//if(checkIfHasMis($con,$so_number,$item_num)==0){
								$sql = "UPDATE merchandising_mis  SET date_released = '$date_r' WHERE mis_number = '$mis_num' and so_number = '$so_number' AND item_number = '$item_num'   	";
								$con->query($sql);
								
								/*$sql_insert = "INSERT INTO merchandising_receiving(date_received,mis_number,so_number,item_numer,date_input,input_by)
											   VALUES('$date_r','$mis_num','$so_number','$item_num','$today','$person')";
								$con->query($sql_insert);				
								*/
								
							//}	
					}
				break;
				case 3:
					if(isset($_POST['rrnum'])||isset($_POST['rrdate'])){
						$rrnum = $_POST['rrnum'];
						$rrdate = $_POST['rrdate'];
						$rremarks = $_POST['rremarks'];
						
						foreach($_POST['myCheckboxes'] as $key){
							$total = 0;
							$mo_number = $key['mo_number'];
							$so_number = $key['so_number'];
							$item_number = $key['item_number'];
							$item_qty = $key['item_qty'];
							$qty_received = getTotalMr($con,$so_number,$item_number);
							$qty = $key['qty'];
							
							$total = $qty_received+$qty;
						
							if($total<=$item_qty){
								$sql_logs = "INSERT INTO merchandising_rr(rr_number,rr_date,qty,remarks	,so_number,item_number,transaction_date,transacted_by)
										                           VALUES('$rrnum','$rrdate','$qty','$rremarks','$so_number','$item_number','$today','$person')";
								$con->query($sql_logs);
								if($total==$item_qty){
										$sqlupdate = "UPDATE mo_number SET has_stock = 'yes' WHERE mo_number = '$mo_number'";
										$con->query($sqlupdate);
								}
								
							}
						}
							
						
						
					}
				break;
				case 4:
					if(isset($_POST['ponumber'])){
						
						$ponumber = $_POST['ponumber'];
						
						
						$sql= "
								SELECT 
								  mp.* 
								FROM
								  merchandising_pologs mp 
								WHERE mp.`po_number` = '$ponumber' ";
						$res = $con->query($sql);
						if($res->num_rows>0){
							while($row = $res->fetch_assoc()){
								?>
								<tr>
									<td><?php echo $row['rr_number']; ?></td>
									<td><?php echo $row['rr_date']; ?></td>
									<td><?php echo $row['remarks']; ?></td>
									<td><?php echo ($row['status']=="pd"?"PARTIALLY RECEIVED":"FULLY RECEIVED"); ?></td>
								</tr>	
							<?php	
							}
						}
					}
				break;
				case 5:
					if(isset($_POST['date_r'])){
						$date_r = $_POST['date_r'];
						
						$total = 0;		
						foreach($_POST['myCheckboxes'] as $key){
							$so_number = $key['so_number'];
							$item_num = $key['item_num'];
							$mis_qty = $key['mis_qty'];
							$input_qty = $key['input_qty'];
												
							
							$total = $input_qty+getTotalReleased($con,$so_number,$item_num);
							
							if($input_qty<=$mis_qty){
								if($total<=$mis_qty){
									$sql_logs = "INSERT INTO merchandising_released(so_number,item_number,qty_released,date_released,transaction_date,transacted_by)
										                                 VALUES('$so_number','$item_num','$input_qty','$date_r','$today','$person')";
									$con->query($sql_logs);
								}								
							}
						}
					}
				break;
				case 6:
					if(isset($_POST['sonumber'])&&isset($_POST['itemnumber'])){
						$sonumber = $_POST['sonumber'];
						$itemnumber = $_POST['itemnumber'];
						
						$sql = "
								SELECT 
								  mr.merchandising_releasedid,
								  mr.`qty_released`,
								  mr.`date_released`,
								  IFNULL(mrr.qty_released, 0) AS qty_r,
								  IFNULL(mqa.qty_allocated, 0) AS qty_allocated 
								FROM
								  merchandising_released mr 
								  LEFT JOIN 
									(SELECT 
									  mr.`so_number`,
									  mr.`item_number`,
									  IFNULL(SUM(mr.`qty_released`), 0) AS qty_released 
									FROM
									  merchandising_released mr 
									GROUP BY mr.`so_number`,
									  mr.`item_number`) mrr 
									ON mr.`so_number` = mrr.so_number 
									AND mr.`item_number` = mrr.item_number 
								  LEFT JOIN 
									(SELECT 
									  mqa.`so_number`,
									  mqa.`item_number`,
									  IFNULL(SUM(mqa.`qty`), 0) AS qty_allocated 
									FROM
									  merchandising_qty_allocation mqa 
									GROUP BY mqa.`item_number`,
									  mqa.`so_number`) mqa 
									ON mr.`so_number` = mqa.so_number 
									AND mr.`item_number` = mqa.item_number  
								WHERE mr.`so_number` = '$sonumber' 
								  AND mr.`item_number` = '$itemnumber' 
								
								";
						
						$res = $con->query($sql);
						$total = 0;
						if($res->num_rows>0){
							while($row = $res->fetch_assoc()){
								$total = $row['qty_r']-$row['qty_allocated'];
						?>
							<tr>
								<td><?php echo $row['qty_released'] ?></td>
								<td><?php echo $row['date_released'] ?></td>
								<td>
									<?php if($row['qty_released']<=$total){ ?>
											<a onClick="deleteT('<?php echo $row['merchandising_releasedid']; ?>')" class="btn btn-danger icon-trash"></a>
									<?php } ?>
								</td>
								
							</tr>	
						<?php	
							}
						}
					}
				break;
				case 7:
					if(isset($_POST['id'])){
						$id = $_POST['id'];
						$sql = "
								DELETE FROM merchandising_released WHERE merchandising_releasedid = '$id'
							   ";
						$con->query($sql);	   
					}
				break;
				case 8:
					if(isset($_POST['date_r'])){
						$date_r = $_POST['date_r'];
						$total = 0;
						foreach($_POST['myCheckboxes'] as $key){
							
							$so_number = $key['so_number'];
							$item_num = $key['item_num'];
							$qty = $key['qty'];
							$input_qty = $key['input_qty'];
													
							$total = $input_qty+getFpftAllocated($con,$so_number,$item_num);
							
							if($input_qty!=''||$input_qty!=0){
								if($input_qty<=$qty){
									if($total<=$qty){
										$sql_logs = "INSERT INTO merchandising_fpft(so_number,item_number,qty,date_assigned,transaction_date,transacted_by)
										                                 VALUES('$so_number','$item_num','$input_qty','$date_r','$today','$person')";
										$con->query($sql_logs);
									}
								}
							}
							
						}
						
					}
				break;
				case 9 :
					if(isset($_POST['sonumber'])&&isset($_POST['itemnumber'])){
						$sonumber = $_POST['sonumber'];
						$itemnumber = $_POST['itemnumber'];
						
						$sql = "
								SELECT 
								  mr.*,
								   IFNULL(mft.qty_fpft, 0) AS qty_fpft,
								  IFNULL(mf.qty_tested, 0) AS qty_tested 
								 
								FROM
								  merchandising_fpft mr 
								  LEFT JOIN 
									(SELECT 
									  mf.`so_number`,
									  mf.`item_number`,
									  SUM(IFNULL(mf.`qty`, 0)) AS qty_tested 
									FROM
									  merchandising_qatested mf 
									GROUP BY mf.`item_number`,
									  mf.`so_number`) mf 
									ON mr.`so_number` = mf.so_number 
									AND mr.`item_number` = mf.item_number 
								  LEFT JOIN 
									(SELECT 
									  mr.`so_number`,
									  mr.`item_number`,
									  SUM(IFNULL(mr.`qty`, 0)) AS qty_fpft 
									FROM
									  merchandising_fpft mr 
									GROUP BY mr.`so_number`,
									  mr.`item_number`) mft 
									ON mr.`so_number` = mft.so_number 
									AND mr.`item_number` = mft.item_number 
								WHERE mr.`so_number` = '$sonumber' 
								  AND mr.`item_number` = '$itemnumber' 
								
								";
						
						$res = $con->query($sql);
						$total = 0;
						if($res->num_rows>0){
							while($row = $res->fetch_assoc()){
								$total =  $row['qty_fpft']-$row['qty_tested'];
						?>
							<tr>
								<td><?php echo $row['so_number'] ?></td>
								<td><?php echo $row['item_number'] ?></td>
								<td><?php echo $row['qty'] ?></td>
								<td>
									<?php if($row['qty']<=$total){ 
											if($row['qty']>0){
									
											?>
											
										<a onClick="deleteT('<?php echo $row['merchandising_fpftid']; ?>')" class="btn btn-danger icon-trash"></a>
									<?php
											}									
										}
									?>	
								</td>
								
								
							</tr>	
						<?php	
							}
						}
					}
				break;
				case 10:
					if(isset($_POST['id'])){
						$id = $_POST['id'];
						$sql = "
								DELETE FROM merchandising_fpft WHERE merchandising_fpftid = '$id'
							   ";
						$con->query($sql);	   
					}	
				break;
				case 11:
					if(isset($_POST['date_r'])){
						$date_r = $_POST['date_r'];
						
						foreach($_POST['myCheckboxes'] as $key){
							$total = 0;
							$so_number = $key['so_number'];
							$item_num = $key['item_num'];
							$qty_tested = $key['qty_tested'];
							$input_qty = $key['input_qty'];
							$total = $input_qty+rfd_qty($con,$so_number,$item_num);
							
							if($input_qty!=''||$input_qty!=0){
								if($input_qty<=$qty_tested){
									if($total<=$qty_tested){
										$sql_logs = "INSERT INTO merchandising_rfd(so_number,item_number,qty,date_released,transacted_by,transaction_date)
										                                VALUES('$so_number','$item_num','$input_qty','$date_r','$person','$today')";
										$con->query($sql_logs);
									}
								}
							}
						}
					}	
				break;
				case 12:
					if(isset($_POST['sonumber'])&&isset($_POST['itemnumber'])){
						$sonumber = $_POST['sonumber'];
						$itemnumber = $_POST['itemnumber'];
						
						$sql = "
								SELECT 
								  mr.*,
								  IFNULL(mrfd.rfd_qty, 0) AS rfd_qty,
								  IFNULL(md.dr_qty, 0) AS dr_qty 
								FROM
								  merchandising_rfd mr 
								  LEFT JOIN 
									(SELECT 
									  mr.`so_number`,
									  mr.`item_number`,
									  IFNULL(SUM(mr.`qty`), 0) AS rfd_qty 
									FROM
									  merchandising_rfd mr 
									GROUP BY mr.`item_number`,
									  mr.`so_number`) mrfd 
									ON mr.`so_number` = mrfd.so_number 
									AND mr.`item_number` = mrfd.item_number 
								  LEFT JOIN 
									(SELECT 
									  md.`so_number`,
									  md.`item_number`,
									  IFNULL(SUM(md.`qty`), 0) AS dr_qty 
									FROM
									  merchandising_dr md 
									GROUP BY md.`item_number`,
									  md.`so_number`) md 
									ON mr.`so_number` = md.so_number 
									AND mr.`item_number` = md.item_number 
 
								WHERE mr.`so_number` = '$sonumber' 
								  AND mr.`item_number` = '$itemnumber' 
								
								";
						
						$res = $con->query($sql);
						$total = 0;
						if($res->num_rows>0){
							while($row = $res->fetch_assoc()){
								$total = $row['rfd_qty']-$row['dr_qty']
						?>
							<tr>
								<td><?php echo $row['so_number'] ?></td>
								<td><?php echo $row['item_number'] ?></td>
								<td><?php echo $row['qty'] ?></td>
								<td>
									<?php if($row['so_number']<=$total){ ?>
												<a onClick="deleteT('<?php echo $row['rfd_id']; ?>')" class="btn btn-danger icon-trash"></a>
									<?php  } ?>
								</td>
								
							</tr>	
						<?php	
							}
						}
					}
				break;
				case 13:
					if(isset($_POST['id'])){
						$id = $_POST['id'];
						$sql = "
								DELETE FROM merchandising_rfd WHERE rfd_id = '$id'
							   ";
						$con->query($sql);	   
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
	function getTotalMr($con,$so_number,$item_number){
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
	
	function getTotalReleased($con,$so_number,$item_number){
		$sql = "
				SELECT 
				  IFNULL(SUM(mr.`qty_released`), 0) AS qty_released 
				FROM
				  merchandising_released mr 
				WHERE mr.`item_number` = '$item_number' 
				  AND mr.`so_number` = '$so_number' 
				GROUP BY mr.`so_number`,
				  mr.`item_number`   
			   ";
		$query = $con->query($sql);
		$data = $query->fetch_row();
		
		return $data[0];
	}
	
	function getFpftAllocated($con,$so_number,$item_number){
		$sql = "
				SELECT 
				  IFNULL(SUM(mr.`qty`), 0) AS qty_released 
				FROM
				  merchandising_fpft mr 
				WHERE mr.`item_number` = '$item_number' 
				  AND mr.`so_number` = '$so_number' 
				GROUP BY mr.`so_number`,
				  mr.`item_number` 
			   ";
		$query = $con->query($sql);
		$data = $query->fetch_row();
		
		return $data[0];
	}
	function rfd_qty($con,$so_number,$item_number){
		$sql = "
				SELECT 
				  IFNULL(SUM(mr.`qty`), 0) AS rfd_qty 
				FROM
				  merchandising_rfd mr 
				WHERE 
				  mr.`so_number` = '$so_number' AND mr.`item_number` = '$item_number'  
				GROUP BY mr.`item_number`,
				  mr.`so_number` 
			   ";
		$query = $con->query($sql);
		$data = $query->fetch_row();
		
		return $data[0];
	}
	
				
?>