<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
		include("../../include/function.php");
		function __autoload($class_name){
			include '../../class/class.'.$class_name.'.php';		
		 }
		 
		$user = cleanVariable($con,$_SESSION['id']);
		$today = date("Y-m-d H:i:s");
		$isvalid = 0;
		$process = cleanVariable($con,$_POST['process']);
		switch($process){
			case 1:	
				echo Busduct::countPerStatus($con,'delivered');
			break;
			case 2:	
				$item2 = cleanVariable($con,$_POST['item']);
				$amt2 = cleanVariable($con,$_POST['amt']);
				$date_billed2 = cleanVariable($con,$_POST['date_billed']);
				$fsar_num2 = cleanVariable($con,$_POST['fsar_num']);
				$invoice_num2= cleanVariable($con,$_POST['invoice_num']);
				$isover2 = false;
				//amount of busduct
				$data2 = Busduct::busductAmount($con,$item2);
				$row_amount2 = $data2->fetch_assoc();	
				
				//busduct billed
				
				$data_b2 = BusductBilled::busductBilled($con,$item2);
				$row_b2 = $data_b2->fetch_assoc();
				
				$tac_remaining2 = 0;$bonds_remaining2 = 0;
				$paid2 = str_replace(',','',number_format($row_b2['busduct_amount']+$amt2,2)); 
				$total_busduct_amount2 = str_replace(',','',number_format($row_amount2['b_amount'],2));
				if(isset($item2)&&isset($amt2)&&isset($date_billed2)&&isset($fsar_num2)&&isset($invoice_num2)){
					if($item2<=0){
						//invalid input
						echo 3;
					}else if($total_busduct_amount2<$paid2){
						echo 2;
						
					}else{
						if(BusductBilled::__insertBusductAmount($con,$item2,$fsar_num2,$invoice_num2,$date_billed2,$today,$user,$amt2)){
							echo Busduct::updateIfMatch($con,$item2);
						}
					}
				}
			break;
			case 3:
				$bid = cleanVariable($con,$_POST['bid']);
				
				if(isset($bid)){
					if(Busduct::__updateBusductStatus($con,$bid,"delivered")==1){
						echo BusductBilled::__deleteWholeBusduct($con,$bid);
					}
					
				}
			break;
			case 4:
				$b_id = cleanVariable($con,$_POST['b_id']);
				$fsar_num = cleanVariable($con,$_POST['fsar_num']);
				$inv_num = cleanVariable($con,$_POST['inv_num']);
				$date_billed = cleanVariable($con,$_POST['date_billed']);
				
				
				if(isset($b_id)){
					echo BusductBilled::__updateBilled($con,$fsar_num,$inv_num,$date_billed,$today,$user,$b_id);
				}
			break;
			case 5:
				$item5 = cleanVariable($con,$_POST['item']);
				$amt5 = cleanVariable($con,$_POST['amt']);
				$date_billed5 = cleanVariable($con,$_POST['date_billed']);
				$fsar_num5 = cleanVariable($con,$_POST['fsar_num']);
				$invoice_num5= cleanVariable($con,$_POST['invoice_num']);
				$isover5 = false;
				//amount of busduct
				$data5 = Busduct::busductAmount($con,$item5);
				$row_amount5 = $data5->fetch_assoc();	
				
				//busduct billed
				
				$data_b5 = BusductBilled::busductBilled($con,$item5);
				$row_b5= $data_b5->fetch_assoc();
				
				$tac_remaining5 = 0;$bonds_remaining5 = 0;
				$paid5 = str_replace(',','',number_format($row_b5['busduct_tac']+$amt5,2)); 
				$total_busduct_amount5 = str_replace(',','',number_format($row_amount5['tac'],2));
				if(isset($item5)&&isset($amt5)&&isset($date_billed5)&&isset($fsar_num5)&&isset($invoice_num5)){
					if($item5<=0){
						//invalid input
						echo 3;
					}else if($total_busduct_amount5<$paid5){
						echo 2;
						
					}else{
						if(BusductBilled::__insertTac($con,$item5,$fsar_num5,$invoice_num5,$date_billed5,$today,$user,$amt5)){
							echo Busduct::updateIfMatch($con,$item5);
						}
					}
				}
			break;
			case 6:
				$b_id2 = cleanVariable($con,$_POST['bid']);
				if(isset($b_id2)){
					echo  BusductTac::__deleteTac($con,$b_id2);
				}
			break;
			case 7:
				$tac_id = cleanVariable($con,$_POST['tac_id']);
				$tac_fsar = cleanVariable($con,$_POST['tac_fsar']);
				$tac_inv = cleanVariable($con,$_POST['tac_inv']);
				$tac_billed = cleanVariable($con,$_POST['tac_billed']);
				
				if(isset($tac_id)){
					echo BusductTac::__updateTac($con,$tac_id,$tac_fsar,$tac_inv,$tac_billed,$today,$user);
				
				}
			break;
			case 8:
				$item8 = cleanVariable($con,$_POST['item']);
				$amt8 = cleanVariable($con,$_POST['amt']);
				$date_billed8 = cleanVariable($con,$_POST['date_billed']);
				$fsar_num8 = cleanVariable($con,$_POST['fsar_num']);
				$invoice_num8= cleanVariable($con,$_POST['invoice_num']);
				$isover8 = false;
				//amount of busduct
				$data8 = Busduct::busductAmount($con,$item8);
				$row_amount8 = $data8->fetch_assoc();	
				
				//busduct billed
				
				$data_b8 = BusductBilled::busductBilled($con,$item8);
				$row_b8= $data_b8->fetch_assoc();
				
				$tac_remaining8 = 0;$bonds_remaining8 = 0;
				$paid8 = str_replace(',','',number_format($row_b8['busduct_bonds']+$amt8,2)); 
				$total_busduct_amount8 = str_replace(',','',number_format($row_amount8['bonds'],2));
				if(isset($item8)&&isset($amt8)&&isset($date_billed8)&&isset($fsar_num8)&&isset($invoice_num8)){
					if($item8<=0){
						//invalid input
						echo 3;
					}else if($total_busduct_amount8<$paid8){
						echo 2;
						
					}else{
						if(BusductBilled::__insertBonds($con,$item8,$fsar_num8,$invoice_num8,$date_billed8,$today,$user,$amt8)){
							echo Busduct::updateIfMatch($con,$item8);
						}
					}
				}
			break;
			case 9:
				$b_id3 = cleanVariable($con,$_POST['bid']);
				echo BusductOthers::__deleteBonds($con,$b_id3);
			break;
			case 10:
				$bonds_id = cleanVariable($con,$_POST['bonds_id']);
				$bonds_fsar = cleanVariable($con,$_POST['bonds_fsar']);
				$bonds_inv = cleanVariable($con,$_POST['bonds_inv']);
				$bonds_billed = cleanVariable($con,$_POST['bonds_billed']);
				
				if(isset($bonds_id)){
					echo BusductOthers::__updateBonds($con,$bonds_id,$bonds_fsar,$bonds_inv,$bonds_billed,$today,$user);
				}
				break;
			case 11:
				$item = cleanVariable($con,$_POST['item']);
				$amt = cleanVariable($con,$_POST['amt']);
				$date_billed11 = cleanVariable($con,$_POST['date_billed']);
				$fsar_num11 = cleanVariable($con,$_POST['fsar_num']);
				$invoice_num11 = cleanVariable($con,$_POST['invoice_num']);
				$isover = false;
				//amount of busduct
				$data = Busduct::busductAmount($con,$item);
				$row_amount = $data->fetch_assoc();	
				
				//busduct billed
				
				$data_b = BusductBilled::busductBilled($con,$item);
				$row_b = $data_b->fetch_assoc();
				
				$tac_remaining = 0;$bonds_remaining = 0;
				$paid = str_replace(',','',number_format($row_b['total_billed']+$amt,2)); 
				$total_busduct_amount = str_replace(',','',number_format($row_amount['amount'],2));
				if(isset($item)&&isset($amt)&&isset($date_billed11)&&isset($fsar_num11)&&isset($invoice_num11)){
					if($item<=0){
						//invalid input
						echo 3;
					}else if($total_busduct_amount<$paid){
						//item too large
						//echo "AMT TOO LARGE";
						echo 2;
					}else{
						
						//amount + total amount - total billed
						$perc = $amt/($row_amount['amount']-$row_b['total_billed']);
						
						$b_a = ($row_amount['b_amount']-$row_b['busduct_amount'])*$perc;
						$tnc = ($row_amount['tac']-$row_b['busduct_tac'])*$perc;
						$bonds_o = ($row_amount['bonds']-$row_b['busduct_bonds'])*$perc;
						
						
						
						
						//BusductTac::__insertTac($con,$item,$fsar_num11,$invoice_num11,$date_billed11,$today,$user,$tnc);
						//BusductOthers::__insertBonds($con,$item,$fsar_num11,$invoice_num11,$date_billed11,$today,$user,$bonds_o);
						BusductBilled::__insertBilled($con,$item,$fsar_num11,$invoice_num11,$date_billed11,$today,$user,$b_a,$tnc,$bonds_o);
						//echo $b_a."---".$tnc."---".$bonds_o;
						
						//Busduct::updateIfMatch($con,$item);
						if($paid==$total_busduct_amount){
							echo Busduct::__updateBusductStatus($con,$item,'billed');
						}
						
							
						
					
					}
				}
			
				break;
				case 12:
					$bid_del = cleanVariable($con,$_POST['bid']);
					$inv = cleanVariable($con,$_POST['inv']);
					if(isset($bid_del)&&isset($inv)){
						BusductBilled::deleteWhole($con,$bid_del,$inv);
					}
				
				break;
				case 13:
					
					if(isset($_POST['bid'])){
						$busduct_bd = cleanVariable($con,$_POST['bid']);
						echo BusductBilled::__deleteBilled($con,$busduct_bd);
						
					}
					
				break;
				case 14:
					
					if(isset($_POST['bid'])){
						$busduct_bd = cleanVariable($con,$_POST['bid']);
						$busductid = cleanVariable($con,$_POST['busductid']);
						BusductBilled::__deleteBilled($con,$busduct_bd);
						echo Busduct::__updateBusductStatus($con,$busductid,'delivered');
					}
					
				break;
		}
	}
	
	