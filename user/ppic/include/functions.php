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
function getUser($con,$userid){
		$sql_checkSo = "Select username from user  WHERE user_id = '$userid'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];
	}
	function getDeliveryWeek($con,$so,$items){
		$sql_checkSo = "Select edw,delivery_date from item  WHERE item_number ='$items' and so_number = '$so'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0].'th Week ('.$row[1].' )';
	}
	function updateStatus($con,$mo_id){
		$sql_checkSo = "UPDATE mo_component set comp_status = 'delivered' WHERE mo_componentId = '$mo_id'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0].'th Week ('.$row[1].' )';
	}
	function getSoItem($con,$mo_id){
		$sql_checkSo = "Select so_number, item_number from mo_number where mo_number = '$mo_id'";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		$so_number = $row[0];
		$item_number = $row[1];
		return array($so_number,$item_number);
		
	}
	function getDaysRemaining($date,$duedate){
		$date1=date_create($date);
		$date2=date_create($duedate);
		$diff=date_diff($date1,$date2);
		$remaining =  $diff->format("%R%a");
		
		$begin = new DateTime( $date );
		$end = new DateTime( $duedate );
		
		$interval = DateInterval::createFromDateString('1 day');
		$period = new DatePeriod($begin, $interval, $end);
		$count = 0;
		foreach ( $period as $dt ){
		 	$unixTimestamp = strtotime($dt->format( "l Y-m-d \n" ));
			$dayOfWeek = date("l", $unixTimestamp);
			if($dayOfWeek=="Sunday"){
				$count++;
			}
		}
		$totalDay =  $remaining-$count;
		return $totalDay;
	}
	function ifPoExistInMo($con,$mo_number,$po_number){
		$sql = "Select po_number from mo_po WHERE  mo_number = '$mo_number' AND po_number = '$po_number'";
		$query = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($query);
		return $data;
		
	}
	function checkifMoIsEmpty($con,$mo_num){
		$sql = "Select mo_fileId from mo_file WHERE  mo_number = '$mo_num'";
		$query = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($query);
		return $data;
	}
	function checkIfMoNoPo($con,$mo_num){
		$sql = "Select mo_poId from mo_po WHERE  mo_number = '$mo_num'";
		$query = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($query);
		return $data;
	}
	function getStatus($status){
		switch($status){
			case 'ordered';
				  $data = "ORDERED";
				  break;
			case 'fd':
				  $data = "FULLY DELIVERED";
				  break;
			case 'pd':
				   $data = "PARTIALLY DELIVERED";
					break;
					
		}
		return $data;
	}