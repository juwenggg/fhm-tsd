<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="ie"){
	include("include/header.php");
    include("include/sidebar.php");
?>
	<style>
		label, input, button, select, textarea {
			font-size: 14px;
			font-weight: normal;
			line-height: 20px;
			margin-bottom: 18px;
		}
	</style>
	<div id="content">
		<div id="content-header">
			<div id="breadcrumb"> <a href="#" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
		</div>
		<div class="container-fluid">
			<div class="quick-actions_homepage">
				<?php include("include/quick_action.php");?>
			</div>
			<div id="load_body">	
			</div>	
		</div>
		  

	</div>
<?php
include("include/footer.php");
include("include/script.php");
?>
<script>
	fload()
	
	
	function fload(){
		//$('#load_body').load('loaded/control_number.php')
		$.ajax({
			type:'post',
			url:'loaded/control_number.php',
			success:function(data){
				$('#load_body').html(data)
			},beforeSend:function(){
				$('#load_body').html("Loading....")
			}
		})
		$('.ul li').removeAttr('class');
		$('#newctrl').parent().attr('class','active');
	}
	$(document).ready(function(){
		
		$('#newctrl').click(function(){
			fload();
		})
		$('#newctrl').click(function(){
			fload();
		})
		$('#quick_new').click(function(){
			fload();
		})
		$('#quick_rush').click(function(){
			$.ajax({
				type:'post',
				url:'loaded/rushed.php',
				success:function(data){
					$('#load_body').html(data)
				},beforeSend:function(){
					$('#load_body').html("Loading....")
				}
			})
			$('.ul li').removeAttr('class');
			$('#newctrl').parent().attr('class','active');
		})
		$('#updatectrl').click(function(){
			$.ajax({
				type:'post',
				url:'loaded/update_date.php',
				success:function(data){
					$('#load_body').html(data)
				},beforeSend:function(){
					$('#load_body').html("Loading....")
				}
			})
			$('.ul li').removeAttr('class');
			$(this).parent().attr('class','active');
		})
		$('#controls').click(function(){
			$.ajax({
				type:'post',
				url:'loaded/control_status.php',
				success:function(data){
					$('#load_body').html(data)
				},beforeSend:function(){
					$('#load_body').html("Loading....")
				}
			})
			$('.ul li').removeAttr('class');
			$(this).parent().attr('class','active');
		})
		$('#targetdate').click(function(){
			$.ajax({
				type:'post',
				url:'loaded/fhe_calendar.php',
				success:function(data){
					$('#load_body').html(data)
				},beforeSend:function(){
					$('#load_body').html("Loading....")
				}
			})
			$('.ul li').removeAttr('class');
			$(this).parent().attr('class','active');
		})
		$('#a_settings').click(function(){
			$('#load_body').load('loaded/cad-settings.php');	
		})
		
		
	})
</script>
<?php
  }else{
	  header("location:../index.php");
  }
?>


