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
	function getQty($con,$ctrl){
		$total = 0;
		$sql= "SELECT SUM(i.`qty`) FROM control_number  c LEFT JOIN item i ON c.`so_number` = i.`so_number` AND c.`item_number` = i.`item_number` WHERE c.ctrl_num = '$ctrl' ";
		$query = mysqli_query($con,$sql);
		$total = mysqli_fetch_row($query);
		
		return  $total[0];
	}
	function getStatus($status){
		//$data = '';
		switch($status){
			case "P": $data = "PARTIAL";
					  break;
			case "C": $data = "COMPLETE";
					  break;		  
			case "CP": $data = "COMPLETION OF PARTIAL";
					  break;		
			case "DR": $data = "DESIGN REVISION";
					  break;	
			case "MR": $data = "MTG. REWORK";
					  break;
			case "MM": $data = "MFG. MISPLACED";
					  break;
			case "RP": $data = "REPAINT";
					  break;
			case "ME": $data = "MFG. ERROR";
					  break;
			case "CE": $data = "CAD ERROR";
					  break;
		}
		return $data;
	}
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
            <h5>CAD TO ACCUBEND</h5>
          </div>
			<div class="widget-content">
            	<table class="table table-bordered table-striped data-table">
                  <thead>
                    <tr>
                      <th>CONTROL NUMBER</th>
                      <th>CUSTOMER NAME</th>
					  <th>PROJECT NAME</th>
					  <th>SO NUMBER</th>
					  <th>ITEM NUMBER </th>
					  <th>QTY</th>
					  <th>DRAWN BY</th>
					  <th>DRAWING STATUS</th>
					  <th>DATE RECEIVED</th>
                     </tr>
                  </thead>
                  <tbody>
                  	<?php
						$sql = "SELECT c.*,s.cust_name,s.prject_name from control_number c LEFT JOIN so_number s ON c.so_number = c.so_number GROUP BY c.`ctrl_num`";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						if($count!=0){
							while($row = mysqli_fetch_assoc($query)){
								$ctrl_num = $row['ctrl_num'];
					?>
                    			<tr>
                                    <td><?php echo $row['ctrl_num'] ?></td>
									<td><?php echo $row['cust_name'] ?></td>
									<td><?php echo $row['prject_name'] ?></td>
									<td><?php echo $row['so_number'] ?></td>
									<td><?php 
										$sql_ctrlnum1 = "Select item_number from control_number WHERE ctrl_num = '$ctrl_num' ";				
										$result_ctrlnum1 = mysqli_query($con,$sql_ctrlnum1);
										$count  = mysqli_num_rows($result_ctrlnum1);
										$counter = 1;
										if(mysqli_num_rows($result_ctrlnum1)>0){
											while($row_so1 = mysqli_fetch_assoc($result_ctrlnum1)){
													echo $row_so1['item_number'];
													echo ($count!=$counter)?' , ':' ';
													$counter++;
												}
											}

									?></td>
									<td><?php echo getQty($con,$ctrl_num) ?></td>
									<td><?php echo $row['draw_by'] ?></td>
									<td><?php echo getStatus($row['status']) ?></td>
									<td><?php echo $row['date'] ?></td>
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

<?php
	
}else{
	  header("location:../index.php");
  }
?>

</body>
</html>
