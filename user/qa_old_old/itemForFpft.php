<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="qa"){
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
<!--End-breadcrumbs-->

<!--Action boxes-->
  <div class="container-fluid">
<!--End-Action boxes-->    

<!--Chart-box--> 
<?php
	if(isset($_GET['so_number'])){
		$sonum = $_GET['so_number'];
?>   
    <div class="row-fluid">
      <div class="span8">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>ITEM LIST</h5>
          </div>
          <div class="widget-content">
			<table class="table table-bordered">
                  <thead>
                    <tr>
					  <th></th>
                      <th>SO NUMBER</th>
                      <th>ITEM NUMBER</th>
                      <th>PANEL DESCRIPTION</th>
                      <th>PRODUCT LINE</th>
                      <th>SECTION</th>
                      <th>ITEM QUANTITY</th>
                      <th>MFG FINISHED QTY</th>
                      <th>MFG FINISHED DATE</th>
                      <th>FPFT ACTUAL QTY</th>
                     </tr>
                  </thead>
                 <tbody id="results">
                 <?php
						$sql_item = "
									SELECT 
									  i.* ,
									  m.item_done,
									  m.`date_fabricated`
									FROM
									  item AS i 
									  LEFT JOIN 
										(SELECT 
										  m.`item_number`,
										  m.`so_number`,
										  IFNULL(SUM(m.`item_done`),0) AS item_done ,
										  m.`date_fabricated`
										FROM
										  mfg_qty_made m 
										GROUP BY m.`so_number`,
										  m.`item_number`) AS m 
										ON i.item_number = m.item_number 
										AND i.so_number = m.so_number 
									WHERE m.so_number = '$sonum' 
									  AND i.status = 'pending' 
															
						";
						$result_item = mysqli_query($con,$sql_item);
						if(mysqli_num_rows($result_item)>0){
							while($row_so = mysqli_fetch_assoc($result_item)){
								$mfgActual = $row_so['item_done'];
								$fpftAcutal = selectFpftActual($con,$row_so['item_number'],$row_so['so_number']);
								
						?>
                        	<tr <?php if($row_so['qty']!=$fpftAcutal){ ?>style="background-color:#fc8f85;" <?php } ?>>
								<td><?php if($mfgActual!=$fpftAcutal){?>
									 <div class="controls">
										<label>
										  <input type="radio" name="radio_items" id="radio_items" value="<?php echo $row_so['item_number']; ?>" />
										  </label>
										</div>
								<?php } ?>
								</td>
                            	<td><?php echo $row_so['so_number']; ?></td>
                                <td><?php echo $row_so['item_number']; ?></td>
                                <td><?php echo strtoupper($row_so['panel_desc']); ?></td>
                                <td><?php echo $row_so['prod_line']; ?></td>
                                <td><?php echo $row_so['section']; ?></td>
                                <td><?php echo $row_so['qty']; ?></td>
                                <td><?php echo $mfgActual ?></td>
                                <td><?php echo $row_so['date_fabricated']; ?></td>
                                <td id="actual_qty<?php echo $row_so['item_number']; ?>"><?php echo $fpftAcutal = ($fpftAcutal!=0)?$fpftAcutal:'0';  ?></td>
                           </tr>
                   <?php
				   			}	
						}else{
							echo 'No Pending SO';	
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
            <h5>INPUT</h5>
          </div>
          <div class="widget-content">
		    <form action="#" method="get" class="form-horizontal">
				<div class="control-group">
				  <label class="control-label">Quantity :</label>
				  <div class="controls">
					<input type="number" class="span11
					" id="qty_fpft" />
				  </div>
				</div>
				<div class="control-group">
				  <label class="control-label">Person In Charge :</label>
				  <div class="controls">
					<input type="text" class="span11" id="pic" />
				  </div>
				</div>
				<div class="control-group">
				  <label class="control-label">Control Number</label>
				  <div class="controls">
					<input type="text"  class="span11" id="ctrl_number"  />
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
<?php
	}else{
		echo 'Please select SO';
	}
?>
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
		$('#btn_save').click(function(){
			 if($('input[name=radio_items]:checked').is(':checked')){
				var so_number = $('input[name=radio_items]:checked').closest('tr').children().eq(1).html();
				var item_number = $('input[name=radio_items]:checked').closest('tr').children().eq(2).html();
				var item_qty = $('input[name=radio_items]:checked').closest('tr').children().eq(6).html();
				var mfg_qty = $('input[name=radio_items]:checked').closest('tr').children().eq(7).html();
				var mfgdate = $('input[name=radio_items]:checked').closest('tr').children().eq(8).html();
				var fpft_qty = $('input[name=radio_items]:checked').closest('tr').children().eq(9).html();
				var input_qty = parseInt($('#qty_fpft').val())+parseInt(fpft_qty);
				var qty_fpft = $('#qty_fpft').val();
				var ctrl_number = $('#ctrl_number').val()
				
				var pic = $('#pic').val()
				
				//alert($('input[name=radio_items]:checked').parent().parent().parent().parent().parent().parent().children().eq(1).html());
				$('#btn_save').attr('disabled','disabled');
				if($('#qty_fpft').val()<=0){
					alert("Please complete the form!");
					$('#btn_save').removeAttr('disabled');
				}else if($('#pic').val()==''){
					alert("Please complete the form!");
					$('#btn_save').removeAttr('disabled');
				}else if($('#ctrl_number').val()==''){
					alert("Please complete the form!");
					$('#btn_save').removeAttr('disabled');
				}else if(input_qty>mfg_qty){
					alert("Your input was too large for manufacturing finished qty!");
					$('#btn_save').removeAttr('disabled');
				}else{
					$('#btn_save').removeAttr('disabled');
					getCtrl(function(data){
						if(ctrl_number==data*1){  
							alert("Control Number was already exist!");
							$('#btn_save').removeAttr('disabled');
						}else{
							var remaining = item_qty-qty_fpft;
							$.ajax({
								type:"POST",
								url:"process/addFpft.php",
								data:{item_number:item_number,so_number:so_number,qty_fpft:qty_fpft,pic:pic,ctrl_number:ctrl_number,remaining:remaining,mfgdate:mfgdate},
								success:function(data){
									
									if(input_qty==mfg_qty){
										$('input[name=radio_items]:checked').closest('tr').remove();
									}
									if(data==1){
										alert("Succuessfully Submitted");
										$('input[name=radio_items]:checked').closest('tr').children().eq(9).html(input_qty)
									}
									$('#btn_save').removeAttr('disabled');
								},beforeSend:function(){
									$('#btn_save').attr('disabled','disabled');
								}
							})
						}
					},ctrl_number)
				}
				
					
			 }else{
				 alert("Please select items");
			 }	
		})
		function getCtrl(callback,ctrl){
			$.ajax({
				type:'post',
				url:'process/getCtrl.php',
				data:{ctrl:ctrl},
				cache: false,
				success:function(data){
					callback(data);
				}	
			})
		}
	})

</script>

<?php
  }else{
	  header("location:../index.php");
  }
?>

</body>
</html>
