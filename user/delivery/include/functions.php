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

function sanitizeInput($input)
{
    $input = trim($input); // Remove leading and trailing whitespaces
    $input = stripslashes($input); // Remove backslashes
    $input = htmlspecialchars($input); // Convert special characters to HTML entities
    return $input;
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
	
	$sql1 = "Select actual_qty from item_balance WHERE  so_num = '$so' and item_number ='$item'";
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
	
	$sql1 = "Select item_done from mfg_qty_made WHERE item_number ='$item' and so_number = '$so' ";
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
function selectFpftActual($con,$item,$so){
	
	$sql1 = "Select sum(fpft_actual) from fpft WHERE item_number ='$item' and so_number = '$so'";
	$result1 = mysqli_query($con,$sql1);
	if(mysqli_num_rows($result1)<0){
		return 0;
	}else{
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
}
function mfgDateFab($con,$item,$so){
	$sql1 = "Select date_fabricated from mfg_qty_made WHERE item_number ='$item' and so_number = '$so'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	 return $data[0];
}
function getCtrl($con,$item,$so,$ctrl){
	$sql1 = "Select ctrl_num from delivery_receipt WHERE item_number ='$item' and so_number = '$so' and ctrl_num = '$ctrl'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	 return $data[0];
}
function getDrDate($con,$item,$so,$ctrl){
	$sql1 = "Select dr_date from delivery_receipt WHERE item_number ='$item' and so_number = '$so' and ctrl_num = '$ctrl'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	 return $data[0];
}

function selectActual_Delivered($con,$item,$so){
	
	$sql1 = "Select sum(qty) from delivery WHERE so_number = '$so' and item_number ='$item'";
	$result1 = mysqli_query($con,$sql1);
	if(mysqli_num_rows($result1)<0){
		return 0;
	}else{
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
}

function countQty($con,$dr){
	$sql1 = "SELECT SUM(dr_qty) from delivery_receipt WHERE dr_number = '$dr'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	return $data[0];
}
function updateStatus($con,$item,$so,$item_qty,$deliver_qty){
	if($item_qty==$deliver_qty){
		$sql1 = "UPDATE item SET status = 'ok' WHERE item_number = '$item' and so_number = '$so'";
		$result1 = mysqli_query($con,$sql1);
	}
}
function countStatus($con,$so){
	$sql1 = "Select COUNT(status) from item WHERE so_number = '$so' and status = 'ok'";
	$result1 = mysqli_query($con,$sql1);
	if(mysqli_num_rows($result1)<0){
		return 0;
	}else{
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	
}

function countAllItem($con,$so){
	$sql1 = "Select COUNT(item_number) from item WHERE so_number = '$so'";
	$result1 = mysqli_query($con,$sql1);
	if(mysqli_num_rows($result1)<0){
		return 0;
	}else{
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	
}
function updateSo($con,$so){
		$sql1 = "UPDATE so_number SET status = 'ok' WHERE so_number = '$so'";
		$result1 = mysqli_query($con,$sql1);
}

function getStatus($con,$so_number){
	$sql1 = "SELECT status from so_number WHERE so_number = '$so_number'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	return $data[0];
}
function insertParts($con,$barcode,$barcode_key,$parts,$qty,$control_number,$so_number,$part_filename,$date_created){
	$sql = "INSERT INTO parts_delivered (barcode, barcode_key, parts, qty, control_number, so_number, part_filename, date_created) VALUES ('$barcode', '$barcode_key', '$parts', '$qty', '$control_number', '$so_number', '$part_filename', '$date_created')";
	mysqli_query($con,$sql);	
	
}
function getSoNumber($con,$dr){
	$sql1 = "SELECT so_number from delivery_receipt WHERE dr_number = '$dr'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	return $data[0];
}

function moveTo($con,$table,$barcode,$control_number,$so_number,$start_date,$end_date){
	$sql = "INSERT INTO $table (barcode,control_number,so_number,start_date,end_date) VALUES ('$barcode','$control_number','$so_number','$start_date','$end_date')";
	mysqli_query($con,$sql);	
}

function moveReceiving($con,$barcode,$control_number,$so_number,$receive_date){
	$sql = "INSERT INTO receiving_delivered (barcode,control_number,so_number,receive_date) VALUES ('$barcode','$control_number','$so_number','$receive_date')";
	mysqli_query($con,$sql);
}
