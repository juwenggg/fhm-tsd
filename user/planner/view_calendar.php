<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="planner"){
		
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

 
<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
<style>
.table tbody tr:hover td, .table tbody tr:hover th {
    background-color: #eeeeea;
}
		body .modal {
		/* new custom width */
		width: 1200px;
		/* must be half of the width, minus scrollbar on the left (30px) */
		margin-left: -600px;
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
<!--main-container-part-->
<div id="content">
<!--breadcrumbs-->
  <div id="content-header">

    <?php include("include/home.php")?>
  </div>
<!--End-breadcrumbs-->
 
<!--End-Action boxes-->    
<div class="container-fluid">
    <hr>

	<div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
            <h5>Calendar</h5>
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
<script src="js/matrix.js"></script> 
<script src="js/fullcalendar.min.js"></script>
<script src="js/matrix.calendar.js"></script>
<script>
	$(document).ready(function(){
		var date = new Date($('#calendar').fullCalendar('getDate'));
		var month_int = date.getMonth();
		alert(month_int); 
		$('#calendar').fullCalendar({
			header: {
				left: 'prev,next today',
				center: 'title',
				right: 'month,basicWeek,basicDay'
			},
			editable: false,
			eventLimit: true, // allow "more" link when too many events
			selectable: false,
			selectHelper: true,
			
			events: [
			<?php 
				$sql = "Select p.*,i.* from planning p
						LEFT JOIN item i ON p.item_id = i.item_id
				
				";
				$query = mysqli_query($con,$sql);
				$count = mysqli_num_rows($query);
				if($count!=0){
					while($row = mysqli_fetch_assoc($query)){
			?>
				{
					id: '<?php echo $row['temp_d']; ?>',
					title: '<?php echo $row['so_number']." ".$row['item_number']; ?>',
					start: '<?php echo $row['from_plan']; ?>',
					end: '<?php echo $row['to_plan']; ?>',
					color: '#2ecc71',
				},
			<?php
					}
				}
				?>				
			
			]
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
