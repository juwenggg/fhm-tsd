 <?php
 session_start();
include("../../../connection/connection.php");
                  		$sql = "
							SELECT 
								d.*,s.* 
							FROM 
								delivery_receipt d 
							LEFT JOIN 
								so_number s 
							ON 
								d.so_number = s.so_number AND d.is_approved = 'no' 
							LEFT JOIN 
								item i
							ON
								d.`so_number` = i.`so_number` AND d.`item_number` = i.`item_number`
							WHERE 
								d.is_approved = 'no' AND s.`status` = 'pending' AND i.`status` = 'pending'
						";
						$result_select = mysqli_query($con,$sql);
						if(mysqli_num_rows($result_select)>0){
							while($row_select = mysqli_fetch_assoc($result_select)){
								$so_number = $row_select['so_number'];
						?>
                        <tr id="drlist<?php echo $row_select['delivery_id']  ?>">
                        		<td><input type="checkbox" name="chk" id="chk" value="<?php echo $row_select['delivery_id']  ?>"></td>
                        		<td style="background-color:#C5EFF7"><?php echo $row_select['dr_number']; ?></td>
                                <td style="background-color:#C5EFF7"><?php echo $row_select['dr_date']; ?></td>
								<td style="background-color:#C5EFF7"><?php echo $row_select['dr_qty']; ?></td>
                                <td><?php echo $row_select['so_number']; ?></td>
							    <td><?php echo $row_select['item_number']; ?></td>
                                <td><?php echo $row_select['cust_name']; ?></td>
                                <td><?php echo $row_select['prject_name']; ?></td>
                           </tr>
                   <?php
				   			}
						}
                     ?>


