 <?php
 session_start();
 include("../../../connection/connection.php");
 include("../../class/busduct_class.php");
 if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
	$i=0;
		$date_billed = $_POST['date_billed'];
		while(isset($_POST['myCheckboxes'][$i])){
			$myCheckboxes = $_POST['myCheckboxes'][$i];	
			Busduct::__updateBusductDateBilled($con,$myCheckboxes,$date_billed);
			echo Busduct::__updateBusductStatus($con,$myCheckboxes,"billed");
			
			$i++;
		}
 }