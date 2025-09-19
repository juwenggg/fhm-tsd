<?php
  session_start();
  include("../../connection/connection.php");
  date_default_timezone_set("Asia/Manila");
  $today = date("Y-m-d");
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
	function checkifHasMo($con,$so,$item){
		$sql = "
				SELECT
					m.* 
				FROM
					mo_number m
				WHERE   
				  m.`so_number` = '$so'
				  AND m.`item_number` = '$item'
				";
		$query  = $con->query($sql);
		return $query->num_rows;
		
		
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
					  <li class="active"><a data-toggle="tab" id="tab_boc" href="#tab1">BOC</a></li>
					  <li><a data-toggle="tab" id="tab_bom" href="#tab2">BOM</a></li>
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
											WHERE b.is_accept = 'no' 
											  AND isAdd_Dec = 'no' 
											  AND s.status = 'pending' 
									
											";
									$result = mysqli_query($con,$sql);
									$count = mysqli_num_rows($result);
									if($count!=0){
										while($row = mysqli_fetch_assoc($result)){
											if($row['item_type']=='m'){
												$so = $row['so_number'];
												$item = $row['item_number'];
												if(checkifHasMo($con,$so,$item)==0){
									?>
												<tr id="tbl_data<?php echo $row['boc_id'] ?>">
													<td> <input type="checkbox" name="bocid" id="bocid" value="<?php echo $row['boc_id'] ?>" /></td>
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
													$sql_update = "
																	UPDATE 
																	  boc b 
																	SET
																	  b.`is_accept` = 'yes',
																	  b.`date_accepted` = '$today',
																	  b.`is_moCreated` = 'yes' 
																	WHERE
																	  b.`so_number` = '$so' AND
																	  b.`item_number` = '$item'  
																	";
													$con->query($sql_update);				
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
											  LEFT JOIN USER u ON b.`bom_user` = u.`user_id` WHERE b.is_accept = 'no' AND isAdd_Dec = 'no' AND s.status = 'pending' 
											";
									$result = mysqli_query($con,$sql);
									$count = mysqli_num_rows($result);
									if($count!=0){
										while($row = mysqli_fetch_assoc($result)){
											if($row['item_type']=='m'){
												$so = $row['so_number'];
												$item = $row['item_number'];
												if(checkifHasMo($con,$so,$item)==0){
									?>
												<tr id="tbl_data<?php echo $row['boc_id'] ?>">
													<td> <input type="checkbox" name="bocid" id="bocid" value="<?php echo $row['bom_id'] ?>" /></td>
													<td><?php echo $row['so_number']; ?></td>
													<td><?php echo $row['prject_name']; ?></td>
													<td><?php echo $row['cust_name']; ?></td>
													<td><?php echo $row['item_number']; ?></td>
													<td><a onClick="viewpdf('<?php echo $row['bom_file'] ?>')" class="btn btn-primary span11" href="#"><i class="icon icon-eye-open"></i></a></td>
													<td><?php echo $row['bom_date'] ?></td>
													<td><?php echo strtoupper($row['username']); ?></td>
												</tr>
								 <?php
												}else{
													$sql_update = "
																	UPDATE 
																	  boc b 
																	SET
																	  b.`is_accept` = 'yes',
																	  b.`date_accepted` = '$today',
																	  b.`is_moCreated` = 'yes' 
																	WHERE
																	  b.`so_number` = '$so' AND
																	  b.`item_number` = '$item'  
																	";
													$con->query($sql_update);	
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
					<h5>ACCEPT</h5>
				  </div>
				  <div class="widget-content">
						<form action="#" method="get" class="form-horizontal">
							<div class="form-actions">
							  <button type="button" id="btn_accept" class="btn btn-success">ACCEPT BOC</button>
							  <button type="button" id="btn_acceptbom" class="btn btn-info" disabled>ACCEPT BOM</button>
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
		$('#tab_boc').click(function(){
			$('#btn_acceptbom').attr('disabled','disabled')
			$('#btn_accept').removeAttr('disabled')
		})
		$('#tab_bom').click(function(){
			$('#btn_accept').attr('disabled','disabled')
			$('#btn_acceptbom').removeAttr('disabled')
		})
		var table =  $('#mytable').dataTable({
							"bJQueryUI": true,
							"sPaginationType": "full_numbers",
							"sDom": '<""l>t<"F"fp>'
						});
		var bomtable = 	$('#bomtable').dataTable({
							"bJQueryUI": true,
							"sPaginationType": "full_numbers",
							"sDom": '<""l>t<"F"fp>'
						});			
		$('#btn_accept').click(function(){
			var myCheckboxes = new Array();

			table.$("input:checked").each(function() {
				myCheckboxes.push(($(this).val()));
			});
			
				if(!table.$('input:checkbox').is(':checked')){
					alert('Please BOC!')
				}else{
					var c = confirm('Confirm ?');
					if(c==true){
						$.ajax({
							type:'post',
							url:'process/accept.php',
							data:{'myCheckboxes[]':myCheckboxes,process:1},
							cache: false,
							success:function(data){
								alert('Successfully Accepted!')
								location.reload(true);
							}	
						})
					}
				}
		})
		$('#btn_acceptbom').click(function(){
			var myCheckboxes = new Array();

			bomtable.$("input:checked").each(function() {
				myCheckboxes.push(($(this).val()));
			});
			
				if(!bomtable.$('input:checkbox').is(':checked')){
					alert('Please BOM!')
				}else{
					var c = confirm('Confirm ?');
					if(c==true){
						$.ajax({
							type:'post',
							url:'process/accept.php',
							data:{'myCheckboxes[]':myCheckboxes,process:2},
							cache: false,
							success:function(data){
								alert('Successfully Accepted!')
								location.reload(true);
							}	
						})
					}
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
