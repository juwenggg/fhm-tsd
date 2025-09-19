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
					<h5>MIS LIST</h5>
				  </div>
				  <div class="widget-content">
					 <table id="mytable" class="table table-bordered table-striped">
					  <thead>
						<tr>
						  <th></th> 	
						  <th>SO NUMBER</th>
						  <th>PROJECT NAME</th>
						  <th>CUSTOMER NAME</th>
						  <th>ITEM NUMBER</th>
						  <th>PANEL DESC</th>
						  <th>DELIVERY DATE</th>
						  <th>MIS NUMBER</th>
						  <th>MIS DATE</th>
						</tr>
					  </thead>
					 <tbody>
						<?php 
							$sql = "
									SELECT 
									  m.*,
									  s.*,
									  i.*,
									  md.`delivery_schedule`,
									  mm.* 
									FROM
									  merchandising_mis mm 
									  LEFT JOIN merchandising_deliverysched md 
										ON mm.`so_number` = md.`so_number` 
										AND mm.`item_number` = md.`item_number` 
									  LEFT JOIN mo_number m 
										ON md.`so_number` = m.`so_number` 
										AND md.`item_number` = m.`item_number` 
									  LEFT JOIN so_number s 
										ON m.`so_number` = s.`so_number` 
									  LEFT JOIN item i 
										ON m.`item_number` = i.item_number 
										AND m.`so_number` = i.`so_number` 
									WHERE s.`status` = 'pending' 
									  AND m.`stock_update` = 1 
									  AND has_stock = 'yes' 
									  AND has_schedule = 1 
									  AND mis_created = 1 
								";
							$result = $con->query($sql);
							$count = mysqli_num_rows($result);
							if($result->num_rows>0){
								while($row = $result->fetch_assoc()){
									
							?>
								<tr>	
									<td><input type="checkbox" id="merchandising_id" name="merchandising_id" value ="<?php echo $row['merchandising_id'] ?>"></td>
									<td><?php echo $row['so_number'] ?></td>
									<td><?php echo $row['prject_name'] ?></td>
									<td><?php echo $row['cust_name'] ?></td>
									<td><?php echo $row['item_number'] ?></td>
									<td><?php echo $row['panel_desc'] ?></td>
									<td><?php echo $row['delivery_schedule'] ?></td>
									<td><?php echo $row['mis_number'] ?></td>
									<td><?php echo $row['mis_date'] ?></td>
									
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
			<div class="span4">
				<div class="widget-box"> 
				  <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
					<h5>UPDATE MATERIAL ISSUANCE DATA</h5>
				  </div>
				  <div class="widget-content">
						<form action="#" method="get" class="form-horizontal">
							<div class="control-group">
							  <label class="control-label">MIS NUMBER</label>
							  <div class="controls">
								<input type="text" class="span11" id="misnum" name="misnum" />
							  </div>
							</div>
							<div class="control-group">
							  <label class="control-label">DATE ISSUED</label>
							  <div class="controls">
								<input type="date" class="span11" id="dateissued" name="dateissued" />
							  </div>
							</div>
							<div class="form-actions">
							  <button type="button" id="cretemis" name="cretemis" class="btn btn-success">Save</button>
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
	function editMo(mo_number){
		$('#modalMo').modal();
		$('#mdl_mo_num').val(mo_number);
		$('#mo_num').val(mo_number);
	}
	$(document).ready(function(){
		//$('#li_mdsgcm').attr('class','active');
		var table =  $('#mytable').dataTable({
							"bJQueryUI": true,
							"sPaginationType": "full_numbers",
							"sDom": '<""l>t<"F"fp>'
						});
		$('#cretemis').click(function(){
			var myCheckboxes = new Array();
			var misnum = $('#misnum').val();
			var dateissued = $('#dateissued').val();
			table.$("input:checked").each(function() {
				myCheckboxes.push({
					so_number:$(this).closest('tr').children().eq(1).html(),
					item_num:$(this).closest('tr').children().eq(4).html(),
				});
			});
				if(misnum==''){
					alert('Please complete the form!');
				}else if(dateissued==''){
					alert('Please complete the form!');
				}else if(myCheckboxes.length<=0){
					alert('Please select item!');
				}else{
					var c = confirm('Confirm ?');
					if(c==true){
						$.ajax({
							type:'post',
							url:'process/mis.php',
							data:{myCheckboxes:myCheckboxes,misnum:misnum,dateissued:dateissued,process:2},
							cache: false,
							success:function(data){
								switch(data*1){
									case 1:
										alert("Successfully Updated!");
										location.reload(true);
									break;
									case 2:
										alert("MIS already exist!");
									break
								}
								
								$('#cretemis').removeAttr('disabled');
								$('#cretemis').html('Save');
							},beforeSend:function(){
								$('#cretemis').attr('disabled','disabled');
								$('#cretemis').html('Loading......');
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
