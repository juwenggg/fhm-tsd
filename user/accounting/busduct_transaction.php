<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
		 if(isset($_GET['busduct_id'])&&isset($_GET['process'])){
			$process = $_GET['process'];
			$busduct_id = $_GET['busduct_id'];
			switch($process){
			case 1:	
			 
			
?>


					<table class="table table-bordered table-striped">
					  <thead>
						<tr>
						  
						  <th style="background-color:#C5EFF7">SO NUMBER</th>
						  <th style="background-color:#C5EFF7">PROJECT NAME</th>
						  <th style="background-color:#C5EFF7">CUSTOMER NAME</th>
						  <th>TOTAL PAID</th>
						  <th>BUSDUCT AMOUNT PAID</th>
						  <th>TESTING AND COMMISSIONING AMOUNT PAID</th>
						  <th>BONDS/OTHERS AMOUNT PAID</th>
						  <th style="background-color:#2ecc71;color:white">INVOICE NUMBER</th>
						  <th style="background-color:#2ecc71;color:white">FSAR NUMBER</th>
						  <th style="background-color:#2ecc71;color:white">DATE BILLED</th>
						  <th style="background-color:#2ecc71;color:white">ACTION</th>
						</tr>
					  </thead>
					 <tbody>
						<?PHP
							$i=0;
							$sql = "
									SELECT 
									  b.`busduct_id`,
									  b.`busduct_so`,
									  c.`cust_name`,
									  p.`project_name`,
									  SUM(bb.`busduct_amount`) AS busduct_amount,
									  SUM(bb.`bonds`) AS bonds_amount,
									  SUM(bb.`testing_and_commissioning`) AS tac,
									  bb.`invoice_number`,
									  bb.`fsar_number`,
									  bb.`date_billed` 
									FROM
									  busduct_so b 
									  LEFT JOIN customer c 
										ON b.`cust_id` = c.`cust_id` 
									  LEFT JOIN project p 
										ON b.`busduct_id` = p.`project_id` 
									  LEFT JOIN busduct_billed bb 
										ON b.`busduct_id` = bb.`busduct_id`
									WHERE b.`busduct_id` = '$busduct_id' 
									GROUP BY bb.`invoice_number`	
							";
						$query = $con->query($sql);
						if($query->num_rows>0){
							$gt=0;
							while($row = $query->fetch_assoc()){
								$total_amount = $row['busduct_amount']+$row['bonds_amount']+$row['tac'];
								$gt+=$total_amount;
						?>	
							<tr id="trans<?php echo $i; ?>">
								<td style="background-color:#C5EFF7"><?php echo $row['busduct_so'] ?></td>
								<td style="background-color:#C5EFF7"><?php echo $row['cust_name'] ?></td>
								<td style="background-color:#C5EFF7"><?php echo $row['project_name'] ?></td>
								<td><?php echo number_format($total_amount,2); ?></td>
								<td><?php echo number_format($row['busduct_amount'],2); ?></td>
								<td><?php echo number_format($row['tac'],2); ?></td>
								<td><?php echo number_format($row['bonds_amount'],2); ?></td>
								<td style="background-color:#87d37c;"><?php echo $row['invoice_number'] ?></td>
								<td style="background-color:#87d37c;"><?php echo $row['fsar_number'] ?></td>
								<td style="background-color:#87d37c;"><?php echo $row['date_billed'] ?></td>
								<td style="background-color:#87d37c;">
									<button onclick="deleteT('<?php echo $row['busduct_id'];?>','<?php echo $row['invoice_number'] ?>','<?php echo $i; ?>')" class="btn btn-danger icon icon icon-trash"></button>
								</td>
							</tr>
						<?php
								$i++;		
							}
						}
						?>
					 </tbody>
					</table>
					<h5>GRAND TOTAL : <?php echo number_format($gt,2); ?>	</h5>	
					<h5>TOTAL ITEMS : <?php echo $i; ?>	</h5>	


	


<?php
				break;
				case 2:
			?>
				<table class="table table-bordered table-striped">
					  <thead>
						<tr>
						  
						  <th>SO NUMBER</th>
						  <th>PROJECT NAME</th>
						  <th>CUSTOMER NAME</th>
						 <th>BUSDUCT AMOUNT PAID</th>
						  <th>INVOICE NUMBER</th>
						  <th>DATE BILLED</th>
						  <th>ACTION</th>
						</tr>
					  </thead>
					 <tbody>
						<?PHP
							$i=0;
							$sql = "
									SELECT 
									  bb.`bb_id`,
									  b.`busduct_so`,
									  c.`cust_name`,
									  p.`project_name`,
									  bi.`amount`,
									  bb.`busduct_amount`,
									  bb.`invoice_number`,
									  bb.`date_billed` ,
									  bb.`bonds`,
									  bb.`testing_and_commissioning`
									FROM
									  busduct_so b 
									  LEFT JOIN customer c 
										ON b.`cust_id` = c.`cust_id` 
									  LEFT JOIN project p 
										ON b.`busduct_id` = p.`project_id` 
									  LEFT JOIN busduct_billed bb 
										ON b.`busduct_id` = bb.`busduct_id` 
									  LEFT JOIN 
										(SELECT 
										  bi.`busduct_soid`,
										  SUM(bi.`busduct_amount`) AS amount 
										FROM
										  busduct_item bi 
										GROUP BY bi.`busduct_soid`) AS bi 
										ON b.`busduct_id` = bi.`busduct_soid` 
									WHERE b.`busduct_id` = '$busduct_id' 
 	
							";
						$query = $con->query($sql);
						if($query->num_rows>0){
							while($row = $query->fetch_assoc()){
						?>	
							<tr id="trans<?php echo $row['bb_id']; ?>">
								<td><?php echo $row['busduct_so'] ?></td>
								<td><?php echo $row['cust_name'] ?></td>
								<td><?php echo $row['project_name'] ?></td>
								<td><?php echo number_format($row['busduct_amount'],2); ?></td>
								<td><?php echo $row['invoice_number'] ?></td>
								<td><?php echo $row['date_billed'] ?></td>
								<td>
									<?php
										if($row['bonds']=='' && $row['testing_and_commissioning']==''){
									?>
									<button onclick="deleteAmount('<?php echo $row['bb_id'];?>')" class="btn btn-danger icon icon icon-trash"></button>
									<?PHP
										}
									?>	
								</td>
							</tr>
						<?php
								$i++;		
							}
						}
						?>
					 </tbody>
					</table>	
<?php			
				break;
				case 3:
	?>
					<table class="table table-bordered table-striped">
					  <thead>
						<tr>
						  
						  <th>SO NUMBER</th>
						  <th>PROJECT NAME</th>
						  <th>CUSTOMER NAME</th>
						 <th>TESTING AND COMMISSIONING</th>
						  <th>INVOICE NUMBER</th>
						  <th>DATE BILLED</th>
						  <th>ACTION</th>
						</tr>
					  </thead>
					 <tbody>
						<?PHP
							$i=0;
							$sql = "
								SELECT 
								  bb.`bb_id`,
								  b.`busduct_so`,
								  c.`cust_name`,
								  p.`project_name`,
								  bi.`amount`,
								  bb.`busduct_amount`,
								  bb.`invoice_number`,
								  bb.`date_billed`,
								  bb.`bonds`,
								  bb.`testing_and_commissioning` 
								FROM
								  busduct_so b 
								  LEFT JOIN customer c 
									ON b.`cust_id` = c.`cust_id` 
								  LEFT JOIN project p 
									ON b.`busduct_id` = p.`project_id` 
								  LEFT JOIN busduct_billed bb 
									ON b.`busduct_id` = bb.`busduct_id` 
								  LEFT JOIN 
									(SELECT 
									  bi.`busduct_soid`,
									  SUM(bi.`testing_and_commissioning`) AS amount 
									FROM
									  busduct_item bi 
									GROUP BY bi.`busduct_soid`) AS bi 
									ON b.`busduct_id` = bi.`busduct_soid` 
								WHERE b.`busduct_id` = '$busduct_id' 
							";
						$query = $con->query($sql);
						if($query->num_rows>0){
							while($row = $query->fetch_assoc()){
						?>	
							<tr id="trans<?php echo $row['bb_id']; ?>">
								<td><?php echo $row['busduct_so'] ?></td>
								<td><?php echo $row['cust_name'] ?></td>
								<td><?php echo $row['project_name'] ?></td>
								<td><?php echo number_format($row['testing_and_commissioning'],2); ?></td>
								<td><?php echo $row['invoice_number'] ?></td>
								<td><?php echo $row['date_billed'] ?></td>
								<td>
									<?php
										if($row['bonds']=='' && $row['busduct_amount']==''){
									?>
									<button onclick="deleteAmount('<?php echo $row['bb_id'];?>')" class="btn btn-danger icon icon icon-trash"></button>
									<?php
										}
									?>	
								</td>
							</tr>
						<?php
								$i++;		
							}
						}
						?>
					 </tbody>
					</table>		
<?php
				break;
				case 4:
	?>
					<table class="table table-bordered table-striped">
					  <thead>
						<tr>
						  
						  <th>SO NUMBER</th>
						  <th>PROJECT NAME</th>
						  <th>CUSTOMER NAME</th>
						 <th>BONDS / OTHERS</th>
						  <th>INVOICE NUMBER</th>
						  <th>DATE BILLED</th>
						  <th>ACTION</th>
						</tr>
					  </thead>
					 <tbody>
						<?PHP
							$i=0;
							$sql = "
								SELECT 
								  bb.`bb_id`,
								  b.`busduct_so`,
								  c.`cust_name`,
								  p.`project_name`,
								  bi.`amount`,
								  bb.`busduct_amount`,
								  bb.`invoice_number`,
								  bb.`date_billed`,
								  bb.`bonds`,
								  bb.`testing_and_commissioning` 
								FROM
								  busduct_so b 
								  LEFT JOIN customer c 
									ON b.`cust_id` = c.`cust_id` 
								  LEFT JOIN project p 
									ON b.`busduct_id` = p.`project_id` 
								  LEFT JOIN busduct_billed bb 
									ON b.`busduct_id` = bb.`busduct_id` 
								  LEFT JOIN 
									(SELECT 
									  bi.`busduct_soid`,
									  SUM(bi.`testing_and_commissioning`) AS amount 
									FROM
									  busduct_item bi 
									GROUP BY bi.`busduct_soid`) AS bi 
									ON b.`busduct_id` = bi.`busduct_soid` 
								WHERE b.`busduct_id` = '$busduct_id'  
							";
						$query = $con->query($sql);
						if($query->num_rows>0){
							while($row = $query->fetch_assoc()){
						?>	
							<tr id="trans<?php echo $row['bb_id']; ?>">
								<td><?php echo $row['busduct_so'] ?></td>
								<td><?php echo $row['cust_name'] ?></td>
								<td><?php echo $row['project_name'] ?></td>
								<td><?php echo number_format($row['bonds'],2); ?></td>
								<td><?php echo $row['invoice_number'] ?></td>
								<td><?php echo $row['date_billed'] ?></td>
								<td>
									<?php
										if($row['testing_and_commissioning']=='' && $row['busduct_amount']==''){
									?>
									<button onclick="deleteAmount('<?php echo $row['bb_id'];?>')" class="btn btn-danger icon icon icon-trash"></button>
									<?php
										}
									?>	
								</td>
							</tr>
						<?php
								$i++;		
							}
						}
						?>
					 </tbody>
					</table>
<?php	
				break;
				case 5:
		?>
				
					<table class="table table-bordered table-striped">
					  <thead>
						<tr>
						  
						  <th style="background-color:#89c4f4;">SO NUMBER</th>
						  <th style="background-color:#89c4f4;">TOTAL PAID</th>
						  <th style="background-color:#c8f7c5;">AMOUNT</th>
						  <th style="background-color:#c8f7c5;">TESTING AND COMMISSIONING</th>
						  <th style="background-color:#c8f7c5;">BONDS/OTHERS</th>
						  <th>INVOICE NUMBER</th>
						  <th>FSAR</th>
						  <th>DATE BILLED</th>
						  <th>ACTION</th>
						</tr>
					  </thead>
					 <tbody>
						<?PHP
							$gt = 0;
							$ib=0;
							$sql = "
								SELECT 
								  b.*,
								  bd.* 
								FROM
								  busduct_so b 
								  LEFT JOIN busduct_billed bd 
									ON b.`busduct_id` = bd.`busduct_id` 
								WHERE b.`status` = 'billed' 
								  AND b.`busduct_id` = '$busduct_id' 
							";
						$query = $con->query($sql);
						if($query->num_rows>0){
							while($row = $query->fetch_assoc()){
								$total_paid = $row['busduct_amount']+$row['testing_and_commissioning']+$row['bonds'];
								$gt+=$total_paid;
						?>	
							<tr id="trans<?php echo $row['bb_id']; ?>">
								
								<td style="background-color:#89c4f4;"><?php echo $row['busduct_so']; ?></td>
								<td style="background-color:#89c4f4;"><?php echo number_format($total_paid,2); ?></td>
								<td style="background-color:#c8f7c5;"><?php echo number_format($row['busduct_amount'],2);?></td>
								<td style="background-color:#c8f7c5;"><?php echo number_format($row['testing_and_commissioning'],2);?></td>
								<td style="background-color:#c8f7c5;"><?php echo number_format($row['bonds'],2);?></td>
								<td><?php echo $row['invoice_number'];?></td>
								<td><?php echo $row['fsar_number'];?></td>
								<td><?php echo $row['date_billed'];?></td>
								<td>
									
									<button onclick="deleteAmount('<?php echo $row['bb_id'];?>','<?php echo $row['busduct_id'] ?>')" class="btn btn-danger icon icon icon-trash"></button>
									
								</td>
							</tr>
						<?php
								$ib++;		
							}
						}
						?>
					 </tbody>
					</table>
					<h5>GRAND TOTAL : <?php echo number_format($gt,2); ?>	</h5>	
					<h5>TOTAL ITEMS : <?php echo $ib; ?>	</h5>	
<?php				
				break;
				
			}
		 }

}else{
	  header("location:../index.php");
 }
?>

