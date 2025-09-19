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
					<h5>DEFECTIVE REPORTS</h5>
				  </div>
				  <div class="widget-content" style="overflow-x:auto;">
					 <table id="mytable" class="table table-bordered table-striped">
					  <thead>
						<tr>
						  <th></th>
						  <th>MO NUMBER</th>	
						  <th>SO NUMBER</th>
						  <th>PROJECT NAME</th>
						  <th>CUSTOMER NAME</th>
						  <th>ITEM NUMBER</th>
						  <th style="background-color:#cd6133;color:white">QTY</th>
						  <th style="background-color:#cd6133;color:white">DATE TESTED</th>
						  <th style="background-color:#cd6133;color:white">DETAILS</th>
						</tr>
					  </thead>
					 <tbody>
						<?php 
							$sql = "
									SELECT 
									  m.mo_number,
									  s.`cust_name`,
									  s.`prject_name`,
									  mq.`item_number`,
									  mq.`so_number`,
									  mq.`item_number`,
									  mq.`fpft_date`,
									  i.`panel_desc`,
									  i.`prod_line`,
									  IFNULL(SUM(mq.`qty`), 0) AS qty_defective 
									FROM
									  merchandising_qatested mq 
									  LEFT JOIN so_number s 
										ON mq.`so_number` = s.`so_number` 
									  LEFT JOIN mo_number m 
										ON mq.`so_number` = m.`so_number` 
										AND mq.`item_number` = m.`item_number` 
									  LEFT JOIN item i 
										ON mq.`item_number` = i.`item_number` 
										AND mq.`so_number` = i.`so_number` 
									  LEFT JOIN so_number ss 
										ON mq.`so_number` = ss.`so_number` 
									  LEFT JOIN mo_number mm 
										ON mq.`so_number` = mm.`so_number` 
										AND mq.`item_number` = mm.`item_number` 
									WHERE mq.`status` = 'defective' 
									  AND mq.`qty` > 0 
									GROUP BY mq.`so_number`,
									  mq.`item_number`   
																										";
							$result = $con->query($sql);
							$count = mysqli_num_rows($result);
							if($result->num_rows>0){
								while($row = $result->fetch_assoc()){
									//if($row['qty_defective']>0){
							?>
								<tr>	
									<td><input type="checkbox" id="monum" name="monum"></td>
									<td><?php echo $row['mo_number'] ?></td>
									<td><?php echo $row['so_number'] ?></td>
									<td><?php echo $row['prject_name'] ?></td>
									<td><?php echo $row['cust_name'] ?></td>
									<td><?php echo $row['item_number'] ?></td>
									<td style="background-color:#ff793f;color:white"><?php echo $row['qty_defective'] ?></td>
									<td style="background-color:#ff793f;color:white"><?php echo $row['fpft_date'] ?></td>
									<td style="background-color:#ff793f;color:white"><button  class="btn btn-primary" onclick="details('<?php echo $row['so_number'] ?>','<?php echo $row['item_number'] ?>')"><span class="icon icon-eye-open"></span></button></td>
									
							   </tr>
						 <?php
									//}						 
								}
							}
									
							
						
							?>
					 <tbody>
					 </table>	
				  </div>
				</div>
				<div class="widget-box"> 
				  <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
					<h5>DETAILS</h5>
				  </div>
				  <div class="widget-content" style="overflow-x:auto;">
					  <table id="mytable" class="table table-bordered table-striped" >
						<thead>
							<tr>
								<th>SO NUMBER</th> 	
								<th>ITEM NUMBER</th>
								<th>DEFECTIVE QTY</th>
								<th>DATE TESTED</th>
								<th>REPORT</th>
							</tr>
						</thead>
						<tbody id="tlist">
						<tbody>
					 </table>	
				  </div>
				</div>
			</div>
			<div class="span4">
				<div class="widget-box"> 
				  <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
					<h5>CHECK STOCK</h5>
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
							  <label class="control-label">ETAC DATE</label>
							  <div class="controls">
								<input type="text" id="etac_date" disabled class="span12"/>
							  </div>
							</div>
							<div class="control-group">
							  <label class="control-label">REMARKS</label>
							  <div class="controls">
								<input type="text" id="updateRemarks" class="span12"/>
							  </div>
							</div>
							<div class="form-actions">
							  <button type="button" id="createmo" name="createmo" class="btn btn-success">Save</button>
							</div>
						</form>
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
							<h5 class="modal-title">NEW PO NUMBER</h5>
						  </div>
						  <div class="modal-body">
							 <p>PO NUMBER :</p>
							  <input type="text" id="mdl_po_num" value="" class="span5"/>
							 <p>REMARKS :</p>
							  <input type="text" id="mdl_remarks" value="" class="span5"/>
							 <p>ETAC DATE :</p>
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
	function details(sonumber,itemnumber){
		$.ajax({
			type:'post',
			url:'process/merchandisng_po.php',
			data:{sonumber:sonumber,itemnumber:itemnumber,process:10},
			success:function(data){
				$('#tlist').html(data);
			},
			beforeSend:function(){
				$('#tlist').html("Loading...");
			}
					
		})
	}
	function editMo(mo_number){
		$('#modalMo').modal();
		$('#mdl_mo_num').val(mo_number);
		$('#mo_num').val(mo_number);
	}
	function transaction(sonumber,itemnumber){
		$.ajax({
			type:'post',
			url:'process/merchandisng_po.php',
			data:{sonumber:sonumber,itemnumber:itemnumber,process:8},
			success:function(data){
				$('#tlist').html(data);
			},
			beforeSend:function(){
				$('#tlist').html("Loading...");
			}
					
		})
	}
	function deleteRr(rr,sonumber,itemnumber){
		var conf = confirm("Are you sure to delete this?");
		if(conf){
			$.ajax({
				type:'post',
				url:'process/merchandisng_po.php',
				data:{rr:rr,sonumber:sonumber,itemnumber:itemnumber,process:9},
				success:function(data){
					if(data*1==1){
						alert("Successfully Removed");
						location.reload(true);
					}
				}
					
			})
		}
	}
	$(document).ready(function(){
		//$('#li_mdsgcm').attr('class','active');
		var table =  $('#mytable').dataTable({
							"bJQueryUI": true,
							"sPaginationType": "full_numbers",
							"sDom": '<""l>t<"F"fp>'
					 });
		
		
		$('#btnAddMo').click(function(){
			var myCheckboxes = new Array();
			var availabilty = $('#availabilty').val();
			table.$("input:checked").each(function() {
				myCheckboxes.push({
					mo_number:$(this).closest('tr').children().eq(1).html(),
					so_number:$(this).closest('tr').children().eq(2).html(),
					item_num:$(this).closest('tr').children().eq(5).html(),
					qty:$(this).closest('tr').children().eq(6).html()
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
					data:{myCheckboxes:myCheckboxes,mdl_po_num:mdl_po_num,mdl_remarks:mdl_remarks,mdl_duedate:mdl_duedate,process:13},
					success:function(data){
						/*if(data*1==2){
							alert("PO Number was already exist!");
						}else{
							alert("Successfully Completed!");
							location.reload(true);
						}*/
						alert(data);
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
	
		$('#createmo').click(function(){
			var myCheckboxes = new Array();
			var po_number = $('#po_number').val();
			table.$("input:checked").each(function() {
				myCheckboxes.push({
					mo_number:$(this).closest('tr').children().eq(1).html(),
					so_number:$(this).closest('tr').children().eq(2).html(),
					item_num:$(this).closest('tr').children().eq(5).html(),
					qty:$(this).closest('tr').children().eq(6).html()
					
				});
			});
			
			if(myCheckboxes.length<=0){
				alert("Please select Sales Order!");
			}else if(po_number ==''){
				alert("Please select po number!");
			}else if(po_number == 'addPo'){
				alert("Please select po number!");
			}else{
					$.ajax({
						type:'post',
						url:'process/merchandisng_po.php',
						data:{myCheckboxes:myCheckboxes,po_number:po_number,process:12},
						success:function(data){
							/*alert("Successfully Updated!");
							$('#btnEnter').removeAttr('disabled');
							$('#btnEnter').val("Save")*/
							alert(data);
						},
						beforeSend:function(){
							$('#btnEnter').attr('disabled','disabled');
							$('#btnEnter').val("UPDATING....")
						}
					
					})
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
				  url:'process/merchandisng_po.php',
				  data:{po_num:po_num,process:11},
				  success:function(data){
					  $('#etac_date').val(data)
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
