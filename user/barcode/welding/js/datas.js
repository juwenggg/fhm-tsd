// JavaScript Document
$(document).ready(function(){
		
		$("#so_number").change(function(){
			sonum = $("#so_number").val();
			$.ajax({
				type:"POST",
				url:"process/selectProject.php",
				data:{sonum:sonum},
				success:function(data){
					$('#project_name').val(data);
				}
			})
			
		})
		$('#btn_submit').click(function(){
			alert('hi');
		})
})