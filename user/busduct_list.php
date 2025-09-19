
<?php

session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
   function __autoload($class_name){
	include 'class/class.'.$class_name.'.php';
  }
  if(isset($_GET['bid_id'])){
	$bid5 = $_GET['bid_id'];
  }
?>
			
					
			<table class="table table-bordered table-striped" style="margin:30px 0 0 0">
					  <thead>
						<tr>
						  <th>SO NUMBER</th>
						  <th>AMOUNT</th>
						  <th>TESTING AND COMMISIONING</th>
						  <th>BONDS / OTHERS</th>
						  <th>ACTION</th>
						 </tr>
					  </thead>
					  <tbody>
						<?php
							$row = BusductItem::__fetchItem($con,$bid5);
							if($row->num_rows>0){
								while($row1 = $row->fetch_assoc()){
						?>
									<tr id="trdeletion<?php echo $row1['busduct_itemid'];  ?>">
										<td><?php echo $row1['busduct_so']; ?></td>
										<td><?php echo number_format($row1['busduct_amount'],2); ?></td>
										<td><?php echo number_format($row1['testing_and_commissioning'],2); ?></td>
										<td><?php echo number_format($row1['bonds_others'],2); ?></td>
										<td>
											<?php
												if($row1['busduct_amount']>0){
											?>
											<a onClick="deleteItem('<?php echo $row1['busduct_itemid'];  ?>')" class="btn btn-danger icon icon-trash">
											<?php
												}
											?>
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