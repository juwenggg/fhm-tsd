<?php
	session_start();
	date_default_timezone_set("Asia/Manila");
	include("../../connection/connection.php");
	include("../include/function.php");
	function __autoload($class_name){
		include '../class/class.'.$class_name.'.php';
			
	  }
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		$user = cleanVariable($con,$_SESSION['id']);
		$today = date("Y-m-d H:i:s");
		$isvalid = 0;
		$process = cleanVariable($con,$_POST['process']);
		switch($process){
			case 1:	
				$so_number =  cleanVariable($con,$_POST['so_number']);
				$project =  cleanVariable($con,$_POST['project']);
				$customer =  cleanVariable($con,$_POST['customer']);
				$so_date =  cleanVariable($con,$_POST['so_date']);
				$b = new Busduct($so_number,$con);
				if($so_number==''||$so_number==0){
					$isvalid = 1;
				}else if($project==''||$project==0){
					$isvalid = 1;
				}else if($customer==''||$customer==0){
					$isvalid = 1;
				}else if($so_date==''||$so_date==0){
					$isvalid = 1;
				}
				
				if($b->busductid()==''){
					$isvalid = 0;
				}else{
					$isvalid = 1;
				}
				
				
				if($isvalid==0){
					echo Busduct::__insertBusductSo($con,$so_number,$project,$customer,$so_date,$today,$user);
				}

			break;	
			
			case 3:	
				$so_id =  cleanVariable($con,$_POST['so_id']);
				$so_number1 =  cleanVariable($con,$_POST['so_number']);
				$project1 =  cleanVariable($con,$_POST['project']);
				$customer1 =  cleanVariable($con,$_POST['customer']);
				$so_date1 =  cleanVariable($con,$_POST['so_date']);
				if($so_number1==''||$so_number1==0){
					$isvalid = 1;
				}else if($project1==''||$project1==0){
					$isvalid = 1;
				}else if($customer1==''||$customer1==0){
					$isvalid = 1;
				}else if($so_date1==''||$so_date1==0){
					$isvalid = 1;
				}else if($so_id==''||$so_id==0){
					$isvalid = 1;
				}
				
				if($isvalid==0){
					echo Busduct::__updateBusduct($con,$so_id,$so_number1,$project1,$customer1,$so_date1);
				}

			break;
			case 4:
				$busductid = cleanVariable($con,$_POST['bid']);
				if(isset($busductid)){
					echo Busduct::__deleteBusduct($con,$busductid);
				}
				
			break;	
			case 5 :
				$add_bid = cleanVariable($con,$_POST['b_id']);
				$add_b_amount = cleanVariable($con,$_POST['b_amount']);
				$add_b_others = cleanVariable($con,$_POST['b_others']);
				$add_b_tac = cleanVariable($con,$_POST['b_tac']);
				
				if($add_bid==''||$add_bid==0){
					$isvalid = 1;
				}else if($add_b_amount==''||$add_b_amount==0){
					$isvalid = 1;
				}
				
				if($isvalid==0){
					echo BusductItem::__insertBusductItem($con,$add_bid,$add_b_amount,$add_b_tac,$add_b_others);
				}
			break;
			case 6:
				$bitm = cleanVariable($con,$_POST['bitm']);
				if(isset($bitm)){
					echo BusductItem::__deleteItem($con,$bitm);
				}
			case 7:
				$i=0;
				$po_number = cleanVariable($con,$_POST['po_number']);
				$etd = cleanVariable($con,$_POST['etd']);
				$date_ordered = cleanVariable($con,$_POST['date_ordered']);
				while(isset($_POST['myCheckboxes'][$i])){
					$bo_id = $_POST['myCheckboxes'][$i];
					$bo = new BusductOrdered($con,$bo_id);
					if($bo->ordered_by()==''){
						if(Busduct::__updateBusductStatus($con,$bo_id,"ordered")==1){
							echo BusductOrdered::__insertOrderDetails($con,$bo_id,$po_number,$date_ordered,$user,$etd,$today);
						}
					}
					
					
					
					
					$i++;
				}
				break;	
			case 8:
				$order_id =  cleanVariable($con,$_POST['order_id']);
				$o_ponum =  cleanVariable($con,$_POST['o_ponum']);
				$o_etd =  cleanVariable($con,$_POST['o_etd']);
				$o_do =  cleanVariable($con,$_POST['o_do']);
				
				if(isset($order_id)&&isset($o_ponum)&&isset($o_etd)&&isset($o_do)){
					echo BusductOrdered::__updateOrder($con,$order_id,$o_ponum,$o_do,$o_etd);	
				}
				
			break;	
			case 9:
				$b_id1 =  $_POST['bid'];
				if(isset($b_id1)){
					if(Busduct::__updateBusductStatus($con,$b_id1,"new")==1){
						echo BusductOrdered::__deleteOrder($con,$b_id1);
					}
				
				}	
				
				
			
			
		}
		
		
		
	
		
		
		
		
		
		
	}

?>
