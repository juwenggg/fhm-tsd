<?php  
//ob_start();
  include("../connection/connection.php");
  include("../include/functions.php");
  date_default_timezone_set("Asia/Manila");
 ?> 
<?

/* your code here */

?>	
<html lang="en" class="no-js">
	<head>
		<meta charset="UTF-8" />
	</head>	
<center><h5>ONGOING SO/ ITEMS TRANSACTION</h5></center>	
	
<table id="example" class="table" cellspacing="0" width="100%" border="1">
        <thead>
            <tr>
				<th>SO_NUMBER</th>
				<th>ITEM_NUMBER</th>
				<th>CUSTOMER_NAME</th>
				<th>PROJECT_NAME</th>
				<th>QTY</th>
				<th>UNIT PRICE</th>
				<th>TOTAL PRICE</th>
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
			</tr>
			</thead>
			<tfoot>
            <tr>
				<th>SO_NUMBER</th>
				<th>ITEM_NUMBER</th>
				<th>CUSTOMER_NAME</th>
				<th>PROJECT_NAME</th>
				<th>QTY</th>
				<th>UNIT PRICE</th>
				<th>TOTAL PRICE</th>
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
			 </tr>
			</tfoot>
			
        <tbody>
			<?php 
				$sql = "

				SELECT s.*,i.*,
					(SELECT GROUP_CONCAT(bc.`boc_file`) FROM boc bc WHERE bc.item_number = i.`item_number` AND bc.so_number = i.`so_number` AND bc.`isAdd_Dec` = 'no') boc_files,
					(SELECT GROUP_CONCAT(bc.`boc_file`) FROM boc bc WHERE bc.item_number = i.`item_number` AND bc.so_number = i.`so_number` AND bc.`isAdd_Dec` = 'yes') boc_ad,
					(SELECT GROUP_CONCAT(bm.`bom_file`) FROM bom bm WHERE bm.item_number = i.`item_number` AND bm.so_number = i.`so_number` AND bm.`isAdd_Dec` = 'no') bom_files,
					(SELECT bm.`bom_file` FROM bom bm WHERE bm.item_number = i.`item_number` AND bm.so_number = i.`so_number` AND bm.`isAdd_Dec` = 'yes') bom_ad,
					ai.`pdf_file` AS approved_pdf, mo.`mo_number`,
					(SELECT u.username FROM USER u WHERE u.user_id = i.`dp_user` ) dp_users 
					,dwg,
					(SELECT GROUP_CONCAT(cn.date) FROM control_number cn WHERE cn.item_number = i.`item_number` AND cn.so_number = i.`so_number`) AS control_date ,
					(SELECT GROUP_CONCAT(cn.ctrl_num) FROM control_number cn WHERE cn.item_number = i.`item_number` AND cn.so_number = i.`so_number`) AS control_number ,
					(SELECT GROUP_CONCAT(cn.mfg_dateapproved) FROM control_number cn WHERE cn.item_number = i.`item_number` AND cn.so_number = i.`so_number`) AS mfg_dateapproved,
					(SELECT GROUP_CONCAT(u.username)  FROM control_number cn LEFT JOIN USER u ON cn.mfg_approvedBY = u.user_id WHERE cn.item_number = i.`item_number` AND cn.so_number = i.`so_number`) mfg_approver,
					(SELECT GROUP_CONCAT(cn.date_accepted) FROM control_number cn WHERE cn.item_number = i.`item_number` AND cn.so_number = i.`so_number`) AS date_accepted, mq.`item_done`,
					(SELECT SUM(ft.fpft_actual) FROM fpft ft WHERE ft.item_number = i.`item_number` AND ft.so_number = i.`so_number` ) AS total_fpft,
					(SELECT GROUP_CONCAT(dr.dr_number) FROM delivery_receipt dr WHERE dr.item_number = i.`item_number` AND dr.so_number = i.`so_number`) AS dr_number,
					(SELECT GROUP_CONCAT(si.si_number) 
						FROM sales_invoice si 
						LEFT JOIN delivery_receipt dr
						ON si.dr_number = dr.dr_number
						WHERE dr.item_number = i.`item_number` AND dr.so_number = i.`so_number`
					) AS sales_invoice,

					(SELECT SUM(qty) FROM delivery d WHERE d.item_number = i.`item_number` AND d.so_number = i.`so_number`) AS total_delivered,
					(SELECT MAX(p.po_dueDate) FROM po_number p LEFT JOIN mo_po m ON p.po_number = m.po_number WHERE m.mo_number = mo.`mo_number`) AS latest_duedate,
					(SELECT  COUNT(pt.`barcode`)
						FROM control_number ct
						LEFT JOIN parts pt ON ct.`ctrl_num` = pt.`control_number`
						WHERE ct.`item_number` = i.item_number AND ct.`so_number` = i.so_number
					) AS total_barcode
					FROM so_number s 
					LEFT JOIN item AS i ON s.so_number = i.so_number
					LEFT JOIN approved_item ai ON i.`item_number` = ai.`item_number` AND i.`so_number` = ai.`so_number`
					LEFT JOIN mo_number mo ON i.`item_number` = mo.`item_number` AND i.`so_number` = mo.`so_number`
					LEFT JOIN (SELECT cn.`item_number`,cn.`so_number`,cn.`dwg` AS dwg FROM control_number cn GROUP BY cn.`item_number`, cn.`so_number` ) cnm ON i.`item_number` = cnm.item_number AND i.`so_number` = cnm.so_number
					LEFT JOIN mfg_qty_made mq ON i.`item_number` = mq.`item_number` AND i.`so_number` = mq.`so_number`
					WHERE s.status = 'pending'  AND i.status = 'pending'
				";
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
					<td><?php echo$row['qty'] ?></td>
					<td><?php echo number_format($row['unit_price'],2) ?></td>
					<td><?php echo  number_format($row['qty']*$row['unit_price'],2)?></td>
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
					<td><?php echo $row['dp_date']; ?></td>
                    <td><?php echo strtoupper($row['dp_users']); ?></td>
                    <td><?php echo ($row['edw']=="")?'':$row['delivery_date'].' ('.$row['edw'].' th Week'.')' ?>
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
								if($row['total_delivered']!=$row['qty']){
									echo ($days+1).' Days';
								}
							}
							
						?>
                    </td>
                     <td><?php if($row['boc_files']!=''||$row['boc_files']!=NULL){	?>
									<a href="#bocList" onClick="viewBoc('<?php echo $so_number ?>','<?php echo $item_number ?>')" class="btn btn-mini  btn-block">View</a>
						<?php 	}?>            
                    </td>
                  	<td><?php if($row['bom_files']!=''||$row['bom_files']!=NULL){	?>
									<a href="#bomList" onClick="viewBom('<?php echo $so_number ?>','<?php echo $item_number ?>')" class="btn btn-mini  btn-block">View</a>
						<?php } ?>  
                    </td>
                    <td><?php if($row['boc_ad']!=''||$row['boc_ad']!=NULL){	?>
									<a href="#bocAddDec" onClick="viewBocAddDec('<?php echo $so_number ?>','<?php echo $item_number ?>')" class="btn btn-mini  btn-block">View</a>
						<?php } ?>  
                    </td>
                    <td><?php if($row['bom_ad']!=''||$row['bom_ad']!=NULL){	?>
									<a href="#bomAddDec" onClick="viewBomAddDec('<?php echo $so_number ?>','<?php echo $item_number ?>')" class="btn btn-mini  btn-block">View</a>
						<?php } ?>
                    </td>
                    <td><?php echo strtoupper(getName($con,getCIC($con,$so_number,$item_number))); ?></td>
					<td>
						<?php if($row['approved_pdf']!=''||$row['approved_pdf']!=NULL){ ?>
							<a id="" href="#" onClick="viewApproved('<?php echo checkPdf($con,$so_number,$item_number)  ?>')" class="btn btn-mini">View Drawing</a>
						<?php } ?>
					</td>
                    <td><?php echo $row['latest_duedate'] ?></td>
                    <td>
                    	<?php if($row['mo_number']!=''||$row['mo_number']!=NULL){ ?>
                    	<a href="#myModal" onClick="openmodal('<?php echo $row['mo_number']; ?>')" class="btn btn-mini"><?php echo $row['mo_number']; ?></a>
                        <?php } ?>
                    </td>
                    <td><?php echo $row['control_date'] ?></td>
                   
                    <td>
                    	<?php if($row['dwg']!=''||$row['dwg']!=NULL){ ?>
                    		<a href="#allD" onClick="allDrawings('<?php echo $so_number ?>','<?php echo $item_number ?>')" class="btn btn-mini btn-info">View All</a>
                        <?php } ?>    
                    </td>
                    <td><?php echo $row['control_number'] ?></td>
                    <td><?php echo $row['mfg_dateapproved'] ?></td>
                    <td><?php echo strtoupper($row['mfg_approver']); ?></td>
                    <td><?php echo $row['date_accepted'];?></td>
                    <td><?php 
						/*******************BARCODE DETAILS**************/
						if($row['status']=='ok'){
							//echo 1;
						?>
                        	<a href="#barcodeComplete" class="btn btn-mini btn-warning" onClick="viewBarcodeOk('<?php echo $so_number ?>','<?php echo $item_number ?>')">View</a> 
                    <?php    	
						}else{
							//echo 2;
							if($row['total_barcode']!=0){
						?>
                        	
                        	<a href="#barcode" class="btn btn-mini btn-warning" onClick="viewBarcode('<?php echo $so_number ?>','<?php echo $item_number ?>')">View</a>
                    <?php
							}
						}
					?>
                    </td>
                    <td>
                    <?php if($row['status']=='ok'){ ?>
                    		<a class="btn btn-block btn-mini"  href="#" onClick="viewOrderOk('<?php echo $so_number ?>','<?php echo $item_number ?>')">ORDERSHEET</a></td>
                    <?php }else{ 
								if($row['total_barcode']!=0){
					?>
                    				<a href="#orderSheet" class="btn btn btn-mini" onClick="viewOrder('<?php echo $so_number ?>','<?php echo $item_number ?>')">ORDERSHEET</a>
                    <?php }} ?>        
                    <td><?php echo $row['item_done']; ?></td>
                    <td><?php echo $row['total_fpft']; ?></td>
                    <td><?php echo $row['dr_number']; ?></td>
                    <td><?php echo $row['sales_invoice'];?></td>
               </tr>
            <?php		
					
				}
				
			?>
        </tbody>
	</table>
	
</html>
	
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
		//$('#modal_header').html(mo_number);
		$.ajax({
			type:'post',
			url:'so_process/load_mo.php',
			data:{mo_number:mo_number},
			success:function(data){
				$('#result').html("");
				$('#result').append(data);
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
		$('table tr td:nth-child(18)').each(function(){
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
					
				
				/* var table = $('#example').DataTable( {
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
					} );*/
					
			$('#example tfoot th').each( function (i) {
				var title = $('#example thead th').eq( $(this).index() ).text();
				$(this).html( '<input type="text" placeholder="Search '+title+'" data-index="'+i+'" />' );
			} );
		  
			// DataTable
			var table = $('#example').DataTable( {
				scrollY:        "300px",
				"sScrollY": ($(window).height() - 200),	
				scrollX:        true,
				scrollCollapse: true,
				paging:         true,
				order: [[ 10, "asc" ]],
				fixedColumns:   true,
				fixedColumns:{
						leftColumns: 2
				},
				"lengthMenu": [[10, 25, 50], [10, 25, 50]],
				dom: 'lBfrtip',
				buttons: [
					'excelHtml5',
				]
			} );
		 
			// Filter event handler
			$( table.table().container() ).on( 'keyup', 'tfoot input', function () {
				table
					.column( $(this).data('index') )
					.search( this.value )
					.draw();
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
	<?php
		/*$length = ob_get_length();
		header('Content-Length: '.$length."\r\n");
		header('Accept-Ranges: bytes'."\r\n");
		ob_end_flush(); 
	*/
	?>	