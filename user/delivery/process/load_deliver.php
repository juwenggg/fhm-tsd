<?php
	session_start();
	include("../../../connection/connection.php");
	include("../include/functions.php");
?>


                 <?php
                  		$sql = "
								SELECT 
								  d.*,
								  s.*,
								  si.si_number,
								 d.`item_number`
								FROM
								  delivery_receipt AS d 
								  LEFT JOIN so_number AS s 
									ON d.so_number = s.so_number 
								  LEFT JOIN sales_invoice AS si 
									ON si.dr_number = d.dr_number 
								WHERE d.is_approved = 'yes' 
								  AND is_delivered = 'no' 

						";
						$result_select = mysqli_query($con,$sql);
						if(mysqli_num_rows($result_select)>0){
							while($row_select = mysqli_fetch_assoc($result_select)){
								$dr = $row_select['dr_number'];
						?>
                        <tr>
                        		<td><input type="checkbox" name="chk" id="chk" value="<?php echo $row_select['delivery_id']; ?>"></td>
                        		<td><?php echo $row_select['dr_number']; ?></td>
                                <td><?php echo $row_select['dr_date']; ?></td>
                                <td><?php echo $row_select['dr_qty']; ?></td>
                                <td><?php echo $row_select['si_number']; ?></td>
                                <td style="background-color:#3498db;color:white"><?php echo $row_select['so_number']; ?></td>
                                <td style="background-color:#3498db;color:white"><?php echo $row_select['cust_name']; ?></td>
                                <td style="background-color:#3498db;color:white"><?php echo $row_select['prject_name']; ?></td>
                                <td style="background-color:#3498db;color:white"><?php echo $row_select['item_number']; ?></td>
                                <td><?php echo ($row_select['is_approved']=='yes')?'Approved':'For Approval'; ?></td>
                                <td><?php echo $row_select['date_approved']; ?></td>
                                <td><?php echo ucfirst($row_select['approved_by']); ?></td>
                                
                        </tr>
                   <?php
				   			}
						}
                     ?>
               
