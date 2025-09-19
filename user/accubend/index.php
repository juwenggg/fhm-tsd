<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
	  include("include/cookie.php");
	  include("include/functions.php");
	  /***LNKS***/
	  include("include/header_part.php");
	  /***SIDEBAR***/
	  include("include/header.php");
	  /***SIDEBAR***/
	  include("include/sidebar.php");
	  /***HEADER CONTENT***/
	  include("include/content_header.php");

?>
	<style>
		label, input, button, select, textarea {
			font-size: 14px;
			font-weight: normal;
			line-height: 20px;
			margin-bottom: 18px;
		}
	</style>
	<div id="load_body">
	</div>
	
   <?php
	include("include/footer.php");
	include("include/script.php");

  
?>
<script>
	//checkIfSessionActive();
	load_notif();
	firstLoad();
	function removeActive(){
		$('.ul').children().each(function(){
				$(this).removeAttr('class');
			})
		
	}
	
		
		function checkIfSessionActive(){
			setInterval(
			function loadIfActive(){
				$.ajax({
					type:'post',
					url:'process/check_session.php',
					success:function(data){
						if(data==1){
							window.location = "../../user/logout.php";
						}
					}
				})			
			}
		,1000*60*10)
		}
		
		function load_notif(){
			function load_notif() {
				/*setInterval(
					function loadpage(){
						$.ajax({
							type:'post',
							url:'process/countfinished.php',
							success:function(data){
								if(data!=0){
									$('#notif').html(data);
								}else{
									$('#notif').html('')
								}
							}
						})			
					}
				,1000*60*5)*/

				$.ajax({
					type: 'post',
					url: 'process/countfinished.php',
					success: function(data) {
						if (data != 0) {
							$('#notif').html(data);
						} else {
							$('#notif').html('')
						}
					}
				})

			}
		}
		function updateNotif(){
		  $.ajax({
				type:'post',
				url:'process/updateNotif.php',
				success:function(data){
				}
			})		
			
		}
		function firstLoad(){
			$.ajax({
				type:'post',
				url:'createBarcode.php',
				success:function(data){
					$('#load_body').html(data)
				},beforeSend:function(){
					$('#load_body').html("Loading.....")
				}
			})
		}
	$(document).ready(function(){
		$('#createBarcode').click(function(){
			firstLoad();
			
			removeActive()
			$(this).attr('class','active');
		})
		$('#barcodeList').click(function(){
			$.ajax({
				type:'post',
				url:'controlBarcodeList.php',
				success:function(data){
					$('#load_body').html(data)
				},beforeSend:function(){
					$('#load_body').html("Loading.....")
				}
			})
			removeActive()
			$(this).attr('class','active');
		})
		$('#reported_barcode').click(function(){
			$.ajax({
				type:'post',
				url:'reported_barcode.php',
				success:function(data){
					$('#load_body').html(data)
				},beforeSend:function(){
					$('#load_body').html("Loading.....")
				}
			})
			removeActive()
			$(this).attr('class','active');
		})
		$('#accubend_report').click(function(){
			$.ajax({
				type:'post',
				url:'accubend_report.php',
				success:function(data){
					$('#load_body').html(data)
				},beforeSend:function(){
					$('#load_body').html("Loading.....")
				}
			})
			removeActive()
			$(this).attr('class','active');
		})
		$('#estimated-finished').click(function(){
			$.ajax({
				type:'post',
				url:'estimated-date-finished.php',
				success:function(data){
					$('#load_body').html(data)
				},beforeSend:function(){
					$('#load_body').html("Loading.....")
				}
			})
			removeActive()
			$(this).attr('class','active');
		})
		$('#delayed-control').click(function(){
			$.ajax({
				type:'post',
				url:'delayed-control-number.php',
				success:function(data){
					$('#load_body').html(data)
				},beforeSend:function(){
					$('#load_body').html("Loading.....")
				}
			})
			removeActive()
			$(this).attr('class','active');
		})
		$('#ctrl_list').click(function(){
			$.ajax({
				type:'post',
				url:'ctrl_list.php',
				success:function(data){
					$('#load_body').html(data)
				},beforeSend:function(){
					$('#load_body').html("Loading.....")
				}
			})
			removeActive()
			$(this).attr('class','active');
		})
		$('#overall').click(function(){
			window.open("../../../ongoing");
		})
		$('#accubend1-settings').click(function(){
			$.ajax({
				type:'post',
				url:'accubend1-settings.php',
				success:function(data){
					$('#load_body').html(data)
				},beforeSend:function(){
					$('#load_body').html("Loading.....")
				}
			})
		})
		$('#uncreceived_item').click(function(){
			$.ajax({
				type:'post',
				url:'unreceived_items.php',
				success:function(data){
					$('#load_body').html(data)
				},beforeSend:function(){
					$('#load_body').html("Loading.....")
				}
			})
			removeActive()
			$(this).attr('class','active');
		})
		$('#fhe_targetdate').click(function(){
			$.ajax({
				type:'post',
				url:'fhe_calendar.php',
				success:function(data){
					$('#accu-body').html(data)
				},beforeSend:function(){
					$('#accu-body').html("Loading.....")
				}
			})
			removeActive()
			$(this).attr('class','active');
		})
		
	})
</script>
</body>
</html>
<?php
  }else{
	  header("location:../index.php");
  }
?>
