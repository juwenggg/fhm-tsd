<?php
session_start();
include("../../connection/connection.php");
date_default_timezone_set("Asia/Manila");
$today = date("Y-m-d");
if (isset($_SESSION['username']) && $_SESSION['department'] == "ppic") {

?>

	<!DOCTYPE html>
	<html lang="en">

	<head>
		<title>Fujihaya</title>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<link rel="stylesheet" href="css/bootstrap.min.css" />
		<link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
		<link rel="stylesheet" href="css/uniform.css" />
		<link rel="stylesheet" href="css/select2.css" />
		<link rel="stylesheet" href="css/matrix-style.css" />
		<link rel="stylesheet" href="css/matrix-media.css" />
		<!-- for auto fill in po number did not work-->
		<!-- sorting table coming from here -->
		<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css" />
		<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
		<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
		<!-- some new icons -->
		<link rel="stylesheet" href="../font/bootstrap-icons.min.css">

		<!-- Script working for auto filter-->
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

		<!-- jQuery UI -->
		<!--<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
		<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>-->
		<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
		<script type="text/javascript"></script>
		<style>
			.table tbody tr:hover td,
			.table tbody tr:hover th {
				background-color: #eeeeea;
			}
		</style>
		<style type="text/css">
			/* all of this is for the checkbox only :) */

			.ui-checkbox {
				--primary-color: #1677ff;
				--secondary-color: #fff;
				--primary-hover-color: #4096ff;
				/* checkbox */
				--checkbox-diameter: 20px;
				--checkbox-border-radius: 5px;
				--checkbox-border-color: #d9d9d9;
				--checkbox-border-width: 1px;
				--checkbox-border-style: solid;
				/* checkmark */
				--checkmark-size: 1.2;

			}

			.ui-checkbox,
			.ui-checkbox *,
			.ui-checkbox *::before,
			.ui-checkbox *::after {
				-webkit-box-sizing: border-box;
				box-sizing: border-box;
			}

			.ui-checkbox {
				padding: 10px;
				/*para medyo malaki yun checkbox*/
				-webkit-appearance: none;
				-moz-appearance: none;
				appearance: none;
				width: var(--checkbox-diameter);
				height: var(--checkbox-diameter);
				border-radius: var(--checkbox-border-radius);
				background: var(--secondary-color);
				border: var(--checkbox-border-width) var(--checkbox-border-style) var(--checkbox-border-color);
				-webkit-transition: all 0.3s;
				-o-transition: all 0.3s;
				transition: all 0.3s;
				cursor: pointer;
				position: relative;
			}

			.ui-checkbox::after {

				content: "";
				position: absolute;
				top: 0;
				left: 0;
				/*background: yellow;*/
				right: 0;
				bottom: 0;
				-webkit-box-shadow: 0 0 0 calc(var(--checkbox-diameter) / 2.5) var(--primary-color);
				box-shadow: 0 0 0 calc(var(--checkbox-diameter) / 2.5) var(--primary-color);
				border-radius: inherit;
				opacity: 0;
				-webkit-transition: all 0.5s cubic-bezier(0.12, 0.4, 0.29, 1.46);
				-o-transition: all 0.5s cubic-bezier(0.12, 0.4, 0.29, 1.46);
				transition: all 0.5s cubic-bezier(0.12, 0.4, 0.29, 1.46);
			}

			.ui-checkbox::before {

				top: 40%;
				left: 50%;
				content: "";
				position: absolute;
				width: 4px;
				height: 7px;
				border-right: 2px solid var(--secondary-color);
				border-bottom: 2px solid var(--secondary-color);
				-webkit-transform: translate(-50%, -50%) rotate(45deg) scale(0);
				-ms-transform: translate(-50%, -50%) rotate(45deg) scale(0);
				transform: translate(-50%, -50%) rotate(45deg) scale(0);
				opacity: 0;
				-webkit-transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6), opacity 0.1s;
				-o-transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6), opacity 0.1s;
				transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6), opacity 0.1s;
			}

			/* actions */

			.ui-checkbox:hover {

				border-color: var(--primary-color);
			}

			.ui-checkbox:checked {
				background: green;
				/*background: var(--primary-color);*/
				border-color: transparent;
			}

			.ui-checkbox:checked::before {
				opacity: 1;
				-webkit-transform: translate(-50%, -50%) rotate(45deg) scale(var(--checkmark-size));
				-ms-transform: translate(-50%, -50%) rotate(45deg) scale(var(--checkmark-size));
				transform: translate(-50%, -50%) rotate(45deg) scale(var(--checkmark-size));
				-webkit-transition: all 0.2s cubic-bezier(0.12, 0.4, 0.29, 1.46) 0.1s;
				-o-transition: all 0.2s cubic-bezier(0.12, 0.4, 0.29, 1.46) 0.1s;
				transition: all 0.2s cubic-bezier(0.12, 0.4, 0.29, 1.46) 0.1s;
			}

			.ui-checkbox:active:not(:checked)::after {
				-webkit-transition: none;
				-o-transition: none;
				-webkit-box-shadow: none;
				box-shadow: none;
				transition: none;
				opacity: 1;
			}

			/*to center the checkbox*/
			.center-checkbox {
				display: flex;
				justify-content: center;
			}
		</style>
	</head>

	<body>

		<!--Header-part-->
		<div id="header">
			<h1></h1>
		</div>
		<!--close-Header-part-->


		<!--top-Header-menu-->

		<?php
		include("include/header.php");

		?>
		<!--close-top-Header-menu-->

		<!--sidebar-menu-->
		<?php
		include("include/sidebar.php");
		function getUser($con, $userid)
		{
			$sql_checkSo = "Select username from user  WHERE user_id = '$userid'";
			$result = mysqli_query($con, $sql_checkSo);
			$row = mysqli_fetch_row($result);
			echo $row[0];
		}
		function getDeliveryWeek($con, $so, $items)
		{
			$sql_checkSo = "Select edw,delivery_date from item  WHERE item_number ='$items' and so_number = '$so'";
			$result = mysqli_query($con, $sql_checkSo);
			$row = mysqli_fetch_row($result);
			echo $row[0] . 'th Week (' . $row[1] . ' )';
		}
		function checkifHasMo($con, $so, $item)
		{
			$sql = "
				SELECT
					m.* 
				FROM
					mo_number m
				WHERE   
				  m.`so_number` = '$so'
				  AND m.`item_number` = '$item'
				";
			$query  = $con->query($sql);
			return $query->num_rows;
		}
		?>
		<!--sidebar-menu-->

		<!--main-container-part-->
		<div id="content">
			<!--breadcrumbs-->
			<div id="content-header">
				<?php include("include/home.php") ?>
			</div>
			<!--End-breadcrumbs-->
			<style type="text/css">
				.new-po {
					margin-top: 10px;
					margin-left: 10px;
					margin-right: 10px;
				}

				.new-po-li {
					background: #2E363F;
					color: #f2f2f2;
					float: left;
					pointer-events: none;
				}

				.same-po {
					margin-top: 10px;
					margin-left: 10px;
					margin-right: 10px;
				}

				.same-po-li {
					background: #2E363F;
					color: #f2f2f2;
					float: right !important;
					pointer-events: none;
				}
			</style>
			<style type="text/css">
				.ui-autocomplete {

					position: absolute;
					top: 100%;
					left: 0;
					z-index: 1000;
					float: left;
					display: none;
					min-width: 160px;
					padding: 4px 0;
					margin: 0 0 10px 20px;
					list-style: none;
					background-color: #fff;
					border-color: #ccc;
					border-style: solid;
					border-width: 1px;
					-webkit-border-radius: 5px;
					-moz-border-radius: 5px;
					border-radius: 5px;
					-webkit-box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
					-moz-box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
					box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
				}
			</style>

			<!--Action boxes-->
			<div class="container-fluid">
				<div class="row-fluid">
					<div class="span8">
						<div class="widget-box">
							<div class="widget-title">

								<ul class="nav nav-tabs">
									<li class="active"><a data-toggle="tab" href="#tab1">NEW PO</a></li>
									<li><a data-toggle="tab" href="#tab2">CHECKLIST</a></li>
									<li><a data-toggle="tab" href="#tab3">PO NUMBER</a></li>
									<li><a data-toggle="tab" href="#tab4">STOCKLIST</a></li>
								</ul>
							</div>



							<div class="widget-content tab-content">
								<!-- boc table or the first table id=tab1 -->
								<div id="tab1" class="tab-pane active">

									<table id="mytable" class="table table-bordered table-striped">
										<thead>
											<tr>
												<th></th>
												<th>SO NUMBER</th>
												<th>ITEM NUMBER</th>
												<th>PROJECT NAME</th>
												<th>CUSTOMER NAME</th>
												<th>ITEM TYPE</th>
												<th>QTY</th>
												<th hidden></th><!--for boc -->
												<th>VIEW FILE</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$sql = "SELECT mt.*, i.*, s.*, 
									    	    CASE 
									    	WHEN i.is_bocUpload = 'yes' AND i.is_bomUpload = 'yes' THEN 'both'             
									    	WHEN i.is_bocUpload = 'yes' THEN 'boc' 
									    	WHEN i.is_bomUpload = 'yes' THEN 'bom' 
									    	ELSE 'none' 
											END AS bo_type,
									        mp.total_po
									        FROM merchandising_task mt 
									        LEFT JOIN item i ON mt.so_number = i.so_number AND mt.item_number = i.item_number 
									        LEFT JOIN so_number s ON mt.so_number = s.so_number 
									        LEFT JOIN (
												SELECT mp.so_number,mp.item_number,IFNULL(count(mp.po_number),0) as total_po FROM mer_ppic mp GROUP by mp.so_number,mp.item_number 
									        ) mp on
									        mt.so_number = mp.so_number and mt.item_number = mp.item_number
										        WHERE i.item_type = 'm' AND Department_Id = 2 AND (
										            (i.is_bocUpload = 'yes' AND mt.boc_status = 'none') OR
										            (i.is_bomUpload = 'yes' AND mt.bom_status = 'none')
										        ) 
									        AND i.status = 'pending' AND s.status = 'pending'
											AND mp.total_po is  null
									        
									        GROUP BY i.so_number, i.item_number";
											$result = $con->query($sql);
											$count = mysqli_num_rows($result);
											//	$bo_type = "boc";
											if ($result->num_rows > 0) {
												while ($row = $result->fetch_assoc()) {
											?>
													<tr>
														<td>
															<div class="center-checkbox">
																<input type="checkbox" id="chk1" name="chk1" class="ui-checkbox" value="<?php echo $row['item_number'] ?>">
														</td>
								</div>
								<td><?php echo $row['so_number'] ?></td>
								<td><?php echo $row['item_number'] ?></td>
								<td><?php echo $row['prject_name'] ?></td>
								<td><?php echo $row['cust_name'] ?></td>
								<td><?php echo $row['category_item'] ?></td>
								<td><?php echo $row['qty'] ?></td>
								<!--issue here for boc,bom and both cannot save 3 dif -->
								<td hidden><?php echo $row['bo_type'] // echo $bo_type 7 for array
											?></td>
								<td>
									<div class="center-checkbox"><button class="btn_view"><i class="icon icon-eye-open"></i></button></div>
								</td>
								</tr>
						<?php
												}
											}
						?>
						<tbody>

							</table>
							<!-- finish later -->
							<!-- Add the necessary HTML for the button -->
							<button type="button" id="btn-check_1" title="CHECK ALL" data-toggle="tooltip"><span id="boot-icon" class="bi bi-check-square"></span></button>
							<button type="button" id="btn-uncheck_1" title="UNCHECK ALL" data-toggle="tooltip"><span class="bi bi-square"></span></button>




							</div>

							<!--table 2 checklist -->
							<div id="tab2" class="tab-pane">
								<table id="mytable2" class="table table-bordered table-striped">
									<thead>
										<tr>
											<th></th><!--1-->
											<th>PO NUMBER</th> <!--2-->
											<th hidden>temp id</th> <!--2.5-->
											<th hidden>date group</th> <!--2.5-->
											<th>SO NUMBER</th><!--3-->
											<th>ITEM NUMBER</th><!--4-->
											<th>PROJECT NAME</th><!--5-->
											<th>CUSTOMER NAME</th><!--6-->
											<th>ITEM TYPE</th><!--7-->
											<th>QTY</th><!--8-->
											<th>DATE INPUT</th><!--9-->
											<th>SUPPLIER / ACTION</th><!--10-->
											<th hidden></th>
											<th hidden></th>
											<th>VIEW FILE</th>
									</thead>
									<tbody>
										<?php
										$sql = "SELECT 
									    GROUP_CONCAT(DISTINCT po.po_number ORDER BY po.po_number SEPARATOR ', ') AS po_com,
									    mp.so_number, 
									    mp.item_number, 
									    s.prject_name,
									    s.cust_name,
									    i.category_item,
									    i.qty,
									    mp.date_input,	
									    GROUP_CONCAT(DISTINCT ppic_id ORDER BY ppic_id SEPARATOR ', ') AS ppic_ids,
									    GROUP_CONCAT(date_input ORDER BY date_input SEPARATOR ', ') AS date_compile,
									    GROUP_CONCAT(supplier ORDER BY  po.po_number SEPARATOR ', ') AS sup_compile,
									    GROUP_CONCAT(DISTINCT po.status) AS po_stat,
									CASE
									WHEN i.is_bocUpload = 'yes' THEN 'boc'
									WHEN i.is_bomUpload = 'yes' THEN 'bom'
									WHEN i.is_bocUpload = 'yes' AND i.is_bomUpload = 'yes' THEN 'both'
									ELSE 'none'
									END AS bo_type
									FROM 
									    mer_ppic mp
									JOIN 
									    mer_po po ON mp.po_number = po.po_number AND mp.po_status!= 'Completed'
									LEFT JOIN so_number s ON mp.so_number = s.so_number
									LEFT JOIN item i ON mp.so_number = i.so_number AND mp.item_number = i.item_number
									LEFT JOIN merchandising_task mt ON mp.so_number = mt.so_number AND mp.item_number = mt.item_number
									WHERE i.item_type = 'm' AND i.status = 'pending' AND s.status = 'pending' AND mp.ppic_status = 'none'
										AND mt.Department_Id = 2 AND ( i.is_bocUpload = 'yes' OR i.is_bomUpload = 'yes') AND mp.po_number IS NOT NULL
									GROUP BY 
									    mp.so_number, mp.item_number;
												   ";
										$result = $con->query($sql);
										$count = mysqli_num_rows($result);
										if ($result->num_rows > 0) {
											while ($row = $result->fetch_assoc()) {
												$po_stat = $row['po_stat'];
												$po_com = $row['po_com'];
												//mis align po_number_multy and ppic_ids
										?>
												<tr><?php if ($po_stat == 'Completed') { ?>
														<td>
															<div class="center-checkbox"><i class="icon icon-lock" style="font-size: 2em;"></i></div>
														</td>
													<?php } else { ?>
														<td>
															<div class="center-checkbox">
																<input type="checkbox" id="monum" name="monum" class="ui-checkbox" value="<?php // echo $row['item_number'] 
																																			?> ">
															</div>
														<?php } ?>
														</td>
														<?php if ($po_stat == 'Completed') { ?>
															<td style="color:#2E363F;"><?php echo $po_com //no number in array 
																						?></td>
														<?php } else { ?>
															<td><?php echo $po_com //1 
																?></td>
														<?php } ?>
														<td hidden><?php echo $row['ppic_ids'] //2
																	?></td>
														<td hidden><?php echo $row['date_compile'] //3 
																	?></td>
														<td><?php echo $row['so_number'] //4
															?></td>
														<td><?php echo $row['item_number'] //5 
															?></td>
														<td><?php echo $row['prject_name'] //6 
															?></td>
														<td><?php echo $row['cust_name'] //7
															?></td>
														<td><?php echo $row['category_item'] //8 
															?></td>
														<td><?php echo $row['qty'] ?></td> <!--9-->
														<td><?php echo $row['date_input'] ?></td> <!--10-->
														<td><?php if ($po_stat == 'Completed') { ?>
																<button class="btn btn-mini btn-info" style="background: #2E363F;">DONE</button>
															<?php } else { ?>
																<button class="btn btn-mini btn-info connect-link" data-toggle="modal" data-target="#poItemModal" data-po-number="<?php echo $row['po_com'] ?>" data-ppic-ids="<?php echo $row['ppic_ids'] ?>" data-date-compile="<?php echo $row['date_compile'] ?>" data-supp-lier="<?php echo $row['sup_compile'] ?>">VIEW OR DELETE</button>

															<?php } ?>
														</td>
														<td hidden><?php echo  $row['bo_type'] //12
																	?></td>
														<td hidden><?php echo  $row['sup_compile'] //13
																	?></td>
														<td>
															<div class="center-checkbox"><button class="btn_view_tbl2"><i class="icon icon-eye-open"></i></button></div>
														</td>
												</tr>
										<?php
											}
										}
										?>
									</tbody>
								</table>
								<button type="button" id="btn-check_2" title="CHECK ALL" data-toggle="tooltip"><span id="boot-icon" class="bi bi-check-square"></span></button>
								<button type="button" id="btn-uncheck_2" title="UNCHECK ALL" data-toggle="tooltip"><span class="bi bi-square"></span></button>

							</div>

							<!-- modal for the tab2 and table2 -->
							<div id="poItemModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="remove_mode" aria-hidden="true">
								<div class="modal-dialog modal-lg" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title">List</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
										</div>
										<div class="modal-body">
											<table id="poItemModalBody" class="table table-bordered table-striped">
												<thead>
													<tr>
														<th>PO Number</th>
														<th hidden>Ppic ID</th>
														<th>Date Add</th>
														<th>Supplier Name</th>
														<th>Action</th>
													</tr>
												</thead>
												<tbody></tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
							<script type="text/javascript">
								//script for the table 2 and tab2
								$(document).ready(function() {
									var soNumber, itemNumber, bo_type, sups; // declare the variables here

									$('.connect-link').click(function(e) {
										e.preventDefault();

										var poNumbers = $(this).data('po-number');
										var ppicIds = $(this).data('ppic-ids');
										var date_com = $(this).data('date-compile'); //get this from the buttons data-date-compile
										var data_sup = $(this).data('supp-lier');


										soNumber = $(this).closest('tr').find('td:nth-child(5)').text();
										itemNumber = $(this).closest('tr').find('td:nth-child(6)').text();
										bo_type = $(this).closest('tr').find('td:nth-child(13)').text();
										sups = $(this).closest('tr').find('td:nth-child(14)').text();

										//data split
										var poNumberArray = Array.isArray(poNumbers) ? poNumbers : poNumbers ? [poNumbers] : [];
										var ppicIdArray = Array.isArray(ppicIds) ? ppicIds : ppicIds ? [ppicIds] : [];
										var dateArray = Array.isArray(date_com) ? date_com : date_com ? [date_com] : [];
										var supsArray = Array.isArray(data_sup) ? data_sup : data_sup ? [data_sup] : [];


										// Convert strings to arrays
										if (poNumberArray.length === 1 && typeof poNumberArray[0] === 'string') {
											poNumberArray = poNumberArray[0].split(',');
										}
										if (ppicIdArray.length === 1 && typeof ppicIdArray[0] === 'string') {
											ppicIdArray = ppicIdArray[0].split(',');
										}
										if (dateArray.length === 1 && typeof dateArray[0] === 'string') {
											dateArray = dateArray[0].split(',');
										}
										if (supsArray.length === 1 && typeof supsArray[0] === 'string') {
											supsArray = supsArray[0].split(',');
										}

										var tableHtml = '';
										for (var i = 0; i < poNumberArray.length; i++) {
											tableHtml += '<tr class="po-row">' // add a class to the row
											tableHtml += '<td>' + poNumberArray[i] + '</td>'
											tableHtml += '<td hidden>' + ppicIdArray[i] + '</td>'
											tableHtml += '<td>' + dateArray[i] + '</td>'
											//the " " is blank or empty
											tableHtml += '<td>' + (supsArray[i] === undefined ? " " : supsArray[i]) + '</td>'
											tableHtml += '<td><button class="delete-po-number btn btn-danger" data-po-number="' + poNumberArray[i] + '" data-ppic-id="' + ppicIdArray[i] + '">Delete</button></td>'

											tableHtml += '</tr>'
										}

										$('#poItemModalBody tbody').html(tableHtml);
										$('#poItemModal').one('shown.bs.modal', function() {
											$('#poItemModalBody tbody').html(tableHtml);
										}).modal('show');
										e.stopPropagation();
									});

									$(document).on('click', '.delete-po-number', function() {
										var poNumber = $(this).data('po-number');
										var ppicId = $(this).data('ppic-id');
										var result = confirm("Are you sure you want to delete this po number?");
										if (result) {
											var data = {
												po_number: poNumber,
												so_number: soNumber,
												item_number: itemNumber,
												bo_type: bo_type,
												ppic_id: ppicId,
												sups: sups
											};

											$.ajax({
												url: 'process_mer/po_delete_specific.php',
												type: 'POST',
												data: data,
												success: function(response) {
												
													$('#poItemModal').modal('hide');
													location.reload();
												},
												error: function(xhr, status, error) {
													console.log(xhr.responseText);
												}
											});
										}
									});
								});
							</script>


							<!--table 3 po number -->
							<div id="tab3" class="tab-pane">
								<table id="mytable3" class="table table-bordered table-striped table-responsive">
									<thead>
										<tr>
											<th></th>
											<th hidden></th>
											<th class="span2">PO NUMBER</th>
											<th class="span2">SO NUMBER</th>
											<th class="span2">ITEM NUMBER</th>
											<th class="span2">PROJECT NAME</th>
											<th class="span2">CUSTOMER NAME</th>
											<th class="span2">ITEM TYPE</th>
											<th class="span4">QTY</th>
											<th class="span4">RR</th>
											<th class="span2">ETAC DATE</th>
											<th class="span2">REMARKS</th>
											<th class="span2">STATUS</th>
											<th class="span2">PROCESS ORDER</th>
											<th hidden></th>
											<th class="span2">SUPPLIER</th>
											<!--<th>REMARKS</th>-->
										</tr>
									</thead>
									<tbody style="overflow: auto; width: 100%; height: 0px; ">
										<?php
										$sql = "SELECT 
										mpp.ppic_id,
										mpp.po_number,
										mpp.so_number,
										mpp.item_number, 
										GROUP_CONCAT(rr.rr_number SEPARATOR ', ') AS rr_number,
										s.prject_name, 
										s.cust_name,
										i.category_item,
										i.qty,
										mpp.bo_remarks,
										op.etac,
										op.supplier,
										op.status AS po_stat
										FROM mer_ppic mpp
										LEFT JOIN item i ON mpp.so_number = i.so_number AND mpp.item_number = i.item_number 
										LEFT JOIN so_number s ON mpp.so_number = s.so_number 
										LEFT JOIN merchandising_task mt ON mpp.so_number = mt.so_number AND mpp.item_number = mt.item_number 
										INNER JOIN mer_po op ON mpp.po_number = op.po_number
										LEFT JOIN mer_rr rr ON mpp.po_number = rr.po_number AND mpp.so_number = rr.so_number AND mpp.item_number = rr.item_number
										WHERE i.item_type = 'm' AND i.status = 'pending' AND Department_Id = 3 AND mpp.po_number IS NOT NULL
										GROUP BY i.so_number, mpp.po_number, mpp.item_number";
										$result = $con->query($sql);
										$count = mysqli_num_rows($result);
										if ($result->num_rows > 0) {
											while ($row = $result->fetch_assoc()) {
												$stat_lock = $row['po_stat'];
										?>
												<tr>
													<td>
														<?php if($stat_lock == 'Completed'){ ?>
														<div class="center-checkbox"><i class="icon icon-lock" style="font-size: 2em;"></i></div>
														<?php }else{  ?>
														<div class="center-checkbox">
															<input type="radio" name="radio_items" id="radio_items" class="radio_btn" value="<?php echo $row['ppic_id']; ?>" />
														</div>
														<?php } ?>
													</td>
													<td hidden id="test"><?php echo $row['ppic_id'] //1?></td>
													<td><?php echo $row['po_number'] //2 ?></td>
													<td><?php echo $row['so_number'] //3 ?></td>
													<td><?php echo $row['item_number'] //4 ?></td>
													<td><?php echo $row['prject_name'] //5 ?></td>
													<td><?php echo $row['cust_name'] //6 ?></td>
													<td><?php echo $row['category_item'] //7 ?></td>
													<td><?php echo $row['qty'] //8 ?></td>
													<td><?php echo $row['rr_number'] //9 ?></td>
													<td id="etac-td"><?php echo $row['etac'] //10 ?></td>
													<td id="remarks-trig" hidden><?php echo $row['bo_remarks'] //11 ?></td>
													<td><!-- 12--><button type="button" class="btn btn-primary show-remarks-btn" data-toggle="modal" data-target="#remarksModal">view</button>
													</td>
													<td><?php echo $row['po_stat'] //13
														?></td>
													<td></td>
													<td><?php echo $row['supplier'] //7 
														?></td>

												</tr>
										<?php
											}
										}
										?>
									</tbody>
								</table>
								<button type="button" id="btn-check_3" title="CHECK ALL" data-toggle="tooltip"><span id="boot-icon" class="bi bi-check-square"></span></button>
								<button type="button" id="btn-uncheck_3" title="UNCHECK ALL" data-toggle="tooltip"><span class="bi bi-square"></span></button>
							</div>

							<!-- Add id attribute to the modal -->
							<div class="modal fade" id="remarksModal" tabindex="-1" role="dialog">

								<div class="modal-dialog" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title">Remarks</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
										</div>
										<div class="modal-body">
											<table>
												<tbody id="remarksModalBody"></tbody>
											</table>
										</div>
										<div class="modal-footer">
											<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
										</div>
									</div>
								</div>
							</div>
							<script>
								//issue in the js of bootstrap try to fix later
								document.querySelectorAll('table tbody .show-remarks-btn').forEach(button => {
									button.addEventListener('click', () => {
										// Get the parent row of the button

										const row = button.closest('tr');

										// Get the bo_remarks value from the row
										const boRemarks = row.querySelector('#remarks-trig').textContent.trim();

										// Set the modal body text to the bo_remarks value
										document.querySelector('#remarksModalBody').textContent = boRemarks;
										e.stopPropagation();
										// Show the modal
										const modal = new bootstrap.Modal(document.getElementById('remarksModal'));
										modal.show();
									});

								});
							</script>

							<!--table 4 po number -->
							<div id="tab4" class="tab-pane">
								<table id="mytable4" class="table table-bordered table-striped">
									<thead>
										<tr>
											<th></th>
											<th>SO NUMBER</th>
											<th>ITEM NUMBER</th>
											<th>PROJECT NAME</th>
											<th>CUSTOMER NAME</th>
											<th>ITEM TYPE</th>
											<th>QTY</th>
											<th hidden></th>
											<th>REMARKS</th>
											<th>VIEW FILE</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$sql = "SELECT  ft.fpft_status, mp.*, mt.*, i.*, s.*,
												CASE
												WHEN i.is_bocUpload = 'yes' THEN 'boc'
												WHEN i.is_bomUpload = 'yes' THEN 'bom'
												WHEN i.is_bocUpload = 'yes' AND i.is_bomUpload = 'yes' THEN 'both'
												ELSE 'none'
												END AS bo_type
												FROM  mer_ppic mp  
												INNER JOIN item i ON mp.so_number = i.so_number AND mp.item_number = i.item_number 
												INNER JOIN merchandising_task mt ON mp.so_number = mt.so_number
												INNER JOIN so_number s ON mp.so_number = s.so_number
												LEFT JOIN mer_fpft ft ON mp.so_number = ft.so_number AND mp.item_number = ft.item_number
												 
												WHERE i.item_type = 'm' AND i.status = 'pending' AND Department_Id = 2 AND mp.ppic_status = 'stock' AND ( i.is_bocUpload = 'yes' OR i.is_bomUpload = 'yes') 
												GROUP BY i.so_number, i.item_number";
										$result = $con->query($sql);
										$count = mysqli_num_rows($result);
										if ($result->num_rows > 0) {
											while ($row = $result->fetch_assoc()) {
												$lock_stat = $row['fpft_status'];
										?>
												<tr>
													<td>
														<div class="center-checkbox">
															<?php if (empty($lock_stat) || is_null($lock_stat)) { ?>
																<input type="checkbox" id="monum" name="monum" class="ui-checkbox" value="">
														</div>
													<?php } else { ?>
														<div class="center-checkbox"><i class="icon icon-lock" style="font-size: 2em;"></i></div>
													<?php } ?>
													</td>
													<td><?php echo $row['so_number'] //1 ?></td>
													<td><?php echo $row['item_number'] //2 ?></td>
													<td><?php echo $row['prject_name'] //3 ?></td>
													<td><?php echo $row['cust_name'] //4 ?></td>
													<td><?php echo $row['category_item'] //5 ?></td>
													<td><?php echo $row['qty'] //6 ?></td>
													<td hidden><?php echo $row['bo_type'] //7?></td>
													<td><?php echo $row['bo_remarks'] //8?></td>
													<td>
														<div class="center-checkbox"><button class="btn_view_tbl4"><i class="icon icon-eye-open"></i></button></div>
													</td>
												</tr>
										<?php
											}
										}
										?>
									</tbody>
								</table>
								<button type="button" id="btn-check_4" title="CHECK ALL" data-toggle="tooltip"><span id="boot-icon" class="bi bi-check-square"></span></button>
								<button type="button" id="btn-uncheck_4" title="UNCHECK ALL" data-toggle="tooltip"><span class="bi bi-square"></span></button>
							</div>

							<!-- -->
						</div>
					</div>
				</div>
				<!-- tab1 -->
				<div id="tab1" class="tab-pane active">
					<div id="form-tab1" class="form-container active">
						<div class="span4" style="margin-left: 15px;">
							<div class="widget-box">
								<div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
									<h5>CHECK STOCK</h5>
								</div>
								<div class="widget-content">
									<form action="#" method="get">
										<div class="control-group">
											<label class="control-label">STOCK STATUS</label>
											<div class="controls">
												<select id="availabilty" name="availabilty" class="span12">
													<option value="">----SELECTION----</option>
													<option value="yes">With Stock</option>
													<option value="no">Without Stock</option>
												</select>
											</div>
										</div>

										<div class="control-group">
											<label class="control-label">PO NUMBER</label>
											<div class="controls">
												<!--block comma might using 44 of ASCII -->
												<input type="text" id="po_number" name="po_number" onkeypress="return event.charCode !=44" class="span12" disabled>
											</div>
										</div>
										<div class="control-group">
											<label class="control-label">SUPPLIER</label>
											<div class="controls">
												<!--block comma might using 44 of ASCII -->
												<input type="text" id="supplier" name="supplier" onkeypress="return event.charCode !=44" class="span12 supplier" disabled>
											</div>
										</div>
										<!--for the design of the search of auto complete do not delete-->
										<div class="suggestions-container">
											<ul class="ui-autocomplete ui-menu ui-widget-content ui-corner-all" role="listbox" aria-activedescendant="ui-active-menuitem" aria-labelledby="ui-id-1"></ul>
										</div>
										<!--for the design of the search of auto complete do not delete-->
										</head>
										<div class="control-group">
											<label class="control-label">REMARKS</label>
											<div class="controls">
												<input type="text" id="updateRemarks" class="span12" disabled />
											</div>
										</div>

										<div class="control-group">
											<label class="control-label">ETAC DATE</label>
											<div class="controls">
												<input type="date" id="etac_date" class="span12" disabled />
											</div>
										</div>

										<div class="form-actions">
											<button type="button" id="createmo" name="createmo" class="btn btn-success">SAVE</button>
										</div>
									</form>
								</div>
							</div>
							<!-- start here to show the data of table -->
							<div class="span11">
								<div class="widget-box">
									<div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
										<h5>VIEW FILES</h5>
									</div>
									<div class="widget-content">
										<div class="row-fluid">
											<div class="span12" id="tbl_view">
												<!-- for viewing of files-->
											</div>
										</div>
									</div>
								</div>
							</div>
							<!-- -->


						</div>
					</div>

					<!-- form 3 -->
					<!-- tab3 -->
					<div id="tab3" class="tab-pane">
						<div id="form-tab3" class="form-container">
							<div class="span4">
								<div class="widget-box">
									<div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
										<h5>CHANGE PO</h5>
									</div>
									<div class="widget-content">
										<form action="#" method="get" class="form-horizontal">
											<div class="control-group">
												<label class="control-label">PO NUMBER</label>
												<div class="controls">
													<!--block comma might using 44 of ASCII -->
													<input type="text" id="po_number_form3" name="po_number_form3" onkeypress="return event.charCode !=44" class="span12">
												</div>
											</div>

											<div class="control-group">
												<label class="control-label">SUPPLIER</label>
												<div class="controls">
													<!--block comma might using 44 of ASCII -->
													<input type="text" id="supplier_form3" name="supplier_form3" class="span12">
												</div>
											</div>
											<div class="control-group">
												<label class="control-label">REMARKS</label>
												<div class="controls">
													<input type="text" id="updateRemarks_form3" class="span12" />
												</div>
											</div>

											<div class="control-group">
												<label class="control-label">ETAC DATE</label>
												<div class="controls">
													<input type="date" id="etac_date_form3" class="span12" />
												</div>
											</div>

											<div class="form-actions">
												<button type="button" id="save_po" name="save_po" class="btn btn-success">SAVE</button>
											</div>
										</form>

									</div>
								</div>
							</div>
						</div>

						<script type="text/javascript">
							//this only to autofill
							$(document).ready(function() {
								$('.radio_btn').click(function() {
									var ppic_id = $(this).val();
									$.ajax({
										url: 'process_mer/change_po.php',
										type: 'POST',
										data: {
											ppic_id: ppic_id
										},
										dataType: 'json',
										success: function(data) {

											$('#po_number_form3').val(data.po_number);
											$('#updateRemarks_form3').val(data.bo_remarks);
											$('#etac_date_form3').val(data.etac);
											$('#supplier_form3').val(data.supplier);
										}

									});
								});
							});
						</script>

					</div>

					<!-- -->
				</div>
			</div>
			<!--End-breadcrumbs-->
			<hr />
		</div>
		<!--Footer-part-->

		<div class="row-fluid">
			<div id="footer" class="span12"><a href="#">Fujihaya Electric </a> </div>
		</div>

		<!--end-Footer-part-->

		<script src="js/matrix.js"></script>
    <!--<script src="js/matrix.tables.js"></script>-->
    <script src="js/jquery.min.js"></script>
    <script src="js/jquery.ui.custom.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.uniform.js"></script>
    <script src="js/select2.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
		<!--<script src="js/matrix.tables.js"></script>-->
		<!-- link of sweet alert -->
		<!--<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>-->

		<!--downloaded package ni swal too dawala -->
		<link rel="stylesheet" href="../sweetalert2/sweetalert2.min.css">
		<script src="../sweetalert2/sweetalert2.all.min.js"></script>


		<script type="text/javascript">
			//auto complete javascript and the appendTo is the bar
			$(function() {
				$("#po_number").autocomplete({
					appendTo: $(".suggestions-container"),
					source: function(request, response) {
						$.ajax({
							url: "process_mer/po_autofill.php",
							type: 'post',
							dataType: "json",
							data: {
								search: request.term
							},
							success: function(data) {
								response(data);
							}
						});
					},
				});

				$("#supplier").autocomplete({
					appendTo: $(".suggestions-container"),
					source: function(request, response) {
						$.ajax({
							url: "process_mer/supplier_autofill.php",
							type: 'post',
							dataType: "json",
							data: {
								search: request.term
							},
							success: function(data) {
								response(data);

							}
						});
					},
				});

				$("#po_supplier_form3").autocomplete({
					appendTo: $(".suggestions-container"),
					source: function(request, response) {
						$.ajax({
							url: "process_mer/po_autofill.php",
							type: 'post',
							dataType: "json",
							data: {
								search: request.term
							},
							success: function(data) {
								response(data);
							}
						});
					},
				});




				$("#supplier_form3").keyup(function(e) {
					if (event.which != 13) {
						$("#supplier_form3").autocomplete({
							source: function(request, response) {
								$.ajax({
									url: "process_mer/supplier_autofill.php",
									type: 'post',
									dataType: "json",
									data: {
										search: $("#supplier_form3").val()
									},
									success: function(data) {
										response(data);
									}
								});
							},
						})
					}

				})
			});
		</script>

		<style>
			/*style sheet nun para sa bar nan auto fill  */
			.suggestions-container {
				position: relative;
			}

			.ui-autocomplete.ui-menu.ui-widget-content.ui-corner-all {
				position: absolute;
				top: 100%;
				left: 0;
				z-index: 999;
				list-style: none;
				padding: 0;
				margin: 0;
				border: 1px solid #ccc;
				border-top: none;
				background-color: #fff;
				max-height: 100px;
				/* Adjust this value to set the maximum height of the suggestions list */
				overflow-y: auto;
				/* Add a scroll bar when the content overflows */
			}

			.ui-autocomplete.ui-menu.ui-widget-content.ui-corner-all li {
				padding: 5px 10px;
				cursor: pointer;
			}

			.ui-autocomplete.ui-menu.ui-widget-content.ui-corner-all li:hover {
				background-color: #f0f0f0;
			}

			/* Limit the number of suggestions displayed to 3 */
		</style>
		<script>
			//all of this is just for the button
			$(document).ready(function() {
				$('#btn-check_1').click(function() {
					$('#tab1 #mytable input[type="checkbox"]').prop('checked', true); // Target checkboxes within the specific table
				});
				$('#btn-uncheck_1').click(function() {
					$('#tab1 #mytable input[type="checkbox"]').prop('checked', false); // Target checkboxes within the specific table
				});
				$('#btn-check_2').click(function() {
					$('#tab2 #mytable2 input[type="checkbox"]').prop('checked', true); // Target checkboxes within the specific table
				});
				$('#btn-uncheck_2').click(function() {
					$('#tab2 #mytable2 input[type="checkbox"]').prop('checked', false); // Target checkboxes within the specific table
				});
				$('#btn-check_3').click(function() {
					$('#tab3 #mytable3 input[type="checkbox"]').prop('checked', true); // Target checkboxes within the specific table
				});
				$('#btn-uncheck_3').click(function() {
					$('#tab3 #mytable3 input[type="checkbox"]').prop('checked', false); // Target checkboxes within the specific table
				});
				$('#btn-check_4').click(function() {
					$('#tab4 #mytable4 input[type="checkbox"]').prop('checked', true); // Target checkboxes within the specific table
				});
				$('#btn-uncheck_4').click(function() {
					$('#tab4 #mytable4 input[type="checkbox"]').prop('checked', false); // Target checkboxes within the specific table
				});
			});
		</script>

		<script type="text/javascript">
			//this is for the tab switch also the form will switch
			$(document).ready(function() {
				$('.form-container').not('.active').hide();
				$('.nav-tabs a').click(function(e) {
					e.preventDefault();
					var target = $(this).attr('href');
					$('.form-container').hide();
					$(target + ' .form-container').show().siblings('.form-container').hide();
					$(target + ' .form-container').first().addClass('active').show();
					$(target + ' .form-container').not(':first').removeClass('active').hide();

					if (target === '#tab1' || target === '#tab2' || target === '#tab4') {
						$('#form-tab1').show().addClass('active');
					} else if (target === '#tab3') {
						$('#form-tab3').show().addClass('active');
						$('#form-tab1').hide().removeClass('active');
					}
				});
			});
		</script>
		<script>
			//first table of 1 and 2 for the left side 
			$(document).ready(function() {
				var table1 = $('#mytable').DataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				});
				var table2 = $('#mytable2').DataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				});

				var table4 = $('#mytable4').DataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				});

				$('#etac_date').on('input', function() {
					var now = new Date();
					now.setDate(now.getDate() - 1);
					var selectedDate = new Date($(this).val());
					if (selectedDate < now) {
						$(this).val('');
						//alert("The selected date must be today or in the future!");
						Swal.fire({
							icon: 'warning',
							title: 'NO Past Date',
							text: 'The selected date must be today or in the future!',
						})
					}
				});
				$('#availabilty').change(function() {
					if ($(this).val() == 'yes') {
						$('#po_number').attr('disabled', 'disabled');
						$('#updateRemarks').removeAttr('disabled');
						$('#etac_date').attr('disabled', 'disabled');
						$('#supplier').attr('disabled', 'disabled');
					} else {
						$('#po_number').removeAttr('disabled');
						$('#updateRemarks').removeAttr('disabled');
						$('#etac_date').removeAttr('disabled');
						$('#supplier').removeAttr('disabled');
					}

					$('#updateRemarks').removeAttr('disabled');
				});

				$('#createmo').click(function(event) {
					var myCheckboxes = new Array();
					var availabilty = $('#availabilty').val();
					var updateRemarks = $('#updateRemarks').val();
					var etac_date = $('#etac_date').val();
					var supplier = $('#supplier').val(); //add this supplier here 
					if (table1.$("input:checked").length > 0 || table2.$("input:checked").length > 0 || table4.$("input:checked").length > 0) {
						if (table1.$("input:checked").length > 0) {
							table1.$("input:checked").each(function() {
								myCheckboxes.push({
									table: 'table1', // include table identifier
									so_number: $(this).closest('tr').children().eq(1).html(),
									item_num: $(this).closest('tr').children().eq(2).html(),
									item_qty: $(this).closest('tr').children().eq(6).html(),
									bo_type: $(this).closest('tr').children().eq(7).html(),
									updateRemarks: updateRemarks,
									etac_date: etac_date,
									supplier: supplier
								});
							});
							console.log(myCheckboxes);
							processData(myCheckboxes, availabilty, table1, 'table1');
						}

						if (table2.$("input:checked").length > 0) {
							table2.$("input:checked").each(function() {
								myCheckboxes.push({
									table: 'table2', // include table identifier also alway change this for the array match of the table
									po_number: $(this).closest('tr').children().eq(1).html(),
									ppic_ids: $(this).closest('tr').children().eq(2).html(),
									so_number: $(this).closest('tr').children().eq(4).html(),
									item_num: $(this).closest('tr').children().eq(5).html(),
									item_qty: $(this).closest('tr').children().eq(9).html(),
									bo_type: $(this).closest('tr').children().eq(12).html(),
									updateRemarks: updateRemarks,
									etac_date: etac_date,
									supplier: supplier
								});
							});
							console.log(myCheckboxes);
							processData(myCheckboxes, availabilty, table2, 'table2');
						}

						//tab4
						if (table4.$("input:checked").length > 0) {
							table4.$("input:checked").each(function() {
								myCheckboxes.push({
									table: 'table4',
									so_number: $(this).closest('tr').children().eq(1).html(),
									item_num: $(this).closest('tr').children().eq(2).html(),
									bo_type: $(this).closest('tr').children().eq(7).html(),
									updateRemarks: updateRemarks,
									etac_date: etac_date,
									supplier: supplier
								});
							});
							console.log(myCheckboxes);
							processData(myCheckboxes, availabilty, table4, 'table4');
						}

						//}
						$('#etac_date').trigger('input');
					} else {
						//	alert("Please select a checkbox for the SO number");
						Swal.fire({
							icon: 'warning',
							title: 'No Selected Checkbox',
							text: 'Please select a checkbox for the SO number',
						})
					}
				});

				function processData(myCheckboxes, availabilty, dataTable, tableName) {
					// function body
					if (myCheckboxes.length <= 0) {
						//alert("Please select a checkbox for the SO number");
						Swal.fire({
							icon: 'warning',
							title: 'No Selected Checkbox',
							text: 'Please select a checkbox for the SO number',
						})
					} else {
						if (availabilty == "") {
							//alert("The Stock Status is empty pick stock or without stock");
							Swal.fire({
								icon: 'warning',
								title: 'No Selected Option',
								text: 'The Stock Status is empty pick stock or without stock',
							})
							return;
						} else if (availabilty == "yes") {
							if (tableName === 'table2') {
								/*try to apply swal later here*/
								/*swal problem here will trigger and cannot stop with any proconfirms */
								//if (!confirm("Are you certain that this already have stocks?")) {
								//	return;
								//	}
								//ajax for table 2 only using stock
								Swal.fire({
									title: 'Are You Certain this is stock? this line item will be marked as stock',
									showDenyButton: true,
									confirmButtonText: 'Yes',
									denyButtonText: 'No',
								}).then((result) => {
									let c = result.isConfirmed;
									if (c == true) {
										$.ajax({
											type: 'post',
											url: 'process_mer/mer_po.php',
											data: {
												myCheckboxes: myCheckboxes,
												availabilty: availabilty,
												stock: "stock"
											},
											success: function(data) {
												//alert("Successfully Updated!");
												Swal.fire({
													icon: 'success',
													title: 'Successfully',
													text: 'Data Save Successfully',
												}).then(() => {
													location.reload(true);
												});
											},
											beforeSend: function() {
												$('#btnEnter').attr('disabled', 'disabled');
												$('#btnEnter').val("UPDATING....")
											}

										})
									} else {
										// Do nothing or handle the "No" case here
									}
								});
								return;
							}
							if (tableName === 'table4') {
								//alert("You cannot use the stock option this are already stock");
								Swal.fire({
									icon: 'warning',
									title: 'Status already Stock',
									text: 'You cannot use the stock option this are already stock',
								})
								return; // return early from the function
							}
							$.ajax({
								type: 'post',
								url: 'process_mer/mer_po.php',
								data: {
									myCheckboxes: myCheckboxes,
									availabilty: availabilty,
									stock: "stock",
									supplier: supplier
								},
								success: function(data) {
									//alert("Successfully Updated!");
									Swal.fire({
										icon: 'success',
										title: 'Successfully',
										text: 'Data Save Successfully',
									}).then(() => {
										location.reload(true);
									});
								},
								beforeSend: function() {
									$('#btnEnter').attr('disabled', 'disabled');
									$('#btnEnter').val("UPDATING....")
								}

							})
						} else if (tableName === "table1" || tableName === "table2" || tableName === "table4") { //else 2

							// put here later the po number of validation if its existing
							var po_number = $('#po_number').val();
							var supplier = $('#supplier').val();
							var updateRemarks = $('#updateRemarks').val();
							var etac_date = $('#etac_date').val();
							if (po_number == "" || po_number == "addPo" || etac_date == "") {
								//alert("Please input a PO Number and ETAC Date!");
								Swal.fire({
									icon: 'warning',
									title: 'The form is empty',
									text: 'Please input a PO Number and ETAC Date!',
								})
							} else {
								$.ajax({
									type: 'post',
									url: 'process_mer/mer_po.php',
									cache: false,
									data: {
										myCheckboxes: myCheckboxes,
										po_number: po_number,
										supplier: supplier,
										availabilty: availabilty,
										stock: "none"
									},
									success: function(data) { //yun main na validation nasa php
										if (data.indexOf("already existing") !== -1) {
											// alert("The PO Number is already existing at the selected checkbox!");
											Swal.fire({
												icon: 'warning',
												title: 'Already Exisitng',
												text: 'The PO Number is already existing at the selected checkbox!',
											})
											//console.log("Response: " + data);
										} else if (data.indexOf("Po Number have a Completed") !== -1) {
											//	alert("The inputed PO Number has a Status of Completed");
											Swal.fire({
												icon: 'warning',
												title: 'Already Completed',
												text: 'The inputed PO Number has a Status of Completed',
											})
										} else {
											//alert("Successfully updated!");
											Swal.fire({
												icon: 'success',
												title: 'Successfully',
												text: 'Data Save Successfully',
											}).then(() => {
												location.reload(true);
											});
											//alert(data);//the validation of a completed po number
											//  console.log("Response: " + data);
											//  location.reload(true); // Move this line outside the success function
										}
									},
									beforeSend: function() {
										$('#btnEnter').attr('disabled', 'disabled');
										$('#btnEnter').val("UPDATING....");
									}
								})
							} //end of else 1 
						} //end of else if 1
						else if (tableName === "table3") { //else 2
							// put here later the po number of validation if its existing
							var po_number = $('#po_number_form3').val();
							var updateRemarks = $('#updateRemarks').val();
							var etac_date = $('#etac_date').val();
							if (etac_date == "") {
								//	alert("Please input a ETAC Date!");
								Swal.fire({
									icon: 'warning',
									title: 'Date is empty',
									text: 'Please input a ETAC Date!',
								})
							} else {
								$.ajax({
									type: 'post',
									url: 'process_mer/mer_po.php',
									cache: false,
									data: {
										myCheckboxes: myCheckboxes,
										po_number: po_number,
										availabilty: availabilty,
										stock: "none"
									},
									success: function(data) { //yun main na validation nasa php
										if (data.indexOf("already existing") !== -1) {
											//  alert("The PO Number is already existing at the selected checkbox!");
											Swal.fire({
												icon: 'warning',
												title: 'Already Existing',
												text: 'The PO Number is already existing at the selected checkbox!',
											})
										} else {
											// alert("Successfully updated!");
											/*  Swal.fire({
                                          icon: 'success',
                                          title: 'Successfully',
                                          text: 'Data Save Successfully',
                                        }).then(() => {
                                          location.reload(true);
                                        }); */
											// console.log(data);
											// location.reload(true); // Move this line outside the success function
										}
									},
									beforeSend: function() {
										$('#btnEnter').attr('disabled', 'disabled');
										$('#btnEnter').val("UPDATING....");
									}
								})
							} //end of else 2
						} //end of else if 2 
					}
				}
			})
		</script>

		<script>
			//for the table 3
			$(document).ready(function() {
				var table3 = $('#mytable3').DataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				});
				$('#etac_date_form3').on('input', function() {
					var now = new Date();
					now.setDate(now.getDate() - 1);
					var selectedDate = new Date($(this).val());
					if (selectedDate < now) {
						$(this).val('');
						//alert("The selected date must be today or in the future!");
						Swal.fire({
							icon: 'warning',
							title: 'NO Past Date',
							text: 'The selected date must be today or in the future!',
						})
					}
				});

				$('#save_po').click(function(event) {
					var buttonId = event.target.id;
					var myCheckboxes = new Array();
					var availabilty = $('#availabilty').val();
					var updateRemarks = $('#updateRemarks_form3').val();
					var etac_date = $('#etac_date_form3').val();
					if (table3.$("input:checked").length > 0) {

						if (table3.$("input:checked").length > 0) {
							table3.$("input:checked").each(function() {
								myCheckboxes.push({
									table: 'table3',
									ppic_id: $(this).closest('tr').children().eq(1).html(),
									po_number: $(this).closest('tr').children().eq(2).html(),
									so_number: $(this).closest('tr').children().eq(3).html(),
									item_num: $(this).closest('tr').children().eq(4).html(),
									etac_code: $(this).closest('tr').children().eq(10).html(), //yun date
									remark_code: $(this).closest('tr').children().eq(11).html(), //yun remark
									updateRemarks: updateRemarks,
									etac_date: etac_date
								});
							});
							console.log(myCheckboxes);
							processData(myCheckboxes, availabilty, table3, buttonId, 'table3');
						}

						$('#etac_date_form3').trigger('input');
					} else {
						//alert("Please select a checkbox for the SO number");
						Swal.fire({
							icon: 'warning',
							title: 'Radio Button is Empty',
							text: 'Please select a checkbox for the SO number!',
						})
					}
				});
				//console.log(myCheckboxes);
				function processData(myCheckboxes, availabilty, dataTable, buttonId, tableName) {
					// function body
					if (myCheckboxes.length <= 0) {
						//alert("Please select a checkbox for the SO number");
						Swal.fire({
							icon: 'warning',
							title: 'Checkbox is Empty',
							text: 'Please select a checkbox for the SO number!',
						})
					} else {
						if (tableName === "table3") { //else 2
							// put here later the po number of validation if its existing
							var po_number = $('#po_number_form3').val();
							var updateRemarks = $('#updateRemarks_form3').val();
							var etac_date = $('#etac_date_form3').val();
							var supplier_form3 = $('#supplier_form3').val();
							if (etac_date == "") {
								//alert("Please input a ETAC Date!");
								Swal.fire({
									icon: 'warning',
									title: 'Date is Empty',
									text: 'Please input a ETAC Date!',
								})
							} else {
								$.ajax({
									type: 'post',
									url: 'process_mer/mer_po.php',
									cache: false,
									data: {
										myCheckboxes: myCheckboxes,
										po_number: po_number,
										availabilty: availabilty,
										stock: "none",
										supplier_form3: supplier_form3
									},
									success: function(data) { //yun main na validation nasa php
										//    alert("Successfully updated!");
										if (data.indexOf("Already Used") !== -1) {

											Swal.fire({
												icon: 'warning',
												title: 'Already Exisitng',
												text: 'There is a matching with the same inputed Po Number to the Item Number',
											})
										} else {
											Swal.fire({
												icon: 'success',
												title: 'Successfully',
												text: 'Data Save Successfully',
											}).then(() => {
												location.reload(true);
											});
											//  console.log(data);
											//    location.reload(true); 
										}
									},
									beforeSend: function() {
										$('#btnEnter').attr('disabled', 'disabled');
										$('#btnEnter').val("UPDATING....");
									}
								})
							} //end of else 2
						} //end of else if 2 
					}
				}
			})
		</script>
		<script type="text/javascript">
			//for table 1
			$('.btn_view').click(function() {
				var so_number = $(this).closest('tr').children().eq(1).html()
				var item_number = $(this).closest('tr').children().eq(2).html()
				var bo_type = $(this).closest('tr').children().eq(7).html()
				//console.log(so_number);
				//console.log(item_number);
				//use GET in PHP AND NOT POST 
				$('#tbl_view').load("process_mer/mer_viewing.php?so_number=" + so_number + '&item_number=' + item_number + '&bo_type=' + bo_type);
			})


			$('.btn_view_tbl2').click(function() {
				var so_number = $(this).closest('tr').children().eq(4).html()
				var item_number = $(this).closest('tr').children().eq(5).html()
				var bo_type = $(this).closest('tr').children().eq(12).html()

				$('#tbl_view').load("process_mer/mer_viewing.php?so_number=" + so_number + '&item_number=' + item_number + '&bo_type=' + bo_type);
			})

			$('.btn_view_tbl4').click(function() {
				var so_number = $(this).closest('tr').children().eq(1).html()
				var item_number = $(this).closest('tr').children().eq(2).html()
				var bo_type = $(this).closest('tr').children().eq(7).html()
				console.log(so_number);
				console.log(item_number);
				console.log(bo_type);
				$('#tbl_view').load("process_mer/mer_viewing.php?so_number=" + so_number + '&item_number=' + item_number + '&bo_type=' + bo_type);
			})

			//this function is to view only the file
			function viewBoc(mer_boc_id, filename) {
				// Construct the URL for the PDF file based on the mer_boc_id and filename (excel will just download)
				var pdfUrl = "mer_file.php?id=" + mer_boc_id + "&filename=" + filename + "&type=pdf";
				// Open the PDF file in a new tab
				window.open(pdfUrl, '_blank');
			}

			function viewBom(mer_bom_id, filename) {
				var pdfUrl = "mer_file.php?id=" + mer_bom_id + "&filename=" + filename + "&type=pdf";
				// Open the PDF file in a new tab
				window.open(pdfUrl, '_blank');
			}

			function viewBoth(bo_id, bo_file) {
				var pdfUrl = "mer_file.php?id=" + bo_id + "&filename=" + bo_file + "&type=pdf";
				// Open the PDF file in a new tab
				window.open(pdfUrl, '_blank');
			}
		</script>


	<?php

} else {
	header("location:../index.php");
}
	?>

	</body>

	</html>