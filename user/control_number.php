
<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="cad"){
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
<?php
	include("include/content-header.php");

?>
<!--breadcrumbs-->
  <div class="container-fluid">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>VIEW SO DETAILS</h5>
            		
          </div>
          <div class="widget-content">
 				<form action="#" method="post" class="form-horizontal"  >
            	<div class="control-group">
                  <label class="control-label">Select So Number</label>
                   <div class="controls">
                    <select name="control_number" id="control_number" class="span2">
                    	<option value="">----------------------------------</option>
                    
                    <?php
						$sql_getSo = "Select ctrl_num from control_number GROUP BY  ctrl_num ";
						$result = mysqli_query($con,$sql_getSo);
						if(mysqli_num_rows($result)>0){
							while($row = mysqli_fetch_assoc($result)){
					?>
                        	<option value="<?php echo$row['ctrl_num']; ?>"><?php echo $row['ctrl_num']; ?></option>
                     <?php
							}
						}
                        ?>
                    </select>
                  </div>
                </div>
                  
               
                <div class="form-actions">
                  <button type="button"  id="btn_submit" name="btn_submit" class="btn btn-success">SUBMIT</button>
                  <a href="tsd.php" class="btn btn-info" >Back To Home</a>
                </div>
                 <p id="errorlogs"></p>
              </form>
				</div>
                
        </div>
      </div>
    </div>
    
  <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
            <h5>LIST OF SO NUMBER AND ITEMS</h5>
          </div>
          <div class="widget-content nopadding">
           	<table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>SO NUMBER</th>
                  <th>ITEM NUMBER</th>
                  <th>SECTION</th>
                  <th>ITEM QUANTITY</th>
                  <th>PRODUCT LINE</th>
                  <th>LCF</th>
                  <th>DRAW BY</th>
                  <th>DATE UPLOADED</th>
                  <th>MFG DATE APPROVED</th>
                  <th>ACCUBEND DATE APPROVED</th>
                  <th>ACCUBEND FINISHED DATE/STATUS</th>
                </tr>
              </thead>
             
               <tbody id="results">
                      
                      </tbody>
              
            </table>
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
  <div id="footer" class="span12"><a href="index.php">Fujihaya Electric  </a> </div>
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
<script src="js/bootstrap.min.js"></script>
<script>
	$(document).ready(function(){
		$('#btn_submit').click(function(){
			var control_number = $("#control_number").val();
			$.ajax({
				type:"POST",
				url:"process/control_liist.php",
				data:{control_number:control_number},
				success:function(data){
					$('#results').append(data);
					$('#btn_submit').attr('disabled','disabled');
				}
			})
		})
		$("#control_number").change(function(){
			$('#results').html("");
			$('#btn_submit').removeAttr('disabled','disabled');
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
