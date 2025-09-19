<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="cad"){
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
<?php
	function getName($con,$id){
		$sql1 = "SELECT username from user WHERE user_id = '$id' ";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
?>			
 
<!--sidebar-menu-->

<!--main-container-part-->
<div id="content">
<!--breadcrumbs-->
  <div class="container-fluid">
    <div class="row-fluid">
      <div class="span12">
      <a href="viewCtrlnumber.php" class="btn btn-danger">BACK TO LIST OF SO NUMBERS AND ITEMS</a>
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>USER LOGS</h5>
          </div>
          <div class="widget-content">
			<div class="control-group">
                <?php if(isset($_GET['so_number'])&&isset($_GET['item_number'])){
						$so_num1 = stripslashes($_GET['so_number']);
						$item_number1 = stripslashes($_GET['item_number']);
						$sql1 = "SELECT * FROM control_number WHERE item_number='$item_number1' and so_number='$so_num1'"; 						$result1 = mysqli_query($con,$sql1);
						if(mysqli_num_rows($result1)>0){
							$total = 0;
						while($row1 = mysqli_fetch_assoc($result1)){
					 ?>	
                     		
                			 <?php
							  $total+= count($row1['ctrl_id']);
							}
						}else{
							$total = 0;
						}
						?><h5 style="color:#060">TOTAL FILES : <?php echo $total; ?></h5>
                        <?php 
                        	$sql_status = "SELECT status FROM control_number WHERE item_number='$item_number1' and so_number='$so_num1' ORDER BY ctrl_id DESC LIMIT 1"; 												                         	
							$result_status = mysqli_query($con,$sql_status);
							if(mysqli_num_rows($result_status)>0){
								while($row_status = mysqli_fetch_array($result_status)){
									$status =  $row_status['status'];
								}
							}else{
								$status = 'NO RECORDS!';
							}
						
						?>
                        
              <h5 style="color:#060">CURRENT DRAWING STATUS : <?php echo strtoupper($status) ?> </h5>
                 <?php
				 
			 }?>
                  <table class="table table-bordered table-striped" style="overflow:scroll">
                  <thead>
                    <tr>
                      <th>SO NUMBER</th>
                      <th>ITEM NUMBER</th>
                      <th>CONTROL NUMBER</th>
                      <th>PROJECT TYPE</th>
                      <th>STATUS</th>
                      <th>DRAW BY</th>
                      <th>DRAWING FILE</th>
                      <th>DXF FILE</th>
                      <th>DRAWING DATE UPLOADED	</th>
                      <th>RECEIVED BY	</th>
                      <th>DATE RECEIVED	</th>
                      <th>ACTION</th>
                      
                    </tr>
                  </thead>
                 <tbody id="results">
                 <?php
				 	if(isset($_GET['so_number'])&&isset($_GET['item_number'])){
						$so_num = stripslashes($_GET['so_number']);
						$item_number = stripslashes($_GET['item_number']);
						$sql = "SELECT * FROM control_number WHERE item_number='$item_number' and so_number='$so_num' ";
						$result = mysqli_query($con,$sql);
						if(mysqli_num_rows($result)>0){
							while($row = mysqli_fetch_assoc($result)){
									 
					?>
                    		<tr>
                     			<td><?php echo $row['so_number'] ?></td>
                                <td><?php echo $row['item_number'] ?></td>
                                <td><?php echo $row['ctrl_num'] ?></td>
                                <td><?php echo $row['project_type'] ?></td>
                                <td><?php echo ucfirst($row['status']) ?></td>
                                <td><?php echo strtoupper(getName($con,$row['user_id'])); ?></td>
                                <td><a class="btn btn-success" href="view_upload.php?filename=<?php echo $row['dwg']; ?>"><?php echo $row['dwg'] ?></a><br>
                                	<a class="btn btn-success" href="view_upload2.php?filename=<?php echo $row['dwg1']; ?>"><?php echo $row['dwg1'] ?></a><br>
                                    <?php if($row['dwg2']!=''){ ?>
                                    	<a class="btn btn-success" href="view_upload3.php?filename=<?php echo $row['dwg2']; ?>"><?php echo $row['dwg2'] ?></a>
                                    <?php } ?>
                                
                                </td>
                                <td><a class="btn btn-info" href="download_dxf.php?filename=<?php echo $row['dxf_file']; ?>">download</a></td>
                   				<td><?php echo $row['date'] ?></td>
                                <td><?php echo $row['rcvd_by'] ?></td>
                                <td><?php echo $row['date_accepted'] ?></td>
                                <td	>
                                <?php if($row['rcvd_by']==""||$row['rcvd_by']=='NULL'){
											if($_SESSION['id']==$row['user_id']){ 
												if($row['is_approved']=="no"){
									?>
													<a class="btn btn-danger icon icon-trash" href="process/deleteCtrl.php?sonum=<?php echo $row['so_number']?>&&item_number=<?php echo $row['item_number']; ?>&&ctrl_num=<?php echo $row['ctrl_num']; ?>  "></a>
													
                                	<?php } 
									}else{
										
									}
								}?>
                                 </td>
                     		</tr>
                            <tr >
                            	<th>Approved By: </th>
                                <td colspan="3"><b><?php echo strtoupper(getName($con,$row['mfg_approvedBY'])) ?></b></td>
                                <th>Date Approved: </th>
                                <td colspan="2"><b><?php echo strtoupper($row['mfg_dateapproved']) ?></b></td>
                                <th>Manufacturing Remarks</th>
                                <td colspan="5"<b><?php echo strtoupper($row['mfg_remarks']) ?></b></td>
                          </tr>  
                    <?php
							}
						}else{
							echo '<p>No Record Yet!</p>';
						}
						
					}
				 ?>
                        
                   </tbody>
              
            </table>
       </div>
      </div>
    </div>
        
 
     
    </div>
  </div>
  <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
            <h5>LIST OF TABLE</h5>
          </div>
          <div class="widget-content nopadding">
           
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

<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/jquery.dataTables.min.js"></script> 
<script src="js/matrix.js"></script> 
<script src="js/matrix.tables.js"></script>
<script src="js/bootstrap.min.js"></script>
<?php
  }else{
	  header("location:../index.php");
  }
?>

</body>
</html>
