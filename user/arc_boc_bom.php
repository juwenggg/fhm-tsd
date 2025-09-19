<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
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
<!--for swal -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js"></script>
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



<!--main-container-part-->
<div id="content">
  <!--breadcrumbs-->
  <div id="content-header">
    <?php include("include/home.php")?>
    </div>
  <!--End-breadcrumbs-->

  <!--Action boxes-->
  <div class="container-fluid">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title">
          <ul class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" id="tab_boc" href="#tab1">BOC</a></li>
            <li><a data-toggle="tab" id="tab_bom" href="#tab2">BOM</a></li>


          </ul>
          </div>
          <div class="widget-content tab-content">
            <!-- boc table or the first table -->
          <div id="tab1" class="tab-pane active">
            <table id="mytable" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th></th> 
                  <th>SO NUMBER</th>
                  <th>ITEM NUMBER</th>
                  <th>FILE NAME</th>
                  <th>DATE AND TIME</th>
                  <th>REASON</th>
                  <th>USER</th>
                  <th hidden></th><!--for boc -->
                </tr>
                </thead>
              <tbody>
                <?php 
              //$sql = " SELECT   i.*, s.* FROM item i LEFT JOIN  so_number s ON i.so_number = s.so_number 
              //WHERE   i.item_type = 'm' AND i.is_bocUpload = 'yes' GROUP BY   i.so_number, i.item_number";
                $sql = "SELECT mt.*, i.*, s.* 
            FROM merchandising_task mt 
            LEFT JOIN item i ON mt.so_number = i.so_number AND mt.item_number = i.item_number 
            LEFT JOIN so_number s ON mt.so_number = s.so_number 
            WHERE i.item_type = 'm' AND i.is_bocUpload = 'yes' AND mt.boc_status = 'none' AND Department_Id = 2 
            GROUP BY i.so_number, i.item_number";
              $result = $con->query($sql);
              $count = mysqli_num_rows($result);
              $bo_type = "boc";
              if($result->num_rows>0){
                while($row = $result->fetch_assoc()){
              ?>
                        <tr>  
                        <td><input type="checkbox" id="monum" name="monum" value ="<?php echo $row['item_number'] ?><?php// echo $row['mo_number'] ?>"></td>
                        <td><?php// echo $row['so_number'] ?></td>
                        <td><?php// echo $row['prject_name'] ?></td>
                        <td><?php// echo $row['cust_name'] ?></td>
                        <td><?php// echo $row['category_item'] ?></td>
                        <td><?php// echo $row['item_number'] ?></td>
                        <td><?php// echo $row['qty'] ?></td>
                        <td hidden><?php echo $bo_type ?></td>
                        <!--<td style="background-color:#009432;color:white"><?php// echo $row['mr_qty'] ?></td>-->
                        <!--<td ><input type="number" id="qty" disabled/></td>-->
                       </tr>
             <?php                   
                }
              }
              ?>
              <tbody>
            </table>

          </div>
          <!-- bom table or the 2nd table -->
          <div id="tab2" class="tab-pane"> 
            <!--<table id="bomtable" class="table table-bordered table-striped">-->
               <table id="mytable2" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th></th> 
                  <th>SO NUMBER</th>
                  <th>ITEM NUMBER</th>
                  <th>FILE NAME</th>
                  <th>DATE AND TIME</th>
                  <th>REASON</th>
                  <th>USER</th>
                  <th hidden></th>
                  <!--<th>INPUT QTY</th>-->
                </tr>
                </thead>
                <tbody>
                <?php 
            //  $sql = " SELECT   i.*, s.* FROM   item i LEFT JOIN  so_number s ON i.so_number = s.so_number 
              //WHERE   i.item_type = 'm' AND i.is_bomUpload = 'yes' GROUP BY   i.so_number, i.item_number";
                  $sql = "SELECT mt.*, i.*, s.* 
            FROM merchandising_task mt 
            LEFT JOIN item i ON mt.so_number = i.so_number AND mt.item_number = i.item_number 
            LEFT JOIN so_number s ON mt.so_number = s.so_number 
            WHERE i.item_type = 'm' AND i.is_bomUpload = 'yes' AND mt.bom_status = 'none' AND Department_Id = 2 
            GROUP BY i.so_number, i.item_number";

              $result = $con->query($sql);
              $count = mysqli_num_rows($result);
              $bo_type = "bom";
              if($result->num_rows>0){
                while($row = $result->fetch_assoc()){
              ?>
                        <tr>  
                        <td><input type="checkbox" id="monum" name="monum" value ="<?php// echo $row['mo_number'] ?>"></td>
                        <td><?php// echo $row['so_number'] ?></td>
                        <td><?php// echo $row['prject_name'] ?></td>
                        <td><?php// echo $row['cust_name'] ?></td>
                          <td><?php// echo $row['category_item'] ?></td>
                        <td><?php// echo $row['item_number'] ?></td>
                        <td><?php// echo $row['qty'] ?></td>
                        <td hidden><?php echo $bo_type ?></td>
                        <!--<td style="background-color:#009432;color:white"><?php// echo $row['mr_qty'] ?></td>-->
                        <!--<td ><input type="number" id="qty" disabled/></td>-->
                       </tr>
             <?php                   
                }
              }
              ?>
              <tbody>
            </table>
          </div>
          </div>
        </div>
      </div>
<!-- -->




  <!--End-breadcrumbs-->
<hr/>
</div>  


<!--end-main-container-part-->
<!--Footer-part-->
<div class="row-fluid">
  <div id="footer" class="span12"><a href="#">Fujihaya Electric</a></div>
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
  //i think this is for the single table of table 1 and the table 
  $(document).ready(function(){
    //$('#li_mdsgcm').attr('class','active');
    var table1 =  $('#mytable').dataTable({
    "bJQueryUI": true,
    "sPaginationType": "full_numbers",
    "sDom": '<""l>t<"F"fp>'
  });
  var table2 =  $('#mytable2').dataTable({
    "bJQueryUI": true,
    "sPaginationType": "full_numbers",
    "sDom": '<""l>t<"F"fp>'
  });

     })
</script>

<?php

}else{
    header("location:../index.php");
  }
?>

</body>
</html>
