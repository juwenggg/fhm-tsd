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
				  <div class="widget-title">
					<ul class="nav nav-tabs">
					  <li class="active"><a data-toggle="tab" id="tab_boc" href="#tab1">ACCEPTED BOC</a></li>
					  <li><a data-toggle="tab" id="tab_bom" href="#tab2">ACCEPTED BOM</a></li>
					</ul>
				  </div>
				  <div class="widget-content tab-content">
					<div id="tab1" class="tab-pane active">
						<table id="mytable" class="table table-bordered table-striped">
							<thead>
								<tr>
								  <th></th>	
								  <th>SO NUMBER</th>
								  <th>PROJECT NAME</th>
								  <th>CUSTOMER NAME</th>
								  <th>ITEM NUMBER</th>
								  <th>BOC FILE</th>
								  <th>BOC DATE</th>
								  <th>BOC IN CHARGE</th>
								</tr>
							  </thead>
							<tbody>
								<?php 
									$sql = "
												
											SELECT 
											  b.*,
											  s.prject_name,
											  s.cust_name,
											  i.`item_type`,
											  i.`delivery_date`,
											  u.`username` 
											FROM
											  boc b 
											  LEFT JOIN so_number s 
												ON b.so_number = s.so_number 
											  LEFT JOIN item i 
												ON b.`so_number` = i.`so_number` 
												AND b.`item_number` = i.`item_number` 
											  LEFT JOIN USER u 
												ON b.`boc_user` = u.`user_id` 
											WHERE b.is_accept = 'yes' 
											  AND isAdd_Dec = 'no' 
											  AND s.status = 'pending' 
									
											";
									$result = mysqli_query($con,$sql);
									$count = mysqli_num_rows($result);
									if($count!=0){
										while($row = mysqli_fetch_assoc($result)){
											if($row['item_type']=='m'){
												$item_number = $row['item_number'];
												$so_number = $row['so_number'];
												if(getMo($con,$row['so_number'],$row['item_number'])==''){
													
									?>
													<tr id="tbl_data<?php echo $row['boc_id'] ?>">
														<td>
															<div class="controls">
																<label>
																	<input type="radio" name="bomid" id="bomid" value="<?php echo $row['boc_id'] ?>" />
																</label>
															</div>			
														</td>
														<td><?php echo $row['so_number']; ?></td>
														<td><?php echo $row['prject_name']; ?></td>
														<td><?php echo $row['cust_name']; ?></td>
														<td><?php echo $row['item_number']; ?></td>
														<td><a onClick="viewpdf('<?php echo $row['boc_file'] ?>')" class="btn btn-primary span11" href="#"><i class="icon icon-eye-open"></i></a></td>
														<td><?php echo $row['boc_date'] ?></td>
														<td><?php echo strtoupper($row['username']); ?></td>
													</tr>
												
								 <?php    		
												}else{
													$sqlu = "UPDATE boc SET is_moCreated='yes' WHERE item_number = '$item_number' AND so_number = '$so_number' ";
													mysqli_query($con,$sqlu);
												}
											}
										}
									}
								
									?>
							<tbody>
						</table>
					</div>
					<div id="tab2" class="tab-pane"> 
						<table id="bomtable" class="table table-bordered table-striped">
							<thead>
								<tr>
								  <th></th>	
								  <th>SO NUMBER</th>
								  <th>PROJECT NAME</th>
								  <th>CUSTOMER NAME</th>
								  <th>ITEM NUMBER</th>
								  <th>BOM FILE</th>
								  <th>BOM DATE</th>
								  <th>BOM IN CHARGE</th>
								</tr>
							  </thead>
							<tbody>
								<?php 
									$sql = "
												
											SELECT 
											  b.*,
											  s.prject_name,
											  s.cust_name,
											  i.`item_type`,
											  i.`delivery_date`,
											  u.`username` 
											FROM
											  bom b 
											  LEFT JOIN so_number s 
												ON b.so_number = s.so_number 
											  LEFT JOIN item i 
												ON b.`so_number` = i.`so_number` 
												AND b.`item_number` = i.`item_number` 
											  LEFT JOIN USER u 
												ON b.`bom_user` = u.`user_id` 
											WHERE b.is_accept = 'yes' 
											  AND isAdd_Dec = 'no' 
											  AND s.status = 'pending' 
									
											";
									$result = mysqli_query($con,$sql);
									$count = mysqli_num_rows($result);
									if($count!=0){
										while($row1 = mysqli_fetch_assoc($result)){
											if($row1['item_type']=='m'){
												$item_number1 = $row1['item_number'];
													$so_number1 = $row1['so_number'];
												if(getMo($con,$row1['so_number'],$row1['item_number'])==''){
													
									?>
													<tr id="tbl_data<?php echo $row1['bom_id'] ?>">
														<td>
															<div class="controls">
																<label>
																	<input type="radio" name="bomid" id="bomid" value="<?php echo $row1['bom_id'] ?>" />
																</label>
															</div>	
														</td>
														<td><?php echo $row1['so_number']; ?></td>
														<td><?php echo $row1['prject_name']; ?></td>
														<td><?php echo $row1['cust_name']; ?></td>
														<td><?php echo $row1['item_number']; ?></td>
														<td><a onClick="viewpdf('<?php echo $row1['bom_file'] ?>')" class="btn btn-primary span11" href="#"><i class="icon icon-eye-open"></i></a></td>
														<td><?php echo $row1['bom_date'] ?></td>
														<td><?php echo strtoupper($row1['username']); ?></td>
													</tr>
								 <?php    		
												}else{
													$sqlu1 = "UPDATE boc SET is_moCreated='yes' WHERE item_number = '$item_number1' AND so_number = '$so_number1' ";
													mysqli_query($con,$sqlu1);
												}
											}
										}
									}
									?>
							<tbody>
						</table>
					</div>
				   </div>
				</div>
			</div>
			<div class="span4">
				<div class="widget-box"> 
				  <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
					<h5>CREATE MO</h5>
				  </div>
				  <div class="widget-content">
						<form action="#" method="get" class="form-horizontal">
							<div class="control-group">
							  <label class="control-label">MO NUMBER</label>
							  <div class="controls">
								<input type="hidden" class="span11" id="mo_type" name="mo_type" />
								<input type="text" class="span11" id="mo_number" name="mo_number" />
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
	function viewpdf(boc_file){
			window.open("view_upload.php?filename="+boc_file);
	}
	function accept(so,items,boc_id){
			var so_number = so;
			var item_number = items;
			var conf = confirm("Confirm boc in so number "+so+" and item number "+items+" ?");
			if(conf){
				
				$.ajax({
					type:'post',
					url:'process/updateBoc.php',
					data:{so_number:so_number,item_number:item_number},
					success:function(data){
						if(data==1){
							alert("Successfully Accepted!");
							$('#tbl_data'+boc_id).hide('slow');
						}
					}
				
				})
			}
			
			
	}
	$(document).ready(function(){
		//$('#li_mdsgcm').attr('class','active');
		$('#mo_type').val('boc')
		$('#tab_boc').click(function(){
			$('#mo_type').val('boc')
		})
		$('#tab_bom').click(function(){
			$('#mo_type').val('bom')
		})
		
		$('#createmo').click(function(){
			//var sonum_boc  = $('input[name=bocid]:checked').closest('tr').children().eq(1).html();
			//var itemnum_boc  = $('input[name=bocid]:checked').closest('tr').children().eq(4).html();
			
			var sonum_bom  = $('input[name=bomid]:checked').closest('tr').children().eq(1).html();
			var itemnum_bom  = $('input[name=bomid]:checked').closest('tr').children().eq(4).html();
			var mo_number  = $('#mo_number').val();
			var mo_type = $('#mo_type').val();
			if(mo_number==''){
				alert("Please complete the form!")
			}else if(sonum_bom==null){
				alert("Please select item!")
			}else{
				
				checkMoNumber(function(data){
							if(data!=mo_number){
								$.ajax({
										type:'post',
										url:'process/create_mo.php',
										data:{sonum_bom:sonum_bom,itemnum_bom:itemnum_bom,mo_type:mo_type,mo_number:mo_number},
										success:function(data){
											$('input[name=bomid]:checked').closest('tr').remove();
											alert("Successfully Created!");
											$('#createmo').removeAttr('disabled');
											$('#createmo').html('Save');
										},beforeSend:function(){
											$('#createmo').attr('disabled','disabled');
											$('#createmo').html('Loading....');
										}							
								})
							}else{
								alert("Mo number was already exist!");
							}
				},mo_number);
			}
			
			
			
			
			
			
			
		})
		function checkMoNumber(callback,mo_number){
			$.ajax({
				type:'post',
				url:'process/checkMo.php',
				data:{mo_number:mo_number},
				cache: false,
				success:function(data){
					callback(data);
				}	
			})
		}
		

	})
</script>
<?php

}else{
	  header("location:../index.php");
  }
?>

</body>
</html>
