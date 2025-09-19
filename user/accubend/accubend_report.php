<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
	  include("include/cookie.php");
	   include("include/functions.php");

?>

    <div class="row-fluid">
      <div class="widget-box">
		<div class="widget-title bg_lg"><span class="icon"><i class="icon-barcode"></i></span>
			<h5>ASSIGNED PENDING REPORT</h5>
		</div>
			<div class="row-fluid">
				<div class="widget-content" >
					<div class="row-fluid">
						<div class="span12">
							 <div class="widget-title">
								<ul class="nav nav-tabs">
								  <li class="active"><a data-toggle="tab" href="#tab1" id="pending">PENDING</a></li>
								  <li><a data-toggle="tab" href="#tab2" id="done">DONE</a></li>
								</ul>
							  </div>
							  <div class="widget-content tab-content">
								<div id="tab1" class="tab-pane active">
								
								</div>
								<div id="tab2" class="tab-pane">
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>
		</div>

<script>
		function pendingAssigned(){
			$.ajax({
				type:'post',
				url:'process/pending_assigned.php',
				success:function(data){
					$('#tab1').html(data);
				},beforeSend(){
					$('#tab1').html("Loading....");
				}
			})
		}
		function doneAssigned(){
			$.ajax({
				type:'post',
				url:'process/finished_assigned.php',
				success:function(data){
					$('#tab2').html(data);
				},beforeSend(){
					$('#tab2').html("Loading....");
				}
			})
		}
		$(document).ready(function(){
				$('.data-table').dataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				});
			})
	$(document).ready(function(){
		pendingAssigned();
		$('#pending').click(function  (){
			pendingAssigned()
		})
		$('#done').click(function(){
			doneAssigned();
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
