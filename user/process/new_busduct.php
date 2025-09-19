<?php

session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){

?>

			<table  id="new_busduct" class="table table-bordered table-striped">
					  <thead>
						<tr>
						  <th>SO NUMBER</th>
						  <th>CUSTOMER NAME</th>
						  <th>PROJECT NAME</th>
						  <th>SO DATE</th>
						  <th>AMOUNT</th>
						  <th>TESTING AND COMMISIONING</th>
						  <th>BONDS / OTHERS</th>
						  <th>ACTION</th>
						 </tr>
					  </thead>
					  <tbody>
						<?php
							$sql = "
									select 
									  b.*,
									  c.`cust_name`,
									  p.`project_name`,
									  bi.amount,
									  bi.others,
									  bi.tac
									   
									from
									  busduct_so b 
									  left join customer c 
										on b.`cust_id` = c.`cust_id` 
									  LEFT JOIN project p 
										on b.`project_id` = p.`project_id` 
									  LEFT join 
										(
										 SELECT 
											bi.`busduct_soid`,
											SUM(bi.`busduct_amount`) AS amount,
											SUM(bi.`bonds_others`) AS others,
											SUM(bi.`testing_and_commissioning`) AS tac
										FROM
											busduct_item bi
										group by 
											bi.`busduct_soid`	
									   )as bi
										
									   ON b.`busduct_id` = bi.`busduct_soid` 
									WHERE b.`status` = 'new' 
									ORDER BY b.`busduct_sodate` ASC

										

									";
							$query = mysqli_query($con,$sql);
							$count = mysqli_num_rows($query);
							if($count!=0){
								while($row = mysqli_fetch_assoc($query)){
						?>
									<tr>
										<td><?php if($row['amount']!=0){ ?><input type="checkbox" name="check" id="check" value="<?php echo $row['busduct_id'] ?>"><?php } ?></td>
										<td><?php echo $row['busduct_so']; ?></td>
										<td><?php echo $row['cust_name']; ?></td>
										<td><?php echo $row['project_name']; ?></td>
										<td><?php echo $row['busduct_sodate']; ?></td>
										<td><?php echo $row['amount']; ?></td>
										<td><?php echo $row['tac']; ?></td>
										<td><?php echo $row['others']; ?></td>
										<td>
											<a onClick="editSoDetails('<?php echo $row['busduct_id'];  ?>','<?php echo $row['busduct_so'];  ?>','<?php echo $row['cust_id']; ?>','<?php echo $row['project_id']; ?>','<?php echo $row['busduct_sodate']; ?>')" class="btn btn-success icon icon-pencil">
											<a onClick="addAmount('<?php echo $row['busduct_id'];  ?>')" class="btn btn-info icon icon-money">
										</td>
										
									</tr>
						<?php			
								}
							}
						?>
					  </tbody>
					 </table>
					 
					
					
<?php
  }
?>  