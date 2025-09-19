<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="tsdhead"){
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
                      <th>PANEL DESCRIPTION</th>
                      <th>PRODUCT LINE</th>
					  <th>QTY</th>
					  <th>UNIT PRICE</th>
					  <th>TOTAL PRICE</th>
					  <th style="background-color:#2ecc71;color:white">ON HAND</th>
					  <th >ASSIGN</th>
					  <th style="background-color:#e74c3c;color:white">ASSIGNED</th>
					  <th >LIST</th>
                     </tr>
                  </thead>
                 <tbody id="results">
					<?php
						$i = 0;
						$total = 0;
						$sql = "
								SELECT 
								  mrr.`so_number`,
								  s.`cust_name`,
								  s.`prject_name`,
								  mrr.`item_number`,
								  i.`panel_desc`,
								  i.`prod_line`,
								  i.`unit_price`,
								  i.qty,
								  IFNULL(SUM(mrr.`qty`), 0) AS onhand ,
								  IFNULL(ma.`qty_assigned`, 0) AS qty_assigned
								FROM
								  merchandising_rr mrr 
								  LEFT JOIN so_number s 
									ON mrr.`so_number` = s.`so_number` 
								  LEFT JOIN item i 
									ON mrr.`item_number` = i.`item_number` 
									AND mrr.`so_number` = i.`so_number` 
								  LEFT JOIN mo_number m 
									ON mrr.`so_number` = m.`so_number` 
									AND mrr.`item_number` = m.`item_number` 
								  LEFT JOIN 
									(SELECT 
									  ma.`so_number`,
									  ma.`item_number`,
									  IFNULL(SUM(ma.`qty`), 0) AS qty_assigned 
									FROM
									  merchandising_assigned ma 
									GROUP BY ma.`so_number`,
									  ma.`item_number`) ma
									  ON mrr.`so_number` = ma.so_number AND mrr.`item_number` = ma.item_number
								WHERE s.`status` = 'pending' 
								  AND i.`status` = 'pending' 
								GROUP BY mrr.`so_number`,
								  mrr.`item_number` 
																
							   ";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						if($count!=0){	
							while($row = mysqli_fetch_assoc($query)){
								if($row['onhand']!=$row['qty_assigned']){
								
			?>
								<tr>
									<td><input type="checkbox"> </td>
									<td><?php echo $row['so_number'] ?></td>
									<td><?php echo $row['prject_name'] ?></td>
									<td><?php echo $row['cust_name'] ?></td>
									<td><?php echo $row['item_number'] ?></td>
									<td><?php echo $row['panel_desc'] ?></td>
									<td><?php echo $row['prod_line'] ?></td>
									<td><?php echo $row['qty'] ?></td>
									<td><?php echo number_format($row['unit_price'],2); ?></td>
									<td><?php echo number_format($row['qty']*$row['unit_price'],2); ?></td>
									<td style="background-color:#2ecc71;color:white"><?php echo $row['onhand']; ?></td>
									<td><input type="number" id="" class="span12" /></td>	
									<td style="background-color:#e74c3c;color:white"><?php echo $row['qty_assigned'] ?></td>	
									<td>
										<a onClick="transaction('<?php echo $row['so_number'] ?>','<?php echo $row['item_number'] ?>')" class="btn btn-success icon-cogs"></a>
									</td>	
								</tr>			
			<?php			
								$total+=$row['qty']*$row['unit_price'];
								$i++;
								}
							}
						}
						?>
                 </tbody>
            </table>
		  </div>
        </div>
		<div class="widget-box">
          <div class="widget-title"> <span class="icon"><i class="icon-ok"></i></span>
            <h5>Completion</h5>
          </div>
          <div class="widget-content" style="height:300px;overflow-y:scroll">
            <ul class="unstyled chartlist">
             </ul>
          </div>
        </div>
      </div>
      <div class="span4">
		<div class="widget-box widget-plain">
		 <div class="span12">
              <ul class="site-stats">
                <li class="bg_lg"><i class="icon-list"></i> <strong><?php echo $i; ?></strong> <small>Total Item</small></li>
                <li class="bg_ls"><i class="icon-money"></i> <strong><?php echo number_format($total,2) ?></strong> <small>Total Cost </small></li>
              </ul>
            </div>
		</div>
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>ASSIGNING</h5>
          </div>
          <div class="widget-content">
		    <form action="#" method="get" class="form-horizontal">
				<div class="control-group">
				  <label class="control-label">DEPARTMENT</label>
				  <div class="controls">
					<select id="dept">
						<option value="">SELECT DEPARTMENT</option>
						<option value="mfg">MANUFACTURING</option>
						<option value="dly">DELIVERY</option>
					</select>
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
							<th>TRANSACTION DATE</th>
							
							<th>QTY</th>
							<th>DEPARTMENT</th>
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
	charts();
	function transaction(sonumber,itemnumber){
		$.ajax({
			type:'post',
			url:'process/merchandising.php',
			data:{sonumber:sonumber,itemnumber:itemnumber,process:2},
			success:function(data){
					$('#tlist').html(data);
					
			},
			beforeSend:function(){
				$('#tlist').html("Loading...");
			}
					
		})
	}
	function charts(){
		$.ajax({
			type:'post',
			url:'process/merchandising.php',
			data:{process:4},
			success:function(data){
					$('.chartlist').html(data);
					
			},
			beforeSend:function(){
				$('.chartlist').html("Loading...");
			}
					
		})
	}
	function deleteT(id){
		var conf = confirm("Are you sure you want to delete this?");
		if(conf){
			$.ajax({
				type:'post',
				url:'process/merchandising.php',
				data:{id:id,process:3},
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
			var dept = $('#dept').val();
			table.$("input:checked").each(function() {
				myCheckboxes.push({
					so_number:$(this).closest('tr').children().eq(1).html(),
					item_num:$(this).closest('tr').children().eq(4).html(),
					qty:$(this).closest('tr').children().eq(7).html(),
					qty_input:$(this).closest('tr').children().eq(11).find('input').val()
				});
			});
				if(dept==''){
					alert('Please select department!');
				}else if(myCheckboxes.length<=0){
					alert('Please select item!');
				}else{
					var c = confirm('Confirm ?');
					if(c==true){
						$.ajax({
							type:'post',
							url:'process/merchandising.php',
							data:{myCheckboxes:myCheckboxes,dept:dept,process:1},
							cache: false,
							success:function(data){
								alert("Successfully Updated!");
								location.reload(true);
								$('#btn_save').removeAttr('disabled');
								$('#btn_save').html('Save');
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
