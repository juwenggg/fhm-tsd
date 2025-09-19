 <?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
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
	include("include/functions.php");

?>
<!--close-top-Header-menu-->

<!--sidebar-menu-->
<?php
	include("include/sidebar.php");

?>
<!--sidebar-menu-->

<!--main-container-part-->

<div id="content">
<?php
	if(isset($_GET['so_number'])){
		$sonum = $_GET['so_number'];
?> 
<!--breadcrumbs-->
  <div class="container-fluid">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>LIST OF ITEM</h5>
          </div>
          <div class="widget-content">
			<table class="table table-bordered data-table">
            	  <thead>
                    <tr>
                      <th>SO NUMBER</th>
                      <th>ITEM NUMBER</th>
                      <th>PANEL DESCRIPTION</th>
                      <th>PRODUCTION LINE</th>
                      <th>SECTION</th>
                      <th>LCF</th>
                      <th>QUANTITY</th>
                      <th>ITEM STATUS</th>
                      <th>ESTIMATED DELIVERY WEEK</th>
                      <th>VIEW CONTROL NUMBER</th>
                      <th>PERCENT COMPLETION OF CTRL #</th>
                    </tr>
                  </thead>
                   <tbody id="results">
                 	<?php
						$sql_item = "Select i.* from item AS i 
						WHERE (i.so_number='$sonum' and i.status='pending')";
						$result_item = mysqli_query($con,$sql_item);
						if(mysqli_num_rows($result_item)>0){
							while($row_so = mysqli_fetch_assoc($result_item)){
								$ctrl = selectCtrl($con,$row_so['so_number'],$row_so['item_number']);
								$item_number = $row_so['item_number'];
								
						?>
                        	<tr>
                            	<td><?php echo $row_so['so_number']; ?></td>
                                <td><?php echo $row_so['item_number']; ?></td>
                                <td><?php echo strtoupper($row_so['panel_desc']); ?></td>
                                <td><?php echo $row_so['prod_line']; ?></td>
                                <td><?php echo $row_so['section']; ?></td>
                                <td><?php echo $row_so['lcf']; ?></td>
                                <td><?php echo $row_so['qty']; ?></td>
                               <td><?php echo  strtoupper($row_so['status']); ?></td>
                               <td><?php echo $row_so['edw'].'th Week'.'('.$row_so['delivery_date'].')'; ?></td>
                                <?php
									if(selectCtrl($con,$row_so['so_number'],$row_so['item_number'])!=''){
									
								?>
                                <td><a class="btn btn-info" href="viewCtrl_num.php?so_num=<?php echo $sonum;?>&&item_number=<?php echo $row_so['item_number']; ?>&&qty=<?php echo $row_so['qty'];?>">View Control Number <span class="label label-important">
                                	<?php 
										$sql = "SELECT COUNT(c.`ctrl_num`) FROM control_number c LEFT JOIN assign_ctrl a ON c.`ctrl_num` = a.`ctrl_number` AND c.`so_number` = a.`so_number` WHERE c.`is_assign` = '1' AND c.`ctrl_status` = 'pending' AND a.`is_finished` = 'yes' and c.item_number = '$item_number' and c.so_number = '$sonum'";
										$result = mysqli_query($con,$sql);
										$row = mysqli_fetch_row($result);
										echo $row[0];
                                	?>
                                </span></a></td>
                                
                                <?php 
									}else{
										echo '<td></td>';

									}
								?>
                                 <td>
                                 <?php if(selectCtrl($con,$row_so['so_number'],$row_so['item_number'])!=''){ ?>
                                	<span class="icon24 icomoon-icon-arrow-up-2 green"></span>
									<?php
										$total = 0;$pending = 0;
										$total =  $row_so['qty'];
										$pending = selectMin($con,$row_so['item_number'],$row_so['so_number']);
										$ave = $pending/$total;
										$percent =  number_format($ave*100,0);
										echo $percent;
									?>
                                    %  
                                    <span class="pull-right strong">100%</span>
                                    <div class="progress progress-striped ">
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
<script src="js/matrix.tables.js"></script>>

<?php
  }else{
	  header("location:../index.php");
  }
?>

</body>
</html>
