<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){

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
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
          <h5>LIST OF DELIVERED ITEMS</h5>
        </div>
     <div class="row-fluid">
   	  <div class="widget-content" >
          <div class="row-fluid">
            <div class="span12">
				<table class="table table-bordered table-striped data-table">
                  <thead>
                    <tr>
                      <th>DR NUMBER</th>
                      <th>DR DATE</th>
                      <th>DR QTY</th>
                      <th>SO NUMBER</th>
                      <th>CUSTOMER NAME</th>
                      <th>PROJECT NAME</th>
                      <th>ITEM NUMBER</th>
                      <th>ACCOUNTING STATUS</th>
                      <th>DATE APPROVED</th>
                      <th>APPROVED BY</th>
                      <th>DELIVERED DATE</th>
                    </tr>
                  </thead>
                 <tbody id="results">
                 <?php
                  		$sql = "Select d.*,dr.*,so.* from delivery AS d  LEFT JOIN delivery_receipt AS dr ON d.dr_num = dr.dr_number LEFT JOIN so_number AS so ON dr.so_number = so.so_number GROUP BY dr.`delivery_id`";
						$result_select = mysqli_query($con,$sql);
						if(mysqli_num_rows($result_select)>0){
							while($row_select = mysqli_fetch_assoc($result_select)){
						?>
                        <tr>
                        		<td><?php echo $row_select['dr_num']; ?></td>
                                <td><?php echo $row_select['dr_date']; ?></td>
                                <td><?php echo $row_select['dr_qty']; ?></td>
                                <td><?php echo $row_select['so_number']; ?></td>
                                <td><?php echo $row_select['cust_name']; ?></td>
                                <td><?php echo $row_select['prject_name']; ?></td>
                                <td><?php echo $row_select['item_number']; ?></td>
                                <td><?php echo ($row_select['is_approved']=='yes')?'Approved':'For Approval'; ?></td>
                                <td><?php echo $row_select['date_approved']; ?></td>
                                <td><?php echo ucfirst($row_select['approved_by']); ?></td>
                                 <td><?php echo $row_select['date']; ?></td>
                                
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
