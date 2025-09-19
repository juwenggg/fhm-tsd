<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend"){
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
<link rel="stylesheet" href="css/fullcalendar.css" />
<link rel="stylesheet" href="css/matrix-style.css" />
<link rel="stylesheet" href="css/matrix-media.css" />
<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
<link rel="stylesheet" href="css/jquery.gritter.css" />
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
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
   		include('include/actionbar.php');
   
    ?>
<!--End-Action boxes-->    

<!--Chart-box-->    
    <div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
          <h5>LIST OF ITEM</h5>
        </div>
            <div class="row-fluid">
   	  <div class="widget-content" >
          <div class="row-fluid">
            <div class="span12">
               <div class="widget-content">
               	<?php 
					if(isset($_POST['btn_submit'])){
						$ctrl_num = stripslashes($_POST['ctrl_num']);
				?>
                		
					<h5>CONTROL NUMBER : <?php echo $ctrl_num ?></h5>
                     <form name="assign" id="assign" action="">
                   	<table class="table table-bordered table-striped">
                      <thead>
                        <tr>
                           <th>SO NUMBER</th>
                          <th>ITEM NUMBER</th>
                          <th>PROJECT TYPE</th>
                          <th>DRAWING</th>
                          <th>DXF FILE</th>
                          <th>DRAW BY</th>
                          <th>DATE UPLOADED</th>
                        </tr>
                      </thead>
                     <tbody >
                     <?php
                     	 $sql = "SELECT * FROM control_number WHERE ctrl_num = '$ctrl_num' and new_ctrl='no' and is_assign=0";
		 						$result = mysqli_query($con,$sql);
		 						if(mysqli_num_rows($result)>0){
									while($row = mysqli_fetch_assoc($result)){
										echo  '<tr class="even gradeA">';
?>
<?php			

										echo    	  '<td>'.$row['item_number'].'</td>';
										echo    	  '<td>'.$row['so_number'].'</td>';
										echo    	  '<td>'.$row['project_type'].'</td>';
?>
						  							 <td><a  class="btn btn-success" href="../view_upload.php?filename=<?php echo $row['dwg']; ?>"><?php echo $row['dwg'] ; ?></a></td>
                           							<td><a  class="btn btn-info"href="../download_dxf.php?filename=<?php echo $row['dxf_file']; ?>">download</a></td>
<?php
										echo    	  '<td>'.$row['project_type'].'</td>';
										echo    	  '<td>'.$row['date'].'</td>';
										echo 	'</tr>';		
			}
	?>
                         
                     </tbody>
                 </table>
                 		
                       	<?php
									}else{
										echo 'Nothing new!';
								}
									}else{
							echo "Select Control Number";
					}
				?>
                		
               <div class="chart">
              </div>
            </div>
      
             		 
         
          </div>
        </div>
      </div>
    </div>
<!--End-Chart-box--> 
    <hr/>
   
     
        
      </div>
     </div>
    </div>
  </div>
</div>
<!---modal-->  

      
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

<script src="js/excanvas.min.js"></script> 
<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/jquery.flot.min.js"></script> 
<script src="js/jquery.flot.resize.min.js"></script> 
<script src="js/jquery.peity.min.js"></script> 
<script src="js/fullcalendar.min.js"></script> 
<script src="js/matrix.js"></script> 
<script src="js/matrix.dashboard.js"></script> 
<script src="js/jquery.gritter.min.js"></script> 
<script src="js/matrix.interface.js"></script> 
<script src="js/matrix.chat.js"></script> 
<script src="js/jquery.validate.js"></script> 
<script src="js/matrix.form_validation.js"></script> 
<script src="js/jquery.wizard.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/matrix.popover.js"></script> 
<script src="js/jquery.dataTables.min.js"></script> 
<script src="js/matrix.tables.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>

<?php
  }else{
	  header("location:../index.php");
  }
?>

</body>
</html>
