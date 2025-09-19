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
<style>
.modal { overflow: visible; }
.modal-body { overflow-y: visible !important; }

</style>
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
<!--breadcrumbs-->
<div id="content-header">

    <?php include("include/home.php")?>
    
  </div>
  <div class="container-fluid">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>LIST OF PROJECTS</h5>
          </div>
			<div class="widget-content">
            	<table class="table table-bordered table-striped data-table">
                  <thead>
                    <tr>
                      <th>PROJECT NAME</th>
                      <th>ACTION</th>
                     </tr>
                  </thead>
                  <tbody>
                  	<?php
						$sql = "SELECT * from project";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						if($count!=0){
							while($row = mysqli_fetch_assoc($query)){
					?>
                    			<tr>
                                	<td><?php echo $row['project_name']; ?></td>
                                    <td><a onClick="deleteProject('<?php echo $row['project_id'];  ?>')" class="btn btn-danger icon icon-trash"></a>&nbsp;&nbsp;<a onClick="editProject('<?php echo $row['project_id'];  ?>','<?php echo $row['project_name']; ?>')" class="btn btn-primary icon icon-pencil"></a></td>
                                    
                                </tr>
                    <?php			
							}
						}
					?>
                  </tbody>
                 </table>
            	
        	</div>
      	</div>
    </div>
  </div>
  <div class="row-fluid">
    	<div class="span12">
        	<div class="widget-box">
            	<div class="widget-content">
                	<div id="modalProject" class="modal hide">
                      <div class="modal-header">
                        <button data-dismiss="modal" class="close" type="button">×</button>
                        <h5 class="modal-title">UPDATE PROJECT NAME</h5>
                      </div>
                      <div class="modal-body">
                         <p>PROJECT NAME :</p>
                          <input type="hidden" id="project_id" value="" class="span11"/>
                          <input type="text" id="update_project" value="" class="span11"/>
                          <input type="button" id="btn_update" class="btn btn-info span11"	 value="UPDATE">
                        </div>
                        
                        <div class="modal-footer">
                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                      </div>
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
	function deleteProject(project_id){
		var conf = confirm("Are you sure you want to delete this?");
		
		if(conf==true){
			$.ajax({
				type:'POST',
				url:'process/delete_project.php',
				data:{project_id:project_id},
				success: function(data){
					if(data==1){
						location.reload(true);
						alert('Successfully Deleted!');
					}else{
						alert(data);
					}
				}
			})
		}
	}
	function editProject(project_id,project_name){
		$('#update_project').val(project_name);
		$('#project_id').val(project_id);
		$('#modalProject').modal();	
	}
$(document).ready(function(e) {
    $('#btn_update').click(function(e) {
        e.preventDefault();
		var update_project = $('#update_project').val();
		var project_id = $('#project_id').val();
		$.ajax({
				type:'POST',
				url:'process/update_project.php',
				data:{update_project:update_project,project_id:project_id},
				success: function(data){
					if(data==1){
						alert('Successfully Updated!');	
						location.reload(true);
						
					}else{
						alert(data);
					}
				},
				beforeSend: function(){
					 $('#btn_update').attr('disabled','disabled');
					 $('#btn_update').val("UPDATING.....")
				}
			})
	
    });
});	
</script>
<?php
  }else{
	  header("location:../index.php");
  }
?>

</body>
</html>
