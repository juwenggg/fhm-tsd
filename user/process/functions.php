<?php 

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
function checkDr($con,$items,$so){
	$sql = "SELECT delivery_id FROM delivery_receipt WHERE item_number = '$items' AND so_number = '$so'";
	$result = mysqli_query($con,$sql);
	$count = mysqli_num_rows($result);
	return $count;
}	