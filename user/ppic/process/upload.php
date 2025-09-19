<?php
session_start();
date_default_timezone_set("Asia/Manila");
include("../../../connection/connection.php");
require_once("../PHPExcel/IOFactory.php");
include("../include/function.php");
	function __autoload($class_name){
		include '../../class/class.'.$class_name.'.php';
			
	}
if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
	
	
	$today = date("Y-m-d");
	$user = $_SESSION['id'] ;
	$process = $_POST['process'];
	switch($process){
		case 1:
			$fileName = explode(".",$_FILES["file"]["name"]);
			
			$extension = strtoupper($fileName[1]);
			if($fileName==''){
				//"File is empty!"
			  echo 1;
			}else{
				if($extension == 'XLSX' || $extension == 'ODS' || $extension == 'XLS' || $extension == 'CSV'){
					$inputFile=$_FILES['file']['tmp_name'];
					$excel = PHPExcel_IOFactory::load($inputFile);
					$excel->setActiveSheetIndex(0);

					$i=2;
					$j=1;
					while($excel->getActiveSheet()->getCell('A'.$i)->getValue()!=''){
						
						$monumber = cleanVariable($con,$excel->getActiveSheet()->getCell('C'.$i)->getValue());
						$itemnumber = cleanVariable($con,$excel->getActiveSheet()->getCell('B'.$i)->getValue());
						$ponumber = cleanVariable($con,$excel->getActiveSheet()->getCell('O'.$i)->getValue());
						$itemnum =  ltrim(str_replace("-","",substr($itemnumber,strrpos($itemnumber,"-"))),0);
						$sonumber = substr($itemnumber,0,strrpos($itemnumber,"-"));
						$ddate =  cleanVariable($con,$excel->getActiveSheet()->getCell('P'.$i)->getValue());
						if(substr($ponumber,0,1)=="I"||substr($ponumber,0,1)=="i"){
							$date  =  date('Y-m-d', strtotime($ddate. ' + 21 days'));
						}else{
							$date = '';
						}
						
						?>
						<tr>
							<td><?php echo $j; ?></td>
							<td><?php echo $monumber; ?></td>
							<td><?php echo $sonumber; ?></td>
							<td><?php echo $itemnum; ?></td>
							
							<td></td>
						</tr>
						
						<?php
						$i++;
						$j++;
					}

				}else{
					//"Invalid file"
					echo 2;
				}
			}
		break;
		case 2:
			
			$fileName = explode(".",$_FILES["file"]["name"]);
			
			$extension = strtoupper($fileName[1]);
			if($fileName==''){
				//"File is empty!"
			  echo 1;
			}else{
				
			
				if($extension == 'XLSX' || $extension == 'ODS' || $extension == 'XLS' || $extension == 'CSV'){
					$inputFile=$_FILES['file']['tmp_name'];
					$excel = PHPExcel_IOFactory::load($inputFile);
					$excel->setActiveSheetIndex(0);

					$i=2;
					$j=1;
					while($excel->getActiveSheet()->getCell('A'.$i)->getValue()!=''){
						
						$monumber = cleanVariable($con,$excel->getActiveSheet()->getCell('C'.$i)->getValue());
						
						$itemnumber = cleanVariable($con,$excel->getActiveSheet()->getCell('B'.$i)->getValue());
						$itemnum =  ltrim(str_replace("-","",substr($itemnumber,strrpos($itemnumber,"-"))),0);
						$sonumber = substr($itemnumber,0,strrpos($itemnumber,"-"));
						$ponumber = cleanVariable($con,$excel->getActiveSheet()->getCell('O'.$i)->getValue());
						$ddate =  cleanVariable($con,$excel->getActiveSheet()->getCell('P'.$i)->getValue());
						if(substr($ponumber,0,1)=="I"||substr($ponumber,0,1)=="i"){
							$duedate  =  date('Y-m-d', strtotime($ddate. ' + 21 days'));
						}else{
							$duedate = $ddate;
						}
						
						$sql = "SELECT item_number,so_number FROM item WHERE so_number LIKE '$sonumber%' and item_number  = '$itemnum'";
						$query = $con->query($sql);
						$data = $query->fetch_row();
						if($data[0]!=''){
							$item_number = $data[0];
							$so_number = $data[1];
							$poobject = MoNumber::__mo($con,"",$so_number,$item_number);
							$datapo = $poobject->fetch_row();
							
							if($datapo[0]==null){
								MoNumber::addMo($con,$monumber,$so_number,$item_number,$today,$user);
								$sql_updateb = "UPDATE boc SET is_accept = 'yes' ,date_accepted = '$today', is_moCreated = 'yes'
													 WHERE item_number = '$item_number' AND so_number = '$so_number'
													";
								$query_updateb = $con->query($sql_updateb);
								$sql_updatebom = "UPDATE bom SET is_accept = 'yes' ,date_accepted = '$today', is_moCreated = 'yes'
													 WHERE item_number = '$item_number' AND so_number = '$so_number'
												";
								$query_updatebom = $con->query($sql_updatebom);
							?>
									<tr style="background-color:#2ed573;color:black">
										<td><?php echo $j; ?></td>
										<td><?php echo $monumber; ?></td>
										<td><?php echo $sonumber; ?></td>
										<td><?php echo $itemnum; ?></td>
										<td>Successfully Added</td>
									</tr>	
						<?php	
							}else{
						?>
								<tr style="background-color:#ff4757;color:black">
									<td><?php echo $j; ?></td>
									<td><?php echo $monumber; ?></td>
									<td><?php echo $sonumber; ?></td>
									<td><?php echo $itemnum; ?></td>
									<td>MO already exist in FHE system</td>
								</tr>	
						<?php	
							}
						}else{
							
						?>
							<tr style="background-color:#ff4757;color:black">
								<td><?php echo $j; ?></td>
								<td><?php echo $monumber; ?></td>
								<td><?php echo $sonumber; ?></td>
								<td><?php echo $itemnum; ?></td>
								<td>Not exist in FHE system</td>
							</tr>
						<?php	
						}							
						$i++;
						$j++;
					}

				}else{
					//"Invalid file"
					echo 2;
				}
			}
		break;
		case 3:
			
			$fileName = explode(".",$_FILES["file"]["name"]);
			$extension = strtoupper($fileName[1]);
			if($_FILES["file"]["name"]==''){
				//"File is empty!"
			
			}else{
				if($extension == 'XLSX' || $extension == 'ODS' || $extension == 'XLS' || $extension == 'CSV'){
					 
					$inputFile=$_FILES['file']['tmp_name'];
					$excel = PHPExcel_IOFactory::load($inputFile);
					$excel->setActiveSheetIndex(0);

					$i=2;
					$j=1;
					$poarray = array();
					while($excel->getActiveSheet()->getCell('A'.$i)->getValue()!=''){
						
						/*$ponumber = $excel->getActiveSheet()->getCell('B'.$i)->getValue();
						//$deliverydate = $excel->getActiveSheet()->getCell('R'.$i)->getValue();
						$qtyordered = $excel->getActiveSheet()->getCell('W'.$i)->getValue();
						
						$balance = $excel->getActiveSheet()->getCell('AH'.$i)->getValue();*/
						
						$ponumber = $excel->getActiveSheet()->getCell('A'.$i)->getValue();
						//$deliverydate = $excel->getActiveSheet()->getCell('R'.$i)->getValue();
						$qtyordered = $excel->getActiveSheet()->getCell('V'.$i)->getValue();
						
						$balance = $excel->getActiveSheet()->getCell('AC'.$i)->getValue();
						
							$poarray[$j]['ponumber'] = $ponumber;
							$poarray[$j]['qtyordered'] = $qtyordered;
							$poarray[$j]['balance'] = $balance;
							//$poarray[$j]['deliverydate'] = date('Y-m-d', PHPExcel_Shared_Date::ExcelToPHP($deliverydate));
							
							
						$i++;
						$j++;
					}	
				
					
					

					$res  = array();
					$maxdate = 0;
					foreach($poarray as $vals){
						if(array_key_exists($vals['ponumber'],$res)){
							$res[$vals['ponumber']]['ponumber'] = $vals['ponumber'];
							$res[$vals['ponumber']]['qtyordered']    += $vals['qtyordered'];
							$res[$vals['ponumber']]['balance']   += $vals['balance'];
							//$res[$vals['ponumber']]['deliverydate']   += $vals['deliverydate'];
							/*if(strtotime($vals['deliverydate'])>$maxdate){
								$maxdate =  $vals['deliverydate'];
								$res[$vals['ponumber']]['deliverydate'] = $maxdate;
							}*/
						}
						else{
							$res[$vals['ponumber']]  = $vals;
						}
					}
					$p =1;
					foreach($res as $key => $datapo){
						$datap = MoNumber::__po($con,$datapo['ponumber']);
						$rowp = $datap->fetch_row();
						if($rowp[0]!=''){
							if($datapo['balance']==0){
								//MoNumber::__updatePo($con,$datapo['ponumber'],'pd');
								echo '<tr style="background-color:#2ed573;color:black">';
								echo	'<td>'.$p.'</td>';
								echo	'<td>'.$datapo['ponumber'].'</td>';
								echo	'<td>'.$datapo['qtyordered'].'</td>';
								echo	'<td>'.$datapo['balance'].'</td>';
								echo	'<td>Fully Received</td>';
								echo '</tr>';
							}else if($datapo['balance']==$datapo['qtyordered']){
								//MoNumber::__updatePo($con,$datapo['ponumber'],'ordered');
								echo '<tr style="background-color:#2ed573;color:black">';
								echo	'<td>'.$p.'</td>';
								echo	'<td>'.$datapo['ponumber'].'</td>';
								echo	'<td>'.$datapo['qtyordered'].'</td>';
								echo	'<td>'.$datapo['balance'].'</td>';
								echo	'<td>Ordered</td>';
								echo '</tr>';
								
							}else if($datapo['balance']>$datapo['qtyordered']){
								//MoNumber::__updatePo($con,$datapo['ponumber'],'fd');
								echo '<tr style="background-color:#2ed573;color:black">';
								echo	'<td>'.$p.'</td>';
								echo	'<td>'.$datapo['ponumber'].'</td>';
								echo	'<td>'.$datapo['qtyordered'].'</td>';
								echo	'<td>'.$datapo['balance'].'</td>';
								echo	'<td>Partially Received</td>';
								echo '</tr>';
								
							}
						}else{
							echo '<tr style="background-color:#ff4757;color:black">';
							echo	'<td>'.$p.'</td>';
							echo	'<td>'.$datapo['ponumber'].'</td>';
							echo	'<td>'.$datapo['qtyordered'].'</td>';
							echo	'<td>'.$datapo['balance'].'</td>';
							echo	'<td>Not exist in the system</td>';
							echo '</tr>';
						}
						$p++;	
					}
				}else{
					//"Invalid file"
					echo 2;
				}
			}
		break;
		case 4:
			$fileName = explode(".",$_FILES["file"]["name"]);
			
			$extension = strtoupper($fileName[1]);
			if($fileName==''){
				//"File is empty!"
			  echo 1;
			}else{
				if($extension == 'XLSX' || $extension == 'ODS' || $extension == 'XLS' || $extension == 'CSV'){
					$inputFile=$_FILES['file']['tmp_name'];
					$excel = PHPExcel_IOFactory::load($inputFile);
					$excel->setActiveSheetIndex(0);

					$i=2;
					$j=1;
					while($excel->getActiveSheet()->getCell('A'.$i)->getValue()!=''){
						
						$monumber = $excel->getActiveSheet()->getCell('C'.$i)->getValue();
						$itemnumber = $excel->getActiveSheet()->getCell('B'.$i)->getValue();
						$ponumber = $excel->getActiveSheet()->getCell('O'.$i)->getValue();
						$ddate =  $excel->getActiveSheet()->getCell('P'.$i)->getValue();
						if(substr($ponumber,0,1)=="I"||substr($ponumber,0,1)=="i"){
							$date  =  date('Y-m-d', strtotime($ddate. ' + 21 days'));
						}else{
							$date = '';
						}
						?>
						<tr>
							<td><?php echo $j; ?></td>
							<td><?php echo $monumber; ?></td>
							<td><?php echo $ponumber; ?></td>
							<td><?php echo $ddate; ?></td>
							<td><?php echo $date; ?></td>
							
							<td></td>
						</tr>
						
						<?php
						$i++;
						$j++;
					}

				}else{
					//"Invalid file"
					echo 2;
				}
			}
		break;
		case 5:
			$fileName = explode(".",$_FILES["file"]["name"]);
			
			$extension = strtoupper($fileName[1]);
			if($fileName==''){
				//"File is empty!"
			  echo 1;
			}else{
				if($extension == 'XLSX' || $extension == 'ODS' || $extension == 'XLS' || $extension == 'CSV'){
					$inputFile=$_FILES['file']['tmp_name'];
					$excel = PHPExcel_IOFactory::load($inputFile);
					$excel->setActiveSheetIndex(0);
					
					$i=2;
					$j=1;
					while($excel->getActiveSheet()->getCell('A'.$i)->getValue()!=''){
						$monumber = $excel->getActiveSheet()->getCell('C'.$i)->getValue();
						$itemnumber = $excel->getActiveSheet()->getCell('B'.$i)->getValue();
						$itemnum =  ltrim(str_replace("-","",substr($itemnumber,strrpos($itemnumber,"-"))),0);
						$sonumber = substr($itemnumber,0,strrpos($itemnumber,"-"));
						$ponumber = $excel->getActiveSheet()->getCell('O'.$i)->getValue();
						$ddate =  $excel->getActiveSheet()->getCell('P'.$i)->getValue();
						if(substr($ponumber,0,1)=="I"||substr($ponumber,0,1)=="i"){
							$date  =  date('Y-m-d', strtotime($ddate. ' + 21 days'));
						}else{
							$date = $ddate;
						}
						
						$sql = "SELECT item_number,so_number FROM item WHERE so_number LIKE '$sonumber%' and item_number  = '$itemnum'";
						$query = $con->query($sql);
						$data = $query->fetch_row();
						if($monumber!=''&&$ponumber!=''){
							if($data[0]!=''){
								$item_number = $data[0];
								$so_number = $data[1];
								
								$datapo = MoNumber::__checkMoPo($con,$monumber,$ponumber,$monumber);
								if($datapo==1){
									$datap = MoNumber::__po($con,$ponumber);
									$rowp = $datap->fetch_row();
									if($datapo[1]!=$monumber&&$datapo[2]!=$ponumber){
										echo MoNumber::__addPo($con,$ponumber,$date,$user,$today,$monumber);
										echo '<tr style="background-color:#2ed573;color:black">';
										echo	'<td>'.$j.'</td>';
										echo	'<td>'.$monumber.'</td>';
										echo	'<td>'.$ponumber.'</td>';
										echo	'<td>'.$ddate.'</td>';
										echo	'<td>'.$date.'</td>';
										echo	'<td>Successfully Added</td>';
										echo '</tr>';
										
									}else{
										echo '<tr style="background-color:#ff4757;color:black">';
										echo	'<td>'.$j.'</td>';
										echo	'<td>'.$monumber.'</td>';
										echo	'<td>'.$ponumber.'</td>';
										echo	'<td>'.$ddate.'</td>';
										echo	'<td>'.$date.'</td>';
										echo	'<td>Mo number : '.$monumber.' and po number: '.$ponumber.' is already exist in the system!</td>';
										echo '</tr>';
									}
									
									
								}else{
									echo '<tr style="background-color:#ff4757;color:black">';
									echo	'<td>'.$j.'</td>';
									echo	'<td>'.$monumber.'</td>';
									echo	'<td>'.$ponumber.'</td>';
									echo	'<td>'.$ddate.'</td>';
									echo	'<td>'.$date.'</td>';
									echo	'<td>PO Number already exist in the system</td>';
									echo '</tr>';
								}
							
								
								
							}else{
								echo '<tr style="background-color:#ff4757;color:black">';
								echo	'<td>'.$j.'</td>';
								echo	'<td>'.$monumber.'</td>';
								echo	'<td>'.$ponumber.'</td>';
								echo	'<td>'.$ddate.'</td>';
								echo	'<td>'.$date.'</td>';
								echo	'<td>Not exist in the system</td>';
								echo '</tr>';
							}
						}else{
							echo '<tr style="background-color:#ff4757;color:black">';
							echo	'<td>'.$j.'</td>';
							echo	'<td>'.$monumber.'</td>';
							echo	'<td>'.$ponumber.'</td>';
							echo	'<td>'.$ddate.'</td>';
							echo	'<td>'.$date.'</td>';
							echo	'<td>Incomplete data</td>';
							echo '</tr>';
						}
						$i++;
						$j++;
						
					}
					
				}
			
				
			}
		break;
		case 6:
			$fileName = explode(".",$_FILES["file"]["name"]);
			$extension = strtoupper($fileName[1]);
			if($_FILES["file"]["name"]==''){
				//"File is empty!"
			
			}else{
				if($extension == 'XLSX' || $extension == 'ODS' || $extension == 'XLS' || $extension == 'CSV'){
					 
					$inputFile=$_FILES['file']['tmp_name'];
					$excel = PHPExcel_IOFactory::load($inputFile);
					$excel->setActiveSheetIndex(0);

					$i=2;
					$j=1;
					$poarray = array();
					while($excel->getActiveSheet()->getCell('A'.$i)->getValue()!=''){
						
						/*$ponumber = $excel->getActiveSheet()->getCell('B'.$i)->getValue();
						//$deliverydate = $excel->getActiveSheet()->getCell('R'.$i)->getValue();
						$qtyordered = $excel->getActiveSheet()->getCell('W'.$i)->getValue();
						
						$balance = $excel->getActiveSheet()->getCell('AH'.$i)->getValue();
						
						$balance = $excel->getActiveSheet()->getCell('M'.$i)->getValue();*/
						
						
						$ponumber = $excel->getActiveSheet()->getCell('A'.$i)->getValue();
						//$deliverydate = $excel->getActiveSheet()->getCell('R'.$i)->getValue();
						$qtyordered = $excel->getActiveSheet()->getCell('V'.$i)->getValue();
						
						$balance = $excel->getActiveSheet()->getCell('AC'.$i)->getValue();
						
							$poarray[$j]['ponumber'] = $ponumber;
							$poarray[$j]['qtyordered'] = $qtyordered;
							$poarray[$j]['balance'] = $balance;
							//$poarray[$j]['deliverydate'] = date('Y-m-d', PHPExcel_Shared_Date::ExcelToPHP($deliverydate));
							
							
						$i++;
						$j++;
					}	
				
					
					

					$res  = array();
					$maxdate = 0;
					foreach($poarray as $vals){
						if(array_key_exists($vals['ponumber'],$res)){
							$res[$vals['ponumber']]['ponumber'] = $vals['ponumber'];
							$res[$vals['ponumber']]['qtyordered']    += $vals['qtyordered'];
							$res[$vals['ponumber']]['balance']   += $vals['balance'];
							//$res[$vals['ponumber']]['deliverydate']   += $vals['deliverydate'];
							/*if(strtotime($vals['deliverydate'])>$maxdate){
								$maxdate =  $vals['deliverydate'];
								$res[$vals['ponumber']]['deliverydate'] = $maxdate;
							}*/
						}
						else{
							$res[$vals['ponumber']]  = $vals;
						}
					}
					$p =1;
					foreach($res as $key => $datapo){
						$datap = MoNumber::__po($con,$datapo['ponumber']);
						$rowp = $datap->fetch_row();
						if($rowp[0]!=''){
							if($datapo['balance']==0){
								MoNumber::__updatePo($con,$datapo['ponumber'],'fd');
								echo '<tr style="background-color:#2ed573;color:black">';
								echo	'<td>'.$p.'</td>';
								echo	'<td>'.$datapo['ponumber'].'</td>';
								echo	'<td>'.$datapo['qtyordered'].'</td>';
								echo	'<td>'.$datapo['balance'].'</td>';
								echo	'<td>Fully Received</td>';
								echo '</tr>';
							}else if($datapo['balance']==$datapo['qtyordered']){
								MoNumber::__updatePo($con,$datapo['ponumber'],'ordered');
								echo '<tr style="background-color:#2ed573;color:black">';
								echo	'<td>'.$p.'</td>';
								echo	'<td>'.$datapo['ponumber'].'</td>';
								echo	'<td>'.$datapo['qtyordered'].'</td>';
								echo	'<td>'.$datapo['balance'].'</td>';
								echo	'<td>Ordered</td>';
								echo '</tr>';
								
							}else if($datapo['qtyordered']>$datapo['balance']){
								MoNumber::__updatePo($con,$datapo['ponumber'],'pd');
								echo '<tr style="background-color:#2ed573;color:black">';
								echo	'<td>'.$p.'</td>';
								echo	'<td>'.$datapo['ponumber'].'</td>';
								echo	'<td>'.$datapo['qtyordered'].'</td>';
								echo	'<td>'.$datapo['balance'].'</td>';
								echo	'<td>Partially Received</td>';
								echo '</tr>';
								
							}
						}else{
							echo '<tr style="background-color:#ff4757;color:black">';
							echo	'<td>'.$p.'</td>';
							echo	'<td>'.$datapo['ponumber'].'</td>';
							echo	'<td>'.$datapo['qtyordered'].'</td>';
							echo	'<td>'.$datapo['balance'].'</td>';
							echo	'<td>Not exist in the system</td>';
							echo '</tr>';
						}
						$p++;	
					}
				}else{
					//"Invalid file"
					echo 2;
				}
			}
		break;
	}
}



?>