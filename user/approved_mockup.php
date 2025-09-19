<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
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

?>
<!--close-top-Header-menu-->

<!--sidebar-menu-->
<?php
	include("include/sidebar.php");

?>
<div id="content">
<div id="content-header">
  	<?php include("include/home.php")?>
  </div>
 <div class="container-fluid">
   <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
         <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
            <h5>LIST OF MOCK UP ITEMS	</h5>
          </div>
          <div class="widget-content nopadding">
           	<table class="table table-bordered table-striped data-table">
              <thead>
                <tr>
                  <th>SO NUMBER</th>
                  <th>ITEM NUMBER</th>
                  <th>QUANTITY</th>
                  <th>SECTION</th>
                  <th>LCF</th>
                  <th>IUM</th>
                  <th>PANEL DESCRIPTION</th>
                  <th>PRODUCT LINE</th>
                  <th>DATE APPROVED</th>
                </tr>
              </thead>
             
               <tbody>
               	<tr>
               	<?php
					$sql = "Select i.*,d.date from item AS i
							LEFT JOIN approved_mockup As d ON i.item_number = d.item_number and i.so_number = d.so_number
							WHERE is_mockup = 'yes' ";
					$result = mysqli_query($con,$sql);
					if(mysqli_num_rows($result)>0){
						while($row = mysqli_fetch_assoc($result)){
					?>
                    		<td><?php echo $row['so_number']; ?></td>
                            <td><?php echo $row['item_number']; ?></td>
                            <td><?php echo $row['qty']; ?></td>
                            <td><?php echo $row['section']; ?></td>
                            <td><?php echo $row['lcf']; ?></td>
                            <td><?php echo $row['ium']; ?></td>
                            <td><?php echo $row['panel_desc']; ?></td>
                            <td><?php echo $row['prod_line']; ?></td>
                            <td><?php echo $row['date']; ?></td>
                 </tr>             
                <?php   
						}
					}else{
							echo '<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>';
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
