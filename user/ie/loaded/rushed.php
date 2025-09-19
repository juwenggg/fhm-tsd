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
		<div class="row-fluid">
		  <div class="span8">
			<div class="widget-box">
			  <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
				<h5>RUSHED CONTROL NUMBER</code></h5>
			  </div>
			  <div class="widget-content" style="max-width:100%;overflow-y:auto">
					<table class="table table-bordered table-striped ">
					  <thead>
						<tr>
						  <th></th>	
						  <th>SO NUMBER</th>
						  <th>ITEM NUMBER</th>
						  <th>CONTROL NUMBER</th>
						  <th>DRAWING</th>
						  <th>DXF FILE</th>
						  <th>DRAWN BY</th>
						  <th>DRAW STATUS	</th>
						  <th>DATE UPLOADED</th>
						  <th>DELIVERY DATE</th>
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
											  AND c.`date_needed` IS NULL 
											GROUP BY c.ctrl_num 
											ORDER BY c.date DESC 
																								
							";
							$result_ctrlnum = mysqli_query($con,$sql_ctrlnum);
							if(mysqli_num_rows($result_ctrlnum)>0){
								while($row_so = mysqli_fetch_assoc($result_ctrlnum)){
									$ctrl=  $row_so['ctrl_num'];
						?>		
										<tr id="tbl_header<?php echo $row_so['ctrl_num']; ?>">
											<td><input type="checkbox" id="ctrlchk" name="ctrlchk" value="<?php echo $row_so['ctrl_num']; ?>" /></td>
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
			<div class="span4">
				<div class="widget-box">
				  <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
					<h5>FORM</h5>
				  </div>
				  <div class="widget-content">
					<form action="#" method="get" class="form-horizontal">
						<div class="control-group">
						  <label class="control-label">Date Needed :</label>
						  <div class="controls">
							<input type="date" class="span11" id="dateneeded"  name="dateneeded"/>
						  </div>
						</div>
						<input type="button" name="selectall" id="selectall" value="Select All" class="btn" >
						<input type="button" name="desselectall" id="desselectall" value="Desselect All" class="btn" >
						<div class="form-actions">
						  <button type="button" id="btn_submit" class="btn btn-success">Submit</button>
						</div>
					  </form>

				  </div>
				</div>
			  </div>
			</div>

		</div>
		<script>
			$(document).ready(function(){
				//$('.table').dataTable();
				$('#selectall').click(function(){
					$('input:checkbox').prop('checked',true);
				})
				
				$('#desselectall').click(function(){
					$('input:checkbox').removeAttr('checked','checked');
				})
				$('#btn_submit').click(function(){
					var ctrl_number = new Array();
					var dateneeded = $('#dateneeded').val();
					$("input:checked").each(function() {
						ctrl_number.push(($(this).val()));
					});
					if(ctrl_number.length==0){
						alert("Select conctrol number")
					}else if(dateneeded==''){
						alert("Select date")
					}else{
						
						$.ajax({
							type:"POST",
							url:"process/control_number.php",
							data:{process:1,'ctrl_number[]':ctrl_number,dateneeded:dateneeded},
							success:function(data){
								if(data.charAt(0)==1){
									$("input:checked").each(function() {
										$(this).closest('tr').remove();
									});
									alert("Successfully Updated");
								}else{
									alert(data);
								}
								$('#btn_submit').removeAttr('disabled','disabled');
								$('#btn_submit').html("Submit")
							},beforeSend:function(){
								$('#btn_submit').attr('disabled','disabled');
								$('#btn_submit').html("Loading....")
							}
						})
					}
				})
			})
		</script>
<?php
	
} 
?>				