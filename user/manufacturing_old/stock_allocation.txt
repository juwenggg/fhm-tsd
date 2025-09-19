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
            <h5>MERCHANDISING LIST</h5>
          </div>
          <div class="widget-content" style="overflow-x:auto;">
			<table id="mytable" class="table table-bordered">
                  <thead>
                    <tr>
					  <th></th>
                      <th>SO NUMBER</th>
                      <th>CUSTOMER NAME</th>
                      <th>PROJECT NAME</th>
                      <th>ITEM NUMBER</th>
					  <th>PANEL DESC</th>
					  <th>PRODUCT LINE</th>
                      <th style="background-color:#2ecc71;color:white">MIS NUMBER</th>
					  <th style="background-color:#2ecc71;color:white">MIS QTY</th>
					  <th>RELEASE QTY </th>
					  <th style="background-color:#16a085;color:white">QTY RELEASED</th>
					  <th style="background-color:#16a085;color:white">TRANSACTION</th>
					 </tr>
                  </thead>
                 <tbody id="results">
					<?php
						$sql = "
								SELECT 
								  mm.`so_number`,
								  mm.`item_number`,
								  GROUP_CONCAT(mm.`mis_number`) AS mis_number,
								  s.`cust_name`,
								  s.`prject_name`,
								  i.`prod_line`,
								  i.`panel_desc`,
								  i.`qty`,
								  IFNULL(SUM(CASE WHEN mm.`assigned_to` = 'mfg' THEN mm.`qty` ELSE 0 END), 0) AS mis_qty,
								  IFNULL(mr.qty_released,0) AS qty_released 
								FROM
								  merchandising_mis mm 
								  LEFT JOIN so_number s 
									ON mm.`so_number` = s.`so_number` 
								  LEFT JOIN item i 
									ON mm.`item_number` = i.`item_number` 
									AND mm.`so_number` = i.`so_number` 
								  LEFT JOIN (
									SELECT 
									  mr.`so_number`,
									  mr.`item_number`,
									  
									  IFNULL(SUM(mr.`qty_released`), 0) AS qty_released 
									FROM
									  merchandising_released mr 
									GROUP BY mr.`so_number`,
									  mr.`item_number` 
								  )mr 
								  ON 
								  mm.`item_number` = mr.item_number AND mm.`so_number` = mr.so_number  
								WHERE s.`status` = 'pending' 
								  AND i.`status` = 'pending' 
								  AND mm.`assigned_to` = 'mfg' 
								GROUP BY mm.`so_number`,
								  mm.`item_number` 
								
							   ";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						if($count!=0){	
							while($row = mysqli_fetch_assoc($query)){
								if($row['mis_qty']!=$row['qty_released']){
			?>
									<tr>
										  <td><input type="checkbox"> </td>
										  <td><?php echo $row['so_number'] ?></td>
										  <td><?php echo $row['cust_name'] ?></td>
										  <td><?php echo $row['prject_name'] ?></td>
										  <td><?php echo $row['item_number'] ?></td>
										  <td><?php echo $row['panel_desc'] ?></td>
										  <td><?php echo $row['prod_line'] ?></td>
										  <td style="background-color:#2ecc71;color:white"><?php echo $row['mis_number']; ?></td>
										  <td style="background-color:#2ecc71;color:white"><?php echo $row['mis_qty']; ?></td>
										  <td><input type="number" id="" class="span12" /></td>
										  <td><?php echo $row['qty_released']; ?></td>
										  <td><a onClick="transaction('<?php echo $row['so_number'] ?>','<?php echo $row['item_number'] ?>')" class="btn btn-success icon-cogs"></a></td>
									</tr>			
			<?php
								}			
							}
						}
						?>
                 </tbody>
            </table>
		  </div>
        </div>
      </div>
      <div class="span4">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>RELEASING</h5>
          </div>
          <div class="widget-content">
		    <form action="#" method="get" class="form-horizontal">
				<div class="control-group">
				  <label class="control-label">Date Released</label>
				  <div class="controls">
					<input type="date" class="span11" id="date_r" />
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
				<table class="table table-bordered table-striped" >
					<thead>
						<tr>
							<th>MIS QTY</th>
							<th>MIS DATE</th>
							<th></th>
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
	function transaction(sonumber,itemnumber){
		$.ajax({
			type:'post',
			url:'process/merchandising.php',
			data:{sonumber:sonumber,itemnumber:itemnumber,process:6},
			success:function(data){
				$('#tlist').html(data);
			},
			beforeSend:function(){
				$('#tlist').html("Loading...");
			}
		})
	}
	function deleteT(id){
		var conf = confirm("Are you sure you want to delete this?");
		if(conf){
			$.ajax({
				type:'post',
				url:'process/merchandising.php',
				data:{id:id,process:7},
				success:function(data){
					alert("Successfully Deleted");
					location.reload(true);
				}
			
			})
		}
	}
	$(document).ready(function(){
		var table =  $('#mytable').dataTable({
							"bJQueryUI": true,
							"sPaginationType": "full_numbers",
							"sDom": '<""l>t<"F"fp>'
						});
		$('#btn_save').click(function(){
			var myCheckboxes = new Array();
			var date_r = $('#date_r').val();
			table.$("input:checked").each(function() {
				myCheckboxes.push({
					so_number:$(this).closest('tr').children().eq(1).html(),
					item_num:$(this).closest('tr').children().eq(4).html(),
					mis_qty:$(this).closest('tr').children().eq(8).html(),
					input_qty:$(this).closest('tr').children().eq(9).find('input').val()
				});
			});
				if(date_r==''){
					alert('Please complete the form!');
				}else if(myCheckboxes.length<=0){
					alert('Please select item!');
				}else{
					var c = confirm('Confirm ?');
					if(c==true){
						$.ajax({
							type:'post',
							url:'process/merchandising.php',
							data:{myCheckboxes:myCheckboxes,date_r:date_r,process:5},
							cache: false,
							success:function(data){
								alert("Successfully Updated!");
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
