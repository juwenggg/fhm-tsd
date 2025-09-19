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
<style>
.modal { overflow: visible; }
.modal-body { overflow-y: visible !important; }

</style>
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
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>LIST OF CUSTOMER</h5>
          </div>
			<div class="widget-content">
            	<table class="table table-bordered table-striped data-table">
                  <thead>
                    <tr>
                      <th>CUSTOMER NAME</th>
                      <th>ACTION</th>
                     </tr>
                  </thead>
                  <tbody>
                  	<?php
						$sql = "SELECT * from customer";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						if($count!=0){
							while($row = mysqli_fetch_assoc($query)){
					?>
                    			<tr>
                                	<td><?php echo $row['cust_name']; ?></td>
                                    <td><a onClick="deleteCustomer('<?php echo $row['cust_id'];  ?>')" class="btn btn-danger icon icon-trash"></a>&nbsp; <a onClick="updateCust('<?php echo $row['cust_id'];  ?>')" class="btn btn-info icon icon-pencil"></a></td>
                                    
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
  <div class="row-fluid">
    	<div class="span12">
        	<div class="widget-box">
            	<div class="widget-content">
                	<div id="modalProject" class="modal hide">
                      <div class="modal-header">
                        <button data-dismiss="modal" class="close" type="button">×</button>
                        <h5 class="modal-title">UPDATE CUSTOMER NAME</h5>
                      </div>
                      <div class="modal-body">
                         <p>CUSTOMER NAME :</p>
                          <input type="hidden" id="cust_id" value="" class="span11"/>
                          <input type="text" id="update_cust" value="" class="span11"/>
                          <input type="button" id="btn_update" class="btn btn-info span11"	 value="UPDATE">
                        </div>
                        
                        <div class="modal-footer">
                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
	function deleteCustomer(cust_id){
		var conf = confirm("Are you sure you want to delete this?");
		
		if(conf==true){
			$.ajax({
				type:'POST',
				url:'process/delete_customer.php',
				data:{cust_id:cust_id},
				success: function(data){
					if(data==1){
						location.reload(true);
						alert('Successfully Deleted!');
					}else{
						alert(data);
					}
				}
			})
		}
	}
	function updateCust(cust_id){
		$('#modalProject').modal();
		$('#cust_id').val(cust_id);
		$.ajax({
			type:'POST',
				url:'process/getCust.php',
				data:{cust_id:cust_id},
				success: function(data){
						$('#update_cust').val(data);
				}
		})
		
		
	}
	$(document).ready(function(e) {
    $('#btn_update').click(function(e) {
        e.preventDefault();
		var update_cust = $('#update_cust').val();
		var cust_id = $('#cust_id').val();
		$.ajax({
				type:'POST',
				url:'process/update_customer.php',
				data:{update_cust:update_cust,cust_id:cust_id},
				success: function(data){
					if(data==1){
						alert('Successfully Updated!');	
						location.reload(true);
						
					}else{
						alert(data);
					}
				},
				beforeSend: function(){
					 $('#btn_update').attr('disabled','disabled');
					 $('#btn_update').val("UPDATING.....")
				}
			})
	
    });
});
	
</script>
<?php
  }else{
	  header("location:../index.php");
  }
?>

</body>
</html>
