<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
?>			
			<table class="table table-bordered table-striped ">
                  <thead>
                    <tr>
					  <th></th>
                      <th>DR NUMBER</th>
                      <th>DR DATE</th>
                      <th>DR QTY</th>
                      <th>SO NUMBER</th>
                      <th>CUSTOMER NAME</th>
                      <th>PROJECT NAME</th>
                      <th>ITEM NUMBER</th>
                      <th>ACCOUNTING STATUS</th>
                      <th>UPDATE</th>
                    </tr>
                  </thead>
                 <tbody>
                 <?php
                  		$sql = "Select d.*,s.* from delivery_receipt As d 
								LEFT JOIN so_number AS s ON d.so_number = s.so_number  
								WHERE d.is_delivered = 'no' and d.is_approved = 'no' and ctrl_num IS NOT NULL";
						$result_select = mysqli_query($con,$sql);
						if(mysqli_num_rows($result_select)>0){
							while($row_select = mysqli_fetch_assoc($result_select)){
						?>
                        <tr id="tr_list<?php echo $row_select['delivery_id']; ?>">
								<td><input type="checkbox" id="chk_drid" value="<?php echo $row_select['delivery_id']; ?>"></td>
                        		<td id="tbl_drnum<?php echo $row_select['delivery_id']; ?>"><?php echo $row_select['dr_number']; ?></td>
                                <td id="tbl_drdate<?php echo $row_select['delivery_id']; ?>"><?php echo $row_select['dr_date']; ?></td>
                                <td><?php echo $row_select['dr_qty']; ?></td>
                                <td style="background-color:#3498db;color:white"><?php echo $row_select['so_number']; ?></td>
                                <td style="background-color:#3498db;color:white"><?php echo $row_select['cust_name']; ?></td>
                                <td style="background-color:#3498db;color:white"><?php echo $row_select['prject_name']; ?></td>
                                <td style="background-color:#3498db;color:white"><?php echo $row_select['item_number']; ?></td>
                                <td><?php echo ($row_select['is_approved']=='yes')?'Approved':'For Approval'; ?></td>
                                <td>
									<button class="btn btn-info" data-toggle="modal" data-target="#mdl_dr" onclick="updateDr('<?php echo $row_select['delivery_id']; ?>','<?php echo $row_select['dr_number']; ?>','<?php echo $row_select['dr_date']; ?>','<?php echo $row_select['so_number']; ?>'	,'<?php echo $row_select['item_number']; ?>','<?php echo $row_select['dr_qty']; ?>')">
										<span class="icon icon-pencil" ></span>
									</button>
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