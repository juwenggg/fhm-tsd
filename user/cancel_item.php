<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
	  include("include/cookie.php");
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
<div id="content">
<!--breadcrumbs-->
<div id="content-header">

    <?php include("include/home.php")?>
    
  </div>
  <div class="container-fluid">
    <div class="row-fluid">
      <div class="span6">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>SELECT SALES ORDER</h5>
          </div>
			<div class="widget-content">
            	<form action="" method="post" class="form-horizontal" >
                <div class="control-group">
                  <label class="control-label">SELECT SO NUMBER :</label>
                  <div class="controls">
                    <select name="so_number" id="so_number" class="span6">
                    	<option value="">----------------------------------</option>
                    <?php
						$sql_getSo = "Select * from so_number where status = 'pending'";
						$result = mysqli_query($con,$sql_getSo);
						if(mysqli_num_rows($result)>0){
							while($row = mysqli_fetch_assoc($result)){
					?>
                        	<option value="<?php echo $row['so_number']; ?>"><?php echo $row['so_number']; ?></option>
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
                    <span class="add-on bg_lg"></span><input type="text" id="project_name" name="project_name" class="span12" readonly />
                  </div>
               </div>
                <div class="control-group">
                  <label class="control-label">CUSTOMER NAME</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span><input type="text" id="cust_name" name="cust_name" class="span12" readonly />
                  </div>
               </div>
              </form>
        	</div>
      	</div>
		
    </div>
	<div class="span6">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>ACTION</h5>
          </div>
			<div class="widget-content">
				<form action="#" method="get" class="form-horizontal">
					<div class="control-group">
					  <label class="control-label">Remarks</label>
					  <div class="controls">
						<textarea class="span12" id="remarks" ></textarea>
					  </div>
					</div>

					
					<div class="form-actions">
					  <button type="button" id="btn_cancelled" class="btn btn-danger">CANCELLED</button>
					</div>
				  </form>

            </div>
      	</div>
		
    </div>
    
 </div>
   <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="  icon-cog"></i> </span>
            <h5>List Of item</h5>
          </div>
           <div class="widget-content">
           	<table class="table table-bordered table-striped">
              <thead>
                <tr>
				  <th></th>
                  <th>ITEM NUMBER</th>
                  <th>QUANTITY</th>
                  <th>UNIT PRICE</th>
                  <th>TOTAL PRICE</th>
                  <th>SECTION</th>
                  <th>LCF</th>
				  <th>LEAD TIME</th>
                  <th>IUM</th>
                  <th>PANEL DESCRIPTION</th>
                  <th>PRODUCTION LINE</th>
				  <th>SEND DATE</th>
                  </tr>
              </thead>
              <tbody id="result">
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
		$("#so_number").change(function(){
			sonum = $("#so_number").val();
			$('#btn_submit').removeAttr('disabled','disabled');
			$('#result').html("");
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
				url:"process/forcancel_item.php",
				data:{sonum:sonum},
				success:function(data){
					$('#result').html(data);
					
				}
			})
		})
		$('#btn_cancelled').click(function(e){
			
			var items = new Array();
			var remarks = $('#remarks').val();
			$("input:checked").each(function() {
					items.push(($(this).val()));
			});
			if(remarks==""){
				alert("Please add remarks!");
			}else if(!$('input:checkbox').is(':checked')){
				alert("Please select item!");
			}else{
				var c = confirm("Are you sure you want to cancel this item ?")
				if(c==true){
					$.ajax({
						type:"POST",
						url:"process/cancelled_item.php",
						data:{items:items,remarks:remarks},
						success:function(data){
							if(data.charAt(0)==1){
								$('#btn_cancelled').removeAttr('disabled');
								alert("Successfully Cancelled!");
								$('#so_number').change();
								$("input:checked").each(function() {
										$(this).parent().parent().hide();
								});
							}
							
						},
						beforeSend:function(){
							$('#btn_cancelled').attr('disabled','disabled');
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
