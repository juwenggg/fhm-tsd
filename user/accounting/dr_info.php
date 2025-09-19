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

?>
<!--close-top-Header-menu-->

<!--sidebar-menu-->
<?php
	include("include/sidebar.php");
	include("include/functions.php");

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
  
<!--End-Action boxes-->    

<!--Chart-box-->    
    <div class="row-fluid">
      <div class="widget-box">
       
     <div class="row-fluid">
   	  <div class="widget-content" >
          <div class="row-fluid">
            <div class="span12">
				 <div class="widget-title"> <span class="icon"> <i class="icon-briefcase"></i> </span>
            <h5 >DETAILS </h5>
          </div>
          <div class="widget-content">
            <div class="row-fluid">
              <div class="span6">
                <table class="">
                  <tbody>
                    <tr>
                      <td><h4>DR NUMBER : <?php echo $_GET['dr_number']; ?></h4></td>
                    </tr>
                   
                  </tbody>
                </table>
              </div>
              <div class="span6">
                <table class="table table-bordered table-invoice">
                  <tbody>
                    <tr>
                    <tr>
                      <td class="width30">So Number</td>
                      <td class="width70"><strong><?php echo $_GET['so']; ?></strong></td>
                    </tr>
                    <tr>
                      <td>DR Date:</td>
                      <td><strong><?php echo  $_GET['date']  ?></strong></td>
                    </tr>
                    <tr>
                    
                  </tr>
                    </tbody>
                  
                </table>
              </div>
            </div>
            <div class="row-fluid">
              <div class="span12">
                <table class="table table-bordered table-invoice-full">
                  <thead>
                    <tr>
                      <th class="head0">ITEM NO</th>
                      <th class="head1">PANEL Desc</th>
                       <th class="head1">PROD LINE</th>
                        <th class="head1">SECTION</th>
                         <th class="head1">LCF</th>
                      <th class="head0 right">Qty</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php
				  	$dr_number = $_GET['dr_number'];
				  	$sql = "Select d.*,s.* from delivery_receipt As d LEFT JOIN so_number AS s ON d.so_number = s.so_number and d.is_approved = 'no' WHERE d.dr_number ='$dr_number' ";
						$result_select = mysqli_query($con,$sql);
						if(mysqli_num_rows($result_select)>0){
							while($row_select = mysqli_fetch_assoc($result_select)){
					?>
                    <tr>
                      <td><?php echo $row_select['item_number']; ?></td>
                      <td><?php echo getItemDetail($con,'panel_desc',$row_select['item_number'],$_GET['so']); ?></td>
                       <td><?php echo getItemDetail($con,'prod_line',$row_select['item_number'],$_GET['so']); ?></td>
                        <td><?php echo getItemDetail($con,'section',$row_select['item_number'],$_GET['so']); ?></td>
                         <td><?php echo getItemDetail($con,'lcf',$row_select['item_number'],$_GET['so']); ?></td>
                      <td class="right"><?php echo $row_select['dr_qty']; ?></td>
                     </tr>
                   <?php 
							}
						}
				   ?>
                  </tbody>
                </table>
                <table class="table table-bordered table-invoice-full">
                  
                </table>
                <div class="pull-right">
                  
                  <a class="btn btn-primary  pull-right" href="index.php">BACK TO DR NUMBER</a> </div>
				  <a class="btn btn-info  pull-right" href="sales_invoice.php">BACK TO SALES INVOICE</a> </div>
              </div>
            </div>
          </div>
         </div>
      
             		 
         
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

<?php

}else{
	  header("location:../index.php");
  }
?>

</body>
</html>
