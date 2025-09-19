<?php
  session_start();
  include("../../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="painting"){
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
                      $sql5 = "SELECT p.* FROM painting p LEFT JOIN parts pt ON p.barcode = pt.barcode  WHERE p.start_date IS NULL AND pt.isSet = 'yes' ORDER BY p.start_date DESC";
                      $result5 = mysqli_query($con,$sql5);
                      $countItemParts = mysqli_num_rows($result5);
                      if($countItemParts!=0){
                          while($row5 = mysqli_fetch_assoc($result5)){
							  $barcode = $row5['barcode'];
							 // echo "barcode"." "." metal process"." "."metal scan"." "."welding process"." "."Welding scan"." <br/>";
                      ?>
                                  <tr>
                                     
									  <?php 
									    $sql = "Select metal_process, metal_scan,welding_process,welding_scan from barcode_destination WHERE barcode = '$barcode'";
										$qry = mysqli_query($con,$sql);
										$rs = mysqli_fetch_row($qry);
										$metal_process = $rs[0];
										$metal_scan = $rs[1];
										$welding_process = $rs[2];
										$welding_scan = $rs[3];
										//echo $barcode;
										
										//echo $metal_process." ".$metal_scan." ".$welding_process." ".$welding_scan." <br/>";
										if($metal_process=='yes'&&$welding_process=='yes'){
											if($metal_scan=='yes'&&$welding_scan=='yes'){
												//scan
												echo '<td>';	
												echo  $barcode;
												echo '</td>';
											}
										}else if($metal_process=='no'&&$welding_process=='yes'){
											if($welding_scan=='yes'){
												//scan
												echo '<td>';		
												echo  $barcode;
												echo '</td>';
											}
										}else if($metal_process=='yes'&&$welding_process=='no'){
											if($metal_scan=='yes'){
												//scan 
												echo '<td>';		
												echo  $barcode;
												echo '</td>';
											}
										}else if($metal_process=='no'&&$welding_process=='no'){
												echo '<td>';		
												echo  $barcode;
												echo '</td>';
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