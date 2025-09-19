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
<?php
	include("include/content-header.php");

?>
<!--breadcrumbs-->
  <div class="container-fluid">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>List Of Sales Order</h5>
            		
          </div>
          <div class="widget-content">
				<form action="select_item.php" method="post" class="form-horizontal" >
                <div class="control-group">
                  <label class="control-label">SELECT SO NUMBER :</label>
                  <div class="controls">
                    <select name="so_number" id="so_number" class="span2">
                    	<option value="">----------------------------------</option>
                    
                    <?php
						$sql_getSo = "
								SELECT 
									a.so_number 
								FROM 	
									approved_item a 
								LEFT JOIN 
									so_number s 
								ON 
									a.so_number = s.so_number 
								LEFT JOIN
									item i 
								ON
									a.`item_number`	= i.`item_number` AND a.`so_number` = i.`so_number` 
								WHERE
									a.process = 'cad'  AND s.status = 'pending' AND a.cadInCharge = '$user' AND i.`status` = 'pending'
								GROUP BY 
									a.so_number
						";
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
                  <a  id="btn_submit" href="#" class="btn btn-success" >Next</a>
                </div>
                 <p id="errorlogs"></p>
              </form>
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
<script src="js/matrix.js"></script> 
<script src="js/matrix.tables.js"></script>
<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/jquery.dataTables.min.js"></script> 
<script src="js/bootstrap.min.js"></script> 


 
<script>
	$(document).ready(function(){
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
		$('#btn_submit').click(function(){
			var so_number = $("#so_number").val();
				if(so_number==''){
					alert('Please select so number!');
				}else{
					window.location.href = "select_item.php?so_number="+so_number;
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
