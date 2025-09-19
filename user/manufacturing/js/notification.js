$(document).ready(function(){
		load_actionbar();
		load_rushItem();
		
		function load_actionbar(){
			$('#actionbar').load('include/actionbar.php');
			/*setInterval(
			function actionbar(){			
			$('#actionbar').load('include/actionbar.php');
			},1000
			)*/
			
		}
		function load_rushItem(){
			$('#rush_lbl').load('include/rush_item.php');
			/*setInterval(
				function rushItem(){			
					$('#rush_lbl').load('include/rush_item.php');
				},1000
			)*/
		}
		
	})