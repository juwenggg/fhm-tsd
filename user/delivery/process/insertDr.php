<?php
 session_start();
 include("../../../connection/connection.php");
 if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
	$i=0;
	date_default_timezone_set("Asia/Manila");
		
	$dr_num = $_POST['dr_num'];
	$date = $_POST['dr_date'];
	$person = $_SESSION['username'];
	$today = date('Y-m-d H:i:s');
	$errorarray = array();
	$isover = false;

	foreach($_POST['fpft_id'] as $key){
		$fpft_id = $key['fpft'];
		$so_number = $key['so_number'];
		$item_num = $key['item_num'];
		$qa_date = $key['qa_date'];
		$fpft_actual =  $key['fpft_actual'];
		$ctrl_num = $key['ctrl_num'];
	
		
		$sql_check = "
					SELECT 
						i.`qty`,
						IFNULL(dr.totalqty,0) AS totalqty
					FROM
					item i 
					LEFT JOIN 
						(SELECT 
						dr.`so_number`,
						dr.`item_number`,
						SUM(dr.`dr_qty`) AS totalqty 
						FROM
						delivery_receipt dr 
					GROUP BY dr.`so_number`,
						dr.`item_number`)dr
						ON 
						i.`item_number` = dr. item_number and i.`so_number` = dr.so_number
					WHERE i.`item_number` = '$item_num' 
					and i.`so_number` = '$so_number'		  
					";
		$query_c = $con->query($sql_check);
		$data = $query_c->fetch_row();
		

		if($data[1]+$fpft_actual>$data[0]){
			$errorarray[] = "SO : ".$so_number."  Item number : ".$item_num;
			$isover = true;
		}


	
		
	}

	
	if($isover){
		if(count($errorarray)>0){
			echo "This item is ivalid : "."\n"; 
			foreach($errorarray as $a){
				echo  $a."\n";
			}
		}
	}else{

		foreach($_POST['fpft_id'] as $key){
			$fpft_id = $key['fpft'];
			$so_number = $key['so_number'];
			$item_num = $key['item_num'];
			$qa_date = $key['qa_date'];
			$fpft_actual =  $key['fpft_actual'];
			$ctrl_num = $key['ctrl_num'];
			
			$exist = "  SELECT 
							* 
						FROM
							delivery_receipt dr 
						WHERE dr.`fpft_id` = '$fpft_id' ";
			$qexist = $con->query($exist);		

			if($qexist->num_rows<1){
				


				$sql_updatedr = "UPDATE fpft SET is_dr = 'yes' WHERE fpft_id = '$fpft_id' ";
				mysqli_query($con,$sql_updatedr);

				mysqli_next_result($con);

				$sql_dr = "
						INSERT INTO delivery_receipt (
						dr_number,
						dr_date,
						dr_qty,
						item_number,
						so_number,	
						ctrl_num,
						date_input,
						fpft_id
						) 
						VALUES
						(
							?,?,?,?,?,?,?,?
						)
					";
					$dr = $con->prepare($sql_dr);
					$dr->bind_param('sssssssi',$dr_num,$date,$fpft_actual,$item_num,$so_number,$ctrl_num,$today,$fpft_id);
					$dr->execute();
			}

			
					
				

		}
		
		echo 1;
	}


}