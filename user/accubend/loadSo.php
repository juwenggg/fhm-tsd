<?php
	session_start();
	include("../../connection/connection.php");
?>

<?php
	
						$sql = "SELECT c.so_number, s.prject_name, s.cust_name,s.status FROM control_number c LEFT JOIN so_number s ON c.so_number = c.so_number WHERE c.rcvd_by!='' AND s.`status` = 'pending' GROUP BY c.`so_number`";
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
							echo 'No Pending SO';
						}
					?>