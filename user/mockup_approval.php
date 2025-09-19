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
                  <th>DATE DELIVERED</th>
                  <th>ACTION</th>
                </tr>
              </thead>
             
               <tbody>
               	<tr>
               	<?php
					$sql = "SELECT i.*,d.date FROM item AS i
							LEFT JOIN delivery AS d ON i.item_number = d.item_number and i.so_number = d.so_number WHERE i.is_mockup = 'yes' and d.ismockup_approve = 'no' 
							";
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
                            <td>
                            	<input type="button" id="approved" value="Approved" class="btn btn-primary" onClick="approve('<?php echo  $row['so_number']; ?>','<?php echo $row['item_number']; ?>')">
                                <input type="hidden" id="itemqty<?php echo $row['item_number']; ?>" value="<?php echo $row['qty']; ?>">
                            </td>
                            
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
<script>
	function approve(so,items){
		var item_num = parseInt(items.replace('-m'));
		var qty = $('#itemqty'+items).val();
		$.ajax({
			type:'post',
			url:'process/getItemValue.php',
			data:{so:so,item_num:item_num},
			cache: false,
			success:function(data){
				if(data){
					var item_qty = data;
					var total = parseInt(item_qty) - parseInt(qty);
					$.ajax({
						type:'post',
						url:'process/updateMockup.php',
						data:{so:so,item_num:item_num,total:total,items:items,qty:qty},
						cache: false,
						success:function(data){
							if(data==1){
								alert("Successfully Submitted!");
								location.reload(true);
							}else{
								alert(data);
							}
						},
						beforeSend:function(){
							
						}
					})
				}
			}	
		})
		
		
		
	}
</script>


<?php
  }else{
	  header("location:../index.php");
  }
?>

</body>
</html>
