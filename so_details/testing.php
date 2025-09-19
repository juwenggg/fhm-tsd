<?php  
  include("../connection/connection.php");
  include("../include/functions.php");
  date_default_timezone_set("Asia/Manila");
 ?> 
		
		
<table id="example" class="table" cellspacing="0" width="100%" border="1">
        <thead>
            <tr>
				<th>SO_NUMBER</th>
				<th>ITEM_NUMBER</th>
				<th>CUSTOMER_NAME</th>
				<th>PROJECT_NAME</th>
				<th>QTY</th>
				<th>SECTION</th>
				<th>PANEL_DESCRIPTION</th>
				<th>PRODUCT_LINE</th>
				<th>ENGINEER_IN_CHARGE</th>
				<th>DCA_DATE_SUBMITTED</th>
				<th>DRAWING_STATUS</th>
				<th>DRAWING_DATE_APPROVED</th>
				<th>DOWNPAYMENT_DATE</th>
				<th>ACCOUNTING_IN_CHARGE</th>
				<th>ESTIMATED_DELIVERY_DATE</th>
				<th>DAYS_REMAINING</th>
				<th>BOC_UPLOADED</th>
				<th>BOM_UPLOADED</th>
				<th>BOC_+_-_UPLOADED</th>
				<th>BOM_+_-_UPLOADED</th>
				<th>CAD_IN_CHARGE</th>
				<th>APPROVED_DRAWING</th>
				<th>ETAC/DUE_DATE</th>
				<th>MO_NUMBER</th>	
				<th>CAD_DATE RELEASED TOACCUBEND</th>
				<th>CAD_UPLOADED DRAWINGS</th>
				<th>CONTROL_NUMBER</th>
				<th>MFG_APPROVED_DATE</th>
				<th>MFG_APPROVED_BY</th>
				<th>ACCUBEND_DATE_ACCEPTED</th>
				<th>BARCODE_DETALS</th>
				<th>ORDERSHEET</th>
				<th>MFG_FINISHED_QTY</th>	
				<th>QA_TOTAL_TESTED</th>
				<th>DR_NUMBER</th>
				<th>SALES_INVOICE_NUMBER</th>
				<th>DELIVERED_QTY</th>
				<th>DATE_DELIVERED</th>
				
            </tr>
        </thead>
        <tbody>
			<?php 
				$sql = "SELECT s.*,i.* FROM so_number AS s LEFT JOIN item AS i ON s.so_number = i.so_number WHERE s.status = 'pending'  and i.status = 'pending'";
				$result = mysqli_query($con,$sql);
				while($row = mysqli_fetch_assoc($result)){
					$item_number = $row['item_number'];
					$so_number = $row['so_number'];
			?>
            	<tr>
                	<td><?php echo $row['so_number'] ?></td>
					 <td><?php echo $row['item_number'] ?></td>
                    <td><?php echo $row['cust_name'] ?></td>
                    <td><?php echo $row['prject_name'] ?></td>
					<td><?php echo $row['qty'] ?></td>
                    <td><?php echo $row['section'] ?></td>
                    <td><?php echo $row['panel_desc'] ?></td>
                    <td><?php echo $row['prod_line'] ?></td>
                    <td><?php echo strtoupper($row['eic']); ?></td>
                    <td><?php echo $row['send_date']; ?></td>
                     <td><?php
								if($row['send_date']==''){
									echo 'For Drawing';
								}else if($row['send_date']!=''&&$row['date_approve']==''){
									echo 'For Approval';
								}else if($row['send_date']!=''&&$row['date_approve']!=''){
									echo 'Approved';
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
                    			<a href="#bocList" onClick="viewBoc('<?php echo $so_number ?>','<?php echo $item_number ?>')" class="btn btn-mini  btn-block">View</a>
                    <?php }?>            
                    </td>
                  	<td>
                      <?php 
							if(checkBom($con,$so_number,$item_number)!=''){
					?>
                    			<a href="#bomList" onClick="viewBom('<?php echo $so_number ?>','<?php echo $item_number ?>')" class="btn btn-mini  btn-block">View</a>
                    <?php }?>  
                    </td>
                    <td>
                     <?php 
							if(checkBocAddDeduct($con,$so_number,$item_number)!=''){
					?>
                    			<a href="#bocAddDec" onClick="viewBocAddDec('<?php echo $so_number ?>','<?php echo $item_number ?>')" class="btn btn-mini  btn-block">View</a>
                    <?php }?>  
                    </td>
                    <td>
                     <?php 
							if(checkBomAddDeduct($con,$so_number,$item_number)!=''){
					?>
                    			<a href="#bomAddDec" onClick="viewBomAddDec('<?php echo $so_number ?>','<?php echo $item_number ?>')" class="btn btn-mini  btn-block">View</a>
                    <?php }?>
                    </td>
                    <td><?php echo strtoupper(getName($con,getCIC($con,$so_number,$item_number))); ?></td>
					<td>
					<?php if(checkPdf($con,$so_number,$item_number)!=''){ ?>
					<a id="" href="#" onClick="viewApproved('<?php echo checkPdf($con,$so_number,$item_number)  ?>')" class="btn btn-mini">View Drawing</a>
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
                    	<a href="#myModal" onClick="openmodal('<?php echo getMoNumber($con,$so_number,$item_number); ?>')" class="btn btn-mini"><?php echo getMoNumber($con,$so_number,$item_number); ?></a>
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
                    	<?php if(ifCadHasDwg($con,$so_number,$item_number)!=''){ ?>
                    		<a href="#allD" onClick="allDrawings('<?php echo $so_number ?>','<?php echo $item_number ?>')" class="btn btn-mini btn-info">View All</a>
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
                        	<a href="#barcodeComplete" class="btn btn-mini btn-warning" onClick="viewBarcodeOk('<?php echo $so_number ?>','<?php echo $item_number ?>')">View</a> 
                    <?php    	
						}else{
							//echo 2;
							if(checkBarocdeIfNull($con,$so_number,$item_number)!=""){
						?>
                        	
                        	<a href="#barcode" class="btn btn-mini btn-warning" onClick="viewBarcode('<?php echo $so_number ?>','<?php echo $item_number ?>')">View</a>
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
                    				<a href="#orderSheet" class="btn btn btn-mini" onClick="viewOrder('<?php echo $so_number ?>','<?php echo $item_number ?>')">ORDERSHEET</a>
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
        </tbody>
	</table>
	
	<script>
	getNearDelivery();
	function viewApproved(approved_file){
		 var files = approved_file;
		 window.open("so_process/viewApproved.php?filename="+files);
	}
	function viewBoc(so_number,item_number){
		//$('#bocList').modal();
		$( "#bocList" ).dialog( "open" );
		$.ajax({
			type:'post',
			url:'so_process/loadBoc.php',
			data:{so_number:so_number,item_number:item_number},
			success:function(data){
				$('#resultBoc').html("");
				$('#resultBoc').append(data);
			}
		})
		
	}
	function viewBocAddDec(so_number,item_number){
		//$('#bocAddDec').modal();
		$( "#bocAddDec" ).dialog( "open" );
		$.ajax({
			type:'post',
			url:'so_process/loadBocAddDec.php',
			data:{so_number:so_number,item_number:item_number},
			success:function(data){
				$('#resultBocAddDec').html("");
				$('#resultBocAddDec').append(data);
			}
		})
	}
	function viewBomAddDec(so_number,item_number){
		//$('#bomAddDec').modal();
		$('#bomAddDec').dialog( "open" );
		$.ajax({
			type:'post',
			url:'so_process/loadBomAddDec.php',
			data:{so_number:so_number,item_number:item_number},
			success:function(data){
				$('#resultBomAddDec').html("");
				$('#resultBomAddDec').append(data);
			}
		})
	}
	function openmodal(mo_number){
		//$('#myModal').modal();
		$('#myModal').dialog("open")
		$('#modal_header').html(mo_number);
		$.ajax({
			type:'post',
			url:'so_process/load_mo.php',
			data:{mo_number:mo_number},
			success:function(data){
				$('#result').html("");
				$('#result').append(data);
			}
		})
		$.ajax({
			type:'post',
			url:'so_process/mo_pdf_file.php',
			data:{mo_number:mo_number},
			success:function(data){
				$('#mo_pdf_file').html("");
				$('#mo_pdf_file').append(data);
			}
		})
	}
	function allDrawings(so_number,item_number){
		$('#allD').dialog("open")
		$.ajax({
			type:'post',
			url:'so_process/loadDrawing.php',
			async: true,
			data:{so_number:so_number,item_number:item_number},
			success:function(data){
				$('#resultDrawing').html("");
				$('#resultDrawing').append(data);
				//alert(data);
			}
		})
	}
	function viewBom(so_number,item_number){
		$('#bomList').dialog("open");
		$.ajax({
			type:'post',
			url:'so_process/loadBom.php',
			data:{so_number:so_number,item_number:item_number},
			success:function(data){
				$('#resultBom').html("");
				$('#resultBom').append(data);
			}
		})
	}
	function viewBarcodeOk(so_number,item_number){
		$('#barcodeComplete').dialog("open");
		$.ajax({
			type:'post',
			url:'so_process/loadBarcodeComplete.php',
			data:{so_number:so_number,item_number:item_number},
			success:function(data){
				$('#loadBarcodeData').html("");
				$('#loadBarcodeData').append(data);
			}
		})
	}
	function viewBarcode(so_number,item_number){
		$('#barcode').dialog("open");
		$.ajax({
			type:'post',
			url:'so_process/loadBarcode.php',
			data:{so_number:so_number,item_number:item_number},
			async: false,
			success:function(data){
				$('#loadBarcode').html("");
				$('#loadBarcode').append(data);
			}
		})
	}
	function viewOrderOk(so_number,item_number){
		$('#orderSheetOk').dialog("open");
		$.ajax({
			type:'post',
			url:'so_process/loadOrderSheetOk.php',
			data:{so_number:so_number,item_number:item_number},
			success:function(data){
				$('#loadOrderOk').html("");
				$('#loadOrderOk').append(data);
			}
		})
	}
	function viewOrder(so_number,item_number){
		$('#orderSheet').dialog("open");
		$.ajax({
			type:'post',
			url:'so_process/loadOrderSheet.php',
			data:{so_number:so_number,item_number:item_number},
			success:function(data){
				$('#loadOrder').html("");
				$('#loadOrder').append(data);
			}
		})
	}
	
	function getNearDelivery(){
		$('table tr td:nth-child(16)').each(function(){
			var days = parseInt($(this).html())
			if(days<14){
				$(this).parent().css("color","#ff6666");
			}
		})
	}
		$(document).ready(function() {
			
			 /*var table = $('#example').DataTable( {
					fixedHeader: true
				} );*/
				
				$('#bcode').DataTable( {
					fixedHeader: true
				} )
				 var table = $('#example').DataTable( {
						scrollY:        "300px",
						"sScrollY": ($(window).height() - 200),
						scrollX:        true,
						scrollCollapse: true,
						paging:         true,
						pageLength: 10,
						order: [[ 10, "asc" ]],
						fixedColumns:   {
							leftColumns: 2
						},
						dom: 'lBfrtip',
						buttons: [
							'excelHtml5',
						]
					} );
					
				/*	 var table = $('#example').DataTable( {
						lengthChange: false,
						buttons: [ 'excel', 'colvis' ]
					} );
				 
					table.buttons().container()
						.appendTo( $('div.eight.column:eq(0)', table.table().container()) );
				
				*/
				
				 
				
				
				
		} );
	</script>	