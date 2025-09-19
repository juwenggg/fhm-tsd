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
            <h5>MERCHANDISING DR</h5>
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
						  <th style="background-color:#3498db">ITEM QUANTITY</th>
						  <th style="background-color:#2ecc71">MIS NUMBER</th>
						  <th style="background-color:#2ecc71">DR NUMBER</th>
						  <th style="background-color:#2ecc71">DR DATE</th>
						</tr>
					  </thead>
					 <tbody>
						<?php 
							$sql = "
									SELECT 
									  mdr.*,
									  i.*,
									  mm.*,
									  md.* ,
									  s.*
									FROM
									  merchandising_dr mdr 
									  LEFT JOIN item i 
										ON mdr.`so_number` = i.`so_number` 
										AND mdr.`item_number` = i.`item_number` 
									  LEFT JOIN merchandising_mis mm 
										ON mdr.`so_number` = mm.`so_number` 
									  LEFT JOIN so_number s 
										ON mdr.`so_number` = s.`so_number` 
										AND mdr.`item_number` = mm.`item_number` 
									  LEFT JOIN merchandising_deliverysched md 
										ON mm.`so_number` = md.`so_number` 
										AND mm.`item_number` = md.`item_number` 
									WHERE s.`status` = 'pending' 
									  AND mdr.`is_delivered` = 0 
								";
							$result = $con->query($sql);
							$count = mysqli_num_rows($result);
							if($result->num_rows>0){
								while($row = $result->fetch_assoc()){
							?>
								<tr>	
									<td><input type="checkbox" id="dr" name="dr" value ="<?php echo $row['merchandising_drid'] ?>"></td>
									<td><?php echo $row['so_number'] ?></td>
									<td><?php echo $row['prject_name'] ?></td>
									<td><?php echo $row['cust_name'] ?></td>
									<td><?php echo $row['item_number'] ?></td>
									<td><?php echo $row['panel_desc'] ?></td>
									<td><?php echo $row['delivery_schedule'] ?></td>
									<td style="background-color:#3498db"><?php echo $row['qty'] ?></td>
									<td style="background-color:#2ecc71"><?php echo $row['mis_number'] ?></td>
									<td style="background-color:#2ecc71"><?php echo $row['dr_number'] ?></td>
									<td style="background-color:#2ecc71"><?php echo $row['dr_date'] ?></td>
									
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
            <h5>UPDATE DR DATA</h5>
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
			table.$("input:checked").each(function() {
				myCheckboxes.push({
					drid:$(this).val(),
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
										alert('Successfully Updated!');
										location.reload(true);
									
									break;
									
									default:
										alert(data);
								}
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
