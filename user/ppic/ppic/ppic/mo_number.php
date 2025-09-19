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
	include("include/functions.php");
	
?>
<!--sidebar-menu-->

<!--main-container-part-->
<!--main-container-part-->
<div id="content">
<!--breadcrumbs-->
  <div id="content-header">

    <?php include("include/home.php")?>
    
  </div>
<!--End-breadcrumbs-->

<!--Action boxes-->
  <div class="container-fluid">
  
<!--End-Action boxes-->    

<!--Chart-box-->    
    <div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
          <h5>LIST OF BOC UPLOADED</h5>
        </div>
     <div class="row-fluid">
      <div class="span12">
   	  <div class="widget-content" >
          <div class="row-fluid">
            
				 <table id="mytable" class="table table-bordered table-striped data-table">
                  <thead>
                    <tr>
                      <th>SO NUMBER</th>
                      <th>PROJECT NAME</th>
                      <th>CUSTOMER NAME</th>
                      <th>ITEM NUMBER</th>
                      <th>ESTIMATED DELIVERY DATE</th>
                      <th>MO NUMBER</th>
                     <th></th>
                      <th>ACTION</th>
                    </tr>
                  </thead>
                 <tbody>
                 	<?php 
						$sql = "SELECT m.*,s.* FROM mo_number m LEFT JOIN so_number s ON m.`so_number` =  s.`so_number` WHERE s.`status` = 'pending'";
						$result = mysqli_query($con,$sql);
						$count = mysqli_num_rows($result);
						if($count!=0){
							while($row = mysqli_fetch_assoc($result)){
						?>
                        	<tr>	
                                <td><?php echo $row['so_number'] ?></td>
                                <td><?php echo $row['prject_name'] ?></td>
                                <td><?php echo $row['cust_name'] ?></td>
                                <td><?php echo $row['item_number'] ?></td>
                                <td><?php echo getDeliveryWeek($con,$row['so_number'],$row['item_number']); ?></td>
                                <td><?php echo $row['mo_number'] ?></td>
                                <td><a class="btn btn-info" href="mo.php?mo_number=<?php echo $row['mo_number'] ?>">View</a> </td>
                                <td>
                                <?php
									if(checkifMoIsEmpty($con,$row['mo_number'])=="" && checkIfMoNoPo($con,$row['mo_number'])==""){
								?>
                               	<a id="edit_mo" onClick="editMo('<?php echo $row['mo_number'] ?>')" class="btn btn-info icon-pencil"></a>
                                <?php } ?>
                                </td>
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
    </div>
<!--End-Chart-box--> 
   </div>
		<div class="row-fluid">
			<div class="span12">
				<div class="widget-box">
					<div class="widget-content">
						<div id="modalMo" class="modal hide">
						  <div class="modal-header">
							<button data-dismiss="modal" class="close" type="button">×</button>
							<h5 class="modal-title">EDIT MO NUMBER</h5>
						  </div>
						  <div class="modal-body">
							 <p>MO NUMBER :</p>
							  <input type="hidden" id="mo_num" value=""> 
							  <input type="text" id="mdl_mo_num" value="" class="span5"/>
								<input type="button" id="btnEnter" value="UPDATE" class="btn btn-primary span11"> 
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
	function viewpdf(so,items){
			var files = $('#upload'+so+items).html();
			window.open("view_upload.php?filename="+files);
	}
	function accept(so,items){
			var so_number = so;
			var item_number = items;
			
			$.ajax({
				type:'post',
				url:'process/updateBoc.php',
				data:{so_number:so_number,item_number:item_number},
				success:function(data){
					if(data==1){
						alert("Successfully Accepted!");
						location.reload(true);
					}
				}
			
			})
	}
	function editMo(mo_number){
		$('#modalMo').modal();
		$('#mdl_mo_num').val(mo_number);
		$('#mo_num').val(mo_number);
	}
	$(document).ready(function(e) {
		$('#btnEnter').click(function(e){
			e.preventDefault();	
			var mdl_mo_num = $('#mdl_mo_num').val();
			var mo_num = $('#mo_num').val();
			var conf = confirm("Are you sure you want to update mo number "+mo_num+" ?");
			if(conf==true){
				$.ajax({
					type:'post',
					url:'process/updateMo.php',
					data:{mdl_mo_num:mdl_mo_num,mo_num:mo_num},
					success:function(data){
						if(data==1){
							alert("Successfully Updated!");
							location.reload(true);
						}
					},
					beforeSend:function(){
						$('#btnEnter').attr('disabled','disabled');
						$('#btnEnter').val("UPDATING....")
					}
				
				})
			}
		})
    });
</script>
<?php

}else{
	  header("location:../index.php");
  }
?>

</body>
</html>
