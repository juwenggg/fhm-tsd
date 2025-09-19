<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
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
<style>.table tbody tr:hover td, .table tbody tr:hover th {
    background-color: #eeeeea;
}</style>
</head>
<body>

<!--Header-part-->
<div id="header">
  <h1><a href="#"></a></h1>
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
<!--sidebar-menu-->

<!--main-container-part-->
<!--main-container-part-->
<div id="content">
<!--breadcrumbs-->
  <div id="content-header">
    <div id="breadcrumb"> <a href="index.html" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
  </div>
<!--End-breadcrumbs-->

<!--Action boxes-->
  <div class="container-fluid">
<!--End-Action boxes-->    

<!--Chart-box--> 
<?php
	if(isset($_GET['so_num'])&&isset($_GET['item_number'])&&isset($_GET['qty'])){
		$sonum = $_GET['so_num'];
		$item_number = $_GET['item_number'];
		$qty = $_GET['qty']; 
?>   
    <div class="row-fluid">
     
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
          <h5>LIST OF CONTROL NUMBER IN ITEM</h5>
        </div>
        <div class="widget-content" >
          <div class="row-fluid">
           		<table class="table table-bordered table-striped data-table">
                  <thead>
                    <tr>
                      <th>SO NUMBER</th>
                      <th>ITEM NUMBER</th>
                      <th>CONTROL NUMBER</th>
                      <th>ITEM QTY</th>
                      <th>ACTUAL QTY</th>
                      <th>REMAINING QTY</th>
                      <th>DATE FINISHED</th>
                      <th>ACTION</th>
                    </tr>
                  </thead>
                 <tbody id="results">
                 	<?php
						$sql_ctrlnum = "Select c.*,a.date_finished from control_number AS c LEFT JOIN accubend_finish_ctrlnum AS a ON c.ctrl_num = a.ctrl_num and c.item_number = a.item_number and a.so_number = c.so_number  WHERE (c.so_number='$sonum' and c.item_number='$item_number')";
						$result_ctrlnum = mysqli_query($con,$sql_ctrlnum);
						if(mysqli_num_rows($result_ctrlnum)>0){
							while($row_so = mysqli_fetch_assoc($result_ctrlnum)){
								if($row_so['rcvd_by']!=""&&$row_so['is_approved']=='yes'){
									$error = '';
									$ctrl_num = $row_so['ctrl_num'];
									 $date = date('y-m-d');
						?>
                        	<tr>
                            	<td><?php echo $row_so['so_number']; ?></td>
                                <td><?php echo $row_so['item_number']; ?></td>
                                <td><?php echo $row_so['ctrl_num']; ?>
                                	<input type="hidden" name="ctrl_num" id="ctrl_num" value="<?php echo $row_so['ctrl_num']; ?>">
                                </td>
                              	<td><?php echo $qty ?></td>
                                <td><?php echo $actual = (selectActual($con,$row_so['item_number'],$row_so['so_number'],$row_so['ctrl_num'])!=0)?selectActual($con,$row_so['item_number'],$row_so['so_number'],$row_so['ctrl_num']):'0'; ?></td>
                                <td><?php echo $remaining = (selectRemaining($con,$row_so['item_number'],$row_so['so_number'],$row_so['ctrl_num'])!=0)?selectRemaining($con,$row_so['item_number'],$row_so['so_number'],$row_so['ctrl_num']):'0'; ?></td>
                                <td><?php echo $row_so['date_finished'] ?></td>	
                                <?php if($row_so['date_finished']!=""||$row_so['date_finished']!=NULL){
                               		 echo '<td></td>';
								}else{
									 echo '<td>';
										if(isAssign($con,$row_so['ctrl_num'])!=0){
											if(isFinished($con,$row_so['ctrl_num'],$row_so['so_number'])=='yes'){
												if($qty!=selectActual($con,$row_so['item_number'],$row_so['so_number'],$row_so['ctrl_num'])){
									?>		
                                		<input type="number" name="aqty" id="aqty<?php echo $row_so['ctrl_num']; ?>" >
                                        <input type="hidden" id="iqty<?php echo $row_so['ctrl_num']; ?>" name="iqty" value="<?php echo $qty?>"/>
                                        <input type="hidden" id="item_number<?php echo $row_so['ctrl_num']; ?>" name="iqty" value="<?php echo $row_so['item_number'];?>" class="span11"/>
                                        <input type="hidden" id="sonum<?php echo $row_so['ctrl_num']; ?>" name="iqty" value="<?php echo $row_so['so_number'];?>"/>
                                  		<input type="button" name="done" id="done" value="SAVE" class="btn btn-primary" onClick="setDone('<?php echo $row_so['ctrl_num']; ?>')">		
                                </td>
                                  <?php
												}else{
													$sql1 = "UPDATE control_number set ctrl_status = 'ok' WHERE ctrl_num = '$ctrl_num' and item_number = '$item_number' and so_number = '$sonum'";
													$sql2 = "INSERT INTO accubend_finish_ctrlnum (ctrl_num, item_number, so_number, date_finished) VALUES ('$ctrl_num', '$item_number', '$sonum', '$date')";
													mysqli_query($con,$sql2);
													mysqli_query($con,$sql1);
												}
											}
										}
								}
									?>		
                            </tr>
                   <?php
								}else{
									$error = "You must accept the control number!";
								}
				   			}
						}else{
							$error = 'No control number';
						}
					?>
                     <tr>
                     <?php echo '<h5>'.$error.'</h5>'; ?>
                     	<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                     </tr>
                 </tbody>
                 </table>
             </div>
      
             		 
         
          </div>
        </div>
      </div>
 <!--End-Chart-box--> 
    <hr/>


      
    </div>
  </div>
</div>
<?php
	}else{
		echo 'Please select SO';
	}
?>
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
	function setDone(ctrl){
			var item_number =  $('#item_number'+ctrl).val();
			var sonum =  $('#sonum'+ctrl).val();
			var actual =  $('#aqty'+ctrl).val();
			var iqty =  $('#iqty'+ctrl).val();
			var remaining = iqty-actual;
			
				if(actual==0||actual==''){
					alert("Please type the actual number!");
				}else if(actual<=0){
					alert('Invalid Input');
				}else if(actual>iqty*1){
					alert("Your quantity is larger that item quantity!");
				}else if(isNaN(actual)){
					alert('Invalid Input');
				}else{
					getLastValue(function(data){
							if(actual<=data*1){
								alert("Input must be higher than the original!")
							}else{
								$.ajax({
									url:'process/checkSlot.php',
									type:'POST',
									data:{sonum:sonum,item_number:item_number,ctrl:ctrl},
									success:function(data){
										if(data!=0){
											$.ajax({
												url:'process/updateQty.php',
												type:'POST',
												data:{actual:actual,remaining:remaining,sonum:sonum,item_number:item_number,ctrl:ctrl},
												success:function(data){
													if(data){
														alert(data);
														location.reload(true)
													}
												}
											})
										}else{
											$.ajax({
												url:'process/insertQty.php',
												type:'POST',
												data:{iqty:iqty,actual:actual,remaining:remaining,sonum:sonum,item_number:item_number,ctrl:ctrl},
												success:function(data){
													if(data){
														alert(data);
														location.reload(true)
													}
												}
											})
										}
									}
								})
							}
						},sonum,item_number,ctrl)
				
			}
	}
	
	function getLastValue(callback,so,items,ctrl){
		$.ajax({
			type:'post',
			url:'process/getLastValue.php',
			data:{so:so,items:items,ctrl:ctrl},
			cache: false,
			success:function(data){
				callback(data);
			}	
		})
	}

</script>
<?php
  }else{
	  header("location:../index.php");
  }
?>

</body>
</html>
