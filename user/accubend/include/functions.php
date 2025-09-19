<?php 
function cleanVariable($con,$data){
	$data = str_replace("/","",$data);
	$data = str_replace('""',"",$data);
	$data = str_replace('&',"",$data);
	$data = str_replace('^',"",$data);
	$data = str_replace('<',"",$data);
	$data = str_replace('>',"",$data);
	$data = str_replace(',',"",$data);
	$data = str_replace('{',"",$data);
	$data = str_replace('}',"",$data);
	$data = str_replace('`',"",$data);
	$data = str_replace('*',"",$data);
	$data = str_replace('[',"",$data);
	$data = str_replace(']',"",$data);
	$data = str_replace('{',"",$data);
	$data = str_replace('}',"",$data);
	$data =  stripslashes($data);
	$data = strip_tags($data);
	$data = trim($data);
	$data = html_entity_decode($data);
	$data = mysqli_real_escape_string($con, $data);
	$data =  htmlspecialchars($data);
	return $data;
}
function selectCtrl($con,$so,$item){
	$sql1 = "SELECT ctrl_num from control_number WHERE so_number = '$so' and item_number = '$item'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	 return $data[0];
}
function getName($con,$id){
		$sql1 = "SELECT username from user WHERE user_id = '$id' ";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}

function countItem($con,$item,$so,$status){
	$sql1 = "SELECT count(ctrl_num) from control_number WHERE item_number = '$item' and so_number = '$so'  and ctrl_status = '$status'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	 return $data[0];
}

function countAll($con,$item,$so){
	$sql1 = "SELECT count(ctrl_num) from control_number WHERE item_number = '$item' and so_number = '$so'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	 return $data[0];
}


function checkIfDone($con,$ctrl_num){
	$sql1 = "Select is_finished from assign_ctrl WHERE ctrl_number = '$ctrl_num'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	 return $data[0];
}

function checkCtrl($con,$ctrl_num){
	$sql1 = "Select ctrl_status from control_number WHERE ctrl_num = '$ctrl_num'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	 return $data[0];
}
function isAssign($con,$ctrl){
	$sql1 = "Select assign_id from assign_ctrl WHERE ctrl_number = '$ctrl'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	 return $data[0];
}
function selectActual($con,$item,$so,$ctrl){
	
	$sql1 = "Select actual_qty from item_balance WHERE  so_num = '$so' and item_number ='$item' and ctrl_number = '$ctrl'";
	$result1 = mysqli_query($con,$sql1);
	if(mysqli_num_rows($result1)<0){
		return 0;
	}else{
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
}
function selectRemaining($con,$item,$so,$ctrl){
	
	$sql1 = "Select remaining_qty from item_balance WHERE so_num = '$so' and item_number ='$item' and ctrl_number = '$ctrl'";
	$result1 = mysqli_query($con,$sql1);
	if(mysqli_num_rows($result1)<0){
		return 0;
	}else{
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
}
function isFinished($con,$ctrl,$so){
	
	$sql1 = "Select is_finished from assign_ctrl WHERE ctrl_number = '$ctrl' and so_number='$so'";
	$result1 = mysqli_query($con,$sql1);
	if(mysqli_num_rows($result1)<0){
		return 0;
	}else{
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
}

function selectMin($con,$item,$so){
	
	$sql1 = "Select MIN(actual_qty) from item_balance WHERE so_num = '$so' and item_number ='$item'";
	$result1 = mysqli_query($con,$sql1);
	if(mysqli_num_rows($result1)<0){
		return 0;
	}else{
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
}
function getUsername($con,$id){
		$sql = "Select username from user WHERE user_id = '$id'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		return $rs[0];
}
function deleteHistory($con,$barcode){
	$sql = "DELETE FROM reject_history WHERE barcode = '$barcode'";
	$qry = mysqli_query($con,$sql);	
}
function checkScanMetal($con,$barcode){
	$sql = "Select metal_scan from barcode_destination WHERE barcode = '$barcode'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	return $rs[0];
}
function checkScanWelding($con,$barcode){
	$sql = "Select welding_scan from barcode_destination WHERE barcode = '$barcode'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	return $rs[0];
}
function checkScanPainting($con,$barcode){
	$sql = "Select painting_scan from barcode_destination WHERE barcode = '$barcode'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	return $rs[0];
}
function updateScan($con,$type,$barcode){
	switch($type){
		case 1:
			$sql1 = "UPDATE barcode_destination set metal_scan = 'no' WHERE barcode = '$barcode'";
					mysqli_query($con,$sql1);
			break;
		case 2:
			$sql2 = "UPDATE barcode_destination set welding_scan = 'no' WHERE barcode = '$barcode'";
					mysqli_query($con,$sql2);
			break;
		case 3:
			$sql3 = "UPDATE barcode_destination set painting_scan = 'no' WHERE barcode = '$barcode'";
					mysqli_query($con,$sql3);
			$sql4 = "UPDATE barcode_destination set conveyor_scan = 'no' WHERE barcode = '$barcode'";
					mysqli_query($con,$sql4);		
			break;	
				  
	}
	
}
function startNew($con,$barcode,$table){
	switch($table){
	case 'metal_forming':
			$sql2 = "UPDATE $table set end_date = NULL WHERE barcode = '$barcode'";
					mysqli_query($con,$sql2);
			break;		
	case 'welding':
	case 'painting':
			$sql3 = "UPDATE $table set start_date = NULL, end_date = NULL WHERE barcode = '$barcode'";
					mysqli_query($con,$sql3);
			break;
	case 'receiving':
			$sql1 = "UPDATE $table set receive_date = NULL WHERE barcode = '$barcode'";
					mysqli_query($con,$sql1);
			break;
		  break;		
	}
	
}
function updateIsset($con,$barcode){
	$sql1 = "UPDATE parts set isSet = 'yes' WHERE barcode = '$barcode'";
			mysqli_query($con,$sql1);
}
function updateStatus($con,$barcode,$status){
	$sql1 = "UPDATE parts set status = '$status' WHERE barcode = '$barcode'";
			mysqli_query($con,$sql1);
}
function addRejected($con,$barcode,$remarks,$date,$department,$reportedBy){
	$sql1 = "INSERT INTO rejected (barcode,remarks,reject_date,department,reportedBy) VALUES ('$barcode','$remarks','$date','$department','$reportedBy')";
			mysqli_query($con,$sql1);
}
function getAllPart($con,$cotrol_number,$so_number){
	$sql1 = "SELECT count(barcode) from receiving WHERE control_number = '$cotrol_number' and so_number = '$so_number'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	return $data[0];
}
function getAllRcvd($con,$cotrol_number,$so_number){
	$sql1 = "SELECT count(barcode) from receiving WHERE control_number = '$cotrol_number' and so_number = '$so_number' and receive_date!=''";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	return $data[0];
}
function getMetalData($con,$barcode){
	$sql = "Select start_date,end_date from metal_forming WHERE barcode = '$barcode'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	$data['start'] = $rs[0];
	$data['end'] = $rs[1];
	return $data;
}
function getWeldingData($con,$barcode){
	$sql = "Select start_date,end_date from welding WHERE barcode = '$barcode'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	$data['start'] = $rs[0];
	$data['end'] = $rs[1];
	return $data;
}
function getPaintingData($con,$barcode){
	$sql = "Select start_date,end_date from painting WHERE barcode = '$barcode'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	$data['start'] = $rs[0];
	$data['end'] = $rs[1];
	return $data;
}
function getConveyorData($con,$barcode){
	$sql = "Select start_date,end_date from conveyor WHERE barcode = '$barcode'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	$data['start'] = $rs[0];
	$data['end'] = $rs[1];
	return $data;
}
function getTotalBarcode($con,$barcode){
	$sql1 = "SELECT count(barcode) from receiving WHERE barcode = '$barcode' and receive_date!=''";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	return $data[0];
}

function getBarcodeQty($con,$key,$ctrl,$so){
	$sql1 = "SELECT sum(qty) from parts WHERE barcode_key = '$key' and control_number = '$ctrl' and so_number = '$so'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	return $data[0];
	
}
function getReceivedBarcode($con,$key,$control_number,$so_number){
	$sql1 = "Select count(p.barcode) from parts p LEFT JOIN receiving r ON p.barcode = r.barcode WHERE p.barcode_key = '$key' and p.control_number = '$control_number' and p.so_number = '$so_number' and r.receive_date!='' ";
	$res = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($res);
	return $data[0];
}
function deleteConveyor($con,$barcode){
	$sql = "DELETE FROM conveyor WHERE barcode = '$barcode'";
	mysqli_query($con,$sql);
}
function checkIfIsset($con,$control){
		$sql = "Select isSet from parts WHERE control_number = '$control' AND isSet = 'no'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		return $rs[0];
}
function startMetal($con,$control,$date){
	$sql = "UPDATE metal_forming SET start_date='$date' WHERE control_number = '$control' and start_date IS NULL";
	$query = mysqli_query($con,$sql);
}
function getBarcodeKey($con,$barcode){
	$sql = "Select barcode_key from parts WHERE barcode = '$barcode'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	return $rs[0];
	
}
	function getStatus($status){
		
		switch($status){
			case "P": $data = "PARTIAL";
					  break;
			case "C": $data = "COMPLETE";
					  break;		  
			case "CP": $data = "COMPLETION OF PARTIAL";
					  break;		
			case "DR": $data = "DESIGN REVISION";
					  break;	
			case "MR": $data = "MFG. REWORK";
					  break;
			case "MM": $data = "MFG. MISPLACED";
					  break;
			case "RP": $data = "REPAINT";
					  break;
			case "ME": $data = "MFG. ERROR";
					  break;
			case "CE": $data = "CAD ERROR";
					  break;
		}
		return $data;
	}
	function checkBarcodeDestination($con,$barcode){
		$sql = "Select * from barcode_destination WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		$data['metal_process'] = $rs[2];
		$data['welding_process'] = $rs[4];
		$data['painting_process'] = $rs[6];
		$data['conveyor_process'] = $rs[8];
		return $data;
	}
	function checkDetails($con,$barcode){
		$sql = "SELECT MAX(w.`end_date`)AS latest,
				COUNT(CASE WHEN cp.isFound = 'yes' THEN 1 END)AS FOUND, 
				COUNT(cp.combine_id)AS qty FROM combine_parts cp
				LEFT JOIN welding w ON cp.`barcode_parts` = w.`barcode`
				WHERE cp.barcode_main = '$barcode'";
		$query = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($query);
		$data['latest'] = $rs[0];
		$data['isFound'] = $rs[1];
		$data['total_qty'] = $rs[2];
		return $data;
	}
	function checkControlIfExist($con,$ctrl_id){
		try{
			$sql = "SELECT 
					  * 
					FROM
					  accubend_estimated_date_finished a 
					WHERE a.`control_number` = ".$ctrl_id." ";
			$query = mysqli_query($con,$sql);
			if($query){
				$count = mysqli_num_rows($query);
				return $count;
			}
			throw new Exception("Invalid Query!");
		}catch(Exception $e){
			$e->getMessage();
		}
		
				
	}
	function getDaysRemaining($delivery_date,$percentage){
		$then = $delivery_date;
							 
		//Convert it into a timestamp.
		$then = strtotime($then);
							 
		//Get the current timestamp.
		$now = time();
							 
		//Calculate the difference.
		$difference = ($then)-$now;
							 
		//Convert seconds into days.
		$days = floor($difference / (60*60*24) );
		if($percentage<100){
			$days =  ($days+1);
		}
		return $days;	
	}
	function nearlyDelayed($con){
		$count = 0;
		$sql = "SELECT 
				  c.`ctrl_num`,
				  ae.*,
				  s.`so_number`,
				  s.`cust_name`,
				  s.`prject_name`,
				  GROUP_CONCAT(c.item_number) AS item_number,
				  COUNT(r.`barcode`) AS total_barcode,
				  SUM(IF(r.`receive_date` != '', 1, 0)) AS total_receive 
				FROM
				  accubend_estimated_date_finished ae 
				  LEFT JOIN control_number c 
					ON ae.`control_number` = c.`ctrl_num` 
				  LEFT JOIN so_number s 
					ON c.`so_number` = s.`so_number` 
				  LEFT JOIN receiving r 
					ON c.`ctrl_num` = r.`control_number` 
				WHERE s.`status` = 'pending' 
				GROUP BY c.`ctrl_num`,
				  r.`control_number` ";
		$result_ctrlnum = mysqli_query($con,$sql);
		if(mysqli_num_rows($result_ctrlnum)>0){
			while($row_so = mysqli_fetch_assoc($result_ctrlnum)){
				$percentage = ($row_so['total_barcode']<1?0:($row_so['total_receive']/$row_so['total_barcode'])*100);
				if($percentage<100){
					if(getDaysRemaining($row_so['estimated_date'],$percentage)<=7){
						$count+=1;
					}
				}
			}
		}
		return $count;
	}
	function getSoNumber($con,$ctrl){
		$sql1 = "SELECT so_number from control_number WHERE ctrl_num = '$ctrl' ";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		if($result1){
			return $data[0];
		}else{
			return 'Invalid Data'	;
		}
	}
	function getSubParts($con,$id){
		$sql1 = "SELECT barcode_parts from combine_parts WHERE barcode_main = '$id' ";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	function countAccepteControl($con){
		$sql = "Select ctrl_num from control_number WHERE new_ctrl='no' and is_assign=0 GROUP BY ctrl_num ";
		$result1 = mysqli_query($con,$sql);
		$count  = mysqli_num_rows($result1);
		return $count;	
	}
	function countAssignedControl($con){
		 $sql = "Select is_finished from assign_ctrl WHERE is_finished='no'";
		 $result1 = mysqli_query($con,$sql);
		 $count  = mysqli_num_rows($result1);
		return $count;	
	}
	function countBarcodeCreate($con){
		$sql_checkSo = "SELECT c.ctrl_num FROM control_number c LEFT JOIN so_number s ON c.so_number = s.so_number WHERE c.isBarcode_Created = '1' and c.ctrl_num!='' and s.status = 'pending'  GROUP BY c.ctrl_num ";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_num_rows($result);
		return $row;
	}
	function countReportedBarcode($con){
		$sql_checkSo = "SELECT reject_id FROM reject_history ";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_num_rows($result);
		return $row;
	}
		
	
		