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
            <h5>FOR DELIVERY</h5>
          </div>
          <div class="widget-content">
			<form action="#" class="ordered_form">
					<div class="control-group">
					  <div class="controls">
					    <input type="date" name="d_date" id="d_date" class="tip-top span4 " data-original-title="Delivery Date">
						<input type="text" name="dr_num" id="dr_num" placeholder="DR number" class="tip-top span4 " data-original-title="Dr number">
					   </div>
					</div>	
					
					<div class="form-actions">
						  <input type="button" id="btn_delivered" name="btn_delivered" class="btn btn-info span3" value="DELIVERED">
					</div>
				</form>
		  </div>
        </div>
	  </div>
      
    </div> 
	 <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>FOR DELIVERY</h5>
          </div>
          <div class="widget-content">
			<table class="table table-bordered data-table">
                  <thead>
                    <tr>
					  <th></th>
                      <th>SO NUMBER</th>
                      <th>PROJECT NAME</th>
                      <th>CUSTOMER NAME</th>
					  <th>AMOUNT</th>
                      <th>PO NUMBER</th>
					  <th>DATE ORDERED</th>
					  <th>DATE RECEIVED</th>
                     </tr>
                  </thead>
                 <tbody>
					<?php
						$sql = "
								SELECT 
								  b.*,
								  c.`cust_name`,
								  p.`project_name`,
								  bi.amount,
								  bo.* 
								FROM
								  busduct_so b 
								  LEFT JOIN customer c 
									ON b.`cust_id` = c.`cust_id` 
								  LEFT JOIN project p 
									ON b.`project_id` = p.`project_id` 
								  LEFT JOIN 
									(SELECT 
									  bi.`busduct_soid`,
									  SUM(bi.`busduct_amount`) AS amount,
									  SUM(bi.`bonds_others`) AS others,
									  SUM(bi.`testing_and_commissioning`) AS tac 
									FROM
									  busduct_item bi 
									GROUP BY bi.`busduct_soid`) AS bi 
									ON b.`busduct_id` = bi.`busduct_soid` 
								  LEFT JOIN busduct_ordered bo 
									ON b.`busduct_id` = bo.`busduct_id` 
								WHERE b.`status` = 'received' 
								ORDER BY b.`busduct_sodate` ASC 
						";
						$query = $con->query($sql);
						if($query->num_rows>0){
							while($row = $query->fetch_assoc()){
						?>
								<tr id="tr_ordered<?php echo $row['busduct_id'];?>">
									<td><input type="checkbox" name="chk_o" id="chk_o" value="<?php echo $row['busduct_id'];?>" /></td>
									<td><?php echo $row['busduct_so']; ?></td>
									<td><?php echo $row['project_name']; ?></td>
									<td><?php echo $row['cust_name']; ?></td>
									<td><?php echo number_format($row['amount'],2); ?></td>
									<td><?php echo $row['po_number']; ?></td>
									<td style="background-color:yellow"><?php echo $row['date_ordered']; ?></td>
									<td style="background-color:yellow"><?php echo $row['date_received']; ?></td>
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
	$(document).ready(function(){
		$('#btn_delivered').click(function(){
			var d_date = $('#d_date').val();
			var dr_num = $('#dr_num').val();
			var myCheckboxes = new Array();
			$("#chk_o:checked").each(function() {
					myCheckboxes.push(($(this).val()));
			});
			  if(myCheckboxes.length<1){
				alert("Please select item!");
			  }else if(d_date==''){
				  alert("Please complete the form!");
			  }else if(dr_num==''){
				  alert("Please complete the form!");
			  }else{
				  var conf = confirm("Confirm?");
				  if(conf){
					$.ajax({
						type:'post',
						url:'process/busduct.php',
						data:{myCheckboxes:myCheckboxes,d_date:d_date,dr_num:dr_num,process:2},
						success:function(data){
							if(data.charAt(0)==1){
								 alert("Successfuly Delivered")
								 $("#chk_o:checked").each(function() {
										$(this).closest('tr').remove();
								  })
							}else{
								alert("Something went wrong, Please contact your administrator.");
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
