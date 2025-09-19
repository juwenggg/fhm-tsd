<?php
  session_start();
  include("../../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="receiving"){
	  //include("include/functions.php");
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

 #mdlOrderSheet{
	width:800px;
	margin-left:-400px;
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


<div id="content">
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Barcode Details</h4>
        </div>
        <div class="modal-body">
         	<table class="table table-bordered">
              <thead>
                <tr>
                  <th>BARCODE</th>
                  <th colspan="2">METAL FORMING</th>
                  <th colspan="2">WELDING</th>
                  <th colspan="2">PAINTING</th>
                  <th colspan="2">CONVEYOR</th>
                  <th>FH RECEIVING</th>
                </tr>
                <tr>
                  <th>&nbsp;</th>
                  <th>DATE IN</th>
                  <th>DATE OUT</th>
                  <th>DATE IN</th>
                  <th>DATE OUT</th>
                  <th>DATE IN</th>
                  <th>DATE OUT</th>
                  <th>DATE IN</th>
                  <th>DATE OUT</th>
                  <th>DATE RECEIVED</th>
                </tr>
              </thead>
              <tbody id="loadBarcodeData">
              	
              </tbody>
              </table> 
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
	
  <div class="modal fade" id="mdlOrderSheet" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">ORDER SHEET</h4>
        </div>
        <div class="modal-body">
         	<table class="table table-bordered table-striped ">
              <thead>
               <tr>
                  <th>PART NO. FILE NAME</th>
                  <th>QUANTITY</th>
                  <th>ACTUAL RECIEVED</th>
                </tr>
              </thead>
              <tbody id="loadOrder">
              	
              </tbody>
              </table> 
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>    
<div id="content-header">
	  <?php include("include/home.php")?>
</div>
  <div class="container-fluid">
	
    <hr>
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>LIST OF CONTROL NUMBER</h5>
          </div>
          <div class="widget-content">
          	<table class="table table-bordered data-table">
              <thead>
                <tr>
                 	<th>CONTROL NUMBER</th>
                    <th>SO NUMBER</th>
                    <th>ITEM NUMBER</th>
					<th>RUSH</th>
                    <th>% COMPLETION</th>
                    <th>BARCODE DETAILS</th>	
                    <th>ORDER SHEET</th>
					
                </tr>
              </thead>
              <tbody>
              <?php 
			  	$sql = "SELECT r.*, c.`is_rush`  FROM receiving r 
						LEFT JOIN so_number s ON r.`so_number` = s.`so_number`
						LEFT JOIN control_number c ON r.control_number = c.ctrl_num
						WHERE s.`status`='pending' GROUP BY r.control_number";
				$res = mysqli_query($con,$sql);
				while($row = mysqli_fetch_assoc($res)){
					$ctrl = $row['control_number'];
				?>
                	<tr <?php if($row['is_rush']==1){ ?>style="background-color:#ffcccd" <?php } ?>>
                    	<td><?php echo $row['control_number'] ?></td>
                        <td><?php echo $row['so_number'] ?></td>
                        <td><?php
								$sql1 = "Select item_number from  control_number WHERE ctrl_num = '$ctrl'";
								$query = mysqli_query($con,$sql1);
								$count = mysqli_num_rows($query);
								$counter = 1;
								while($rows = mysqli_fetch_assoc($query)){
									echo $rows['item_number'];
									echo ($count!=$counter)?' , ':' ';
									$counter++;
								}
								
						 		?>
                        </td>
						<td><?php echo $rush_status = ($row['is_rush']==1)?'YES':'NO' ?></td>
                        <td>
                        	<?php $ave =  getAllRcvd($con,$row['control_number'],$row['so_number'])/getAllPart($con,$row['control_number'],$row['so_number']);
								$percent =  number_format($ave*100,0);
								echo $percent
							?>
                              %  
                            <span class="pull-right strong">100%</span>
                            <div class="progress progress-striped active">
                              <div style="width: <?php echo $percent; ?>%;" class="bar"></div>
                            </div>	
                        </td>
                        <td><input class="btn btn-block" type="button" onClick="viewDetails('<?php echo $row['control_number'] ?>','<?php echo $row['so_number'] ?>')" value="VIEW DETAILS"> </td>
                        <td><input class="btn btn-info" type="button" onClick="viewOrder('<?php echo $row['control_number'] ?>','<?php echo $row['so_number'] ?>')" value="VIEW DETAILS"></td>
                    </tr>
              <?php  	
				}
			  ?>	
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  <!-- Modal -->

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
<script>
	function viewOrder(control_number,so_number){
		$('#mdlOrderSheet').modal();
		$('#loadOrder').load('loadOrderSheet.php?control_number='+control_number+'&&so_number='+so_number)
	}
	function viewDetails(control_number,so_number){
		$('#myModal').modal();
		$('#loadBarcodeData').load('loadBArcodeDetails.php?control_number='+control_number+'&&so_number='+so_number);
	}
</script>
<?php
  }else{
	  header("location:../index.php");
  }
?>

</body>
</html>
