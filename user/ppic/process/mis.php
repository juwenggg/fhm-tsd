<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set("Asia/Manila");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		if(isset($_POST['process'])){
			$process = $_POST['process'];
			
			switch($process){
				case 1:
					$misnum = $_POST['misnum'];
					$dateissued = $_POST['dateissued'];
					$today = date("Y-m-d");
					$person = $_SESSION['id'];
						
						foreach($_POST['myCheckboxes'] as $key){
							$total = 0;			
							$so_number = $key['so_number'];
							$item_num = $key['item_num'];
							$item_qty = $key['item_qty'];
							$qty = $key['qty'];
							
							if($qty!=''||$qty!=0){
								$total = $qty+checkIfHasMis($con,$so_number,$item_num);
								if($total<=$item_qty){
									if($total==$item_qty){
										$sql_insert = "INSERT INTO merchandising_mis(so_number,item_number,mis_number,mis_qty,mis_date,date_input,input_by)
													VALUES('$so_number','$item_num','$misnum','$qty','$dateissued','$today','$person')";
										$con->query($sql_insert);		
										$sql = "UPDATE merchandising_deliverysched  SET mis_created  = 1 WHERE so_number = '$so_number' AND item_number = '$item_num'	";
										$con->query($sql);
									}else{
										$sql_insert = "INSERT INTO merchandising_mis(so_number,item_number,mis_number,mis_qty,mis_date,date_input,input_by)
													VALUES('$so_number','$item_num','$misnum','$qty','$dateissued','$today','$person')";
										$con->query($sql_insert);				
									}
								}
								
							}
						}
						
				break;
				case 2:
					$misnum = $_POST['misnum'];
					$dateissued = $_POST['dateissued'];
					$today = date("Y-m-d");
					$person = $_SESSION['id'];
					if(checkIfMisExist($con,$misnum)==0){
						foreach($_POST['myCheckboxes'] as $key){
										
							$so_number = $key['so_number'];
							$item_num = $key['item_num'];
							$sql = "UPDATE merchandising_mis  SET mis_number  = '$misnum' ,mis_date = '$dateissued'  WHERE so_number = '$so_number' AND item_number = '$item_num'	";
							$con->query($sql);
								
								
								
								
						}
						echo 1;
					}else{
						echo 2;
					}
				break;
				case 3:
					if(isset($_POST['sonum'])){
						$sonum = $_POST['sonum']; 
						$sql = "
									SELECT 
									  m.*,
									  s.*,
									  i.*,
									  md.* ,
									  IFNULL(ms.totalqty,0) AS totalmis
									FROM
									  merchandising_deliverysched md 
									  LEFT JOIN mo_number m 
										ON md.`so_number` = m.`so_number` 
										AND md.`item_number` = m.`item_number` 
									  LEFT JOIN so_number s 
										ON m.`so_number` = s.`so_number` 
									  LEFT JOIN item i 
										ON m.`item_number` = i.item_number 
										AND m.`so_number` = i.`so_number` 
									  LEFT JOIN (
										SELECT 
										  mms.`so_number`,
										  mms.`item_number`,
										  IFNULL(SUM(mms.`mis_qty`),0) AS totalqty
										FROM
										  merchandising_mis mms 
										GROUP BY mms.so_number,
										  mms.item_number 	
									  )ms
									   ON 
										md.`so_number` = ms.so_number AND md.`item_number` = ms.item_number 
									WHERE s.`status` = 'pending' 
									  AND m.`stock_update` = 1 
									  AND has_stock = 'yes' 
									  AND has_schedule = 1 
									  AND mis_created = 0 
									  AND m.`so_number` = '$sonum' 

								";
							$result = $con->query($sql);
							$count = mysqli_num_rows($result);
							if($result->num_rows>0){
								while($row = $result->fetch_assoc()){
							?>
								<tr>	
									<td><input type="checkbox" id="merchandising_id" name="merchandising_id" value ="<?php echo $row['merchandising_id'] ?>"></td>
									<td><?php echo $row['so_number'] ?></td>
									<td><?php echo $row['prject_name'] ?></td>
									<td><?php echo $row['cust_name'] ?></td>
									<td><?php echo $row['item_number'] ?></td>
									<td><?php echo $row['qty'] ?></td>
									<td style="background-color:#4cd137"><?php echo $row['totalmis'] ?></td>
									<td><?php echo $row['panel_desc'] ?></td>
									<td><?php echo $row['delivery_schedule'] ?></td>
									<td><?php echo $row['mo_number'] ?></td>
									<td><input type="number" id="mis_qtyy<?php echo $row['merchandising_id'] ?>" name="mis_qty<?php echo $row['merchandising_id'] ?>" class="span12"></td>
							   </tr>
							<?php	
								}
							}
					}
				break;
			}
			
		}
		
	}
	function checkIfHasMis($con,$so,$item){
		$sql = "
				SELECT 
				  IFNULL(SUM(mm.`mis_qty`),0)  
				FROM
				  merchandising_mis mm
				WHERE mm.so_number = '$so' 
				  AND mm.item_number = '$item' 
				GROUP BY 
				 mm.`so_number`,
				 mm.`item_number`  
				";
		$query = $con->query($sql);
		$data = $query->fetch_row();
		return $data[0];	
	}
	function checkIfMisExist($con,$mis){
		$sql = "SELECT * FROM merchandising_mis where mis_number = '$mis' ";
		$query = $con->query($sql);
		return $query->num_rows;	
	}
	
	