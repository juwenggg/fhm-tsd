<?php
session_start();
include("../../../connection/connection.php");
include("../include/functions.php");
date_default_timezone_set('Asia/Manila');
if (isset($_SESSION['username']) && $_SESSION['department'] == "delivery") {
	$today = date('Y-m-d');
	$user = $_SESSION['id'];
	if (isset($_POST['process'])) {
		switch ($_POST['process']) {
			case 1;
				if (isset($_POST['ddate']) && isset($_POST['drnum'])) {
					$ddate =  sanitizeInput($_POST['ddate']);
					$drnum = sanitizeInput($_POST['drnum']);

					if (count(json_decode($_POST['itemArr'])) > 0) {

						foreach (json_decode($_POST['itemArr']) as $item) {
							$sonumber =  sanitizeInput($item->so_number);
							$item_num =  sanitizeInput($item->item_num);
							$input_qty =  sanitizeInput($item->input_qty);


							$totaldr = 0;

							$sql_total_dr = "
											SELECT 
												i.`so_number`,
												i.`item_number`,
												i.`qty`,
												IFNULL(md.tota_dr, 0) AS tota_dr,
												IFNULL(qa.tota_qa, 0) AS tota_qa 
											FROM
												item i 
												LEFT JOIN 
												(SELECT 
													md.`so_number`,
													md.`item_number`,
													SUM(md.`qty`) AS tota_dr 
												FROM
													merchandising_dr md 
												GROUP BY md.`so_number`,
													md.`item_number`) md 
												ON i.`so_number` = md.so_number 
												AND i.`item_number` = md.item_number 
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
							$query_total_dr = $con->query($sql_total_dr);
							if ($query_total_dr->num_rows) {
								$row_total_dr = $query_total_dr->fetch_assoc();
								$totaldr = (int)$row_total_dr['tota_dr'] + (int)$input_qty;

								if ($totaldr <= $row_total_dr['tota_qa']) {


									$sql_insert = "INSERT INTO merchandising_dr(dr_number,delivery_date,so_number,item_number,qty,transacted_by,transaction_date) 
													VALUES(?,?,?,?,?,?,?)";
									$stmt = $con->prepare($sql_insert);



									// Bind parameters to the prepared statement
									$stmt->bind_param("sssssss", $drnum, $ddate, $sonumber, $item_num, $input_qty, $user, $today);

									if ($stmt->execute()) {
										$stat = "ongoing";
										$sql_update_qa = "UPDATE mer_qa SET dr_status ='$stat' WHERE so_number ='$sonumber' AND item_number = '$item_num' ";
										$con->query($sql_update_qa);


										$sql_total = "
													SELECT 
														i.`so_number`,
														i.`item_number`,
														i.`qty`,
														IFNULL(md.tota_dr, 0) AS tota_dr 
													FROM
														item i 
														LEFT JOIN 
														(SELECT 
															md.`so_number`,
															md.`item_number`,
															SUM(md.`qty`) AS tota_dr 
														FROM
															merchandising_dr md 
														GROUP BY md.`so_number`,
															md.`item_number`) md 
														ON i.`so_number` = md.so_number 
														AND i.`item_number` = md.item_number 
													WHERE i.`so_number` = '$sonumber' 
														AND i.`item_number` = '$item_num' 
												";
										$query_total = $con->query($sql_total);
										if ($query_total->num_rows > 0) {
											$row = $query_total->fetch_assoc();
											if ($row['qty'] == $row['tota_dr']) {
												$completed = "completed";
												$sql_update_qa = "UPDATE mer_qa SET dr_status ='$completed' WHERE so_number ='$sonumber' AND item_number = '$item_num' ";
												$con->query($sql_update_qa);
											}
										}
										echo 1;
									}
								}
							}
						}
					} else {
						//Please add an item
						echo 2;
					}
				}
				break;
			case 2:
				if (isset($_POST['transaction']) && isset($_POST['so_number']) && isset($_POST['item_number'])) {
					$transaction = sanitizeInput($_POST['transaction']);
					$so_number = sanitizeInput($_POST['so_number']);
					$item_number = sanitizeInput($_POST['item_number']);



					$sql_delete = "DELETE FROM merchandising_dr WHERE merchandising_drid = '$transaction'";
					$con->query($sql_delete);
					//If all the data in delivery dr becomes zero , update the status of merchandising qa set dr_status to pending ,so the QA can update again
					$sql_soitem = " 
									SELECT 
										mq.`so_number`,
										mq.`item_number` 
									FROM
										merchandising_dr mq 
									WHERE mq.`so_number` = '$so_number' 
										AND mq.`item_number` = '$item_number' 
								  ";
					$query_soitem = $con->query($sql_soitem);
					if ($query_soitem->num_rows < 1) {


						$sql_update_qa  = "UPDATE mer_qa SET dr_status = 'pending' WHERE so_number ='$so_number' and item_number = '$item_number' ";
						$con->query($sql_update_qa);
					}

					//update the task set to Pending and set to default the value of status end date

					//$sql_update_task = "UPDATE merchandising_task SET Status = 'Pending',Status_End_Date = '0000-00-00' WHERE so_number = '' and item_number = '' ";

				}
				break;
			case 7:
				if (isset($_POST['month']) && isset($_POST['year'])) {
					$month = $_POST['month'];
					$year = $_POST['year'];

					$sql = "
									SELECT 
									  md.*,
									  IFNULL(SUM(md.`qty`), 0) AS dr_qty 
									FROM
									  merchandising_dr md 
									WHERE YEAR(md.`delivery_date`) = '$year' 
									  and month(md.`delivery_date`) = '$month'   
									GROUP BY md.`dr_number` 
									
								";
					$result = $con->query($sql);
					$count = mysqli_num_rows($result);
					if ($result->num_rows > 0) {
						while ($row = $result->fetch_assoc()) {
?>
							<tr>
								<td><button class="btn btn-primary" onclick="drlist('<?php echo $row['dr_number'] ?>')"><?php echo $row['dr_number'] ?></button></td>
								<td><?php echo $row['delivery_date'] ?></td>
								<td><?php echo $row['dr_qty'] ?></td>

							</tr>
						<?php
						}
					}
				}

				break;
			case 8:
				if (isset($_POST['drnumber'])) {
					$drnumber = $_POST['drnumber'];

					$sql = "
									SELECT 
										md.* 
									FROM 
										merchandising_dr md
									WHERE 
										md.`dr_number` = '$drnumber'

								";
					$result = $con->query($sql);
					$count = mysqli_num_rows($result);
					if ($result->num_rows > 0) {
						while ($row = $result->fetch_assoc()) {
						?>
							<tr>
								<td><?php echo $row['dr_number'] ?></td>
								<td><?php echo $row['delivery_date'] ?></td>
								<td><?php echo $row['so_number'] ?></td>
								<td><?php echo $row['item_number'] ?></td>
								<td><?php echo $row['qty'] ?></td>

							</tr>
<?php
						}
					}
				}
				break;
			case 9:
				if (isset($_POST['ddate']) && isset($_POST['myCheckboxes'])) {
					$ddate = $_POST['ddate'];


					if (count($_POST['myCheckboxes']) > 0) {
						foreach ($_POST['myCheckboxes'] as $i) {
							$sql_delivered = "UPDATE merchandising_dr SET is_delivered  = 1, date_delivered = '$ddate', delivered_by = '$user', actual_date = '$today' WHERE merchandising_drid = $i ";
							$query = $con->query($sql_delivered);


							//GET ALL THE DELIVERED QTY BASED ON THE MERCHANDISING DR ID
							$sql_check_delivered_item = "
															SELECT 
																md.`so_number`,
																md.`item_number`,
																mdr.total_delivered,
																i.`qty` 
															FROM
																merchandising_dr md 
																LEFT JOIN item i 
																on md.`so_number` = i.`so_number` 
																and md.`item_number` = i.`item_number` 
																left join so_number s 
																on md.`so_number` = s.`so_number` 
																LEFT JOIN 
																(select 
																	mdr.`so_number`,
																	mdr.`item_number`,
																	sum(mdr.qty) as total_delivered 
																from
																	merchandising_dr mdr 
																where mdr.`is_delivered` = 1 
																GROUP BY mdr.`so_number`,
																	mdr.`item_number`) mdr 
																on md.`so_number` = mdr.`so_number` 
																and md.`item_number` = mdr.`item_number` 
															where md.`is_delivered` = 1 
																and i.`status` = 'pending' 
																and s.`status` = 'pending' 
																AND md.merchandising_drid = '$i' 
								
															";
							$query_check = $con->query($sql_check_delivered_item);

							if ($query_check->num_rows > 0) {
								$row_check = $query_check->fetch_assoc();
								$mt_sonumber = $row_check['so_number'];
									$mt_itemnumber = $row_check['item_number'];
								if ($row_check['total_delivered'] == $row_check['qty']) {
									//IF THE TOTAL DELIVERED IS EQUAL TO TOTAL QTY, UPDATE THE MERCHANDISNG TASK TO COMPLETED 
									
									$sql_update_task = "UPDATE merchandising_task SET Status = 'Completed' ,Status_End_Date = '$today', Status_By = '$user' WHERE so_number = '$mt_sonumber' and item_number = '$mt_itemnumber' and Department_Id = 6";
									$con->query($sql_update_task);

									$sql_task_accounting = "UPDATE merchandising_task SET Status_Start_Date = '$today', Status_By = '$user' WHERE so_number = '$mt_sonumber' and item_number = '$mt_itemnumber' and Department_Id = 7";
									$con->query($sql_task_accounting);
								}else{
									$sql_task_accounting1 = "UPDATE merchandising_task SET Status_Start_Date = '$today', Status_By = '$user' WHERE so_number = '$mt_sonumber' and item_number = '$mt_itemnumber' and Department_Id = 7";
									$con->query($sql_task_accounting1);
								}
							}
						}
					}
					echo 1;
				}
				break;
			case 10:
				if (isset($_POST['transaction']) && isset($_POST['so_number']) && isset($_POST['item_number'])) {
					$transaction = sanitizeInput($_POST['transaction']);
					$so_number = sanitizeInput($_POST['so_number']);
					$item_number = sanitizeInput($_POST['item_number']);


					//back the selected dr to the for deliver module;
					$sql_update_dr = "UPDATE merchandising_dr SET is_delivered =0,date_delivered = NULL,delivered_by= NULL,actual_date = NULL WHERE merchandising_drid = '$transaction'";
					$con->query($sql_update_dr);
					

					//Update the merchandising task that the department is Delivery and set it to pending and Status end date set to 0000-00-00
					$sql_update_mtask = "UPDATE merchandising_task SET Status ='pending', Status_End_Date = '0000-00-00' WHERE so_number = '$so_number' AND item_number = '$item_number' AND 	Department_Id = 6";
					$con->query($sql_update_mtask);
				}
				break;
		}
	}
}
