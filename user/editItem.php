<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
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
  <h1><a href="index.php">Dashbaord</a></h1>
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
<div id="content">
<!--breadcrumbs-->
  <div class="container-fluid">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>Add Item on Sales Order</h5>
          </div>
          
<div class="widget-content">
<?php
if(isset($_GET['sonum'])&&isset($_GET['item_num'])){
	$_SESSION['so_number'] = $_GET['sonum'];
	$item_num = stripslashes($_GET['item_num']);
	$so_number = $_SESSION['so_number'];
	$sql_readItem = "Select * from item WHERE (item_number='$item_num' and so_number='$so_number')";
	$result = mysqli_query($con,$sql_readItem);
	if(mysqli_num_rows($result)>0){
		while($row = mysqli_fetch_assoc($result)){
	
?>

            	 <form action="#" method="post" class="form-horizontal" >
                <div class="control-group">
                  <label class="control-label">SO NUMBER:</label>
                  <div class="controls">
                    <input type="text" id="sonum" name="sonum" class="span3" value="<?php echo $_SESSION['so_number'];
			   ?>" readonly/>
                    <p id="error"></p>
                  </div>
                </div>
                <div class="control-group">
                  <label class="control-label">ITEM NUMBER</label>
                  <div class="controls">
                    	<input type="text" id="item_num" name="item_num" class="span3" value="<?php echo $row['item_number']; ?>"   readonly  />
                        <p id="error1"></p>
                  </div>
                </div>
               
                  <div class="control-group">
                  <label class="control-label">LCF</label>
                  <div class="controls">
                    <select name="lcf" id="lcf" class="span3">
						<option value="<?php echo $row['lcf'] ?>"><?php  
							if($row['lcf']==65){
								echo '65(4-6weeks)';
							}else{
								echo '72(8-12weeks)';
							}
						
						
						?>
						</option>
                        <option value="65">65(4-6weeks)</option>
                        <option value="72">72(8-12weeks)</option>
						<option value="70">70(8-12weeks)</option>
                        <option value="78">78(4-6weeks)</option>
						<option value="85">85(4-6weeks)</option>
                    </select>
                  </div>
                </div>
               
                  <div class="control-group">
                  <label class="control-label">PANEL DESCRIPTION</label>
                  <div class="controls">
                  	<input type="text" id="desc" name="desc" class="span3" value="<?php echo $row['panel_desc'] ?>"  />
                  </div>
                </div>
                
                <div class="control-group">
                  <label class="control-label">QUANTITY</label>
                  <div class="controls">
                    	<input type="text" id="item_qty" name="item_qty" class="span3" value="<?php echo $row['qty'] ?>"  />
                  </div>
                </div>
           		<div class="control-group">
                  <label class="control-label">UNIT PRICE</label>
                  <div class="controls">
                    	<input type="text" id="unit_price" name="unit_price" class="span3" value="<?php echo $row['unit_price'] ?>"/>
                  </div>
                </div>
               
                <div class="form-actions">
                  <button type="button"  id="update" name="update"class="btn btn-success">UPDATE</button>
                </div>
                 <p id="statusok"></p>
              </form>
              <?php
		}
	}
			
}
			  ?>
             <a href="index.php" class="icon icon-home">BACK TO HOME</a>
        </div>
      </div>
    </div>
    
  
  </div>
  
    
  
     <div class="span5">
       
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
<script>
$(document).ready(function(e) {
$('#update').click(function(){
	  var sonum = $('#sonum').val();
	  var item_num = $('#item_num').val();
	  var lcf = $('#lcf').val();
	  var desc = $('#desc').val();
	  var item_qty = $('#item_qty').val();
	  var unit_price = $('#unit_price').val();
	  $.ajax({
		  type:"POST",
		  url:"process/itemEdited.php",
		  data:{ sonum:sonum,
				 item_num:item_num,
				 lcf:lcf,
				 desc:desc,
				 item_qty:item_qty,
				 unit_price:unit_price,
			  },
		  success:function(data){
			  if(data==1){
				 alert("Successfully Updated!");
				 location.reload(true);
			  }
		  }
	  })	
  })
});		
</script>
<?php
  }else{
	  header("location:../index.php");
  }
?>

</body>
</html>
