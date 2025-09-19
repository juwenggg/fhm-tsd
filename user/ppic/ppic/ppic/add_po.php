<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){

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
<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
<style>.table tbody tr:hover td, .table tbody tr:hover th {
    background-color: #eeeeea;
}</style>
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
	function getUser($con,$userid){
		$sql_checkSo = "Select username from user  WHERE user_id = '$userid'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];
	}
	function getDeliveryWeek($con,$so,$items){
		$sql_checkSo = "Select edw,delivery_date from item  WHERE item_number ='$items' and so_number = '$so'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0].'th Week ('.$row[1].' )';
	}
	function getMo($con,$so,$items){
		$sql_checkSo = "Select mo_number from mo_number  WHERE so_number ='$so' and item_number = '$items'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		return $row[0];
	}
?>
<!--sidebar-menu-->

<!--main-container-part-->
<div id="content">
	<!--breadcrumbs-->
	<div id="content-header">
		<?php include("include/home.php")?>
    </div>
	<!--End-breadcrumbs-->
			
	<!--Action boxes-->
	<div class="container-fluid">
		<div class="row-fluid">
			<div class="span8">
				<div class="widget-box"> 
				  <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
					<h5>MERCHANDISING MO</h5>
				  </div>
				  <div class="widget-content" style="overflow-x:auto;">
					 <table id="mytable" class="table table-bordered table-striped" >
					  <thead>
						<tr>
						  <th></th> 	
						  <th>SO NUMBER</th>
						  <th>PROJECT NAME</th>
						  <th>CUSTOMER NAME</th>
						  <th>ITEM NUMBER</th>
						  <th>QTY</th>
						  <th>PANEL DESC</th>
						  <th>MO NUMBER</th>
						  <th>PO</th>
						</tr>
					  </thead>
					 <tbody>
						<?php 
							$sql = "
									SELECT 
									  mmp.*,
									  m.`mo_number` AS curr_mo,
									  i.*,
									  s.`cust_name`,
									  s.`prject_name`
									FROM
									  merchandising_mopo mmp 
									  LEFT JOIN mo_number m 
										ON mmp.`so_number` = m.`so_number` 
										AND mmp.`item_number` = m.`item_number` 
									  LEFT JOIN item i 
										ON mmp.`so_number` = i.`so_number` 
										AND mmp.`item_number` = i.`item_number` 
									  LEFT JOIN so_number s 
										ON i.`so_number` = s.`so_number` 
									WHERE m.`has_stock` = 'no' 
									  AND i.`status` = 'pending' 
									  AND s.`status` = 'pending' 
									GROUP BY mmp.`so_number`,
									  mmp.`item_number` 
																
								";
							$result = $con->query($sql);
							$count = mysqli_num_rows($result);
							if($result->num_rows>0){
								while($row = $result->fetch_assoc()){
									if($row['item_type']=='m'){
							?>
								<tr>	
									<td><input type="checkbox" id="monum" name="monum" value ="<?php echo $row['mo_number'] ?>"></td>
									<td><?php echo $row['so_number'] ?></td>
									<td><?php echo $row['prject_name'] ?></td>
									<td><?php echo $row['cust_name'] ?></td>
									<td><?php echo $row['item_number'] ?></td>
									<td><?php echo $row['qty'] ?></td>
									<td><?php echo $row['panel_desc'] ?></td>
									<td><?php echo $row['mo_number'] ?></td>
									<td>
										<a id="edit_mo" onClick="viewPo('<?php echo $row['mo_number'] ?>')" class="btn btn-info icon-eye-open"></a>
									</td>
							   </tr>
						 <?php
									}						 
								}
							}
									
							
						
							?>
					 <tbody>
					 </table>	
				  </div>
				</div>
				<div class="widget-box"> 
					<div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
						<h5>ASSIGNED PO </h5>
					</div>
					<div class="widget-content" style="overflow-x:auto;">
						<table id="mytable" class="table table-bordered table-striped" >
						  <thead>
							<tr>
							  <th>PO NUMBER</th> 	
							  <th>ETAC DATE</th>
							  <th>REMARKS</th>
							  <th>STATUS</th>
							  <th>ACTION</th>
							  
							</tr>
						  </thead>
						  <tbody id="assignedpo">
						  <tbody>
						</table>		
					</div>
				</div>
			</div>
			<div class="span4">
				<div class="widget-box"> 
				  <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
					<h5>SELECT PO NUMBER</h5>
				  </div>
				  <div class="widget-content">
						<form action="#" method="get" class="form-horizontal">
							<div class="control-group">
							  <label class="control-label">PO NUMBER</label>
							  <div class="controls">
								<select id="po_number" name="po_number" >
								  <option value="">------------</option>
								   <option value="addPo">ADD NEW PO</option>
								  <?php 
									  $sqlPo = "SELECT 
												  mp.`po_number` 
												FROM
												  merchandising_po mp 
												WHERE 
													mp.status = 'ordered' 
												 ";
									  $query = mysqli_query($con,$sqlPo);
									  $countPo = mysqli_num_rows($query);
									  if($countPo!=0){
										  while($row = mysqli_fetch_assoc($query)){
								  ?>	
											<option value="<?php echo  $row['po_number'] ?>"><?php echo $row['po_number'] ?></option>
								  <?php
										  }
									  }
								  ?>   
								 
								</select>
							  </div>
							</div>
							
							<div class="control-group">
							  <label class="control-label">REMARKS</label>
							  <div class="controls">
								<input type="text" id="updateRemarks" />
							  </div>
							</div>
							<div class="form-actions">
							  <button type="button" id="assigned_po" name="assigned_po" class="btn btn-success">Save</button>
							</div>
						</form>
				  </div>
				</div>
				<div class="widget-box"> 
				  <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
					<h5>ORDERED PO</h5>
				  </div>
				  <div class="widget-content" style="overflow-x:auto;">
						<table id="mytable" class="table table-bordered table-striped data-table"  >
						  <thead>
							<tr>
							  <th>PO NUMBER</th> 	
							  <th>ETAC DATE</th>
							  <th>REMARKS</th>
							  <th>ACTION</th>
							</tr>
						  </thead>
						 <tbody>
							<?php 
								$sql = "
										SELECT 
											*
										FROM
											merchandising_po mp 
										WHERE 
											mp.status = 'ordered'
									";
								$result = $con->query($sql);
								$count = mysqli_num_rows($result);
								if($result->num_rows>0){
									while($row = $result->fetch_assoc()){
								?>
									<tr>	
										<td><?php echo $row['po_number'] ?></td>
										<td><?php echo $row['po_dueDate'] ?></td>
										<td><?php echo $row['remarks'] ?></td>
										<td>
											<a onClick="deletepo('<?php echo $row['po_number'] ?>')" class="btn btn-danger icon-trash"></a>
										</td>
								   </tr>
							 <?php
														 
									}
								}
										
								
							
								?>
						 <tbody>
						 </table>	
				  </div>
				</div>
				
			</div>
		</div>
		<div class="row-fluid">
			<div class="span12">
				<div class="widget-box">
					<div class="widget-content">
						<div id="modalMo" class="modal hide">
						  <div class="modal-header">
							<button data-dismiss="modal" class="close" type="button">×</button>
							<h5 class="modal-title">EDIT MO NUMBER</h5>
						  </div>
						  <div class="modal-body">
							 <p>MO NUMBER :</p>
							  <input type="hidden" id="mo_num" value=""> 
							  <input type="text" id="mdl_mo_num" value="" class="span5"/>
								<input type="button" id="btnEnter" value="UPDATE" class="btn btn-primary span11"> 
							</div>
							<div class="modal-footer">
							  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
							</div>
						</div>
					</div>	
				</div>
			</div>
    	</div>
		<div class="row-fluid">
			<div class="span12">
				<div class="widget-box">
					<div class="widget-content">
						<div id="modalPo" class="modal hide">
						  <div class="modal-header">
							<button data-dismiss="modal" class="close" type="button">×</button>
							<h5 class="modal-title">MO NUMBER</h5>
						  </div>
						  <div class="modal-body">
							 <p>PO NUMBER :</p>
							  <input type="text" id="mdl_po_num" value="" class="span5"/>
							 <p>REMARKS :</p>
							  <input type="text" id="mdl_remarks" value="" class="span5"/>
							 <p>DUE DATE :</p>
							  <input type="date" id="mdl_duedate" value="" class="span5"/>
							 <input type="button" id="btnAddMo" value="ENTER" class="btn btn-primary span11"> 
							</div>
							<div class="modal-footer">
							  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
							</div>
						</div>
					</div>	
				</div>
            </div>
    	</div>
	</div>

	<!--End-breadcrumbs-->
<hr/>
</div>  

<!--Footer-part-->

<div class="row-fluid">
  <div id="footer" class="span12"><a href="#">Fujihaya Electric  </a> </div>
</div>

<!--end-Footer-part-->

<script src="js/matrix.js"></script> 
<script src="js/matrix.tables.js"></script>
<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/jquery.dataTables.min.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script>
	function editMo(mo_number){
		$('#modalMo').modal();
		$('#mdl_mo_num').val(mo_number);
		$('#mo_num').val(mo_number);
	}
	function viewPo(mo_number){
		//$('#assignedpo').load('merchandisng_po.php');
		$.ajax({
			type:'post',
			url:'process/merchandisng_po.php',
			data:{mo_number:mo_number,process:3},
			success:function(data){
				$('#assignedpo').html(data);
			},
			beforeSend:function(){
				$('#assignedpo').html("Loading...");
			}
					
		})
		
	}
	function deletepo(po_number){
		var conf = confirm("Are you sure you want to delete this?");
		if(conf){
			$.ajax({
				type:'post',
				url:'process/merchandisng_po.php',
				data:{po_number:po_number,process:6},
				success:function(data){
					if(data*1==1){
						alert("Successfull Removed!");
						location.reload(true)
					}else{
						alert(data)
					}
					
				
				}
				
				
			})
		}
	}
	
	function deleteAssigned(mpid){
		var conf = confirm("Are you sure you want to delete this?");
		if(conf){
			$.ajax({
				type:'post',
				url:'process/merchandisng_po.php',
				data:{mpid:mpid,process:4},
				success:function(data){
					$('#'+mpid).remove();
					alert("Successfull Removed!");
				}
				
			})
			//$('#'+mpid).remove();
		}
	}
	$(document).ready(function(){
		//$('#li_mdsgcm').attr('class','active');
		$('#availabilty').change(function(){
			if($(this).val()=='no'){
				$('select').select2("enable", false)
				$('#updateRemarks').removeAttr('disabled');
			}else{
				$('select').select2("enable", true)
				$('#updateRemarks').attr('disabled','disabled');
			}
		})
		
		
		$('#btnAddMo').click(function(){
			var myCheckboxes = new Array();
			var availabilty = $('#availabilty').val();
			table.$("input:checked").each(function() {
				myCheckboxes.push({
					so_number:$(this).closest('tr').children().eq(1).html(),
					item_num:$(this).closest('tr').children().eq(4).html(),
					mo_num:$(this).closest('tr').children().eq(5).html(),
				});
			});
			var mdl_po_num = $('#mdl_po_num').val();
			var mdl_remarks = $('#mdl_remarks').val();
			var mdl_duedate = $('#mdl_duedate').val();
			if(myCheckboxes.length<=0){
				alert("Please select MO number!");
			}else if(mdl_po_num==''){
				alert("Please complete the form!");
			}else if(mdl_duedate==''){
				alert("Please complete the form!");
			}else{
				$.ajax({
					type:'post',
					url:'process/merchandisng_po.php',
					data:{myCheckboxes:myCheckboxes,mdl_po_num:mdl_po_num,mdl_remarks:mdl_remarks,mdl_duedate:mdl_duedate,process:1},
					success:function(data){
						switch(data*1){
							case 1:
								alert("Successfully Completed!");
								$('#modalPo').modal('toggle');
							break;
							case 2:
								alert("PO Number was already exist!");
							break;
							default:
								alert(data);
							break
						}
						
						$('#btnAddMo').removeAttr('disabled');
						$('#btnAddMo').val("ENTER")
					},
					beforeSend:function(){
						$('#btnAddMo').attr('disabled','disabled');
						$('#btnAddMo').val("UPDATING....")
					}
				
				})
			}
			
		})
		var table =  $('#mytable').dataTable({
							"bJQueryUI": true,
							"sPaginationType": "full_numbers",
							"sDom": '<""l>t<"F"fp>'
						});
		$('#assigned_po').click(function(){
			var myCheckboxes = new Array();
			
			
			table.$("input:checked").each(function() {
				myCheckboxes.push({
					so_number:$(this).closest('tr').children().eq(1).html(),
					item_num:$(this).closest('tr').children().eq(4).html(),
					mo_num:$(this).closest('tr').children().eq(5).html(),
				});
			});
			
			if(myCheckboxes.length<=0){
				alert("Please select MO number!");
			}else{
				var po_number  = $('#po_number').val();
				var updateRemarks = $('#updateRemarks').val();
				if(po_number == ""||po_number=="addPo"){
					alert("Please select po number!");
				}else{
					$.ajax({
						type:'post',
						url:'process/merchandisng_po.php',
						data:{myCheckboxes:myCheckboxes,po_number:po_number,updateRemarks:updateRemarks,process:5},
						success:function(data){
							alert("Successfully updated!");
						},
						beforeSend:function(){
							$('#btnEnter').attr('disabled','disabled');
							$('#btnEnter').val("UPDATING....")
						}
					
					})
				}
			}
		})
		$('#btnEnter').click(function(e){
			e.preventDefault();	
			var mdl_mo_num = $('#mdl_mo_num').val();
			var mo_num = $('#mo_num').val();
			var conf = confirm("Are you sure you want to update mo number "+mo_num+" ?");
			if(conf==true){
				$.ajax({
					type:'post',
					url:'process/updateMo.php',
					data:{mdl_mo_num:mdl_mo_num,mo_num:mo_num},
					success:function(data){
						if(data==1){
							alert("Successfully Updated!");
							location.reload(true);
						}
					},
					beforeSend:function(){
						$('#btnEnter').attr('disabled','disabled');
						$('#btnEnter').val("UPDATING....")
					}
				
				})
			}
		})
		$('#po_number').change(function(){
			var po_num = $(this).val();
			$('#updateRemarks').val("");
			if($(this).val()=="addPo"){
				$('#modalPo').modal();
			}else if($(this).val()!=''){
				$.ajax({
				  type:'POST',
				  url:'process/displayPo.php',
				  data:{po_num:po_num},
				  dataType:"json",
				  success:function(data){
					  $('#updateRemarks').val(data.remarks)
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
