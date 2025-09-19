<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="mfg"){
		$so =  stripslashes($_POST['so']);
		$items =  stripslashes($_POST['items']);
		$qty =  stripslashes($_POST['qty']);
		$price = 0;
		$percent = 0;
		$total_perc = 0;
		$sub_total = 0;
		$grand_total = 0;
		$percent_total = 0;
		$item_price = 0;
		$input_price = 0;
		$sql1 = "
				SELECT  c.ctrl_num,i.`qty`*i.unit_price AS item_price,unit_price,
				IFNULL((SELECT COUNT(p.barcode) FROM receiving p  WHERE p.`control_number` = c.ctrl_num),0) AS total_barcode ,
				IFNULL((SELECT COUNT(r.barcode) FROM receiving r  WHERE r.`control_number` = c.ctrl_num AND r.`receive_date` IS NOT NULL),0) AS total_receive
				FROM control_number c
				LEFT JOIN item i ON i.`so_number` = c.`so_number` AND i.`item_number` = c.`item_number`
				WHERE c.so_number = '$so' AND c.item_number = '$items'
		";
		$result1 = mysqli_query($con,$sql1);
		$count_res = mysqli_num_rows($result1);
		while($row = mysqli_fetch_assoc($result1)){
			if($row['total_receive']==0){
				$percent = 0;
			}else{
				$percent = $row['total_receive']/$row['total_barcode'];
			}
			
			$total_perc+=$percent;
			$price = $row['item_price'];
			$item_price = $row['unit_price'];
		}
		
		$sub_total = $total_perc*$price;
		$grand_total = $sub_total/$count_res;
		
		$input_price = $qty*$item_price;
		//echo $input_price;
		
		if(number_format($input_price,2)>number_format($grand_total,2)){
			//INVALID INPUT
			echo '1';
		}
		//$data = mysqli_fetch_row($result1);
		 //echo $data[0];
	}