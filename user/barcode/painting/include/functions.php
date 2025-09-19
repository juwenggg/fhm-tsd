<?php 

function selectCtrl($con,$so,$item){
	$sql1 = "SELECT ctrl_num from control_number WHERE so_number = '$so' and item_number = '$item'";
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
function checkIfIsset($con,$barcode){
		$sql = "Select isSet from parts WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		return $rs[0];
	}
function getDept($con,$id){
		$sql = "Select department from user WHERE user_id = '$id'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		return $rs[0];
	}
function getMssage($con,$id){
		$sql = "Select notif_message from notification_message WHERE notif_id = '$id'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		return $rs[0];
	}
function notif($con,$from,$to,$messageId,$barcode,$notifdate){
		$sql1 = "INSERT INTO notification (notifFrom,notifTo,messageId,barcode,notifdate) VALUES ('$from','$to','$messageId','$barcode','$notifdate')";
		$queryInsert = mysqli_query($con,$sql1);
}
function updateisSet($con,$type,$barcode){
	$sql2 = "UPDATE parts set isSet = '$type' WHERE barcode = '$barcode'";
	mysqli_query($con,$sql2);
}
function deleteReport($con,$barcode){
	$sql = "Delete from reject_report WHERE barcode = '$barcode'";
	$queryDel = mysqli_query($con,$sql);
}
function insertReject($con,$barcode,$remarks,$date,$user,$department,$reportedBy,$reportedDept){
	$sql = "INSERT INTO reject_history (barcode,remarks,reject_date,reject_by,department,reported_by,reported_dpt) VALUES ('$barcode','$remarks','$date','$user','$department','$reportedBy','$reportedDept')";
	mysqli_query($con,$sql);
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
function getAllPart($con,$cotrol_number,$so_number){
	$sql1 = "SELECT count(barcode) from receiving WHERE control_number = '$cotrol_number' and so_number = '$so_number'";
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
