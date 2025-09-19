<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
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
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>DELETE ITEM ON DR</h5>
          </div>
          <div class="widget-content">
			<div class="controls controls-row">
              <label class="control-label">SELECT DR NUMBER</label>
              <div class="controls">
                <select id="dr_list" class="span6 m-wrap">
						<option value=''>Select Delivery Receipt</option>
				<?php 
				$sql= "Select dr.* from delivery_receipt dr 
						LEFT JOIN item i ON dr.`item_number` = i.`item_number` and dr.`so_number` = i.`so_number`
						WHERE dr.is_approved = 'no' and i.`item_type` = 'm' GROUP BY dr_number";
				$query = mysqli_query($con,$sql);
				while($row = mysqli_fetch_assoc($query)){
				?>	
                  <option value="<?php echo $row['dr_number'] ?>"><?php echo $row['dr_number'] ?></option>
				<?php
				}		
				?>		
                </select>
			  </div>
            </div>
			</br>		
           <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th></th>
                      <th>SO NUMBER</th>
					  <th>ITEM NUMBER</th>
					  <th>CUSTOMER NAME</th>
					  <th>PROJECT NAME</th>
					  <th>ITEM QUANTITY</th>
					  <th>UNIT PRICE</th>
					  <th>TOTAL PRICE</th>
					  <th>DR DATE</th>
                     </tr>
                  </thead>
                   <tbody id="dr_result">
				</tbody>
                 </table>
		   <div class="form-actions">
                <input type="button" id="delete_item"  value="DELETE ITEM" class="btn btn-danger">
           </div>
		  </div>
        </div>
      </div>
	</div>
	<div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-trash"></i> </span>
            <h5>DELETE DELIVERY RECEIPT</h5>
          </div>
          <div class="widget-content">
			<table class="table table-bordered table-striped data-table">
                  <thead>
                    <tr>
                      <th></th>
					  <th>DR NUMBER</th>
                      <th>SO NUMBER</th>
					  <th>ITEM NUMBER</th>
					  <th>ITEM QUANTITY</th>
					  <th>TOTAL PRICE</th>
					  <th>DR DATE</th>
                     </tr>
                  </thead>
                  <tbody>
				   <?php
						$sql_dr = "
							SELECT dr.`dr_number`,dr.`dr_date`,dr.`so_number`,s.`cust_name`,s.`prject_name`,GROUP_CONCAT(dr.`item_number`)AS item_num,SUM(dr.`dr_qty`) AS total_qty,SUM(dr.`dr_qty`*i.`unit_price`) AS total_price
							FROM delivery_receipt dr
							LEFT JOIN item i ON dr.`item_number` = i.`item_number` AND dr.`so_number` = i.`so_number` 
							LEFT JOIN so_number s ON dr.`so_number` = s.`so_number`
							WHERE is_approved = 'no' AND i.`item_type` = 'm' GROUP BY dr_number

						";
						$query_dr = mysqli_query($con,$sql_dr);
						while($row_dr = mysqli_fetch_assoc($query_dr)){
					?>	`
							<tr>
								<td><input type="checkbox" value="<?php echo $row_dr['dr_numberdr_number'] ?>"></td>
								<td><?php echo $row_dr['dr_number'] ?></td>
								<td><?php echo $row_dr['so_number'] ?></td>
								<td><?php echo $row_dr['item_num'] ?></td>
								<td><?php echo $row_dr['total_qty'] ?></td>
								<td><?php echo number_format($row_dr['total_price'],2) ?></td>
								<td><?php echo $row_dr['dr_date'] ?></td>
							</tr>
					<?php
						}
						
				   ?>
				 </tbody>
                 </table>
		   <div class="form-actions">
                <input type="button" id="delete_item"  value="DELETE DR" class="btn btn-danger">
           </div>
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
	$(document).ready(function(){
		$('#dr_list').change(function(){
			if($(this).val()!=''){
				$('#dr_result').load("process/delivery_receipt.php?dr_number="+$(this).val())
			}else{
				alert("Please select DR NUMBER!");
			}
		})
		$('#delete_item').click(function(){
			$(this).attr("disabled","disabled");
			var itemid = new Array();
			var item_number = new Array();
			var so_number = new Array();
			if(!$('input:checkbox').is(':checked')){
				alert("Please select item!");
				$(this).removeAttr("disabled");
			}else{
				var conf = confirm("Are you sure you want delete this item number?");
				if(conf){
					$('input:checkbox:checked').each(function(){
						itemid.push($(this).val());
					})
					$('input:checkbox:checked').each(function(){
						so_number.push($(this).parent().parent().children().eq(1).html());
					})
					$('input:checkbox:checked').each(function(){
						item_number.push($(this).parent().parent().children().eq(2).html());
					})
					
					$.ajax({
						type:'post',
						url:'process/delete_dritem.php',
						data:{'itemid[]':itemid,'so_number[]':so_number,'item_number[]':item_number},
						success:function(data){
							if(data.charAt(0)==1){
								alert("Successfully Submitted!");
								$('input:checkbox:checked').each(function(){
									$(this).parent().parent().children().hide();
								})
							}
							$('#delete_item').removeAttr("disabled");
							$('#delete_item').html("DELETE ITEM");
						},beforeSend:function(){
							$('#delete_item').html("Deleting....");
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
