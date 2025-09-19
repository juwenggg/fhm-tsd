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
					<h5>SELECT SO NUMBER</h5>
				  </div>
				  <div class="widget-content">
					<form action="" method="post" class="form-horizontal" >
						<div class="control-group">
						  <label class="control-label">SELECT SO NUMBER :</label>
						  <div class="controls">
							<select name="so_number" id="so_number" class="span6">
								<option value="">----------------------------------</option>
							
							<?php
								$sql_getSo = "
											SELECT 
											  m.`so_number`
											 
											FROM
											  merchandising_deliverysched md 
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
											  AND mis_created = 0 
											GROUP BY m.`so_number` 
								
								
								
											";
								$result = mysqli_query($con,$sql_getSo);
								if(mysqli_num_rows($result)>0){
									while($row = mysqli_fetch_assoc($result)){
							?>
									<option value="<?php  echo $row['so_number']; ?>"><?php echo $row['so_number']; ?></option>
							 <?php
									}
								}
								?>
							</select>
						  </div>
						  </div>
						  <div class="control-group">
						  <label class="control-label">PROJECT NAME</label>
						  <div class="controls">
							<span class="add-on bg_lg"></span><input type="text" id="project_name" name="project_name" readonly />
						  </div>
						</div>
						 <div class="control-group">
						  <label class="control-label">CUSTOMER NAME</label>
						  <div class="controls">
							<span class="add-on bg_lg"></span><input type="text" id="cust_name" name="cust_name" readonly />
						  </div>
						</div>
					</form>	
				  </div>
				</div>
				<div class="widget-box"> 
				  <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
					<h5>ITEMS</h5>
				  </div>
				  <div class="widget-content">
					 <table class="table table-bordered table-striped">
					  <thead>
						<tr>
						  <th></th> 	
						  <th>SO NUMBER</th>
						  <th>PROJECT NAME</th>
						  <th>CUSTOMER NAME</th>
						  <th>ITEM NUMBER</th>
						  <th>QTY</th>
						  <th style="background-color:#4cd137">TOTAL MIS</th>
						  <th>PANEL DESC</th>
						  <th>DELIVERY DATE</th>
						  <th>MO NUMBER</th>
						  <th>QTY</th>
						</tr>
					  </thead>
					 <tbody id="results">
						
					 </table>	
				  </div>
				</div>
			</div>
			<div class="span4">
				<div class="widget-box"> 
				  <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
					<h5>MATERIAL ISSUANCE DATA</h5>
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
		$("#so_number").change(function(){
			sonum = $("#so_number").val();
			$.ajax({
				type:"POST",
				url:"process/selectProject.php",
				data:{sonum:sonum},
				dataType:"json",
				success:function(data){
					$('#project_name').val(data.project);
					$('#cust_name').val(data.customer);
				}
			})
			$.ajax({
				type:"POST",
				url:"process/mis.php",
				data:{sonum:sonum,process:3},
				success:function(data){
					$('#results').html(data);
				},beforeSend:function(){
					$('#results').html("Loadingg....");
				}
			})
			
		})
		var table =  $('#mytable').dataTable({
							"bJQueryUI": true,
							"sPaginationType": "full_numbers",
							"sDom": '<""l>t<"F"fp>'
						});
		$('#cretemis').click(function(){
			var myCheckboxes = new Array();
			var misnum = $('#misnum').val();
			var dateissued = $('#dateissued').val();
			$("input:checked").each(function() {
				myCheckboxes.push({
					so_number:$(this).closest('tr').children().eq(1).html(),
					item_num:$(this).closest('tr').children().eq(4).html(),
					item_qty:$(this).closest('tr').children().eq(5).html(),
					qty:$(this).closest('tr').children().eq(10).find('input').val()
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
							data:{myCheckboxes:myCheckboxes,misnum:misnum,dateissued:dateissued,process:1},
							cache: false,
							success:function(data){
								alert("Successfully Updated!");
								$("#so_number").change();
								$('#cretemis').removeAttr('disabled','disabled');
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
