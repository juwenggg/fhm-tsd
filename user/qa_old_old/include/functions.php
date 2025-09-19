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