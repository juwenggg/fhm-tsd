<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username']) && ($_SESSION['department'] == "mfg" || $_SESSION['department'] == "spro" || $_SESSION['department'] == "gpro")){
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
<style>.table tbody tr:hover td, .table tbody tr:hover th {
    background-color: #eeeeea;
}</style>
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
<?php
	function getName($con,$id){
		$sql1 = "SELECT username from user WHERE user_id = '$id' ";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	function getStatus($status){
		
		switch($status){
			case "P": $data = "PARTIAL";
					  break;
			case "C": $data = "COMPLETE";
					  break;		  
			case "CP": $data = "COMPLETION OF PARTIAL";
					  break;		
			case "DR": $data = "DESIGN REVISION";
					  break;	
			case "MR": $data = "MTG. REWORK";
					  break;
			case "MM": $data = "MFG. MISPLACED";
					  break;
			case "RP": $data = "REPAINT";
					  break;
			case "ME": $data = "MFG. ERROR";
					  break;
			case "CE": $data = "CAD ERROR";
					  break;
		}
		return $data;
	}
?>			
 

<div id="content">

	<div id="content-header">
		<?php include("include/home.php")?>	
	</div>

	<div class="container-fluid">
    <?php include("include/quick_action.php"); ?>
	<div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>RUSHED CONTROL NUMBER</h5>
          </div>
          <div class="widget-content">
				<table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>SO NUMBER</th>
                      <th>ITEM NUMBER</th>
                      <th>CONTROL NUMBER</th>
                      <th>DRAWING</th>
					  <th>DXF FILE</th>
                      <th>DRAWING BY</th>
                      <th>DRAW STATUS	</th>
                      <th>DATE UPLOADED</th>
                      <th>DATE NEEDED</th>
                    </tr>
                  </thead>
                 <tbody id="results">
                 	<?php 
						$sql_ctrlnum = "
										SELECT 
											  c.*,
											  GROUP_CONCAT(c.`item_number`) AS items,
											  u.`username` AS cad 
											FROM
											  control_number c 
											  LEFT JOIN so_number s 
												ON c.so_number = s.so_number 
											  LEFT JOIN USER u 
												ON c.`user_id` = u.`user_id` 
											  LEFT JOIN item i  
												On c.`so_number` = i.`so_number` and c.`item_number` = i.`item_number`
											WHERE c.is_approved = 'no' 
											  AND c.is_Disapprove = 'no' 
											  AND s.status = 'pending' 
											  AND c.is_rush = '1' 
											  AND c.`date_needed` != '' 
											  AND i.status = 'pending'
											GROUP BY c.ctrl_num 
											ORDER BY - c.`date_needed` DESC,
											  c.`date_needed` DESC   
						
						";
						$result_ctrlnum = mysqli_query($con,$sql_ctrlnum);
						if(mysqli_num_rows($result_ctrlnum)>0){
							while($row_so = mysqli_fetch_assoc($result_ctrlnum)){
								$ctrl=  $row_so['ctrl_num'];
					?>		
									<tr id="tbl_header<?php echo $row_so['ctrl_num']; ?>">
                                                <td><b><?php  echo $row_so['so_number']; ?></b></td>
                                                <td><?php  echo $row_so['items']; ?></td>
                                                <td><?php echo $row_so['ctrl_num']; ?></td>
                                                <td><a class="btn btn-success" href="../view_upload.php?filename=<?php echo $row_so['dwg']; ?>"><?php echo $row_so['dwg'] ; ?></a>
                                                	<?php if($row_so['dwg1']!=''){ ?>
                                                	<a  class="btn btn-success"  href="../view_upload2.php?filename=<?php echo $row_so['dwg1']; ?>"><?php echo $row_so['dwg1'] ; ?></a>
                                                    <?php } ?>
                                                    <?php if( $row_so['dwg2']==''){
													}else{?>
                                                    <a class="btn btn-success"  href="../view_upload3.php?filename=<?php echo $row_so['dwg2']; ?>"><?php echo $row_so['dwg2'] ; ?></a>
                                                    <?php } ?>
                                                </td>
												<td><a class="btn btn-info" href="../download_dxf.php?filename=<?php echo $row_so['dxf_file']; ?>">DOWNLOAD</a></td>
                                                <td><?php echo strtoupper(getName($con,$row_so['user_id'])) ?></td>
                                                <td><?php echo getStatus($row_so['status']); ?></td>
                                                <td><?php echo $row_so['date']; ?></td>
												<td><?php echo $row_so['date_needed']; ?></td>
                                               </tr>
                            		<tr id="tbl_footer<?php echo $row_so['ctrl_num']; ?>">
                                     	 <td><input type="text" name="remarks" id="remarks<?php echo $row_so['ctrl_num']; ?>" placeholder="Add Remarks Here.."></td>
                                         <p id="error"></p>
                                         <td><input type="button" class="btn btn-primary" onclick="approvedControl('<?php echo $row_so['ctrl_num']; ?>')" value="Approved"></td>
                                         <td><input type="button" class="btn btn-danger" id="btn_disapproved"  value="Disapproved" onClick="disapproved('<?php echo $row_so['ctrl_num']; ?>')"></td></form></td>
										 <td><b>REMARKS : </b><?php echo $row_so['remarks']; ?></td>
										 <td></td>
										 <td></td>
										 <td></td>
										 <td></td>
										 <td></td>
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

	
	
   
	<hr/>
	<div>
	<div class="row-fluid">
	  <div id="footer" class="span12"><a href="#">Fujihaya Electric  </a> </div>
	</div>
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
<script src="js/notification.js"></script>	
<script>
	function disapproved(ctrl){
		var remarks = $('#remarks'+ctrl).val();
		if(remarks==''){
			alert('Remarks are required for disapprove!');
		}else{
			var a = confirm('Are you sure you want to disapprove this?')
			if(a==true){
				$.ajax({
					  type:'post',
					  url:'process/disapproveCtrl.php',
					  data:{remarks:remarks,ctrl:ctrl},
					  success:function(data){
						  alert('Successfully Disapproved!');
						  location.reload(true);
					  }
				  })
			}
		}
	}
	function approvedControl(ctrl){
		var conf = confirm("Are you want to approve control number :"+ctrl);
		var remarks = $('#remarks'+ctrl).val();
		if(conf){
				checkDp(function(data){
					if(data==1){
						alert("Item number has no downpayment!");
					}else{
						$.ajax({
							  type:'post',
							  url:'process/accept_ctrlnumber.php',
							  data:{ctrl:ctrl,remarks:remarks},
							  success:function(data){
								  alert('Successfully Approved!');
								  $('#tbl_header'+ctrl).hide();
								  $('#tbl_footer'+ctrl).hide();
							 }
						  })
					}
				},ctrl)	
		}
	}
	function checkDp(callback,ctrl){
		$.ajax({
			type:'post',
			url:'process/checkDp.php',
			data:{ctrl:ctrl},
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
