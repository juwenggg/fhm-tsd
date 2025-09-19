<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="qa"){
		 include('include/functions.php');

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
}
body .modal {
    /* new custom width */
    width: 1400px;
    /* must be half of the width, minus scrollbar on the left (30px) */
    margin-left: -700px;
	}
body #mdlOrderSheet{
	width:800px;
	margin-left:-400px;
}
}
</style>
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
  <div id="content-header">

    <?php include("include/home.php")?>
  </div>
<!--End-breadcrumbs-->

  <div class="container-fluid">
	 <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>DEFECTIVE LOGS</h5>
          </div>
          <div class="widget-content" style="overflow-x:auto;">
			<table id="mytable" class="table table-bordered" >
                  <thead>
                    <tr>
					  <th>SO NUMBER</th>
                      <th>CUSTOMER NAME</th>
                      <th>PROJECT NAME</th>
                      <th>ITEM NUMBER</th>
					  <th>PANEL DESC</th>
					  <th>PRODUCT LINE</th>
                      <th style="background-color:#2ecc71;color:white">QTY</th>
					  <th style="background-color:#16a085;color:white">REPORT</th>
					  <th style="background-color:#16a085;color:white">DATE TESTED</th>
					 </tr>
                  </thead>
                 <tbody id="results">
					<?php
						$sql = "
								SELECT 
								  md.`so_number`,
								  s.`cust_name`,
								  s.`prject_name`,
								  i.`item_number`,
								  i.`panel_desc`,
								  i.`prod_line`,
								  md.`qty`,
								  md.`logsid`,
								  md.`logs`,
								  md.`transaction_date` 
								FROM
								  merchandising_defectivelogs md 
								  LEFT JOIN item i 
									ON md.`item_number` = i.`item_number` 
									AND md.`so_number` = i.`so_number` 
								  LEFT JOIN so_number s 
									ON md.`so_number` = s.`so_number` 
								WHERE i.`status` = 'pending' 
								  AND s.`status` = 'pending'   
																																
							   ";
						$query = mysqli_query($con,$sql);
						$count = mysqli_num_rows($query);
						if($count!=0){	
							while($row = mysqli_fetch_assoc($query)){
			?>
									<tr>
										<td><?php echo $row['so_number'] ?></td>
										<td><?php echo $row['cust_name'] ?></td>
										<td><?php echo $row['prject_name'] ?></td>
										<td><?php echo $row['item_number'] ?></td>
										<td><?php echo $row['panel_desc'] ?></td>
										<td><?php echo $row['prod_line'] ?></td>
										<td style="background-color:#2ecc71;color:white"><?php echo $row['qty']; ?></td>
										<td style="background-color:#2ecc71;color:white"><textarea style="width:95%; cursor:default;" disabled><?php echo $row['logs']; ?></textarea></td>
										<td style="background-color:#2ecc71;color:white"><?php echo $row['transaction_date']; ?></td>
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
  

     


      
 </div>
</div>

 <!--End-breadcrumbs-->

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
	function transaction(sonumber,itemnumber){
		$.ajax({
			type:'post',
			url:'process/merchandising.php',
			data:{sonumber:sonumber,itemnumber:itemnumber,process:2},
			success:function(data){
				$('#tlist').html(data);
			},
			beforeSend:function(){
				$('#tlist').html("Loading...");
			}
		})
	}
	function deleteT(id){
		var conf = confirm("Are you sure you want to delete this?");
		if(conf){
			$.ajax({
				type:'post',
				url:'process/merchandising.php',
				data:{id:id,process:3},
				success:function(data){
					alert("Successfully Deleted");
					location.reload(true);
				}
			
			})
		}
	}
	
	$(document).ready(function(){
		var table =  $('#mytable').dataTable({
							"bJQueryUI": true,
							"sPaginationType": "full_numbers",
							"sDom": '<""l>t<"F"fp>'
						});
		$('#sel_status').change(function(){
			if($(this).val()=='defective'){
				$('#defective_report').removeAttr('disabled');
			}else{
				$('#defective_report').attr('disabled','disabled')
			}
		})				
		$('#btn_save').click(function(){
			var myCheckboxes = new Array();
			var pic = $('#pic').val();
			var fpft_date = $('#fpft_date').val();
			var sel_status = $('#sel_status').val();
			var defective_report = $('#defective_report').val();
			table.$("input:checked").each(function() {
				myCheckboxes.push({
					so_number:$(this).closest('tr').children().eq(1).html(),
					item_num:$(this).closest('tr').children().eq(4).html(),
					qty:$(this).closest('tr').children().eq(7).html(),
					input_qty:$(this).closest('tr').children().eq(8).find('input').val()
				});
			});
				if(pic==''||fpft_date==''||sel_status==''){
					alert('Please complete the form!');
				}else if(myCheckboxes.length<=0){
					alert('Please select item!');
				}else{
					
					var c = confirm('Confirm ?');
					if(c==true){
						$.ajax({
							type:'post',
							url:'process/merchandising.php',
							data:{myCheckboxes:myCheckboxes,pic:pic,fpft_date:fpft_date,sel_status:sel_status,defective_report:defective_report,process:1},
							cache: false,
							success:function(data){
								alert("Successfully Updated!");
								location.reload(true);
							},beforeSend:function(){
								$('#btn_save').attr('disabled','disabled');
								$('#btn_save').html('Loading......');
							}								
						})
					}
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
