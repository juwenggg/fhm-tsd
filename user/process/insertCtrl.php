<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="cad"){
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Fujihaya</title>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="../css/bootstrap.min.css" />
<link rel="stylesheet" href="../css/bootstrap-responsive.min.css" />
<link rel="stylesheet" href="../css/fullcalendar.css" />
<link rel="stylesheet" href="../css/matrix-style.css" />
<link rel="stylesheet" href="../css/matrix-media.css" />
<link href="../font-awesome/css/font-awesome.css" rel="stylesheet" />
<link rel="stylesheet" href="../css/jquery.gritter.css" />
</head>
<body>

<!--Header-part-->
<div id="header">
  <h1><a href="index.php">Dashbaord</a></h1>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->

<div id="user-nav" class="navbar navbar-inverse">
  <ul class="nav">
    <li  class="dropdown" id="profile-messages" ><a title="" href="#" data-toggle="dropdown" data-target="#profile-messages" class="dropdown-toggle"><i class="icon icon-user"></i>  <span class="text">Welcome <?php echo ucfirst($_SESSION['username']); ?></span><b class="caret"></b></a>
	<ul class="dropdown-menu">
        <li class="divider"></li>
        <li><a href="../logout.php"><i class="icon-key"></i> Log Out</a></li>
      </ul>
    </li>

    </li>
    <li class=""><a title="" href="#"><i class="icon icon-cog"></i> <span class="text">Settings</span></a></li>
    <li class=""><a title="" href="../logout.php"><i class="icon icon-share-alt"></i> <span class="text">Logout</span></a></li>
  </ul>
</div>
<!--close-top-Header-menu-->

<!--sidebar-menu-->
<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
  <ul>
  <?php  if($_SESSION['department']=="admin"){ ?>
    <li><a href="index.php"><i class="icon icon-home"></i> <span>Insert So</span></a> </li>
	<?php } ?>
     <li class="submenu"><?php  if($_SESSION['department']=="cad"){ ?> <a href="#"><i class="icon icon-th-list"></i> <span>TSD</span> <span class="label label-important"></span></a>
      <ul>
        <li><a href="../tsd.php">Home</a></li>
        <li><a href="../viewCtrlnumber.php">List of Uploaded File</a></li>
      </ul>
    </li><?php } ?>
	<?php  if($_SESSION['department']=="accubend"){ ?>
   	 <li><a href="accuben.php"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
	<?php } ?>
     
    
  </ul>
</div>
<!--sidebar-menu-->

<!--main-container-part-->
<div id="content">
<!--breadcrumbs-->
  <div class="container-fluid">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>Status</h5>
            		
          </div>
          <div class="widget-content">
 			<?php
if(isset($_POST['btn_submit'])){
	$so_num = $_POST['so_number'];
	$item = $_POST['item'];
	$ctrl_num = $_POST['ctrl_num'];
	$draw = $_POST['draw'];
	$date = $_POST['date'];
	$status = $_POST['status'];
	$file=$_FILES["project_name"]["name"];
	$dxf_file=$_FILES["dxf_file"]["name"];
	$mfg_upload = $_FILES["mfg"]["name"];
	$upload2 = $_FILES["dwg2"]["name"];
	$project_type = $_POST['project_type'];
	$send_to = $_POST['send_to'];
	$remarks = $_POST['remarks'];
	$target_dir = "../upload/";
	$target_dir1 = "../dxf_file/";
	$target_dir2 = "../upload_mfg_approved_dwg/";
	$target_dir3 = "../upload1/";
	$user_id = $_SESSION['id'];
	$target_file = $target_dir . basename($file);
	$target_file1 = $target_dir1.basename($dxf_file);
	$target_file2 = $target_dir2.basename($mfg_upload);
	$target_file3 = $target_dir3.basename($upload2);
	$uploadOk = 1;
	$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
	$imageFileType1 = pathinfo($target_file1,PATHINFO_EXTENSION);
	$imageFileType2 = pathinfo($target_file2,PATHINFO_EXTENSION);
	$imageFileType3 = pathinfo($target_file3,PATHINFO_EXTENSION);

	// Check if file already exists
	if (file_exists($target_file)&&file_exists($target_file1)&&file_exists($target_file2)&&file_exists($target_file3)) {
 		$uploadOk = 0;
	}
	// Check file size
	
	if ($_FILES["project_name"]["size"] > 50000000&&$_FILES["dxf_file"]["size"] > 50000000000) {
		$uploadOk = 0;
	}
	// Allow certain file formats
	if($imageFileType != "pdf") {
		$uploadOk = 0;        
	}
	if($imageFileType2 != "pdf") {
		$uploadOk = 0;        
	}
	
	if($imageFileType1 != "rar") {
		$uploadOk = 0;        
	}
	
	// Check if $uploadOk is set to 0 by an error
	if ($uploadOk == 0) {
?>		
		  <div class="container-fluid">
                <div class="row-fluid">
                  <div class="span12">
                    <div class="widget-box">
                      <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                        <h5>Error </h5>
                      </div>
                      <div class="widget-content">
                        <div class="error_ex">
                          <h3>Sorry, your file was not uploaded!</h3>
                          <h3>Something was wrong</h3>
                           <a class="btn btn-warning btn-big"  href="../tsd.php">Back to Home</a> </div>
                      </div>
                    </div>
                  </div>
            </div>

<?php	// if everything is ok, try to upload file
	}else if($uploadOk==2){
		echo "Your file was uploaded.";
	}else {
		if (move_uploaded_file($_FILES["project_name"]["tmp_name"], $target_file)&&move_uploaded_file($_FILES["dxf_file"]["tmp_name"], $target_file1)&&move_uploaded_file($_FILES["mfg"]["tmp_name"], $target_file2)) {
			move_uploaded_file($_FILES["dwg2"]["tmp_name"], $target_file3);
			echo "The file ". basename( $_FILES["project_name"]["name"]). " and ". basename( $_FILES["dxf_file"]["name"]). " has been uploaded.";
			
			foreach($item as $value){
			
			$sql_insertso = "INSERT INTO control_number(ctrl_num,project_type,dwg,dwg1,dwg2,dxf_file,status,remarks,draw_by,user_id,date,item_number,so_number,send_to) VALUES ('$ctrl_num','$project_type','$file','$mfg_upload','$upload2','$dxf_file','$status','$remarks','$draw','$user_id','$date','$value','$so_num','$send_to')";
			$result = mysqli_query($con,$sql_insertso);
			$sql = "UPDATE approved_item SET isUploaded='yes' WHERE so_number ='$so_num' and item_number = '$value'";
			mysqli_query($con,$sql);
			}
			if($result){
			 	echo '<br/> The control number was successfully added!';
			}
		}else {
			echo 'error!';
		 }
		}
}
?>

				 <a href="../tsd.php" class="btn btn-success">Back to Home</a>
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
  <div id="footer" class="span12"><a href="index.php">Fujihaya Electric  </a> </div>
</div>

<!--end-Footer-part-->

<script src="../js/jquery.min.js"></script> 
<script src="../js/jquery.ui.custom.js"></script> 
<script src="../js/bootstrap.min.js"></script> 
<script src="../js/jquery.flot.min.js"></script> 
<script src="../js/jquery.flot.resize.min.js"></script> 
<script src="../js/matrix.js"></script> 
<script src="../js/jquery.uniform.js"></script> 
 
<script src="../js/jquery.dataTables.min.js"></script> 
<script src="../js/matrix.tables.js"></script>


<?php
  }else{
	  header("location:../index.php");
  }
?>

</body>
</html>
