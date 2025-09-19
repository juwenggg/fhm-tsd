<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend"){
	  include("include/cookie.php");
	  include("include/functions.php");
	  $sonum = $_POST['sonum'];
?>
				<?php
						$sql_ctrlnum = "SELECT c.*,s.so_number,s.cust_name,s.prject_name FROM control_number c 
										LEFT JOIN so_number s ON c.so_number = s.so_number 
										WHERE c.rcvd_by IS NOT NULL and s.status = 'pending'  and c.so_number = '$sonum'
										GROUP BY c.ctrl_num";
						$result_ctrlnum = mysqli_query($con,$sql_ctrlnum);
						if(mysqli_num_rows($result_ctrlnum)!=0){
							while($row_so = mysqli_fetch_assoc($result_ctrlnum)){
									$ctrl_num = $row_so['ctrl_num'];
								
						?>
                        	<tr>
                            	<td><b><?php echo $row_so['so_number']; ?></b></td>
                                <td><b><?php echo $row_so['cust_name']; ?></b></td>
                                <td><b><?php echo $row_so['prject_name']; ?></b></td>
                                <td><b><?php echo strtoupper($row_so['ctrl_num']); ?></b></td>
                                <td>
                               <?php
					 			$sql_ctrlnum1 = "Select item_number from control_number WHERE new_ctrl='no' and is_assign=0 and ctrl_num = '$ctrl_num' ";				
								$result_ctrlnum1 = mysqli_query($con,$sql_ctrlnum1);
								$count  = mysqli_num_rows($result_ctrlnum1);
								$counter = 1;
								if($count>0){
									while($row_so1 = mysqli_fetch_assoc($result_ctrlnum1)){
					?>
                                    	<?php echo $row_so1['item_number'];
											echo ($count!=$counter)?' , ':' ';
											$counter++;
													
										 ?>
                     <?php
										}
									}
					  ?>         
                      			</td>
                                <td>
                                	<a class="btn btn-success" href="../view_upload.php?filename=<?php echo $row_so['dwg']; ?>"><?php echo $row_so['dwg'] ; ?></a>
                                    <?php if($row_so['dwg1']!=''){ ?>
                                	<a class="btn btn-success" href="../view_upload2.php?filename=<?php echo $row_so['dwg1']; ?>"><?php echo $row_so['dwg1'] ; ?></a>
                                    <?php } ?>
                                    <?php if($row_so['dwg2']!=''){ ?>
                                	<a class="btn btn-success" href="../view_upload3.php?filename=<?php echo $row_so['dwg2']; ?>"><?php echo $row_so['dwg2'] ; ?></a>
                                    <?php } ?>
                                </td>
                                <td><a class="btn btn-info" href="../download_dxf.php?filename=<?php echo $row_so['dxf_file']; ?>">download</a></td>
                                <td><?php echo strtoupper(getName($con,$row_so['user_id'])); ?></td>
                                <td><?php echo getStatus($row_so['status']); ?></td>
                                <td><?php echo $row_so['date']; ?></td>
                               </tr>
                   <?php
						}
					}
					?>
                
           


<?php
  }
?>

