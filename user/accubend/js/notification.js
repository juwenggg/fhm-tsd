	$(document).ready(function(){

		load_actionbar();
		loadRush();
		function load_actionbar(){
		//	setInterval(
				//function actionbar(){			
				$('#actionbar').load('include/actionbar.php');
				//}
			//)
		}
		function loadRush(){
			//setInterval(
				//function rush(){			
				$('#rush_lbl').load('include/rush_notification.php');
				//}
			//)
		}
	})