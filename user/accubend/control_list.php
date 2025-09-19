<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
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
          <h5>LIST OF CONTROL NUMBER THAT HAS BEEN DONE</h5>
        </div>
      <div class="row-fluid">
   	  <div class="widget-content" >
          <div class="row-fluid">
            <div class="span12">
               <div class="widget-content">
				<form action="list_of_control.php" method="post" class="form-horizontal" >
                <div class="control-group">
                  <label class="control-label">SELECT CONTROL NUMBER :</label>
                  <div class="controls">
                    <select name="ctrl_num" id="ctrl_num" class="span5">
                    	<option>---------------------SELECT CONTROL--------------------</option>
                    <?php
						$sql_getSo = "Select ctrl_num  from control_number WHERE ctrl_status = 'ok' GROUP BY ctrl_num";
						$result = mysqli_query($con,$sql_getSo);
						if(mysqli_num_rows($result)>0){
							while($row = mysqli_fetch_assoc($result)){
					?>
                        	<option value="<?php echo  $row['ctrl_num']; ?>"><?php echo $row['ctrl_num']; ?></option>
                     <?php
							}
						}
                        ?>
                    </select>
                    </form>
                      <p id="errorlogs"></p>
                  </div>
                </div>
              </div>
       		 </div>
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
                                      <th>SO NUMBER</th>
                                      <th>ITEM NUMBER</th>
                                      <th>SECTION</th>
                                      <th>PANEL DESCRIPTION</th>
                                      <th>PRODUCTION LINE</th>
                                      <th>LCF</th>
                                      <th>MFG DATE APPROVED</th>
                                      <th>DATE ACCEPTED</th>
                                      <th>DATE FINISHED</th>
                                    </tr>
                                  </thead>
                                  <tbody id="results">
                                  </tbody>
                                  </table>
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
<script>
	$(document).ready(function(){
		$("#ctrl_num").change(function(){
			var ctrl_num = $("#ctrl_num").val();
			$('#results').html("");
			$.ajax({
				type:"POST",
				url:"process/control_list.php",
				data:{ctrl_num:ctrl_num},
				success:function(data){
					$('#results').append(data);
					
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
