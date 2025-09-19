$(document).ready(function(){
		load_actionbar();
		load_rushItem();
		
		function load_actionbar(){
			setInterval(
			function actionbar(){			
			$('#actionbar').load('include/actionbar.php');
			},1000
			)
			
		}
		function load_rushItem(){
			setInterval(
				function rushItem(){			
					$('#rush_lbl').load('include/rush_item.php');
				},1000
			)
		}
		
	})