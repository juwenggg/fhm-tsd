<?php
session_start();
include("../../../connection/connection.php");
date_default_timezone_set('Asia/Manila');
if (isset($_SESSION['username']) && $_SESSION['department'] == "warehouse") {
	if (isset($_POST['process'])) {
		$person = $_SESSION['id'];
		$process = $_POST['process'];
		$today = date("Y-m-d");
		switch ($process) {
			case 1:
				if (isset($_POST['fpft_num']) && isset($_POST['fpft_date'])) {
					$fpft_date = $_POST['fpft_date'];
					$fpft_num = $_POST['fpft_num'];
					$totalassigned = 0;
					$grandtotal = 0;


					if (count($_POST['myCheckboxes']) > 0) {
						foreach ($_POST['myCheckboxes'] as $key) {
							$so_number = $key['so_number'];
							$item_num = $key['item_num'];
							$qty =  (int)$key['input_qty'];
							$item_qty = (int)$key['item_qty'];

							$totalfpft = getTotalAssigned($con, $so_number, $item_num);
							$totalassigned = $qty + (int)$totalfpft;
							//for checking the pending and completed when the db update but the web did not refresh
							$sql_chk1 = "SELECT
											so_number,
											item_number,
											IFNULL(COUNT(CASE WHEN po_status = 'Completed' THEN 1 END), null) AS com,
											IFNULL(COUNT(CASE WHEN po_status != 'Completed' THEN 1 END), NULL) AS pen
										FROM
											mer_ppic
										WHERE
											so_number = '$so_number' AND item_number = '$item_num'";
							$res_chk1 = $con->query($sql_chk1);
							if($res_chk1->num_rows>0){
								while($row = $res_chk1->fetch_assoc()){
									$pen = $row['pen'];//pending
								}
								if($pen <= 0){
									//stop once there is still pending or not zero meaning the this data has pending

													if ($qty != 0 || $qty != "") {
														if ($totalassigned <= $item_qty) {
															$sql_insert = "INSERT INTO mer_fpft(so_number,item_number,qty,fpft_number,fpft_date,input_by,date_input)
																VALUES('$so_number','$item_num','$qty','$fpft_num','$fpft_date','$person','$today')";
															$con->query($sql_insert);

															$sql_update_qa = "UPDATE merchandising_task SET  Status_Start_Date = '$today' WHERE so_number = '$so_number' AND item_number = '$item_num' AND Department_Id = 5";
															$con->query($sql_update_qa);


															$grandtotal = (int)getTotalAssigned($con, $so_number, $item_num);
															if ($item_qty == $grandtotal) {

																$sql_update_task = "UPDATE merchandising_task SET  Status = 'Completed',Status_End_Date = '$today' WHERE so_number = '$so_number' AND item_number = '$item_num' AND Department_Id = 4";
																$con->query($sql_update_task);
															}
														}

														//echo $totalassigned;
													}

								}else{
									echo 'trigger from pur';//the purchasing add in real time the  new po and this is base on idle or afk
								}

							}
							//end of validation


						}
					}

					/*foreach ($_POST['myCheckboxes'] as $key) {

						$so_number = $key['so_number'];
						$item_num = $key['item_num'];
						$qty =  (int)$key['qty'];

						$totalfpft = getTotalAssigned($con, $so_number, $item_num);
						$totalassigned = $qty + (int)$totalfpft;

						if ($qty != 0 || $qty != "") {
							if ($qty <= $totalassigned) {
								$sql_insert = "INSERT INTO mer_fpft(so_number,item_number,qty,fpft_number,fpft_date,input_by,date_input)
										VALUES('$so_number','$item_num','$qty','$fpft_num','$fpft_date','$person','$today')";
								$con->query($sql_insert);


								$sql_update_task = "UPDATE merchandising_task SET  Status = 'Completed',Status_End_Date = '$today' WHERE so_number = '$so_number' AND item_number = '$item_num' AND Department_Id = 4";
								$con->query($sql_update_task);


								$grandtotal = (int)getTotalAssigned($con, $so_number, $item_num);
								if ($qty == $grandtotal) {
									$sql_update_qa = "UPDATE merchandising_task SET  Status_Start_Date = '$today' WHERE so_number = '$so_number' AND item_number = '$item_num' AND Department_Id = 5";
									$con->query($sql_update_qa);
								}
							}
						}
					}*/
				}
				break;
			case 2:
				if ($_SERVER['REQUEST_METHOD'] === 'POST') {
					if (isset($_POST['fpft_num']) && isset($_POST['fpft_date']) && isset($_POST['fpft_id'])) {
						$fpft_num = $_POST['fpft_num'];
						$fpft_date = $_POST['fpft_date'];
						$fpft_id = $_POST['fpft_id'];


						$sql_update = "UPDATE mer_fpft SET fpft_number ='$fpft_num' , fpft_date ='$fpft_date' WHERE id ='$fpft_id '";
						$con->query($sql_update);
					}
				}
				break;
			case 3:
				if (isset($_POST['delid'])) {
					$id = $_POST['delid'];

					//$sql = "DELETE FROM merchandising_mis where merchandising_misid = '$id'";
					//$con->query($sql);

					$sql_so = "SELECT 
									* 
								FROM
									mer_fpft m 
								WHERE m.`id` = '$id' ";
					$query_so = $con->query($sql_so);
					if ($query_so->num_rows > 0) {
						while ($row_so = $query_so->fetch_assoc()) {
							$so =  $row_so['so_number'];
							$item =  $row_so['item_number'];
							$status = 'pending';
							$end_date = '0000-00-00';
							$sql_update_so = "UPDATE merchandising_task SET Status = '$status' , Status_End_Date = '$end_date' WHERE  so_number = '$so' AND item_number = '$item' AND Department_Id = '4'";
							$con->query($sql_update_so);


							$sql_update_qa_startdate = "UPDATE merchandising_task SET   Status_Start_Date = '0000-00-00' WHERE  so_number = '$so' AND item_number = '$item' AND Department_Id = '5'";
							$con->query($sql_update_qa_startdate);
						}

						$sql_del_fpft = "DELETE FROM mer_fpft WHERE id = '$id' ";
						$con->query($sql_del_fpft);
					}

					//echo $id;
				}
				break;
			case 4:
				$sql = "
								SELECT 
								  mrr.`so_number`,
								  s.`cust_name`,
								  s.`prject_name`,
								  mrr.`item_number`,
								  i.`panel_desc`,
								  i.`prod_line`,
								  i.`unit_price`,
								  i.qty,
								  IFNULL(SUM(mrr.`qty`), 0) AS onhand ,
								  IFNULL(ma.`qty_assigned`, 0) AS qty_assigned
								FROM
								  merchandising_rr mrr 
								  LEFT JOIN so_number s 
									ON mrr.`so_number` = s.`so_number` 
								  LEFT JOIN item i 
									ON mrr.`item_number` = i.`item_number` 
									AND mrr.`so_number` = i.`so_number` 
								  LEFT JOIN mo_number m 
									ON mrr.`so_number` = m.`so_number` 
									AND mrr.`item_number` = m.`item_number` 
								  LEFT JOIN 
									(SELECT 
									  ma.`so_number`,
									  ma.`item_number`,
									  IFNULL(SUM(ma.`qty`), 0) AS qty_assigned 
									FROM
									  merchandising_assigned ma 
									GROUP BY ma.`so_number`,
									  ma.`item_number`) ma
									  ON mrr.`so_number` = ma.so_number AND mrr.`item_number` = ma.item_number
								WHERE s.`status` = 'pending' 
								  AND i.`status` = 'pending' 
								  AND m.`tsd_assigned` = 0 
								GROUP BY mrr.`so_number`,
								  mrr.`item_number` 
																
							   ";
				$query = mysqli_query($con, $sql);
				$count = mysqli_num_rows($query);
				if ($count != 0) {
					$perc = 0;
					while ($row = mysqli_fetch_assoc($query)) {
						$perc = ($row['qty_assigned'] > 0 ? ($row['qty_assigned'] / $row['qty']) * 100 : 0);
?>
						<li> <span class="icon24 icomoon-icon-arrow-up-2 green"></span> <strong><?php echo number_format($perc, 0); ?>%</strong> Assigned in SO Number : <?php echo $row['so_number'] ?> | Item Number: <?php echo $row['item_number'] ?><span class="pull-right strong"><strong>100%</strong></span>
							<div class="progress <?php echo ($perc < 50 ? "progress-danger" : "progress-info"); ?>  progress-striped">
								<div style="width: <?php echo $perc ?>%;" class="bar"></div>
							</div>
						</li>
						<?php
					}
				}
				break;
			case 5:
				if (isset($_POST['sonum'])) {
					$sonum = $_POST['sonum'];
					$sql = "SELECT * FROM item where so_number = '$sonum' and status = 'pending'";
					$query = $con->query($sql);
					if ($query->num_rows > 0) {
						while ($row = $query->fetch_assoc()) {
						?>
							<tr>
								<td><input name="item_selection" type="checkbox" value="<?php echo $row['item_number']; ?>" </td>
								<td><?php echo $row['item_number'] ?></td>
								<td><?php echo $row['panel_desc']; ?></td>
								<td><?php echo $row['prod_line']; ?></td>
							</tr>
						<?php
						}
					}
				}
				break;
			case 6:
				if (isset($_POST['sonum'])) {
					$sonum = $_POST['sonum'];
					$total = 0;
					foreach ($_POST['myCheckboxes'] as $key) {

						$so_number = $key['so_number'];
						$item_num = $key['item_num'];
						$qty_released =  $key['qty_released'];
						$input_qty = $key['input_qty'];

						if ($input_qty != '' || $input_qty != 0) {
							if ($input_qty <= $qty_released) {
								$total = $input_qty + getTotalallocated($con, $so_number, $item_num);
								if ($total <= $qty_released) {
									$sql = "INSERT INTO merchandising_qty_allocation(so_number,item_number,qty,transaction_date,transacted_by)
																			  VALUES('$so_number','$item_num','$input_qty','$today','$person');
											";
									$query = $con->query($sql);
									$lastid = $con->insert_id;

									foreach ($_POST['itemselected'] as $itemnumber) {
										$sql_so = "INSERT INTO merchandising_so_allocated(allocation_id,so_number,item_number)
																					   VALUES('$lastid','$sonum','$itemnumber')	
													  ";
										$con->query($sql_so);
									}
								}
							}
						}
					}
					/*foreach($_POST['itemselected'] AS $itemnum) {
							echo $itemnum.'</br>';
							
						}*/
				}
				break;
			case 7:
				if (isset($_POST['sonumber']) && isset($_POST['itemnumber'])) {
					$sonumber = $_POST['sonumber'];
					$itemnumber = $_POST['itemnumber'];
					$sql = "
								SELECT 
								  mqa.* ,
								  msa.so,
								  msa.item
								FROM
								  merchandising_qty_allocation mqa 
								LEFT JOIN(
									 SELECT 
									  msa.`allocation_id`,
									  GROUP_CONCAT(msa.`so_number`) AS so,
									  GROUP_CONCAT(msa.`item_number`) AS item 
									FROM
									  merchandising_so_allocated msa 
									GROUP BY msa.`allocation_id` 	
								)msa
								ON 
								mqa.`allocation_id` = msa.allocation_id
								WHERE 
									mqa.so_number = '$sonumber' AND 
									mqa.item_number = '$itemnumber'
									
								";

					$res = $con->query($sql);
					if ($res->num_rows > 0) {
						while ($row = $res->fetch_assoc()) {
						?>
							<tr>
								<td><?php echo $row['so_number'] ?></td>
								<td><?php echo $row['item_number'] ?></td>
								<td><?php echo $row['qty'] ?></td>
								<td><?php echo $row['so'] . ' / ' . $row['item']; ?></td>
								<td>
									<a onClick="deleteT('<?php echo $row['allocation_id']; ?>')" class="btn btn-danger icon-trash"></a>
								</td>
							</tr>
<?php
						}
					}
				}
				break;
			case 8:
				if (isset($_POST['id'])) {
					$id = $_POST['id'];
					$sql = "DELETE FROM merchandising_qty_allocation WHERE allocation_id = '$id'";
					$con->query($sql);
				}
				break;
		}
	}
}

function getTotalAssigned($con, $so_number, $item_number)
{
	$total = 0;
	$sql = "
				SELECT 
				IFNULL(SUM(mm.`qty`), 0) AS qty_assigned 
				FROM
				mer_fpft mm 
				WHERE 
				 mm.`so_number` = '$so_number' AND mm.`item_number` = '$item_number'  
				GROUP BY mm.`so_number`,
				  mm.`item_number`   
			   ";
	$query = $con->query($sql);
	if ($query->num_rows > 0) {
		$data = $query->fetch_row();
		$total = $data[0];
	}


	return $total;
}

function getTotalallocated($con, $so_number, $item_number)
{
	$sql = "
				SELECT 
				  IFNULL(SUM(mqa.`qty`), 0) AS qty_allocaed 
				FROM
				  merchandising_qty_allocation mqa 
				WHERE 
				mqa.`item_number` = '$item_number' AND mqa.`so_number` = '$so_number'  
				GROUP BY mqa.`item_number`,
				  mqa.`so_number`     
			   ";
	$query = $con->query($sql);
	$data = $query->fetch_row();

	return $data[0];
}



?>