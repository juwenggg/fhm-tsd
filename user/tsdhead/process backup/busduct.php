<?php
	session_start();
	date_default_timezone_set("Asia/Manila");
	include("../../../connection/connection.php");
	include("../../include/function.php");
	function __autoload($class_name){
		include '../../class/class.'.$class_name.'.php';
			
	 }
	if(isset($_SESSION['username'])&&$_SESSION['department']=="warehouse"){
		$user = cleanVariable($con,$_SESSION['id']);
		$today = date("Y-m-d H:i:s");
		$isvalid = 0;
		$process = cleanVariable($con,$_POST['process']);
		switch($process){
			case 1:	
				echo Busduct::countPerStatus($con,'ordered');
			break;	
			case 2:
				$i=0;
				$date_received = cleanVariable($con,$_POST['date_received']);
				while(isset($_POST['myCheckboxes'][$i])){
					$bid = $_POST['myCheckboxes'][$i];
					if(Busduct::__updateBusductStatus($con,$bid,'received')==1){
						echo BusductOrdered::__updateReceived($con,$bid,$date_received,$user);
					}
					
					$i++;
				}
			break;
			case 3:
				$busduct_id = cleanVariable($con,$_POST['bid']); 
				if(isset($busduct_id)){
					if(Busduct::__updateBusductStatus($con,$busduct_id,'ordered')==1){
						echo BusductOrdered::__updateReceived($con,$busduct_id,'null','null');
					}
				}
			break;
			case 4:
				$busduct_id1= cleanVariable($con,$_POST['b_id']); 
				$b_dd= cleanVariable($con,$_POST['b_dd']); 
				if(isset($busduct_id1)){
					echo BusductOrdered::__updateReceived($con,$busduct_id1,$b_dd,$user);
				}
			break;
			
			
			
		}
		
		
		
	
		
		
		
		
		
		
	}

?>
