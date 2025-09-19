<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
						$sql = "Select i.*,s.* from item i 
								LEFT JOIN so_number s ON i.so_number = s.so_number
								WHERE i.item_type = 'm' and dr_input = 'no' ";
						$query = mysqli_query($con,$sql);
						while($row = mysqli_fetch_assoc($query)){
					?>		
						
						 <tr>
							<td><input type='checkbox' id='itemid' value='<?php echo $row['item_id'] ?>'></td>
							<td><?php echo $row['so_number']; ?></td>
							<td><?php echo $row['item_number']; ?></td>
							<td><?php echo $row['cust_name']; ?></td>
							<td><?php echo $row['prject_name']; ?></td>
							<td><?php echo $row['qty']; ?></td>
							<td><?php echo number_format($row['unit_price'],2); ?></td>
							<td><?php echo number_format($row['qty']*$row['unit_price'],2); ?></td>
						 </tr>
					<?php 
						}
  }
					?>					
    