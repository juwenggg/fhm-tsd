 
<?php
	session_start();
	if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
		if(isset($_GET['dr_number'])){
			include("../../../connection/connection.php");
						$dr_number = $_GET['dr_number'];
						$sql_item = "
							SELECT dr.*,i.`unit_price`,i.qty,s.`cust_name`,s.`prject_name` FROM delivery_receipt dr
							LEFT JOIN item i ON dr.`so_number` = i.`so_number` AND dr.`item_number` = i.`item_number`
							LEFT JOIN so_number s ON s.`so_number` = dr.`so_number`
							WHERE dr_number = '$dr_number';
						";
						$result_item = mysqli_query($con,$sql_item);
						if(mysqli_num_rows($result_item)>0){
							while($row_so = mysqli_fetch_assoc($result_item)){
						?>
                        	<tr>
                            	<td><input type="checkbox" name="chk" value="<?php echo $row_so['delivery_id']; ?>"></td>
                            	<td><?php echo $row_so['so_number']; ?></td>
                                <td><?php echo $row_so['item_number']; ?></td>
								<td><?php echo $row_so['cust_name']; ?></td>
								<td><?php echo $row_so['prject_name']; ?></td>
                                <td><?php echo $row_so['qty']; ?></td>
                                <td><?php echo number_format($row_so['unit_price'],2); ?></td>
                                <td><b><?php echo  number_format($row_so['qty']*$row_so['unit_price'],2); ?></b></td>
                                <td><?php echo $row_so['dr_date'];?></td>
                               </tr>
                   <?php
								
				   			}	
						}
		}
	}
					?>
		