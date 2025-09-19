<?php
 session_start();
 include("../../../connection/connection.php");
 include("../include/functions.php");
 date_default_timezone_set("Asia/Manila");
 if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
	$date = date('y-m-d H:i:s');
	$person = $_SESSION['username'];
	$delivery_date = $_POST['delivery_date'];

	foreach($_POST['qa'] as $val){
			
		
		$fpftid_chk = trim($val['fpftid_chk']);	
		$fpft_qty = trim($val['fpft_qty']);
		$fpft_drnmber = trim($val['fpft_drnmber']);
		$fpft_sonumber = trim($val['fpft_sonumber']);
		$fpft_itemnumber = trim($val['fpft_itemnumber']);

		
		if(validateTotalDeliver($con,$fpft_sonumber,$fpft_itemnumber,$fpft_qty)!=1){
			$sql = "UPDATE delivery_receipt SET is_delivered = 'yes' WHERE delivery_id = '$fpftid_chk' ";
			$con->query($sql);

			$sql_delivery = "
							INSERT INTO delivery (
								  dr_num,
								  so_number,
								  item_number,
								  qty,
								  date,
								  date_input
							) 
							VALUES
								(?,?,?,?,?,?)							  
						
							";
			$query_del = $con->prepare($sql_delivery);
			$query_del->bind_param('sssiss',$fpft_drnmber,$fpft_sonumber,$fpft_itemnumber,$fpft_qty,$delivery_date,$date);
			$query_del->execute();

			$sql_item_status = "
								SELECT 
									i.item_number,
									i.so_number,
									i.qty,
									ifnull(e.d_qty, 0) d_qty,
									IF(i.qty = e.d_qty, 'ok', 'pending') as item_status 
								FROM
									item i 
								LEFT JOIN 
										(SELECT 
										d.item_number,
										d.so_number,
										sum(d.qty) d_qty 
										FROM
										delivery d 
										GROUP BY d.so_number,
										d.item_number) e 
										ON i.item_number = e.item_number 
										and i.so_number = e.so_number 
								WHERE i.item_number = '$fpft_itemnumber' 
									and e.so_number = '$fpft_sonumber' 								
								";
			$query_item_status = $con->query($sql_item_status);	
			while($row = $query_item_status->fetch_assoc()){
				$item_status = $row['item_status'];
				$sql_update_item = "UPDATE item set status = '$item_status' WHERE item_number = '$fpft_itemnumber' and so_number = '$fpft_sonumber'";
				$con->query($sql_update_item);
			}
			
			$sql5 = "
					SELECT 
						SUM(IF(i.`status` = 'ok',1,0))AS ok_status, 
						SUM(IF(i.`status` = 'pending',1,0))AS pending_status, 
						SUM(IF(i.`status`!='cancelled',1,0)) as so_stats  
					FROM 
						item i 
					WHERE 
						i.so_number = '$fpft_sonumber'										
					";
			$query_5 = $con->query($sql5);
			$so_status = $query_5->fetch_array();
			if($so_status[0]==$so_status[2]){
				$sql6 = "UPDATE so_number SET status = 'ok' WHERE so_number = '$fpft_sonumber'";
				$con->query($sql6);
			}

		}
		
			
	}
 }
	function validateTotalDeliver($con,$so,$item_number,$qty){
		$total = 0;
		$sql = "
				SELECT
				  i.`so_number`,
				  i.`item_number` ,
				  i.`qty` ,
				  IFNULL(SUM(d.`qty`),0) as total_delivery
				FROM
				  item i
				LEFT JOIN delivery d
					ON 
				i.`item_number` = d.`item_number` AND i.`so_number` = d.`so_number`

				WHERE i.item_number = '$item_number' 
				  AND i.so_number = '$so' 
				GROUP BY 
				d.`item_number`,d.`so_number`
			";
		$query = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($query);
		$total = $data[3]+$qty;
		
		if($total<=$data[2]){
			return 0;
		}else{
			return 1;
		}
	
		
			
		
	}
		
		