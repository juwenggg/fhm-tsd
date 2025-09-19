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
  <div class="container-fluid">
   <div class="row-fluid">
        <div class="span8">
          <div class="widget-box">
            <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
              <h5>COMPONENT LIST</h5>
            </div>
            <div class="widget-content">  
            	 <table id="mytable" class="table table-bordered table-striped data-table ">
                  <thead>
                    <tr>
                      <th>COMPONENT CODE</th>
                      <th>COMPONENT DESCRIPTION</th>
                      <th>ACTION</th>
                    </tr>
                  </thead>
                 <tbody>
                 	<?php
						$sql = "Select * from component";
						$result = mysqli_query($con,$sql);
						$count = mysqli_num_rows($result);
						if($count!=0){
							while($row = mysqli_fetch_assoc($result)){ 
					?>
                            <tr>
                                <td><?php echo $row['component_code']  ?></td>
                                <td><?php echo $row['component_desc']; ?></td>
                                <td><a  class="btn btn-danger" onClick="deleteComp('<?php echo $row['component_code'] ?>')"><span class="icon icon-trash"></span></a></td>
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
        <div class="span4">
          <div class="widget-box">
            <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
              <h5>Add Components</h5>
            </div>
            <div class="widget-content"> 
            	 <div class="control-group">
                    <label class="control-label">COMPONENT CODE</label>
                    <div class="controls">
                      <input type="text" id="ccode" class="span5" />
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label">DESCRIPTION</label>
                    <div class="controls">
                      <input type="text" id="cdesc" class="span12" />
                    </div>
                  </div>
                  <div class="form-actions">
                      <button type="button" class="btn btn-primary" id="addComponent">ADD COMPONENT</button>
                    </div>
                  </form>
            </div>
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

<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/jquery.dataTables.min.js"></script> 
<script src="js/matrix.js"></script> 
<script src="js/matrix.tables.js"></script>
<script>
	function deleteComp(id_value){
			var a = confirm("Are you sure you want to delete");
			if(a==true){
				$.ajax({
					type:'post',
					url:'process/deleteComponent.php',
					data:{id_value:id_value},
					success:function(data){
						if(data==1){
							alert("Successfully Deleted!");
							location.reload(true);
						}
					}
				})
			}
	}
	$(document).ready(function(){
		$('#addComponent').click(function(){
			var ccode = $('#ccode').val();
			var cdesc = $('#cdesc').val();
			if(ccode==''){
				alert("Fill up the form!")
			}else if(cdesc==''){
				alert("Fill up the form!");
			}else{
				checkCode(function(data){
					if(data==ccode.toUpperCase()){
						alert("Already Exist!")
					}else{
						$.ajax({
						  type:'post',
						  url:'process/addCCode.php',
						  data:{ccode:ccode,cdesc:cdesc},
						  cache: false,
						  success:function(data){
							 if(data==1){
								  alert("Successfully Added!");
								  location.reload(true);
							  }
						  }
					  
					  })
					}
				},ccode);
			}
		})
		function checkCode(callback,ccode){
			$.ajax({
					type:'post',
					url:'process/getCode.php',
					data:{ccode:ccode},
					cache: false,
					success:function(data){
						callback(data)
					}
				
				})
		}
		

	})
	
</script>
<?php

}else{
	  header("location:../index.php");
  }
?>

</body>
</html>
