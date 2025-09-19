<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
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
            <h5>BILLED</h5>
          </div>
          <div class="widget-content">
			<div class="table-responsive" style="overflow-x:auto;">
				<table id="mytable" class="table table-bordered table-striped">
					  <thead>
						<tr>
						  <th></th> 	
						  <th>SO NUMBER</th>
						  <th>PROJECT NAME</th>
						  <th>CUSTOMER NAME</th>
						  <th style="background-color:#ffb8b8;color:white">DR NUMBER</th>
						  <th style="background-color:#ffb8b8;color:white">QTY DELIVERED</th>
						  <th style="background-color:#ffb8b8;color:white">DATE DELIVERED</th>
						   <th style="background-color:#c56cf0;color:white">INVOICE NUMBER</th>
						   <th style="background-color:#c56cf0;color:white">INVOICE DATE</th>
						  <th style="background-color:#c56cf0;color:white">ITEM LIST</th>
						 
						</tr>
					  </thead>
					 <tbody>
						<?php 
							$sql = "
									SELECT 
									  md.`so_number`,
									  md.`item_number`,
									  s.`cust_name`,
									  s.`prject_name`,
									  md.`dr_number`,
									  md.`date_delivered`,
									  IFNULL(SUM(md.`qty`), 0) AS md_qty,
									  mi.`sales_invoice` ,
									  mi.`invoice_date` 
									FROM
									  merchandising_dr md 
									  LEFT JOIN so_number s 
										ON md.`so_number` = s.`so_number` 
									  LEFT JOIN item i 
										ON md.`so_number` = i.`so_number` 
										AND md.`item_number` = i.`item_number` 
									  LEFT JOIN merchandising_invoice mi 
										ON md.`dr_number` = mi.`dr_number` 
									WHERE md.`is_delivered` = 1 
									  AND md.is_billed = 1 
									  AND s.`status` = 'pending' 
									  AND i.`status` = 'pending' 
									GROUP BY md.`dr_number`  
																										";
							$result = $con->query($sql);
							$count = mysqli_num_rows($result);
							if($result->num_rows>0){
								while($row = $result->fetch_assoc()){
							?>
								<tr>	
									<td><input type="checkbox" id="dr" name="dr" value="<?php echo $row['sales_invoice'] ?>"></td>
									<td><?php echo $row['so_number'] ?></td>
									<td><?php echo $row['prject_name'] ?></td>
									<td><?php echo $row['cust_name'] ?></td>
									<td style="background-color:#ffcccc"><?php echo $row['dr_number'] ?></td>
									<td style="background-color:#ffcccc"><?php echo $row['md_qty'] ?></td>
									<td style="background-color:#ffcccc"><?php echo $row['date_delivered'] ?></td>
									<td style="background-color:#cd84f1;color:white"><?php echo $row['sales_invoice'] ?></td>
									<td style="background-color:#cd84f1;color:white"><?php echo $row['invoice_date'] ?></td>
									<td style="background-color:#cd84f1"><button class="btn btn-primary" onclick="transaction('<?php echo $row['dr_number'] ?>')"><span class="icon icon-eye-open"></span></button></td>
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
		<div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>ITEM LIST</h5>
          </div>
          <div class="widget-content">
			<div class="table-responsive itemlist" style="overflow-x:auto;" >
				
			</div>		
		  </div>
        </div>
       
      </div>
      <div class="span4">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>UPDATE INVOICE DATA</h5>
          </div>
          <div class="widget-content">
		    <form id="dr_form">
				<div class="control-group">
				  <label class="control-label">Date Billed</label>
				  <div class="controls">
					<input type="date" name="ddate" id="ddate"  class="span12">
				  </div>
				</div>
				<div class="control-group">
				  <label class="control-label">Invoice Number</label>
				  <div class="controls">
					<input type="text" name="invoicenumber" id="invoicenumber"  class="span12">
				  </div>
				</div>
				
				<input type="button" name="selectall" id="selectall" value="Select All" class="btn" >
				<input type="button" name="desselectall" id="desselectall" value="Desselect All" class="btn" >
				<div class="form-actions">
				  <button type="button" id="btn_save" class="btn btn-success" >BILLED</button>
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
	function transaction(drnumber){
		$.ajax({
			type:'post',
			url:'process/merchandising.php',
			data:{drnumber:drnumber,process:2},
			success:function(data){
				$('.itemlist').html(data);					
			},beforeSend:function(){
				$('.itemlist').html("Loading....");
			}								
		})
	}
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
			var ddate = $('#ddate').val();
			var invoicenumber = $('#invoicenumber').val();
			table.$("input:checked").each(function() {
				myCheckboxes.push({
					invoice:$(this).val(),
					
				});
			});
				if(ddate==''){
					alert('Please select date!');
				}else if(myCheckboxes.length<=0){
					alert('Please select item!');
				}else if(invoicenumber==''){
					alert("Please complete the form!")
				}else{
					
					var c = confirm('Confirm ?');
					if(c==true){
						$.ajax({
							type:'post',
							url:'process/merchandising.php',
							data:{myCheckboxes:myCheckboxes,ddate:ddate,invoicenumber:invoicenumber,process:3},
							success:function(data){
								alert('Successfully Updated!');
								location.reload(true);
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
