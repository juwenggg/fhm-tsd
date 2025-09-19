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
	function getQty($con,$so,$item){
		$sql1 = "Select qty FROM item WHERE item_number = '$item' and so_number = '$so'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		 return $data[0];
	}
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
          <h5>LIST OF PENDING CONTROL NUMBER</h5>
        </div>
            <div class="row-fluid">
   	  <div class="widget-content" >
          <div class="row-fluid">
            <div class="span12">
            <table id="mytable" class="table table-bordered table-striped ">
                  <thead>
                    <tr>
                      <th>CONTROL NUMBER</th>
                      <th>SO NUMBER</th>
                      <th>PROJECT NAME</th>
                      <th>CUSTOMER NAME</th>
                      <th>ITEM NUMBER</th>
                      <th>QTY</th>
                      <th>VIEW</th>
                    </tr>
                  </thead>
                 <tbody id="results">
                 	<?php
						$sql = "SELECT c.*, s.`cust_name`,s.`prject_name` FROM control_number c
								LEFT JOIN assign_ctrl a ON c.`ctrl_num` = a.`ctrl_number` AND c.`so_number` = a.`so_number`
								LEFT JOIN so_number s ON c.`so_number` = s.`so_number`
								WHERE c.`is_assign` = '1' AND c.`ctrl_status` = 'pending' AND  a.`is_finished` = 'yes' ORDER BY c.ctrl_num ASC";
						$result = mysqli_query($con,$sql);
						$count = mysqli_num_rows($result);
						if($count!=0){
							while($row = mysqli_fetch_assoc($result)){
					?>
                    		<tr>
                            	<td><?php echo  $row['ctrl_num']; ?></td>
                                <td><?php echo  $row['so_number']; ?></td>
                                <td><?php echo  $row['prject_name']; ?></td>
                                <td><?php echo  $row['cust_name']; ?></td>
                                <td><?php echo  $row['item_number']; ?></td>
                                <td><?php echo  getQty($con,$row['so_number'],$row['item_number']); ?></td>
                                <td><a class="btn btn-success span span11" href="viewCtrl_num.php?so_num=<?php echo $row['so_number']?>&&item_number=<?php echo $row['item_number'];?>&&qty=<?php echo  getQty($con,$row['so_number'],$row['item_number']); ?>">View</a></td>
                            </tr>
                    <?php			
							}
						}
					?>
                 </tbody>
                 </table>
              <div class="chart">
              </div>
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

<?php
  }else{
	  header("location:../index.php");
  }
?>

</body>
</html>
