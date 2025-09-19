<?php
	session_start();
	if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
		include("../../../connection/connection.php");
		
		$i=0;
		while(isset($_POST['item_number'][$i])){
			$item_num = cleanVariable($con,$_POST['item_number'][$i]);
			$so_number = cleanVariable($con,$_POST['so_number'][$i]);
			$qty = cleanVariable($con,$_POST['qty'][$i]);			
			$dr_number = cleanVariable($con,$_POST['dr_number']);
			$trans_id = cleanVariable($con,$_POST['trans_id'][$i]);
			
			$today = cleanVariable($con,$_POST['today']);
			
			$sql = "INSERT INTO delivery_receipt(dr_number,dr_date,dr_qty,item_number,so_number) VALUES('$dr_number','$today','$qty','$item_num','$so_number')";
			$query = mysqli_query($con,$sql);
			if($query){
				$sql_updateitem = "UPDATE merchandising set is_dr = 'yes' WHERE m_id = '$trans_id'";
				$update_query = mysqli_query($con,$sql_updateitem);
				if($update_query){
					echo 1;
				}
				
			}
			
			
			
			
			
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
	
	