<?php
	session_start();
	if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
		include("../../../connection/connection.php");
		
		$i=0;
		while(isset($_POST['item_number'][$i])){
			$itemid = cleanVariable($con,$_POST['itemid'][$i]);
			$so_number = cleanVariable($con,$_POST['so_number'][$i]);
			$item_num = cleanVariable($con,$_POST['item_number'][$i]);
			
			
			$sql = "DELETE FROM delivery_receipt WHERE delivery_id = '$itemid'";
			$query = mysqli_query($con,$sql);
			if($query){
				$sql_updateitem = "UPDATE item set dr_input = 'no' WHERE item_number = '$item_num' AND so_number = '$so_number'";
				$update_query = mysqli_query($con,$sql_updateitem);
				if($update_query){
					echo 1;
				}
				
			}
			//echo $itemid." ".$item_num." ".$so_number.'</br>';
		
			
			$i++;
		}
	}
	
	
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
	
	