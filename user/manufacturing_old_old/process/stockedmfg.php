<?php
	session_start();
	date_default_timezone_set("Asia/Manila");
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="mfg"){
		include("../include/functions.php");
		if(isset($_POST['items'])&&isset($_POST['qty'])){
			$items = $_POST['items'];
			//$so = $_POST['so'];
			$qty = $_POST['qty'];
			$date = date("Y-m-d");
			
			

		
			
			
			$sql =
				"
				SELECT 
					m.`item_done`,
					i.`qty`,
					i.so_number,
					i.item_number 
				FROM
					item i 
				LEFT JOIN mfg_qty_made m 
					ON i.`so_number` = m.`so_number` 
					AND i.`item_number` = m.`item_number` 
				WHERE i.item_id = '$items' 
					
				";
			$query = $con->query($sql);
			$data = $query->fetch_row();
			$so_number = $data[2];
			$item_number = $data[3];
		
			if($data[0]==''){
				if($qty == $data[0]){
					echo 2;
				}else if($qty>$data[1]){
					echo 3;
				}else if($qty<$data[0]){
					echo 6;
				}else{
					$sql_insert = "INSERT INTO mfg_qty_made(item_done,item_number,so_number,date_fabricated,date_input) VALUES('$qty','$item_number','$so_number','$date','$date')";
					$con->query($sql_insert);
					echo 4;
				}
			}else{
				
				if($qty == $data[0]){
					echo 2;
				}else if($qty>$data[1]){
					echo 3;
				}else if($qty<$data[0]){
					echo 6;
				}else{
					$sql_u = "UPDATE mfg_qty_made SET item_done = '$qty',date_fabricated = '$date',date_input = '$date' WHERE so_number = '$so_number' and item_number = '$item_number'";
					$con->query($sql_u);
					echo 4;
				}

				
			}
			
			
			
			
		}
		
		
		
		
		
		
	}
	