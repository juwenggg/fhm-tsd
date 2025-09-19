<?php
	session_start();
	date_default_timezone_set("Asia/Manila");
	include("../../../connection/connection.php");
	include("../../include/function.php");
	function my_autoloader($class_name){
		include '../../class/class.'.$class_name.'.php';
			
	 }
	 spl_autoload_register('my_autoloader');
	if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
		$user = cleanVariable($con,$_SESSION['id']);
		$today = date("Y-m-d H:i:s");
		$isvalid = 0;
		$process = cleanVariable($con,$_POST['process']);
		switch($process){
			case 1:	
				echo Busduct::countPerStatus($con,'received');
			break;
			case 2:	
				$i=0;
				$d_date = cleanVariable($con,$_POST['d_date']);
				$dr_num = cleanVariable($con,$_POST['dr_num']);
				while(isset($_POST['myCheckboxes'][$i])){
					$bo_id = $_POST['myCheckboxes'][$i];
					$bo = new BusductDelivered($con,$bo_id);
					if($bo->busduct_so()==''){
						if(Busduct::__updateBusductStatus($con,$bo_id,"delivered")==1){
							echo BusductDelivered::__insertDelivered($con,$bo_id,$dr_num,$d_date,$user,$today);
						}
					}
					
					
					
					
					$i++;
				}
			break;	
			case 3:
				$bdel_id = cleanVariable($con,$_POST['b_id']);
				$dr_num = cleanVariable($con,$_POST['dr_num']);
				$b_dd = cleanVariable($con,$_POST['b_dd']);
				
				if(isset($bdel_id)){ 
					echo BusductDelivered::__updateDelivered($con,$bdel_id,$dr_num,$b_dd,$user,$today);
				}
			break;
			case 4:
				$bdel_id1 = cleanVariable($con,$_POST['bid']);
				if(BusductDelivered::__deleteReceived($con,$bdel_id1)==1){
					echo Busduct::__updateBusductStatus($con,$bdel_id1,'received');
				}
			break;
			
			
		}
		
		
		
	
		
		
		
		
		
		
	}

?>
