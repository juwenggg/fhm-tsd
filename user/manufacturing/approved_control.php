<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username']) && ($_SESSION['department'] == "mfg" || $_SESSION['department'] == "spro" || $_SESSION['department'] == "gpro")){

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
<link href="font-awesome/css/font-awesome.css" rel="stylesheet" >
<style>.table tbody tr:hover td, .table tbody tr:hover th {
    background-color: #eeeeea;
}</style>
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
	<?php
		include("include/quick_action.php");
		?>
<!--End-Action boxes-->    
	
<!--Chart-box-->    
    <div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
          <h5>SELECT CONTROL NUMBER</h5>
        </div>
     <div class="row-fluid">
   	  <div class="widget-content" >
          <div class="row-fluid">
            <div class="span12">
					<form action="#" method="post" class="form-horizontal"  >
            	<div class="control-group">
                  <label class="control-label">Select So Number</label>
                   <div class="controls">
                    <select name="control_number" id="control_number" class="span2">
                    	<option value="">----------------------------------</option>
                    
                    <?php
						$sql_getSo = "Select c.ctrl_num from control_number c LEFT JOIN so_number s ON s.so_number = c.so_number WHERE s.status='pending' and c.is_approved = 'yes' GROUP BY  c.ctrl_num  ";
						$result = mysqli_query($con,$sql_getSo);
						if(mysqli_num_rows($result)>0){
							while($row = mysqli_fetch_assoc($result)){
					?>
                        	<option value="<?php echo $row['ctrl_num']; ?>"><?php echo $row['ctrl_num']; ?></option>
                     <?php
							}
						}
                        ?>
                    </select>
                    </form>
                  </div>
                </div>
               </div>
      
             		 
         
          </div>
        </div>
      </div>
    </div>
    <div class="row-fluid">
                  <div class="span12">
                    <div class="widget-box">
                      <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
                        <h5>LIST OF ITEMS</h5>
                      </div>
                      <div class="widget-content nopadding">
                      			<table class="table table-bordered table-striped">
                                  <thead>
                                    <tr>
                                      <th>SO NUMBER</th>
                                      <th>ITEM NUMBER</th>
                                      <th>SECTION</th>
                                      <th>ITEM QUANTITY</th>
                                      <th>PRODUCT LINE</th>
                                      <th>LCF</th>
                                      <th>DRAW BY</th>
                                      <th>DATE UPLOADED</th>
                                      <th>MFG APPROVED BY</th>
                                      <th>MFG DATE APPROVED</th>
                                      <th>MFG REMARKS</th>
                                      <th>ACCUBEND DATE APPROVED</th>
                                      <th>ACCUBEND FINISHED DATE/STATUS</th>
                                    </tr>
                                  </thead>
                                  <tbody id="results">
                                  </tbody>
                                  </table>
                      </div>
                   </div>
                </div>
             </div>
<!--End-Chart-box--> 
    <hr/>
   
     
        
    </div>
 <!---modal-->  

      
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
<script src="js/notification.js"></script>
<script src="js/main_viewing.js"></script>		
<script>
	$(document).ready(function(){
			$("#control_number").change(function(){
			var ctrl_num = $("#control_number").val();
			$('#results').html("");
			$.ajax({
				type:"POST",
				url:"process/control_list.php",
				data:{ctrl_num:ctrl_num},
				success:function(data){
					$('#results').append(data);
					
				}
			})		
		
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
