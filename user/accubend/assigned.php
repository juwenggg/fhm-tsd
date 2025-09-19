<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend"){
	  include("include/cookie.php");
	  include("include/functions.php");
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
    <div id="breadcrumb"> <a href="index.php" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
  </div>
<!--End-breadcrumbs-->


  <div class="container-fluid">
	<!--Action boxes-->  
		<?php include("include/quick_action.php"); ?>
	<!--End-Action boxes-->    

<!--Chart-box--> 
<?php
	if(isset($_GET['so_num'])&&isset($_GET['ctrl_number'])){
		$sonum = $_GET['so_num'];
		$ctrl_number = $_GET['ctrl_number']; 
?> 
 <div class="container-fluid">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>ASSIGNING OF CONTROL NUMBER</h5>
            		
          </div>
          <div class="widget-content">
 
				<form action="process/insert_assign.php" method="post" id="insert" class="form-horizontal" enctype="multipart/form-data" >
                <div class="control-group">
                 <div class="control-group">
                  <label class="control-label">So Number</label>
                  <div class="controls">
                    	<span class="add-on bg_lg"></span><input type="text" id="so_num" name="so_num" value="<?php echo $sonum ?>" readonly />
                  </div>
                </div>
                  <div class="control-group">
                  <label class="control-label">Control Number</label>
                  <div class="controls">
                    	<span class="add-on bg_lg"></span><input type="text" id="ctrl_num" name="ctrl_num" value="<?php echo $ctrl_number  ?>" readonly />
                  </div>
                </div>
                <div class="control-group">
                  <label class="control-label">Date Assign</label>
                  <div class="controls">
                    	<span class="add-on bg_lg"></span><input type="text" id="date" name="date" value="<?php echo date('y-m-d')  ?>" readonly />
                  </div>
                </div>
                <div class="control-group">
                  <label class="control-label">PERSON IN CHARGE :</label>
                  <div class="controls">
                    	<span class="add-on bg_lg"></span><input type="text" id="person" name="person"/>
                  </div>
                </div>
                 <div class="control-group">
                  <label class="control-label">MACHINE :</label>
                  <div class="controls">
                    	<span class="add-on bg_lg"></span>
                        <select id="machine" name="machine" class="span3">
                        	<option value="tc2020">TC2020</option>
                            <option value="amada1">AMADA 1</option>
                            <option value="amada2">AMADA 2</option>
                            <option value="tailift">TAILIFT</option>
                        </select>
                  </div>
                </div>
                <p id="error"></p>
                <input class="btn btn-primary btn-large" type="submit" name="btn_assign" id="btn_assign" value="ASSIGN">
              	<a href="control_number.php" class="btn btn-info  icon  icon-step-backward">  BACK TO LIST OF ACCEPTED CONTROL NUMBER</a>
             </form>
      </div>
    </div>


      
    </div>
  </div>
</div>
</div>
<!--End-breadcrumbs-->
<hr/>
   
<!--end-main-container-part-->

<!--Footer-part-->
<?php
	}else if(isset($_GET['status'])){
		echo '<p>Successfully Assigned</p>'; 
?>
		<a href="control_number.php" class="btn btn-info  icon  icon-step-backward">  BACK TO LIST OF ACCEPTED CONTROL NUMBER</a>
<?php 		
	}
  }else{
	  header("location:../index.php");
  }
?>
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
<script src="js/notification.js"> </script>
<script>
	$(document).ready(function(){
		$('#btn_assign').click(function(){
			var person = $("#person").val();
			if(person==0||person==""){
				$('#error').css({'font-style':'italic','color':'red'});
				$("#error").html("Please type the person in-charge!");
				return false
			}
			return true;
		})
	})
	
</script>



</body>
</html>
