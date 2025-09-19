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
		td:nth-child(10),td:nth-child(11){
			background-color:#C5EFF7;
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
	<ul class="site-stats span4">
        <li class="bg_lg span3"><i class="icon-shopping-cart"></i> <strong><span id="label_total">0</span></strong> <small>Total Items</small></li>
        <li class="bg_ls span3"><i class="icon-money"></i> <strong><span id="label_amount">0</span></strong> <small>Total Amount</small></li>
    </ul>
	<div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>Recentyl Created</h5>
          </div>
          <div class="widget-content" style="overflow-y:auto;overflow-y:auto; height:500px;">
			<table class="table table-bordered">
              <thead>
                <tr>
                  <th>CUSTOMER_NAME</th>
				  <th>PROJECT_NAME</th>
                  <th>SO_NUMBER</th>
                  <th>ITEM_NUMBER</th>
				  <th>SECTION</th>
				  <th>PRODUCT LINE</th>
				  <th>IUM</th>
				  <th>PANEL DESCRIPTION</th>
				  <th>QTY</th>
				  <th>FROM</th>
				  <th>TO	</th>
                  <th>TOTAL PRICE</th>
				  <th>DELIVERY_DATE</th>
				  <th>REMAINING DAYS</th>
				  <th>METAL_PARTS_STATUS</th>
				  <th>BARCODE</th>
				  <th>ORDERSHEET</th>
				  <th>MO_NUMBER</th>
				  <th>MO_STATUS</th>
				  <th>ACTION</th>
				</tr>
              </thead>
              <tbody>
			   <?php
					$ctrl = array();
					$sql_item = "
						SELECT p.*,i.* ,s.`cust_name`,s.`prject_name`, m.`mo_number`,
						(SELECT COUNT(mp.po_number) FROM mo_po mp WHERE mp.mo_number = m.`mo_number`  ) AS total_po
						FROM planning p
						LEFT JOIN item i ON p.item_id = i.`item_id` 
						LEFT JOIN so_number s ON i.`so_number` = s.`so_number`
						LEFT JOIN mo_number m ON i.`item_number` = m.`item_number` AND i.`so_number` = m.`so_number`
						LEFT JOIN mo_number mo ON i.`item_number` = mo.`item_number` AND i.`so_number` = mo.`so_number`
						WHERE p.date_created > DATE_SUB(CURDATE(), INTERVAL 7 DAY)
						GROUP BY p.item_id
						ORDER BY p.date_created ASC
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
							  <td><?php echo $row['cust_name'] ?></td>
							  <td><?php echo $row['prject_name'] ?></td>
							  <td><?php echo $row['so_number'] ?></td>
							  <td><?php echo $row['item_number'] ?></td>
							  <td><?php echo $row['section'] ?></td>
							  <td><?php echo $row['prod_line'] ?></td>
							  <td><?php echo $row['panel_desc'] ?></td>
							  <td><?php echo $row['ium'] ?></td>
							  <td><?php echo $row['qty'] ?></td>
							  <td style="background-color:52B3D9"><?php echo $row['from_plan'] ?></td>
							  <td><?php echo $row['to_plan'] ?></td>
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
							  <td>
								<a class="btn btn-danger" id="delete<?php echo $row['item_id'] ?>" onclick="deletePlan('<?php echo $row['item_id'] ?>')"><span class="icon icon-trash"></span></a>
								<a class="btn btn-info" id="edit<?php echo $row['item_id']; ?>" onclick="editPlan('<?php echo $row['item_id'] ?>')"><span class="icon icon-pencil"></span></a>
							  </td>
						 </tr>
				<?php
						}				
					}else{
						echo '<p>'."You have no recently created!".'</p>';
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
			  <div class="modal fade" id="mdl_date" role="dialog">
				<div class="modal-dialog modal-lg">
				  <div class="modal-content">
					<div class="modal-header">
					  <button type="button" class="close" data-dismiss="modal">&times;</button>
					  <h4 class="modal-title">UPDATE PLANNING</h4>
					</div>
					<div class="modal-body">
						<label class="control-label span6">FROM </label>
						<label class="control-label span6">TO</label>
						<div class="controls">
							<input type="hidden" id="mdl_itemid">
							<input type="date" id="txt_from"  data-date-format="yyyy-mm-dd" class="datepicker span6" >
							<input type="date" id="txt_to"  data-date-format="yyyy-mm-dd" class="datepicker span6" >
						</div>
					</div>
					<div class="modal-footer">
					  <button type="button" id="update_mdl" class="btn btn-success">UPDATE DATA</button>	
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
<script src="js/bootstrap-datepicker.js"></script>  
<script src="js/matrix.js"></script> 
<script>
	countDetails();
	sumDetails();
	function deletePlan(item_id){
		var conf = confirm("Are you want to delete this item to the plan?");
		if(conf){
			$.ajax({
				type:'POST',
				url:'process/delete_plan.php',
				data:{item_id:item_id},
				success:function(data){
					if(data==1){
						alert("Successfully Deleted!");
						$('#delete'+item_id).parent().parent().remove();
					}
				}
			})
		}
	}
	function editPlan(item_id){
		$('#mdl_date').modal();
		var from_data = $('#edit'+item_id).parent().parent().children().eq(9).html();
		var to_data = $('#edit'+item_id).parent().parent().children().eq(10).html();
		$('#mdl_itemid').val(item_id);
		$('#txt_from').val(from_data);
		$('#txt_to').val(to_data);
		
	}
		function countDetails(){
			setInterval(
			function loadDetails(){
				$.ajax({
					type:'post',
					url:'process/count_details.php',
					success:function(data){
						if(data!=0){
							$('#label_total').html(data);
						}
					}
				})			
			}
		,1000)
		}
		function sumDetails(){
			setInterval(
			function loadSum(){
				$.ajax({
					type:'post',
					url:'process/sum_details.php',
					success:function(data){
						if(data!=0){
							$('#label_amount').html(data);
						}
					}
				})			
			}
		,1000)
		}
		$(document).ready(function(){
			$('#update_mdl').click(function(){
				var txt_from = $('#txt_from').val();
				var txt_to = $('#txt_to').val();
				var mdl_itemid = $('#mdl_itemid').val();
				if(txt_from==''||txt_from==0){
					alert("Please select date");
				}else if(txt_to==''||txt_to==0){
					alert("Please select date");
				}else{
					$.ajax({
						type:'post',
						url:'process/update_planning.php',
						data:{txt_from:txt_from,txt_to:txt_to,mdl_itemid:mdl_itemid},
						success:function(data){
							if(data==1){
								$('#mdl_date').modal('toggle');
								alert("Successfully Updated!");
								$('#edit'+mdl_itemid).parent().parent().children().eq(9).html(txt_from);
								$('#edit'+mdl_itemid).parent().parent().children().eq(10).html(txt_to);
							}
						}
					})
				}
			})
		})
		
</script>	
<?php

}else{
	  header("location:../index.php");
  }
?>

</body>
</html>
