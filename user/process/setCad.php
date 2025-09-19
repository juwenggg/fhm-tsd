<?php
	session_start();
	include("../../connection/connection.php");
	date_default_timezone_set('Asia/Manila');
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$i=0;
		$error = false;
		$error_item = array();
		$today=date('Y-m-d H:i:s');
		while(isset($_POST['myCheckboxes'][$i])){
			$item_num = $_POST['myCheckboxes'][$i];	
			$so_number = $_POST['sonum'];
			$cadInCharge = $_POST['cadInCharge'];
			$data = getSoItemDetails($con,$item_num,$so_number);
			if($data['section']==NULL||$data['ium']==NULL||$data['panel_desc']==NULL||$data['prod_line']==NULL||$data['eic']==NULL){
				$error = true;
				$error_item[] = $item_num;
			}else{
				$sql = "UPDATE approved_item SET process = 'cad', isSet = 'yes',cadInCharge = '$cadInCharge',move_date = '$today' WHERE so_number = '$so_number' and item_number = '$item_num'";
				mysqli_query($con,$sql);
				echo 2;
			}
			//$sql = "UPDATE approved_item SET process = 'cad', isSet = 'yes',cadInCharge = '$cadInCharge' WHERE so_number = '$so_number' and item_number = '$item_num'";
			//mysqli_query($con,$sql);
			$i++;
		}
		if($error){
			$str = "1";
			echo $str."</br>";
			echo "SO NUMBER :".$so_number.'</br>' ;
			echo "List of items that need to complete the details :"."</br>";
			for($i=0;$i<count($error_item);$i++){
				echo 'ITEM NUMBER :'.$error_item[$i]."</br>";
			}
		}
	}
	function getSoItemDetails($con,$item_number,$so_number){
		$sql = "Select section,ium,panel_desc,prod_line,eic from item WHERE item_number = '$item_number' and so_number = '$so_number'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		$data['section'] = $rs[0];
		$data['ium'] = $rs[1];
		$data['panel_desc'] = $rs[2];
		$data['prod_line'] = $rs[3];
		$data['eic'] = $rs[4];
		return $data;
	}
	