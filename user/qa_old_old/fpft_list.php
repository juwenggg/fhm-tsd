<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="qa"){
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
<link rel="stylesheet" href="css/jquery.dataTables.min.css" />
<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
<style>.table tbody tr:hover td, .table tbody tr:hover th {
    background-color: #eeeeea;
}</style>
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
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>FPFT LIST</h5>
          </div>
          <div class="widget-content">
			<table class="table table-bordered data-table">
                  <thead>
                    <tr>
					  <th>SO NUMBER</th>
                      <th>ITEM NUMBER</th>
                      <th>PANEL DESCRIPTION</th>
                      <th>PRODUCT LINE</th>
                      <th>SECTION</th>
                      <th>ITEM QUANTITY</th>
                      <th>MFG FINISHED QTY</th>
                      <th>MFG FINISHED DATE</th>
                      <th>FPFT ACTUAL QTY</th>
					  <th></th>
                     </tr>
                  </thead>
                 <tbody id="results">
                 <?php
						$sql_item = "
								SELECT 	
									f.`fpft_id`,f.fpft_actual,f.item_number,f.so_number,i.`qty`,i.`delivery_date`,i.`section`,i.`panel_desc`,i.`prod_line`,s.`cust_name`,s.`prject_name`
								FROM
									fpft f
								LEFT JOIN
									item i
								ON
									f.`item_number` = i.`item_number` AND f.`so_number` = i.`so_number`
								LEFT JOIN
									so_number s
								ON
									i.`so_number` = s.`so_number`
								WHERE 
									f.is_dr = 'no' AND s.`status` = 'pending' AND i.`status` = 'pending' AND f.so_number = '$sonum'
						
						";
						$result_item = mysqli_query($con,$sql_item);
						if(mysqli_num_rows($result_item)>0){
							while($row_so = mysqli_fetch_assoc($result_item)){
								$mfgActual = selectMfgActual($con,$row_so['item_number'],$row_so['so_number']);
								$fpftAcutal = selectFpftActual($con,$row_so['item_number'],$row_so['so_number']);
								
						?>
                        	<tr id="fpft_items<?php echo $row_so['fpft_id']; ?>" <?php if($row_so['qty']!=$fpftAcutal){ ?>style="background-color:#fc8f85;" <?php } ?>>
								<td><?php echo $row_so['so_number']; ?></td>
                                <td><?php echo $row_so['item_number']; ?></td>
                                <td><?php echo strtoupper($row_so['panel_desc']); ?></td>
                                <td><?php echo $row_so['prod_line']; ?></td>
                                <td><?php echo $row_so['section']; ?></td>
                                <td><?php echo $row_so['qty']; ?></td>
                                <td><?php echo $mfgActual = ($mfgActual!=0)?$mfgActual:'0'; ?></td>
                                <td><?php echo mfgDateFab($con,$row_so['item_number'],$row_so['so_number']) ?></td>
                                <td id="actual_qty<?php echo $row_so['item_number']; ?>"><?php echo $fpftAcutal = ($fpftAcutal!=0)?$fpftAcutal:'0';  ?></td>
								<td>
									<a class="btn btn-danger" onclick="deleteFpft('<?php echo $row_so['fpft_id']; ?>')">
										<span class="icon icon-trash"></span>
									</a>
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
<script src="js/matrix.tables.js"></script>

<script>
	function deleteFpft(fpft_id){
		var conf = confirm("Are you sure you want to delete this?")
		if(conf){
			$('#fpft_items'+fpft_id).hide('slow');
			$.ajax({
				type:"POST",
				url:"process/deleteFpft.php",
				data:{fpft_id:fpft_id},
				success:function(data){
					if(data){
						$('#fpft_items'+fpft_id).hide('slow');
					}
								
				}
			})
		}
		
		
	}
</script>

<?php
  }else{
	  header("location:../index.php");
  }
?>

</body>
</html>
