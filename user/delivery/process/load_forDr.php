 
<?php
	session_start();
	include("../../../connection/connection.php");
	include('../include/functions.php');
						$sonum = $_GET['sonum'];
						$sql_item = "
									SELECT 
											  i.*,
											  m.* 
											FROM
											  item AS i 
											  LEFT JOIN fpft AS m 
												ON i.item_number = m.item_number 
												AND i.so_number = m.so_number 
											  LEFT JOIN
											   so_number s
											  ON
											   i.`so_number` = s.`so_number`
											WHERE m.so_number = '$sonum' 
											  AND i.status = 'pending' AND s.`status` = 'pending'
											  AND m.is_dr = 'no' 
											ORDER BY i.item_number * 1 
									";
						$result_item = mysqli_query($con,$sql_item);
						if(mysqli_num_rows($result_item)>0){
							while($row_so = mysqli_fetch_assoc($result_item)){
						?>
                        	<tr>
                            	<td><input type="checkbox" id="chk<?php echo $row_so['fpft_id']; ?>" name="chk" value="<?php echo $row_so['fpft_id']; ?>"></td>
                            	<td><?php echo $row_so['so_number']; ?></td>
                                <td><?php echo $row_so['item_number']; ?></td>
								<td style="background-color:#DCC6E0"><?php echo $row_so['qty']; ?></td>
                                <td><?php echo strtoupper($row_so['panel_desc']); ?></td>
                                <td><?php echo $row_so['prod_line']; ?></td>
                                <td><?php echo $row_so['section']; ?></td>
                                <td><?php echo $row_so['lcf']; ?></td>
                                <td><?php echo $row_so['edw'].'th Week'." (".$row_so['delivery_date']." )"; ?></td>
                                <td style="background-color:#C5EFF7"><?php echo $row_so['ctrl_num']; ?></td>
                                <td style="background-color:#C5EFF7"><?php echo $row_so['fpft_actual'] ?></td>
                                <td style="background-color:#C5EFF7"><?php echo $row_so['date'];?></td>
                               </tr>
                   <?php
								
				   			}	
						}else{
							echo 'No Pending SO';	
						}
					?>
		