<?php
  session_start();
  include("../../connection/connection.php");
  include("include/functions.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
	  			$sonum = $_GET['sonum'];
				$sql_item = "Select i.* from item AS i WHERE (i.so_number='$sonum')";
						$result_item = mysqli_query($con,$sql_item);
						if(mysqli_num_rows($result_item)>0){
							while($row_so = mysqli_fetch_assoc($result_item)){
								updateStatus($con,$row_so['item_number'],$sonum,$row_so['qty'],selectActual_Delivered($con,$row_so['item_number'],$row_so['so_number']));
						?>
                        	<tr>
                            	<td><?php echo $row_so['so_number']; ?></td>
                                <td><?php echo $row_so['item_number']; ?></td>
                                <td><?php echo strtoupper($row_so['panel_desc']); ?></td>
                                <td><?php echo $row_so['prod_line']; ?></td>
                                <td><?php echo $row_so['section']; ?></td>
                                <td><?php echo $row_so['lcf']; ?></td>
                                <td><?php echo $row_so['qty']; ?>
                                	<input type="hidden" name="so" id="so<?php echo $row_so['item_number']; ?>" value="<?php echo $row_so['so_number']; ?>">
                                    <input type="hidden" name="items" id="items<?php echo $row_so['item_number']; ?>" value="<?php echo $row_so['item_number']; ?>">
                                </td>
                                <?php 
									$ctrl = selectCtrl($con,$row_so['so_number'],$row_so['item_number']);
									if($ctrl!=''){ ?>
                                	<td><?php echo selectActual_Delivered($con,$row_so['item_number'],$row_so['so_number'])  ?></td>
                                <?php }else{ 
											echo '<td></td>';
									  }?>
                                <td><?php echo  strtoupper($row_so['status']); ?></td>
                                 <td>
                                 <?php if(selectCtrl($con,$row_so['so_number'],$row_so['item_number'])!=''){ ?>
                                	<span class="icon24 icomoon-icon-arrow-up-2 green"></span>
									<?php
										$total = 0;$pending = 0;
										$total = $row_so['qty'];
										$pending = selectActual_Delivered($con,$row_so['item_number'],$row_so['so_number']);
										$ave = $pending/$total;
										$percent =  number_format($ave*100,0);
										echo $percent;
									?>
                                    %  
                                    <span class="pull-right strong">100%</span>
                                    <div class="progress progress-striped ">
                                      <div style="width: <?php echo $percent; ?>%;" class="bar"></div>
                                    </div>	
                                    <?php  } ?>
                                </td>
                            </tr>
                            <?php
								  if(countStatus($con,$sonum)==countAllItem($con,$sonum)){
									  if(countStatus($con,$sonum)!=0&&countAllItem($con,$sonum)!=0){
										  updateSo($con,$sonum);
									  }
								  }
							   ?>
                   <?php
				   			}
						}else{
							echo 'No Pending SO';	
						}
  }
					?>