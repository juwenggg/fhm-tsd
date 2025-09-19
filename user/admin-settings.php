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
<!--breadcrumbs-->
  <div class="container-fluid">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"><i class="  icon-cog"></i> </span>
            <h5>Change Username</h5>
          </div>
			<div class="widget-content">
            	<form action="" method="post" class="form-horizontal" >
              <div class="control-group">
                  <label class="control-label">USERNAME :</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span><input type="text" id="uname" name="uname" /><input type="hidden" name="uid" id="uid" value="<?php echo $_SESSION['id'] ?>">
                  </div>
               </div>
               <div class="form-actions">
                  <button type="button"  id="btn_submit" name="btn_save" class="btn btn-success">SUBMIT</button>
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
          <div class="widget-title"> <span class="icon"> <i class="  icon-cog"></i> </span>
            <h5>Change Password</h5>
          </div>
           <div class="widget-content">
           	<form action="" method="post" class="form-horizontal" >
              <div class="control-group">
                  <label class="control-label">NEW PASSWORD :</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span><input type="password" id="npw" name="npw" />
                  </div>
               </div>
               <div class="control-group">
                  <label class="control-label">CONFIRM PASSWORD :</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span><input type="password" id="cpw" name="cpw" />
                  </div>
               </div>
               <div class="control-group">
                  <label class="control-label">OLD PASSWORD :</label>
                  <div class="controls">
                    <span class="add-on bg_lg"></span><input type="password" id="opw" name="opw" />
                  </div>
               </div>
               <div class="form-actions">
                  <button type="button"  id="btn_save" name="btn_save" class="btn btn-success">SUBMIT</button>
                </div>
                 <p id="errorlogs"></p>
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
		$("#btn_submit").click(function(){
			var uname = $('#uname').val();
			var uid = $('#uid').val();
			if(uname==""||uname==0){
				alert("Please input new username!");
			}else if(uname.length<=4){
				alert("Username should greater than 4 characters long!");
			}else{
				getUname(function(data){
					if(data==1){
						alert("Username was already exist!");
					}else{
						$.ajax({
							type:'POST',
							url:'process/updateUname.php',
							data:{uname:uname,uid:uid},
							success:function(data){
									alert("Successfully Updated!");
									$('#uname').val("")
							}
						})
					}
				},uname)
				
			}
		})
		
		$("#btn_save").click(function(){
			var npw = $('#npw').val();
			var cpw = $('#cpw').val();
			var opw = $('#opw').val();
			var uid = $('#uid').val();
			if(npw==""||npw==0&&cpw==""||cpw==0&&opw==""||opw==0){
				alert("Please complete the form!");
			}else if(npw.length<5||cpw.length<5||opw.length<5){
				alert("It should greater than 4 characters long!");
			}else if(npw!=cpw){
				alert("Your password didnt match!");
			}else{
				getOldPw(function(data){
					if(data!=opw){
						alert("Your input to old password was wrong!")
					}else{
						$.ajax({
							type:'POST',
							url:'process/updatePw.php',
							data:{npw:npw,uid:uid},
							success:function(data){
								if(data){
									alert("Successfully Updated!");
									window.location ="logout.php";
								}
							}
						})
					}
				},uid)
				
			}
		})
		
		
		function getOldPw(callback,id){
		  $.ajax({
			  type:'post',
			  url:'process/getOldPw.php',
			  data:{id:id},
			  cache: false,
			  success:function(data){
				  callback(data);
			  }	
		  })
	  }
	  
	  function getUname(callback,id){
		  $.ajax({
			  type:'post',
			  url:'process/getUname.php',
			  data:{id:id},
			  cache: false,
			  success:function(data){
				  callback(data);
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
