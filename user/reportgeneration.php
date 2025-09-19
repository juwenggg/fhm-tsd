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

<div id="content">
  <div id="content-header">
	<?php include("include/home.php")?>
  </div>
  <!--breadcrumbs-->
  <div class="container-fluid">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>CREATE REPORT</h5>
          </div>
          <div class="widget-content">
			 <form action="#" method="get" class="form-horizontal">
            <div class="control-group">
              <label class="control-label">SO NUMBER</label>
              <div class="controls">
                <input type="text" class="span6" id="so_number" name="so_number" />
              </div>
            </div>
            <div class="control-group">
              <label class="control-label">Section</label>
              <div class="controls">
                <select id="selsection" name="selsection" class="span6">
                  <option value="spro">SPRO</option>
                  <option value="gpro">GPRO</option>
                  
                </select>
              </div>
            </div>
            <div class="control-group">
              <label class="control-label">Status</label>
              <div class="controls">
                 <select id="selstatus" name="selstatus" class="span6">
                  <option value="pending">PENDING</option>
                  <option value="delivered">DELIVERED</option>
                  
                </select>
              </div>
            </div>
			<div class="control-group">
              <label class="control-label">MONTH FROM</label>
              <div class="controls">
                 <select id="monthfrom" name="monthfrom" class="span6 "  disabled> 
                  <option value="pending">PENDING</option>
                  <option value="delivered">DELIVERED</option>
                  
                </select>
              </div>
            </div>
			<div class="control-group">
              <label class="control-label">MONTH TO</label>
              <div class="controls">
                 <select id="monthto" name="monthto" class="span6"  disabled>
                  <option value="pending">PENDING</option>
                  <option value="delivered">DELIVERED</option>
                  
                </select>
              </div>
            </div>
			<div class="control-group">
              <label class="control-label">YEAR FROM</label>
              <div class="controls">
                 <select id="yfrom" name="yfrom" class="span6 "  disabled>
                  <option value="pending">PENDING</option>
                  <option value="delivered">DELIVERED</option>
                  
                </select>
              </div>
            </div>
			<div class="control-group">
              <label class="control-label">YEAR TO</label>
              <div class="controls">
                 <select id="yto" name="yto" class="span6"  disabled>
                  <option value="pending">PENDING</option>
                  <option value="delivered">DELIVERED</option>
                  
                </select>
              </div>
            </div>
            
            
            <div class="form-actions">
              <button type="submit" class="btn btn-success"  id="btn_generate">GENERATE</button>
            </div>
          </form>
         
	
		  </div>
        </div>
     </div>
    </div> 

				<div class="row-fluid">
					<div class="span12">
					 <div class="widget-box">
                      <div class="widget-title"> <span class="icon"><i class="icon-download-alt"></i></span>
                        <h5>RESULT</h5>
                      </div>
                      <div class="widget-content">
                         
                        </div>
                      </div>
					</div>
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

<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/jquery.dataTables.min.js"></script> 
<script src="js/matrix.js"></script> 
<script src="js/matrix.tables.js"></script>
<script>
	
	$(document).ready(function(){
		
		$('#selstatus').change(function(){
			if($(this).val()=="delivered"){
				$('#monthfrom').removeAttr('disabled');
				/*$('#monthto').removeAttr('disabled');
				$('#yfrom').removeAttr('disabled');
				$('#yto').removeAttr('disabled');
				*/
			}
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
