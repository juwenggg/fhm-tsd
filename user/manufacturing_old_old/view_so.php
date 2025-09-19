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
   <p id="actionbar">
   </p>
<!--End-Action boxes-->    

<!--Chart-box--> 
<?php
	if(isset($_GET['so_number'])){
		$sonum = $_GET['so_number'];
?>   
    <div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
          <h5>LIST OF ITEM</h5>
        </div>
        <div class="widget-content" >
          <div class="row-fluid">
            <div class="span12">
            		<table class="table table-bordered table-striped data-table">
                  <thead>
                    <tr>
                      <th>SO NUMBER</th>
                      <th>ITEM NUMBER</th>
                      <th>PANEL DESCRIPTION</th>
                      <th>PRODUCTION LINE</th>
                      <th>SECTION</th>
                      <th>LCF</th>
                      <th>QUANTITY</th>
                      <th>ACCUBEND ACTUAL QTY</th>
                      <th>ACCUBEND REMAINING QTY</th>
                      <th>ITEM STATUS</th>
                     <th>PERCENT COMPLETION</th>
                    </tr>
                  </thead>
                 <tbody id="results">
                 <?php
						$sql_item = "Select i.* from item AS i WHERE (i.so_number='$sonum' and i.status='pending')";
						$result_item = mysqli_query($con,$sql_item);
						if(mysqli_num_rows($result_item)>0){
							while($row_so = mysqli_fetch_assoc($result_item)){
								
						?>
                        	<tr>
                            	<td><?php echo $row_so['so_number']; ?></td>
                                <td><?php echo $row_so['item_number']; ?></td>
                                <td><?php echo strtoupper($row_so['panel_desc']); ?></td>
                                <td><?php echo $row_so['prod_line']; ?></td>
                                <td><?php echo $row_so['section']; ?></td>
                                <td><?php echo $row_so['lcf']; ?></td>
                                <td><?php echo $row_so['qty']; ?></td>
                                <?php 
									$ctrl = selectCtrl($con,$row_so['so_number'],$row_so['item_number']);
									if($ctrl!=''){ ?>
                                	<td><?php echo selectActual($con,$row_so['item_number'],$row_so['so_number'])  ?></td>
                                	<td><?php echo selectRemaining($con,$row_so['item_number'],$row_so['so_number']) ?></td>
                                <?php }else{ 
											echo '<td></td><td></td>';
									  }?>
                                <td><?php echo  strtoupper($row_so['status']); ?></td>
                                 <td>
                                 <?php if(selectCtrl($con,$row_so['so_number'],$row_so['item_number'])!=''){ ?>
                                	<span class="icon24 icomoon-icon-arrow-up-2 green"></span>
									<?php
										$total = 0;$pending = 0;
										$total = $row_so['qty'];
										$pending = selectActual($con,$row_so['item_number'],$row_so['so_number']);
										$ave = $pending/$total;
										$percent =  number_format($ave*100,0);
										echo $percent;
									?>
                                    %  
                                    <span class="pull-right strong">100%</span>
                                    <div class=""progress progress-striped active">
                                      <div style="width: <?php echo $percent; ?>%;" class="bar"></div>
                                    </div>	
                                    <?php  } ?>
                                </td>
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
<script>
	$(document).ready(function(){
		load_actionbar();
		function load_actionbar(){
			setInterval(
			function actionbar(){			
			$('#actionbar').load('include/actionbar.php');
			},1000
			)
			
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
