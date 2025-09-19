<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "qa") {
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
	<script src="https://unpkg.com/ag-grid-community/dist/ag-grid-community.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/ag-grid-community/dist/ag-grid-community.min.js"></script>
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
			#table-form .checker {
				opacity: 0;
			}

			.checker {
				opacity: 1;
			}

			.ag-range-selection-border-style {
				background: green !important;
			}

			#selected-so,
			#partial-radio {
				margin: 1%;
			}

			#form1 {
				margin: 3px;
				margin-left: 46%;
				width: 400px;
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
									<li class="active"><a id="#insert-link" data-toggle="tab" href="#tab1">...</a>
									</li>
									<!-- onclick="location.hash='#tab1'"> -->
									<!-- <li><a data-toggle="tab" href="#tab2" >UPDATE</a></li>onclick="location.hash='#tab2'" TO RWMOVW-->
								</ul>
							</div>
							<div class="widget-content">
								<div id="tab1" class="tab-pane active">
									<div id="form-tab1">
										<form action="" method="post" class="form-horizontal">
											<div class="control-group">
												<label class="control-label">SELECT SO NUMBER :</label>
												<div class="controls">
													<!--DO NOT REMOVE FOR TO CHANGE THE PATTERN LATER-->
													<!--		<select name="so_number" id="so_number" class="span10">
												<option value="">----------------------------------</option>
												<?php
												/*
																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																					require_once 'class/So.fhm.php';
																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																					SoNumber::activateCon($con);
																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																					//$so = SoNumber::so();
																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																					$so_item = SoNumber::SoWItem();
																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																					foreach ($so_item as $soi) {
																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																					*/
												?>
													<option value="<?php // echo $soi; ?>"><?php // echo $soi; ?></option>
										   <?php
										   //}
									   	?>

													</select> -->
													<select name="so_number" id="so_number" class="span10"
														onchange="filterPartialTable()">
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
													</select>
												</div>
											</div>
											<div style="display: none;">
												<div class="control-group">
													<label class="control-label">PROJECT NAME</label>
													<div class="controls">
														<span class="add-on bg_lg"></span><input type="text"
															id="project_name" class="span10" name="project_name" readonly />
													</div>
												</div>
												<div class="control-group">
													<label class="control-label">CUSTOMER NAME</label>
													<div class="controls">
														<span class="add-on bg_lg"></span><input type="text" id="cust_name"
															class="span10" name="cust_name" readonly />
													</div>
												</div>
											</div>
											<!-- remove later -->
											<!--<input type="checkbox" class="ui-checkbox">-->
											<div class="control-group">
												<label class="control-label">SELECT ITEM NUMBER :</label>
												<div class="controls">
													<select name="item_number" id="item_number" class="span10">
														<!--<option value=""></option>-->
														<!-- this will render based on the script-->
													</select>
												</div>
											</div>

											<div class="control-group">
												<label class="control-label">SELECT CONTROL NUMBER :</label>
												<div class="controls">
													<select name="control_num" id="control_num" class="span10">
														<option value="">Select Control Number</option>
														<!-- this will render based on the script-->
													</select>
												</div>
											</div>

											<div class="control-group" style="display: none;">
												<label class="control-label">ENCLOSURE :</label>
												<div class="controls">
													<input type="text" name="encl" id="encl" class="span10" readonly>
												</div>
											</div>

											<div class="control-group" style="display: none;">
												<label class="control-label">GENERAL REMARKS :</label>
												<div class="controls">
													<textarea type="text" name="gen_remarks" id="gen_remarks" class="span10"
														maxlength="1000"
														oninput="this.value = this.value.substring(0, 1000);"
														readonly></textarea>

													<div id="char_count" style="color: red; font-size: 12px"></div>
												</div>
											</div>

											<div class="control-group" style="display: none;">
												<label class="control-label" id="partial_qty_label">QUANTITY:
												</label>
												<div class="controls">
													<input type="text" name="partial_qty" id="partial_qty" class="span10"
														readOnly></input>
												</div>
											</div>

											<div class="form-actions">
												<!-- <button type="button" id="test_fpft" name="test_fpft"
													class="btn btn-primary btn-sub-1">TEST FPFT
												</button> -->
											</div>
											<p id="errorlogs"></p>
										</form>
									</div>
									<!-- both for tab switching -->
								</div>

								<!-- both for tab switching -->




								<div id="tab2" class="tab-pane">
									<div id="form-tab2" class="form-container" style="display: none;">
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
													</select>
												</div>
											</div>
											<div class="control-group" style="display: none;">
												<label class="control-label">PROJECT NAME</label>
												<div class="controls">
													<span class="add-on bg_lg"></span><input type="text"
														id="project_name_update" class="span10" name="project_name"
														readonly />
												</div>
											</div>
											<div class="control-group" style="display: none;">
												<label class="control-label">CUSTOMER NAME</label>
												<div class="controls">
													<span class="add-on bg_lg"></span><input type="text"
														id="cust_name_update" class="span10" name="cust_name" readonly />
												</div>
											</div>
											<!-- remove later -->
											<!--<input type="checkbox" class="ui-checkbox">-->
											<div class="control-group" style="display: none;">
												<label class="control-label">SELECT ITEM NUMBER :</label>
												<div class="controls">
													<span class="add-on bg_lg"></span><input type="text"
														id="item_number_update" class="span10" name="item_number_update"
														readonly />
												</div>
											</div>

											<div class="control-group" style="display: none;">
												<label class="control-label">FPFT CONTROL NUMBER :</label>
												<div class="controls">
													<input type="text" name="control_num" id="control_num_update"
														class="span10" readonly>
												</div>
											</div>

											<div class="control-group" style="display: none;">
												<label class="control-label">ENCLOSURE :</label>
												<div class="controls">
													<input type="text" name="encl" id="encl_update" class="span10" readOnly>
												</div>
											</div>

											<div class="control-group" style="display: none;">
												<label class="control-label">GENERAL REMARKS :</label>
												<div class="controls">
													<textarea type="text" name="gen_remarks" id="gen_remarks_update"
														class="span10" maxlength="1000"
														oninput="this.value = this.value.substring(0, 1000);"></textarea>
												</div>
											</div>

											<div class="control-group" style="display: none;">
												<label class="control-label">QUANTITY: </label>
												<div class="controls">
													<input type="text" name="partial_qty_update" id="partial_qty_update"
														class="span10" readOnly>
												</div>
											</div>

											<div class="form-actions">
												<button type="button" id="retrieve-btn-update" name="retrieve-btn-update"
													class="btn btn-primary btn-sub-1">Retrieve Missing Materials</button>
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
							<div class="widget-content" style="height: 100px;">
								<button id="add-row-btn" class="btn btn-primary"><i class="icon icon-plus"></i> Add
									Row</button>
								<button id="delete-row-btn" class="btn btn-danger"><i class="icon icon-trash"></i> Delete
									Row</button>
								<button id="tbl_save" class="btn btn-success"><i class="icon icon-check"></i>
									Save
									Table</button>
								<button id="check_save" class="btn btn-success" style="display: none;"><i
										class="icon icon-check"></i>
									Save
									Table</button>
								<button id="add-new-row" class="btn" style="display: none;"><i class="icon icon-trash"></i>
									Add Row</button>
								<button id="delete-row" class="btn" style="display: none;">
									Delete Row</button>
								<br><br><br><br>
								<!-- <div class="control-group">
									<label class="control-label">REPORT MISSING MATERIALS TO :</label>
									<div class="controls">
										<select name="report_to" id="report_to" class="span10">
											<option value="mfg">MFG</option>
											<option value="tsd">TSD</option>
											<option value="delivery">DELIVERY</option>
										</select>
										<button id="submit-report-to" class="btn btn-primary" style="margin-left: 10px;"><i
												class="icon icon-check"></i> SUBMIT </button>
									</div>
								</div> -->
							</div>
						</div>
					</div>


					<!-- <div class="span7"> -->
					<div class="widget-box" style="height: 410px; margin-top: 6px;">
						<div class="widget-title">
							<ul class="nav nav-tabs">
								<li class="active">
									<a data-toggle="tab" href="#partial-tab">List of Missing Materials</a>
								</li>
								<li>
									<a data-toggle="tab" href="#test-tab" onclick="location.hash='#test-tab'">Update
										Missing Materials</a>
								</li>
								<!-- Search Box -->
								<div class="form-outline" data-mdb-input-init>
									<input type="search" id="form1" class="form-control" placeholder="SEARCH... "
										aria-label="Search" oninput="searchControlNumber(this.value)" />
								</div>
							</ul>
						</div>


						<div class="widget-content" style="height: 300px; overflow-y: scroll;">

							<div class="tab-content">
								<div class="tab-pane active" id="partial-tab">
									<table id="control-table" class="table table-bordered">
										<thead>
											<tr>
												<th>SO Number</th>
												<th>Item Number</th>
												<th>Control Number</th>
												<th>Category</th>
												<th>Description</th>
												<th>Missing Quantity</th>
												<th>Remarks</th>
												<th>Report To</th>
											</tr>
										</thead>
										<tbody>
											<?php
											// Query for table data
											$query = "
														SELECT 
															qa_header.so_number, 
															item.item_number, 
															item_category.category, 
															mm.description, 
															mm.qty, 
															mm.remarks,
															IF(u.department = 'GPRO', 
															CONCAT('G-', item_part_header.fpft_number), 
															CONCAT('S-', item_part_header.fpft_number)) AS fpft_number,
															qa_header.report_to
														FROM 
															missing_materials AS mm
														LEFT JOIN 
															item ON mm.item_id = item.item_id
														LEFT JOIN 
															item_category ON mm.category_id = item_category.id
														LEFT JOIN 
															qa_header ON mm.qa_header_id = qa_header.id
														LEFT JOIN 
															item_part_header ON qa_header.fpft_id = item_part_header.id
														LEFT JOIN 
															user AS u ON item_part_header.prepared_by = u.user_id
														WHERE 
															qa_header.status = 'FOR_CHECKING'
															AND mm.qa_header_id IN (
																SELECT id FROM qa_header WHERE fpft_id IN (
																	SELECT id FROM item_part_header
																)
															)
														ORDER BY 
															mm.id DESC;
													";

											$result = mysqli_query($con, $query);

											if (mysqli_num_rows($result) > 0) {
												while ($row = mysqli_fetch_assoc($result)) {
													$so_number = $row['so_number'];
													$item_number = $row['item_number'];
													$category = $row['category'];
													$description = $row['description'];
													$qty = $row['qty'];
													$remarks = $row['remarks'];
													$report_to = $row['report_to'];

													echo "<tr class='data-row' data-so-number='{$so_number}'>";
													// echo "<td style='text-align: center;'><input type='checkbox' 
													// 			id='selected-so' name='selected-so'/></td>";
													echo "<td style='text-align: center;'>{$so_number}</td>";
													echo "<td style='text-align: center;'>{$item_number}</td>";
													echo "<td style='text-align: center;'>{$row['fpft_number']}</td>";
													echo "<td>{$category}</td>";
													echo "<td>{$description}</td>";
													echo "<td style='color:green; text-align: center;'>{$qty}</td>";
													echo "<td>{$remarks}</td>";
													echo "<td style='text-align: center;'>{$report_to}</td>";
													echo "</tr>";
												}
											} else {
												echo "<tr><td colspan='6'>No records found</td></tr>";
											}
											?>
										</tbody>
									</table>
								</div>

								<div class="tab-pane" id="test-tab">
									<table id="test-table" class="table table-bordered" style="display: none;">
										<thead>
											<tr>
												<th>Check</th>
												<th>SO Number</th>
												<th>Item Number</th>
												<th>Control Number</th>
												<th>Category</th>
												<th>Description</th>
												<th>Missing Quantity</th>
												<th>Remarks</th>
												<th style="display: none;">qa header id</th>
												<th>Report To</th>
											</tr>
										</thead>
										<tbody>
											<?php
											// Your query to fetch table data
											$query = "
														SELECT 
															qa_header.so_number, 
															item.item_number, 
															item_category.category, 
															mm.description, 
															mm.qty, 
															mm.remarks,
															IF(u.department = 'GPRO', 
															CONCAT('G-', item_part_header.fpft_number), 
															CONCAT('S-', item_part_header.fpft_number)) AS fpft_number,
															qa_header.report_to,
															qa_header.id
														FROM 
															missing_materials AS mm
														LEFT JOIN 
															item ON mm.item_id = item.item_id
														LEFT JOIN 
															item_category ON mm.category_id = item_category.id
														LEFT JOIN 
															qa_header ON mm.qa_header_id = qa_header.id
														LEFT JOIN 
															item_part_header ON qa_header.fpft_id = item_part_header.id
														LEFT JOIN 
															user AS u ON item_part_header.prepared_by = u.user_id
														WHERE 
															qa_header.status = 'FOR_CHECKING'
															AND mm.qa_header_id IN (
																SELECT id FROM qa_header WHERE fpft_id IN (
																	SELECT id FROM item_part_header
																)
															)
														ORDER BY 
															mm.id DESC;
													";
											$result = mysqli_query($con, $query);

											if (mysqli_num_rows($result) > 0) {
												while ($row = mysqli_fetch_assoc($result)) {
													$so_number = $row['so_number'];
													$item_number = $row['item_number'];
													$category = $row['category'];
													$description = $row['description'];
													$qty = $row['qty'];
													$remarks = $row['remarks'];
													$id = $row['id'];
													$fpft_number = $row['fpft_number'];
													$report_to = $row['report_to'];

													echo "<tr class='data-row' data-so-number='{$row['so_number']}'>";
													echo "<td style='text-align: center;'><input type='radio' class='check-item' 
																id='selected-so' name='selected-so' data-so='{$row['so_number']}' 
																data-item='{$row['item_number']}' style='zoom: 1;' onchange=\"populateUpdate(); populateQty();\" /></td>";
													echo "<td style='text-align: center;'>{$so_number}</td>";
													echo "<td style='text-align: center;'>{$item_number}</td>";
													echo "<td style='text-align: center;'>{$fpft_number}</td>";
													echo "<td>{$category}</td>";
													echo "<td>{$description}</td>";
													echo "<td style='color:green; text-align: center;'>{$qty}</td>";
													echo "<td>{$remarks}</td>";
													echo "<td style='display: none;'>{$id}</td>";
													echo "<td style='text-align: center;'>{$report_to}</td>";
													echo "</tr>";
												}
											} else {
												echo "<tr><td colspan='10'>No records found</td></tr>";
											}
											?>
										</tbody>
									</table>
									<!-- <div style="position: absolute; bottom: 8px; right: 10px;">
										<button id="retrieve-btn-update" class="btn btn-success">Retrieve FPFT
											Table</button>
									</div> -->
								</div>
							</div>
						</div>
					</div>
					<!-- </div> -->

					<!-- FIRST SCRIPT -->
					<script>
						function filterUpdateTable() {
							var selectedSoNumber = document.getElementById("so_number_update").value;
							var table = document.getElementById("test-table");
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
							var tables = ["control-table", "completed-table"];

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

						function viewPDF() {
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
								window.open('fpft-pdf/test.php?so_number=' + encodeURIComponent(soNumber) +
									'&item_number=' + encodeURIComponent(itemNumber) +
									'&id=' + encodeURIComponent(iphId) + '&control_number=' + encodeURIComponent(controlNumber) + '&fpft_id=' + encodeURIComponent(fpft_id));
							} else {
								alert('Please select a row first.');
							}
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
								const iphId = selectedRow.querySelector('td:nth-child(17)').innerText; // iph_id is in the 14th column
								const fpft_id = selectedRow.querySelector('td:nth-child(16)').innerText;

								// Log the retrieved data to the console
								console.log('SO Number:', soNumber);
								console.log('Item Number:', itemNumber);
								console.log('Control Number:', controlNumber);
								console.log('IPH ID:', iphId);

								// Open the PDF in a new window with the parameters
								window.open('fpft-pdf-completed/test.php?so_number=' + encodeURIComponent(soNumber) +
									'&item_number=' + encodeURIComponent(itemNumber) +
									'&id=' + encodeURIComponent(iphId) + '&fpft_id=' + encodeURIComponent(fpft_id));
							} else {
								alert('Please select a row first.');
							}
						}

						$(document).ready(function () {
							$("#submit-report-to").click(function () {
								// Get selected report_to value
								var reportTo = $("#report_to").val();

								// Array to store selected SO numbers, item numbers, and control numbers
								var selectedItems = [];

								// Loop through all checked checkboxes
								$("input[name='selected-so']:checked").each(function () {
									// Get the row data
									var row = $(this).closest('tr');

									// Get the SO number, item number, and control number from the row
									var soNumber = row.data('so-number');
									var itemNumber = row.find('td:eq(2)').text();
									var fpftNumber = row.find('td:eq(3)').text();

									// Add the item to the selectedItems array
									selectedItems.push({
										so_number: soNumber,
										item_number: itemNumber,
										fpft_number: fpftNumber
									});
								});

								// Check if any items are selected
								if (selectedItems.length === 0) {
									alert("Please select at least one item to report.");
									return;
								}

								// Confirm before submitting if multiple items are selected
								if (selectedItems.length > 1) {
									if (!confirm("You are about to update items to" + reportTo.toUpperCase() + ". Continue?")) {
										return;
									}
								}

								// Show loading indicator
								var submitBtn = $(this);
								var originalText = submitBtn.html();
								submitBtn.html('<i class="icon icon-spinner icon-spin"></i> Processing...');
								submitBtn.prop('disabled', true);

								// Send AJAX request to update the report_to field
								$.ajax({
									url: 'process/update_report_to.php',
									type: 'POST',
									data: {
										items: JSON.stringify(selectedItems),
										report_to: reportTo
									},
									success: function (response) {
										try {
											var result = JSON.parse(response);
											if (result.success) {
												alert(selectedItems.length + " item(s) successfully reported to " + reportTo.toUpperCase());
												// Reload the page to refresh the table
												location.reload();
											} else {
												alert("Error: " + result.message);
												// Reset button
												submitBtn.html(originalText);
												submitBtn.prop('disabled', false);
											}
										} catch (e) {
											alert("Error processing response from server");
											// Reset button
											submitBtn.html(originalText);
											submitBtn.prop('disabled', false);
										}
									},
									error: function () {
										alert("An error occurred while submitting the report.");
										// Reset button
										submitBtn.html(originalText);
										submitBtn.prop('disabled', false);
									}
								});
							});

							// Add a "Select All" checkbox in the header (optional enhancement)
							// $('<th style="text-align: center;"><input type="checkbox" id="select-all" /></th>').insertBefore($('#control-table thead tr th:first'));
							// $('#control-table tbody tr').each(function () {
							// 	$(this).find('td:first').attr('colspan', '1');
							// });

							// // Handle "Select All" checkbox functionality
							// $("#select-all").click(function () {
							// 	$("input[name='selected-so']").prop('checked', $(this).prop('checked'));
							// });

							// When a tab is shown, make sure the corresponding table is displayed
							$('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
								var target = $(e.target).attr("href"); // active tab
								if (target === "#partial-tab") {
									location.reload();
									$('#form-tab2').hide().removeClass('active');
									$("#test-table").hide();
									$('#form-tab1').show().addClass('active');
									$("#control-table").show();
									$("#check_save").hide();
									$("#tbl_save").hide();
								} else if (target === "#test-tab") {
									$('#form-tab1').hide().removeClass('active');
									$("#control-table").hide();
									$('#form-tab2').show().addClass('active');
									$("#test-table").show();
									$("#check_save").show();
									$("#tbl_save").hide();
								}
							});

							// Initially hide the update-table when the page loads
							$("#test-table").hide();
						});

						function searchControlNumber(query) {
							const partialTable = document.getElementById("control-table");
							const updateTable = document.getElementById("test-table");

							filterSearch(partialTable, query);
							filterSearch(updateTable, query);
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

							$.ajax({
								type: 'POST',
								url: 'process/populate_data.php',
								data: {
									so_number: soNumber,
									item_number: itemNumber
								},
								dataType: 'json',
								success: function (response) {
									if (response.success) {
										// Populate the fields with the received data
										$('#so_number_update').val(response.so_number).trigger('change.select2');
										document.getElementById('project_name_update').value = response.project_name;
										document.getElementById('cust_name_update').value = response.cust_name;
										// Populate the item_number select dropdown (if applicable)
										var itemNumberSelect = document.getElementById('item_number_update');
										itemNumberSelect.value = itemNumber; // Insert itemNumber into item_number_update
										document.getElementById('control_num_update').value = response.fpft_number || '';
										document.getElementById('encl_update').value = response.enc_type || '';
									} else {
										alert('No data found for the selected SO Number and Item Number');
									}
								},
								error: function (xhr, status, error) {
									alert('Error: ' + xhr.status + ' - ' + error);
								}
							});
						}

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
							var fpft_actual = row.cells[11].innerText.trim();

							// Create a new XMLHttpRequest to fetch the partial_qty data
							var xhr = new XMLHttpRequest();
							xhr.open('POST', 'process/tmp_tbl_getQty.php', true); // Use a new PHP file to handle qty-related requests
							xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
							xhr.send('so_number=' + encodeURIComponent(soNumber) + '&item_number=' + encodeURIComponent(itemNumber) + '&iph_id=' + encodeURIComponent(iphId)); // Changed 'id' to 'iph_id'

							xhr.onload = function () {
								if (xhr.status === 200) {
									var response = JSON.parse(xhr.responseText);
									if (response.success) {
										// Populate the partial_qty_update field with the fetched data
										document.getElementById('partial_qty_update').value = fpft_actual || '';
										document.getElementById('gen_remarks_update').value = response.remarks || '';
										document.getElementById('control_num_update').value = response.fpft_number || '';
										document.getElementById('total_created').value = response.total_created || '';
										document.getElementById('total_rem').value = response.rem_qty || '';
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



						function populateInsert() {
							// Get the selected radio button
							var selectedSoNumber = document.querySelector('input[name="selected-so"]:checked');
							var row = selectedSoNumber.closest('tr');


							// If no SO Number is selected, show an alert
							if (!selectedSoNumber) {
								alert("Please select a SO Number");
								return;
							}

							// Get the SO Number from the data attribute
							var soNumber = selectedSoNumber.getAttribute("data-so");

							// Get the table row associated with the selected radio button
							var row = selectedSoNumber.closest('tr');

							// Check if the row is valid and ensure it has enough cells (3 columns in this case)
							if (row && row.cells.length > 2) {
								// Retrieve the item number from the third column (index 2)
								var itemNumber = row.cells[2].innerText.trim();  // Column index 2 is for item number
								var qty_completed = row.cells[7].innerText.trim()
								var fpft_remaining = row.cells[15].innerText.trim();

								console.log("SO Number: " + soNumber);
								console.log("Item Number: " + itemNumber); // Log to verify

								// Proceed with the AJAX request if itemNumber was successfully retrieved
								var xhr = new XMLHttpRequest();
								xhr.open('POST', 'process/populate_data.php', true);
								xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
								xhr.send('so_number=' + encodeURIComponent(soNumber) + '&item_number=' + encodeURIComponent(itemNumber));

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

											// Populate additional fields
											document.getElementById('control_num').value = response.fpft_number || '';
											document.getElementById('encl').value = response.enc_type || '';
											document.getElementById('gen_remarks').value = response.remarks;

											// Log and populate the partial_qty input with the remaining quantity
											//console.log('Partial Quantity:', response.partial_qty); // Log the partial quantity to check
											document.getElementById('partial_qty').value = fpft_remaining || qty_completed;
											document.getElementById('total_created').value = response.total_qty_completed;
											document.getElementById('total_rem').value = response.remaining_qty;

											// Add the message below the input if not already added
											if (!document.getElementById('partial_qty').nextSibling ||
												document.getElementById('partial_qty').nextSibling.nodeType !== Node.ELEMENT_NODE ||
												document.getElementById('partial_qty').nextSibling.tagName !== 'P') {
												var p_element = document.createElement('p');
												p_element.textContent = "This is the remaining quantity. Please enter a quantity for testing.";
												document.getElementById('partial_qty').parentNode.insertBefore(p_element, document.getElementById('partial_qty').nextSibling);
											}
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
							<div class="widget-title"> <span class="icon"> <i class="icon-arrow-down"></i> </span>
								<h5>INPUT MISSING MATERIAL(S) HERE</h5>
							</div>
							<div class="widget-content">
								<div id="table-form" class="ag-theme-balham"></div>
								<!-- This is where the table will be rendered -->
							</div>
						</div>
					</div>
				</div>
			</div>



		</div>
		</div><!--for content -->

		<!-- SECOND SCRIPT -->
		<script type="text/javascript">
			$(document).ready(function () {
				$("#so_number").change(function () {
					let sonum = $("#so_number").val();
					$('#so_submit').removeAttr('disabled', 'disabled');
					$('#results').html("");

					// First AJAX call to get project and customer info
					$.ajax({
						type: "POST",
						url: "process/selectProject.php",
						data: { sonum: sonum },
						dataType: "json",
						success: function (data) {
							$('#project_name').val(data.project);
							$('#cust_name').val(data.customer);

							// Second AJAX call to get items with qty using the updated query
							$.ajax({
								type: "POST",
								url: "process/selectItem.php",
								data: { so_number: sonum },
								dataType: "json",
								success: function (data) {
									$('#item_number').empty(); // Clear existing options

									// Populate dropdown with the new data
									$.each(data, function (index, item) {
										$('#item_number').append($('<option>', {
											value: item.item_select,
											text: item.item_select,
											"data-qty": item.qty,
											"data-completed": item.total_qty_completed,
											"data-remaining": item.remaining_qty
										}));
									});

									$('#item_number').trigger('change'); // Trigger change event to handle first item
								}
							});
						}
					});
				});

				// Add this after your existing so_number change event handler
				$("#item_number").change(function () {
					let soNum = $("#so_number").val();
					let itemNumber = $(this).val();

					if (soNum && itemNumber) {
						// Show the control number section when item is selected
						$(this).closest('.control-group').next('.control-group').show();

						// AJAX call to get FPFT control numbers based on SO number and item number
						$.ajax({
							type: "POST",
							url: "process/getControlNumbers.php",
							data: {
								so_number: soNum,
								item_number: itemNumber
							},
							dataType: "json",
							success: function (data) {
								$('#control_num').empty(); // Clear existing options
								$('#control_num').append('<option value="">Select Control Number</option>');

								// Populate dropdown with the control numbers
								$.each(data, function (index, item) {
									$('#control_num').append($('<option>', {
										value: item.fpft_number,
										text: item.fpft_number
									}));
								});
							},
							error: function () {
								console.error("Error fetching control numbers");
							}
						});
					} else {
						// Hide the control number section if no item is selected
						$(this).closest('.control-group').next('.control-group').hide();
					}
				});

				// Listen for changes on #item_number dropdown
				$("#item_number").change(function () {
					let selectedOption = $(this).find(':selected'); // Get the selected option
					let qty = selectedOption.data('qty'); // Retrieve qty from the data attribute
					$('#partial_qty').val(qty); // Populate #partial_qty with the qty

					// Add a <p> element after the #partial_qty input
					if (!document.getElementById('partial_qty').nextSibling ||
						document.getElementById('partial_qty').nextSibling.nodeType !== Node.ELEMENT_NODE ||
						document.getElementById('partial_qty').nextSibling.tagName !== 'P') {
						var p_element = document.createElement('p');
						p_element.textContent = "This is the remaining quantity. Please enter a quantity for testing.";
						document.getElementById('partial_qty').parentNode.insertBefore(p_element, document.getElementById('partial_qty').nextSibling);
					}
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
				var itmMatValues = [];
				$.ajax({
					type: 'POST',
					url: 'process/tmp_item_material.php',
					dataType: 'json',
					success: function (data) {
						itmMatValues = data; // Update the uomValues variable
						//  initTabulatorTable();// Initialize the Tabulator table only after the uomValues variable is populated
					}
				});

			});
		</script>

		<!-- THIRD SCRIPT -->

		<script type="text/javascript">
			var itmCatValues = [];
			$.ajax({
				type: 'POST',
				url: 'process/tmp_get_item_category.php',
				dataType: 'json',
				success: function (data) {
					itmCatValues = data;
				}
			});
			var itmMatValues = [];
			$.ajax({
				type: 'POST',
				url: 'process/tmp_item_material.php',
				dataType: 'json',
				success: function (data) {
					itmMatValues = data;
				}
			});

			var uomValues = [];
			$.ajax({
				type: 'POST',
				url: 'process/tmp_uom_pick.php',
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
				{ id: 1, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" },
				{ id: 2, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" },
				{ id: 3, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" },
				{ id: 4, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" },
				{ id: 5, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" },
				{ id: 6, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" },
				{ id: 7, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" },
				{ id: 8, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" },
				{ id: 9, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" },
				{ id: 10, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" },
				{ id: 11, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" },
				{ id: 12, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" },
				{ id: 13, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" },
				{ id: 14, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" },
				{ id: 15, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" },
				{ id: 16, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" },
				{ id: 17, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" },
				{ id: 18, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "" }
			];

			var newGivenTable = [];

			$(document).ready(function () {
				let gridHasChanges = false;

				const columnDefs = [
					{ field: 'col1', headerName: "", editable: false, width: 100, sortable: false, suppressMovable: true },
					{
						field: 'col2', headerName: "SELECT TYPE", editable: true, width: 200, sortable: false, suppressMovable: true, cellEditor: 'agSelectCellEditor',
						cellEditorParams: {
							values: ["", "CATEGORY:"]
						},
						onCellValueChanged: function (params) {
							if (params.data.col2 === "CATEGORY:") {
								// Set col8 to true when col2 is "CATEGORY:"
								params.data.col8 = true;

								// Refresh the relevant cells
								params.api.refreshCells({
									rowNodes: [params.node],
									columns: ["col4", "col5", "col6", "col8", "col9"], // Include col8 and col9 for updates
								});
							} else {
								// Reset col8 to false if col2 is not "CATEGORY:"
								params.data.col8 = false;

								// Refresh col8 and col9
								params.api.refreshCells({
									rowNodes: [params.node],
									columns: ["col8", "col9"], // Refresh col8 and col9 only
								});
							}
						}
					},
					{ field: 'col3', headerName: "DESCRIPTION", editable: true, sortable: false, suppressMovable: true, width: 500, cellEditor: 'col3AutoCom' },
					{ field: 'col4', headerName: "QUANTITY", editable: p => p.data.col2 !== "CATEGORY:", sortable: false, suppressMovable: true, cellEditor: 'col4NumOnly', width: 200 },
					// { field: 'col5', headerName: "UOM", editable: p => p.data.col2 !== "CATEGORY:", sortable: false, suppressMovable: true, width: 200, cellEditor: 'col5UOM' },
					{ field: 'col6', headerName: "REMARKS", editable: params => params.data.col2 !== "CATEGORY:", sortable: false, suppressMovable: true, width: 500 },
					{ field: 'col7', headerName: "ITEM ID", hide: true, editable: false, sortable: false, suppressMovable: true, width: 70 },
					{
						field: 'col8', headerName: "STATUS", editable: false, sortable: false, suppressMovable: true, width: 120, hide: true, cellStyle: { 'text-align': 'center' },
						cellRenderer: params => {
							const checkbox = document.createElement('input');
							checkbox.type = 'checkbox';
							checkbox.checked = params.value;
							checkbox.disabled = params.data.col2 === "CATEGORY:";
							checkbox.addEventListener('change', function () {
								params.data.col8 = checkbox.checked;
								if (checkbox.checked) {
									params.data.col9 = "";
								}
								params.api.refreshCells({
									rowNodes: [params.node],
									columns: ["col9"]
								});
							});
							return checkbox;
						}
					},
					{ field: 'col9', headerName: "LACKING", editable: params => !params.data.col8, sortable: false, suppressMovable: true, hide: true, cellStyle: { 'text-align': 'center' } },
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
											col8: false,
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
									gridApi.getColumnDef('col5').editable = function (params) {
										return params.node.id > givenTable.length;
									}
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
								col8: false,
								col9: ""
							};

							gridApi.applyTransaction({ add: [newRowData] });
							newGivenTable.push(newRowData);
							gridHasChanges = true; // Flag to detect changes
						});

						// Delete row button functionality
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
									//const selectedRows = gridApi.getSelectedRows();
									const selectedIds = selectedRows.map(row => row.id);

									givenTable = givenTable.filter(row => !selectedIds.includes(row.id));
									newGivenTable = newGivenTable.filter(row => !selectedIds.includes(row.id));

									gridApi.applyTransaction({ remove: selectedRows });
									gridHasChanges = true; // Flag to detect changes

									Swal.fire(
										'Deleted!',
										'The selected rows have been deleted.',
										'success'
									);
								}
							});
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
				$("#tbl_save").on("click", function () {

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

					// Validate finalData
					for (let i = 0; i < finalData.length; i++) {
						const category = finalData[i]; // Current category object
						const categoryType = category.type; // e.g., "CATEGORY", "OUT", or "NONE"
						const categoryData = category.data; // Array of data rows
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
						url: "process/insert_missing_mat.php",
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

				$("#check_save").on("click", function () {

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
								rowData.col8 === "" ? null : rowData.col8,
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
								if (rowData2.col2 !== "" || rowData2.col3 !== "" || rowData2.col4 !== "" || rowData2.col5 !== "" || rowData2.col6 !== "") {
									category.push([
										rowData2.id,
										rowData2.col3 === "" ? null : rowData2.col3,
										rowData2.col4 === "" ? null : rowData2.col4,
										rowData2.col5 === "" ? null : rowData2.col5,
										rowData2.col6 === "" ? null : rowData2.col6,
										rowData2.col7 === "" ? null : rowData2.col7,
										rowData2.col8 === "" ? null : rowData2.col8,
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
									if (rowData3.col3 !== "" || rowData3.col4 !== "" || rowData3.col5 !== "" || rowData3.col6 !== "") {
										categoryNone.push([
											rowData3.id,
											rowData3.col3 === "" ? null : rowData3.col3,
											rowData3.col4 === "" ? null : rowData3.col4,
											rowData3.col5 === "" ? null : rowData3.col5,
											rowData3.col6 === "" ? null : rowData3.col6,
											rowData3.col7 === "" ? null : rowData3.col7,
											rowData3.col8 === "" ? null : rowData3.col8,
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
					var sonum = $("#so_number_update").val();
					var itm = $("#item_number_update").val();
					var control_num = $("#control_num_update").val();
					var encl_move = $("#encl_update").val();
					var gen_move = $("#gen_remarks_update").val();
					var partial_quantity = $("#partial_qty_update").val();

					var selectedSoNumber = document.querySelector('input[name="selected-so"]:checked');
					var row = selectedSoNumber.closest('tr');
					var qh_id = row.cells[8].innerText.trim();

					for (let i = 0; i < finalData.length; i++) {
						const category = finalData[i]; // Current category object
						const categoryType = category.type; // e.g., "CATEGORY", "OUT", or "NONE"
						const categoryData = category.data; // Array of data rows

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
						formData.append("qh_id", JSON.stringify(qh_id));
						formData.append("finalData", JSON.stringify(finalData));
						formData.append("sonum", JSON.stringify(sonum));
						$.ajax({
							type: "POST",
							url: "process/update_missing_mat.php",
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
									// If an error message is returned, show it in a Swal
									Swal.fire({
										title: 'Error!',
										text: res.message,
										icon: 'error'
									});
								}
							},
							error: function (xhr, status, error) {
								console.log("Error sending data:", error);
							}
						});


					}
				});

				$("#test_fpft").on("click", function () {
					// Collect all selected checkboxes
					var selectedRows = document.querySelectorAll('input[name="selected-so"]:checked');

					// Check if any rows are selected
					if (selectedRows.length === 0) {
						Swal.fire({
							title: 'Error!',
							text: 'Please select at least one row.',
							icon: 'error'
						});
						return;
					}

					// Validate partial quantity
					var partial_quantity = $("#partial_qty").val();
					if (isNaN(partial_quantity) || parseFloat(partial_quantity) <= 0) {
						Swal.fire({
							title: 'Error!',
							text: 'Quantity must be a positive number and cannot be zero or negative.',
							icon: 'error'
						});
						return;
					}

					// Collect data from selected rows
					var selectedData = Array.from(selectedRows).map(function (checkbox) {
						var row = checkbox.closest('tr');
						return {
							sonum: row.cells[1].innerText.trim(),
							itm: row.cells[2].innerText.trim(),
							control_num: row.cells[3].innerText.trim(),
							header_id: row.cells[13].innerText.trim(),
							ctrl_num: row.cells[16].innerText.trim(),
							fpft_id: row.cells[15].innerText.trim()
						};
					});

					// Confirm before processing
					Swal.fire({
						title: 'Confirmation',
						text: `Are you sure you want to process ${selectedData.length} item(s) for testing?`,
						icon: 'warning',
						showCancelButton: true,
						confirmButtonText: 'Yes, proceed!',
						cancelButtonText: 'No, cancel!'
					}).then((result) => {
						if (result.isConfirmed) {
							var formData = new FormData();
							formData.append("selectedItems", JSON.stringify(selectedData));
							formData.append("encl_move", $("#encl").val());
							formData.append("gen_move", $("#gen_remarks").val());
							formData.append("partial_quantity", partial_quantity);

							$.ajax({
								type: "POST",
								url: "process/fpft_for_testing.php",
								data: formData,
								contentType: false,
								processData: false,
								success: function (response) {
									console.log("Raw Response: ", response);
									if (response.update_status === "success") {
										Swal.fire({
											title: 'Success!',
											text: response.message,
											icon: 'success'
										}).then(() => {
											location.reload(); // Reload the page
										});
									} else {
										Swal.fire({
											title: 'Error!',
											text: response.message || 'An error occurred',
											icon: 'error'
										});
									}
								},
								error: function (xhr, status, error) {
									console.error("Error sending data:", error);
									Swal.fire({
										title: 'Error!',
										text: 'An error occurred while processing your request. Please try again.',
										icon: 'error'
									});
								}
							});
						}
					});
				});

				var gridApi; // Global variable for gridApi

				// $("#so_submit").on("click", function () {
				// 	$('[id="partial-radio"]').prop("disabled", true);
				// 	$("#tbl_update").prop("disabled", true);
				// 	// Get values from input fields
				// 	var sonum = $("#so_number").val();
				// 	var itm = $("#item_number").val();

				// 	// Get the grid API
				// 	//var gridApi = gridOptions.api;

				// 	//	var gridApi = agGrid.createGrid(eGridDiv, gridOptions);

				// 	// Make an AJAX request to fetch data
				// 	$.ajax({
				// 		url: 'process/getPnlName.php',
				// 		type: 'POST',
				// 		data: {
				// 			so_number: sonum,
				// 			item_number: itm
				// 		},
				// 		success: function (response) {
				// 			var data = JSON.parse(response); // Parse the JSON response

				// 			if (data.prod_line && data.panel_desc && data.ium) {
				// 				gridApi.forEachNode(function (node) {
				// 					if (node.data.col2 === "NAME:") {
				// 						node.setDataValue('col3', data.prod_line);
				// 						node.setDataValue('col4', data.qty);
				// 						node.setDataValue('col5', data.ium);
				// 					} else if (node.data.col2 === "DESC:") {
				// 						node.setDataValue('col3', data.panel_desc);
				// 					}
				// 				});

				// 				// Refresh grid to reflect updated cell values
				// 				gridApi.refreshCells();
				// 			} else {
				// 				alert("Missing data (Panel Name, Panel Description, UOM)");
				// 			}
				// 		},
				// 		error: function (xhr, status, error) {
				// 			console.error("Error fetching data: " + error);
				// 			alert("Error fetching data. Please try again.");
				// 		}
				// 	});
				// });

				$("#retrieve-btn-update").on("click", function () {
					// Disable and enable buttons
					$("#so_submit").prop("disabled", true);
					$("#tbl_save").prop("disabled", false);

					// Function to handle the logic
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
						var qa_header_id = row.cells[8].innerText.trim();

						$.ajax({
							url: 'process/retrieve_missing.php',
							type: 'POST',
							data: {
								so_number: sonum,
								item_number: itm,
								qh_id: qa_header_id
							},
							success: function (response) {
								var data = JSON.parse(response);

								// Extracting values from the response
								var descriptions = data.descriptions || [];

								if (gridApi) {
									// Clear grid values
									gridApi.forEachNode(function (node) {
										if (node.data.col2 !== "NAME:" && node.data.col2 !== "DESC:" && node.data.col2 !== "TYPE:") {
											node.setDataValue('col3', '');
											node.setDataValue('col4', '');
											node.setDataValue('col5', '');
											node.setDataValue('col6', '');
										}
									});

									// Clear "CATEGORY:" values before repopulating
									gridApi.forEachNode(function (node) {
										if (node.data.col2 === "CATEGORY:") {
											node.setDataValue('col2', '');
										}
									});

									var rowIndex = 1;
									var lastCategory = '';

									// Populate data into the grid - only category, description, qty and remarks
									descriptions.forEach(function (descData) {
										var category = descData.category;
										var description = descData.description;
										var desc_qty = descData.desc_qty;
										var remarks = descData.remarks;
										var id = descData.id;
										var cat_id = descData.category_id;

										// Add category header if it's a new category
										if (category && category !== lastCategory) {
											gridApi.forEachNode(function (node) {
												if (node.data.id === rowIndex) {
													node.setDataValue('col2', 'CATEGORY:');
													node.setDataValue('col3', category);
												}
											});
											lastCategory = category;
											rowIndex++;
										}

										// Add the description row
										gridApi.forEachNode(function (node) {
											if (node.data.id === rowIndex) {
												node.setDataValue('col3', description);
												node.setDataValue('col4', desc_qty || '');
												node.setDataValue('col6', remarks || '');
												node.setDataValue('col7', id);
											}
										});
										rowIndex++;

										// Add new rows if we need more
										if (rowIndex > 18 || rowIndex >= gridApi.getDisplayedRowCount()) {
											$("#add-new-row").click();

											setTimeout(function () {
												gridApi.refreshCells();
											}, 100);
										}
									});

									// Refresh cells after updating
									gridApi.refreshCells({ force: true });
									gridApi.refreshCells();
								} else {
									console.error("gridApi is not initialized.");
								}

								// Trigger the logic again if needed
								if (attempt < 2) {
									triggerLogic(attempt + 1); // Call again for the second attempt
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

					// Call the logic twice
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