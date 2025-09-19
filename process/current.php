
<?php 

 include("../connection/connection.php");
 include('../include/functions.php');

$sql = "SELECT s.*,i.* FROM so_number AS s LEFT JOIN item AS i ON s.so_number = i.so_number WHERE s.so_number = i.so_number AND s.status = 'pending'  ORDER BY CASE WHEN i.`delivery_date` IS NULL THEN 1 ELSE 0 END, i.`delivery_date`
";
$result = mysqli_query($con,$sql);
while($row = mysqli_fetch_assoc($result)){
$item_number = $row['item_number'];
$so_number = $row['so_number'];
			?>
            	<tr>
                	<td><?php echo $row['so_number'] ?></td>
                    <td><?php echo $row['cust_name'] ?></td>
                    <td><?php echo $row['prject_name'] ?></td>
                    <td><?php echo $row['item_number'] ?></td>
                    <td><?php echo $row['qty'] ?></td>
                    <td><?php echo $row['lcf'] ?></td>
                    <td><?php echo $row['section'] ?></td>
                    <td><?php echo $row['panel_desc'] ?></td>
                    <td><?php echo $row['prod_line'] ?></td>
                    <td><?php echo strtoupper($row['eic']); ?></td>
                    <td><?php echo $row['send_date']; ?></td>
                     <td><?php
								if($row['send_date']==''){
									echo 'For Drawing';
								}else if($row['edw']!=''){
									echo 'Approved';
								}
								else if($row['send_date']!=''&&$row['date_approve']==''){
									echo 'For Approval';
								}
					?>
                    </td>
                    <td><?php echo $row['date_approve'];  ?></td>
                    <?php
						$data =  getAcctgDp($con,$so_number,$item_number);
					?>
                    <td><?php echo $data['dp_date']; ?></td>
                    <td><?php echo strtoupper(getName($con,$data['dp_user'])); ?></td>
                    <td><?php echo ($row['edw']=="")?'':$row['edw'].'th Week'.' ('.$row['delivery_date'].')' ?>
                    </td>
                    <td>
                    <?php
							$then = $row['delivery_date'];
							 
							//Convert it into a timestamp.
							$then = strtotime($then);
							 
							//Get the current timestamp.
							$now = time();
							 
							//Calculate the difference.
							$difference = ($then)-$now;
							 
							//Convert seconds into days.
							$days = floor($difference / (60*60*24) );
							if($row['edw']==""){
								echo '';
							}else{
								if(getDeliveredQty($con,$so_number,$item_number)==$row['qty']){
									echo '';
								}else{
									echo ($days+1).' Days';
								}
							}
							
						?>
                    </td>
                     <td><?php 
							if(checkBoc($con,$so_number,$item_number)!=''){
					?>
                    			<a href="#" onClick="viewBoc('<?php echo $so_number ?>','<?php echo $item_number ?>')" class="btn btn-mini  btn-block">View</a>
                    <?php }?>            
                    </td>
                  	<td>
                      <?php 
							if(checkBom($con,$so_number,$item_number)!=''){
					?>
                    			<a href="#" onClick="viewBom('<?php echo $so_number ?>','<?php echo $item_number ?>')" class="btn btn-mini  btn-block">View</a>
                    <?php }?>  
                    </td>
                    <td>
                     <?php 
							if(checkBocAddDeduct($con,$so_number,$item_number)!=''){
					?>
                    			<a href="#" onClick="viewBocAddDec('<?php echo $so_number ?>','<?php echo $item_number ?>')" class="btn btn-mini  btn-block">View</a>
                    <?php }?>  
                    </td>
                    <td>
                     <?php 
							if(checkBomAddDeduct($con,$so_number,$item_number)!=''){
					?>
                    			<a href="#" onClick="viewBomAddDec('<?php echo $so_number ?>','<?php echo $item_number ?>')" class="btn btn-mini  btn-block">View</a>
                    <?php }?>
                    </td>
                    <td><?php echo strtoupper(getName($con,getCIC($con,$so_number,$item_number))); ?></td>
					<td>
					<?php if(checkPdf($con,$so_number,$item_number)!=''){ ?>
					<a id="" onClick="viewApproved('<?php echo checkPdf($con,$so_number,$item_number)  ?>')" class="btn btn-mini">View Drawing</a>
					<?php } ?>
					</td>
                    <td>
                    	<?php
							$highest_value = 0;
							$mo_number = getMoNumber($con,$so_number,$item_number);
							$sql8 = "Select po_number from mo_po WHERE mo_number = '$mo_number'";
							$query = mysqli_query($con,$sql8);
							$count7 = mysqli_num_rows($query);
							if($count7!=0){
								while($row8 = mysqli_fetch_assoc($query)){
									$po_number = $row8['po_number'];
									$po_duedate =  getPoDate($con,$po_number);
									$dates = strtotime($po_duedate);
										if ($dates > $highest_value) {
											$highest_value = $dates;
										}
								}
								echo '<strong>'.date('Y-m-d',$highest_value).'</strong>';
								
							}
						?>	
                    </td>
                    <td>
                    	<?php if(getMoNumber($con,$so_number,$item_number)!=''){ ?>
                    	<a id="mo_num" onClick="openmodal('<?php echo getMoNumber($con,$so_number,$item_number); ?>')" class="btn btn-mini"><?php echo getMoNumber($con,$so_number,$item_number); ?></a>
                        <?php } ?>
                    </td>
                    <td>
                    <?php 
							$sql1 = "Select date from control_number WHERE item_number = '$item_number' and so_number = '$so_number'";
							$result1 = mysqli_query($con,$sql1);
							$count = mysqli_num_rows($result1);
							if($count!=0){
								while($row1 = mysqli_fetch_assoc($result1)){
									echo $row1['date'].'<br>';
								}
							}
							
							
						 ?>	
					
                    </td>
                   
                    <td>
                    	<?php if(checkPdf($con,$so_number,$item_number)!=''){ ?>
                    		<a href="#" onClick="allDrawings('<?php echo $so_number ?>','<?php echo $item_number ?>')" class="btn btn-mini btn-info">View All</a>
                        <?php } ?>    
                    </td>
                    <td>
                    	<?php 
							$sql2 = "Select ctrl_num from control_number WHERE item_number = '$item_number' and so_number = '$so_number'";
							$result2 = mysqli_query($con,$sql2);
							$count1 = mysqli_num_rows($result2);
							if($count1!=0){
								while($row2 = mysqli_fetch_assoc($result2)){
									$dr_number = array($row2['ctrl_num']);
									echo $row2['ctrl_num'].'<br>';
								}
							}
						 ?>
                    
                    </td>
                    <td>
                    	<?php 
							$sql3 = "Select mfg_dateapproved from control_number WHERE item_number = '$item_number' and so_number = '$so_number'";
							$result3 = mysqli_query($con,$sql3);
							$count2 = mysqli_num_rows($result3);
							if($count2!=0){
								while($row3 = mysqli_fetch_assoc($result3)){
									echo $row3['mfg_dateapproved'].'<br>';
								}
							}
						 ?>
                    </td>
                    <td><?php echo strtoupper(getName($con,getMIC($con,$so_number,$item_number))); ?></td>
                    <td>
                    	<?php 
							$sql4 = "Select date_accepted from control_number WHERE item_number = '$item_number' and so_number = '$so_number'";
							$result4 = mysqli_query($con,$sql4);
							$count3 = mysqli_num_rows($result4);
							if($count3!=0){
								while($row4 = mysqli_fetch_assoc($result4)){
									echo $row4['date_accepted'].'<br>';
								}
							}
						 ?>
                    
                    </td>
                    <td><?php 
						/*******************BARCODE DETAILS**************/
						if(getSoStatus($con,$so_number)=='ok'){
							//echo 1;
						?>
                        	<a href="#" class="btn btn-mini btn-warning" onClick="viewBarcodeOk('<?php echo $so_number ?>','<?php echo $item_number ?>')">View</a> 
                    <?php    	
						}else{
							//echo 2;
							if(checkBarocdeIfNull($con,$so_number,$item_number)!=""){
						?>
                        	
                        	<a href="#" class="btn btn-mini btn-warning" onClick="viewBarcode('<?php echo $so_number ?>','<?php echo $item_number ?>')">View</a>
                    <?php
							}
						}
					?>
                    </td>
                    <td>
                    <?php if(getSoStatus($con,$so_number)=='ok'){ ?>
                    		<a class="btn btn-block btn-mini"  href="#" onClick="viewOrderOk('<?php echo $so_number ?>','<?php echo $item_number ?>')">ORDERSHEET</a></td>
                    <?php }else{ 
								if(checkBarocdeIfNull($con,$so_number,$item_number)!=""){
					?>
                    				<a href="#" class="btn btn btn-mini" onClick="viewOrder('<?php echo $so_number ?>','<?php echo $item_number ?>')">ORDERSHEET</a>
                    <?php }} ?>        
                    <td><?php echo getMfgQty($con,$row['so_number'],$row['item_number']); ?></td>
                    <td><?php echo getFpft($con,$row['so_number'],$row['item_number']) ?></td>
                    <td>
                    	<?php 
							$sql5 = "Select dr_number,dr_date from delivery_receipt WHERE item_number = '$item_number' and so_number = '$so_number'";
							$result5 = mysqli_query($con,$sql5);
							$count4 = mysqli_num_rows($result5);
							if($count4!=0){
								while($row5 = mysqli_fetch_assoc($result5)){
									echo $row5['dr_number'].'<br>';
								}
								
								
							}
							
						 ?>
                     </td>
                     <td>
                     	<?php 
							$sql6 = "Select dr_number,dr_date from delivery_receipt WHERE item_number = '$item_number' and so_number = '$so_number'";
							$result6 = mysqli_query($con,$sql6);
							$count5 = mysqli_num_rows($result6);
							if($count5!=0){
								while($row6 = mysqli_fetch_assoc($result6)){
									$dr =  $row6['dr_number'];
										$sql7 = "Select si_number from sales_invoice WHERE dr_number = '$dr'";
										$result7 = mysqli_query($con,$sql7);
										$count6 = mysqli_num_rows($result7);
										if($count6!=0){
											while($row7 = mysqli_fetch_assoc($result7)){
												echo $row7['si_number'].'<br>';
											}
										}
								}
							}
							
						 ?>
                     </td>
                     <td><?php echo getDeliveredQty($con,$row['so_number'],$row['item_number']) ?></td>
                     <td><?php echo getDeliveredDate($con,$row['so_number'],$row['item_number']); ?></td>
               </tr>
            <?php		
					
				}
				
			?>
            
<script>
		checkNearDeliver();
		function checkNearDeliver(){
			$('table tr td:nth-child(17)').each(function(){
				var days = parseInt($(this).html())
				
				if(days<14){
					$(this).parent().css("color","#ff6666");
				}
				
			})
		}
</script>

