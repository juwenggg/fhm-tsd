<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Fujihaya</title>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="css/bootstrap.min.css" />
<link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
<link rel="stylesheet" href="css/fullcalendar.css" />
<link rel="stylesheet" href="css/matrix-style.css" />
<link rel="stylesheet" href="css/matrix-media.css" />
<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
<link rel="stylesheet" href="css/jquery.gritter.css" />
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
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
            <h5>Upload Drawing</h5>
            		
          </div>
          <div class="widget-content">
 
				<form action="process/insertCtrl.php" method="post" class="form-horizontal" enctype="multipart/form-data" >
                <div class="control-group">
                 <div class="control-group">
                  <label class="control-label">So Number</label>
                  <div class="controls">
                    	<span class="add-on bg_lg"></span><input type="text" id="so_num" name="so_num" value="<?php echo $_GET['so_number'] ?>" readonly />
                  </div>
                </div>
                  <label class="control-label">Item Number</label>
                  <div class="controls">
                    	<span class="add-on bg_lg"></span><input type="text" id="item_num" name="item_num" value="<?php echo $_GET['item_number'] ?>" readonly />
                  </div>
                </div>
                <div class="control-group">
                  <label class="control-label">PROJECT TYPE</label>
                  <div class="controls">
                    	<span class="add-on bg_lg"></span><input type="text" id="project_type" name="project_type" value="<?php echo strtoupper($_GET['project_type']);  ?>" readonly />
                       
                  </div>
                </div>
                <div class="control-group">
                  <label class="control-label">Control Number</label>
                  <div class="controls">
                    	<span class="add-on bg_lg"></span><input type="text" id="ctrl_num" name="ctrl_num" />
                        <p id="error"></p>
                  </div>
                </div>
                  <div class="control-group">
                  <label class="control-label">UPLOAD DRAWING</label>
                  <div class="controls">
                    <span></span><input type="file" id="project_name" name="project_name" />
                    <p id="uploaderror"></p>
                  </div>
                </div>
                <div class="control-group">
                  <label class="control-label">UPLOAD DXF FILE(*.rar file only)</label>
                  <div class="controls">
                    <span></span><input type="file" id="dxf_file" name="dxf_file" />
                    <p id="dxferror"></p>
                  </div>
                </div>
                  <div class="control-group">
                  <label class="control-label">REMARKS</label>
                  <div class="controls">
                    <span></span><input type="text" id="remarks" name="remarks" placeholder="optional"  />
                    <p id="uploaderror"></p>
                  </div>
                </div>
           
                 <div class="control-group">
                  <label class="control-label">DRAWING STATUS</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span>
                    <select name="status" id="status">
                    	<option value="partial">PARTIAL</option>
                        <option value="complete">COMPLETE</option>
                        <option value="cp">COMPLETE OF PARTIAL</option>
                        <option value="error">ERROR</option>
                        <option value="rework">REWORK</option>	
                    </select>
                  </div>
                  </div>
                  <div class="control-group">
                  <label class="control-label">DRAW BY</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span><input type="text" id="draw" name="draw" value="<?php echo  ucfirst($_SESSION['username']); ?>" readonly  />
                  </div>
                   <div class="control-group">
                  <label class="control-label">Date</label>
                  <div class="controls">
                    	<span class="add-on bg_lg"></span><input type="text" id="date" name="date" value="<?php echo date("Y-m-d"); ?>" readonly />
                  </div>
                </div>
                <div class="control-group">
                  <label class="control-label">SEND TO</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span>
                    <select name="send_to" id="send_to">
                    	<option value="accubend">ACCUBEND</option>
                        <option value="busbar">BUSBAR</option>
                  	</select>
                  </div>
                  </div>
                </div><strong></strong>
               
                <div class="form-actions">
                  <button type="submit"  id="btn_submit" name="btn_submit" class="btn btn-success">SUBMIT</button>
                  <a href="tsd.php" class="btn btn-info" >Back To Home</a>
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
            <h5>LIST OF TABLE</h5>
          </div>
          <div class="widget-content nopadding">
           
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

<script src="js/excanvas.min.js"></script> 
<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/jquery.flot.min.js"></script> 
<script src="js/jquery.flot.resize.min.js"></script> 
<script src="js/jquery.peity.min.js"></script> 
<script src="js/fullcalendar.min.js"></script> 
<script src="js/matrix.js"></script> 
<script src="js/matrix.dashboard.js"></script> 
<script src="js/jquery.gritter.min.js"></script> 
<script src="js/matrix.interface.js"></script> 
<script src="js/matrix.chat.js"></script> 
<script src="js/jquery.validate.js"></script> 
<script src="js/matrix.form_validation.js"></script> 
<script src="js/jquery.wizard.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/matrix.popover.js"></script> 
<script src="js/jquery.dataTables.min.js"></script> 
<script src="js/matrix.tables.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>

<script>
	$(document).ready(function(){
		$('#btn_submit').click(function(){
			var so_num = $("#so_num").val();
			var ctrl_num = $("#ctrl_num").val();
			var item_num = $("#item_num").val();
			var project_name = $("#project_name").val();
			var dxf_file = $("#dxf_file").val();
			var status = $("#status").val();
			var draw = $("#draw").val();
			var date = $("#date").val();
			if(ctrl_num==0||ctrl_num==0){
				$('#error').css({'font-style':'italic','color':'red'});
				$("#error").html("Please type the control number");
				return false
			}
			if(project_name==""||project_name==0){
				$('#uploaderror').css({'font-style':'italic','color':'red'});
				$("#uploaderror").html("Please upload the file!");
				return false
			}
			if(dxf_file==""||dxf_file==0){
				$('#dxferror').css({'font-style':'italic','color':'red'});
				$("#dxferror").html("Please upload the rar file!");
				return false
			}
			
			return true;
		})
		
		$('#ctrl_num').focusout(function(){
			var so_num = $("#so_num").val();
			var ctrl_num = $("#ctrl_num").val();
			var item_num = $("#item_num").val();
			$.ajax({
				type:"POST",
				url:"process/checkctrl.php",
				data:{so_num:so_num,item_num:item_num,ctrl_num:ctrl_num},
				success:function(data){
					if(ctrl_num==""||ctrl_num==0){
						$('#error').css({'font-style':'italic','color':'red'});
						$("#error").html("Please type the control number!");
						$('#btn_submit').attr('disabled','disabled');
					}
					else if(ctrl_num==data){
						$('#error').css({'font-style':'italic','color':'red'});
						$("#error").html("Control # number was already exist!");
						$('#btn_submit').attr('disabled','disabled');
					}else{
						$("#error").html("");
						$('#btn_submit').removeAttr('disabled');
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
