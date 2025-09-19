<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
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
  <h1><a href="index.php">Dashbaord</a></h1>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->

<?php
	include("include/header.php");
	include("include/functions.php")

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
    
     <?php
   		include('include/home.php');
   
    ?>
  </div>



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
												  mm.`so_number` 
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
												  AND mm.`is_recieved` = 1 
												  AND mm.`is_dr` = 0 
												GROUP BY mm.`so_number`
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
            <h5>MERCHANDISING FOR DR</h5>
          </div>
          <div class="widget-content">
			<table  class="table table-bordered table-striped">
					  <thead>
						<tr>
						  <th></th> 	
						  <th>SO NUMBER</th>
						  <th>PROJECT NAME</th>
						  <th>CUSTOMER NAME</th>
						  <th>ITEM NUMBER</th>
						  <th>PANEL DESC</th>
						  <th>DELIVERY DATE</th>
						  <th style="background-color:#3498db">ITEM QUANTITY</th>
						  <th style="background-color:#2ecc71">MIS NUMBER</th>
						  <th style="background-color:#2ecc71">MIS DATE</th>
					      <th style="background-color:#2ecc71">DATE RELEASED</th>
						</tr>
					  </thead>
					 <tbody id="results">
						
					 <tbody>
				</table>	 
		  </div>
        </div>
       
      </div>
      <div class="span4">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>DR DATA</h5>
          </div>
          <div class="widget-content">
		    <form id="dr_form">
				<div class="control-group">
				  <label class="control-label">DR Number</label>
				  <div class="controls">
					<input type="text" name="drnum" id="drnum"  class="span12">
				  </div>
				</div>
				<div class="control-group">
				  <label class="control-label">DR Date</label>
				  <div class="controls">
					<input type="date" name="ddate" id="ddate"  class="span12">
				  </div>
				</div>
				<input type="button" name="selectall" id="selectall" value="Select All" class="btn" >
				<input type="button" name="desselectall" id="desselectall" value="Desselect All" class="btn" >
				<div class="form-actions">
				  <button type="button" id="btn_save" class="btn btn-success" >Confirm</button>
				</div>
			</form>

		  
		  
		  
		  </div>
        </div>
      </div>
    </div>

       

  </div>
  
</div>
<!--End-breadcrumbs-->



<div class="row-fluid">
  <div id="footer" class="span12"><a href="#">Fujihaya Electric  </a> </div>
</div>

<!--end-Footer-part-->

<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/jquery.dataTables.min.js"></script> 
<script src="js/matrix.js"></script> 
<script src="js/matrix.tables.js"></script>
<script>
	$(document).ready(function(){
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
				url:"process/merchandising.php",
				data:{sonum:sonum,process:6},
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
		$('#selectall').click(function(){
				//table.$('input:checkbox').attr('checked','checked');
				table.$('input:checkbox').prop('checked',true);
				$.uniform.update();
			})
			$('#desselectall').click(function(){
				table.$('input:checkbox').prop('checked',false);
				$.uniform.update();
			})
		$('#btn_save').click(function(){
			
		
			var myCheckboxes = new Array();
			var drnum = $('#drnum').val();
			var ddate = $('#ddate').val();
			$("input:checked").each(function() {
				myCheckboxes.push({
					so_number:$(this).closest('tr').children().eq(1).html(),
					item_num:$(this).closest('tr').children().eq(4).html(),
				});
			});
				if(ddate==''){
					alert('Please select date!');
				}else if(myCheckboxes.length<=0){
					alert('Please select item!');
				}else{
					
					var c = confirm('Confirm ?');
					if(c==true){
						$.ajax({
							type:'post',
							url:'process/merchandising.php',
							data:{myCheckboxes:myCheckboxes,ddate:ddate,drnum:drnum,process:3},
							cache: false,
							success:function(data){
								switch(data*1){
									case 1:
										alert('Successfully Completed!');
										table.$("input:checked").each(function() {
											$(this).closest('tr').remove()
										});
									break;
									case 2:
										alert("Dr number was already exist!");
									break;
									default:
										alert(data);
									break;
								}
								
								$('#btn_save').removeAttr('disabled');
								$('#btn_save').html('Confirm');
								
							},beforeSend:function(){
								$('#btn_save').attr('disabled','disabled');
								$('#btn_save').html('Loading......');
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
