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

<!--Action boxes-->
  <div class="container-fluid">
  
<!--End-Action boxes-->    

<!--Chart-box-->    
    <div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
          <h5>LIST OF SALES INVOICE</h5>
        </div>
     <div class="row-fluid">
   	  <div class="widget-content" >
          <div class="row-fluid">
            <div class="span12">
				<table class="table table-bordered table-striped data-table">
                  <thead>
                    <tr>
					  <th>SO_NUMBER</th>
					  <th>CUSTOMER_NAME</th>
					  <th>PROJECT_NAME</th>
            <th>TOTAL_AMOUNT</th>
            <th>DOWNPAYMENT_DATE</th>
					  <th>DATE_UPDATE</th>
                      <th>UPDATED_BY</th>
					  <th>ACTION</th>
                    </tr>
                  </thead>
                 <tbody>
                 <?php	
                    $sql = "
						SELECT s.*,i.`dp_date`,i.`dp_date_input`,u.username,SUM(i.qty*i.unit_price) total_price
						FROM item i
						LEFT JOIN so_number s ON i.`so_number` = s.`so_number`
						LEFT JOIN USER u ON i.`dp_user` = u.user_id  
						WHERE i.`is_dp_received` = 'yes' AND i.`status` = 'pending'
						GROUP BY i.`so_number`
						";
						$result_select = mysqli_query($con,$sql);
						if(mysqli_num_rows($result_select)>0){
							while($row = mysqli_fetch_assoc($result_select)){
						?>
                        <tr>
                        		<td><?php echo $row['so_number']; ?></td>
								<td><?php echo $row['cust_name']; ?></td>
                                <td><?php echo $row['prject_name']; ?></td>
                                <td><?php echo number_format($row['total_price']); ?></td>
								<td><?php echo $row['dp_date']; ?></td>
								<td><?php echo $row['dp_date_input']; ?></td>
								<td><?php echo ucfirst($row['username']); ?></td>
								<td><a onclick="updateDp('<?php echo $row['so_number'] ?>')" class="btn btn-info icon icon-pencil"></a></td>
                              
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
    </div>
  </div>
 <!---modal-->  
	<div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
           </div>
          <div class="widget-content">
			  <div class="modal fade" id="mdlDp" role="dialog">
				<div class="modal-dialog modal-lg">
				  <div class="modal-content">
					<div class="modal-header">
					  <button type="button" class="close" data-dismiss="modal">&times;</button>
					  <h4 class="modal-title">Update Downpayment Date</h4>
					</div>
					<div class="modal-body">
						<div class="control-group">
						  <label class="control-label">SELECT DATE</label>
						  <div class="controls">
							<input type="hidden" id="mdl_sonumber">
							<input type="date" id="dp_date" class="datepicker span12">
						</div>
					</div>
					<div class="modal-footer">
					  <button type="button" id="updateDp" class="btn btn-primary">Update</button>
					  <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
					</div>
				  </div>
				</div>
			  </div>
			</div>
        </div>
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
	function updateDp(so_number){
		$('#mdlDp').modal();
		$('#mdl_sonumber').val(so_number)
		//alert(item_id)
	}
	$(document).ready(function(){
		$('#updateDp').click(function(){
			var dp_date = $('#dp_date').val();
			var mdl_sonumber = $('#mdl_sonumber').val();
			if(dp_date==''||dp_date==0){
				alert("Please select date of downpayment!");
			}else{
				var conf = confirm("Are you sure you wan to update so number "+mdl_sonumber+" ?");
				if(conf){
					$.ajax({
						type:'POST',
						url:'process/update_dp.php',
						data:{dp_date:dp_date,mdl_sonumber:mdl_sonumber},
						success:function(data){
							if(data.charAt(0)==1){
								alert("Successfully Updated");
							}
							location.reload(true);
						},beforeSend:function(){
							$('#updateDp').attr('disabled','disabled');
							$('#updateDp').html("Updating...")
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
