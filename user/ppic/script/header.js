// JavaScript Document
load_notif();
	function load_notif(){
			setInterval(
			function loadpage(){
				$.ajax({
					type:'post',
					url:'process/countDueDate.php',
					success:function(data){
						if(data!=0){
							$('#notif').html(data);
						}else{
							$('#notif').html('')
						}
					}
				})			
			}
		,2000)
		}