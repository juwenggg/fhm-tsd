<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){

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
<link rel="stylesheet" href="css/jquery.gritter.css" />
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
	include("include/functions.php");
	
?>

<div id="content">
	<div id="content-header">
		<?php include("include/home.php")?>
	</div>
	<div class="container-fluid">
		<div class="row-fluid">
		  <div class="span6">
			<div class="widget-box">
			  <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
				<h5>UPLOAD PO</h5>
			  </div>
			  <div class="widget-content">
				<form class="form-horizontal">
					<div class="control-group">
					  <label class="control-label">SELECT FILE</label>
					  <div class="controls">
						<input type="file" id="excel" />
					  </div>
					</div>
					<div class="form-actions">
					  <button type="button" class="btn btn-success" id="btn_upload">UPLOAD</button>
					  <button type="button" class="btn btn" id="btn_preview">PREVIEW</button>
					</div>

				</form>
			  </div>	
			</div>
		  </div>
		  <div class="span6" style="height:500px;overflow-x:scroll">
			<div class="widget-box">
			  <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
				<h5>PREVIEW</h5>
			  </div>
			  <div class="widget-content prev">
				<table class="table table-bordered">
					<thead>
						<tr>
						  <th></th>
						  <th>PO NUMBER</th>
						  <th>TOTAL ORDERED</th>
						  <th>BALANCE</th>
						  <th>STATUS</th>
						</tr>
					</thead>
					<tbody id="tdata">
					
					</tbody>

				</table>
			  </div>
			</div>
		  </div>
		</div>
	</div>
</div>

<hr/>
   


<!--Footer-part-->

<div class="row-fluid">
  <div id="footer" class="span12"><a href="#">Fujihaya Electric  </a> </div>
</div>

<!--end-Footer-part-->

<script src="js/matrix.js"></script> 
<script src="js/matrix.tables.js"></script>
<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/jquery.dataTables.min.js"></script> 
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.gritter.min.js"></script> 
<script src="js/jquery.peity.min.js"></script> 
<script>
	$(document).ready(function(){
		$('#uploadpo').addClass('active');
		$('#btn_preview').click(function(){
			if($('#excel').val()==''){
				$.gritter.add({
					title:	'Error',
					text:	'The file is empty!',
					sticky: false
				});
			}else{
				var file_data = $('#excel').prop('files')[0];   
				var form_data = new FormData();                  
				form_data.append('file', file_data);
				form_data.append('process', 3);
				$.ajax({
					url: 'process/upload.php',
					type: "POST",
					contentType:false,
					processData: false,
					cache: false,
					data: form_data,
					success: function(data){
						switch(data*1){
							case 1:
								$.gritter.add({
									title:	'Error',
									text:	'The file is empty!',
									sticky: false
								});
								break
							case 2:
								$.gritter.add({
									title:	'Error',
									text:	'Invalid File!',
									sticky: false
								});
								break;
							default:
								$('#tdata').html(data);
								//$('.table').DataTable();	
						}
						
						$('#btn_preview').removeAttr('disabled');
						$('#btn_preview').val("Preview");				
					},beforeSend: function(){
						$('#tdata').html("");
						$('#btn_preview').attr('disabled','disabled');
						$('#btn_preview').val("Loading.....")
					}
				})
				
			
			}
		})
		$('#btn_upload').click(function(){
			if($('#excel').val()==''){
				$.gritter.add({
					title:	'Error',
					text:	'The file is empty!',
					sticky: false
				});
			}else{
				var file_data = $('#excel').prop('files')[0];   
				var form_data = new FormData();                  
				form_data.append('file', file_data);
				form_data.append('process', 6);
				$.ajax({
					url: 'process/upload.php',
					type: "POST",
					contentType:false,
					processData: false,
					cache: false,
					data: form_data,
					success: function(data){
						switch(data*1){
							case 1:
								$.gritter.add({
									title:	'Error',
									text:	'The file is empty!',
									sticky: false
								});
								break
							case 2:
								$.gritter.add({
									title:	'Error',
									text:	'Invalid File!',
									sticky: false
								});
								break;
							default:
								$('#tdata').html(data);
								//$('.table').DataTable();	
						}
						//$('.table').DataTable();

						$('#btn_upload').removeAttr('disabled');
						$('#btn_upload').val("UPLOAD");				
					},beforeSend: function(){
						$('#tdata').html("");
						$('#btn_upload').attr('disabled','disabled');
						$('#btn_upload').val("Loading.....")
					}
				})
			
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
