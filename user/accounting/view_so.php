<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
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
  <h1></h1>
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
                      <th>ITEM NUMBER</th>
                      <th>PANEL DESCRIPTION</th>
                      <th>PRODUCTION LINE</th>
                      <th>SECTION</th>
                      <th>LCF</th>
                      <th>ITEM QUANTITY</th>
                      <th>DR NUMBER</th>
                      <th>DR DATE</th>
                      <th>DR QTY</th>
                      <th>SALES INVOICE NUMBER</th>
                      <th>DATE</th>
                      <th>ACCOUTANT</th>
                    </tr>
                  </thead>
                 <tbody id="results">
                 	<tr>
                 <?php
						$sql_item = "Select si.*, dr.* FROM sales_invoice AS sI
									 LEFT JOIN delivery_receipt AS dr ON si.dr_number = dr.dr_number
									 WHERE dr.so_number = '$sonum'
									 ;  
						;
							
						";
						$result_item = mysqli_query($con,$sql_item);
						if(mysqli_num_rows($result_item)>0){
							while($row_so = mysqli_fetch_assoc($result_item)){
						?>
                        	<td><?php echo $row_so['item_number']; ?></td>
                            <td><?php echo getItemDetails($con,'panel_desc',$row_so['item_number']); ?></td>
                            <td><?php echo getItemDetails($con,'prod_line',$row_so['item_number']); ?></td>
                            <td><?php echo getItemDetails($con,'section',$row_so['item_number']); ?></td>
                            <td><?php echo getItemDetails($con,'lcf',$row_so['item_number']); ?></td>
                            <td><?php echo getItemDetails($con,'qty',$row_so['item_number']); ?></td>
                            <td><?php echo $row_so['dr_number']; ?></td>
                            <td><?php echo $row_so['dr_date']; ?></td>
                            <td><?php echo $row_so['dr_qty']; ?></td>
                            <td><?php echo $row_so['si_number']; ?></td>
                            <td><?php echo $row_so['si_date']; ?></td>
                            <td><?php echo $row_so['accountant']; ?></td>
                        </tr>	
                   <?php
				   			}
						}else{
					?>
                    		<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                            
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
<script src="js/matrix.tables.js"></script>>
<?php
  }else{
	  header("location:../index.php");
  }
?>

</body>
</html>
