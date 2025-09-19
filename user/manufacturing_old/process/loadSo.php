
<?php
	session_start();
	include("../../../connection/connection.php");
						$sql = "Select * from so_number WHERE status='pending'";
						$result_select = mysqli_query($con,$sql);
						if(mysqli_num_rows($result_select)>0){
							while($row_select = mysqli_fetch_assoc($result_select)){
								$so_number = $row_select['so_number'];
						?>
                        <tr>
                        		<td><?php echo $row_select['so_number']; ?></td>
                                <td><?php echo $row_select['prject_name']; ?></td>
                                <td><?php echo $row_select['cust_name']; ?></td>
                                <td><?php echo ucfirst($row_select['status']); ?></td>
                                <td><center><a href="view_so.php?so_number=<?php echo $so_number; ?>" class="btn btn-info ">View Item</a></center></td>
                        </tr>
                   <?php
				   			}
						}else{
					?>
                    		
                    <?php 
						}
					?>