<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="planner"){
		
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>Fujihaya</title>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="css/bootstrap.min.css" />
<link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
<link rel="stylesheet" href="css/uniform.css" />
<link rel="stylesheet" href="css/select2.css" />
<link rel="stylesheet" href="css/matrix-style.css" />
<link rel="stylesheet" href="css/matrix-media.css" />
<link rel="stylesheet" href="css/datepicker.css" />
 
<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
<style>
.table tbody tr:hover td, .table tbody tr:hover th {
    background-color: #eeeeea;
}
		body .modal {
		/* new custom width */
		width: 1200px;
		/* must be half of the width, minus scrollbar on the left (30px) */
		margin-left: -600px;
	}
</style>
</head>
<body>

<!--Header-part-->
<div id="header">
  <h1></h1>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->

<?php
	include("include/header.php");

?>
<!--close-top-Header-menu-->

<!--sidebar-menu-->
<?php
	include("include/sidebar.php");

?>
<!--sidebar-menu-->

<!--main-container-part-->
<!--main-container-part-->
<div id="content">
<!--breadcrumbs-->
  <div id="content-header">

    <?php include("include/home.php")?>
  </div>
<!--End-breadcrumbs-->
 
<!--End-Action boxes-->    
<div class="container-fluid">
    <hr>
	<div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-calendar"></i> </span>
           </div>
          <div class="widget-content">
			<div class="control-group">
				<label class="control-label span6">SELECT MONTH</label>
				<label class="control-label span6">SELECT YEAR</label>
				<div class="controls">
					<select>
					</select>
					<input type="text" id="txt_to"  data-date-format="yyyy-mm-dd" class="datepicker span6" >
				</div>	
			</div>
			<div class="control-group">
				<label class="control-label span6">FROM </label>
				<label class="control-label span6">TO</label>
				<div class="controls">
				
					<input type="text" id="txt_from"  data-date-format="yyyy-mm-dd" class="datepicker span6" >
					<input type="text" id="txt_to"  data-date-format="yyyy-mm-dd" class="datepicker span6" >
				</div>	
			</div>
				<div class="controls">
					<input type="button" class="btn btn-success span6" onclick="createPlan()" value="VIEW PLAN" 	>
				</div>	
		</div>
      </div>
	 </div>
	<div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>List of items</h5>
          </div>
          <div class="widget-content" style="overflow-y:auto;overflow-y:auto; height:500px;">
			<table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th></th>
				  <th>CUSTOMER_NAME</th>
				  <th>PROJECT_NAME</th>
                  <th>SO_NUMBER</th>
                  <th>ITEM_NUMBER</th>
				  <th>QTY</th>
                  <th>TOTAL PRICE</th>
				  <th>DELIVERY_DATE</th>
				  <th>REMAINING DAYS</th>
				  <th>METAL_PARTS_STATUS</th>
				  <th>BARCODE</th>
				  <th>ORDERSHEET</th>
				  <th>MO_NUMBER</th>
				  <th>MO_STATUS</th>
				</tr>
              </thead>
              <tbody>
			   <?php
					$ctrl = array();
					$sql_item = "
						SELECT i.* ,s.`cust_name`,s.`prject_name`, m.`mo_number`,
						(SELECT COUNT(mp.po_number) FROM mo_po mp WHERE mp.mo_number = m.`mo_number`  ) AS total_po
						FROM approved_item ai
						LEFT JOIN item i ON ai.`item_number` = i.item_number AND ai.`so_number` = i.so_number 
						LEFT JOIN so_number s ON ai.`so_number` = s.`so_number`
						LEFT JOIN mo_number m ON ai.`item_number` = m.`item_number` AND ai.`so_number` = m.`so_number`
						LEFT JOIN mo_number mo ON ai.`item_number` = mo.`item_number` AND ai.`so_number` = mo.`so_number`
						WHERE ai.`is_plan_created` = '0'
						GROUP BY i.`item_id`
						ORDER BY i.`delivery_date` ASC
						


					";
					$query = mysqli_query($con,$sql_item);
					$count = mysqli_num_rows($query);
					if($count!=0){
						while($row = mysqli_fetch_assoc($query)){
							$so_number = $row['so_number'];
							$item_number = $row['item_number'];
							$mo_number = $row['mo_number'];

							
					?>
						<tr>
							  <td><input type="checkbox" value="<?php echo $row['item_id'] ?>" /></td>
							  <td><?php echo $row['cust_name'] ?></td>
							  <td><?php echo $row['prject_name'] ?></td>
							  <td><?php echo $row['so_number'] ?></td>
							  <td><?php echo $row['item_number'] ?></td>
							  <td><?php echo $row['qty'] ?></td>
							  <td><span class="date badge badge-info"><?php echo number_format($row['qty']*$row['unit_price'],2); ?></span></td>
							  <td><span class="date badge badge-important"><?php echo $row['delivery_date']; ?></span></td>
							  <td><span class="date badge badge-warning	"><?php
										$then = $row['delivery_date'];
										//Convert it into a timestamp.
										$then = strtotime($then);
										 
										//Get the current timestamp.
										$now = time();
										 
										//Calculate the difference.
										$difference = ($then)-$now;
										 
										//Convert seconds into days.
										$days = floor($difference / (60*60*24) );
										echo ($days+1).' Days';
									?>
									</span>		
							  </td>
							  <td>
								 <?php
									$sql_ctrl = "
											SELECT 
											(SELECT COUNT(rc.barcode) FROM receiving rc WHERE rc.control_number = c.`ctrl_num` AND rc.receive_date IS NOT NULL) receive_b,
											(SELECT COUNT(rc.barcode) FROM receiving rc WHERE rc.control_number = c.`ctrl_num`) total_b  
											FROM control_number c
											WHERE c.item_number = '$item_number' 
											AND c.so_number = '$so_number'
									";
									$query_ctrl = mysqli_query($con,$sql_ctrl);
									$count_ctrl = mysqli_num_rows($query_ctrl);
									if($count_ctrl!=0){
										$total_receive = 0;
										$total_barcode = 0;
										while($data = mysqli_fetch_assoc($query_ctrl)){
											$total_receive+=$data['receive_b'];
											$total_barcode+=$data['total_b'];
										}
									?>	
										<?php $ave = $total_receive/$total_barcode;
											$percent =  number_format($ave*100,0);
											echo $percent;
										?>
										  %  
										<span class="pull-right strong">100%</span>
										<div class="progress progress-striped active">
										  <div style="width: <?php echo $percent; ?>%;" class="bar"></div>
										</div>
								<?php				
									}else{
									?>
										  0%  
										<span class="pull-right strong">100%</span>
										<div class="progress progress-striped active">
										  <div style="width: 0%;" class="bar"></div>
										</div>
									<?php
										}
									?>			
							  </td>
							  <td><input class="btn btn-primary btn-mini" type="button" onClick="viewBarcode('<?php echo $row['so_number'] ?>','<?php echo $row['item_number'] ?>')" value="VIEW BARCODE"></td>
							  <td><input class="btn btn-info btn-mini" type="button" onClick="viewOrder('<?php echo $row['so_number'] ?>','<?php echo $row['item_number'] ?>')" value="VIEW DETAILS"></td>
							  <td>
								<?php if($row['mo_number']!=''||$row['mo_number']!=NULL){ ?>
								<a href="#" onClick="viewMoStatus('<?php echo $row['mo_number']; ?>')" class="btn btn-mini"><?php echo $row['mo_number']; ?></a>
								<?php } ?>
							  </td>
							  <td>
								<?php 
								if($row['total_po']!=0){
									$sql_mostats = "
										SELECT SUM(IF(p.`status` = 'fd',1,0)) total
										FROM mo_number m
										LEFT JOIN  mo_po mp ON m.`mo_number` = mp.`mo_number`
										LEFT JOIN po_number p ON mp.`po_number` = p.`po_number`
										WHERE m.mo_number = '$mo_number';
									";
									$query_stats = mysqli_query($con,$sql_mostats);
									$row_del = mysqli_fetch_row($query_stats);
									
									//echo $row_del[0];
									//echo $row['total_po'];
									$mo_ave = $row_del[0]/$row['total_po'];
									$percentage =  number_format($mo_ave*100,0);
									echo $percentage;
								?>
									  %  
										<span class="pull-right strong">100%</span>
										<div class="progress progress-success progress-striped active">
										  <div style="width: <?php echo $percentage; ?>%;" class="bar"></div>
										</div>
								<?php 
								}else{
									?>
										0%  
										<span class="pull-right strong">100%</span>
										<div class="progress progress-success progress-striped active">
										  <div style="width: 0%;" class="bar"></div>
										</div>
								<?php
								}
								?>	
							  </td>
						 </tr>
				<?php
						}				
					}
					?>	
				
              </tbody>
            </table>
		  </div>
        </div>
      </div>
	 </div>
	<div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
           </div>
          <div class="widget-content">
			  <div class="modal fade" id="mdlOrderSheet" role="dialog">
				<div class="modal-dialog modal-lg">
				  <div class="modal-content">
					<div class="modal-header">
					  <button type="button" class="close" data-dismiss="modal">&times;</button>
					  <h4 class="modal-title">ORDER SHEET</h4>
					</div>
					<div class="modal-body">
						<table class="table table-bordered table-striped ">
						  <thead>
						   <tr>
							  <th>PART NO. FILE NAME</th>
							  <th>QUANTITY</th>
							  <th>ACTUAL RECIEVED</th>
							</tr>
						  </thead>
						  <tbody id="loadOrder">
							
						  </tbody>
						  </table> 
					</div>
					<div class="modal-footer">
					  <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
					</div>
				  </div>
				</div>
			  </div>
			  <div class="modal fade" id="mdlBarcode" role="dialog">
				<div class="modal-dialog modal-lg">
				  <div class="modal-content">
					<div class="modal-header">
					  <button type="button" class="close" data-dismiss="modal">&times;</button>
					  <h4 class="modal-title">ORDER SHEET</h4>
					</div>
					<div class="modal-body">
						<table id="bcode" class="table table-bordered" width="100%">
						  <thead>
							<tr>
							  <th>BARCODE</th>
							  <th colspan="2">METAL FORMING</th>
							  <th colspan="2">WELDING</th>
							  <th colspan="2">PAINTING</th>
							  <th colspan="2">CONVEYOR</th>
							  <th>FH RECEIVING</th>
							</tr>
							<tr>
							  <th>&nbsp;</th>
							  <th>DATE IN</th>
							  <th>DATE OUT</th>
							  <th>DATE IN</th>
							  <th>DATE OUT</th>
							  <th>DATE IN</th>
							  <th>DATE OUT</th>
							  <th>DATE IN</th>
							  <th>DATE OUT</th>
							  <th>DATE RECEIVED</th>
							</tr>
						 </thead>
						 <tbody id="loadBarcode">
						 </tbody>
						</table>
					</div>
					<div class="modal-footer">
					  <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
					</div>
				  </div>
				</div>
			  </div>
			  <div class="modal fade" id="mdl_mo" role="dialog">
				<div class="modal-dialog modal-lg">
				  <div class="modal-content">
					<div class="modal-header">
					  <button type="button" class="close" data-dismiss="modal">&times;</button>
					  <h4 class="modal-title">MO STATUS</h4>
					</div>
					<div class="modal-body">
						<table id="mytable" class="table table-bordered table-striped">
							 <thead>
								<tr>
								  <th>MO_NUMBER</th>
								  <th>PO_NUMBER</th>
								  <th>PO_DUE_DATE</th>
								  <th>DAYS REMAINING</th>
								  <th>STATUS</th>
								  <th>REMARKS</th>
								 </tr>
							  </thead>
							 <tbody id="mo_result">
							</tbody>
					  </table>			
					</div>
					<div class="modal-footer">
					  <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
					</div>
				  </div>
				</div>
			  </div>		
		  </div>
        </div>
      </div>
	 </div>
	 
   </div>
  </div>


	
	
<hr/>
   
<!--end-main-container-part-->

<!--Footer-part-->

<div class="row-fluid">
  <div id="footer" class="span12"><a href="#">Fujihaya Electric  </a> </div>
</div>

<!--end-Footer-part-->


<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/bootstrap-colorpicker.js"></script> 
<script src="js/bootstrap-datepicker.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/matrix.js"></script> 
<script src="js/matrix.form_common.js"></script> 
<script>
	function viewOrder(so_number,item_number){
		$('#mdlOrderSheet').modal();
		$('#loadOrder').load("loadOrderSheet.php?so_number="+so_number+"&&item_number="+item_number);
		
	}
	function viewBarcode(so_number,item_number){
		$('#mdlBarcode').modal();
		$('#loadBarcode').load("load_barcode.php?so_number="+so_number+"&&item_number="+item_number);
	}
	function viewMoStatus(mo_number){
		$('#mdl_mo').modal();
		$('#mo_result').load("mo_status.php?mo_number="+mo_number);
	}
	function createPlan(){
		var txt_from = $('#txt_from').val();
		var txt_to = $('#txt_to').val();
		var item_list = new Array();
		$("input:checked").each(function() {
			item_list.push(($(this).val()));
		});
		if(!$('input:checkbox').is(':checked')){
			alert("Select Item");
		}else if(txt_from==''||txt_from==0){
			alert("Please select date");
		}else if(txt_to==''||txt_to==0){
			alert("Please select date");
		}else{
			/*$("input:checked").each(function() {
				alert($(this).parent().parent().parent().parent().children().eq(4).html());
			})*/
			var conf = confirm("Are you want to create this plan?");
			if(conf){
				$.ajax({
					type:"POST",
					url:"process/create_temp.php",
					data:{'item_list[]':item_list,txt_from:txt_from,txt_to:txt_to},
					success:function(data){
						if(data.charAt(0)==1){
							alert("Successfully Created");
							$("input:checked").each(function() {
								$(this).parent().parent().parent().parent().remove();
							})
						}
					}
				})
			}
		}
		
	}
</script>
<script>
	
</script>
<?php

}else{
	  header("location:../index.php");
  }
?>

</body>
</html>
