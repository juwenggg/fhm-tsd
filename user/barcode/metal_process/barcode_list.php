<?php
  session_start();
  include("../../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="metal"){
	  include("include/cookie.php");
	  include('include/metal_functions.php');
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
<link rel="stylesheet" href="css/jquery.gritter.css" />
<link rel="stylesheet" href="css/matrix-media.css" />
<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
<style>.table tbody tr:hover td, .table tbody tr:hover th {
    background-color: #eeeeea;
}</style>
</head>
<body>

<!--Header-part-->
<div id="header">
	<h1></h1>
</div>
<?php
	include("include/header.php");

?>
<?php
	include("include/sidebar.php");

?>
<div id="content">
 <div id="content-header">
	<?php include("include/home.php")?>
 </div>
 <div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>TRANSACTED BARCODE</h5>
          </div>
          <div class="widget-content">
		  <?php
			/*$per_page = 10;
			if(!isset($_GET['page'])){
				$page = 1;
			}else{
				$page = $_GET['page']; 
			}*/
		  ?>
          	<table class="table table-bordered table-striped data-table">
                <thead>
                  <tr>
                    <th>BARCODE</th>
                    <th>DATE IN</th>
                    <th>DATE OUT</th>
                  </tr>
                </thead>
				<tbody>
				<?php
					//$page_result = ($page-1)*$per_page;
					//echo $page_result;
					$sql_barcode = "Select * from metal_forming
									where end_date IS NOT NULL
									
									";
					$query_barcode = mysqli_query($con,$sql_barcode);
					while($row = mysqli_fetch_assoc($query_barcode)){
					?>
						<tr>
							<td><?php echo $row['barcode']; ?></td>
							<td><?php echo $row['start_date']; ?></td>
							<td><?php echo $row['end_date']; ?></td>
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
 </div>
</div>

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
	  header("location:../../../index.php");
  }
?>

</body>
</html>
