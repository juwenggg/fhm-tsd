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
 <h5>List Reference Number</h5>
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
        
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>List Of Sales Order</h5>
            		
          </div>
          <div class="widget-content">
				<form action="" method="post" class="form-horizontal" >
                <div class="control-group">
                  <label class="control-label">List Of Reference Number :</label>
                  <div class="controls">
                    <select name="ref_number" id="ref_number" class="span3">
                    	<option value="0">----------------------------------</option>
                    
                    <?php
						$sql_getSo = "Select ref_num from approved_item GROUP BY ref_num ";
						$result = mysqli_query($con,$sql_getSo);
						if(mysqli_num_rows($result)>0){
							while($row = mysqli_fetch_assoc($result)){
					?>
                        	<option value="<?php echo $row['ref_num'] ?>"><?php echo $row['ref_num'] ?></option>
                     <?php
							}
						}
                        ?>
                    </select>
                  </div>
                </form>
                
        </div>
      
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
            <h5>LIST OF ITEMS</h5>
          </div>
          <div class="widget-content nopadding">
           	<table class="table table-bordered table-striped">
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
                  <th>PDF FILE</th>
                </tr>
              </thead>
             
               <tbody id="results">
                      
               </tbody>
            
            </table>
           
      </div>
   <div class="container-fluid" id="error500">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>Error 500</h5>
          </div>
          <div class="widget-content">
            <div class="error_ex">
              <h1>500</h1>
              <h3>Something is wrong here. Method not allowed!</h3>
              <p>Access to this page is forbidden</p>
          </div>
        </div>
      </div>
    </div>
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
	$(document).ready(function(){
		$('#error500').hide();
		$("#ref_number").change(function(){
			var ref_number = $("#ref_number").val();
			$('#results').html("")
			$.ajax({
				type:"POST",
				url:"process/selectReference.php",
				data:{ref_number:ref_number},
				success:function(data){
					if(data==0){
						$('#error500').show();
					}else{
						$('#results').html("");
						$('#results').append(data);
						$('#error500').hide();
					}
				
				}
			})
			
		})
	})
	
</script>

<?php
  }else{
	  header("location:../index.php");
  }
?>

</body>
</html>
