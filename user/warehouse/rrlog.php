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
      <div class="span7">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>LIST OF PO </h5>
          </div>
          <div class="widget-content" style="overflow-x:auto;">
			<table id="mytable" class="table table-bordered">
                  <thead>
                    <tr>
					  <th>PO NUMBER</th>
                      <th>ETAC DATE</th>
                      <th>REMAKRS</th>
                      <th>STATUS</th>
					  <th>VIEW</th>
					 </tr>
                  </thead>
                 <tbody>
					<?php
						$sql = "
								SELECT 
								  mp.* 
								FROM
								  merchandising_po mp 
								WHERE (
									mp.`status` = 'pd' 
									OR mp.`status` = 'fd'
								  )
								
							   ";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						if($count!=0){	
							while($row = mysqli_fetch_assoc($query)){
			?>
								<tr>
									  <td><?php echo $row['po_number'] ?></td>
									  <td><?php echo $row['po_dueDate'] ?></td>
									  <td><?php echo $row['remarks'] ?></td>
									  <td><?php echo ($row['status']=='pd')?"PARTIALLY RECEIVED":"FULLY RECEIVED" ?></td>
									  <td><a onClick="viewrr('<?php echo $row['po_number'] ?>')" class="btn btn-primary span11" href="#"><i class="icon icon-eye-open"></i></a></td>
									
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
      <div class="span5">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>RR DATA</h5>
          </div>
          <div class="widget-content" style="overflow-x:auto;">
		    <table  class="table table-bordered">
                  <thead>
                    <tr>
					  <th>RR NUMBER</th>
                      <th>RR DATE</th>
                      <th>REMARKS</th>
                      <th>STATUS</th>
					 </tr>
                  </thead>
                 <tbody id="results">
					
                 </tbody>
            </table>
			
		  </div>
        </div>
      </div>
    </div>
  

     


      
 </div>
</div>

 <!--End-breadcrumbs-->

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
	function viewrr(ponumber){
		$.ajax({
			type:'post',
			url:'process/merchandising.php',
			data:{ponumber:ponumber,process:4},
			success:function(data){
				$('#results').html(data);
			},beforeSend:function(){
				$('#results').html("Loading.....");
			}								
		})
	}
	$(document).ready(function(){
		var table =  $('#mytable').dataTable({
							"bJQueryUI": true,
							"sPaginationType": "full_numbers",
							"sDom": '<""l>t<"F"fp>'
						});
				
	})
	
</script>
<?php

}else{
	  header("location:../index.php");
  }
?>

</body>
</html>
