<?php
session_start();
include("../../../connection/connection.php");
include("../include/functions.php");
date_default_timezone_set('Asia/Manila');
if (isset($_SESSION['username']) && $_SESSION['department'] == "qa") {
	$today = date('Y-m-d');
	$user = $_SESSION['id'];
	if (isset($_POST['process'])) {
		switch ($_POST['process']) {
			case 1;
				if (isset($_POST['pic']) && isset($_POST['trans_date']) && isset($_POST['sel_status'])) {

					$pic = sanitizeInput($_POST['pic']);//user incharge
					$trans_date = sanitizeInput($_POST['trans_date']);
					$sel_status = sanitizeInput($_POST['sel_status']);
					$remarks = $_POST['remarks'];


					if (count(json_decode($_POST['itemArr'])) > 0) {
						if($sel_status == 'good'){
						foreach (json_decode($_POST['itemArr']) as $item) {

							$sonumber =  sanitizeInput($item->so_number);
							$item_num =  sanitizeInput($item->item_num);
							$input_qty =  sanitizeInput($item->input_qty);

							$totalqa = 0;
							$sql_total_qa = "
											SELECT 
												i.`so_number`,
												i.`item_number`,
												i.`qty`,
												IFNULL(qa.tota_qa, 0) AS tota_qa 
											FROM
												item i 
												LEFT JOIN 
												(SELECT 
													mq.`so_number`,
													mq.`item_number`,
													SUM(mq.`qty`) AS tota_qa 
												FROM
													mer_qa mq 
												WHERE mq.qa_status = 'good'	
												GROUP BY mq.`so_number`,
													mq.`item_number`) qa 
												ON i.`so_number` = qa.so_number 
												AND i.`item_number` = qa.item_number 
											WHERE i.`so_number` = '$sonumber' 
												AND i.`item_number` = '$item_num'	
	
											";
							$query_total_qa = $con->query($sql_total_qa);
							if ($query_total_qa->num_rows) {


								$row_total_qa = $query_total_qa->fetch_assoc();
								$totalqa = (int)$row_total_qa['tota_qa'] + (int)$input_qty;
								if ($totalqa <= $row_total_qa['qty']) {

									$sql_insert = "INSERT INTO mer_qa(so_number,item_number,qty,qa_date,qa_by,qa_remarks,qa_status,transaction_date,transacted_by) VALUES(?,?,?,?,?,?,?,?,?)";
									$stmt = $con->prepare($sql_insert);



									// Bind parameters to the prepared statement
									$stmt->bind_param("sssssssss", $sonumber, $item_num, $input_qty, $trans_date, $pic, $remarks, $sel_status, $today, $user);

									if ($stmt->execute()) {

										$stat = "ongoing";
										$sql_update_fpft = "UPDATE mer_fpft SET fpft_status ='$stat' WHERE so_number ='$sonumber' AND item_number = '$item_num' ";
										$con->query($sql_update_fpft);


										$sql_total = "
													SELECT 
														i.`so_number`,
														i.`item_number`,
														i.`qty`,
														IFNULL(qa.tota_qa, 0) AS tota_qa,
														mt.Status_Start_Date  
													FROM
														item i 
														LEFT JOIN 
														(SELECT 
															mq.`so_number`,
															mq.`item_number`,
															SUM(mq.`qty`) AS tota_qa  
														FROM
															mer_qa mq 
														WHERE mq.qa_status = 'good'	
														GROUP BY mq.`so_number`,
															mq.`item_number`) qa 
														ON i.`so_number` = qa.so_number 
														AND i.`item_number` = qa.item_number 

														LEFT JOIN 
															(select 
															mt.`so_number`,
															mt.`item_number`,
															mt.`Status_Start_Date` 
															from
															merchandising_task mt 
															WHERE mt.`Department_Id` = 6) mt 
														ON i.`so_number` = mt.so_number 
														and i.`item_number` = mt.item_number 
													WHERE i.`so_number` = '$sonumber' 
														AND i.`item_number` = '$item_num'
												";
										$query_total = $con->query($sql_total);
										if ($query_total->num_rows > 0) {
											$row = $query_total->fetch_assoc();


											if($row['Status_Start_Date']=='0000-00-00'){
												//Update the  start date of the next department which is the delivery 
												$sql_sd = "UPDATE merchandising_task SET Status_Start_Date = '$today' ,Status_By ='$user' WHERE so_number = '$sonumber' AND item_number = '$item_num' AND Department_Id= '6'";
												$con->query($sql_sd);
											}
											
											
											if ($row['qty'] == $row['tota_qa']) {


												$sql_task = "UPDATE merchandising_task SET Status = 'Completed',Status_End_Date = '$today', Status_By ='$user' WHERE so_number = '$sonumber' AND item_number = '$item_num' AND Department_Id= '5'";
												$con->query($sql_task);

												$sql_update_fpft = "UPDATE mer_fpft SET fpft_status ='completed' WHERE so_number ='$sonumber' AND item_number = '$item_num' ";
												$con->query($sql_update_fpft);
											}
										}
										echo 1;
									}
								}
							}
						  }//end select option -> good


						}//end of for each
								if($sel_status == 'defective'){
							foreach (json_decode($_POST['itemArr']) as $item) {

							$sonumber =  sanitizeInput($item->so_number);
							$item_num =  sanitizeInput($item->item_num);
							$input_qty =  sanitizeInput($item->input_qty);
							
							$stat_def = 'Pending';
							$date_def = '0000-00-00';

							$sql_defect = "INSERT INTO merchandising_defectivelogs(so_number, item_number, qty, logs, transaction_date, user_by, user_incharge, date_input, pur_status) VALUES ('$sonumber', '$item_num', '$input_qty', '$remarks', '$trans_date', '$user', '$pic', '$today' , '$stat_def')";
							$res_defect = $con->query($sql_defect);
						}
						echo 1;
			}//end select option -> defective





					} else {
						//Please add an item
						echo 2;
					}
				}


				break;
			case 2:
				if (isset($_POST['transaction'])) {
					$transaction = sanitizeInput($_POST['transaction']);

					$sql_soitem = " SELECT 
										mq.`so_number`,
										mq.`item_number` 
									FROM
										mer_qa mq 
									where mq.`id` = '$transaction' 
									";
					$query_soitem = $con->query($sql_soitem);
					if($query_soitem->num_rows > 0 ){
						$row = $query_soitem->fetch_assoc();
						$so_number = $row['so_number'];
						$item_num = $row['item_number'];


						$sql_update_task  = "UPDATE merchandising_task SET Status = 'pending', Status_End_Date = '0000-00-00' WHERE so_number ='$so_number' and item_number = '$item_num' AND Department_Id ='5'";
						$con->query($sql_update_task);

						$sql_delete = "DELETE FROM mer_qa WHERE id = '$transaction'";
						$con->query($sql_delete);
					}					
				}
				break;
		}
	}
}
