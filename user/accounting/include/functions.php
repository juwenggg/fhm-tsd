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


function getDr($con,$dr){
	$sql1 = "SELECT dr_number from sales_invoice WHERE dr_number = '$dr'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	 return $data[0];
}


function getItemDetails($con,$details,$item){
	$sql1 = "SELECT $details from item WHERE item_number = '$item'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	 return $data[0];
}

function getItemDetail($con,$details,$item,$so){
	$sql1 = "SELECT $details from item WHERE item_number = '$item' and so_number = '$so'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	 return $data[0];
}

function getSoItemDetails($con,$item_number,$so_number){
	$sql = "Select section,lcf,ium,panel_desc,prod_line,qty from item WHERE item_number = '$item_number' and so_number = '$so_number'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	$data['section'] = $rs[0];
	$data['lcf'] = $rs[1];
	$data['ium'] = $rs[2];
	$data['panel_desc'] = $rs[3];
	$data['prod_line'] = $rs[4];
	$data['qty'] = $rs[5];
	return $data;
}