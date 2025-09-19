<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && ($_SESSION['department'] == "mfg" || $_SESSION['department'] == "spro" || $_SESSION['department'] == "gpro")) {
	include('include/functions.php');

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
		<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
		<!--downloaded package ni swal alerts -->
		<link rel="stylesheet" href="../sweetalert2/sweetalert2.min.css">
		<script src="../sweetalert2/sweetalert2.all.min.js"></script>



		<!--for autocomplete jquery + ui -->
		<link rel="stylesheet" href="https://code.jquery.com/ui/1.14.0/themes/base/jquery-ui.css">
		<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
		<script src="https://code.jquery.com/ui/1.14.0/jquery-ui.js"></script>

		<!---AG GRID --->
	<!-- <script src="https://unpkg.com/ag-grid-community/dist/ag-grid-community.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/ag-grid-community/dist/ag-grid-community.min.js"></script> -->
		<script src="../ag-grid/package/dist/ag-grid-community.js"></script>
		<script src="../ag-grid/package/dist/ag-grid-community.min.js"></script>
		<script src="../ag-grid/package/dist/ag-grid-community.min.noStyle.js"></script>
		<script src="../ag-grid/package/dist/ag-grid-community.noStyle.js"></script>
		<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/ag-grid/32.2.2/ag-grid-community.js" ></script>-->
		<!--this is for the tabulator-->
		<!--		<script src="https://cdn.jsdelivr.net/npm/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script>
		<link href="https://cdn.jsdelivr.net/npm/tabulator-tables@4.9.3/dist/css/bulma/tabulator_bulma.min.css" rel="stylesheet">
-->
		<!---->
		<style type="text/css">
			#table-form {
				height: 400px;
				width: 100%;
			}

			/** AG GRID FOR THE PART OF AUTOCOMPLETE **/
			.ag-input {
				width: 100%;
				height: 130% !important;
				/* not exactly sure here */
			}

			/* THIS CHECKER IF NOT OPACITY WILL SHOW 2 CHECKBOX BECAUSE OF ANOTHER CSS */
			.checker {
				opacity: 0;
			}

			.ag-range-selection-border-style {
				background: green !important;
			}

			#partial-radio,
			#selected-so {
				margin: 1%;
			}

			#material_list_modal,
			#fpft_list_modal {
				width: 1150px;
				margin-left: -450px;
				font-size: 14px;
			}
		</style>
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

		?>
		<!--sidebar-menu-->

		<!--main-container-part-->
		<!--main-container-part-->
		<div id="content">
			<!--breadcrumbs-->
			<div id="content-header">
				<?php include("include/home.php") ?>
			</div>

			<div class="container-fluid">
				<!-- <h5>Name here</h5> -->
				<div class="row-fluid">
					<div class="span5">
						<div class="widget-box">
							<div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
								<!--<h5>Insert Data table</h5>-->
								<ul class="nav nav-tabs">
									<li class="active"><a id="#insert-link" data-toggle="tab" href="#tab1">FPFT FORM</a>
									</li>
									<!-- onclick="location.hash='#tab1'"> -->
									<!-- <li><a data-toggle="tab" href="#tab2" >UPDATE</a></li>onclick="location.hash='#tab2'" TO RWMOVW-->
								</ul>
							</div>
							<div class="widget-content">
								<div id="tab1" class="tab-pane active">
									<div id="form-tab1" style="height: 495px;">
										<form action="" method="post" class="form-horizontal">
											<div class="control-group">
												<label class="control-label">SELECT SO NUMBER :</label>
												<div class="controls">
													<select name="so_number" id="so_number" class="span10" tabindex="1"
														onchange="filterPartialTable(); document.getElementById('tbl_update').disabled = true;">
														<option value="">----------------------------------</option>
														<?php
														// Modified SQL query to include join with item_boc_header
														$sql_getSo = "SELECT DISTINCT i.so_number 
																			FROM item i
																			LEFT JOIN so_number s ON i.so_number = s.so_number
																			LEFT JOIN item_boc_header ibh ON i.so_number = ibh.so_number
																			WHERE s.`status` IN ('pending')
																			GROUP BY i.so_number";

														$result = mysqli_query($con, $sql_getSo);
														if (mysqli_num_rows($result) > 0) {
															while ($row = mysqli_fetch_assoc($result)) {
																$_SESSION['so_num'] = $row['so_number'];
																echo "<option value='{$_SESSION['so_num']}'>" . $row['so_number'] . "</option>";
															}
														}
														?>
													</select><span style="color: red; font-size: 25px;">*</span>
												</div>
											</div>
											<div class="control-group">
												<label class="control-label">PROJECT NAME</label>
												<div class="controls">
													<span class="add-on bg_lg"></span><input type="text" id="project_name"
														class="span10" name="project_name" readonly />
												</div>
											</div>
											<div class="control-group">
												<label class="control-label">CUSTOMER NAME</label>
												<div class="controls">
													<span class="add-on bg_lg"></span><input type="text" id="cust_name"
														class="span10" name="cust_name" readonly />
												</div>
											</div>

											<div class="control-group">
												<label class="control-label">SELECT ITEM NUMBER :</label>
												<div class="controls">
													<select name="item_number" id="item_number" class="span10" tabindex="2"
														multiple>
													</select> <span style="color: red; font-size: 25px;">*</span>
												</div>
											</div>

											<div class="control-group">
												<label class="control-label">FPFT CONTROL NUMBER: </label>
												<div class="controls">
													<?php
													$sql_getLastFpft = "SELECT fpft_number FROM fpft_header ORDER BY id DESC LIMIT 1";
													$result_getLastFpft = mysqli_query($con, $sql_getLastFpft);
													if (mysqli_num_rows($result_getLastFpft) > 0) {
														$row = mysqli_fetch_assoc($result_getLastFpft);
														$last_fpft = intval($row['fpft_number']);
														$control_num = str_pad($last_fpft + 1, 5, '0', STR_PAD_LEFT);
													} else {
														$control_num = '00001';
													}
													?>
													<input type="text" name="control_num" id="control_num" class="span10"
														value="<?php echo $control_num; ?>" readonly>
													<span style="color: red; font-size: 25px;">*</span>
												</div>
											</div>

											<div class="control-group" style="display: none;">
												<label class="control-label">ENCLOSURE :</label>
												<div class="controls">
													<input type="text" name="encl" id="encl" class="span10">
												</div>
											</div>

											<div class="control-group">
												<label class="control-label">GENERAL REMARKS :</label>
												<div class="controls">
													<textarea type="text" name="gen_remarks" id="gen_remarks" tabindex="3"
														class="span10" maxlength="1000"
														oninput="this.value = this.value.substring(0, 1000);"></textarea>

													<div id="char_count" style="color: red; font-size: 12px"></div>
												</div>
											</div>

											<div class="control-group" style="display: none;">
												<label class="control-label" id="partial_qty_label">ENCLOSURE QUANTITY:
												</label>
												<div class="controls">
													<input type="text" name="partial_qty" id="partial_qty"
														class="span10"></input>
												</div>
											</div>

											<div style="margin-top: 6rem;" class="form-actions">
												<button type="button" tabindex="4" id="get-components" name="get-components"
													class="btn btn-success btn-sub-1">Retrieve Data</button>
												<!-- <button type="button" id="clear-components" tabindex="5"
													name="clear-components" class="btn btn-grey btn-sub-1">Clear</button> -->
											</div>
											<p id="errorlogs"></p>
										</form>
									</div>
								</div>

								<div id="tab2" class="tab-pane">
									<div id="form-tab2" class="form-container" style="display: none; height: 495px;">
										<form action="" method="post" class="form-horizontal">
											<div class="control-group">
												<label class="control-label">UPDATE SO NUMBER :</label>
												<div class="controls">
													<select name="so_number_update" id="so_number_update" class="span10"
														onchange="filterUpdateTable()">
														<option value="">----------------------------------</option>
														<?php
														// Your SQL query for retrieving SO Numbers
														$sql_getSo = "SELECT i.so_number FROM item i
																	LEFT JOIN so_number s ON i.so_number = s.so_number
																	WHERE s.`status` IN ('pending') AND i.`status` IN ('pending')
																	GROUP BY i.so_number";
														$result = mysqli_query($con, $sql_getSo);
														if (mysqli_num_rows($result) > 0) {
															while ($row = mysqli_fetch_assoc($result)) {
																$_SESSION['so_num'] = $row['so_number'];
																echo "<option value='{$_SESSION['so_num']}'>" . $row['so_number'] . "</option>";
															}
														}
														?>
													</select><span style="color: red; font-size: 25px;">*</span>
												</div>
											</div>
											<div class="control-group">
												<label class="control-label">PROJECT NAME</label>
												<div class="controls">
													<span class="add-on bg_lg"></span><input type="text"
														id="project_name_update" class="span10" name="project_name"
														readonly />
												</div>
											</div>
											<div class="control-group">
												<label class="control-label">CUSTOMER NAME</label>
												<div class="controls">
													<span class="add-on bg_lg"></span><input type="text"
														id="cust_name_update" class="span10" name="cust_name" readonly />
												</div>
											</div>
											<div class="control-group">
												<label class="control-label">SELECT ITEM NUMBER :</label>
												<div class="controls">
													<span class="add-on bg_lg"></span><input type="text"
														id="item_number_update" class="span10" name="item_number_update"
														readonly /> <span style="color: red; font-size: 25px;">*</span>
												</div>
											</div>

											<div class="control-group">
												<label class="control-label">FPFT CONTROL NUMBER :</label>
												<div class="controls">
													<input type="text" name="control_num" id="control_num_update"
														class="span10" readOnly><span
														style="color: red; font-size: 25px;">*</span>
												</div>
											</div>

											<div class="control-group" style="display: none;">
												<label class="control-label">ENCLOSURE :</label>
												<div class="controls">
													<input type="text" name="encl" id="encl_update" class="span10">
												</div>
											</div>

											<div class="control-group">
												<label class="control-label">GENERAL REMARKS :</label>
												<div class="controls">
													<textarea type="text" name="gen_remarks" id="gen_remarks_update"
														class="span10" maxlength="1000"
														oninput="this.value = this.value.substring(0, 1000);"></textarea>
												</div>
											</div>
											<div class="control-group" style="display: none;">
												<label class="control-label" id="qty_label">ENCLOSURE QUANTITY: </label>
												<div class="controls">
													<input type="text" name="partial_qty_update" id="partial_qty_update"
														class="span10">
												</div>
											</div>

											<div style="margin-top: 4rem;" class="form-actions">
												<button type="button" id="retrieve_update" name="retrieve_update"
													class="btn btn-success">Retrieve Data</button>
											</div>
										</form>
									</div>
								</div>
								<!--wigdet content -->
							</div>

						</div>
					</div>

					<div class="span7">
						<div class="widget-box">
							<div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
								<h5>Control Table</h5>
							</div>
							<div class="widget-content">
								<!-- DO NOT REMOVE THIS BUTTON IT MAY BE NEEDED LATER -->
								<button id="add-row-btn" class="btn btn-primary" disabled><i class="icon icon-plus"></i> Add
									Row</button>
								<button id="delete-row-btn" class="btn btn-danger" disabled><i class="icon icon-trash"></i>
									Delete
									Row</button>
								<button id="undo-deleted" class="btn btn-warning" disabled><i class="icon icon-undo"></i>
									Undo Deleted</button>
								<button id="tbl_save" tabindex="8" class="btn btn-success"><i class="icon icon-save"></i>
									Save
									Table</button>
								<button id="tbl_update" class="btn btn-success" style="display: none;" disabled><i
										class="icon icon-edit"></i>
									Update Table</button>
								<button id="add-new-row" class="btn" style="display: none;"><i class="icon icon-trash"></i>
									Add Row</button>
								<button id="delete-row" class="btn" style="display: none;"><i class="icon icon-trash"></i>
									Delete Row</button>
							</div>
						</div>
					</div>

					<div class="span7">
						<div style="font-size: 12px; font-weight: bold; display: flex; gap: 50px;">
							<label class="control-label">
								<input type="radio" id="enclosure_only" name="enclosure" value="1">
								Enclosure Only
							</label>
							<label class="control-label">
								<input type="radio" id="elements_only" name="enclosure" value="2">
								Elements Only
							</label>
							<label class="control-label">
								<input type="radio" id="both" name="enclosure" value="3">
								Enclosure with Elements
							</label>
							<label class="control-label" style="font-weight: bold;">(Filter according to type)</label>
						</div>
					</div>

					<div class="span7">
						<div class="widget-box" style="height: 410px; margin-top: 6px;">
							<div class="widget-title">
								<ul class="nav nav-tabs">
									<li class="active">
										<a data-toggle="tab" href="#partial-tab">FPFT TABLE</a>
									</li>
									<?php
									// Query to count items with "returned" status
									$count_query = "SELECT COUNT(*) as returned_count 
									FROM fpft_header AS iph 
									LEFT JOIN user AS u ON iph.prepared_by = u.user_id
									WHERE qa_status IN ('returned', 'from tsd')
									AND u.department = '{$_SESSION['department']}'";

									$count_result = mysqli_query($con, $count_query);
									$count_row = mysqli_fetch_assoc($count_result);
									$returned_count = $count_row['returned_count'];

									// Display the tab with counter
									?>
									<li>
										<a data-toggle="tab" href="#update-tab" onclick="location.hash='#update-tab'">UPDATE
											FPFT
											<?php if ($returned_count > 0): ?>
												<span style="color: red">(<?php echo $returned_count; ?>)</span>
											<?php endif; ?>
										</a>
									</li>
									<li>
										<a data-toggle="tab" href="#total-tab" onclick="location.hash='#update-tab'">TOTAL
											FPFT</a>
									</li>
									<li>
										<a data-toggle="tab" href="#received-tab" onclick="location.hash='#update-tab'">QA
											RECEIVED</a>
									</li>
								</ul>
							</div>


							<div class="widget-content" style="height: 300px; overflow-y: scroll;">
								<div class="tab-content">
									<!-- Search Box -->
									<div style="display: flex; justify-content: space-between; align-items: center;">
										<div class="form-outline" data-mdb-input-init>
											<input type="search" id="form1" class="form-control" placeholder="SEARCH... "
												aria-label="Search" oninput="searchControlNumber(this.value)" />
										</div>
										<div style="display: flex; gap: 10px; align-items: center;">
											<label class="control-label" style="color: red; display: none;"
												id="returned-button">
												<input type="radio" id="returned" name="type" value="4"
													onchange="document.getElementById('fromtsd').checked=false">
												Returned
											</label>
											<label class="control-label" style="color: green; display: none;"
												id="fromtsd-button">
												<input type="radio" id="fromtsd" name="type" value="5"
													onchange="document.getElementById('returned').checked=false">
												From TSD
											</label>
										</div>
									</div>
									<div class="tab-pane active" id="partial-tab">
										<table id="control-table" class="table table-bordered">
											<thead>
												<tr>
													<th style="display: none;">Check</th>
													<th style="width: 70px;">Job Number</th>
													<th style="display: none;">Item Number</th>
													<th>Control Number</th>
													<th>Overall Quantity</th>
													<th>FPFT Quantity Created</th>
													<th>Type</th>
													<th>Prepared By</th>
													<th>Date Prepared</th>
													<th style="display: none;">QA Status</th>
													<th style="background-color: grey; color: white;">FPFT LIST</th>
													<th style="display: none;">IPH ID</th>
													<th style="background-color: grey; color: white;">Material List</th>
													<th style="display: none;">SO number</th>
												</tr>
											</thead>
											<tbody>
												<?php
												// Get the department from the session
												$user_department = $_SESSION['department']; // Assuming department is stored in session
											
												// Query for table data filtered by user's department
												$query = "
														SELECT so.so_number, item.item_number, 
														CASE 
															WHEN u.department = 'spro' THEN CONCAT('S-', iph.fpft_number)
															WHEN u.department = 'gpro' THEN CONCAT('G-', iph.fpft_number)
														END as fpft_number,
														iph.qty_completed, item.qty,
														u.user_id, u.fullname, iph.date_prepared, iph.id, iph.qa_status,
														CASE iph.isEnclOnly
															WHEN 0 THEN 'Enclosure Only'
															WHEN 1 THEN 'Elements Only'
															WHEN 2 THEN 'Enclosure with Elements' 
														END as enclosure_type
													FROM so_number AS so
													LEFT JOIN item ON so.so_number = item.so_number	
													LEFT JOIN fpft_header AS iph ON item.item_id = iph.item_id
													LEFT JOIN user AS u ON iph.prepared_by = u.user_id
													WHERE is_fpft_created = 'yes' AND qa_status IN ('pending', 'returned', 'from tsd')
														AND u.department = '$user_department' 
													ORDER BY iph.id DESC;
													";

												$result = mysqli_query($con, $query);

												if (mysqli_num_rows($result) > 0) {
													while ($row = mysqli_fetch_assoc($result)) {
														$so_number = $row['so_number'];
														$item_number = $row['item_number'];
														$control_number = $row['fpft_number']; // This already has the S- or G- prefix based on department
														$qty_completed = $row['qty_completed'];
														$qty = $row['qty'];
														$prepared_by = $row['fullname'];
														$date_prepared = $row['date_prepared'];
														$iph_id = $row['id'];
														$qa_status = $row['qa_status'];
														$enclosure_type = $row['enclosure_type'];

														echo "<tr class='data-row' data-so-number='{$so_number}'>";
														echo "<td style='text-align: center; display: none;'><input type='radio' id='partial-radio' class='check-item' name='selected-so' 
																data-so='{$row['so_number']}' data-item='{$row['item_number']}' data-control='{$control_number}' data-qty='{$qty}' data-completed='{$qty_completed}' style='zoom: 1;' 
																onchange=\"populateInsert(); document.getElementById('tbl_update').disabled = true; document.getElementById('get-components').disabled = true;
																document.getElementById('so_number').disabled = true; document.getElementById('item_number').disabled = true; document.getElementById('clear-components').disabled = true;\" /></td>";
														echo "<td>{$so_number}-{$item_number}</td>";
														echo "<td style='display:none;'>{$item_number}</td>";
														echo "<td>{$control_number}</td>";
														echo "<td style='color:green;'>{$qty}</td>";
														echo "<td style='color:orange;'>{$qty_completed}</td>";
														echo "<td>{$enclosure_type}</td>";
														echo "<td>{$prepared_by}</td>";
														echo "<td>" . date('m/d/Y', strtotime($date_prepared)) . "</td>";
														echo "<td style='display:none;'>{$qa_status}</td>";
														echo "<td style='text-align: center;'><a href='javascript:void(0)' class='fpft-list' style='color:green;' data-so='{$so_number}' data-item='{$item_number}'>VIEW</a></td>";
														echo "<td style='display:none;' id='partial_id'>{$iph_id}</td>";
														echo "<td style='text-align: center;'><a href='javascript:void(0)' class='material-list' style='color:green;' data-so='{$so_number}' data-item='{$item_number}'>VIEW</a></td>";
														echo "<td style='display:none;'>{$so_number}</td>";
														echo "</tr>";
													}
												} else {
													echo "<tr><td colspan='10'>No records found</td></tr>";
												}
												?>
											</tbody>
										</table>
										<div style="position: absolute; bottom: 8px; right: 10px;">
											<!-- <button id="add-qty-btn" class="btn btn-success"><i class="icon icon-plus"></i>
												Add Quantity</button> -->
										</div>
									</div>

									<div class="tab-pane" id="update-tab">
										<table id="update-table" class="table table-bordered" style="display: none;">
											<thead>
												<tr>
													<th>Check</th>
													<th>Job Number</th>
													<th style="display: none;">Item Number</th>
													<th>Control Number</th>
													<th>Project Name</th>
													<th>Customer Name</th>
													<th>Overall Qty</th>
													<th>FPFT Quantity Completed</th>
													<th style="display: none;">IPH ID</th>
													<th>Prepared By</th>
													<th>Date Prepared</th>
													<th>Type</th>
													<th>QA Status</th>
												</tr>
											</thead>
											<tbody>
												<?php

												$user_department = $_SESSION['department'];
												// Your query to fetch table data
												$query = "
														SELECT 
															so.so_number, 
															so.prject_name,
															so.cust_name,
															item.item_number, 
															CASE u.department
																	WHEN 'spro' THEN CONCAT('S-', iph.fpft_number)
																	WHEN 'gpro' THEN CONCAT('G-', iph.fpft_number)
																	ELSE iph.fpft_number
																END as fpft_number, 
															iph.qty_completed,
															item.qty,
															iph.qty_completed,
															iph.id,
															u.fullname,
															iph.date_prepared,
															CASE iph.isEnclOnly
																	WHEN 0 THEN 'Enclosure Only'
																	WHEN 1 THEN 'Elements Only'
																	WHEN 2 THEN 'Enclosure with Elements'
																END as enclosure_type,
															iph.qa_status
														FROM 
															so_number AS so
														LEFT JOIN 
															item ON so.so_number = item.so_number
														LEFT JOIN 
															fpft_header AS iph ON item.item_id = iph.item_id
														LEFT JOIN 
															user AS u ON iph.prepared_by = u.user_id
														WHERE is_fpft_created = 'yes' AND qa_status IN ('pending', 'returned', 'from tsd')
														AND u.department = '$user_department'
														ORDER BY iph.id DESC;";
												$result = mysqli_query($con, $query);
												//CAST(item.item_number AS UNSIGNED) ASC, iph.fpft_number ASC, so.so_number ASC, 
												if (mysqli_num_rows($result) > 0) {
													while ($row = mysqli_fetch_assoc($result)) {
														echo "<tr class='data-row' data-so-number='{$row['so_number']}'>";
														echo "<td style='text-align: center;'><input type='radio' class='check-item' 
																id='selected-so' name='selected-so' data-so='{$row['so_number']}' 
																data-item='{$row['item_number']}' style='zoom: 1;' onchange=\"populateUpdate(); populateQty();
																document.getElementById('tbl_save').disabled = true;\" /></td>";
														echo "<td>{$row['so_number']}-{$row['item_number']}</td>";
														echo "<td style='display:none;'>{$row['item_number']}</td>";
														echo "<td>{$row['fpft_number']}</td>";
														echo "<td>{$row['prject_name']}</td>";
														echo "<td>{$row['cust_name']}</td>";
														echo "<td style='color:green;'>{$row['qty']}</td>";
														echo "<td style='color:orange;'>{$row['qty_completed']}</td>";
														echo "<td id='id_update' style='display:none;'>{$row['id']}</td>";
														echo "<td>{$row['fullname']}</td>";
														echo "<td>" . date('m/d/Y', strtotime($row['date_prepared'])) . "</td>";
														echo "<td>{$row['enclosure_type']}</td>";
														echo "<td style=\"color: " . ($row['qa_status'] == 'returned' ? 'red' : ($row['qa_status'] == 'from tsd' ? 'green' : 'grey')) . "; font-weight: " . ($row['qa_status'] == 'returned' || $row['qa_status'] == 'from tsd' ? 'bold' : 'normal') . ";\">" . $row['qa_status'] . "</td>";
														echo "</tr>";
													}
												} else {
													echo "<tr><td colspan='10'>No records found</td></tr>";
												}
												?>
											</tbody>
										</table>
									</div>

									<div class="tab-pane" id="received-tab">
										<table id="received-table" class="table table-bordered" style="display: none;">
											<thead>
												<tr>
													<th>Job Number</th>
													<th style="display:none;">Item Number</th>
													<th>Control Number</th>
													<th>Project Name</th>
													<th>Customer Name</th>
													<th>Overall Quantity</th>
													<th>FPFT Created</th>
													<th>Type</th>
													<th>Prepared By</th>
													<th>FPFT Date Created</th>
													<th>Date Received by QA</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$user_department = $_SESSION['department'];
												// Query for table data
												$query = "
															SELECT 
																so.so_number, item.item_number, 
																	CASE u.department
																	WHEN 'spro' THEN CONCAT('S-', iph.fpft_number)
																	WHEN 'gpro' THEN CONCAT('G-', iph.fpft_number)
																	ELSE iph.fpft_number
																END as fpft_number, iph.qty_completed, item.qty, 
																u.user_id AS prepared_by_id, u.fullname AS prepared_by, 
																iph.date_prepared, iph.id AS iph_id, fpft.fpft_actual, fpft.pic AS tested_by_id, 
																tester.fullname AS tested_by, fpft.fpft_id AS fpft_id, so.prject_name, so.cust_name, fpft.fpft_remaining,
																qh.date_received, 
																CASE WHEN iph.isEnclOnly = '0' THEN 'Enclosure Only'
																WHEN iph.isEnclOnly = '1' THEN 'Elements Only'
																ELSE 'Enclosure with Elements' END AS type
															FROM 
																so_number AS so
															LEFT JOIN 
																item ON so.so_number = item.so_number
															LEFT JOIN 
																fpft_header AS iph ON item.item_id = iph.item_id
															LEFT JOIN 
																fpft ON iph.fpft_number = fpft.ctrl_num
															LEFT JOIN 
																user AS u ON iph.prepared_by = u.user_id
															LEFT JOIN 
																user AS tester ON fpft.pic = tester.user_id
															LEFT JOIN
																qa_header AS qh ON iph.id = qh.fpft_id
															LEFT JOIN
																qa_body AS qb ON qh.id = qb.qa_header_id
															WHERE 
																is_fpft_created = 'yes' AND qa_status IN ('for checking', 'for testing')
																AND u.department = '$user_department'
															ORDER BY 
																item.item_number ASC, fpft.ctrl_num ASC, so.`so_number` ASC;
														";

												$result = mysqli_query($con, $query);

												if (mysqli_num_rows($result) > 0) {
													while ($row = mysqli_fetch_assoc($result)) {
														$so_number = $row['so_number'];
														$item_number = $row['item_number'];
														$control_number = $row['fpft_number'];
														$qty_completed = $row['qty_completed'];
														$qty = $row['qty'];
														$prepared_by = $row['prepared_by'];
														$date_prepared = $row['date_prepared'];
														$iph_id = $row['iph_id'];
														$fpft_actual = $row['fpft_actual'];
														$tested_by = $row['tested_by']; // Fullname of the user from fpft.pic
														$fpft_id = $row['fpft_id'];
														$project_name = $row['prject_name'];
														$cust_name = $row['cust_name'];
														$fpft_remaining = $row['fpft_remaining'];
														$date_received = $row['date_received'];
														$type = $row['type'];

														echo "<tr class='data-row' data-so-number='{$so_number}'>";
														echo "<td style='text-align: center;'>{$so_number}-{$item_number}</td>";
														echo "<td style='display:none;'>{$item_number}</td>";
														echo "<td style='text-align: center;'>{$control_number}</td>";
														echo "<td style='text-align: center;'>{$project_name}</td>";
														echo "<td style='text-align: center;'>{$cust_name}</td>";
														echo "<td style='color:green; text-align: center;'>{$qty}</td>";
														echo "<td style='color:orange;  text-align:center;'>{$qty_completed}</td>";
														echo "<td>{$type}</td>";
														echo "<td>{$prepared_by}</td>";
														echo "<td>" . date('m/d/Y', strtotime($date_prepared)) . "</td>";
														echo "<td>" . ($date_received ? date('m/d/Y', strtotime($date_received)) : '') . "</td>";
														echo "</tr>";
													}
												} else {
													echo "<tr><td colspan='10'>No records found</td></tr>";
												}
												?>
											</tbody>
										</table>
									</div>

									<div class="tab-pane" id="total-tab">
										<table id="total-table" class="table table-bordered">
											<thead>
												<tr>
													<th>Job Number</th>
													<th style="display: none;">Item Number</th>
													<th>Control Numbers</th>
													<th>No. of FPFT Created</th>
													<th>Overall Quantity</th>
													<th>Total Manufactured</th>
													<th style="background-color:rgb(255, 104, 104); color: white;">Remaining
														to be Manufactured</th>
													<th>Total Enclosure</th>
													<th style="background-color:rgb(255, 104, 104); color: white;">Remaining
														Enclosure</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$user_department = $_SESSION['department'];
												// Query for table data
												$query = "
														    SELECT 
                                                            so.so_number, 
                                                            item.item_number, 
                                                            GROUP_CONCAT(iph.fpft_number ORDER BY iph.fpft_number ASC SEPARATOR ', ') AS fpft_numbers,
                                                            SUM(CASE WHEN iph.isEnclOnly != 0 THEN iph.qty_completed ELSE 0 END) AS qty_completed, 
                                                            item.qty, 
                                                            u.user_id, 
                                                            u.fullname, 
                                                            iph.date_prepared, 
                                                            COUNT(iph.id) AS total_fpft, 
                                                            iph.qa_status,
                                                            (SELECT SUM(
                                                                CASE 
                                                                    WHEN iph_inner.qty_completed > 0 
                                                                    THEN iph_inner.qty_completed * 
                                                                        (SELECT COUNT(*) 
                                                                        FROM fpft_header 
                                                                        WHERE item_id = iph_inner.item_id 
                                                                        AND id = iph_inner.id 
                                                                        AND enc_type IS NOT NULL 
                                                                        AND enc_type != '')
                                                                    ELSE 
                                                                        (SELECT COUNT(*) 
                                                                        FROM fpft_header 
                                                                        WHERE item_id = iph_inner.item_id 
                                                                        AND id = iph_inner.id 
                                                                        AND enc_type IS NOT NULL 
                                                                        AND enc_type != '')
                                                                END)
                                                            FROM fpft_header iph_inner 
                                                            WHERE iph_inner.item_id = item.item_id 
                                                            AND iph_inner.enc_type IS NOT NULL 
                                                            AND iph_inner.enc_type != '') AS total_encl
                                                        FROM so_number AS so
                                                        LEFT JOIN item ON so.so_number = item.so_number    
                                                        LEFT JOIN fpft_header AS iph ON item.item_id = iph.item_id
                                                        LEFT JOIN USER AS u ON iph.prepared_by = u.user_id
                                                        WHERE item.is_fpft_created = 'yes'
                                                        AND u.department = '{$user_department}'
                                                        GROUP BY so.so_number, item.item_number
                                                        ORDER BY CAST(item.item_number AS UNSIGNED) ASC;";
												$result = mysqli_query($con, $query);

												if (mysqli_num_rows($result) > 0) {
													// Output data rows
													while ($row = mysqli_fetch_assoc($result)) {
														$so_number = $row['so_number'];
														$item_number = $row['item_number'];
														$control_numbers = $row['fpft_numbers'];
														$qty_completed = $row['qty_completed'];
														$qty = $row['qty'];
														$prepared_by = $row['fullname'];
														$date_prepared = $row['date_prepared'];
														$qa_status = $row['qa_status'];
														$total_fpft = $row['total_fpft'];
														$remaining = $qty - $qty_completed;
														$total_encl = $row['total_encl'];
														$rem_encl = $qty - $total_encl;

														echo "<tr class='data-row' data-so-number='{$so_number}'>";
														echo "<td>{$so_number}-{$item_number}</td>";  // Combining so_number and item_number
														echo "<td style='display:none;'>{$item_number}</td>";
														echo "<td>{$control_numbers}</td>";
														echo "<td>{$total_fpft}</td>"; // Display qty_completed in orange
														echo "<td>{$qty}</td>"; // Display qty in green
														echo "<td>{$qty_completed}</td>"; // Display qty_completed in blue
														echo "<td style='color:" . ($remaining > 0 ? "red" : "grey") . ";'>{$remaining}</td>";
														echo "<td>{$total_encl}</td>";
														echo "<td style='color:" . ($rem_encl > 0 ? "red" : "grey") . ";'>{$rem_encl}</td>";
														echo "</tr>";
													}
												} else {
													echo "<tr><td colspan='10'>No records found</td></tr>";
												}
												?>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- MATERIAL LIST -->
					<div id="material_list_modal" class="modal fade" tabindex="-1" role="dialog">
						<div class="modal-dialog" role="document">
							<div class="modal-content">
								<button type="button" class="close" style="font-size: 30px;"
									data-dismiss="modal">&times;</button>
								<div class="modal-header">
									<h5 style="font-size: 16px;" class="modal-title">MATERIAL LIST</h5>
								</div>
								<div class="modal-body">
									<table class="table">
										<h6 style="font-size: 14px; margin-top: 0px;" class="modal-title">
											SO: <span id="so_number_modal">0</span>
											&nbsp; &nbsp; &nbsp;
											Item No: <span id="item_number_modal">0</span>
											&nbsp; &nbsp; &nbsp;
											Overall Quantity: <span id="quantity_modal">0</span>
											&nbsp; &nbsp; &nbsp;
											Sets Completed: <span id="quantity_completed_modal">0</span>
											&nbsp; &nbsp; &nbsp;
											Remaining Quantity: <span id="remaining_modal">0</span>
											&nbsp; &nbsp; &nbsp;
											Enclosure Created: <span id="encl_created">0</span>
											&nbsp; &nbsp; &nbsp;
											Remaining Enclosure: <span id="rem_encl">0</span>
										</h6>
										<thead>
											<tr>
												<th>Category</th>
												<th>Description</th>
												<th>QTY Requirements</th>
												<th>Total Requirements</th>
												<th>Requirements Completed</th>
												<th>Remaining</th>
												<th style="display:none">IPB ID</th>
												<th>Excel File</th>
											</tr>
										</thead>
										<tbody id="componentsTableBody"></tbody>
									</table>
								</div>
							</div>
						</div>
					</div>

					<!-- FPFT LIST MODAL -->
					<div id="fpft_list_modal" class="modal fade" tabindex="-1" role="dialog">
						<div class="modal-dialog" role="document">
							<div class="modal-content">
								<button type="button" class="close" style="font-size: 30px;" data-dismiss="modal"
									onclick="location.reload()">&times;</button>
								<div class="modal-header">
									<h5 class="modal-title">FPFT LIST</h5>
								</div>
								<div class="modal-body">
									<table class="table">
										<thead>
											<tr>
												<th style="display:none">Select</th>
												<th style="width: 100px;">Job Number</th>
												<th style="display:none">Item Number</th>
												<th>Control Number</th>
												<th>Overall Quantity</th>
												<th>FPFT Quantity Created</th>
												<th>Enclosure Type</th>
												<th>Prepared By</th>
												<th>Date Prepared</th>
												<th>QA Status</th>
												<th>FPFT File</th>
												<th>Action</th> <!-- New column for delete -->
											</tr>
										</thead>
										<tbody id="fpftTableBody"></tbody>
									</table>
								</div>
							</div>
						</div>
					</div>

					<!-- FIRST SCRIPT -->
					<script>
						$(document).ready(function () {
							// Add click event listeners to the radio buttons
							$('#enclosure_only, #elements_only, #both, #returned').on('change', function () {
								var filterValue = $(this).val();

								// Convert radio button value to isEnclOnly value for filtering
								var isEnclOnlyValue;
								var isReturned = false;

								if (filterValue == "1") { // Enclosure Only
									isEnclOnlyValue = 0;
								} else if (filterValue == "2") { // Elements Only
									isEnclOnlyValue = 1;
								} else if (filterValue == "3") { // Both
									isEnclOnlyValue = 2;
								} else if (filterValue == "4") { // Returned
									isReturned = true;
								}

								// Apply the filter to all tables
								filterTables(isEnclOnlyValue, isReturned);
							});

							function filterTables(isEnclOnlyValue, isReturned) {
								// Define the tables to filter
								var tables = [
									"#control-table",
									"#update-table",
									"#received-table",
								];

								$.each(tables, function (index, tableId) {
									// For each table, filter rows based on enclosure type value or returned status
									$(tableId + " tbody tr").each(function () {
										var row = $(this);
										var shouldShow = false;

										if (isReturned) {
											// Only apply returned filter to update-table
											if (tableId === "#update-table") {
												var qaStatusText = row.find("td:eq(12)").text().trim(); // QA Status column
												shouldShow = (qaStatusText === "returned");
											} else {
												// For other tables when Returned is selected, hide all rows
												shouldShow = false;
											}
										} else {
											// The position varies based on the table
											var enclosureTypeText;

											if (tableId === "#control-table") {
												enclosureTypeText = row.find("td:eq(6)").text(); // 7th column (0-based index)
											} else if (tableId === "#update-table") {
												enclosureTypeText = row.find("td:eq(11)").text(); // 12th column
											} else if (tableId === "#received-table") {
												// This is a placeholder - you'll need to implement actual AJAX call
												var iphId = row.find("td:eq(13)").text(); // Hidden IPH ID
												fetchEnclosureType(iphId, row);
												return; // Skip further processing for this row
											}

											// Check if enclosure type matches the filter
											if (isEnclOnlyValue === 0 && enclosureTypeText === "Enclosure Only") {
												shouldShow = true;
											} else if (isEnclOnlyValue === 1 && enclosureTypeText === "Elements Only") {
												shouldShow = true;
											} else if (isEnclOnlyValue === 2 && enclosureTypeText === "Enclosure with Elements") {
												shouldShow = true;
											}
										}

										// Show or hide the row
										if (shouldShow) {
											row.show();
										} else {
											row.hide();
										}
									});
								});
							}

							function fetchEnclosureType(iphId, row) {
								// Use AJAX to fetch the enclosure type based on the IPH ID
								$.ajax({
									url: 'process_fhm/get_enclosure_type.php', // You'll need to create this PHP file
									type: 'POST',
									data: { iph_id: iphId },
									success: function (response) {
										var enclosureType = JSON.parse(response).enclosure_type;

										// Store the enclosure type in a data attribute for future reference
										row.attr('data-enclosure-type', enclosureType);

										// Check if it matches the current filter
										var currentFilter = $('input[name="enclosure"]:checked').val();
										var isEnclOnlyValue;

										if (currentFilter == "1") { // Enclosure Only
											isEnclOnlyValue = 0;
										} else if (currentFilter == "2") { // Elements Only
											isEnclOnlyValue = 1;
										} else if (currentFilter == "3") { // Both
											isEnclOnlyValue = 2;
										}

										var shouldShow = false;
										if (isEnclOnlyValue === 0 && enclosureType === "Enclosure Only") {
											shouldShow = true;
										} else if (isEnclOnlyValue === 1 && enclosureType === "Elements Only") {
											shouldShow = true;
										} else if (isEnclOnlyValue === 2 && enclosureType === "Enclosure with Elements") {
											shouldShow = true;
										}

										// Show or hide the row
										if (shouldShow) {
											row.show();
										} else {
											row.hide();
										}
									},
									error: function () {
										console.error('Error fetching enclosure type for IPH ID: ' + iphId);
									}
								});
							}
						});

						function filterUpdateTable() {
							var selectedSoNumber = document.getElementById("so_number_update").value;
							var table = document.getElementById("update-table");
							var rows = table.querySelectorAll("tbody .data-row");

							// Show the table if an SO number is selected
							if (selectedSoNumber !== "") {
								table.style.display = "table";
							} else {
								table.style.display = "none";
							}

							// Loop through rows to show only those that match the selected SO number
							rows.forEach(function (row) {
								var soNumber = row.getAttribute("data-so-number");
								if (selectedSoNumber === "" || soNumber === selectedSoNumber) {
									row.style.display = "";
								} else {
									row.style.display = "none";
								}
							});
						}

						// Initialize filter to show all rows when the page loads
						window.onload = function () {
							filterUpdateTable();
						};

						function filterPartialTable() {
							var selectedSoNumber = document.getElementById("so_number").value;
							var tables = ["control-table", "received-table"];

							tables.forEach(function (tableId) {
								var rows = document.querySelectorAll("#" + tableId + " tbody .data-row");

								rows.forEach(function (row) {
									var soNumber = row.getAttribute("data-so-number");

									if (selectedSoNumber === "" || soNumber === selectedSoNumber) {
										row.style.display = "";
									} else {
										row.style.display = "none";
									}
								});
							});
						}

						// Initialize filter to show all rows when the page loads
						window.onload = function () {
							filterPartialTable();
						};

						function viewPDF(soNumber, itemNumber, controlNumber, iphId) {
							if (!soNumber || !itemNumber || !controlNumber || !iphId) {
								alert('Invalid data. Please try again.');
								return;
							}

							// Log the retrieved data to the console for debugging
							console.log('SO Number:', soNumber);
							console.log('Item Number:', itemNumber);
							console.log('Control Number:', controlNumber);
							console.log('IPH ID:', iphId);

							// Open the PDF in a new window with the parameters
							window.open('fpft-pdf/test.php?so_number=' + encodeURIComponent(soNumber) +
								'&item_number=' + encodeURIComponent(itemNumber) +
								'&id=' + encodeURIComponent(iphId) +
								'&control_number=' + encodeURIComponent(controlNumber));
						}


						function viewPDFCompleted() {
							// Find the selected radio button
							const selectedRadio = document.querySelector('input[name="selected-so"]:checked');

							if (selectedRadio) {
								// Get the closest row of the selected radio button
								const selectedRow = selectedRadio.closest('tr');

								// Get the clicked row (the row where the viewPDF button is clicked)
								const clickedRow = event.target.closest('tr');

								if (selectedRow !== clickedRow) {
									alert('Please select this row first before viewing FPFT. \n <---- Select the radio button');
									return;
								}

								// Get the data attributes from the selected radio button
								const soNumber = selectedRadio.getAttribute('data-so');
								const itemNumber = selectedRadio.getAttribute('data-item');
								const controlNumber = selectedRadio.getAttribute('data-control');
								const iphId = selectedRow.querySelector('td:nth-child(14)').innerText; // iph_id is in the 14th column
								const fpft_id = selectedRow.querySelector('td:nth-child(15)').innerText;

								// Log the retrieved data to the console
								console.log('SO Number:', soNumber);
								console.log('Item Number:', itemNumber);
								console.log('Control Number:', controlNumber);
								console.log('IPH ID:', iphId);

								// Open the PDF in a new window with the parameters
								window.open('fpft-pdf-completed/test.php?so_number=' + encodeURIComponent(soNumber) +
									'&item_number=' + encodeURIComponent(itemNumber) +
									'&id=' + encodeURIComponent(iphId) + '&fpft_id=' + encodeURIComponent(fpft_id), '&control_number=' + encodeURIComponent(controlNumber));
							} else {
								alert('Please select a row first.');
							}
						}

						$(document).ready(function () {
							$(".material-list").click(function () {
								var row = $(this).closest('tr');
								var so_number = row.find('td:last').text().trim(); // Last hidden column with SO number
								var item_number = row.find('td:nth-child(3)').text().trim(); // Item number column
								var quantity = row.find('td:nth-child(5)').text().trim(); // Quantity column

								$.ajax({
									url: "process_fhm/materialList.php",
									type: "POST",
									data: { so_number: so_number, item_number: item_number },
									dataType: "json",
									success: function (response) {
										// Clear existing table rows
										$("#componentsTableBody").empty();

										// Populate the table with data
										$.each(response, function (index, component) {
											$("#quantity_completed_modal").text(component.total_qty_completed);
											$("#remaining_modal").text(component.remaining_qty);
											$("#encl_created").text(component.total_encl);
											$("#rem_encl").text(component.rem_encl);
											$("#componentsTableBody").append(
												`<tr>
													<td style="text-align: center">${component.category}</td>
													<td style="text-align: center">${component.description}</td>
													<td style="text-align: center">${component.qty_requirements}</td>
													<td style="text-align: center">${component.total_requirements}</td>
													<td style="text-align: center">${component.fpft_qty_completed}</td>
													<td style="text-align: center">${component.remaining}</td>
													<td style="display: none">${component.part_id}</td>
													<td style="text-align: center">
														<a href="#" class="download-excel" 
															data-so="${so_number}" 
															data-item="${item_number}">
															Download
														</a>
													</td>
												</tr>`
											);
										});

										// Show Modal and set the values
										$("#so_number_modal").text(so_number);
										$("#item_number_modal").text(item_number);
										$("#quantity_modal").text(quantity);
										$("#material_list_modal").modal("show");
									},
									error: function () {
										alert("Error fetching data.");
									},
								});
							});

							$(document).on("click", ".download-excel", function (e) {
								e.preventDefault();

								var so_number = $(this).data("so");
								var item_number = $(this).data("item");

								window.location.href = "process_fhm/generate_excel.php?so_number=" + so_number + "&item_number=" + item_number;
							});

							$(".fpft-list").click(function () {
								var row = $(this).closest('tr');
								var so_number = row.find('td:last').text().trim(); // Last hidden column with SO number
								var item_number = row.find('td:nth-child(3)').text().trim(); // Item number column

								$.ajax({
									url: "process_fhm/fpftList.php",
									type: "POST",
									dataType: "json",
									data: { so_number: so_number, item_number: item_number },
									success: function (response) {
										$("#fpftTableBody").empty();
										if (response.length === 0 || response[0].message) {
											$("#fpftTableBody").append(`<tr><td colspan="11" class="text-center">No data found</td></tr>`);
											return;
										}

										$.each(response, function (index, data) {
											$("#fpftTableBody").append(
												`<tr>
													<td style="display:none"><input type="radio" name="selected-fpft" value="${data.id}"></td>
													<td>${data.so_number} - ${data.item_number}</td>
													<td style="display:none">${data.item_number}</td>
													<td>${data.fpft_number}</td>
													<td>${data.overall_qty}</td>
													<td>${data.qty_completed}</td>
													<td>${data.enclosure_type}</td>
													<td>${data.prepared_by}</td>
													<td>${new Date(data.date_prepared).toLocaleDateString('en-US')}</td>
													<td style="color: ${data.qa_status === 'returned' ? 'red' : 'grey'}; font-weight: ${data.qa_status === 'returned' ? 'bold' : 'normal'};">
													${data.qa_status}
													</td>
													<td>
													<a href="javascript:void(0)" style="color:green" onclick="viewPDF('${data.so_number}', '${data.item_number}', '${data.fpft_number}', '${data.id}')">VIEW</a>
													</td>
													<td>
													<a href="javascript:void(0)" style="color:red" class="delete-fpft" data-id="${data.id}" data-so_number="${data.so_number}" data-item_number="${data.item_number}">Delete</a> 
													</td>
												</tr>`
											);
										});

										$("#fpft_list_modal").modal("show");
									},
									error: function (xhr, status, error) {
										console.error("AJAX Error:", status, error);
										alert("Error fetching data. Check console for details.");
									},
								});
							});


							$(document).on('click', '.delete-fpft', function () {
								var fpftId = $(this).data('id');
								var so = $(this).data('so_number');
								var item_no = $(this).data('item_number');
								var row = $(this).closest('tr'); // Store the reference to the row

								console.log({ id: fpftId, so: so, item_no: item_no });

								if (confirm('Are you sure you want to delete this FPFT record?')) {
									$.ajax({
										url: 'process_fhm/deleteFpft.php',
										type: 'POST',
										data: {
											id: fpftId,
											so: so,
											item_no: item_no
										},
										success: function (response) {
											// Parse the response as JSON
											var result = JSON.parse(response);

											// Check if the response indicates success
											if (result.success) {
												// Remove the row that was clicked
												row.remove();
											} else {
												alert('ERROR: ' + result.error);
											}
										},
										error: function (xhr, status, error) {
											console.error("AJAX Error:", status, error);
											alert('Error! Error while deleting the record. Please try again.');
										}
									});
								}
							});

							// Show corresponding table when a tab is shown
							$('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
								var target = $(e.target).attr("href"); // active tab
								switch (target) {
									case "#partial-tab":
										location.reload();
										$('#form-tab2').hide().removeClass('active');
										$("#update-table").hide();
										$('#form-tab1').show().addClass('active');
										$("#control-table").show();
										$("#returned-button").hide();
										$("#fromtsd-button").hide();
										break;
									case "#update-tab":
										$('#form-tab1').hide().removeClass('active');
										$("#control-table").hide();
										$('#form-tab2').show().addClass('active');
										$("#update-table, #tbl_update, #add-row-btn").show();
										$("#tbl_save").hide();
										$("#missing-link").show();
										$("#lacking-link").show();
										$("#report_missing_lacking").show();
										$("#returned-button").show();
										$("#fromtsd-button").show();
										break;
									case "#received-tab":
										$('#form-tab1').show().removeClass('active');
										$("#control-table").hide();
										$('#form-tab2').hide().addClass('active');
										$("#update-table").hide();
										$("#received-table").show();
										$("#returned-button").hide();
										$("#fromtsd-button").hide();
										// Make the inputs readonly
										['control_num', 'partial_qty', 'gen_remarks', 'encl'].forEach(id =>
											document.getElementById(id).readOnly = true
										);
										$("#item_number").select2('disable', true);
										break;
									case "#total-tab":
										$("#returned-button").hide();
										break;
								}
							});
							// Initially hide the update-table when the page loads
							$("#update-table").hide();
							$("#tbl_update").hide();
							$("#add-row-btn").hide();
							$("#missing-link").hide();
							$("#lacking-link").hide();
							$("#report_missing_lacking").hide();
						});

						function searchControlNumber(query) {
							const partialTable = document.getElementById("control-table");
							const updateTable = document.getElementById("update-table");
							const completedTable = document.getElementById("received-table");
							const totalTable = document.getElementById("total-table");

							filterSearch(partialTable, query);
							filterSearch(updateTable, query);
							filterSearch(completedTable, query);
							filterSearch(totalTable, query);
						}

						function filterSearch(table, query) {
							const rows = table.getElementsByTagName("tr");
							const lowerQuery = query.toLowerCase();

							let found = false;

							// Remove any existing "No matching records found" row if present
							const existingMessage = table.querySelector(".no-matching-message");
							if (existingMessage) {
								existingMessage.remove();
							}

							for (let i = 1; i < rows.length; i++) { // Start from 1 to skip the header row
								const cells = rows[i].getElementsByTagName("td");
								let rowMatch = false;

								for (let cell of cells) {
									if (cell.textContent.toLowerCase().includes(lowerQuery)) {
										rowMatch = true;
										break;
									}
								}

								if (rowMatch) {
									rows[i].style.display = ""; // Show row
									found = true;
								} else {
									rows[i].style.display = "none"; // Hide row
								}
							}

							// If no results were found, show a message only once
							if (!found) {
								const messageRow = document.createElement("tr");
								messageRow.classList.add("no-matching-message");
								const messageCell = document.createElement("td");
								messageCell.setAttribute("colspan", table.rows[0].cells.length); // Adjust to the total number of columns
								messageCell.style.textAlign = "center";
								messageCell.textContent = "No matching records found.";
								messageRow.appendChild(messageCell);
								table.insertAdjacentElement("afterbegin", messageRow); // Insert message at the top
							}
						}

						function populateUpdate() {
							var selectedSoNumber = document.querySelector('input[name="selected-so"]:checked');
							if (!selectedSoNumber) {
								alert("Please select a SO Number");
								return;
							}
							var soNumber = selectedSoNumber.getAttribute("data-so");
							var row = selectedSoNumber.closest('tr');
							var itemNumber = row.cells[2].innerText.trim();
							var hed_id = row.cells[8].innerText.trim();

							var xhr = new XMLHttpRequest();
							xhr.open('POST', 'process_fhm/populate_data.php', true);
							xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
							xhr.send('so_number=' + encodeURIComponent(soNumber) + '&item_number=' + encodeURIComponent(itemNumber) + '&hed_id=' + encodeURIComponent(hed_id));
							xhr.onload = function () {
								if (xhr.status === 200) {
									var response = JSON.parse(xhr.responseText);
									if (response.success) {
										// Populate the fields with the received data
										$('#so_number_update').val(response.so_number).trigger('change.select2');
										document.getElementById('project_name_update').value = response.project_name;
										document.getElementById('cust_name_update').value = response.cust_name;
										// Populate the item_number select dropdown (if applicable)
										var itemNumberSelect = document.getElementById('item_number_update');
										itemNumberSelect.value = itemNumber; // Insert itemNumber into item_number_update
										// document.getElementById('control_num_update').value = response.fpft_number || '';
										document.getElementById('encl_update').value = response.enc_type || '';
										document.getElementById('set_quantity').value = response.qty_completed || '';

										if (response.isEnclOnly === '0') {
											// If isEnclOnly is 0, show the partial_qty_update input
											document.getElementById('qty_label').style.display = 'block';
											document.getElementById('partial_qty_update').style.display = 'block';
											document.getElementById('partial_qty_update').readOnly = false; // You can remove the readOnly if needed
										} else {
											// Hide the partial_qty_update input if isEnclOnly is not 0
											document.getElementById('qty_label').style.display = 'none';
											document.getElementById('partial_qty_update').style.display = 'none';
											document.getElementById('partial_qty_update').readOnly = true;
										}

										// Clear any existing <p> elements before adding a new one
										const nextSibling = document.getElementById('set_quantity').nextSibling;
										if (nextSibling && nextSibling.nodeType === Node.ELEMENT_NODE && nextSibling.tagName === 'P') {
											nextSibling.remove();
										}

										// Add the message below the input
										const p_element = document.createElement('p');
										p_element.textContent = "This is the recent set entered by the user.";
										p_element.style.color = 'green';
										document.getElementById('set_quantity').parentNode.insertBefore(p_element, document.getElementById('set_quantity').nextSibling);

									} else {
										alert('No data found for the selected SO Number and Item Number');
									}
								} else {
									alert('Error: ' + xhr.status);
								}
							};
							// Handle network errors
							xhr.onerror = function () {
								alert('Network error occurred while fetching data.');
							};
						}

						// to populate the quantity, general remarks and enclosures to update fields
						function populateQty() {
							var selectedSoNumber = document.querySelector('input[name="selected-so"]:checked');
							if (!selectedSoNumber) {
								alert("Please select a SO Number");
								return;
							}

							var soNumber = selectedSoNumber.getAttribute("data-so");
							var row = selectedSoNumber.closest('tr');
							var itemNumber = row.cells[2].innerText.trim();
							var iphId = row.cells[8].innerText.trim();  // Ensure correct cell index for iph_id

							// Create a new XMLHttpRequest to fetch the partial_qty data
							var xhr = new XMLHttpRequest();
							xhr.open('POST', 'process_fhm/tmp_tbl_getQty.php', true); // Use a new PHP file to handle qty-related requests
							xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
							xhr.send('so_number=' + encodeURIComponent(soNumber) + '&item_number=' + encodeURIComponent(itemNumber) + '&iph_id=' + encodeURIComponent(iphId)); // Changed 'id' to 'iph_id'

							xhr.onload = function () {
								if (xhr.status === 200) {
									var response = JSON.parse(xhr.responseText);
									if (response.success) {
										// Populate the partial_qty_update field with the fetched data
										document.getElementById('partial_qty_update').value = response.qty_completed || ''; // Use qty_completed instead of partial_qty (as per PHP response)
										document.getElementById('gen_remarks_update').value = response.remarks || ''; // Use qty_completed instead of partial_qty (as per PHP response)
										document.getElementById('control_num_update').value = response.fpft_number || '';
									} else {
										alert('No quantity data found for the selected SO Number and Item Number');
									}
								} else {
									alert('Error: ' + xhr.status);
								}
							};

							// Handle network errors
							xhr.onerror = function () {
								alert('Network error occurred while fetching data.');
							};
						}


						// populate the insert fields for add quantity feature
						function populateInsert() {
							// Get the selected radio button
							var selectedSoNumber = document.querySelector('input[name="selected-so"]:checked');

							// If no SO Number is selected, show an alert
							if (!selectedSoNumber) {
								alert("Please select a SO Number");
								return;
							}

							// Get the SO Number from the data attribute
							var soNumber = selectedSoNumber.getAttribute("data-so");

							// Get the table row associated with the selected radio button
							var row = selectedSoNumber.closest('tr');
							var hed_id = row.cells[11].innerText.trim();

							// Check if the row is valid and ensure it has enough cells (3 columns in this case)
							if (row && row.cells.length > 2) {
								// Retrieve the item number from the third column (index 2)
								var itemNumber = row.cells[2].innerText.trim();  // Column index 2 is for item number

								console.log("SO Number: " + soNumber);
								console.log("Item Number: " + itemNumber); // Log to verify

								// Proceed with the AJAX request if itemNumber was successfully retrieved
								var xhr = new XMLHttpRequest();
								xhr.open('POST', 'process_fhm/populate_data.php', true);
								xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
								xhr.send('so_number=' + encodeURIComponent(soNumber) + '&item_number=' + encodeURIComponent(itemNumber) + '&hed_id=' + encodeURIComponent(hed_id));

								xhr.onload = function () {
									if (xhr.status === 200) {
										var response = JSON.parse(xhr.responseText);
										console.log(response); // Log the entire response to check the data

										if (response.success) {
											// Populate the fields with the received data
											$("#so_number").val(response.so_number).trigger('change.select2');
											document.getElementById('project_name').value = response.project_name;
											document.getElementById('cust_name').value = response.cust_name;

											// Set the item number in the input field
											var itemNumberSelect = $('#item_number');
											itemNumberSelect.empty();

											var newOption = new Option(itemNumber, itemNumber, true, true);
											itemNumberSelect.append(newOption).trigger('change');
										} else {
											alert('No data found for the selected SO Number and Item Number');
										}
									} else {
										alert('Error: ' + xhr.status);
									}
								};

								xhr.onerror = function () {
									alert('Network error occurred while fetching data.');
								};
							} else {
								alert('Item Number could not be retrieved from the table.');
							}
						}
					</script>

				</div>
			</div>

			<div class="container-fluid">
				<div class="row-fluid">
					<div class="span12">
						<div class="widget-box">
							<div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
								<h5>Number of sets</h5>
							</div>
							<div class="widget-content">
								<div class="control-group">
									<br>
									<label class="control-label"
										style="display: inline-block; font-weight: bold; font-size: 1rem;">Number
										of sets: <span style="font-size: 0.7rem;">(Input the number of sets
											needed to build in FPFT.)</span><span
											style="color: red; font-size: 1.5rem">*</span></label>
									<br>
									<input type="number" tabindex="6" id="set_quantity"
										style="width: 98%; display: inline-block;" />
								</div>
								<div class="control-group" id="report_missing_lacking">
									<br>
									<label class="control-label"
										style="display: inline-block; font-weight: bold; font-size: 1rem;">Report
										To:</label>
									<br>
									<div style="display: flex; align-items: center;">
										<select id="report_to" style="width: 250px;">
											<option value="tsd">TSD</option>
											<option value="qa">QA</option>
										</select>
										<button type="button" id="submit-report-to" class="btn btn-success"
											style="margin-left: 10px;">SUBMIT</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="container-fluid">
				<div class="row-fluid">
					<div class="span12">
						<div class="widget-box">
							<div class="widget-title">
								<span class="icon"> <i class="icon-info-sign"></i> </span>
								<ul class="nav nav-tabs">
									<li class="active"><a href="#fpft-tab" data-toggle="tab">FPFT FORM</a></li>
									<li><a href="#lacking-tab" id="lacking-link" data-toggle="tab">LACKING MATERIALS</a>
									</li>
									<li><a href="#missing-tab" id="missing-link" data-toggle="tab">MISSING MATERIALS</a>
									</li>
								</ul>
							</div>
							<div class="widget-content tab-content">
								<div class="tab-pane active" id="fpft-tab">
									<div id="table-form" class="ag-theme-balham"></div>
								</div>
								<div class="tab-pane" id="missing-tab" style="height: 400px; overflow-y: scroll;">
									<table id="missing-table-form" class="table table-bordered">
										<thead>
											<tr>
												<th>SO Number</th>
												<th>Item Number</th>
												<th>Control Number</th>
												<th>Category</th>
												<th>Description</th>
												<th>Missing Quantity</th>
												<th>Remarks</th>
												<th>Date Returned</th>
											</tr>
										</thead>
										<tbody>
										</tbody>
									</table>
								</div>
								<div class="tab-pane" id="lacking-tab" style="height: 400px; overflow-y: scroll;">
									<table id="lacking-table-form" class="table table-bordered">
										<thead>
											<tr>
												<th>SO Number</th>
												<th>Item Number</th>
												<th>Control Number</th>
												<th>Category</th>
												<th>Description</th>
												<th>Required Quantity</th>
												<th>Quantity Received</th>
												<th>Lacking Quantity</th>
												<th>Date Returned</th>
											</tr>
										</thead>
										<tbody>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		</div><!--for content -->

		<!-- SECOND SCRIPT -->
		<script type="text/javascript">

			document.addEventListener('DOMContentLoaded', function () {
				const reportToSelect = document.getElementById('report_to');
				const lackingLink = document.getElementById('lacking-link');
				const missingLink = document.getElementById('missing-link');

				updateSelectOptions();

				lackingLink.addEventListener('click', function () {
					reportToSelect.innerHTML = '';
					setTimeout(updateSelectOptions, 100);
				});

				missingLink.addEventListener('click', function () {
					reportToSelect.innerHTML = '';
					setTimeout(updateSelectOptions, 100);
				});

				function updateSelectOptions() {
					reportToSelect.innerHTML = '';

					const isLackingTabActive = document.getElementById('lacking-tab').classList.contains('active');
					const isMissingTabActive = document.getElementById('missing-tab').classList.contains('active');

					let option = document.createElement('option');

					if (isLackingTabActive) {
						option.value = 'qa';
						option.textContent = 'QA';
						reportToSelect.appendChild(option);
					} else if (isMissingTabActive) {
						option.value = 'tsd';
						option.textContent = 'TSD';
						reportToSelect.appendChild(option);
					} else {
						option.value = '';
						option.textContent = '';
						reportToSelect.appendChild(option);
					}
				}
			});

			document.getElementById("set_quantity").addEventListener("input", function () {
				if (this.value < 0) {
					this.value = 0;
				}
			});
			$(document).ready(function () {
				$("#so_number").change(function () {
					let sonum = $("#so_number").val();
					$('#so_submit').removeAttr('disabled', 'disabled');
					$('#results').html("");

					// First AJAX call to get project and customer info
					$.ajax({
						type: "POST",
						url: "process_fhm/selectProject.php",
						data: { sonum: sonum },
						dataType: "json",
						success: function (data) {
							$('#project_name').val(data.project);
							$('#cust_name').val(data.customer);

							let so_return = data.so_return;

							// Second AJAX call to get items with qty
							$.ajax({
								type: "POST",
								url: "process_fhm/selectItem.php",
								data: { so_return: so_return },
								dataType: "json",
								success: function (data) {
									$('#item_number').empty(); // Clear existing options
									// Populate dropdown and include qty as a data attribute
									if (data.length > 0) {
										$.each(data, function (index, item) {
											$('#item_number').append($('<option>', {
												value: item.item_select,
												text: 'Item #' + item.item_select + ' - sets: (' + (item.remaining_qty || 0) + ') - encl: (' + (item.remaining_encl || 0) + ')',
												"data-qty": item.remaining_qty, // Store qty in a data attribute
												"data-encl": item.remaining_encl // Store remaining_encl in a data attribute
											}));
										});
									} else {
										$('#item_number').append($('<option>', {
											value: '',
											text: 'No available items'
										}));
									}
									$('#item_number').trigger('change'); // Trigger change event to handle first item
								}
							});
						}
					});
				});

				// Listen for changes on #item_number dropdown
				$("#item_number").change(function () {
					let selectedOption = $(this).find(':selected'); // Get the selected option
					let qty = selectedOption.data('qty'); // Retrieve qty from the data attribute
					//$('#partial_qty').val(qty); // Populate #partial_qty with the qty
				});

				// Listen for input changes on #partial_qty
				$("#partial_qty").change(function () {
					let inputQty = $(this).val(); // Get the user input qty
					let selectedOption = $("#item_number").find(':selected'); // Get the selected option
					let qty = selectedOption.data('qty'); // Retrieve qty from the data attribute

					if (inputQty > qty) {
						Swal.fire({
							title: 'Error',
							text: 'Your input exceeded the quantity.',
							icon: 'error',
							confirmButtonText: 'OK'
						});
						$(this).val(qty); // Reset the input to its original value
					}
				});
			});

			var itmCatValues = [];
			$.ajax({
				type: 'POST',
				url: 'process_fhm/tmp_get_item_category.php',
				dataType: 'json',
				success: function (data) {
					itmCatValues = data;
				}
			});
			var itmMatValues = [];
			$.ajax({
				type: 'POST',
				url: 'process_fhm/tmp_item_material.php',
				dataType: 'json',
				success: function (data) {
					itmMatValues = data;
				}
			});

			var uomValues = [];
			$.ajax({
				type: 'POST',
				url: 'process_fhm/tmp_uom_pick.php',
				dataType: 'json',
				success: function (data) {
					uomValues = data;
				}
			});

			// Custom cell editor for col3
			class CustomAutocompleteEditor {
				init(params) {
					this.params = params;
					this.eInput = document.createElement('input'); // Create a new input element (HTML <input> element)
					this.eInput.className = 'ag-input'; // This class can be used for styling the input element using CSS
					this.eInput.type = 'text'; // This indicates that the input will accept text input from the user
					this.eInput.value = params.value || ''; // Provide a default value if params.value is not available

					const rowData = params.data; // Access the data for the current row
					const col2Value = rowData.col2; // Get the value from col2
					let sourceValues = []; // Initialize an empty array to hold the source values for autocomplete

					// Determine the source values based on the value of col2Value
					if (col2Value === "CATEGORY:") {
						sourceValues = itmCatValues; // Use itmCatValues if col2Value is "CATEGORY:"
					} else if (col2Value === "") {
						sourceValues = itmMatValues; // Use itmMatValues if col2Value is an empty string
					} else {
						sourceValues = []; // Set to an empty array if col2Value is anything else (no data)
					}

					// Use arrow function to maintain the context of 'this'
					$(this.eInput).autocomplete({
						source: sourceValues, // Set the source for autocomplete based on the conditions above
						select: (event, ui) => {
							// Ensure params has setValue method
							if (this.params && typeof this.params.setValue === 'function') {
								this.params.setValue(ui.item.value); // Set the selected value
								this.params.api.stopEditing(); // Stop editing after setting the value
							}
						}
					});
					// Hide autocomplete suggestions when input loses focus
					this.eInput.addEventListener('blur', () => {
						$(this.eInput).autocomplete("close"); // Close the autocomplete suggestions
						this.params.stopEditing(); // Stop editing
					});
					// Optionally, you might want to handle the focus event to reopen suggestions
					this.eInput.addEventListener('focus', () => {
						$(this.eInput).autocomplete("search", this.eInput.value); // Reopen suggestions if needed
					});
					// Close autocomplete when navigating away from the cell
					this.params.api.addEventListener('cellValueChanged', () => {
						$(this.eInput).autocomplete("close");
					});
					// Close autocomplete when editing stops
					this.params.api.addEventListener('cellEditingStopped', () => {
						$(this.eInput).autocomplete("close");
					});
				}
				getGui() { return this.eInput; }
				afterGuiAttached() { this.eInput.focus(); }// Here when enter it triggers the focus
				getValue() { return this.eInput.value; }
			}
			//temporary unsused
			class CustomNumbersOnly {//use class to create objects
				init(params) { // <- constructor
					this.eInput = document.createElement('input');
					this.eInput.className = 'ag-input';
					this.eInput.type = 'number';
					this.eInput.value = params.value;
					//this.eInput.style.width = '100%';
					this.eInput.addEventListener('keypress', function (event) {
						if (!/[0-9]/.test(event.key) && event.key !== 'Backspace' && event.key !== 'Enter') {
							event.preventDefault();
						}
					});
				}
				getGui() { return this.eInput; }
				getValue() { return this.eInput.value; }
				isPopup() { return false; }
				afterGuiAttached() { this.eInput.focus(); }  // Focus the input when the editor is opened
			}

			class CusotmUOM {
				init(params) {
					this.params = params;
					this.eInput = document.createElement('input'); // Create a new input element (HTML <input> element)
					this.eInput.className = 'ag-input'; // This class can be used for styling the input element using CSS
					this.eInput.type = 'text'; // This indicates that the input will accept text input from the user
					this.eInput.value = params.value || ''; // Provide a default value if params.value is not available

					$(this.eInput).autocomplete({
						source: uomValues, // Set the source for autocomplete based on the conditions above
						select: (event, ui) => {
							// Ensure params has setValue method
							if (this.params && typeof this.params.setValue === 'function') {
								this.params.setValue(ui.item.value); // Set the selected value
								this.params.api.stopEditing(); // Stop editing after setting the value
							}
						}
					});
					// Hide autocomplete suggestions when input loses focus
					this.eInput.addEventListener('blur', () => {
						$(this.eInput).autocomplete("close"); // Close the autocomplete suggestions
						this.params.stopEditing(); // Stop editing
					});
					// Optionally, you might want to handle the focus event to reopen suggestions
					this.eInput.addEventListener('focus', () => {
						$(this.eInput).autocomplete("search", this.eInput.value); // Reopen suggestions if needed
					});
					// Close autocomplete when navigating away from the cell
					this.params.api.addEventListener('cellValueChanged', () => {
						$(this.eInput).autocomplete("close");
					});
					// Close autocomplete when editing stops
					this.params.api.addEventListener('cellEditingStopped', () => {
						$(this.eInput).autocomplete("close");
					});
				}
				getGui() { return this.eInput; }
				afterGuiAttached() { this.eInput.focus(); }// Here when enter it triggers the focus
				getValue() { return this.eInput.value; }

			}
		</script>

		<!-- FOURTH SCRIPT -->
		<script>
			var gridApi;
			var givenTable = [
				{ id: 1, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "1", col9: "" },
				{ id: 2, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "2", col9: "" },
				{ id: 3, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "3", col9: "" },
				{ id: 4, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "4", col9: "" },
				{ id: 5, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "5", col9: "" },
				{ id: 6, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "6", col9: "" },
				{ id: 7, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "7", col9: "" },
				{ id: 8, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "8", col9: "" },
				{ id: 9, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "9", col9: "" },
				{ id: 10, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "10", col9: "" },
				{ id: 11, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "11", col9: "" },
				{ id: 12, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "12", col9: "" },
				{ id: 13, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "13", col9: "" },
				{ id: 14, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "14", col9: "" },
				{ id: 15, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "15", col9: "" },
				{ id: 16, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "16", col9: "" },
				{ id: 17, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "17", col9: "" },
				{ id: 18, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "18", col9: "" }
			];

			var newGivenTable = [];

			$(document).ready(function () {
				let gridHasChanges = false;

				const columnDefs = [
					{ field: 'col1', headerName: "ITEM NO.", editable: false, width: 120, sortable: false, suppressMovable: true },
					{
						field: 'col2', headerName: "SELECT TYPE", editable: true, width: 200, sortable: false, suppressMovable: true, cellEditor: 'agSelectCellEditor',
						cellEditorParams: {
							values: ["", "CATEGORY:"]
						},
						onCellValueChanged: function (params) {
							if (params.data.col2 === "CATEGORY:") {
								params.api.refreshCells({
									rowNodes: [params.node],
									columns: ["col4", "col5", "col6"],
								});
							}
						}
					},
					{ field: 'col3', headerName: "DESCRIPTION", editable: true, sortable: false, suppressMovable: true, width: 500, cellEditor: 'col3AutoCom' },
					{ field: 'col4', headerName: "QUANTITY", editable: p => p.data.col2 !== "CATEGORY:", sortable: false, suppressMovable: true, cellEditor: 'col4NumOnly', width: 200 },
					{ field: 'col5', headerName: "UOM", editable: p => p.data.col2 !== "CATEGORY:", sortable: false, suppressMovable: true, width: 200, cellEditor: 'col5UOM' },
					{ field: 'col6', headerName: "REMARKS", editable: p => p.data.col2 !== "CATEGORY:", sortable: false, suppressMovable: true, width: 500 },
					{ field: 'col7', headerName: "ITEM ID", hide: true, editable: false, sortable: false, suppressMovable: true, width: 70 },
					{ field: 'col8', headerName: "Row Number", hide: true, editable: false, sortable: false, suppressMovable: true, width: 70 },
					{ field: 'col9', headerName: "ITEM NO", hide: true, editable: false, sortable: false, suppressMovable: true, width: 70 },
				];

				const rowData = givenTable;// already define at the very top
				const gridOptions = {
					suppressMovableColumns: true,
					columnDefs: columnDefs,
					rowData: rowData,
					stopEditingWhenCellsLoseFocus: true,
					undoRedoCellEditing: true,
					//	enableCellChangeFlash: true,
					components: {
						col3AutoCom: CustomAutocompleteEditor, // custom editor is registered here in components CustomAutocompleteEditor
						col4NumOnly: CustomNumbersOnly,
						col5UOM: CusotmUOM
					},
					rowSelection: {
						mode: 'multiRow',// shift + space hot key
					},
					onCellValueChanged: function () {
						gridHasChanges = true; // Flag to detect changes
					},
					//for the add
					onGridReady: function (params) {
						gridApi = params.api;
						gridApi.sizeColumnsToFit();
						// Add row button functionality
						$('#add-row-btn').on('click', function () {
							Swal.fire({
								title: 'Enter number of rows to add',
								input: 'number',
								inputValue: 1,
								inputValidator: (value) => {
									if (value > 100) {
										return 'Max 100 rows only';
									}
								},
								showCancelButton: true,
								confirmButtonText: 'Add',
								cancelButtonText: 'Cancel',
								reverseButtons: true
							}).then((result) => {
								if (result.isConfirmed) {
									const selectedRows = gridApi.getSelectedRows();
									const addRowsCount = parseInt(result.value);
									let newRowData = [];
									for (let i = 0; i < addRowsCount; i++) {
										const newId = newGivenTable.length + 1;
										newRowData.push({
											id: newId,
											col1: "",
											col2: "",
											col3: "",
											col4: "",
											col5: "",
											col6: "",
											col7: "",
											col8: newId.toString(),
											col9: ""
										});
									}

									if (selectedRows.length > 0) {
										const selectedRowIndex = gridApi.getRowNode(selectedRows[0].id).rowIndex;
										// Add rows under the selected row
										gridApi.applyTransaction({
											add: newRowData,
											addIndex: selectedRowIndex
										});
									} else {
										// If no row is selected, append rows to the end
										gridApi.applyTransaction({ add: newRowData });
									}

									newGivenTable = newGivenTable.concat(newRowData);
									gridHasChanges = true; // Flag to detect changes

									// Make columns non-editable after data is retrieved
									gridApi.getColumnDef('col2').editable = function (params) {
										return params.node.id > givenTable.length;
									};
									gridApi.getColumnDef('col3').editable = function (params) {
										return params.node.id > givenTable.length;
									};
									gridApi.getColumnDef('col4').editable = function (params) {
										return params.node.id > givenTable.length;
									};
								} else {
									const lastRowIndex = gridApi.getDisplayedRowCount() - 1;
									gridApi.applyTransaction({
										add: newRowData,
										addIndex: lastRowIndex + 1
									});

								}
							});
						});

						$('#add-new-row').on('click', function () {
							const lastRow = gridApi.getDisplayedRowAtIndex(gridApi.getDisplayedRowCount() - 1);
							const nextId = parseInt(lastRow.data.col8) + 1;

							const newRowData = {
								id: nextId,
								col1: "",
								col2: "",
								col3: "",
								col4: "",
								col5: "",
								col6: "",
								col7: "",
								col8: nextId.toString(),
								col9: ""
							};

							// Add to both tables to ensure consistency
							gridApi.applyTransaction({ add: [newRowData] });
							newGivenTable.push(newRowData);
							givenTable.push(newRowData); // Add to givenTable as well
							gridHasChanges = true; // Flag to detect changes
						});

						// Store deleted rows with their original positions
						let deletedRows = [];
						let deletedPositions = [];
						let deletedFromNewRows = []; // Track if the deleted row was from newGivenTable

						// Modify the existing delete function to store deleted rows with positions
						$('#delete-row-btn').on('click', function () {
							const selectedRows = gridApi.getSelectedRows();
							if (selectedRows.length === 0) {
								Swal.fire({
									title: 'Error',
									text: 'Please select a row first.',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							}
							Swal.fire({
								title: 'Are you sure?',
								text: "Do you really want to delete the selected rows?",
								icon: 'warning',
								showCancelButton: true,
								confirmButtonText: 'Yes, delete it!',
								cancelButtonText: 'No, cancel!',
								reverseButtons: true
							}).then((result) => {
								if (result.isConfirmed) {
									const selectedIds = selectedRows.map(row => row.id);

									// Store deleted rows before removing them
									deletedRows = [];
									deletedPositions = [];
									deletedFromNewRows = [];

									// Process each selected row
									for (const id of selectedIds) {
										// Check if this row exists in givenTable
										const givenIndex = givenTable.findIndex(item => item.id === id);

										if (givenIndex !== -1) {
											deletedRows.push(givenTable[givenIndex]);
											deletedPositions.push(givenIndex);
											// Check if this was a newly added row
											const isNewRow = newGivenTable.some(item => item.id === id &&
												!givenTable.some(originalRow => originalRow.id === id && originalRow !== item));
											deletedFromNewRows.push(isNewRow);
										}
									}

									// Remove from tables
									givenTable = givenTable.filter(row => !selectedIds.includes(row.id));
									newGivenTable = newGivenTable.filter(row => !selectedIds.includes(row.id));

									// Remove from grid
									gridApi.applyTransaction({ remove: selectedRows });
									gridHasChanges = true; // Flag to detect changes

									Swal.fire(
										'Deleted!',
										'The selected rows have been deleted.',
										'success'
									);
									$('#undo-deleted').prop('disabled', false);
								}
							});
						});

						$('#undo-deleted').on('click', function () {
							if (deletedRows.length === 0) {
								Swal.fire({
									title: 'Nothing to Undo',
									text: 'There are no recently deleted rows to restore.',
									icon: 'info',
									confirmButtonText: 'OK'
								});
								return;
							}

							// Create new updated arrays
							let updatedGivenTable = [...givenTable];
							let updatedNewGivenTable = [...newGivenTable];

							// Insert deleted rows in **exact order they were deleted**
							for (let i = 0; i < deletedRows.length; i++) {
								let row = deletedRows[i];
								let originalPosition = deletedPositions[i];

								// Adjust position to prevent index out of bounds
								originalPosition = Math.min(originalPosition, updatedGivenTable.length);

								// Restore to `givenTable`
								updatedGivenTable.splice(originalPosition, 0, row);

								// Restore to `newGivenTable` if it was a new row
								if (deletedFromNewRows[i]) {
									updatedNewGivenTable.splice(originalPosition, 0, row);
								}
							}

							// Update tables
							givenTable = updatedGivenTable;
							newGivenTable = updatedNewGivenTable;

							// First remove all existing rows
							const allRowsToRemove = [];
							gridApi.forEachNode(function (node) {
								allRowsToRemove.push(node.data);
							});
							gridApi.applyTransaction({ remove: allRowsToRemove });

							// Then add all rows back in order
							gridApi.applyTransaction({ add: givenTable });

							gridHasChanges = true; // Flag to detect changes

							// Show success message
							Swal.fire(
								'Restored!',
								'The deleted rows have been restored in their original order.',
								'success'
							);

							// Clear deleted rows arrays
							deletedRows = [];
							deletedPositions = [];
							deletedFromNewRows = [];
							$('#undo-deleted').prop('disabled', true);
						});


						$('#delete-row').on('click', function () {
							// Get all rows from the grid
							const allRows = [];
							gridApi.forEachNode(node => {
								if (node.data) {
									allRows.push(node.data);
								}
							});

							// Filter rows where all columns (col1 to col9) are empty
							const emptyRows = allRows.filter(row => {
								// Check if all columns are empty, undefined, or null
								const isEmpty = (
									(!row.col1 || row.col1.trim() === '') &&
									(!row.col2 || row.col2.trim() === '') &&
									(!row.col3 || row.col3.trim() === '') &&
									(!row.col4 || row.col4.trim() === '') &&
									(!row.col5 || row.col5.trim() === '') &&
									(!row.col6 || row.col6.trim() === '') &&
									(!row.col7 || row.col7.trim() === '') &&
									(!row.col9 || row.col9.trim() === '')
								);
								return isEmpty;
							});

							if (emptyRows.length > 0) {
								// Remove empty rows from givenTable
								givenTable = givenTable.filter(row => {
									const hasValue = (
										(row.col1 && row.col1.trim() !== '') ||
										(row.col2 && row.col2.trim() !== '') ||
										(row.col3 && row.col3.trim() !== '') ||
										(row.col4 && row.col4.trim() !== '') ||
										(row.col5 && row.col5.trim() !== '') ||
										(row.col6 && row.col6.trim() !== '') ||
										(row.col7 && row.col7.trim() !== '') ||
										(row.col9 && row.col9.trim() !== '')
									);
									return hasValue;
								});

								// Remove empty rows from newGivenTable
								newGivenTable = newGivenTable.filter(row => {
									const hasValue = (
										(row.col1 && row.col1.trim() !== '') ||
										(row.col2 && row.col2.trim() !== '') ||
										(row.col3 && row.col3.trim() !== '') ||
										(row.col4 && row.col4.trim() !== '') ||
										(row.col5 && row.col5.trim() !== '') ||
										(row.col6 && row.col6.trim() !== '') ||
										(row.col7 && row.col7.trim() !== '') ||
										(row.col9 && row.col9.trim() !== '')
									);
									return hasValue;
								});

								// Apply the transaction to remove rows from the grid
								gridApi.applyTransaction({ remove: emptyRows });
								gridHasChanges = true;
							}
						});
					}
				};

				const eGridDiv = document.querySelector('#table-form');
				new agGrid.createGrid(eGridDiv, gridOptions);

				window.addEventListener('beforeunload', function (e) {
					if (gridHasChanges) {
						e.preventDefault();
						e.returnValue = ''; // Trigger the default browser confirmation dialog
					}
				});

				//tbl_save
				//tbl_save
				$("#tbl_save").on("click", function () {
					// First, reset all cell borders to default
					gridApi.forEachNode(function (node) {
						if (node.group) return; // Skip group nodes
						if (node.data) {
							// Reset borders for description, qty, and uom cells
							if (node.data.col3 !== undefined) {
								gridApi.refreshCells({
									rowNodes: [node],
									columns: ['col3', 'col4', 'col5'],
									force: true
								});
							}
						}
					});

					var hasEmptyCells = false;
					var categoryFound = false;
					var categoryOut = [];
					var extractedOut = [];
					var extractedData = [];
					var extractedNone = [];
					var finalData = []; // Array for ordered data

					var allRowData = [];
					gridApi.forEachNode(function (node) {
						if (node.group) return; // Skip group nodes
						allRowData.push(node.data);
					});

					allRowData.forEach(function (rowData) {
						if (rowData.col2 === "CATEGORY:") {
							categoryFound = true;
						} else if (!categoryFound && (rowData.col2 === "" && (rowData.col3 !== "" || rowData.col4 !== "" || rowData.col5 !== "" || rowData.col6 !== ""))) {
							categoryOut.push([
								rowData.id,
								rowData.col3 === "" ? null : rowData.col3,
								rowData.col4 === "" ? null : rowData.col4,
								rowData.col5 === "" ? null : rowData.col5,
								rowData.col6 === "" ? null : rowData.col6,
								rowData.col7 === "" ? null : rowData.col7,
								rowData.col9 === "" ? null : rowData.col9
							]);
						}
					});

					if (categoryOut.length > 0) {
						var cat_out = {
							type: "OUT",
							category: "OUT",
							data: categoryOut
						};
						extractedOut.push(cat_out);
						finalData.push(cat_out); // Maintain order
					}

					categoryFound = false;
					var cut_none = false;

					for (var i = 0; i < allRowData.length; i++) {
						var rowData = allRowData[i];
						if (rowData.col2 === "CATEGORY:") {
							if (!rowData.col3 || rowData.col3.trim() === "") {
								Swal.fire({
									title: 'CATEGORY is empty',
									text: 'Please input a category or set the type to null.',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							}

							var category = [];
							for (var j = i + 1; j < allRowData.length; j++) {
								var rowData2 = allRowData[j];
								if (rowData2.col2 === "CATEGORY:") {
									break;
								}
								if (rowData2.col2 !== "" && rowData2.col3 !== "" || rowData2.col4 !== "" || rowData2.col5 !== "" || rowData2.col6 !== "") {
									category.push([
										rowData2.id,
										rowData2.col3 === "" ? null : rowData2.col3,
										rowData2.col4 === "" ? null : rowData2.col4,
										rowData2.col5 === "" ? null : rowData2.col5,
										rowData2.col6 === "" ? null : rowData2.col6,
										rowData2.col7 === "" ? null : rowData2.col7,
										rowData2.col9 === "" ? null : rowData2.col9
									]);
								} else {
									cut_none = true;
									break;
								}
							}

							if (category.length > 0) {
								var cat_data = {
									type: "CATEGORY",
									category: rowData.col3,
									data: category
								};
								extractedData.push(cat_data);
								finalData.push(cat_data); // Maintain order
							}

							if (cut_none) {
								var categoryNone = [];
								for (var k = j + 1; k < allRowData.length; k++) {
									var rowData3 = allRowData[k];
									if (rowData3.col2 === "CATEGORY:") {
										break;
									}
									if (rowData3.col2 === "CATEGORY:" && rowData3.col3 !== "") {
										break;
									}
									if (rowData3.col2 == null && rowData3.col3 === null && rowData3.col4 === null && rowData3.col5 === null && rowData3.col6 === null) {
										break;
									}

									if (rowData3.col2 !== "" && rowData3.col3 !== "" || rowData3.col4 !== "" || rowData3.col5 !== "" || rowData3.col6 !== "") {
										categoryNone.push([
											rowData3.id,
											rowData3.col3 === "" ? null : rowData3.col3,
											rowData3.col4 === "" ? null : rowData3.col4,
											rowData3.col5 === "" ? null : rowData3.col5,
											rowData3.col6 === "" ? null : rowData3.col6,
											rowData3.col7 === "" ? null : rowData3.col7,
											rowData3.col9 === "" ? null : rowData3.col9
										]);
									}
								}
								if (categoryNone.length > 0) {
									var cat_none = {
										type: "NONE",
										category: "NONE",
										data: categoryNone
									};
									extractedNone.push(cat_none);
									finalData.push(cat_none); // Maintain order
								}
							}
						}
					}

					console.log(finalData);

					//STARTING HERE THE DATA FROM THE FORM
					var sonum = $("#so_number").val();
					var itm = $("#item_number").val();
					var control_num = $("#control_num").val();
					var encl_move = $("#encl").val();
					var gen_move = $("#gen_remarks").val();
					var partial_quantity = $("#partial_qty").val();
					var set_qty = $("#set_quantity").val();

					if (finalData.length === 0) {
						Swal.fire({
							title: 'No Table Data',
							text: 'Input any data to proceed. There is no current data in the table below.',
							icon: 'error',
							confirmButtonText: 'OK'
						});
						return;
					} else if (sonum === "" || sonum === null) {
						Swal.fire({
							title: 'So Number is empty',
							text: 'The So Number is required to proceed. Please select a So Number.',
							icon: 'error',
							confirmButtonText: 'OK'
						});
						return;
					} else if (control_num === "" || control_num === null) {
						Swal.fire({
							title: 'Control Number is empty',
							text: 'The Control Number is required to proceed.',
							icon: 'error',
							confirmButtonText: 'OK'
						});
						return;
					} else if (isNaN(partial_quantity)) {
						Swal.fire({
							title: 'Invalid Partial Quantity',
							text: 'Partial Quantity is required and should be a number.',
							icon: 'error',
							confirmButtonText: 'OK'
						});
						return;
					}
					else if (isNaN(set_qty) || set_qty === "") {
						$("#set_quantity").css("border", "1px solid red");
						Swal.fire({
							title: 'Invalid Set Quantity',
							text: 'Set Quantity is required and should be a number.',
							icon: 'error',
							confirmButtonText: 'OK'
						})
					} else {
						$("#set_quantity").css("border", "1px solid #ced4da");
					}

					// Validate finalData and highlight empty cells
					for (let i = 0; i < finalData.length; i++) {
						const category = finalData[i]; // Current category object
						const categoryType = category.type; // e.g., "CATEGORY", "OUT", or "NONE"
						const categoryData = category.data; // Array of data rows

						for (let j = 0; j < categoryData.length; j++) {
							const rowId = categoryData[j][0]; // Get the row ID
							const desc = categoryData[j][1]; // Description (col3)
							const qty = categoryData[j][2];  // Quantity (col4)
							const uom = categoryData[j][3];  // UOM (col5)

							// Find the node with matching ID
							let matchingNode;
							gridApi.forEachNode(function (node) {
								if (node.data && node.data.id === rowId) {
									matchingNode = node;
								}
							});

							if (!matchingNode) continue;

							// Check for empty or incomplete values
							const isDescEmpty = !desc;
							const isQtyEmpty = !qty;
							const isUomEmpty = !uom;

							// Highlight empty cells with red borders
							if ((desc && isQtyEmpty) || (desc && isUomEmpty) ||
								(qty && isDescEmpty) || (qty && isUomEmpty) ||
								(uom && isDescEmpty) || (uom && isQtyEmpty)) {

								hasEmptyCells = true;

								// Apply red border to empty cells
								if (isDescEmpty) {
									gridApi.refreshCells({
										rowNodes: [matchingNode],
										columns: ['col3'],
										force: true
									});

									// Use the AG Grid API to get the cell and apply styling
									const cellElement = document.querySelector(`.ag-row[row-id="${matchingNode.rowIndex}"] .ag-cell[col-id="col3"]`);
									if (cellElement) {
										cellElement.style.border = "1px solid red";
									}
								}

								if (isQtyEmpty) {
									gridApi.refreshCells({
										rowNodes: [matchingNode],
										columns: ['col4'],
										force: true
									});

									const cellElement = document.querySelector(`.ag-row[row-id="${matchingNode.rowIndex}"] .ag-cell[col-id="col4"]`);
									if (cellElement) {
										cellElement.style.border = "1px solid red";
									}
								}

								if (isUomEmpty) {
									gridApi.refreshCells({
										rowNodes: [matchingNode],
										columns: ['col5'],
										force: true
									});

									const cellElement = document.querySelector(`.ag-row[row-id="${matchingNode.rowIndex}"] .ag-cell[col-id="col5"]`);
									if (cellElement) {
										cellElement.style.border = "1px solid red";
									}
								}
							}

							// Validate the data and show error if needed
							if ((desc && qty && isUomEmpty) ||
								(uom && qty && isDescEmpty) ||
								(desc && uom && isQtyEmpty)) {
								Swal.fire({
									title: 'Data is INCOMPLETE',
									text: `Please complete the data for type ${categoryType} at row ${j + 1}. Check DESCRIPTION, QTY, and UOM.`,
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							}
							else if (desc && (isQtyEmpty || isUomEmpty)) {
								Swal.fire({
									title: 'Data is INCOMPLETE',
									text: `Please complete the data for DESCRIPTION "${desc}" in type ${categoryType}. QTY and UOM are required.`,
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (qty && (isDescEmpty || isUomEmpty)) {
								Swal.fire({
									title: 'Data is INCOMPLETE',
									text: `Please complete the data for QTY "${qty}" in type ${categoryType}. DESCRIPTION and UOM are required.`,
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (uom && (isQtyEmpty || isDescEmpty)) {
								Swal.fire({
									title: 'Data is INCOMPLETE',
									text: `Please complete the data for UOM "${uom}" in type ${categoryType}. DESCRIPTION and QTY are required.`,
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							}
						}
					}

					var formData = new FormData();
					formData.append("finalData", JSON.stringify(finalData));
					formData.append("sonum", JSON.stringify(sonum));
					formData.append("itm", JSON.stringify(itm));
					formData.append("encl_move", JSON.stringify(encl_move));
					formData.append("gen_move", JSON.stringify(gen_move));
					formData.append("control_num", JSON.stringify(control_num));
					formData.append("partial_quantity", JSON.stringify(partial_quantity));
					formData.append("set_qty", JSON.stringify(set_qty));

					$.ajax({
						type: "POST",
						url: "process_fhm/tmp_tbl_insert.php",
						data: formData,
						contentType: false,
						processData: false,
						success: function (response) {
							const res = JSON.parse(response);
							if (res.status === "success") {
								Swal.fire({
									title: 'Success!',
									text: 'Data sent successfully!',
									icon: 'success'
								}).then(() => {
									location.reload();
								});
							} else {
								if (res.type === "quantity_exceeded") {
									// Format the exceeded items message
									let errorMessage = "Quantity exceeded for the following components under Item No." + res.items[0].item_number + ":\n\n";
									res.items.forEach(item => {
										errorMessage += `- ${item.description}:\n`;
										errorMessage += `  Required: ${item.required.toFixed(2)}\n`;
										errorMessage += `  Current: ${item.current.toFixed(2)}\n`;
										errorMessage += `  Excess: ${item.excess.toFixed(2)}\n\n`;
									});

									Swal.fire({
										title: 'Quantity Exceeded',
										html: errorMessage.replace(/\n/g, '<br>'),
										icon: 'error',
										customClass: {
											popup: 'swal-wide',
											content: 'text-left'
										},
										width: '600px'
									});
								} else {
									Swal.fire({
										title: 'Error!',
										text: res.message,
										icon: 'error'
									});
								}
							}
						},
						error: function (xhr, status, error) {
							// Capture the error message sent from the PHP script
							const errorMessage = xhr.responseText ? xhr.responseText : "An unexpected error occurred.";

							Swal.fire({
								title: 'Error!',
								text: errorMessage,
								icon: 'error'
							});

							console.log("Error sending data:", error);
						}
					});
				});

				$("#tbl_update").on("click", function () {

					var categoryFound = false;
					var categoryOut = [];
					var extractedOut = [];
					var extractedData = [];
					var extractedNone = [];
					var finalData = []; // Array for ordered data

					var allRowData = [];
					gridApi.forEachNode(function (node) {
						if (node.group) return; // Skip group nodes
						allRowData.push(node.data);
					});

					allRowData.forEach(function (rowData) {
						if (rowData.col2 === "CATEGORY:") {
							categoryFound = true;
						} else if (!categoryFound && (rowData.col2 === "" && (rowData.col3 !== "" || rowData.col4 !== "" || rowData.col5 !== "" || rowData.col6 !== ""))) {
							categoryOut.push([
								rowData.id,
								rowData.col3 === "" ? null : rowData.col3,
								rowData.col4 === "" ? null : rowData.col4,
								rowData.col5 === "" ? null : rowData.col5,
								rowData.col6 === "" ? null : rowData.col6,
								rowData.col7 === "" ? null : rowData.col7
							]);
						}
					});

					if (categoryOut.length > 0) {
						var cat_out = {
							type: "OUT",
							category: "OUT",
							data: categoryOut
						};
						extractedOut.push(cat_out);
						finalData.push(cat_out); // Maintain order
					}

					categoryFound = false;
					var cut_none = false;

					for (var i = 0; i < allRowData.length; i++) {
						var rowData = allRowData[i];
						if (rowData.col2 === "CATEGORY:") {
							if (!rowData.col3 || rowData.col3.trim() === "") {
								Swal.fire({
									title: 'CATEGORY is empty',
									text: 'Please input a category or set the type to null.',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							}

							var category = [];
							for (var j = i + 1; j < allRowData.length; j++) {
								var rowData2 = allRowData[j];
								if (rowData2.col2 === "CATEGORY:") {
									break;
								}
								if (rowData2.col2 !== "" || rowData2.col3 !== "" || rowData2.col4 !== "" || rowData2.col5 !== "" || rowData2.col6 !== "") {
									category.push([
										rowData2.id,
										rowData2.col3 === "" ? null : rowData2.col3,
										rowData2.col4 === "" ? null : rowData2.col4,
										rowData2.col5 === "" ? null : rowData2.col5,
										rowData2.col6 === "" ? null : rowData2.col6,
										rowData2.col7 === "" ? null : rowData2.col7
									]);
								} else {
									cut_none = true;
									break;
								}
							}

							if (category.length > 0) {
								var cat_data = {
									type: "CATEGORY",
									category: rowData.col3,
									data: category
								};
								extractedData.push(cat_data);
								finalData.push(cat_data); // Maintain order
							}

							if (cut_none) {
								var categoryNone = [];
								for (var k = j + 1; k < allRowData.length; k++) {
									var rowData3 = allRowData[k];
									if (rowData3.col2 === "CATEGORY:") {
										break;
									}
									if (rowData3.col3 !== "" || rowData3.col4 !== "" || rowData3.col5 !== "" || rowData3.col6 !== "") {
										categoryNone.push([
											rowData3.id,
											rowData3.col3 === "" ? null : rowData3.col3,
											rowData3.col4 === "" ? null : rowData3.col4,
											rowData3.col5 === "" ? null : rowData3.col5,
											rowData3.col6 === "" ? null : rowData3.col6,
											rowData3.col7 === "" ? null : rowData3.col7
										]);
									}
								}
								if (categoryNone.length > 0) {
									var cat_none = {
										type: "NONE",
										category: "NONE",
										data: categoryNone
									};
									extractedNone.push(cat_none);
									finalData.push(cat_none); // Maintain order
								}
							}
						}
					}

					console.log(finalData);

					//STARTING HERE THE DATA FROM THE FORM
					var sonum = $("#so_number_update").val();
					var itm = $("#item_number_update").val();
					var control_num = $("#control_num_update").val();
					var encl_move = $("#encl_update").val();
					var gen_move = $("#gen_remarks_update").val();
					var partial_quantity = $("#partial_qty_update").val();
					var set_qty = $("#set_quantity").val();

					var selectedSoNumber = document.querySelector('input[name="selected-so"]:checked');
					var row = selectedSoNumber.closest('tr');
					var header_id = row.cells[8].innerText.trim();

					if (finalData.length === 0) {
						Swal.fire({
							title: 'No Table Data',
							text: 'Input any data to proceed. There is no current data in the table below.',
							icon: 'error',
							confirmButtonText: 'OK'
						});
						return;
					} else if (sonum === "" || sonum === null) {
						Swal.fire({
							title: 'So Number is empty',
							text: 'The So Number is required to proceed. Please select a So Number.',
							icon: 'error',
							confirmButtonText: 'OK'
						});
						return;
					} else if (control_num === "" || control_num === null) {
						Swal.fire({
							title: 'Control Number is empty',
							text: 'The Control Number is required to proceed.',
							icon: 'error',
							confirmButtonText: 'OK'
						});
						return;
					} else if (partial_quantity === "" || isNaN(partial_quantity)) {
						Swal.fire({
							title: 'Invalid Partial Quantity',
							text: 'Partial Quantity is required and should be a number.',
							icon: 'error',
							confirmButtonText: 'OK'
						});
						return;
					}
					else if (isNaN(set_qty) || set_qty === "") {
						$("#set_quantity").css("border", "1px solid red");
						Swal.fire({
							title: 'Invalid Set Quantity',
							text: 'Set Quantity is required and should be a number.',
							icon: 'error',
							confirmButtonText: 'OK'
						})
					} else {
						$("#set_quantity").css("border", "1px solid #ced4da");
					}

					// Validate finalData
					for (let i = 0; i < finalData.length; i++) {
						const category = finalData[i]; // Current category object
						const categoryType = category.type; // e.g., "CATEGORY", "OUT", or "NONE"
						const categoryData = category.data; // Array of data rows

						for (let j = 0; j < categoryData.length; j++) {
							const rowId = categoryData[j][0]; // Get the row ID
							const desc = categoryData[j][1]; // Description (col3)
							const qty = categoryData[j][2];  // Quantity (col4)
							const uom = categoryData[j][3];  // UOM (col5)

							// Find the node with matching ID
							let matchingNode;
							gridApi.forEachNode(function (node) {
								if (node.data && node.data.id === rowId) {
									matchingNode = node;
								}
							});

							if (!matchingNode) continue;

							// Check for empty or incomplete values
							const isDescEmpty = !desc;
							const isQtyEmpty = !qty;
							const isUomEmpty = !uom;

							// Highlight empty cells with red borders
							if ((desc && isQtyEmpty) || (desc && isUomEmpty) ||
								(qty && isDescEmpty) || (qty && isUomEmpty) ||
								(uom && isDescEmpty) || (uom && isQtyEmpty)) {

								hasEmptyCells = true;

								// Apply red border to empty cells
								if (isDescEmpty) {
									gridApi.refreshCells({
										rowNodes: [matchingNode],
										columns: ['col3'],
										force: true
									});

									// Use the AG Grid API to get the cell and apply styling
									const cellElement = document.querySelector(`.ag-row[row-id="${matchingNode.rowIndex}"] .ag-cell[col-id="col3"]`);
									if (cellElement) {
										cellElement.style.border = "1px solid red";
									}
								}

								if (isQtyEmpty) {
									gridApi.refreshCells({
										rowNodes: [matchingNode],
										columns: ['col4'],
										force: true
									});

									const cellElement = document.querySelector(`.ag-row[row-id="${matchingNode.rowIndex}"] .ag-cell[col-id="col4"]`);
									if (cellElement) {
										cellElement.style.border = "1px solid red";
									}
								}

								if (isUomEmpty) {
									gridApi.refreshCells({
										rowNodes: [matchingNode],
										columns: ['col5'],
										force: true
									});

									const cellElement = document.querySelector(`.ag-row[row-id="${matchingNode.rowIndex}"] .ag-cell[col-id="col5"]`);
									if (cellElement) {
										cellElement.style.border = "1px solid red";
									}
								}
							}

							// Validate the data and show error if needed
							if ((desc && qty && isUomEmpty) ||
								(uom && qty && isDescEmpty) ||
								(desc && uom && isQtyEmpty)) {
								Swal.fire({
									title: 'Data is INCOMPLETE',
									text: `Please complete the data for type ${categoryType} at row ${j + 1}. Check DESCRIPTION, QTY, and UOM.`,
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							}
							else if (desc && (isQtyEmpty || isUomEmpty)) {
								Swal.fire({
									title: 'Data is INCOMPLETE',
									text: `Please complete the data for DESCRIPTION "${desc}" in type ${categoryType}. QTY and UOM are required.`,
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (qty && (isDescEmpty || isUomEmpty)) {
								Swal.fire({
									title: 'Data is INCOMPLETE',
									text: `Please complete the data for QTY "${qty}" in type ${categoryType}. DESCRIPTION and UOM are required.`,
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (uom && (isQtyEmpty || isDescEmpty)) {
								Swal.fire({
									title: 'Data is INCOMPLETE',
									text: `Please complete the data for UOM "${uom}" in type ${categoryType}. DESCRIPTION and QTY are required.`,
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							}
						}
					}

					var formData = new FormData();
					formData.append("cat_data", JSON.stringify(cat_data));
					formData.append("cat_none", JSON.stringify(cat_none));
					formData.append("cat_out", JSON.stringify(cat_out));
					formData.append("sonum", JSON.stringify(sonum));
					formData.append("itm", JSON.stringify(itm));
					formData.append("encl_move", JSON.stringify(encl_move));
					formData.append("gen_move", JSON.stringify(gen_move));
					formData.append("control_num", JSON.stringify(control_num));
					formData.append("partial_quantity", JSON.stringify(partial_quantity));
					formData.append("header_id", JSON.stringify(header_id));
					formData.append("finalData", JSON.stringify(finalData));
					formData.append("set_qty", JSON.stringify(set_qty));
					$.ajax({
						type: "POST",
						url: "process_fhm/tmp_tbl_update.php",
						data: formData,
						contentType: false,
						processData: false,
						success: function (response) {
							let res = JSON.parse(response);
							if (res.status === "success") {
								Swal.fire({
									title: 'Success!',
									text: 'Data updated successfully!',
									icon: 'success'
								}).then(() => {
									location.reload();
								});
							} else {
								if (res.type === "quantity_exceeded") {
									// Format the exceeded items message
									let errorMessage = "Quantity exceeded for the following components under Item No. " + itm + ":\n\n";
									res.items.forEach(item => {
										errorMessage += `- ${item.description}:\n`;
										errorMessage += `  Required: ${typeof item.required === 'number' ? item.required.toFixed(2) : item.required}\n`;
										errorMessage += `  Current: ${item.current.toFixed(2)}\n`;
										errorMessage += `  Excess: ${item.excess.toFixed(2)}\n\n`;
									});
									Swal.fire({
										title: 'Quantity Exceeded',
										html: errorMessage.replace(/\n/g, '<br>'),
										icon: 'error',
										customClass: {
											popup: 'swal-wide',
											content: 'text-left'
										},
										width: '600px'
									});
								} else {
									Swal.fire({
										title: 'Error!',
										text: res.message,
										icon: 'error'
									});
								}
							}
						},
						error: function (xhr, status, error) {
							console.log("Error sending data:", error);
						}
					});
				});

				var gridApi; // Global variable for gridApi

				// Document ready function for initial setup
				$(document).ready(function () {
					// Check if the table is empty or has no selections
					var itemsSelected = false; // Set this based on your logic

					if (!itemsSelected) {
						$("#missing-table-form tbody").html("<tr><td colspan='7' style='text-align:center;'>No items selected</td></tr>");
						$("#lacking-table-form tbody").html("<tr><td colspan='7' style='text-align:center;'>No items selected</td></tr>");
					}

					// Add a "Select All" checkbox in the header
					$('<th style="text-align: center;"><input type="checkbox" id="check-select-all" /></th>').insertBefore($('#missing-table-form thead tr th:first'));
					$('<th style="text-align: center;"><input type="checkbox" id="check-select-all-lacking" /></th>').insertBefore($('#lacking-table-form thead tr th:first'));

					// Handle "Select All" checkbox functionality
					$("#check-select-all").click(function () {
						$("input[name='selected-missing']").prop('checked', $(this).prop('checked'));
					});

					// Handle "Select All" checkbox functionality for lacking table
					$("#check-select-all-lacking").click(function () {
						$("input[name='selected-lacking']").prop('checked', $(this).prop('checked'));
					});
				});

				// Modify the existing click handler to include missing and lacking data retrieval
				$("#retrieve_update").on("click", function () {
					$("#tbl_save").prop("disabled", true);
					$("#so_submit").prop("disabled", true);
					$("#tbl_update").prop("disabled", false);
					$("#add-row-btn").prop("disabled", false);
					$("#delete-row-btn").prop("disabled", false);

					gridApi.refreshCells();

					// Get selected SO information
					var sonum = $("#so_number_update").val();
					var itm = $("#item_number_update").val();
					var selectedSoNumber = document.querySelector('input[name="selected-so"]:checked');

					if (!selectedSoNumber) {
						Swal.fire({
							title: 'Error',
							text: 'Please select SO first.',
							icon: 'error'
						});
						return;
					}

					var row = selectedSoNumber.closest('tr');
					var header_id = row.cells[8].innerText.trim();

					// Load missing items data
					$.ajax({
						url: 'process_fhm/get_missing_items.php',
						type: 'POST',
						data: {
							so_number: sonum,
							item_number: itm,
							iph_id: header_id
						},
						success: function (response) {
							// Since the PHP returns HTML directly, just insert it into the table
							$("#missing-table-form tbody").html(response);

							// Reset the "Select All" checkbox state
							$("#check-select-all").prop('checked', false);

							// Count the number of data rows (excluding "No missing items found" row)
							var missingCount = $("#missing-table-form tbody tr").not(":has(td[colspan])").length;

							// Update the tab title with count
							if (missingCount > 0) {
								$("#missing-link").html("MISSING MATERIALS <span style='color:red;'>(" + missingCount + ")</span>");
							} else {
								$("#missing-link").html("MISSING MATERIALS");
							}
						},
						error: function (xhr, status, error) {
							console.error("Error fetching missing items data:", error);
							$("#missing-table-form tbody").html("<tr><td colspan='7' class='text-center'>Error loading data</td></tr>");
							$("#missing-link").html("MISSING MATERIALS");
						}
					});

					// Load lacking items data
					$.ajax({
						url: 'process_fhm/get_lacking_items.php',
						type: 'POST',
						data: {
							so_number: sonum,
							item_number: itm,
							iph_id: header_id
						},
						success: function (response) {
							// Since the PHP returns HTML directly, just insert it into the table
							$("#lacking-table-form tbody").html(response);

							// Reset the "Select All" checkbox state
							$("#check-select-all-lacking").prop('checked', false);

							// Count the number of data rows (excluding "No lacking items found" row)
							var lackingCount = $("#lacking-table-form tbody tr").not(":has(td[colspan])").length;

							// Update the tab title with count
							if (lackingCount > 0) {
								$("#lacking-link").html("LACKING MATERIALS <span style='color:red;'>(" + lackingCount + ")</span>");
							} else {
								$("#lacking-link").html("LACKING MATERIALS");
							}
						},
						error: function (xhr, status, error) {
							console.error("Error fetching lacking items data:", error);
							$("#lacking-table-form tbody").html("<tr><td colspan='7' class='text-center'>Error loading data</td></tr>");
							$("#lacking-link").html("LACKING MATERIALS");
						}
					});

					function triggerLogic(attempt) {
						var sonum = $("#so_number_update").val();
						var itm = $("#item_number_update").val();
						var selectedSoNumber = document.querySelector('input[name="selected-so"]:checked');

						if (!selectedSoNumber) {
							Swal.fire({
								title: 'Error',
								text: 'Please select SO first.',
								icon: 'error'
							});
							return;
						}

						var row = selectedSoNumber.closest('tr');
						var header_id = row.cells[8].innerText.trim();

						$.ajax({
							url: 'process_fhm/getComponents.php',
							type: 'POST',
							data: {
								so_number: sonum,
								item_number: itm,
								iph_id: header_id
							},
							success: function (response) {
								var data = JSON.parse(response);
								var descriptions = data.descriptions || [];

								gridApi.getColumnDef('col2').editable = true;
								gridApi.getColumnDef('col3').editable = true;

								if (gridApi) {
									gridApi.forEachNode(function (node) {
										if (node.data.col2 !== "NAME:" && node.data.col2 !== "DESC:" && node.data.col2 !== "TYPE:") {
											node.setDataValue('col1', '');
											node.setDataValue('col3', '');
											node.setDataValue('col4', '');
											node.setDataValue('col5', '');
											node.setDataValue('col6', '');
											node.setDataValue('col7', '');
											node.setDataValue('col9', '');
										}
									});

									gridApi.forEachNode(function (node) {
										if (node.data.col2 === "CATEGORY:") {
											node.setDataValue('col2', '');
										}
									});

									var rowIndex = 1;
									var lastCategory = '';

									// First, display the enclosure type, qty_completed, and ium in the first row
									if (data.enc_type && data.qty_completed && data.ium) {
										gridApi.forEachNode(function (node) {
											if (node.data.id === rowIndex) {
												node.setDataValue('col1', itm);
												node.setDataValue('col2', '');
												node.setDataValue('col3', data.enc_type || '');
												node.setDataValue('col4', data.enc_type_count || '');
												node.setDataValue('col5', data.ium || '');
											}
										});
										rowIndex++;
									}

									descriptions.forEach(function (descData) {
										var category = descData.category;
										var description = descData.description;
										var desc_qty = descData.desc_qty;
										var uom = descData.uom;
										var remarks = descData.remarks;
										var id = descData.id;
										var cat_id = descData.category_id;
										var itm_num = descData.item_number;

										if (cat_id === '0' && category !== lastCategory) {
											gridApi.forEachNode(function (node) {
												if (node.data.id === rowIndex) {
													node.setDataValue('col2', '');
													node.setDataValue('col3', '');
												}
											});
											lastCategory = category;
											rowIndex++;
										} else if (category && category !== lastCategory) {
											gridApi.forEachNode(function (node) {
												if (node.data.id === rowIndex) {
													node.setDataValue('col2', 'CATEGORY:');
													node.setDataValue('col3', category);
												}
											});
											lastCategory = category;
											rowIndex++;
										}

										gridApi.forEachNode(function (node) {
											if (node.data.id === rowIndex) {
												node.setDataValue('col3', description);
												node.setDataValue('col4', desc_qty || '');
												node.setDataValue('col5', uom || '');
												node.setDataValue('col6', remarks || '');
												node.setDataValue('col7', id);
											}
										});

										rowIndex++;

										if (rowIndex > 18 || rowIndex >= gridApi.getDisplayedRowCount()) {
											$("#add-new-row").click();

											setTimeout(function () {
												gridApi.refreshCells();
											}, 100);
										}
									});

									// Make columns non-editable after data is retrieved
									gridApi.getColumnDef('col2').editable = false;
									gridApi.getColumnDef('col3').editable = false;
									gridApi.getColumnDef('col4').editable = false;

									gridApi.refreshCells();
								} else {
									console.error("gridApi is not initialized.");
								}

								// Modified retry logic to trigger delete after second attempt
								if (attempt < 2) {
									setTimeout(function () {
										triggerLogic(attempt + 1);
									}, 500);
								} else if (attempt === 2) {
									// After second attempt is complete, trigger delete-row
									setTimeout(function () {
										$("#delete-row").click();
									}, 100);
								}
							},
							error: function (xhr, status, error) {
								console.error("Error fetching data: " + error);
							}
						});
					}

					triggerLogic(1);
				});

				$("#submit-report-to").on("click", function () {
					var reportTo = $("#report_to").val();
					var selectedMissingItems = [];
					var selectedLackingItems = [];

					$("#missing-table-form tbody tr").each(function () {
						var checkbox = $(this).find("input[id='selected-missing']");
						if (checkbox.prop("checked")) {
							var soNumber = $(this).attr("data-so-number");
							var itemNumber = $(this).find("td:eq(2)").text();
							var ctrlNum = $(this).find("td:eq(8)").text();
							var itemId = $(this).attr("data-item-id");

							selectedMissingItems.push({
								soNumber: soNumber,
								itemNumber: itemNumber,
								ctrlNum: ctrlNum,
								itemId: itemId
							});
						}
					});

					$("#lacking-table-form tbody tr").each(function () {
						var checkbox = $(this).find("input[id='selected-lacking']");
						if (checkbox.prop("checked")) {
							var soNumber = $(this).attr("data-so-number");
							var itemNumber = $(this).find("td:eq(2)").text();
							var ctrlNum = $(this).find("td:eq(9)").text();
							var itemId = $(this).attr("data-item-id");

							selectedLackingItems.push({
								soNumber: soNumber,
								itemNumber: itemNumber,
								ctrlNum: ctrlNum,
								itemId: itemId
							});
						}
					});

					if (selectedMissingItems.length === 0 && selectedLackingItems.length === 0) {
						alert("Please select at least one item to report.");
						return;
					}

					$.ajax({
						url: 'process_fhm/update_report_to.php',
						type: 'POST',
						data: {
							reportTo: reportTo,
							missingItems: JSON.stringify(selectedMissingItems),
							lackingItems: JSON.stringify(selectedLackingItems)
						},
						success: function (response) {
							var result = JSON.parse(response);
							if (result.status === "success") {
								if (selectedMissingItems.length > 0 && result.fpft_counts) {
									var confirmMessage = "The following items will be returned:<br><br>";

									result.fpft_counts.forEach(function (item) {
										confirmMessage += "SO #" + item.so_number + ", Item #" + item.item_number +
											" - " + item.fpft_count + " FPFT(s)<br>";
										confirmMessage += "Control Number(s): <br>" +
											item.fpft_numbers.join("<br>") + "<br><br>";
									});

									confirmMessage += "<br>Are you sure you want to return these items?";

									Swal.fire({
										title: 'Confirm Return to MFG',
										html: confirmMessage,
										icon: 'warning',
										showCancelButton: true,
										confirmButtonColor: '#3085d6',
										cancelButtonColor: '#d33',
										confirmButtonText: 'Yes, return them!',
										cancelButtonText: 'Cancel'
									}).then((result) => {
										if (result.isConfirmed) {
											alert("Report submitted successfully.");
											var header_id = $("#selected-header-id").val();
											var sonum = $("#so_number").val();
											var itm = $("#item_number").val();
											loadMissingItems(sonum, itm, header_id);
											loadLackingItems(sonum, itm, header_id);
											location.reload();
										}
									});
								} else {
									alert("Report submitted successfully.");
									var header_id = $("#selected-header-id").val();
									var sonum = $("#so_number").val();
									var itm = $("#item_number").val();
									loadMissingItems(sonum, itm, header_id);
									loadLackingItems(sonum, itm, header_id);
									location.reload();
								}
							} else {
								alert("Error submitting report: " + result.message);
							}
						},
						error: function (xhr, status, error) {
							console.error("Error updating report_to:", error);
							alert("Failed to submit report. Please try again.");
						}
					});
				});

				function loadMissingItems(sonum, itm, header_id) {
					$.ajax({
						url: 'process_fhm/get_missing_items.php',
						type: 'POST',
						data: {
							so_number: sonum,
							item_number: itm,
							iph_id: header_id
						},
						success: function (response) {
							$("#missing-table-form tbody").html(response);
							$("#check-select-all").prop('checked', false);

							var missingCount = $("#missing-table-form tbody tr").not(":has(td[colspan])").length;
							if (missingCount > 0) {
								$("#missing-link").html("MISSING MATERIALS <span style='color:red;'>(" + missingCount + ")</span>");
							} else {
								$("#missing-link").html("MISSING MATERIALS");
							}
						},
						error: function (xhr, status, error) {
							console.error("Error fetching missing items data:", error);
							$("#missing-table-form tbody").html("<tr><td colspan='7' class='text-center'>Error loading data</td></tr>");
							$("#missing-link").html("MISSING MATERIALS");
						}
					});
				}

				function loadLackingItems(sonum, itm, header_id) {
					$.ajax({
						url: 'process_fhm/get_lacking_items.php',
						type: 'POST',
						data: {
							so_number: sonum,
							item_number: itm,
							iph_id: header_id
						},
						success: function (response) {
							$("#lacking-table-form tbody").html(response);
							$("#check-select-all-lacking").prop('checked', false);

							var lackingCount = $("#lacking-table-form tbody tr").not(":has(td[colspan])").length;
							if (lackingCount > 0) {
								$("#lacking-link").html("LACKING MATERIALS <span style='color:red;'>(" + lackingCount + ")</span>");
							} else {
								$("#lacking-link").html("LACKING MATERIALS");
							}
						},
						error: function (xhr, status, error) {
							console.error("Error fetching lacking items data:", error);
							$("#lacking-table-form tbody").html("<tr><td colspan='7' class='text-center'>Error loading data</td></tr>");
							$("#lacking-link").html("LACKING MATERIALS");
						}
					});
				}

				// JavaScript part
				$("#get-components").on("click", function () {
					$("#tbl_update").prop("disabled", true);
					$("#add-row-btn").prop("disabled", true);
					$("#delete-row-btn").prop("disabled", false);

					var sonum = $("#so_number").val();
					var itm = $("#item_number").val();

					if (!sonum || !itm) {
						Swal.fire({
							title: 'Error!',
							text: 'Please select SO Number and Item Number first.',
							icon: 'error'
						});
						return;
					}

					function triggerLogic(attempt) {
						$.ajax({
							url: 'process_fhm/get_boc_comp.php',
							type: 'POST',
							data: {
								so_number: sonum,
								item_number: itm,
							},
							success: function (response) {
								try {
									var data = JSON.parse(response);
									var enclosures = data.enclosures || [];
									var descriptions = data.descriptions || [];

									if (enclosures.length === 0 && descriptions.length === 0) {
										Swal.fire({
											title: 'No data retrieved!',
											icon: 'error'
										});
										return;
									}

									if (gridApi) {
										// Clear grid values
										gridApi.forEachNode(function (node) {
											if (node.data.col2 !== "NAME:" && node.data.col2 !== "DESC:" && node.data.col2 !== "TYPE:") {
												node.setDataValue('col1', '');
												node.setDataValue('col2', '');
												node.setDataValue('col3', '');
												node.setDataValue('col4', '');
												node.setDataValue('col5', '');
												node.setDataValue('col6', '');
												node.setDataValue('col9', '');
											}
										});

										var rowIndex = 1;
										var lastCategory = '';
										var itemNumbers = [];

										// Track all unique item numbers from both enclosures and descriptions
										enclosures.forEach(function (encl) {
											var itm_num = encl.item_number || '';
											if (!itemNumbers.includes(itm_num)) {
												itemNumbers.push(itm_num);
											}
										});

										descriptions.forEach(function (desc) {
											var itm_num = desc.item_number || '';
											if (!itemNumbers.includes(itm_num)) {
												itemNumbers.push(itm_num);
											}
										});

										// Process each item number
										itemNumbers.forEach(function (itemNumber) {
											// First display enclosures for this item number
											var itemEnclosures = enclosures.filter(encl => encl.item_number === itemNumber);

											itemEnclosures.forEach(function (encl) {
												var bom_description = encl.bom_description || '';
												var bom_qty = encl.bom_qty || '';
												var itm_num = encl.item_number || '';

												gridApi.forEachNode(function (node) {
													if (node.data.id === rowIndex) {
														node.setDataValue('col1', itm_num);
														node.setDataValue('col2', '');
														node.setDataValue('col3', bom_description);
														node.setDataValue('col4', bom_qty);
														node.setDataValue('col5', data.ium ? data.ium.toUpperCase() : '');
														node.setDataValue('col9', itm_num);
													}
												});
												rowIndex++;
											});

											// Then display BOC descriptions for this item number
											var itemDescriptions = descriptions.filter(desc => desc.item_number === itemNumber);
											lastCategory = ''; // Reset category for each item number

											itemDescriptions.forEach(function (descData) {
												var description = descData.boc_description || '';
												var desc_qty = descData.desc_qty || '';
												var boc_section = descData.boc_section || '';
												var itm_num = descData.item_number || '';

												// Handle category headers
												if (boc_section === 'Null' && boc_section !== lastCategory) {
													gridApi.forEachNode(function (node) {
														if (node.data.id === rowIndex) {
															node.setDataValue('col1', '');
															node.setDataValue('col2', '');
															node.setDataValue('col3', '');
														}
													});
													rowIndex++;
												} else if (boc_section && boc_section !== lastCategory) {
													gridApi.forEachNode(function (node) {
														if (node.data.id === rowIndex) {
															node.setDataValue('col1', '');
															node.setDataValue('col2', 'CATEGORY:');
															node.setDataValue('col3', boc_section);
														}
													});
													lastCategory = boc_section;
													rowIndex++;
												}

												// Add the description row
												gridApi.forEachNode(function (node) {
													if (node.data.id === rowIndex) {
														node.setDataValue('col2', '');
														node.setDataValue('col3', description);
														node.setDataValue('col4', desc_qty);
														if (desc_qty === '1') {
															node.setDataValue('col5', 'PC');
														} else {
															node.setDataValue('col5', 'PCS');
														}
														node.setDataValue('col9', itm_num);
													}
												});
												rowIndex++;

												// Add new rows if needed
												if (rowIndex > 18 || rowIndex >= gridApi.getDisplayedRowCount()) {
													$("#add-new-row").click();
													setTimeout(function () {
														gridApi.refreshCells();
													}, 100);
												}
											});
										});

										// Make columns non-editable after data is retrieved
										gridApi.getColumnDef('col2').editable = false;
										gridApi.getColumnDef('col3').editable = false;
										gridApi.getColumnDef('col4').editable = false;

										gridApi.refreshCells();
									} else {
										console.error("gridApi is not initialized.");
									}

									// Modified retry logic to trigger delete after second attempt
									if (attempt < 2) {
										setTimeout(function () {
											triggerLogic(attempt + 1);
										}, 500);
									} else if (attempt === 2) {
										// After second attempt is complete, trigger delete-row
										setTimeout(function () {
											$("#delete-row").click();
										}, 100);
									}
								} catch (error) {
									console.error("Error parsing response: ", error);
								}
							},
							error: function (xhr, status, error) {
								console.error("Error fetching data: " + error);
							}
						});
					}

					triggerLogic(1);
				});

			});// tbl_save


		</script>

		<!--End-breadcrumbs-->


		<!--end-main-container-part-->

		<!--Footer-part-->

		<div class="row-fluid">
			<div id="footer" class="span12"><a href="#">Fujihaya Electric </a> </div>
		</div>

		<!--end-Footer-part-->
		<script src="js/jquery.uniform.js"></script>
		<script src="js/jquery.min.js"></script> <!-- -->
		<script src="js/jquery.ui.custom.js"></script>
		<script src="js/bootstrap.min.js"></script>
		<script src="js/jquery.uniform.js"></script>
		<script src="js/select2.min.js"></script>
		<script src="js/jquery.dataTables.min.js"></script>
		<script src="js/matrix.js"></script>
		<script src="js/matrix.tables.js"></script>
		<script src="js/notification.js"></script>
		<script src="js/main_viewing.js"></script>

		<?php

} else {
	header("location:../index.php");
}
?>

</body>

</html>