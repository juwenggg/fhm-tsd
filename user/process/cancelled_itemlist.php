<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		if(isset($_POST['sonum'])){
			 $sonum =  stripslashes($_POST['sonum']);
			 $sonum = mysqli_real_escape_string($con, $sonum);
			 $sql = "
						SELECT 
							i.*,c.`date_cancelled`,c.`remarks`
						FROM
							cancelled_item c
						LEFT JOIN
							item i
						ON
							c.`item_id` = i.`item_id`
						WHERE 
							i.`so_number`  = '$sonum';	
					";
				 $result = mysqli_query($con,$sql);
				 if(mysqli_num_rows($result)>0){
					while($row = mysqli_fetch_assoc($result)){
		?>
							<!--<tr id="trcancel<?php echo $row['item_id'];  ?>">
									<td><?php echo $row['item_number'] ?></td>
									<td><?php echo $row['unit_price'] ?></td>
									<td><?php echo $row['qty'] ?></td>
									<td><?php echo $row['section'] ?></td>
									<td><?php echo $row['lcf'] ?></td>
									<td><?php echo $row['ium'] ?></td>
									<td><?php echo $row['panel_desc'] ?></td>
									<td><?php echo $row['prod_line'] ?></td>
									<td><?php echo $row['send_date'] ?></td>
									<td><?php echo $row['remarks'] ?></td>
									<td><?php echo $row['date_cancelled'] ?></td>
									<td><button class="btn btn-mini btn-primary" onclick="returnItem('<?php echo $row['item_id'];  ?>','<?php echo $sonum;  ?>')">RETURN ITEM</button></td>
							</tr>	-->	
							
							<tr id="trcancel<?php echo $row['item_id'];  ?>">
									<td><?php echo $row['item_number'] ?></td>
									<td><?php echo $row['qty'] ?></td>
									<td><?php echo number_format($row['unit_price'],2) ?></td>
									<td><?php echo number_format($row['qty']*$row['unit_price'],2) ?></td>
									<td><?php echo $row['section'] ?></td>
									<td><?php echo $row['lcf'] ?></td>
									<td><?php
									$item_num=$row['item_number'];
									$qry="Select lead_time from item_lead_time where so_number='$sonum' and item_number='$item_num'";
									$res = mysqli_query($con,$qry);
									if(mysqli_num_rows($res)>0){
										while($row1 = mysqli_fetch_assoc($res)){
											if($row1['lead_time']==1){
												echo $row1['lead_time'].' WEEK';
											}else{
												echo $row1['lead_time'].' WEEKS';
											}
										}
									}
									?></td>
									<td><?php echo $row['ium'] ?></td>
									<td><?php echo $row['panel_desc'] ?></td>
									<td><?php echo $row['prod_line'] ?></td>
									<td><?php echo $row['remarks'] ?></td>
									<td><?php echo $row['date_cancelled'] ?></td>
									<td><button class="btn btn-mini btn-primary" onclick="returnItem('<?php echo $row['item_id'];  ?>','<?php echo $sonum;  ?>')">RETURN ITEM</button></td>
							</tr>
		<?php				
					}
				}
		}
	}

	
?>

