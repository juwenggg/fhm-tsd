<?php
session_start();
include("../../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "accounting") {
	// && isset($_POST['myRadioBtns'])
	if (isset($_POST['date_billed']) && isset($_POST['amount_num']) && isset($_POST['invoice_num']) && isset($_POST['billtype']) ) {
		date_default_timezone_set("Asia/Manila");
		$user_by = $_SESSION['id'];
		$date_billed = $_POST['date_billed'];
		$amount = $_POST['amount_num'];
		$invoice = $_POST['invoice_num'];
		$billtype = $_POST['billtype'];
		$dyn_radio = $_POST['radioValue'];
		//$myRadio = $_POST['myRadioBtns']; // not needed
		$date = date('Y-m-d');
		$amount_float = floatval(str_replace(',', '.', $amount)); //string to float


		//if (count($dyn_radio) > 0) {
		//	foreach ($myRadio as $rad) { // not needed
			//	$table = $rad['table']; // if its table 1 or table 2 // not needed

			//	if ($table == 'table1') { // not needed
				//	$so_number = $rad['so_number'];
				//	$item_number = $rad['item_number'];
				//	$dr_number = $rad['dr_number'];

					$so_number = $_POST['soNumber'];
					$item_number = $_POST['itemNumber'];
					$dr_number = $_POST['drNumber'];
					

					/*
					SELECT 
					i.`so_number`,
					i.`item_number`,
					SUM(i.`qty` * i.unit_price) AS total_price,
					IFNULL(mb.billed, 0) AS billed,
					fb.dr_total AS for_billing 
					FROM
					item i 
					LEFT JOIN 
					(SELECT 
					mb.`so_number`,
					mb.`item_number`,
					SUM(mb.`amount`) AS billed 
					FROM
					mer_billing mb 
					GROUP BY mb.`so_number`, mb.`item_number`) mb 
					ON i.`so_number` = mb.so_number AND i.`item_number` = mb.item_number
					LEFT JOIN 
					(SELECT 
					mdr.so_number,
					mdr.item_number,
					SUM(mdr.qty * i.unit_price) AS dr_total 
					FROM
					merchandising_dr AS mdr 
					JOIN item AS i 
					ON mdr.so_number = i.so_number
					AND mdr.item_number = i.item_number 
					WHERE i.item_type = 'm' 
					AND mdr.is_delivered = 1 
					AND mdr.is_billed = 0 
					AND i.`status` = 'pending'
					AND i.`so_number` = '$so_number'
					AND i.`item_number` = '$item_number' 
					GROUP BY mdr.so_number, mdr.item_number) fb 
					ON i.`so_number` = fb.so_number 
					WHERE i.`item_type` = 'm' 
					AND i.`status` = 'pending'
					AND i.`so_number` = '$so_number'
					AND i.`item_number` = '$item_number'  
					GROUP BY i.`so_number`, i.`item_number`
					*/
					

					$sql_val = "
							SELECT 
							md.`so_number`,
							md.`item_number`,
							md.`dr_number`,
							s.`prject_name`,
							s.`cust_name`,
							SUM(md.`qty`) AS qty_delivered,
							i.`qty`,
							i.`unit_price`,
							i.`qty`*i.`unit_price` AS total_price,
							i.`panel_desc`,
							i.`prod_line`,
							mt.category_name ,
							SUM(md.`qty` * i.unit_price) AS for_billing,
							IFNULL(b.total_billed, 0) AS total_billed,
							IFNULL(b.final_billed, 0) AS final_billed,
							IFNULL(b.proforma_billed, 0) AS proforma_billed
						FROM
						merchandising_dr md 
						LEFT JOIN item i 
							ON md.`so_number` = i.`so_number` 
							AND md.`item_number` = i.`item_number` 
						LEFT JOIN so_number s 
							ON md.`so_number` = s.`so_number` 
						LEFT JOIN 
							(SELECT 
							mt.`so_number`,
							mt.`item_number`,
							cl.`category_name` 
							FROM
							merchandising_task mt 
							LEFT JOIN category_lvl cl 
								ON mt.`Category_Id` = cl.`categoryID` 
							GROUP BY mt.`so_number`,
							mt.`item_number`) mt 
							ON md.`so_number` = mt.so_number 
							AND md.`item_number` = mt.item_number
						LEFT JOIN 
							(SELECT
						    dr.dr_number,
						    dr.so_number,
						    dr.item_number,
						    SUM(IF(mb.billing_type = 'final', mb.amount,0)) AS final_billed,
						    SUM(IF(mb.billing_type = 'proforma', mb.amount,0)) AS proforma_billed,
						    SUM(mb.amount) AS total_billed
						FROM
						    merchandising_dr dr
						LEFT JOIN   
						    mer_billing mb ON dr.so_number = mb.so_number AND dr.item_number = mb.item_number AND dr.dr_number = mb.dr_number
						WHERE
						    dr.so_number = '$so_number' AND dr.item_number = '$item_number' AND dr.dr_number = '$dr_number'
						GROUP BY
						    dr.dr_number, dr.so_number, dr.item_number) AS b 
							ON md.`so_number` = b.so_number AND md.`item_number` = b.item_number AND md.`dr_number` = b.dr_number
						WHERE md.`is_delivered` = 1 
						AND i.`status` = 'pending' 
						AND s.`status` = 'pending' 
						AND md.`so_number` = '$so_number'
						AND md.`item_number` = '$item_number'
						AND md.`dr_number` = '$dr_number'
						GROUP BY md.`dr_number` ";
					$res_val = $con->query($sql_val);
					if ($res_val->num_rows > 0) {
						$row = $res_val->fetch_assoc();
						$total = (float)$amount+$row['total_billed'];

						if($total > $row['for_billing']){
							//Invalid amount
							echo 2;
						}else{
							$sql = "INSERT INTO mer_billing (invoice_number, date_billed, amount, billing_type, so_number, item_number, dr_number, transacted_by, transaction_date) 
							VALUES ('$invoice', '$date_billed', '$amount', '$billtype', '$so_number', '$item_number', '$dr_number', '$user_by', '$date')";
			  				$result = $con->query($sql);

							//check if the merchandising total price is equal to total final billed, if the data will matched, update all the merchandising item status  to ok

							$sql_bill_check = "SELECT 
												i.`so_number`,
												i.`item_number`,
												SUM(i.`qty` * i.unit_price) AS total_price,
												IFNULL(mb.billed, 0) as billed
												from
												item i 
												LEFT JOIN 
												(SELECT 
													mb.`so_number`,
													mb.`item_number`,
													SUM(mb.`amount`) AS billed 
												FROM
													mer_billing mb 
 													WHERE mb.`billing_type` = 'final' AND mb.`so_number` = '$so_number' AND mb.`item_number` =  '$item_number'
												GROUP BY mb.`so_number`, mb.`item_number`
												
												) mb 
												on i.`so_number` = mb.so_number 
											
											where i.`item_type` = 'm' 
												and i.`status` = 'pending' 
												and i.`so_number` = '$so_number' 
												and i.`item_number` = '$item_number'
											group by i.`so_number` ";
							$query_bill_check = $con->query($sql_bill_check);
							if($query_bill_check->num_rows > 0){
								$row_check = $query_bill_check->fetch_assoc();

								if($row_check['total_price'] == $row_check['billed']){
									
									$sql_update_item =  "UPDATE item SET status = 'ok' WHERE item_type = 'm' AND so_number  = '$so_number' AND item_number = '$item_number' ";
									$con->query($sql_update_item);


									$sql_update_dr = "UPDATE merchandising_dr SET is_billed = 1 WHERE so_number  = '$so_number' AND item_number = '$item_number'";
									$con->query($sql_update_dr);

									$sql_update_task = "UPDATE merchandising_task SET Status= 'Completed', Status_End_Date = '$date' WHERE  so_number = '$so_number' AND item_number = '$item_number' AND Department_Id = 7";
									$con->query($sql_update_task);


									//check all the item status , if all item status is ok, update the so status to ok

									$sql_so = "
											SELECT 
												count(i.`item_id`) total_item,
												sum(if(i.`status` = 'ok', 1, 0)) total_ok 
											FROM
												item i 
												where i.`so_number` = '$so_number'
											   ";
									$query_so = $con->query($sql_so);
									if($query_so->num_rows > 0){
										$row_so = $query_so->fetch_assoc();

										if($row_so['total_item'] == $row_so['total_ok']){
											$sql_update_so = "UPDATE so_number SET status = 'ok' WHERE so_number = '$so_number' ";
											$con->query($sql_update_so);
										}
									}
									
								}
								   

							}
							echo 1;						
							

				} //end of table 1 






			//}
		} //foreach $rad
	} //bunch of issets
} //sessions
