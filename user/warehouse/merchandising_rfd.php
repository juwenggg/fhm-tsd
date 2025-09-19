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
            <h5>MERCHANDISING RFD</h5>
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
                      <th style="background-color:#2ecc71;color:white">QTY TESTED</th>
					  <th>RFD QTY </th>
					  <th style="background-color:#16a085;color:white">TRANSACTION</th>
					  <th style="background-color:#16a085;color:white">QTY RELEASED</th>
					 </tr>
                  </thead>
                 <tbody id="results">
					<?php
						$sql = "
								SELECT 
								  mf.`so_number`,
								  mf.`item_number`,
								  s.`cust_name`,
								  s.`prject_name`,
								  IFNULL(SUM(CASE WHEN mf.status = 'good' THEN mf.qty ELSE 0 END),0) AS qa_qty,
								  i.`prod_line`,
								  i.`panel_desc`,
								  i.`qty`,
								  IFNULL(mr.rfd_qty,0) AS rfd_qty 
								FROM
								  merchandising_qatested mf 
								  LEFT JOIN so_number s 
									ON mf.`so_number` = s.`so_number` 
								  LEFT JOIN item i 
									ON mf.`item_number` = i.`item_number` 
									AND mf.`so_number` = i.`so_number` 
								  LEFT JOIN 
									(SELECT 
									  mr.`so_number`,
									  mr.`item_number`,
									  IFNULL(SUM(mr.`qty`), 0) AS rfd_qty 
									FROM
									  merchandising_rfd mr 
									GROUP BY mr.`item_number`,
									  mr.`so_number`) mr
									 ON 
									 mf.`so_number` = mr.so_number AND mf.`item_number`  = mr.item_number
								WHERE s.`status` = 'pending' 
								  AND i.`status` = 'pending' 
								  AND mf.`status` = 'good' 
								GROUP BY mf.`item_number`,
								  mf.`so_number`  
								
							   ";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						if($count!=0){	
							while($row = mysqli_fetch_assoc($query)){
								if($row['qa_qty']!=$row['rfd_qty']){
			?>
									<tr>
										  <td><input type="checkbox"> </td>
										  <td><?php echo $row['so_number'] ?></td>
										  <td><?php echo $row['cust_name'] ?></td>
										  <td><?php echo $row['prject_name'] ?></td>
										  <td><?php echo $row['item_number'] ?></td>
										  <td><?php echo $row['panel_desc'] ?></td>
										  <td><?php echo $row['prod_line'] ?></td>
										  <td style="background-color:#2ecc71;color:white"><?php echo $row['qa_qty']; ?></td>
										  <td><input type="number" id="" class="span12" /></td>
										  <td style="background-color:#16a085;color:white"><a onClick="transaction('<?php echo $row['so_number'] ?>','<?php echo $row['item_number'] ?>')" class="btn btn-success icon-cogs"></a></td>
										  <td style="background-color:#16a085;color:white"><?php echo $row['rfd_qty']; ?></td>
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
					<input type="date" class="span12" id="date_r" />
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
							<th>SO NUMBER</th>
							<th>ITEM NUMBER</th>
							<th>QTY</th>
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
			data:{sonumber:sonumber,itemnumber:itemnumber,process:12},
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
				data:{id:id,process:13},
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
					qty_tested:$(this).closest('tr').children().eq(7).html(),
					input_qty:$(this).closest('tr').children().eq(8).find('input').val()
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
							data:{myCheckboxes:myCheckboxes,date_r:date_r,process:11},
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
