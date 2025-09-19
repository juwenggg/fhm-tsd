<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
  <ul>
 	<li><a href="index.php"><i class="icon icon-home"></i> <span>Dashboard</span><span id="dash" class="label label-important"></span></a> </li>
   	<li><a href="rejectItem.php"><i class="icon icon-remove-sign"></i> <span>Reject Item</span><span id="dash" class="label label-important"></span></a> </li>
    <li><a href="reportedBarcode.php"><i class="icon  icon-warning-sign"></i> <span>Reported Barcode</span><span id="reports" class="label label-important"></span></a> </li>
	<li><a href="ctrl_list.php"><i class="icon-list-alt"></i> <span>Control Number Status</span></a></li>
	<li><a href="barcode_list.php"><i class="icon-list-alt"></i> <span>Barcode List</span></a></li>
	<li><a href="#" id="overall"><i class="icon-external-link"></i> <span>Overall Transaction</span></a> </li>
	
	
  </ul>
</div>
<script src="js/jquery.min.js"></script> 
<script>

$(document).ready(function(){
	reloadReport();
	$('#overall').click(function(){
		window.open("../../../main_viewing.php");
	})
	
	function reloadReport(){
		setInterval(
			//function countA(){
				$.ajax({
					  type:'post',
					  url:'process/countReport.php',
					  success:function(data){
						  if(data*1!=0){
							  $('#reports').html(data);
						  }else{
							  $('#reports').html('')
						  }
					  }
				  })			
			//},2000)
	}
})
</script>
