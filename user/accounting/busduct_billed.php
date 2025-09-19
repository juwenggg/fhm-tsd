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
}
.amount{
	background-color:#87d37c;
	
}
.so{
	background-color:#C5EFF7;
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

<!--Action boxes-->
  <div class="container-fluid">
  


    <div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
          <h5>FULLY PAID BUSDUCT</h5>
        </div>
		 <div class="row-fluid">
		  <div class="widget-content" >
			  <div class="row-fluid">
				<div class="span12">
					<table class="table table-bordered data-table">
					  <thead>
						<tr>
						  
						  <th style="background-color:#C5EFF7">SO NUMBER</th>
						  <th style="background-color:#C5EFF7">PROJECT NAME</th>
						  <th style="background-color:#C5EFF7">CUSTOMER NAME</th>
						  <th style="background-color:#C5EFF7">BUSDUCT AMOUNT</th>
						  <th>AMOUNT</th>
						  <th>TESTING AND COMMISSIONING</th>
						  <th>BONDS/OTHERS</th>
						  <th style="background-color:#2ecc71;color:white">AMOUNT PAID</th>
						  <th style="background-color:#2ecc71;color:white">ACTION</th>
						</tr>
					  </thead>
					 <tbody>
						<?PHP
							$sql = "
									SELECT 
									  b.*,
									  c.`cust_name`,
									  p.`project_name`,
									  bi.amount,
									  bi.tac,
									  bi.bonds,
									  bd.total_billed 
									FROM
									  busduct_so b 
									  LEFT JOIN customer c 
										ON b.`cust_id` = c.`cust_id` 
									  LEFT JOIN project p 
										ON b.`project_id` = p.`project_id` 
									  LEFT JOIN 
										(SELECT 
										  bi.`busduct_soid`,
										  SUM(IFNULL(bi.`busduct_amount`, 0)) AS amount,
										  SUM(
											IFNULL(bi.testing_and_commissioning, 0)
										  ) AS tac,
										  SUM(IFNULL(bonds_others, 0)) AS bonds 
										FROM
										  busduct_item bi 
										GROUP BY bi.`busduct_soid`) AS bi 
										ON b.`busduct_id` = bi.`busduct_soid` 
									  LEFT JOIN 
										(select 
										  bb.`busduct_id`,
										  (
											IFNULL(SUM(bb.`busduct_amount`), 0) + IFNULL(
											  SUM(bb.`testing_and_commissioning`),
											  0
											) + IFNULL(SUM(bb.`bonds`), 0)
										  ) as total_billed 
										from
										  busduct_billed bb 
										GROUP BY bb.`busduct_id`) bd
										ON
										b.`busduct_id` = bd.busduct_id
									where b.`status` = 'billed' 		
																";
						$query = $con->query($sql);
						if($query->num_rows>0){
							$i=0;
							while($row = $query->fetch_assoc()){
								$total = $row['amount']+$row['tac']+$row['bonds'];
						?>	
							<tr id="fb<?php echo $i; ?>">
								<td class="so"><?php echo $row['busduct_so'] ?></td>
								<td class="so"><?php echo $row['project_name'] ?></td>
								<td class="so"><?php echo $row['cust_name'] ?></td>
								<td class="so"><?php echo number_format($total,2) ?></td>
								<td><?php echo number_format($row['amount'],2); ?></td>
								<td><?php echo number_format($row['tac'],2); ?></td>
								<td><?php echo number_format($row['bonds'],2); ?></td>
								<td class="amount"><?php echo number_format($row['total_billed'],2) ?></td>
								<td class="amount">
									<button onclick="moveToBilling('<?php echo $row['busduct_id'];?>','<?php echo $i; ?>')" class="btn btn-danger icon icon icon-trash"></button>
									<button onclick="viewTransaction('<?php echo $row['busduct_id']; ?>')" class="btn btn-info icon icon icon-eye-open"></button>
								</td>
							</tr>
						<?php
								$i++;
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
	<div class="row-fluid">
		<div class="widget-box">
			<div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
			  <h5>TRAMSACTION LIST</h5>
			</div>
			<div class="row-fluid">
				<div class="widget-content" >
					<div class="row-fluid">
						<div class="span12" id="tr_list"> 
						   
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

	function moveToBilling(bid,i){
		var conf = confirm("Warning, all data in the billing will be remove in this sales order, are you sure on this?");
		if(conf){
			//
			 $.ajax({
				type:'post',
				url:'process/busduct.php',
				data:{bid:bid,process:3},
				success:function(data){
					if(data==1){
						alert("Successfully Updated!");
						$('#fb'+i).hide();
					}else{
						alert("Something went wrong, Please contact your administrator.");
					}
				} 
			})
		}
		
	}
	function viewTransaction(bid){
		$("html, body").animate({
				scrollTop: $('#tr_list').offset().top 
			}, 2000);
		$('#tr_list').load('busduct_transaction.php?busduct_id='+bid+'&&process=5');
		
	}
	function deleteAmount(bid,busductid){
		//alert(bid);
		var conf = confirm("Are you sure you want to delete this?");
		if(conf){
			//$('#trans'+bid).hide();
			$.ajax({
				type:'post',
				url:'process/busduct.php',
				data:{bid:bid,busductid:busductid,process:14},
				success:function(data){
					if(data==1){
						alert('Successfully Deleted!');
						location.reload(true);
					}						
					
							
				} 
			})
		}
	}	
</script>
<?php

}else{
	  header("location:../index.php");
  }
?>

</body>
</html>
