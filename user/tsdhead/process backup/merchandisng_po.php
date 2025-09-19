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
								<td><a onClick="deleteAssigned('<?php echo $row['mp_id']; ?>')" class="btn btn-danger icon-trash"></a></td>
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
								<td><?php echo $row['rr_number'] ?></td>
								<td><?php echo $row['rr_date'] ?></td>
								<td><?php echo $row['qty'] ?></td>
								<td>
									<?php if($row['rr_number']!='stocked'){?>
										<a onClick="deleteRr('<?php echo $row['logs_id']; ?>')" class="btn btn-danger icon-trash"></a>
									<?php } ?>
								</td>
							</tr>	
						<?php	
							}
						}
					}
				break;
				case 5:
					if(isset($_POST['rr'])){
						$rr = $_POST['rr'];
						$sql = "DELETE FROM merchandising_rr WHERE logs_id = '$rr'";
						if($con->query($sql)){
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
	