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
            <h5>SELECT SALES ORDER</h5>
          </div>
          <div class="widget-content">
			<form action="" method="post" class="form-horizontal" >
                <div class="control-group">
                  <label class="control-label">SELECT SO NUMBER :</label>
                  <div class="controls">
                    <select name="so_number" id="so_number" class="span4">
                    	<option value="">----------------------------------</option>
                    
                    <?php
						$sql_getSo = "
										SELECT 
											i.so_number 
										FROM 
											merchandising m 
										LEFT JOIN 
											item i 
										ON 
											m.item_id = i.item_id 
										WHERE 
											 i.`status` = 'pending'
										GROUP BY 
											i.so_number
							";
						$result = mysqli_query($con,$sql_getSo);
						if(mysqli_num_rows($result)>0){
							while($row = mysqli_fetch_assoc($result)){
					?>
                        	<option value="<?php  echo $row['so_number']; ?>"><?php echo $row['so_number']; ?></option>
                     <?php
							}
						}
                        ?>
                    </select>
                  </div>
                  </div>
                  <div class="control-group">
                  <label class="control-label">PROJECT NAME</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span><input type="text" id="project_name" name="project_name" readonly />
                  </div>
                </div>
                 <div class="control-group">
                  <label class="control-label">CUSTOMER NAME</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span><input type="text" id="cust_name" name="cust_name" readonly />
                  </div>
                </div>
            </form>
		  </div>
        </div>
		 <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>ITEM LIST</h5>
          </div>
          <div class="widget-content">
			<table class="table table-bordered">
                  <thead>
                    <tr>
					  <th>SO NUMBER</th>
                      <th>ITEM NUMBER</th>
                      <th>PANEL DESCRIPTION</th>
                      <th>PRODUCT LINE</th>
					  <th>UNIT PRICE</th>
                      <th style="background-color:#3498db">ITEM QUANTITY</th>
                      <th style="background-color:#2ecc71">QTY RECEIVED</th>
					  <th></th>
                     </tr>
                  </thead>
                 <tbody id="results">
                 </tbody>
            </table>
		  </div>
        </div>
      </div>
      <div class="span4">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>Transaction</h5>
          </div>
          <div class="widget-content">
			 <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>ITEM NUMBER</th>
                  <th>DATE RECEIVED</th>
                  <th style="background-color:#2ecc71">QTY RECEIVED</th>
                  <th>ACTION</th>
                 
                </tr>
              </thead>
              <tbody id="t_results">
                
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
	function view_r(item_id){
		$.ajax({
			type:"POST",
			url:"process/view_received.php",
			data:{item_id:item_id},
			success:function(data){
				$('#t_results').html(data)
			}
		})
	}
	function delete_transaction(m,item_id){
		//alert(m)
		var conf = confirm("Are you sure you want to delete this?");
		$('#m_list'+m).children().eq(6).html()
		if(conf){
			var total = 0;
			var total_received = 0;
			var qty_transaction = 0;
			total_received = $('#m_list'+item_id).children().eq(6).html();
			qty_transaction = $('#btn_delete'+m).parent().parent().children().eq(2).html();
			total = parseInt(total_received)-parseInt(qty_transaction);
			$.ajax({
				type:"POST",
				url:"process/delete_mtransaction.php",
				data:{m:m},
				success:function(data){
					if(data==1){
						alert("Successfully Deleted!")
						$('#m_list'+item_id).children().eq(6).html(total);
						$('#btn_delete'+m).parent().parent().hide('slow');
					}
				}
			})
			
		}
	}
	$(document).ready(function(){
		$("#so_number").change(function(){
			var sonum = $("#so_number").val();
			$.ajax({
				type:"POST",
				url:"process/selectProject.php",
				data:{sonum:sonum},
				dataType:"json",
				success:function(data){
					$('#project_name').val(data.project);
					$('#cust_name').val(data.customer);
				}
			})
			$.ajax({
				type:"POST",
				url:"process/merchandising_transaction.php",
				data:{sonum:sonum},
				success:function(data){
					$('#results').html(data);
				}
			})
			
		})
		$('#btn_save').click(function(){
			
			 if($('input[name=radio_items]:checked').is(':checked')){
				$('#btn_save').attr('disabled','disabled');
				var item_id = $('input[name=radio_items]:checked').val();
				var item_qty = $('input[name=radio_items]:checked').parent().parent().children().eq(6).html();
				var qty_received = $('input[name=radio_items]:checked').parent().parent().children().eq(7).html();
				var qty_r = $('#qty_r').val();
				var date_r = $('#date_r').val();
				var t_item = 0;
				 t_item = parseInt(qty_received)+parseInt(qty_r);
				
				if(t_item > item_qty){
					alert("Your item was too large!");
					$('#btn_save').removeAttr('disabled');
				}else if(qty_r==''||qty_r==0){
					alert("Please complete the form!");
					$('#btn_save').removeAttr('disabled');
				}else if(date_r==''){
					alert("Please complete the form!");
					$('#btn_save').removeAttr('disabled');
				}else{
					var conf = confirm("Are you sure about this qty?");
					if(conf){
						
						$.ajax({
							type:"POST",
							url:"process/received_item.php",
							data:{item_id:item_id,qty_r:qty_r,date_r:date_r,item_qty:item_qty},
							success:function(data){
								if(data==1){
									alert("Successfully Submitted!");
									
								}else{
									alert(data);
								}
								if(t_item==item_qty){
										$('input[name=radio_items]:checked').hide('slow');
									}
									$('input[name=radio_items]:checked').parent().parent().children().eq(7).html(t_item);
									$('#btn_save').removeAttr('disabled');
							},beforeSend:function(){
								$('#btn_save').attr('disabled','disabled');
							}
							
						})
					}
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
