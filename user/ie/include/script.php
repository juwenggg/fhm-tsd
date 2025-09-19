<!--<script src="https://code.jquery.com/jquery-3.3.1.js"></script> -->

<script src="../../js/jquery.min.js"></script> 

<script src="../../js/jquery.ui.custom.js"></script> 
<script src="../../js/bootstrap.min.js"></script> 
<script src="../../js/jquery.uniform.js"></script> 
<script src="../../js/select2.min.js"></script> 
<script src="../../js/jquery.dataTables.min.js"></script> 
<script src="../../js/jquery.gritter.min.js"></script> 
<script src="../../js/jquery.peity.min.js"></script>
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script> 
<script src="../../js/fullcalendar.min.js"></script> 
<script src="../../js/matrix.calendar.js"></script>
<script src="../../js/matrix.js"></script> 
<script src="../../js/matrix.tables.js"></script>
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script>
	__init();
	
	function __init(){
		checkIfSessionActive();
		newItem();
		newCtrl();
		rushCtrl();
	}
	function newItem(){
		$.ajax({
			type:'post',
			url:'process/count.php',
			data:{process:1},
			success:function(data){
				$('#total').html(data);
			}
		})			
	}
	function newCtrl(){
		$.ajax({
			type:'post',
			url:'process/count.php',
			data:{process:2},
			success:function(data){
				$('#actionbar').html(data);
			}
		})			
	}
	function rushCtrl(){
		$.ajax({
			type:'post',
			url:'process/count.php',
			data:{process:3},
			success:function(data){
				$('#rush_lbl').html(data);
			}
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
			,1000)
	}
</script>



