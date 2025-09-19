<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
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
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>DELIVERED BUSDUCT</h5>
          </div>
          <div class="widget-content">
			<table class="table table-bordered data-table">
                  <thead>
                    <tr>
					  <th>SO NUMBER</th>
                      <th>PROJECT NAME</th>
                      <th>CUSTOMER NAME</th>
					  <th>AMOUNT</th>
                      <th>PO NUMBER</th>
					  <th>DATE ORDERED</th>
					  <th>DATE RECEIVED</th>
					  <th>DR NUMBER</th>
					  <th>DATE DELIVERED</th>
					  <th>ACTION</th>
                     </tr>
                  </thead>
                 <tbody>
					<?php
						$sql = "
							SELECT 
							  bo.*,
							  b.*,
							  p.`project_name`,
							  c.`cust_name`,
							  bi.amount,
							  bdo.* 
							FROM
							  busduct_delivered bo 
							  LEFT JOIN busduct_so b 
								ON bo.`busduct_so`= b.`busduct_id` 
							  LEFT JOIN project p 
								ON b.`project_id` = p.`project_id` 
							  LEFT JOIN customer c 
								ON b.`cust_id` = c.`cust_id` 
							  LEFT JOIN 
								(SELECT 
								  bi.`busduct_soid`,
								  SUM(bi.`busduct_amount`) AS amount 
								FROM
								  busduct_item bi 
								GROUP BY bi.`busduct_soid`) AS bi 
								ON b.`busduct_id` = bi.busduct_soid 
							  LEFT JOIN busduct_ordered bdo
							   ON 
							   b.`busduct_id` = bdo.`busduct_id`  
 
     
															 
						";
						$query = $con->query($sql);
						if($query->num_rows>0){
							while($row = $query->fetch_assoc()){
						?>
								<tr id="tr_dlvrd<?php echo $row['busduct_id'];?>">
									<td><?php echo $row['busduct_so']; ?></td>
									<td><?php echo $row['project_name']; ?></td>
									<td><?php echo $row['cust_name']; ?></td>
									<td><?php echo number_format($row['amount'],2); ?></td>
									<td><?php echo $row['po_number']; ?></td>
									<td><?php echo $row['date_ordered']; ?></td>
									<td><?php echo $row['date_received']; ?></td>
									<td><?php echo $row['dr_number']; ?></td>
									<td><?php echo $row['date_delivered']; ?></td>
									<td><?php if($row['status']=="delivered"){ ?><button onclick="moveToReceiving('<?php echo $row['busduct_id'];?>')" class="btn btn-success icon icon icon-undo"></button>
										<button onclick="updateDelivered('<?php echo $row['busduct_so']; ?>','<?php echo $row['busduct_id'];?>','<?php echo $row['date_received']; ?>','<?php echo $row['dr_number']; ?>')" class="btn btn-info icon icon icon-pencil"></button>
										<?php } ?></td>
								</tr>
					<?php	
							}
						}
					
					?>
                 </tbody>
            </table>
			
		  </div>
        </div>
	  </div>
    </div>
		  <div id="modal_received" class="modal hide">
			<div class="modal-header">
                <button data-dismiss="modal" class="close" type="button">×</button>
                <h3>UPDATE DELIVERED</h3>
              </div>
              <div class="modal-body">
					<form action="#" class="form_updatedelivered">
					<div class="control-group">
					  <label class="control-label">SO NUMBER</label>
					  <div class="controls">
						<input type="hidden" name="b_id"  id="b_id"  />
						<input type="text" name="b_so"  id="b_so" readonly/>
					  </div>
					</div>
					<div class="control-group">
					  <label class="control-label">DR NUMBER</label>
					  <div class="controls">
						<input type="text" name="dr_num" id="dr_num" />
					  </div>
					</div>
					<div class="control-group">
					  <label class="control-label">DATE DELIVERED</label>
					  <div class="controls">
						<input type="date" name="b_dd" id="b_dd" />
					  </div>
					</div>
					
					<div class="form-actions">
					  <button type="button" id="btn_updatedelivered" class="btn btn-success">UPDATE</button>
					</div>
				  </form>
              </div>
			</div>	

     


      
 </div>
		  
</div>

 <!--End-breadcrumbs-->
<hr/>
   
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
	function moveToReceiving(bid){
		var conf = confirm("Are you sure you want to move to for receive?");
		if(conf){
			
			$.ajax({
				type:'post',
				url:'process/busduct.php',
				data:{bid:bid,process:4},
				success:function(data){
					if(data==1){
						alert("Successgfully Updated");
						$('#tr_dlvrd'+bid).hide();
					}
				}
			})
			
		}
	}
	function updateDelivered(b_so,bid,d_delivered,drnum){
		$('#b_id').val(bid);
		$('#b_so').val(b_so);
		$('#b_dd').val(d_delivered);
		$('#dr_num').val(drnum)
		$('#b_so').attr('readonly','readonly');
		$('#modal_received').modal();
		
	}
	$(document).ready(function(){
		$('#btn_updatedelivered').click(function(){
			var isnull = false;
			$('.form_updatedelivered input').each(function(){
				if($(this).val()==''){
					isnull = true;
				}
			})
				
			if(isnull){
				alert("Please complete the form!");
			}else{
				var conf = confirm("Are you sure you want to update this?");
				if(conf){
					$.ajax({
						type:'post',
						url:'process/busduct.php',
						data:$('.form_updatedelivered').serialize()+'&process=' +3,
						success:function(data){
							if(data==1){
								alert("Successgfully Updated");
								$('#tr_dlvrd'+$('#b_id').val()).children().eq(7).html($('#dr_num').val());
								$('#tr_dlvrd'+$('#b_id').val()).children().eq(8).html($('#b_dd').val());
								$('#modal_received').modal('toggle');
							}else{
								alert(data)
							}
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
