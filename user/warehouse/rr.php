<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="warehouse"){
		 include('include/functions.php');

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
}
body .modal {
    /* new custom width */
    width: 1400px;
    /* must be half of the width, minus scrollbar on the left (30px) */
    margin-left: -700px;
	}
body #mdlOrderSheet{
	width:800px;
	margin-left:-400px;
}
}
</style>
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

?>
<!--sidebar-menu-->

<!--main-container-part-->
<!--main-container-part-->
<div id="content">
<!--breadcrumbs-->
  <div id="content-header">

    <?php include("include/home.php")?>
  </div>
<!--End-breadcrumbs-->

  <div class="container-fluid">
	 <div class="row-fluid">
      <div class="span8">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>FOR RR</h5>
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
						  <th>TRANSACTION</th>
						  <th style="background-color:#F8EFBA">QTY RECEIVED</th>
						  <th>QTY</th>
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
									  s.`prject_name`,
									  IFNULL(mr.mr_qty, 0) AS mr_qty 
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
									  LEFT JOIN 
										(SELECT 
										  mr.`so_number`,
										  mr.`item_number`,
										  SUM(mr.`qty`) AS mr_qty 
										FROM
										  merchandising_rr mr 
										GROUP BY mr.`so_number`,
										  mr.`item_number`) mr 
										ON mmp.`so_number` = mr.so_number 
										AND mmp.`item_number` = mr.item_number WHERE 
									   i.`status` = 'pending' 
									  AND s.`status` = 'pending' 
									GROUP BY mmp.`so_number`,
									  mmp.`item_number`  
																										";
							$result = $con->query($sql);
							$count = mysqli_num_rows($result);
							if($result->num_rows>0){
								while($row = $result->fetch_assoc()){
									if($row['item_type']=='m'){
										if($row['qty']!=$row['mr_qty']){
							?>
											<tr>	
												<td><input type="checkbox" id="monum" name="monum" value ="<?php echo $row['curr_mo'] ?>"></td>
												<td><?php echo $row['so_number'] ?></td>
												<td><?php echo $row['prject_name'] ?></td>
												<td><?php echo $row['cust_name'] ?></td>
												<td><?php echo $row['item_number'] ?></td>
												<td><?php echo $row['qty'] ?></td>
												<td><?php echo $row['panel_desc'] ?></td>
												<td><?php echo $row['curr_mo'] ?></td>
												<td>
													<a  onClick="viewPo('<?php echo $row['curr_mo'] ?>')" class="btn btn-info icon-eye-open"></a>
												</td>
												<td>
													<a onClick="transaction('<?php echo $row['so_number'] ?>','<?php echo $row['item_number'] ?>')" class="btn btn-inverse icon-truck"></a>
												</td>
												<td  style="background-color:#F8EFBA"><?php echo $row['mr_qty'] ?></td>	
												<td><input type="number" id="" class="span12" /></td>	
										   </tr>
						 <?php
										}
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
            <h5>RR DATA</h5>
          </div>
          <div class="widget-content">
		    <form action="#" method="get" class="form-horizontal">
				<div class="control-group">
				  <label class="control-label">RR NUMBER</label>
				  <div class="controls">
					<input type="text" class="span11" id="rrnum" name="rrnum"/>
				  </div>
				</div>
				<div class="control-group">
				  <label class="control-label">DATE RECEIVED</label>
				  <div class="controls">
					<input type="date" class="span11" id="rrdate" name="rrdate"/>
				  </div>
				</div>
				<div class="control-group">
				  <label class="control-label">REMARKS</label>
				  <div class="controls">
					<input type="text" class="span11" id="rremarks" name="rremarks"/>
				  </div>
				</div>
				<div class="form-actions">
				  <button type="button" id="btn_save" class="btn btn-success span12">Save</button>
				</div>
			</form>	
		  </div>
        </div>
		<div class="widget-box"> 
			<div class="widget-title"> <span class="icon"> <i class="icon-track"></i> </span>
				<h5>TRANSACTION LIST</h5>
			</div>
			<div class="widget-content" style="overflow-x:auto;">
				<table id="mytable" class="table table-bordered table-striped" >
					<thead>
						<tr>
							<th>RR NUMBER</th> 	
							<th>TRANSACTION DATE</th>
							<th>QTY</th>
							<th>ACTION</th>
						</tr>
					</thead>
					<tbody id="tlist">
					<tbody>
				</table>		
			</div>
		</div>
      </div>
    </div>
  

     


      
 </div>
</div>

 <!--End-breadcrumbs-->

   
<!--end-main-container-part-->

<!--Footer-part-->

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
	function viewPo(mo_number){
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
	function transaction(sonumber,itemnumber){
		$.ajax({
			type:'post',
			url:'process/merchandisng_po.php',
			data:{sonumber:sonumber,itemnumber:itemnumber,process:4},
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
				data:{rr:rr,sonumber:sonumber,itemnumber:itemnumber,process:5},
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
		var table =  	$('#mytable').dataTable({
							"bJQueryUI": true,
							"sPaginationType": "full_numbers",
							"sDom": '<""l>t<"F"fp>'
						});
		$('#btn_save').click(function(){
			var myCheckboxes = new Array();
			var rrnum = $('#rrnum').val();
			var rrdate = $('#rrdate').val();
			var rremarks = $('#rremarks').val();
			
			table.$("input:checked").each(function() {
				myCheckboxes.push({
					mo_number:$(this).val(),
					so_number:$(this).closest('tr').children().eq(1).html(),
					item_number:$(this).closest('tr').children().eq(4).html(),
					item_qty:$(this).closest('tr').children().eq(5).html(),
					qty_received:$(this).closest('tr').children().eq(10).html(),
					qty:$(this).closest('tr').children().eq(11).find('input').val()
					
				});
			});
				if(rrnum==''){
					alert('Please complete the form!');
				}else if(myCheckboxes.length<=0){
					alert('Please select item!');
				}else if(rrdate==''){
					alert('Please complete the form!');
				}else{
					var c = confirm('Confirm ?');
					if(c==true){
						$.ajax({
							type:'post',
							url:'process/merchandising.php',
							data:{myCheckboxes:myCheckboxes,rrnum:rrnum,rrdate:rrdate,rremarks:rremarks,process:3},
							success:function(data){
								alert("Sucucessfully Updated");
								location.reload(true);
								/*alert("Successfully Updated!");
								location.reload(true);*/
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
