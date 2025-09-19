<?php
  session_start();
  include("../../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="receiving"){
	  include("include/cookie.php");

?>
		<table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>BARCODE</th>
                   </tr>
                </thead>
                <tbody>
                  <?php
                      $sql5 = "SELECT * FROM receiving WHERE receive_date IS NULL";
                      $result5 = mysqli_query($con,$sql5);
                      $countItemParts = mysqli_num_rows($result5);
                      if($countItemParts!=0){
                          while($row5 = mysqli_fetch_assoc($result5)){
							  $barcode = $row5['barcode'];;
                      ?>
                                  <tr>
                                     
									  <?php 
									    $sql = "Select * from barcode_destination WHERE barcode = '$barcode'";
										$qry = mysqli_query($con,$sql);
										$rs = mysqli_fetch_row($qry);
										$metal_process = $rs[2];
										$metal_scan = $rs[3];
										$welding_process = $rs[4];
										$welding_scan = $rs[5];
										$painting_process = $rs[6];
										$painting_scan	= $rs[7];
										$conveyor_process = $rs[8];
										$conveyor_scan = $rs[9];
										//echo $barcode;
										//echo $barcode ."---------------".$metal_process.' '.$metal_scan.' '.$welding_process.' '.$welding_scan.' '.$painting_process.' '.$painting_scan.' '.$conveyor_process.' '.$conveyor_scan.'<br/>';
										if($metal_process=='yes'&&$welding_process=='yes'&&$painting_process=='yes'&&$conveyor_process=='yes'){
											if($metal_scan=='yes'&&$welding_scan=='yes'&&$painting_scan=='yes'&&$conveyor_scan=='yes'){
												//scan
												echo '<td>';	
												echo  $barcode;
												echo '</td>';
											}
										}else if($metal_process=='no'&&$welding_process=='yes'&&$painting_process=='yes'&&$conveyor_process=='yes'){
											if($metal_scan=='no'&&$welding_scan=='yes'&&$painting_scan=='yes'&&$conveyor_scan=='yes'){
												//scan
												echo '<td>';		
												echo  $barcode;
												echo '</td>';
											}
										}else if($metal_process=='no'&&$welding_process=='no'&&$painting_process=='yes'&&$conveyor_process=='yes'){
											if($metal_scan=='no'&&$welding_scan=='no'&&$painting_scan=='yes'&&$conveyor_scan=='yes'){
												//scan 
												echo '<td>';		
												echo  $barcode;
												echo '</td>';
											}
										}else if($metal_process=='no'&&$welding_process=='no'&&$painting_process=='yes'&&$conveyor_process=='no'){
											if($metal_scan=='no'&&$welding_scan=='no'&&$painting_scan=='yes'&&$conveyor_scan=='no'){
												//scan 
												echo '<td>';		
												echo  $barcode;
												echo '</td>';
											}
										}else if($metal_process=='no'&&$welding_process=='yes'&&$painting_process=='yes'&&$conveyor_process=='no'){
											if($metal_scan=='no'&&$welding_scan=='yes'&&$painting_scan=='yes'&&$conveyor_scan=='no'){
												//scan 
												echo '<td>';		
												echo  $barcode;
												echo '</td>';
											}
										}else if($metal_process=='yes'&&$welding_process=='yes'&&$painting_process=='yes'&&$conveyor_process=='no'){
											if($metal_scan=='yes'&&$welding_scan=='yes'&&$painting_scan=='yes'&&$conveyor_scan=='no'){
												//scan 
												echo '<td>';		
												echo  $barcode;
												echo '</td>';
											}
										}else if($metal_process=='yes'&&$welding_process=='yes'&&$painting_process=='no'&&$conveyor_process=='no'){
											if($metal_scan=='yes'&&$welding_scan=='yes'&&$painting_scan=='no'&&$conveyor_scan=='no'){
												//scan 
												echo '<td>';		
												echo  $barcode;
												echo '</td>';
											}
										}else if($metal_process=='yes'&&$welding_process=='no'&&$painting_process=='no'&&$conveyor_process=='no'){
											if($metal_scan=='yes'&&$welding_scan=='no'&&$painting_scan=='no'&&$conveyor_scan=='no'){
												//scan 
												echo '<td>';		
												echo  $barcode;
												echo '</td>';
											}
										}else if($metal_process=='yes'&&$welding_process=='no'&&$painting_process=='yes'&&$conveyor_process=='yes'){
											if($metal_scan=='yes'&&$welding_scan=='no'&&$painting_scan=='yes'&&$conveyor_scan=='yes'){
												//scan 
												echo '<td>';		
												echo  $barcode;
												echo '</td>';
											}
										}else if($metal_process=='no'&&$welding_process=='yes'&&$painting_process=='no'&&$conveyor_process=='no'){
											if($metal_scan=='no'&&$welding_scan=='yes'&&$painting_scan=='no'&&$conveyor_scan=='no'){
												//scan 
												echo '<td>';		
												echo  $barcode;
												echo '</td>';
											}
										}else if($metal_process=='no'&&$welding_process=='no'&&$painting_process=='yes'&&$conveyor_process=='no'){
											if($metal_scan=='no'&&$welding_scan=='no'&&$painting_scan=='yes'&&$conveyor_scan=='no'){
												//scan 
												echo '<td>';		
												echo  $barcode;
												echo '</td>';
											}
										}else if($metal_process=='yes'&&$welding_process=='no'&&$painting_process=='yes'&&$conveyor_process=='no'){
											if($metal_scan=='yes'&&$welding_scan=='no'&&$painting_scan=='yes'&&$conveyor_scan=='no'){
												//scan 
												echo '<td>';		
												echo  $barcode;
												echo '</td>';
											}
										}
									?>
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