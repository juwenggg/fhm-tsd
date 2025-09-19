 <?php 
 	function getAccubendQty($con,$so,$item){
		$sql1 = "SELECT actual_qty from item_balance WHERE so_num = '$so' and item_number = '$item'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	function getMfgQty($con,$so,$item){
		$sql1 = "SELECT item_done from mfg_qty_made WHERE item_number = '$item' and so_number = '$so'" ;
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	function getFpft($con,$so,$item){
		$sql1 = "SELECT sum(fpft_actual) from fpft WHERE item_number = '$item' and so_number = '$so'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	function getDeliveredQty($con,$so,$item){
		$sql1 = "SELECT sum(qty) from delivery WHERE so_number = '$so' and item_number = '$item'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	function getDeliveredDate($con,$so,$item){
		$sql1 = "SELECT date from delivery WHERE so_number = '$so' and item_number = '$item'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	function getCIC($con,$so,$item){
		$sql1 = "SELECT cadInCharge from approved_item WHERE so_number = '$so' and item_number = '$item'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	function geTMIC($con,$so,$item){
		$sql1 = "SELECT mfg_approvedBY from control_number WHERE item_number = '$item' and so_number = '$so'";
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
	function getMoNumber($con,$so,$items){
		$sql1 = "SELECT mo_number from  mo_number WHERE so_number = '$so'  and item_number = '$items'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	function getEtac($con,$mo){
		$sql1 = "SELECT etac from mo_component WHERE mo_number = '$mo'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	function getStatus($con,$mo){
		$sql1 = "SELECT comp_status from mo_component WHERE mo_number = '$mo'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	function checkPdf($con,$so,$item){
		$sql1 = "SELECT pdf_file from approved_item WHERE so_number = '$so' and item_number = '$item'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	 function getCadDwg($con,$so,$item){
	  $sql1 = "SELECT dwg from control_number WHERE item_number = '$item' and so_number = '$so'";
	  $result1 = mysqli_query($con,$sql1);
	  $data = mysqli_fetch_row($result1);
	  return $data[0];
  }
   function getCadDwg1($con,$so,$item){
	  $sql1 = "SELECT dwg1 from control_number WHERE item_number = '$item' and so_number = '$so'";
	  $result1 = mysqli_query($con,$sql1);
	  $data = mysqli_fetch_row($result1);
	  return $data[0];
  }
   function getCadDwg2($con,$so,$item){
	  $sql1 = "SELECT dwg2 from control_number WHERE item_number = '$item' and so_number = '$so'";
	  $result1 = mysqli_query($con,$sql1);
	  $data = mysqli_fetch_row($result1);
	  return $data[0];
  }
  function checkBom($con,$so_number,$item_number){
	  $sql = "Select bom_file from bom WHERE item_number = '$item_number' and so_number = '$so_number'";
	  $result = mysqli_query($con,$sql);
	  $data = mysqli_fetch_row($result);
	  return $data[0];
	  
  }
   function checkBoc($con,$so_number,$item_number){
	  $sql = "Select boc_file from boc WHERE item_number = '$item_number' and so_number = '$so_number'";
	  $result = mysqli_query($con,$sql);
	  $data = mysqli_fetch_row($result);
	  return $data[0];
	  
  }
   function checkBomAddDeduct($con,$so_number,$item_number){
	  $sql = "Select bom_file from bom WHERE item_number = '$item_number' and so_number = '$so_number' and isAdd_Dec = 'yes'";
	  $result = mysqli_query($con,$sql);
	  $data = mysqli_fetch_row($result);
	  return $data[0];
	  
  }
  function checkBocAddDeduct($con,$so_number,$item_number){
	  $sql = "Select bom_file from bom WHERE item_number = '$item_number' and so_number = '$so_number' and isAdd_Dec = 'yes'";
	  $result = mysqli_query($con,$sql);
	  $data = mysqli_fetch_row($result);
	  return $data[0];
	  
  }
  function getSoStatus($con,$so_number){
	  $sql = "Select status from so_number WHERE so_number = '$so_number' ";
	  $result = mysqli_query($con,$sql);
	  $data = mysqli_fetch_row($result);
	  return $data[0];
  }
  function getAllRcvd($con,$cotrol_number,$so_number){
	$sql1 = "SELECT count(barcode) from receiving WHERE control_number = '$cotrol_number' and so_number = '$so_number' and receive_date!=''";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	return $data[0];
}
function getMetalData($con,$barcode){
	$sql = "Select start_date,end_date from metal_forming_delivered WHERE barcode = '$barcode'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	$data['start'] = $rs[0];
	$data['end'] = $rs[1];
	return $data;
}
function getWeldingData($con,$barcode){
	$sql = "Select start_date,end_date from welding_delivered WHERE barcode = '$barcode'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	$data['start'] = $rs[0];
	$data['end'] = $rs[1];
	return $data;
}
function getPaintingData($con,$barcode){
	$sql = "Select start_date,end_date from painting_delivered WHERE barcode = '$barcode'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	$data['start'] = $rs[0];
	$data['end'] = $rs[1];
	return $data;
}
function getConveyorData($con,$barcode){
	$sql = "Select start_date,end_date from conveyor_delivered WHERE barcode = '$barcode'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	$data['start'] = $rs[0];
	$data['end'] = $rs[1];
	return $data;
}
function getMetalData1($con,$barcode){
	$sql = "Select start_date,end_date from metal_forming WHERE barcode = '$barcode'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	$data['start'] = $rs[0];
	$data['end'] = $rs[1];
	return $data;
}
function getWeldingData1($con,$barcode){
	$sql = "Select start_date,end_date from welding WHERE barcode = '$barcode'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	$data['start'] = $rs[0];
	$data['end'] = $rs[1];
	return $data;
}
function getPaintingData1($con,$barcode){
	$sql = "Select start_date,end_date from painting WHERE barcode = '$barcode'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	$data['start'] = $rs[0];
	$data['end'] = $rs[1];
	return $data;
}
function getConveyorData1($con,$barcode){
	$sql = "Select start_date,end_date from conveyor WHERE barcode = '$barcode'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	$data['start'] = $rs[0];
	$data['end'] = $rs[1];
	return $data;
}
function checkBarocdeIfNull($con,$so_number,$item_number){
	$sql = "
		SELECT  COUNT(p.`barcode`)
		FROM control_number c
		LEFT JOIN parts p ON c.`ctrl_num` = p.`control_number`
		WHERE c.so_number = '$so_number' AND c.item_number = '$item_number' 

	";
	$result = mysqli_query($con,$sql);
	$data = mysqli_fetch_row($result);
	return $data[0];
	
}
function getBarcodeQty($con,$key,$ctrl,$so){
	$sql1 = "SELECT sum(qty) from parts_delivered WHERE barcode_key = '$key' and control_number = '$ctrl' and so_number = '$so'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	return $data[0];
	
}
function getReceivedBarcode($con,$key,$control_number,$so_number){
	$sql1 = "Select count(p.barcode) from parts_delivered p LEFT JOIN receiving_delivered r ON p.barcode = r.barcode WHERE p.barcode_key = '$key' and p.control_number = '$control_number' and p.so_number = '$so_number' and r.receive_date!='' ";
	$res = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($res);
	return $data[0];
}
function getBarcodeQty1($con,$key,$ctrl,$so){
	$sql1 = "SELECT sum(qty) from parts WHERE barcode_key = '$key' and control_number = '$ctrl' and so_number = '$so'";
	$result1 = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($result1);
	return $data[0];
	
}
function getReceivedBarcode1($con,$key,$control_number,$so_number){
	$sql1 = "Select IFNULL(SUM(p.qty),0) from parts p LEFT JOIN receiving r ON p.barcode = r.barcode WHERE p.barcode_key = '$key' and p.control_number = '$control_number' and p.so_number = '$so_number' and r.receive_date!='' ";
	$res = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($res);
	return $data[0];
}
function getPoDate($con,$po_number){
	$sql1 = "Select po_dueDate from po_number WHERE po_number = '$po_number'";
	$res = mysqli_query($con,$sql1);
	$data = mysqli_fetch_row($res);
	return $data[0];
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
function getAcctgDp($con,$so,$item){
	$sql = "Select dp_user,dp_date from approved_item WHERE so_number = '$so' and item_number = '$item'";
	$qry = mysqli_query($con,$sql);
	$rs = mysqli_fetch_row($qry);
	$data['dp_user'] = $rs[0];
	$data['dp_date'] = $rs[1];
	return $data;
}
	function ifCadHasDwg($con,$so,$item){
		$sql1 = "SELECT dwg from control_number WHERE item_number = '$item' and so_number = '$so'";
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
?>
