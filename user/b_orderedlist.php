<?php

session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
   function __autoload($class_name){
	include 'class/class.'.$class_name.'.php';
  }
?>  
			<table id="tbl_list"  class="table table-bordered table-striped data-table" style="margin:30px 0 0 0">
					  <thead>
						<tr>
						  <th>SO NUMBER</th>
						  <th>CUSTOMER NAME</th>
						  <th>PROJECT NAME</th>
						  <th>SO DATE</th>
						  <th>AMOUNT</th>
						  <th>PO NUMBER</th>
						  <th>ESTIMATED DELIVERY DATE</th>
						  <th>DATE ORDERED</th>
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
									  bi.tac ,
									  bo.*
									from
									  busduct_so b 
									  left join customer c 
										on b.`cust_id` = c.`cust_id` 
									  LEFT JOIN project p 
										on b.`project_id` = p.`project_id` 
									  LEFT join 
										(SELECT 
										  bi.`busduct_soid`,
										  SUM(bi.`busduct_amount`) AS amount,
										  SUM(bi.`bonds_others`) AS others,
										  SUM(bi.`testing_and_commissioning`) AS tac 
										FROM
										  busduct_item bi 
										group by bi.`busduct_soid`) as bi 
										ON b.`busduct_id` = bi.`busduct_soid` 
									   LEFT JOIN busduct_ordered bo
										ON b.`busduct_id` = bo.`busduct_id`
										
									WHERE b.`status` = 'ordered' 
									ORDER BY b.`busduct_sodate` ASC 
							";
							$query = mysqli_query($con,$sql);
							$count = mysqli_num_rows($query);
							if($count!=0){
								while($row = mysqli_fetch_assoc($query)){
						?>
									<tr id="trordered<?php echo $row['busduct_id'];  ?>">
										<td><?php echo $row['busduct_so']; ?></td>
										<td><?php echo $row['cust_name']; ?></td>
										<td><?php echo $row['project_name']; ?></td>
										<td><?php echo $row['busduct_sodate']; ?></td>
										<td><?php echo number_format($row['amount']); ?></td>
										<td><?php echo $row['po_number']; ?></td>
										<td><?php echo $row['estimated_deliverydate']; ?></td>
										<td><?php echo $row['date_ordered']; ?></td>
										<td>
											<a onClick="backToNew('<?php echo $row['busduct_id'];  ?>')" class="btn btn-info icon icon-undo">
											<a onClick="editOrdered('<?php echo $row['busduct_id'];  ?>')" class="btn btn-success icon icon-pencil">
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