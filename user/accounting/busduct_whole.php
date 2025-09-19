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
  
<!--End-Action boxes-->    
	<div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
          <h5>FOR BILLING</h5>
        </div>
		 <div class="row-fluid">
		  <div class="widget-content" >
			  <div class="row-fluid">
				<div class="span12">
				   <form action="#" class="billing_form">
					<div class="control-group">
					  <div class="controls">
					    <input type="date" name="date_billed" id="date_billed" placeholder="Date Receive" class="tip-top span4 " data-original-title="Date Billed">
						<input type="text" name="fsar_num" id="fsar_num" placeholder="FSAR NUMBER" class="tip-top span4 " data-original-title="FSAR NUMBER">
						<input type="text" name="invoice_num" id="invoice_num" placeholder="INVOICE NUMBER" class="tip-top span4 " data-original-title="INVOICE NUMBER">
						<input type="text" name="b_amount" id="b_amount" placeholder="AMOUNT" class="tip-top span4 " data-original-title="INVOICE NUMBER">
					  </div>
					</div>	
					
					<div class="form-actions">
						  <input type="button" id="btn_billed" name="btn_billed" class="btn btn-info span3" value="BILLED">
					</div>
				</form>
				</div>
		  
						 
			   </div>
			</div>
		  </div>
    </div>

   </div>
   

    <div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
          <h5>BUSDUCT LIST</h5>
        </div>
		 <div class="row-fluid">
		  <div class="widget-content" >
			  <div class="row-fluid">
				<div class="span12">
					<table class="table table-bordered data-table">
					  <thead>
						<tr>
						  <th></th>
						  <th style="background-color:#C5EFF7">SO NUMBER</th>
						  <th style="background-color:#C5EFF7">PROJECT NAME</th>
						  <th style="background-color:#C5EFF7">CUSTOMER NAME</th>
						  <th style="background-color:#C5EFF7">TOTAL AMOUNT</th>
						  <th>BUSDUCT AMOUNT</th>
						  <th>TESTING AND COMMISIONING</th>
						  <th>BONDS / OTHERS</th>
						  <th>SO DATE</th>
						  <th>DATE DELIVERED</th>
						  <th style="background-color:#87d37c;">AMOUNT PAID</th>
						  <th style="background-color:#87d37c;">%</th>
						  <th style="background-color:#87d37c;">VIEW</th>
						</tr>
					  </thead>
					 <tbody>
						<?PHP
							$sql = "SELECT 
									  b.*,
									  c.`cust_name`,
									  p.`project_name`,
									  bi.amount,
									  bi.tac,
									  bi.bonds,
									  bd.`date_delivered`,
									  ba.busduct_amount,
									  ba.busduct_tac,
									  ba.busduct_bonds 
									FROM
									  busduct_so b 
									  LEFT JOIN customer c 
										ON b.`cust_id` = c.`cust_id` 
									  LEFT JOIN project p 
										ON b.`project_id` = p.`project_id` 
									  LEFT JOIN 
										(SELECT 
										  bb.`busduct_id`,
										  (
											IFNULL(SUM(bb.`busduct_amount`), 0) + IFNULL(
											  SUM(bb.`testing_and_commissioning`),
											  0
											) + IFNULL(SUM(bb.`bonds`), 0)
										  ) AS total_billed,
										  IFNULL(SUM(bb.`busduct_amount`), 0) AS busduct_amount,
										  IFNULL(
											SUM(bb.`testing_and_commissioning`),
											0
										  ) busduct_tac,
										  IFNULL(SUM(bb.`bonds`), 0) AS busduct_bonds 
										FROM
										  busduct_billed bb 
										GROUP BY bb.`busduct_id`) AS ba 
										ON B.`busduct_id` = ba.busduct_id 
									  LEFT JOIN 
										(SELECT 
										  bi.`busduct_soid`,
										  SUM(bi.`busduct_amount`) AS amount,
										  SUM(bi.testing_and_commissioning) AS tac,
										  SUM(bonds_others) AS bonds 
										FROM
										  busduct_item bi 
										GROUP BY bi.`busduct_soid`) AS bi 
										ON b.`busduct_id` = bi.`busduct_soid` 
									  LEFT JOIN busduct_delivered bd 
										ON b.`busduct_id` = bd.`busduct_so` 
									WHERE b.`status` = 'delivered' 
									ORDER BY b.`busduct_sodate` ASC  

							";
						$query = $con->query($sql);
						if($query->num_rows>0){
							while($row = $query->fetch_assoc()){
								$total_amount = $row['amount']+$row['tac']+$row['bonds'];
								$amount_paid = $row['busduct_amount']+$row['busduct_bonds']+$row['busduct_tac'];
								$perc =  ($amount_paid<=0?0.00:$amount_paid/$total_amount);
						?>	
							<tr id="fb<?php echo $row['busduct_id']; ?>">
								<td>
									<div class="controls">
										<label>
										  <input type="radio" name="radio_items" id="radio_items" value="<?php echo $row['busduct_id']; ?>" />
										 </label>
									</div>
								</td>
								<td class="so"><?php echo $row['busduct_so'] ?></td>
								<td class="so"><?php echo $row['project_name'] ?></td>
								<td class="so"><?php echo $row['cust_name'] ?></td>
								<td class="so"><?php echo number_format($total_amount,2); ?></td>
								<td><?php echo number_format($row['amount'],2) ?></td>
								<td><?php echo number_format($row['tac'],2) ?></td>
								<td><?php echo number_format($row['bonds'],2)?></td>
								<td><?php echo $row['busduct_sodate'] ?></td>
								<td><?php echo $row['date_delivered'] ?></td>
								<td class="amount"><?php echo number_format($amount_paid,2); ?></td>
								<td class="amount"><?php echo number_format($perc*100,5)."%" ?></td>
								<td class="amount"><?php if($amount_paid>0){ ?><button onclick="viewTransaction('<?php echo $row['busduct_id']; ?>')" class="btn"><span class="icon icon-eye-open"></span><?php } ?></button></td>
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
  <div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
          <h5>TRANSACTION LIST</h5>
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
	function viewTransaction(bid){
		  $("html, body").animate({
				scrollTop: $('#tr_list').offset().top 
			}, 2000);
		$('#tr_list').load('busduct_transaction.php?busduct_id='+bid+'&&process=1');
		
	}
    function deleteT(bid,inv,i){
		
		var conf = confirm("Are you sure you want to delete this transaction?");
		if(conf){
			//$('#trans'+i).closest('tr').hide();
			$.ajax({
				type:'post',
				url:'process/busduct.php',
				data:{bid:bid,inv:inv,process:12},
				success:function(data){
					alert("Successfully Deleted");
					//$('#tr_list').load('busduct_transaction.php?busduct_id='+bid);
					//$('#trans'+i).closest('tr').hide();	
					location.reload(true);
				} 
			})
		}
	}		
	$(document).ready(function(){
		$('#btn_billed').click(function(){
			var isnull = false;
			var date_billed = $('#date_billed').val();
			var fsar_num = $('#fsar_num').val();
			var invoice_num = $('#invoice_num').val();
			var amt = $('#b_amount').val();
			var item = $('input[name=radio_items]:checked').val();
			if(item){
				var bamount = $('#fb'+item).children().eq(4).html().replace(',','');
				var curramount = $('#fb'+item).children().eq(10).html().replace(',','');
				var a_input = +curramount + +amt;
			}$('.billing_form input').each(function(){
				if($(this).val()==''){
					isnull = true;
				}
			})
			if(isnull){
				alert("Please complete the form!");
			}else if(!$('input[name=radio_items]:checked').is(':checked')){
				alert("Please select item!");
			}else if(a_input>bamount){
				alert("Amount was too large!");
			}else{
				var conf = confirm("Confirm?");
				  if(conf){
					 
					  $.ajax({
						type:'post',
						url:'process/busduct.php',
						data:{item:item,amt:amt,date_billed:date_billed,fsar_num:fsar_num,invoice_num:invoice_num,process:11},
						success:function(data){
							switch(data){
								case '3':
									alert("Invalid Input");
								break;
								case '2':
									alert("Amount was too larges");
								break;
								default:
									alert("Successfully Updated");
									$('#fb'+item).children().eq(10).html(a_input.toFixed(2));
									 if(bamount == $('#fb'+item).children().eq(10).html()){
										  $('#fb'+item).closest('tr').hide();
									  }
									 
								break;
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
