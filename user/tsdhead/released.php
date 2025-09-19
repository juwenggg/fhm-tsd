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
            <h5>MERCHANDISING RELEASED LIST</h5>
          </div>
          <div class="widget-content">
			<table id="mytable" class="table table-bordered">
                  <thead>
                    <tr>
					  <th></th>
                      <th>SO NUMBER</th>
                      <th>ITEM NUMBER</th>
                      <th>PANEL DESCRIPTION</th>
                      <th>PRODUCT LINE</th>
					  <th>UNIT PRICE</th>
					  <th>DELIVERY DATE</th>
                      <th style="background-color:#3498db">ITEM QUANTITY</th>
                      <th style="background-color:#2ecc71">MIS NUMBER</th>
					  <th style="background-color:#2ecc71">MIS DATE</th>
					  <th style="background-color:#2ecc71">DATE RELEASED</th>
                     </tr>
                  </thead>
                 <tbody id="results">
					<?php
						$sql = "
								SELECT 
								  m.*,
								  s.*,
								  i.*,
								  md.`delivery_schedule`,
								  mm.* 
								FROM
								  merchandising_mis mm 
								  LEFT JOIN merchandising_deliverysched md 
									ON mm.`so_number` = md.`so_number` 
									AND mm.`item_number` = md.`item_number` 
								  LEFT JOIN mo_number m 
									ON md.`so_number` = m.`so_number` 
									AND md.`item_number` = m.`item_number` 
								  LEFT JOIN so_number s 
									ON m.`so_number` = s.`so_number` 
								  LEFT JOIN item i 
									ON m.`item_number` = i.item_number 
									AND m.`so_number` = i.`so_number` 
								WHERE s.`status` = 'pending' 
								  AND m.`stock_update` = 1 
								  AND has_stock = 'yes' 
								  AND has_schedule = 1 
								  AND mis_created = 1 
								  AND mm.`is_recieved` = 1 
								  AND mm.`is_dr`= 0
								
							   ";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						if($count!=0){	
							while($row = mysqli_fetch_assoc($query)){
			?>
								<tr>
									  <td><input type="checkbox" id="merchandising_misid" name="merchandising_misid" value ="<?php echo $row['merchandising_misid'] ?>"> </td>
									  <td><?php echo $row['so_number'] ?></td>
									  <td><?php echo $row['item_number'] ?></td>
									  <td><?php echo $row['panel_desc'] ?></td>
									  <td><?php echo $row['prod_line'] ?></td>
									  <td><?php echo $row['unit_price'] ?></td>
									  <td><?php echo $row['delivery_schedule'] ?></td>
									   <td style="background-color:#3498db"><?php echo $row['qty'] ?></td>
									  <td style="background-color:#2ecc71"><?php echo $row['mis_number'] ?></td>
									  <td style="background-color:#2ecc71"><?php echo $row['mis_date'] ?></td>
									  <td style="background-color:#2ecc71"><?php echo $row['date_released'] ?></td>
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
      <div class="span4">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>UPDATE RELEASED DATE</h5>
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
					item_num:$(this).closest('tr').children().eq(2).html(),
					mis_num:$(this).closest('tr').children().eq(8).html()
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
							data:{myCheckboxes:myCheckboxes,date_r:date_r,process:2},
							cache: false,
							success:function(data){
								alert("Successfully Updated!");
								location.reload(true)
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
