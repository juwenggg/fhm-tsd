<?php
  session_start();
  include("connection/connection.php");
  include("include/functions.php");
  date_default_timezone_set("Asia/Manila");
?>
<!DOCTYPE html>
<html lang="en" class="no-js">
	<head>
		<meta charset="UTF-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"> 
		<meta name="viewport" content="width=device-width, initial-scale=1.0"> 
		<title>FUJI-HAYA MANUFACTURING SYSTEM</title>
		<meta name="description" content="Sticky Table Headers Revisited: Creating functional and flexible sticky table headers" />
		<meta name="keywords" content="Sticky Table Headers Revisited" />
		<meta name="author" content="Codrops" />
		<link rel="stylesheet" type="text/css" href="semantic/css/dataTables.semanticui.min.css" />
		<link rel="stylesheet" type="text/css" href="semantic/css/semantic.min.css" />
		<link rel="stylesheet" type="text/css" href="semantic/css/fixedHeader.semanticui.min.css" />
		<link rel="stylesheet" type="text/css" href="semantic/css/fixedColumns.semanticui.min.css" />
		<link rel="stylesheet" type="text/css" href="semantic/css/buttons.dataTables.min.css" />
		<link rel="stylesheet" type="text/css" href="semantic/css/buttons.semanticui.min.css" />
		<link rel="stylesheet" type="text/css" href="semantic/css/dataTables.semanticui.min.css" />
		<link rel="stylesheet" type="text/css" href="semantic/css/normalize.css" />
		<link rel="stylesheet" type="text/css" href="semantic/css/demo.css" />
		<link rel="stylesheet" type="text/css" href="semantic/css/component.css" />
		<link rel="stylesheet" type="text/css"  href="semantic/css/jquery.modal.css" media="screen" />
		<link rel="stylesheet" type="text/css" href="semantic/css/dept.css"/>
		<link rel="stylesheet" type="text/css" href="semantic/css/jquery-ui.css"/>
		
	</head>
	<style>
		.announcement{
			height: 40px;
			margin: 25px auto;
			overflow: hidden;
			background-color: #E2281C  ;
		}
		marquee{
			color:#FFFFFF;
			margin-top:10px;
		}
	</style>
	<body>
	<?php include("modals/modal.php") ?>
	
	<div class="container">
			<!-- Top Navigation -->
			<header>
				<h1>FUJI-HAYA MANUFACTURING SYSTEM</h1>	
				<nav class="codrops-demos">
					<a id="ongoing_t" href="#">ONGOING TRANSACTION<b id="lbl_ongoing" style="color:red"></b></a>
					<a id="new_t" href="#">NEW SO NUMBER / ITEM NUMBER<b id="lbl_new" style="color:red"></b></a>
					<a id="delivered" href="#">DELIVERED SO NUMBER / ITEM NUMBER<b id="lbl_delivered" style="color:red"></b></a>
					<a id="cutoff" href="#">DELAYED / NEXT TO DELAYED<b id="lbl_ex" style="color:red"></b></a>
					<a id="login" href="#">LOG IN</a>
				</nav>
			</header>
			<div class="announcement">
				<marquee scrollamount="5">
					<?php
						$sql_announcement = "SELECT s.*,i.`item_number`,i.`delivery_date`,DATEDIFF(i.delivery_date,CURDATE()) AS REMAINING  
											FROM so_number AS s LEFT JOIN item AS i ON s.so_number = i.so_number 
											WHERE s.status = 'pending' AND  i.delivery_date IS NOT NULL AND
											DATEDIFF(i.delivery_date,CURDATE()) < '14' AND i.status='pending'";
						$query_ann = mysqli_query($con,$sql_announcement);
						$count_ann = mysqli_num_rows($query_ann);
						if($count_ann!=0){
							while($row_ann = mysqli_fetch_assoc($query_ann)){
								echo '  *****************  ';
								echo 'SO NUMBER :'.$row_ann['so_number'].' [';
								echo ' ITEM NUMBER : '.$row_ann['item_number'].' - ' ;
								echo ' CUSTOMER NAME : '.$row_ann['cust_name'].' - ' ;
								echo ' PROJECT NAME : '.$row_ann['prject_name'].' - ' ;
								echo ' DELIVERY DATE : '.$row_ann['delivery_date'].' - ' ;
								echo ' DAYS REMAINING : '.$row_ann['REMAINING'].' - ' ;
								echo ']';
							}
						}
					?>
				</marquee>
			</div>
				
	 </div> 
	 <center><div id="loading"></div></center>
	<div id="ongoing">
		
	 </div>
	</body>
	<script src="semantic/js/jquery-1.12.4.js"></script>
	<script src="semantic/js/jquery-ui.js"></script>
	<script src="semantic/js/jquery.dataTables.min.js"></script>
	<script src="semantic/js/dataTables.semanticui.min.js"></script>
	<script src="semantic/js/semantic.min.js"></script>
	<script src="semantic/js/dataTables.fixedHeader.min.js"></script>
	<script src="semantic/js/dataTables.fixedColumns.min.js"></script>
	<script src="semantic/js/dataTables.buttons.min.js"></script>
	<script src="semantic/js/buttons.semanticui.min.js"></script>
	<script src="semantic/js/jszip.min.js"></script>
	<script src="semantic/js/pdfmake.min.js"></script>
	<script src="semantic/js/vfs_fonts.js"></script>
	<script src="semantic/js/buttons.html5.min.js"></script>
	<script src="semantic/js/buttons.print.min.js"></script>
	<script src="semantic/js/buttons.colVis.min.js"></script>
	<script>
		$(document).ready(function(){
			indexPage();
			load_new();
			load_ongoing();
			load_nearEx();
			load_delivered();
			
			
				$('#ongoing_t').click(function(){
					$('#ongoing').html("");
					$('#loading').html("Loading...Please wait..........");
					$('#loading').html("");
					indexPage();
				})
				$('#new_t').click(function(){
					$('#ongoing').html("");
					$('#loading').html("Loading...Please wait..........")
					$.ajax({
						type:"post",
						url:"so_details/new_so_number.php",
						success:function(data){
							$('#loading').html("");
							$('#ongoing').html(data);
							
						},
						beforeSend:function(){
							$('#loading').html("Loading...Please wait..........")
						}
					})
				})
				$('#cutoff').click(function(){
					$('#ongoing').html("");
					$('#loading').html("Loading...Please wait..........");
					$.ajax({
						type:"post",
						url:"so_details/cutoff_point.php",
						success:function(data){
							$('#loading').html("");
							$('#ongoing').html(data);
							
						},
						beforeSend:function(){
							$('#loading').html("Loading...Please wait..........")
						}
					})
					
				})
				$('#delivered').click(function(){
					$('#ongoing').html("");
					$('#loading').html("Loading...Please wait..........");
					$.ajax({
						type:"post",
						url:"so_details/delivered.php",
						success:function(data){
							$('#loading').html("");
							$('#ongoing').html(data);
							
						},
						beforeSend:function(){
							$('#loading').html("Loading...Please wait..........")
						}
					})
					
				})
				$('#login').click(function(){
					window.open("index.php");
				})
				function indexPage(){
					$.ajax({
						/*xhrFields: {
							onprogress: function (e) {
								var width = 1;
								var elem = document.getElementById("myBar");   
								if (e.lengthComputable) {
									width = e.loaded / e.total * 100;
									if (width >=100) {
										   width = 1;
										   elem.style.width = width + '%'; 
									} else {
										  elem.style.width = width + '%'; 
									}
								}
							}
						},*/
						type:"post",
						url:"so_details/ongoing.php",
						success:function(data){
							$('#loading').html("");
							$('#ongoing').html(data);
							
						},beforeSend: function(){
							$('#loading').html("Loading...Please wait..........");
						}
					})
					/*var progressBar = document.getElementById("progress");
					var xhr = new XMLHttpRequest();
					xhr.open("POST", "so_details/ongoing.php", true);
					xhr.responseType = "text";
					xhr.onprogress = function(e) {
						if (e.lengthComputable) {
							progressBar.max = e.total;
							progressBar.value = e.loaded;
						}
					};
					xhr.onloadstart = function(e) {
						progressBar.value = 0;
					};
					xhr.onloadend = function(e) {
						progressBar.value = e.loaded;
					};
					xhr.send();*/
					
				}
				function hideBar(){
					$('#myBar').hide();
					  var elem = document.getElementById("myBar");   
					  var width = 1;
					  var id = setInterval(frame, 10);
					  function frame() {
						if (width >= 100) {
						  clearInterval(id);
						} else {
						  width++; 
						  elem.style.width = width + '%'; 
						}
					  }
				}
				function load_ongoing(){
					setInterval(
					function loado(){
						$.ajax({
							type:'post',
							url:'so_process/count_ongoing.php',
							success:function(data){
								if(data*1!=0){
									$('#lbl_ongoing').html(" ("+data+")");
								}else{
									$('#lbl_ongoing').html('')
								}
							}
						})			
					}
				,2000)
				}
				function load_new(){
					setInterval(
					function loadn(){
						$.ajax({
							type:'post',
							url:'so_process/count_new.php',
							success:function(data){
								if(data*1!=0){
									$('#lbl_new').html(" ("+data+")");
								}else{
									$('#lbl_new').html('')
								}
							}
						})			
					}
				,2000)
				}
				function load_nearEx(){
					setInterval(
					function loadEx(){
						$.ajax({
							type:'post',
							url:'so_process/count_cutoff.php',
							success:function(data){
								if(data*1!=0){
									$('#lbl_ex').html(" ("+data+")");
								}else{
									$('#lbl_ex').html('')
								}
							}
						})			
					}
				,2000)
				}
				function load_delivered(){
					setInterval(
					function loadD(){
						$.ajax({
							type:'post',
							url:'so_process/count_delivered.php',
							success:function(data){
								if(data*1!=0){
									$('#lbl_delivered').html(" ("+data+")");
								}else{
									$('#lbl_delivered').html('')
								}
							}
						})			
					}
				,2000)
				}
				$( ".dialog" ).dialog({
					autoOpen: false,
					width: 1200,
					buttons: [
						
						{
							text: "Close",
							click: function() {
								$( this ).dialog( "close" );
							}
						}
					]
				});
		})
	</script>
</html>