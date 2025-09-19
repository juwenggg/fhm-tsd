<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
  <ul>
    <li><a href="index.php"><i class="icon icon-home"></i> <span>G-PRO Creating Plan</span><span id="cplan" class="label label-important"></span></a> </li>
	<li><a href="recent.php"><i class="icon icon-time"></i> <span>Recently Created</span><span id="cplan" class="label label-important"></span></a> </li>
	<li><a href="view_plan.php"><i class="icon icon-eye-open"></i> <span>View Plan</span><span id="cplan" class="label label-important"></span></a> </li>
	<li><a href="view_calendar.php"><i class="icon icon-calendar"></i> <span>View Calendar</span><span id="cplan" class="label label-important"></span></a> </li>
	<li><a href="remarks_so.php"><i class="icon icon-pause"></i> <span>SO Item Remarks </span> <span
                    class="label label-important"></span></a></li>
  </ul>
</div>

<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script>
<script>
	$(document).ready(function(){
		checkIfSessionActive();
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
		,1000)
		}
	})
</script>