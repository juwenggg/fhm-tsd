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
<link rel="stylesheet" href="css/fullcalendar.css" />
<style>

.table tbody tr:hover td, .table tbody tr:hover th {
    background-color: #eeeeea;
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
	<div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>ETAC CALENDAR</h5>
          </div>
          <div class="widget-content">
			<div class="panel-left">
			 <div id="calendar"></div>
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
  <div id="footer" class="span12"><a href="#">Fujihaya Electric</a> </div>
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
<script src="js/fullcalendar.min.js"></script> 
<script src="js/matrix.calendar.js"></script>
<script>
	$(document).ready(function(){
		$('#calendar').fullCalendar({
			header: {
				left: 'prev,next today',
				center: 'title',
				right: 'month,basicWeek,basicDay'
			},
			editable: false,
			eventLimit: true, // allow "more" link when too many events
			selectable: true,
			selectHelper: true,
			select: function(start, end) {
				$('#month').html(moment(start).format('YYYY-MM'));
			},
			events: [
			<?php 
				$sql = "
					SELECT * FROM po_number where status !='fd'
				";
				$query = mysqli_query($con,$sql);
				$count = mysqli_num_rows($query);
				if($count!=0){
					while($row = mysqli_fetch_assoc($query)){
			?>
				{
					id: '<?php echo $row['po_number']; ?>',
					title: '<?php echo '[ '.'PO NUMBER :'.$row['po_number'].' | STATUS : '.($row['status']=='ordered'?'ORDERED':'PARTIALLY DELIVERED').' ]';?>',
					start: '<?php echo $row['po_dueDate']; ?>',
					color: '<?php 
							$td = strtotime($today);
							$dd = strtotime($row['po_dueDate']);
							echo ($td<$dd?'#2ecc71':'#e74c3c');
							
							?>',
				},
			<?php
					}
				}
				?>				
			
			]
		});
		/*$('#sales').click(function(){
			 var moment = new Date($('#calendar').fullCalendar('getDate'));
			 alert("The current date of the calendar is " + (moment.getMonth()+1)+"Year :"+moment.getFullYear());
		})*/
		
		
	})
	
</script>
<?php

}else{
	  header("location:../index.php");
  }
?>

</body>
</html>
