
<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="cad"){
	  include("include/cookie.php");
	  $cad_person = $_SESSION['id'];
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
                    <select name="so_number" id="so_number" class="span6">
                    	<option value="">----------------------------------</option>
                    
                    <?php
						$sql_getSo = " SELECT c.so_number from control_number c 
									   LEFT JOIN so_number s
									   ON c.so_number = s.so_number
									   WHERE s.status = 'pending'
									   and c.user_id = '$cad_person' GROUP BY c.so_number ";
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
                    <span class="add-on bg_lg"></span><input type="text" id="project_name" name="project_name" readonly class="span6" />
                  </div>
                </div>
                 <div class="control-group">
                  <label class="control-label">CUSTOMER NAME</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span><input type="text" id="cust_name" name="cust_name" readonly class="span6" />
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
                      <th>CONTROL NUMBER</th>
                      <th>DRAWING STATUS</th>
                      <th>DRAW BY</th>
                      <th>DRAWING FILE</th>
                      <th>DXF FILE</th>
                      <th>DATE UPLOADED	</th>
                      <th>RECEIVED BY</th>
                      <th>DATE RECEIVED	</th>
                      <th>ACTION</th>
                      
                    </tr>
                  </thead>
                 <tbody id="results">
				 </tbody>
				<table> 
          </div>
        </div>
    </div>
  </div>
 
	 <div class="row-fluid">
    	<div class="span12">
        	<div class="widget-box">
            	<div class="widget-content">
                	<div id="myModal" class="modal hide">
                      <div class="modal-header">
                        <button data-dismiss="modal" class="close" type="button">×</button>
                        <h4 class="modal-title">UPDATE DRAWING</h4>
                      </div>
                      <div class="modal-body">
                         <div class="control-group">
						  <label class="control-label">CONTROL NUMBER</label>
						  <div class="controls">
							<span class="add-on bg_lg"></span><input class="span12" type="text" id="ctrl_edit" readonly />
						  </div>
						</div>
						<div class="control-group">
						  <label class="control-label">CAD DRAWING</label>
						  <div class="controls">
							<span></span><input type="file" id="cad_dwg"  />
							<p id="uploaderror"></p>
						  </div>
						</div>
						 <div class="control-group">
						  <label class="control-label">MANUFACUTIRING DRAWING</label>
						  <div class="controls">
							<span class="add-on bg_lg"><input type="file" id="mfg_drawing"/>
						  </div>
						</div>
						<div class="control-group">
							<label class="control-label">UPLOAD DRAWING 2 (*optional*)</label>
							<div class="controls">
							  <span></span><input type="file" id="opt_dwg"/>
							</div>
						  </div>
						<div class="control-group">
						  <label class="control-label">UPLOAD DXF FILE(*.rar file only)</label>
						  <div class="controls">
							<span></span><input type="file" id="dxf_file" name="dxf_file" />
						  </div>
						 </div> 
						 <div class="form-actions">
						  <button type="button"  id="btn_update" class="btn btn-success">UPDATE</button>
						 </div>
                       
                      </div>
                    </div>	
                </div>
            </div>
    	</div>
  </div>
      
    </div>
  </div>
<!--End-breadcrumbs-->

   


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
	function update_control(control_number){
			$('#ctrl_edit').val(control_number);
			$('#myModal').modal();
		}
	$(document).ready(function(){
		$('#btn_submit').click(function(){
			var sonum = $("#so_number").val();
			$.ajax({
				type:"POST",
				url:"process/viewItems.php",
				data:{sonum:sonum},
				success:function(data){
					$('#results').append(data);
					$('#btn_submit').attr('disabled','disabled');
				}
			})
		})
		$('#btn_update').click(function(e){
			e.preventDefault();
			var ctrl_edit = $('#ctrl_edit').val();
			var cad_ext = $('#cad_dwg').val().split('.').pop().toLowerCase();
			var mfg_ext = $('#mfg_drawing').val().split('.').pop().toLowerCase();
			var opt_ext = $('#opt_dwg').val().split('.').pop().toLowerCase();
			var dxf_file_ext = $('#dxf_file').val().split('.').pop().toLowerCase();
				if(ctrl_edit==''){
					alert("Control number should not be empty!");
				}else if($.inArray(cad_ext, ['pdf']) == -1&&$.inArray(mfg_ext, ['pdf']) == -1&&$.inArray(opt_ext, ['pdf']) == -1&&$.inArray(dxf_file_ext, ['zip']) == -1){
					alert("Invalid file!");
				}else{
					
					var file_data_mfg = $('#mfg_drawing').prop('files')[0];
					var file_data_cad = $('#cad_dwg').prop('files')[0];
					var file_data_opt = $('#opt_dwg').prop('files')[0];
					var file_data_dxf_file = $('#dxf_file').prop('files')[0];
					var form_data = new FormData();                  
					form_data.append('file_data_mfg', file_data_mfg);
					form_data.append('file_data_cad', file_data_cad);
					form_data.append('file_data_opt', file_data_opt);
					form_data.append('file_data_dxf_file', file_data_dxf_file);
					form_data.append('ctrl_edit',ctrl_edit);
					$.ajax({
							url: 'process/update_controlnum.php',
							type: "POST",
							contentType:false,
							processData: false,
							cache: false,
							data: form_data,
							success: function(data){
								if(data==1){
									 alert("Successfully Updated!");
									 $('#myModal').modal('toggle');
									 $("#so_number").change();
									 $('#ctrl_edit').val('');
									 $('#cad_dwg').val('');
									 $('#mfg_drawing').val('');
									 $('#dxf_file').val('');
								}
							},beforeSend: function(){
								$('#btn_update').attr('disabled','disabled');
								$('#btn_update').html("Loading...");
							}
						});
				}					
		})
		$("#so_number").change(function(){
			$('#results').html("");
			$('#btn_submit').removeAttr('disabled','disabled');
		})
		$("#so_number").change(function(){
			sonum = $("#so_number").val();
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
		
	})
	
</script>

<?php
  }else{
	  header("location:../index.php");
  }
?>

</body>
</html>
