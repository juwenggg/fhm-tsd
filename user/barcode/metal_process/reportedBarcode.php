<?php
  session_start();
  include("../../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="metal"){
	  include("include/cookie.php");
	  include('include/metal_functions.php');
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
<?php
	include("include/header.php");

?>
<?php
	include("include/sidebar.php");

?>
<div id="content">
 <div id="content-header">
	<?php include("include/home.php")?>
 </div>
 <div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>Scan Barcode</h5>
          </div>
          <div class="widget-content" style="height:300px;">
          	<table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>BARCODE</th>
                    <th>REMARKS</th>
                    <th>REJECTED DATE</th>
                    <th>REJECTED BY</th>
                    <th>ACTION</th>
                  </tr>
                </thead>
                <?php
					$sql = "Select * from reject_report WHERE submitTo = 'metal_forming'";    
					$query = mysqli_query($con,$sql);
					$count = mysqli_num_rows($query);
					if($count!=0){
						while($row = mysqli_fetch_assoc($query)){
				?>
                		<tr>
                        	<td><?php echo $row['barcode']; ?></td>
                            <td><?php echo $row['remarks']; ?></td>
                            <td><?php echo $row['reject_date']; ?></td>
                            <td><?php echo getUsername($con,$row['reject_by']); ?></td>
                            <td><input type="button" class="btn btn-danger" id="accept" onClick="acceptReject('<?php echo $row['barcode']; ?>','<?php echo $row['department']; ?>','<?php echo $row['remarks']; ?>','<?php echo $row['reject_by'] ?>')" value="ACCEPT">&nbsp;<input type="button" class="btn btn-inverse" id="cancel" onClick="cancelReject('<?php echo $row['barcode']; ?>','<?php echo $row['department']; ?>')" value="CANCEL"></td>
                        </tr>
                <?php			
						}
					}
				?>
                <tbody>
                
               </tbody>
             </table>		
           </div>
        </div>
      </div>
    </div>
 </div>
</div>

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
	function acceptReject(barcode,department,msg,reportedBy){                                                     
		var crm = confirm("Are you sure you want to accept "+barcode+" ?");
		if(crm){
			$.ajax({
				type:'POST',
				url:'process/acceptReject.php',
				data:{barcode:barcode,department:department,msg:msg,reportedBy:reportedBy},
				success:function(data){
					$('#accept').val("ACCEPT");
					$('#accept').removeAttr('disable','disable');
					alert('Successfully Accepted!');
					$('tr:contains('+barcode+')').children().hide();
				},
				beforeSend: function(){
					$('#accept').val("Loadingg.....");
					$('#accept').attr('disabled','disabled');
				},
			})
		}
		
	}
	function cancelReject(barcode,department){
		var barcode = barcode
		var crm = confirm("Are you sure you want to cancel "+barcode+" ?");
		if(crm){
			$.ajax({
				type:'POST',
				url:'process/cancelReject.php',
				data:{barcode:barcode,department:department},
				success:function(data){
					alert("Successfully Cancelled!")
					$('#cancel').val("CANCEL");
					$('#cancel').removeAttr('disable','disable');
					$('tr:contains('+barcode+')').children().hide();
					
				},
				beforeSend: function(){
					$('#cancel').val("Loadingg.....");
					$('#cancel').attr('disabled','disabled');
				},
			
				
			})
		}
	}
</script>

<?php
  }else{
	  header("location:../../../index.php");
  }
?>

</body>
</html>
