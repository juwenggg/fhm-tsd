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
function selectActual($con,$item,$so){
	
	$sql1 = "Select MIN(actual_qty) from item_balance WHERE  so_num = '$so' and item_number ='$item'";
	$result1 = mysqli_query($con,$sql1);
	if(mysqli_num_rows($result1)<0){
		return 0;
	}else{
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
}
function selectRemaining($con,$item,$so){
	
	$sql1 = "Select remaining_qty from item_balance WHERE so_num = '$so' and item_number ='$item'";
	$result1 = mysqli_query($con,$sql1);
	if(mysqli_num_rows($result1)<0){
		return 0;
	}else{
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
}
function selectMfgActual($con,$item,$so){
	
	$sql1 = "Select SUM(item_done) AS item_done from mfg_qty_made WHERE item_number ='$item' and so_number = '$so' ";
	$result1 = mysqli_query($con,$sql1);
	if(mysqli_num_rows($result1)<0){
		return 0;
	}else{
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
}
function selectMfgRemaining($con,$item,$so){
	
	$sql1 = "Select item_remaining from mfg_qty_made WHERE item_number ='$item' and so_number = '$so'";
	$result1 = mysqli_query($con,$sql1);
	if(mysqli_num_rows($result1)<0){
		return 0;
	}else{
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
}
function getMfgData($con,$item,$so){
	$sql = "Select item_done,item_remaining,date_fabricated from mfg_qty_made WHERE item_number = '$item' and so_number = '$so'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	$data['item_done'] = $rs[0];
	$data['item_remaining'] = $rs[1];
	$data['date_fabricated'] = $rs[2];
	return $data;
}
function getDateF($con,$item,$so){
	
	$sql1 = "Select date_fabricated from mfg_qty_made WHERE item_number ='$item' and so_number = '$so'";
	$result1 = mysqli_query($con,$sql1);
	if(mysqli_num_rows($result1)<0){
		return 0;
	}else{
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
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
function countPendingItem($con,$so_number){
	$sql1 = "SELECT count(item_number) from item WHERE so_number = '$so_number' and status='pending'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	return $data[0];
}
function countAllItem($con,$so_number){
	$sql1 = "SELECT count(item_number) from item WHERE so_number = '$so_number'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	return $data[0];
}
function countItemComplete($con,$so_number){
	$sql1 = "SELECT count(item_number) from mfg_qty_made WHERE so_number = '$so_number' and item_remaining='0'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	return $data[0];
}
function countPendingItemStocked($con,$so_number){
	$sql1 = "SELECT count(approved_id) from approved_item WHERE so_number = '$so_number' and process = 'mfg' and isSet = 'yes' and isMfgComplete = 'no'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	return $data[0];
}
function getItemDetails($con,$so,$item){
		$sql = "Select section,lcf,ium,panel_desc,prod_line,qty,edw,delivery_date from item WHERE item_number = '$item' and so_number = '$so'";
		$query = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($query);
		$row['section'] = $data[0];
		$row['lcf'] = $data[1];
		$row['ium'] = $data[2];
		$row['panel_desc'] = $data[3];
		$row['prod_line'] = $data[4];
		$row['qty'] = $data[5];
		$row['edw'] = $data[6];
		$row['dd'] = $data[7];
		return $row;
}
function updateMfgQty($con,$so,$item){
	$sql = "UPDATE approved_item set isMfgComplete = 'yes' WHERE so_number = '$so' and item_number = '$item'";
	mysqli_query($con,$sql);
	
}
function checkMfgExist($con,$so,$items){
	 $count = 0;
	 $sql = "SELECT mfg_id from mfg_qty_made WHERE item_number = '$items' and so_number = '$so'";
	 $result1 = mysqli_query($con,$sql);
	 $count = mysqli_num_rows($result1);
	 
	 return $count;
}


