<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){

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
	function getUser($con,$userid){
		$sql_checkSo = "Select username from user  WHERE user_id = '$userid'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];
	}
	function getDeliveryWeek($con,$so,$items){
		$sql_checkSo = "Select edw,delivery_date from item  WHERE item_number ='$items' and so_number = '$so'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0].'th Week ('.$row[1].' )';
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
          <h5>LIST OF BOM ADDETIVE / DEDUCTIVE UPLLOADED</h5>
        </div>
     <div class="row-fluid">
      <div class="span12">
   	  <div class="widget-content" >
          <div class="row-fluid">
            
				 <table id="mytable" class="table table-bordered table-striped data-table">
                  <thead>
                    <tr>
                      <th>SO NUMBER</th>
                      <th>PROJECT NAME</th>
                      <th>CUSTOMER NAME</th>
                      <th>ITEM NUMBER</th>
                      <th>ESTIMATED DELIVERY DATE</th>
                      <th>BOC FILE</th>
                      <th>BOC DATE</th>
                      <th>MO NUMBER</th>
                      <th>BOC IN CHARGE</th>
                      <th>ACTION</th>
                    </tr>
                  </thead>
                 <tbody>
                 	<?php 
						$sql = "Select b.*,s.prject_name,s.cust_name from bom b
								left join so_number s ON b.so_number = s.so_number 
								WHERE isAdd_Dec = 'yes' and isAdd_Dec_accept = 'no'
								and s.status = 'pending'";
						$result = mysqli_query($con,$sql);
						$count = mysqli_num_rows($result);
						if($count!=0){
							while($row = mysqli_fetch_assoc($result)){
								$so_number = $row['so_number'];
								$item_number = $row['item_number'];
						?>
                        	<tr id="tbl_ad<?php echo $row['bom_id'] ?>">	
                                <td><?php echo $row['so_number'] ?></td>
                                <td><?php echo $row['prject_name'] ?></td>
                                <td><?php echo $row['cust_name'] ?></td>
                                <td><?php echo $row['item_number'] ?></td>
                                <td><?php echo getDeliveryWeek($con,$row['so_number'],$row['item_number']); ?></td>
                                <td><a id="upload<?php echo $row['so_number'].$row['item_number']; ?>" onClick="viewpdf('<?php echo $row['so_number'] ?>','<?php echo $row['item_number']; ?>')" class="btn btn-primary span11" href="#"><?php echo $row['bom_file'] ?></a></td>
                                <td><?php echo $row['bom_date'] ?></td>
                                <td>
                                	 <?php
										$sql_checkSo = "Select mo_number from mo_number WHERE so_number = '$so_number' and item_number = '$item_number'";
										$results = mysqli_query($con,$sql_checkSo);
										$row1 = mysqli_fetch_row($results);
										echo strtoupper($row1[0]);
									?>
                                </td>
                                <td><?php echo strtoupper(getUser($con,$row['bom_user'])) ?></td>
                                <td><a  class="btn btn-danger" onClick="accept('<?php echo $row['so_number'] ?>','<?php echo $row['item_number']; ?>','<?php echo $row1[0]; ?>','<?php echo $row['bom_id'] ?>')">ACCEPT</a></td>
                           </tr>
                     <?php    		
							}
						}
								
						
					
						?>
                 <tbody>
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

<script src="js/matrix.js"></script> 
<script src="js/matrix.tables.js"></script>
<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/jquery.dataTables.min.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script>
	function viewpdf(so,items){
			var files = $('#upload'+so+items).html();
			window.open("view_upload.php?filename="+files);
	}
	function accept(so,items,mo_number,bom_id){
			var so_number = so;
			var item_number = items;
			var mo_number =mo_number;
			var a = confirm("Confirm "+mo_number.toUpperCase() + '?')
			if(a==true){
				$.ajax({
					type:'post',
					url:'process/updateBomAddDeductive.php',
					data:{so_number:so_number,item_number:item_number},
					success:function(data){
						if(data==1){
							alert("Successfully Accepted!");
							window.open('mo.php?mo_number='+mo_number);
							$('#tbl_ad'+bom_id).hide('slow');
							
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
