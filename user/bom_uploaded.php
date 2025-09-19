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
	function getUser($con,$userid){
		$sql_checkSo = "Select username from user  WHERE user_id = '$userid'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];
	}

?>
<div id="content">
<div id="content-header">
	<?php include("include/home.php")?>
  </div>
 <div class="container-fluid">
 <center><h5><a href="bom_uploaded.php">BOM</a> | <a href="bom_add_deduct.php">BOM with ADDETIVE/ DEDUCTIVE</a></h5></center>
   <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
         <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
            <h5>LIST OF BOM	</h5>
          </div>
          <div class="widget-content nopadding">
           	<table class="table table-bordered table-striped data-table">
              <thead>
                <tr>
                  <th>SO NUMBER</th>
                  <th>ITEM NUMBER</th>
                  <th>BOM DATE</th>
                  <th>BOM FILE</th>
                  <th>UPLOADED BY</th>
                  <th>STATUS</th>
                  <th>DATE ACCEPTED</th>
                  <th>ACTION</th>
                 </tr>
              </thead>
              <tbody>
               	<?php
					$sql = "SELECT b.* FROM bom b LEFT JOIN so_number s ON b.so_number = s.so_number WHERE b.isAdd_Dec = 'no' AND s.status = 'pending'";
					$result = mysqli_query($con,$sql);
					$count = mysqli_num_rows($result);
					if($count!=0){
						while($row = mysqli_fetch_assoc($result)){
				?>
                		<tr>
                        	<td><?php echo $row['so_number'] ?></td>
                            <td><?php echo $row['item_number'] ?></td>
                            <td><?php echo $row['bom_date'] ?></td>
                            <td><a class="btn btn-mini btn-info" id="boc_file<?php echo $row['bom_id'] ?>" onClick="viewBoc('<?php echo $row['bom_id'] ?>')"><?php echo $row['bom_file'] ?></a></td>
                            <td><?php echo strtoupper(getUser($con,$row['bom_user'])) ?></td>
                            <td><?php echo $status = ($row['is_accept']=='yes')?'Accepted':'Pending' ?></td>
                            <td><?php echo $row['date_accepted'] ?></td>
                            <td>
                            	<?php if($row['is_accept']=='no'){
										if($_SESSION['id']==$row['bom_user']){
									 ?>
                            			<a id="bom_data" class="icon icon-trash btn btn-danger" onClick="deleteBoc(<?php echo $row['bom_id'] ?>,'<?php echo $row['bom_file'] ?>','<?php echo $row['so_number'] ?>','<?php echo $row['item_number'] ?>')"></a>
                                <?php
										}
								} 
								?>
                            </td>	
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
<script>
	function viewBoc(boc_id){
			var files = $('#boc_file'+boc_id).html();
			window.open("view_bom.php?filename="+files);
	}
	function deleteBoc(id_value,files,so_number,item_number){
			var boc_id = $('#bom_data'+id_value)
			var a = confirm("Are you sure you want to delete this ?");
			if(a==true){
				$.ajax({
					type:'post',
					url:'process/deleteBom.php',
					data:{id_value:id_value,files:files,so_number:so_number,item_number:item_number},
					success:function(data){
							alert("Successfully Deleted!");
							location.reload(true);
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
