<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="mfg"){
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
	include("include/functions.php");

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
    <div id="breadcrumb"> <a href="index.html" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
  </div>
<!--End-breadcrumbs-->

<!--Action boxes-->
  <div class="container-fluid">
   <?php
   		include('include/actionbar.php');
   
    ?>
<!--End-Action boxes-->    

<!--Chart-box--> 
<?php
	if(isset($_GET['so_num'])&&isset($_GET['item_number'])){
		$sonum = $_GET['so_num'];
		$item_number = $_GET['item_number']; 
?>   
    <div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
          <h5>LIST OF CONTROL NUMBER IN ITEM</h5>
        </div>
        <div class="widget-content" >
          <div class="row-fluid">
            <div class="span12">
            		<table class="table table-bordered table-striped data-table">
                  <thead>
                   <tr>
                      <th>SO NUMBER</th>
                      <th>ITEM NUMBER</th>
                      <th>CONTROL NUMBER</th>
                      <th>DRAWING</th>
                      <th>DRAW BY</th>
                      <th>DRAWING STATUS</th>
                      <th>DATE UPLOADED</th>
                     <th>DATE FINISHED</th>
                      <th>STATUS</th>
                    </tr>
                  </thead>
                 <tbody id="results">
                 	<?php
						$sql_ctrlnum = "Select c.*,a.date_finished from control_number AS c LEFT JOIN accubend_finish_ctrlnum AS a ON c.ctrl_num = a.ctrl_num and c.item_number = a.item_number and a.so_number = c.so_number  WHERE (c.so_number='$sonum' and c.item_number='$item_number')";
						$result_ctrlnum = mysqli_query($con,$sql_ctrlnum);
						$error = '';
						
						if(mysqli_num_rows($result_ctrlnum)>0){
							while($row_so = mysqli_fetch_assoc($result_ctrlnum)){
								if($row_so['is_approved']=="yes"){
								
						?>
                        	<tr>
                            	<td><?php echo $row_so['so_number']; ?></td>
                                <td><?php echo $row_so['item_number']; ?></td>
                                <td><?php echo $row_so['ctrl_num']; ?>
                                	<input type="hidden" name="ctrl_num" id="ctrl_num" value="<?php echo $row_so['ctrl_num']; ?>">
                                
                                </td>
                                <td><a class="btn btn-success" href="../view_upload.php?filename=<?php echo $row_so['dwg']; ?>"><?php echo $row_so['dwg'] ; ?></a></td>
                                <td><?php echo $row_so['draw_by']; ?></td>
                                <td><?php echo strtoupper($row_so['status']); ?></td>
                                <td><?php echo $row_so['date']; ?></td>
                                <td><?php echo $row_so['date_finished'] ?></td>	
                                <td><?php if($row_so['date_finished']!=""||$row_so['date_finished']!=NULL){
								}else{
										if(isAssign($con,$row_so['ctrl_num'])!=0){
											echo 'Ongoing..';
										}
								}	?>		
                                </td>
                            </tr>
                   <?php
								}else{
									$error = "You must accept the control number!";
								}
				   			}
						}else{
							$error = 'No control number';
						}
					?>
                     <tr>
                     <?php echo '<h5>'.$error.'</h5>'; ?>
                     	<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                     </tr>
                 </tbody>
                 </table>
                 <?php echo $error; ?>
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
<!---modal-->  

      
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
	<?php
  }else{
	  header("location:../index.php");
  }
?>

</body>
</html>
