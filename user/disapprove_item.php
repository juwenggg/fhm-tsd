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
 <h5>List Disapprove Items</h5>
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
        
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>List Of Sales Order</h5>
            		
          </div>
          <div class="widget-content">
				<form action="" method="post" class="form-horizontal" >
                <div class="control-group">
                  <label class="control-label">SELECT SO NUMBER :</label>
                  <div class="controls">
                    <select name="so_number" id="so_number" class="span3">
                    	<option value="">----------------------------------</option>
                    
                    <?php
						$sql_getSo = "Select so_number from disapprove_items GROUP BY so_number ";
						$result = mysqli_query($con,$sql_getSo);
						if(mysqli_num_rows($result)>0){
							while($row = mysqli_fetch_assoc($result)){
								$_SESSION['so_num']=$row['so_number'];
					?>
                        	<option value="<?php echo $_SESSION['so_num']; ?>"><?php echo $row['so_number']; ?></option>
                     <?php
							}
						}
                        ?>
                    </select>
                  </div>
                </div>
                  <div class="control-group">
                  <label class="control-label">PROJECT NAME</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span><input type="text" id="project_name" name="project_name" readonly />
                  </div>
                </div>
                 <div class="control-group">
                  <label class="control-label">CUSTOMER NAME</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span><input type="text" id="cust_name" name="cust_name" readonly />
                  </div>
                </div>
               
                <div class="form-actions">
                  <button type="button"  id="btn_submit" name="btn_submit" class="btn btn-success" disabled>SUBMIT</button>
                </div>
                 <p id="errorlogs"></p>
              </form>
        </div>
      </div>
    </div>
<div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
            <h5>LIST OF ITEMS</h5>
          </div>
          <div class="widget-content nopadding">
           	<table class="table table-bordered table-striped">
              <thead>
                <tr>
                	<th>ITEM NUMBER</th>
                  <th>QUANTITY</th>
                  <th>SECTION</th>
                  <th>LCF</th>
                  <th>IUM</th>
                  <th>PANEL DESCRIPTION</th>
                  <th>PRODUCT LINE</th>
                  <th>DATE DISAPPROVED</th>
                  <th>REMARKS</th>
                 
                </tr>
              </thead>
             
               <tbody id="results">
                      
               </tbody>
            
            </table>
           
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
		

		
		$("#so_number").change(function(){
			sonum = $("#so_number").val();
			$('#btn_submit').removeAttr('disabled','disabled');
			$('#results').html("");
			$.ajax({
				type:"POST",
				url:"process/selectProject.php",
				data:{sonum:sonum},
				dataType:"json",
				success:function(data){
					$('#project_name').val(data.project);
					$('#cust_name').val(data.customer);
				}
			})
			
		})
		$('#btn_submit').click(function(){
			sonum = $("#so_number").val();
			$.ajax({
				type:"POST",
				url:"process/disapproveItems.php",
				data:{sonum:sonum},
				success:function(data){
					$('#results').html(data);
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
