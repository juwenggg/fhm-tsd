<?php
session_start();
include __DIR__ .'../../../../connection/connection.php';
if(isset($_SESSION['username'])&&$_SESSION['department']=="ie"){

	function __autoload($class_name){
		include '../../class/class.'.$class_name.'.php';
			
	}
	function getStatus($status){
		
		switch($status){
			case "P": $data = "PARTIAL";
					  break;
			case "C": $data = "COMPLETE";
					  break;		  
			case "CP": $data = "COMPLETION OF PARTIAL";
					  break;		
			case "DR": $data = "DESIGN REVISION";
					  break;	
			case "MR": $data = "MTG. REWORK";
					  break;
			case "MM": $data = "MFG. MISPLACED";
					  break;
			case "RP": $data = "REPAINT";
					  break;
			case "ME": $data = "MFG. ERROR";
					  break;
			case "CE": $data = "CAD ERROR";
					  break;
		}
		return $data;
	}
?>	
		<div class="widget-box">
          <div class="widget-title">
            <ul class="nav nav-tabs">
              <li class="active"><a data-toggle="tab" href="#tab1">CONTROL NUMBER</a></li>
              <li><a data-toggle="tab" href="#tab2">RUSHED CONTROL NUMBER</a></li>
            </ul>
          </div>
          <div class="widget-content tab-content">
            <div id="tab1" class="tab-pane active">
					<table class="table table-bordered table-striped ">
					  <thead>
						<tr>
						  <th>SO NUMBER</th>
						  <th>ITEM NUMBER</th>
						  <th>CONTROL NUMBER</th>
						  <th>DRAWING</th>
						  <th>DXF FILE</th>
						  <th>DRAWN BY</th>
						  <th>DRAW STATUS	</th>
						  <th>DATE UPLOADED</th>
						  <th>DELIVERY DATE</th>
						  <th>DATE NEEDED</th>
						  <th>UPDATE</th>
						</tr>
					  </thead>
					 <tbody id="results">
						<?php 
							$sql_ctrlnum = "
											SELECT 
											  c.*,
											  GROUP_CONCAT(c.`item_number`) AS items,
											  u.`username` AS cad ,
											  MAX(i.`delivery_date`) AS delivery_date
											FROM
											  control_number c 
											  LEFT JOIN so_number s 
												ON c.so_number = s.so_number 
											  LEFT JOIN USER u 
												ON c.`user_id` = u.`user_id` 
											  LEFT JOIN item i 
											   ON 
											   c.`item_number` = i.`item_number` AND c.`so_number` = i.`so_number`  
											WHERE c.is_approved = 'no' 
											  AND c.is_Disapprove = 'no' 
											  AND s.status = 'pending' 
											  AND c.is_rush = '0' 
											  AND c.`date_needed` !=''
											GROUP BY c.ctrl_num 
											ORDER BY c.date DESC 
																								
							";
							$result_ctrlnum = mysqli_query($con,$sql_ctrlnum);
							if(mysqli_num_rows($result_ctrlnum)>0){
								while($row_so = mysqli_fetch_assoc($result_ctrlnum)){
									$ctrl=  $row_so['ctrl_num'];
						?>		
										<tr id="tbl_header<?php echo $row_so['ctrl_num']; ?>">
											<td><b><?php  echo $row_so['so_number']; ?></b></td>
											<td><?php  echo $row_so['items']; ?></td>
											<td><?php echo $row_so['ctrl_num']; ?></td>
											<td>
												<a class="btn btn-success" href="../view_upload.php?filename=<?php echo $row_so['dwg']; ?>"><?php echo $row_so['dwg'] ; ?></a>
														<?php if($row_so['dwg1']!=''){ ?>
														<a  class="btn btn-success"  href="../view_upload2.php?filename=<?php echo $row_so['dwg1']; ?>"><?php echo $row_so['dwg1'] ; ?></a>
														<?php } ?>
														<?php if( $row_so['dwg2']==''){
														}else{?>
														<a class="btn btn-success"  href="../view_upload3.php?filename=<?php echo $row_so['dwg2']; ?>"><?php echo $row_so['dwg2'] ; ?></a>
														<?php } ?>
											</td>
											<td><a class="btn btn-info" href="../download_dxf.php?filename=<?php echo $row_so['dxf_file']; ?>">DOWNLOAD</a></td>
											<td><?php echo strtoupper($row_so['cad']) ?></td>
											<td><?php echo getStatus($row_so['status']); ?></td>
											<td><?php echo $row_so['date']; ?></td>
											<td><?php echo $row_so['delivery_date']; ?></td>
											<td><?php echo $row_so['date_needed']; ?></td>
											<td><button class="btn btn" onclick="updateDate('<?php echo $row_so['ctrl_num']; ?>','<?php echo $row_so['date_needed']; ?>')"><i class="icon icon-pencil"></i></button></td>
										</tr>
										
						<?php
								}
							}
							?>
						 </tbody>
					 </table>
            </div>
            <div id="tab2" class="tab-pane">
				<table class="table table-bordered table-striped ">
					  <thead>
						<tr>
						  <th>SO NUMBER</th>
						  <th>ITEM NUMBER</th>
						  <th>CONTROL NUMBER</th>
						  <th>DRAWING</th>
						  <th>DXF FILE</th>
						  <th>DRAWN BY</th>
						  <th>DRAW STATUS	</th>
						  <th>DATE UPLOADED</th>
						  <th>DELIVERY DATE</th>
						  <th>DATE NEEDED</th>
						  <th>UPDATE</th>
						</tr>
					  </thead>
					 <tbody id="results">
						<?php 
							$sql_ctrlnum = "
											SELECT 
											  c.*,
											  GROUP_CONCAT(c.`item_number`) AS items,
											  u.`username` AS cad ,
											  MAX(i.`delivery_date`) AS delivery_date
											FROM
											  control_number c 
											  LEFT JOIN so_number s 
												ON c.so_number = s.so_number 
											  LEFT JOIN USER u 
												ON c.`user_id` = u.`user_id` 
											  LEFT JOIN item i 
											   ON 
											   c.`item_number` = i.`item_number` AND c.`so_number` = i.`so_number`  
											WHERE c.is_approved = 'no' 
											  AND c.is_Disapprove = 'no' 
											  AND s.status = 'pending' 
											  AND c.is_rush = '1' 
											  AND c.`date_needed` !=''
											GROUP BY c.ctrl_num 
											ORDER BY c.date DESC 
																								
							";
							$result_ctrlnum = mysqli_query($con,$sql_ctrlnum);
							if(mysqli_num_rows($result_ctrlnum)>0){
								while($row_so = mysqli_fetch_assoc($result_ctrlnum)){
									$ctrl=  $row_so['ctrl_num'];
						?>		
										<tr id="tbl_header<?php echo $row_so['ctrl_num']; ?>">
											<td><b><?php  echo $row_so['so_number']; ?></b></td>
											<td><?php  echo $row_so['items']; ?></td>
											<td><?php echo $row_so['ctrl_num']; ?></td>
											<td>
												<a class="btn btn-success" href="../view_upload.php?filename=<?php echo $row_so['dwg']; ?>"><?php echo $row_so['dwg'] ; ?></a>
														<?php if($row_so['dwg1']!=''){ ?>
														<a  class="btn btn-success"  href="../view_upload2.php?filename=<?php echo $row_so['dwg1']; ?>"><?php echo $row_so['dwg1'] ; ?></a>
														<?php } ?>
														<?php if( $row_so['dwg2']==''){
														}else{?>
														<a class="btn btn-success"  href="../view_upload3.php?filename=<?php echo $row_so['dwg2']; ?>"><?php echo $row_so['dwg2'] ; ?></a>
														<?php } ?>
											</td>
											<td><a class="btn btn-info" href="../download_dxf.php?filename=<?php echo $row_so['dxf_file']; ?>">DOWNLOAD</a></td>
											<td><?php echo strtoupper($row_so['cad']) ?></td>
											<td><?php echo getStatus($row_so['status']); ?></td>
											<td><?php echo $row_so['date']; ?></td>
											<td><?php echo $row_so['delivery_date']; ?></td>
											<td><?php echo $row_so['date_needed']; ?></td>
											<td><button class="btn btn" onclick="updateDate('<?php echo $row_so['ctrl_num']; ?>','<?php echo $row_so['date_needed']; ?>')"><i class="icon icon-pencil"></i></button></td>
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
				<div id="myModal" class="modal hide">
				  <div class="modal-header">
					<button data-dismiss="modal" class="close" type="button">×</button>
					<h3>UPDATE DATE</h3>
				  </div>
				  <div class="modal-body">
					<form action="#" method="get" class="form-horizontal">
						<div class="control-group">
						  <label class="control-label">Control Number</label>
						  <div class="controls">
							<input type="text"  id="mdl_ctrlnum" name="mdl_ctrlnum" readonly />
						  </div>
						</div>
						<div class="control-group">
						  <label class="control-label">Date Needed</label>
						  <div class="controls">
							<input type="date" id="mdl_date" name="mdl_date" />
						  </div>
						</div>
						
					 </form>

				  </div>
				   <div class="modal-footer"> <button id="mdl_btn" class="btn btn-primary" >Update</button> <a data-dismiss="modal" class="btn" href="#">Cancel</a> </div>
				</div>



		
		<script>
			function updateDate(ctrl_num,dateneeded){
				$('#mdl_ctrlnum').val(ctrl_num);
				$('#mdl_date').val(dateneeded);
				$('#myModal').modal();
			}
			$(document).ready(function(){
				$('#mdl_btn').click(function(){
					var mdl_ctrlnum = $('#mdl_ctrlnum').val();
					var mdl_date = $('#mdl_date').val();
					if(mdl_date==''){
						alert("Please select date!");
					}else{
						var conf = confirm("Confirm?");
						if(conf){
							$.ajax({
								type:"POST",
								url:"process/control_number.php",
								data:{process:2,mdl_ctrlnum:mdl_ctrlnum,mdl_date:mdl_date},
								success:function(data){
									if(data){
										alert("Successfully Updated");
									}
									$('#myModal').modal('toggle');
									$('#mdl_btn').removeAttr('disabled','disabled');
									$('#mdl_btn').html("Update")
								},beforeSend:function(){
									$('#mdl_btn').attr('disabled','disabled');
									$('#mdl_btn').html("Loading....")
								}
							})
						}
					}
					
				})
			})
		</script>
<?php
	
} 
?>				