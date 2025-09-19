<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
	<ul>
		<li><a href="index.php"><i class="icon icon-home"></i> <span>Merchandising</span><span id="mr" class="label label-important"></span></a> </li>
		<li><a href="approval_items.php"><i class="icon  icon-time"></i> <span>For Drawing List</span> <span id="ai"
                    class="label label-important"></span></a></li>
        <li><a href="listOfApproval.php"><i class="icon  icon-tasks"></i> <span>For Approval List</span> <span id="loa"
                    class="label label-important"></span></a></li>
		<li><a href="remarks_so.php"><i class="icon icon-pause"></i> <span>SO Item Remarks </span> <span
                    class="label label-important"></span></a></li> 
	</ul>
</div>
<script src="js/jquery.min.js"></script> 
<script>
	checkIfSessionActive();
	countM();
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
	function countM(){
			setInterval(
			function loadR(){
				$.ajax({
					type:'post',
					url:'process/merchandising_counter.php',
					data:{process:1},
					success:function(data){
						if(data*1!=0){
							$('#mr').html(data);
						}else{
							$('#mr').html('')
						}
					}
				})			
			}
		,1000)
		}
</script>	