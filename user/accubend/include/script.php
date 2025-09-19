<script src="js/jquery.min.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>

<script src="js/fullcalendar.min.js"></script> 
<script src="js/matrix.calendar.js"></script>
<script src="js/matrix.js"></script> 
<script src="js/matrix.tables.js"></script>
<script src="js/notification.js"> </script>
<script>
countAcceptedCtrl();
 countAssignedControl();
 countnearlyDelayed();
 countBarcodeCreate();
 countReportedBarcode();
 
	function countAcceptedCtrl(){
		
		//setInterval(function(){
			
			$.ajax({
					type:'post',
					url:'process/notification_counter.php?ctype=1',
					success:function(data){
						if(data*1!=0){
							$('#s_actn').html(data);
						}else{
							$('#s_actn').html('')
						}
						
					}
			})	
		//},2000)
	}
	function countAssignedControl(){
		
		//setInterval(function(){
			
			$.ajax({
					type:'post',
					url:'process/notification_counter.php?ctype=2',
					success:function(data){
						if(data*1!=0){
							$('#s_assinged').html(data);
						}else{
							$('#s_assinged').html('')
						}
						
					}
			})	
		//},2000)
	}
	function countnearlyDelayed(){
		
		
			
			$.ajax({
					type:'post',
					url:'process/notification_counter.php?ctype=3',
					success:function(data){
						if(data*1!=0){
							$('#nearlyDelayed').html(data);
						}else{
							$('#nearlyDelayed').html('')
						}
						
					}
			})	
		
	}
	function countBarcodeCreate(){
		//setInterval(function(){
			
			$.ajax({
					type:'post',
					url:'process/notification_counter.php?ctype=4',
					success:function(data){
						if(data*1!=0){
							$('#s_bc').html(data);
						}else{
							$('#s_bc').html('')
						}
						
					}
			})	
		//},2000)
			
		
	}
	function countReportedBarcode(){
		//setInterval(function(){
			
			$.ajax({
					type:'post',
					url:'process/notification_counter.php?ctype=5',
					success:function(data){
						if(data*1!=0){
							$('#s_reported').html(data);
						}else{
							$('#s_reported').html('')
						}
						
						
					}
			})	
		//},2000)
			
		
	}
	
</script>