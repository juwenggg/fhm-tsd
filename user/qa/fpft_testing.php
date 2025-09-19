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

		#notif-count-test,
		#notif-count-check {
			display: inline-block;
			background: red;
			color: white;
			padding: 2px 5px;
			font-size: 12px;
			font-weight: bold;
			display: none;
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
									<li class="active"><a id="#insert-link" data-toggle="tab" href="#tab1">FPFT</a>
									</li>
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
												/*																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																															*/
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

											<div class="control-group" style="display: none;">
												<label class="control-label">SELECT ITEM NUMBER :</label>
												<div class="controls">
													<select name="item_number" id="item_number" class="span10" disabled>
													</select>
												</div>
											</div>

											<div class="control-group" style="display: none;">
												<label class="control-label">FPFT CONTROL NUMBER :</label>
												<div class="controls">
													<input type="text" name="control_num" id="control_num" class="span10"
														readonly>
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

											<!-- receive fpft button -->
											<div class="form-actions">
												<button type="button" id="receive_fpft" name="receive_fpft"
													class="btn btn-primary btn-sub-1">RECEIVE FPFT
												</button>
											</div>
											<p id="errorlogs"></p>
										</form>
									</div>
								</div>

								<div id="tab2" class="tab-pane">
									<div id="form-tab2" class="form-container" style="display: none;">
										<form action="" method="post" class="form-horizontal">
											<div class="control-group">
												<label class="control-label">UPDATE SO NUMBER :</label>
												<div class="controls">
													<select name="so_number_update" id="so_number_update" class="span10"
														onchange="filterTestTable()">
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
														class="span10" readOnly>
												</div>
											</div>

											<div class="control-group" style="display: none;">
												<label class="control-label">ENCLOSURE :</label>
												<div class="controls">
													<input type="text" name="encl" id="encl_update" class="span10" readOnly>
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
												<label class="control-label">QUANTITY: </label>
												<div class="controls">
													<input type="text" name="partial_qty_update" id="partial_qty_update"
														class="span10" readOnly>
												</div>
											</div>
											<!-- retrieve buttons -->
											<div class="form-actions">
												<button type="button" id="retrieve-test" name="retrieve-test"
													class="btn btn-primary btn-sub-1">Retrieve FPFT Table</button>
												<button type="button" id="retrieve-check" name="retrieve-check"
													class="btn btn-success btn-sub-1">Retrieve FPFT Table</button>
											</div>
										</form>
									</div>
								</div>

								<div id="tab3" class="tab-pane">
									<div id="form-tab3" class="form-container" style="display: none;">
										<form action="" method="post" class="form-horizontal">
											<div class="control-group">
												<label class="control-label">SELECT QA ENGR. :</label>
												<div class="controls">
													<select name="qa_engineer" id="qa_engineer" class="span10"
														onchange="filterTestTable()">
														<option value="">----------------------------------</option>
														<?php
														// Your SQL query for retrieving SO Numbers with counts
														$sql_getSo = "SELECT u.fullname, u.user_id, COUNT(qh.assigned_to) AS count
																	  FROM user u
																	  LEFT JOIN qa_header qh ON u.user_id = qh.assigned_to
																	  WHERE u.department = 'qa'
																	  GROUP BY u.user_id";
														$result = mysqli_query($con, $sql_getSo);
														if (mysqli_num_rows($result) > 0) {
															while ($row = mysqli_fetch_assoc($result)) {
																echo "<option value='{$row['fullname']}'>{$row['fullname']}</option>";
																//- assigned: {$row['count']}
															}
														}
														?>
													</select>
												</div>
											</div>

											<!-- retrieve buttons -->
											<div class="form-actions">
												<button type="button" id="assign_fpft" name="assign_fpft"
													class="btn btn-primary btn-sub-1">Assign FPFT</button>
											</div>
										</form>
									</div>
								</div>
								<!--wigdet content -->
							</div>
						</div>
					</div>

					<div class="span7">
						<div class="widget-box" id="control_widget" style="display: none;">
							<div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
								<h5>Control Table</h5>
							</div>
							<div class="widget-content" id="control_tab_div" style="height: 120px;">
								<button id="add-row-btn" class="btn btn-primary"><i class="icon icon-plus"></i> Add
									Row</button>
								<button id="delete-row-btn" class="btn btn-danger"><i class="icon icon-trash"></i> Delete
									Row</button>
								<button id="tbl_save" class="btn btn-success" style="display: none;"><i
										class="icon icon-check"></i>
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
								<br><br>
								<div style="display: flex; flex-wrap: wrap; align-items: center;" id="total_rem_div">
									<div style="display: flex; align-items: center; flex: 1 1 50%; margin-bottom: 10px;">
										<label class="control-label" style="color: green; display: inline-block;">TOTAL FPFT
											CREATED:</label>
										<input type="text" id="total_created" name="total_created" readonly
											style="width: 150px; display: inline-block; margin-left: 10px;" />
									</div>
									<div style="display: flex; align-items: center; flex: 1 1 50%; margin-bottom: 10px;">
										<label class="control-label" style="color: red; display: inline-block;">TOTAL FPFT
											REMAINING:</label>
										<input type="text" id="total_rem" name="total_rem" readonly
											style="width: 150px; display: inline-block; margin-left: 10px;" />
									</div>
								</div>
								<div class="control-group" id="report_to_div" style="display: none; position: relative;">
									<label class="control-label">REPORT MISSING/LACKING MATERIALS TO :</label>
									<div class="controls">
										<select name="report_to" id="report_to" class="span10">
											<option value="mfg">MFG</option>
										</select>
										<button id="submit-report-to" class="btn btn-primary" style="margin-left: 10px;"><i
												class="icon icon-check"></i> SUBMIT </button>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- nav tabs -->
					<div class="widget-box" style="height: 410px; margin-top: 6px;">
						<div class="widget-title">
							<?php
							$user_id = $_SESSION['id'];

							// Query to get the user's role_id
							$query = "SELECT role_id FROM user WHERE user_id = ?";
							$stmt = $con->prepare($query);
							$stmt->bind_param("i", $user_id);
							$stmt->execute();
							$result = $stmt->get_result();
							$user = $result->fetch_assoc();
							$role_id = $user['role_id'];

							// Check if user has admin role (4 or 5)
							$is_admin = ($role_id == 4 || $role_id == 5);
							?>

							<ul class="nav nav-tabs">
								<?php if ($is_admin): ?>
									<li class="active">
										<a data-toggle="tab" href="#partial-tab">FPFT for Testing</a>
									</li>
									<li>
										<a data-toggle="tab" href="#assign-tab" onclick="location.hash='#assign-tab'">Assign
											FPFT</a>
									</li>
								<?php endif; ?>

								<li <?php echo (!$is_admin) ? 'class="active"' : ''; ?>>
									<a data-toggle="tab" href="#test-tab" onclick="location.hash='#test-tab'">Test FPFT
										<span id="notif-count-test">0</span>
									</a>
								</li>
								<li>
									<a data-toggle="tab" href="#check-tab" onclick="location.hash='#check-tab'">FPFT For
										Checking
										<span id="notif-count-check">0</span>
									</a>
								</li>
								<li>
									<a data-toggle="tab" style="color: black; background-color:rgb(197, 255, 179);"
										href="#completed-tab" onclick="location.hash='#test-tab'">Completed
										FPFT</a>
								</li>
								<li>
									<a data-toggle="tab" style="color: black; background-color:rgb(255, 179, 179);"
										href="#returned-tab" onclick="location.hash='#test-tab'">Returned
										FPFT</a>
								</li>
							</ul>
						</div>

						<div class="widget-content" style="height: 300px; overflow-y: scroll;">
							<!-- Search Box -->
							<div class="form-outline" data-mdb-input-init>
								<input type="search" id="form1" class="form-control" placeholder="SEARCH... "
									aria-label="Search" oninput="searchFPFT(this.value)" style="width: 30%;" />
							</div>
							<!-- first table -->
							<div class="tab-content">
								<div class="tab-pane active" id="partial-tab">
									<table id="control-table" class="table table-bordered">
										<thead>
											<tr>
												<th>Check</th>
												<th>SO Number</th>
												<th>Item Number</th>
												<th>Control Number</th>
												<th>Project Name</th>
												<th>Customer Name</th>
												<th>Overall Quantity</th>
												<th>FPFT Created</th>
												<th>Prepared By</th>
												<th>FPFT Date Created</th>
												<th>Type</th>
												<th style="display: none;">Tested By</th>
												<th style="background-color:rgb(80, 80, 80); color: white;">VIEW PDF</th>
												<th style="display: none;">IPH ID</th>
												<th style="display: none;">FPFT ID</th>
												<th style="display: none;">FPFT REM</th>
												<th style="display: none;">fpft_number</th>
											</tr>
										</thead>
										<tbody>
											<?php
											// Query for table data
											$query = "
															SELECT 
																so.so_number, item.item_number, 
																iph.fpft_number AS ctrl_num,
																CASE 
																	WHEN u.department = 'gpro' THEN CONCAT('G-', iph.fpft_number)
																	WHEN u.department = 'spro' THEN CONCAT('S-', iph.fpft_number)
																ELSE iph.fpft_number
																END AS fpft_number,
																iph.qty_completed, item.qty, 
																u.user_id AS prepared_by_id, u.fullname AS prepared_by, 
																iph.date_prepared, iph.id AS iph_id, fpft.fpft_actual, fpft.pic AS tested_by_id, 
																tester.fullname AS tested_by, fpft.fpft_id AS fpft_id, so.prject_name, so.cust_name, fpft.fpft_remaining,
																CASE
																WHEN isEnclOnly = '0' THEN 'Enclosure Only'
																WHEN isEnclOnly = '1' THEN 'Elements Only'
																WHEN isEnclOnly = '2' THEN 'Enclosure with Elements'
																END AS type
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
															WHERE 
																is_fpft_created = 'yes' AND qa_status IN ('pending')
																AND qa_status != 'returned'
															ORDER BY 
																iph.id DESC;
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
													$tested_by = $row['tested_by'];
													$fpft_id = $row['fpft_id'];
													$project_name = $row['prject_name'];
													$cust_name = $row['cust_name'];
													$fpft_remaining = $row['fpft_remaining'];
													$ctrl_num = $row['ctrl_num'];
													$type = $row['type'];

													echo "<tr class='data-row' data-so-number='{$so_number}'>";
													echo "<td style='text-align: center;'><input type='checkbox' id='test-checkbox' class='check-item' name='selected-so' 
														data-so='{$row['so_number']}' data-item='{$row['item_number']}' data-control='{$ctrl_num}' data-qty='{$qty}' 
														data-completed='{$qty_completed}' style='zoom: 1;' onchange=\"populateInsert(); document.getElementById('tbl_save').disabled = true;
														document.getElementById('encl').readOnly = true; document.getElementById('so_number').disabled = true; 
														document.getElementById('item_number').disabled = true;\" /></td>";
													echo "<td style='text-align: center;'>{$so_number}</td>";
													echo "<td style='text-align: center;'>{$item_number}</td>";
													echo "<td style='text-align: center;'>{$control_number}</td>";
													echo "<td style='text-align: center;'>{$project_name}</td>";
													echo "<td style='text-align: center;'>{$cust_name}</td>";
													echo "<td style='color:green; text-align: center;'>{$qty}</td>";
													echo "<td style='color:orange;  text-align:center;'>{$qty_completed}</td>";
													echo "<td>{$prepared_by}</td>";
													echo "<td>" . date('m/d/Y', strtotime($date_prepared)) . "</td>";
													echo "<td>{$type}</td>";
													echo "<td style='display:none;'>{$tested_by}</td>";
													echo "<td><a href='javascript:void(0)' style='text-align:center; color:green;' onclick=\"viewPDF(event, '{$control_number}');\">VIEW PDF</a></td>";
													echo "<td style='display:none;' id='partial_id'>{$iph_id}</td>";
													echo "<td style='display:none;' id='partial_id'>{$fpft_id}</td>";
													echo "<td style='display:none;' id='partial_id'>{$fpft_remaining}</td>";
													echo "<td style='display:none;' id='partial_id'>{$ctrl_num}</td>";
													echo "</tr>";
												}
											} else {
												echo "<tr><td colspan='10'>No records found</td></tr>";
											}
											?>
										</tbody>
									</table>
								</div>

								<!-- second tab -->
								<div class="tab-pane" id="assign-tab">
									<table id="assign-table" class="table table-bordered" style="display: none;">
										<thead>
											<tr>
												<th>Check</th>
												<th>SO Number</th>
												<th>Item Number</th>
												<th>Control Number</th>
												<th>Project Name</th>
												<th>Customer Name</th>
												<th>Overall Qty</th>
												<th>FPFT Created</th>
												<th style="display: none;">IPH ID</th>
												<th>Received By</th>
												<th>FPFT Date Received</th>
												<th>Type</th>
												<th style="display: none;">FPFT ID</th>
												<th style="display: none;">fpft_number</th>
											</tr>
										</thead>
										<tbody>
											<?php
											// Your query to fetch table data
											$query = "
														SELECT 
															so.so_number, 
															so.prject_name,
															so.cust_name,
															item.item_number, 
															CASE 
																	WHEN u.department = 'gpro' THEN CONCAT('G-', iph.fpft_number)
																	WHEN u.department = 'spro' THEN CONCAT('S-', iph.fpft_number)
															ELSE iph.fpft_number
															END AS fpft_number,
															iph.fpft_number AS ctrl_num,  
															item.qty,
															iph.qty_completed,
															iph.id,
															u.fullname,
															iph.date_prepared,
															fpft.fpft_actual,
															tester.fullname AS tested_by,
															fpft.fpft_id,
															qh.qty_completed AS fpft_actual,
															CASE
															WHEN iph.isEnclOnly = '0' THEN 'Enclosure Only'
															WHEN iph.isEnclOnly = '1' THEN 'Elements Only'
															WHEN iph.isEnclOnly = '2' THEN 'Enclosure with Elements'
															END AS type,
															qh.received_by,
															qh.date_received
														FROM 
															so_number AS so
														LEFT JOIN 
															item ON so.so_number = item.so_number
														LEFT JOIN 
															fpft_header AS iph ON item.item_id = iph.item_id
														LEFT JOIN 
															fpft ON iph.fpft_number = fpft.ctrl_num
														LEFT JOIN 
															user AS tester ON fpft.pic = tester.user_id
														LEFT JOIN
															qa_header AS qh ON iph.id = qh.fpft_id
														LEFT JOIN 
															user AS u ON qh.received_by = u.user_id
														LEFT JOIN 
															USER AS tested ON qh.tested_by = tested.user_id
														WHERE 
															is_fpft_created = 'yes' AND qh.status IN ('FOR_TESTING', 'FOR_CHECKING')
															AND qh.assigned_to = '0' AND qa_status != 'returned'
														ORDER BY 
															iph.id DESC";
											$result = mysqli_query($con, $query);

											if (mysqli_num_rows($result) > 0) {
												while ($row = mysqli_fetch_assoc($result)) {
													echo "<tr class='data-row' data-so-number='{$row['so_number']}'>";
													echo "<td style='text-align: center;'><input type='checkbox' class='check-item' 
																id='selected-so' name='selected-so' data-so='{$row['so_number']}' 
																data-item='{$row['item_number']}' style='zoom: 1;' onchange=\"populateUpdate(); populateQty();\" /></td>";
													echo "<td>{$row['so_number']}</td>";
													echo "<td>{$row['item_number']}</td>";
													echo "<td>{$row['fpft_number']}</td>";
													echo "<td>{$row['prject_name']}</td>";
													echo "<td>{$row['cust_name']}</td>";
													echo "<td style='color:green;'>{$row['qty']}</td>";
													echo "<td style='color:orange;'>{$row['qty_completed']}</td>";
													echo "<td id='id_update' style='display:none;'>{$row['id']}</td>";
													echo "<td>{$row['fullname']}</td>";
													echo "<td>" . date('m/d/Y', strtotime($row['date_received'])) . "</td>";
													echo "<td>{$row['type']}</td>";
													echo "<td style='display:none;'>{$row['fpft_id']}</td>";
													echo "<td style='display:none;'>{$row['ctrl_num']}</td>";
													echo "</tr>";
												}
											} else {
												echo "<tr><td colspan='10'>No records found</td></tr>";
											}
											?>
										</tbody>
									</table>
								</div>

								<!-- third table -->
								<div class="tab-pane" id="test-tab">
									<table id="test-table" class="table table-bordered" style="display: none;">
										<thead>
											<tr>
												<th>Check</th>
												<th>SO Number</th>
												<th>Item Number</th>
												<th>Control Number</th>
												<th>Project Name</th>
												<th>Customer Name</th>
												<th>Overall Qty</th>
												<th>FPFT Created</th>
												<th style="display: none;">IPH ID</th>
												<th>Received By</th>
												<th>FPFT Date Received</th>
												<th>FPFT Tested</th>
												<th>Type</th>
												<th style="display: none;">FPFT ID</th>
												<th style="display: none;">fpft_number</th>
												<th style="display: none;">STATUS</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$user_id = $_SESSION['id'];
											// Your query to fetch table data
											$query = "
														SELECT 
															so.so_number, 
															so.prject_name,
															so.cust_name,
															item.item_number, 
															CASE 
																	WHEN u.department = 'gpro' THEN CONCAT('G-', iph.fpft_number)
																	WHEN u.department = 'spro' THEN CONCAT('S-', iph.fpft_number)
															ELSE iph.fpft_number
															END AS fpft_number,
															iph.fpft_number AS ctrl_num,  
															item.qty,
															iph.qty_completed,
															iph.id,
															u.fullname,
															iph.date_prepared,
															fpft.fpft_actual,
															tester.fullname AS tested_by,
															fpft.fpft_id,
															qh.qty_completed AS fpft_actual,
															CASE
															WHEN iph.isEnclOnly = '0' THEN 'Enclosure Only'
															WHEN iph.isEnclOnly = '1' THEN 'Elements Only'
															WHEN iph.isEnclOnly = '2' THEN 'Enclosure with Elements'
															END AS type,
															qh.received_by,
															qh.date_received,
															qh.status
														FROM 
															so_number AS so
														LEFT JOIN 
															item ON so.so_number = item.so_number
														LEFT JOIN 
															fpft_header AS iph ON item.item_id = iph.item_id
														LEFT JOIN 
															fpft ON iph.fpft_number = fpft.ctrl_num
														LEFT JOIN 
															user AS tester ON fpft.pic = tester.user_id
														LEFT JOIN
															qa_header AS qh ON iph.id = qh.fpft_id
														LEFT JOIN 
															user AS u ON qh.received_by = u.user_id
														LEFT JOIN 
															USER AS tested ON qh.tested_by = tested.user_id
														WHERE 
															is_fpft_created = 'yes' AND qh.status IN ('FOR_TESTING', 'FOR_CHECKING')
															AND qh.assigned_to = '$user_id' AND qa_status != 'returned'
														ORDER BY 
															iph.id DESC";
											$result = mysqli_query($con, $query);

											if (mysqli_num_rows($result) > 0) {
												while ($row = mysqli_fetch_assoc($result)) {
													echo "<tr class='data-row' data-so-number='{$row['so_number']}'>";
													echo "<td style='text-align: center;'><input type='radio' class='check-item' 
																id='selected-so' name='selected-so' data-so='{$row['so_number']}' 
																data-item='{$row['item_number']}' style='zoom: 1;' onchange=\"populateUpdate(); populateQty();\" /></td>";
													echo "<td>{$row['so_number']}</td>";
													echo "<td>{$row['item_number']}</td>";
													echo "<td>{$row['fpft_number']}</td>";
													echo "<td>{$row['prject_name']}</td>";
													echo "<td>{$row['cust_name']}</td>";
													echo "<td style='color:green;'>{$row['qty']}</td>";
													echo "<td style='color:orange;'>{$row['qty_completed']}</td>";
													echo "<td id='id_update' style='display:none;'>{$row['id']}</td>";
													echo "<td>{$row['fullname']}</td>";
													echo "<td>" . date('m/d/Y', strtotime($row['date_received'])) . "</td>";
													echo "<td>{$row['fpft_actual']}</td>";
													echo "<td>{$row['type']}</td>";
													echo "<td style='display:none;'>{$row['fpft_id']}</td>";
													echo "<td style='display:none;'>{$row['ctrl_num']}</td>";
													echo "<td style='display:none;'>{$row['status']}</td>";
													echo "</tr>";
												}
											} else {
												echo "<tr><td colspan='10'>No records found</td></tr>";
											}
											?>
										</tbody>
									</table>
								</div>

								<!-- fourth table -->
								<div class="tab-pane" id="check-tab">
									<table id="check-table" class="table table-bordered" style="display: none;">
										<thead>
											<tr>
												<th>Check</th>
												<th>SO Number</th>
												<th>Item Number</th>
												<th>Control Number</th>
												<th>Project Name</th>
												<th>Customer Name</th>
												<th>Overall Qty</th>
												<th>FPFT Created</th>
												<th style="display: none;">IPH ID</th>
												<th>Prepared By</th>
												<th>FPFT Date Created</th>
												<th>FPFT Tested</th>
												<th>Tested By</th>
												<th>Type</th>
												<th style="display: none;">FPFT ID</th>
											</tr>
										</thead>
										<tbody>
											<?php
											// Your query to fetch table data
											$query = "
														SELECT 
															so.so_number, 
															so.prject_name,
															so.cust_name,
															item.item_number, 
															CASE 
																WHEN u.department = 'gpro' THEN CONCAT('G-', iph.fpft_number)
																WHEN u.department = 'spro' THEN CONCAT('S-', iph.fpft_number)
																ELSE iph.fpft_number
															END AS fpft_number,  
															item.qty,
															iph.qty_completed,
															iph.id,
															u.fullname AS prepared_by,
															iph.date_prepared,
															fpft.fpft_actual,
															tested.fullname AS tested_by,
															fpft.fpft_id,
															qh.id AS qa_header_id,
															qh.status AS qa_header_status,
															qh.date_tested,
															qh.qty_completed AS fpft_actual,
															CASE
															WHEN iph.isEnclOnly = '0' THEN 'Enclosure Only'
															WHEN iph.isEnclOnly = '1' THEN 'Elements Only'
															WHEN iph.isEnclOnly = '2' THEN 'Enclosure with Elements'
															END AS type
														FROM 
															so_number AS so
														LEFT JOIN 
															item ON so.so_number = item.so_number
														LEFT JOIN 
															fpft_header AS iph ON item.item_id = iph.item_id
														LEFT JOIN 
															USER AS u ON iph.prepared_by = u.user_id
														LEFT JOIN 
															fpft ON iph.fpft_number = fpft.ctrl_num
														LEFT JOIN 
															USER AS tester ON fpft.pic = tester.user_id
														LEFT JOIN
															qa_header AS qh ON iph.id = qh.fpft_id
														LEFT JOIN 
															USER AS tested ON qh.tested_by = tested.user_id
														WHERE 
															is_fpft_created = 'yes' 
															AND qh.status IN ('FOR_CHECKING')
															AND iph.qa_status IN ('returned', 'for checking')
															AND qa_status != 'returned'
														ORDER BY 
															iph.id DESC";
											$result = mysqli_query($con, $query);
											$notifCount = mysqli_num_rows($result);

											if (mysqli_num_rows($result) > 0) {
												while ($row = mysqli_fetch_assoc($result)) {
													echo "<tr class='data-row' data-so-number='{$row['so_number']}'>";
													echo "<td style='text-align: center;'><input type='radio' class='check-item' 
																id='selected-so' name='selected-so' data-so='{$row['so_number']}' 
																data-item='{$row['item_number']}' style='zoom: 1;' onchange=\"populateUpdate(); populateQty();\" /></td>";
													echo "<td>{$row['so_number']}</td>";
													echo "<td>{$row['item_number']}</td>";
													echo "<td>{$row['fpft_number']}</td>";
													echo "<td>{$row['prject_name']}</td>";
													echo "<td>{$row['cust_name']}</td>";
													echo "<td style='color:green;'>{$row['qty']}</td>";
													echo "<td style='color:orange;'>{$row['qty_completed']}</td>";
													echo "<td id='id_update' style='display:none;'>{$row['id']}</td>";
													echo "<td>{$row['prepared_by']}</td>";
													echo "<td>" . date('m/d/Y', strtotime($row['date_prepared'])) . "</td>";
													echo "<td>{$row['fpft_actual']}</td>";
													echo "<td>{$row['tested_by']}</td>";
													echo "<td>{$row['type']}</td>";
													echo "<td style='display:none;'>{$row['fpft_id']}</td>";
													echo "</tr>";
												}
											} else {
												echo "<tr><td colspan='10'>No records found</td></tr>";
											}
											?>
										</tbody>
									</table>
								</div>

								<!-- fifth table -->
								<div class="tab-pane" id="completed-tab">
									<table id="completed-table" class="table table-bordered" style="display: none;">
										<thead>
											<tr>
												<th>Check</th>
												<th>SO Number</th>
												<th>Item Number</th>
												<th>Control Number</th>
												<th>Project Name</th>
												<th>Customer Name</th>
												<th>Overall Quantity</th>
												<th>FPFT Created</th>
												<th>Prepared By</th>
												<th>FPFT Date Created</th>
												<th>Tested By</th>
												<th>Date Tested</th>
												<th>Checked By</th>
												<th>Date Checked</th>
												<th>FPFT Actual</th>
												<th>Type</th>
												<th style="background-color:rgb(80, 80, 80); color: white;">VIEW PDF</th>
												<th style="display: none;">FPFT ID</th>
												<th style="display: none;">IPH ID</th>
											</tr>
										</thead>
										<tbody>
											<?php
											// Query for table data
											$query = "
															SELECT 
																so.so_number, item.item_number, 
																CASE 
																	WHEN u.department = 'gpro' THEN CONCAT('G-', iph.fpft_number)
																	WHEN u.department = 'spro' THEN CONCAT('S-', iph.fpft_number)
																ELSE iph.fpft_number
																END AS fpft_number, 
																iph.qty_completed, item.qty, 
																u.user_id AS prepared_by_id, u.fullname AS prepared_by, 
																iph.date_prepared, iph.id AS iph_id, fpft.fpft_actual, fpft.pic AS tested_by_id, 
																tester.fullname AS checked_by, fpft.fpft_id AS fpft_id, so.prject_name, so.cust_name, fpft.fpft_remaining,
																tested.fullname AS tested_by, qh.date_tested, qh.date_checked, qh.qty_completed AS fpft_actual,
																CASE
																WHEN iph.isEnclOnly = '0' THEN 'Enclosure Only'
																WHEN iph.isEnclOnly = '1' THEN 'Elements Only'
																WHEN iph.isEnclOnly = '2' THEN 'Enclosure and Elements'
																END AS type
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
																qa_header AS qh ON iph.id = qh.fpft_id
															LEFT JOIN 
																USER AS tested ON qh.tested_by = tested.user_id
															LEFT JOIN 
																user AS tester ON qh.checked_by = tester.user_id
															WHERE 
																is_fpft_created = 'yes' AND qh.status IN ('PASSED', 'PASSED_WITH_LACKING')
																AND qa_status != 'returned'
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
													$date_tested = $row['date_tested'];
													$checked_by = $row['checked_by'];
													$date_checked = $row['date_checked'];
													$type = $row['type'];

													echo "<tr class='data-row' data-so-number='{$so_number}'>";
													echo "<td style='text-align: center;'><input type='radio' id='partial-radio' class='check-item' name='selected-so' 
														data-so='{$row['so_number']}' data-item='{$row['item_number']}' data-control='{$control_number}' data-qty='{$qty}' 
														data-completed='{$qty_completed}' style='zoom: 1;' onchange=\"populateInsert(); document.getElementById('tbl_save').disabled = true;
														document.getElementById('encl').readOnly = true; document.getElementById('so_number').disabled = true; 
														document.getElementById('item_number').disabled = true;\" /></td>";
													echo "<td style='text-align: center;'>{$so_number}</td>";
													echo "<td style='text-align: center;'>{$item_number}</td>";
													echo "<td style='text-align: center;'>{$control_number}</td>";
													echo "<td style='text-align: center;'>{$project_name}</td>";
													echo "<td style='text-align: center;'>{$cust_name}</td>";
													echo "<td style='color:green; text-align: center;'>{$qty}</td>";
													echo "<td style='color:orange;  text-align:center;'>{$qty_completed}</td>";
													echo "<td>{$prepared_by}</td>";
													echo "<td>" . date('m/d/Y', strtotime($date_prepared)) . "</td>";
													echo "<td>{$tested_by}</td>";
													echo "<td>" . date('m/d/Y', strtotime($date_tested)) . "</td>";
													echo "<td>{$checked_by}</td>";
													echo "<td>" . date('m/d/Y', strtotime($date_checked)) . "</td>";
													echo "<td>{$fpft_actual}</td>";
													echo "<td>{$type}</td>";
													echo "<td><a href='javascript:void(0)' style='text-align:center; color:green;' onclick=\"viewPDFCompleted(event, '{$control_number}');\">VIEW PDF</a></td>";
													echo "<td style='display:none;'>{$fpft_id}</td>";
													echo "<td style='display:none;'>{$iph_id}</td>";
													echo "</tr>";
												}
											} else {
												echo "<tr><td colspan='10'>No records found</td></tr>";
											}
											?>
										</tbody>
									</table>
								</div>

								<!-- sixth table -->
								<div class="tab-pane" id="returned-tab">
									<table id="returned-table" class="table table-bordered">
										<thead>
											<tr>
												<th>SO Number</th>
												<th>Item Number</th>
												<th>Control Number</th>
												<th>Project Name</th>
												<th>Customer Name</th>
												<th>Overall Quantity</th>
												<th>FPFT Quantity</th>
												<th>Type</th>
												<th>Returned To</th>
												<th>Date Returned</th>
												<th style="display: none;">Tested By</th>
												<th style="background-color:rgb(80, 80, 80); color: white;">VIEW PDF</th>
												<th style="display: none;">IPH ID</th>
												<th style="display: none;">FPFT ID</th>
												<th style="display: none;">FPFT REM</th>
												<th style="display: none;">fpft_number</th>
											</tr>
										</thead>
										<tbody>
											<?php
											// Query for table data
											$query = "
															SELECT 
																so.so_number, item.item_number, 
																iph.fpft_number AS ctrl_num,
																GROUP_CONCAT(DISTINCT CASE 
																	WHEN u.department = 'gpro' THEN CONCAT('G-', iph.fpft_number)
																	WHEN u.department = 'spro' THEN CONCAT('S-', iph.fpft_number)
																ELSE iph.fpft_number
																END SEPARATOR ', ') AS fpft_number,
																iph.qty_completed, item.qty, 
																u.user_id AS prepared_by_id, u.fullname AS prepared_by, 
																iph.date_prepared, iph.id AS iph_id, fpft.fpft_actual, fpft.pic AS tested_by_id, 
																tester.fullname AS tested_by, fpft.fpft_id AS fpft_id, so.prject_name, so.cust_name, fpft.fpft_remaining,
																CASE
																WHEN isEnclOnly = '0' THEN 'Enclosure Only'
																WHEN isEnclOnly = '1' THEN 'Elements Only'
																WHEN isEnclOnly = '2' THEN 'Enclosure with Elements'
																END AS type,
																CASE
																WHEN qh.report_to = '1' THEN 'MFG'
																WHEN qh.report_to = '2' THEN 'TSD'
																WHEN qh.report_to = '3' THEN 'DELIVERY'
																WHEN qh.report_to = '4' THEN 'QA'
																END AS report_to,
																qh.date_reported,
																iph.fpft_number AS ctrl_num
															FROM 
																so_number AS so
															LEFT JOIN 
																item ON so.so_number = item.so_number
															LEFT JOIN 
																fpft_header AS iph ON item.item_id = iph.item_id
															LEFT JOIN
																qa_header AS qh ON iph.id = qh.fpft_id
															LEFT JOIN 
																fpft ON iph.fpft_number = fpft.ctrl_num
															LEFT JOIN 
																user AS u ON iph.prepared_by = u.user_id
															LEFT JOIN 
																user AS tester ON fpft.pic = tester.user_id
															WHERE 
																is_fpft_created = 'yes' AND qa_status IN ('returned')
															ORDER BY 
																iph.id DESC;
														";

											$result = mysqli_query($con, $query);
											if (mysqli_num_rows($result) > 0) {
												while ($row = mysqli_fetch_assoc($result)) {
													$so_number = $row['so_number'];
													$item_number = $row['item_number'];
													$control_number = $row['fpft_number'];
													$qty_completed = $row['qty_completed'];
													$qty = $row['qty'];
													$report_to = $row['report_to'];
													$date_reported = $row['date_reported'];
													$iph_id = $row['iph_id'];
													$fpft_actual = $row['fpft_actual'];
													$tested_by = $row['tested_by'];
													$fpft_id = $row['fpft_id'];
													$project_name = $row['prject_name'];
													$cust_name = $row['cust_name'];
													$fpft_remaining = $row['fpft_remaining'];
													$ctrl_num = $row['ctrl_num'];
													$type = $row['type'];

													echo "<tr class='data-row' data-so-number='{$so_number}'>";
													echo "<td style='display:none;'><input type='checkbox' class='checkbox'></td>";
													echo "<td style='text-align: center;'>{$so_number}</td>";
													echo "<td style='text-align: center;'>{$item_number}</td>";
													echo "<td style='text-align: center;'>{$control_number}</td>";
													echo "<td style='text-align: center;'>{$project_name}</td>";
													echo "<td style='text-align: center;'>{$cust_name}</td>";
													echo "<td style='color:green; text-align: center;'>{$qty}</td>";
													echo "<td style='color:orange;  text-align:center;'>{$qty_completed}</td>";
													echo "<td>{$type}</td>";
													echo "<td>{$report_to}</td>";
													echo "<td>" . date('m/d/Y', strtotime($date_reported)) . "</td>";
													echo "<td style='display:none;'>{$tested_by}</td>";
													echo "<td><a href='javascript:void(0)' style='text-align:center; color:green;' onclick=\"viewPDF(event, '{$control_number}');\">VIEW PDF</a></td>";
													echo "<td style='display:none;' id='partial_id'>{$iph_id}</td>";
													echo "<td style='display:none;' id='partial_id'>{$fpft_id}</td>";
													echo "<td style='display:none;' id='partial_id'>{$fpft_remaining}</td>";
													echo "<td style='display:none;' id='partial_id'>{$ctrl_num}</td>";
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

					<!-- FIRST SCRIPT -->
					<script>
						document.addEventListener('DOMContentLoaded', function () {
							// Initialize the FPFT table on first load
							const eGridDiv = document.querySelector('#table-form');
							new agGrid.createGrid(eGridDiv, gridOptions);

							// Add event listeners for tab switching
							document.querySelectorAll('.nav-tabs a').forEach(function (tab) {
								tab.addEventListener('click', function (e) {
									e.preventDefault();

									// Remove active class from all tabs
									document.querySelectorAll('.nav-tabs li').forEach(function (li) {
										li.classList.remove('active');
									});

									// Add active class to clicked tab
									this.parentElement.classList.add('active');

									// Hide all tab content
									document.querySelectorAll('.tab-pane').forEach(function (pane) {
										pane.classList.remove('active');
									});

									// Show the selected tab content
									const tabId = this.getAttribute('href');
									document.querySelector(tabId).classList.add('active');

									// Initialize the appropriate grid
									if (tabId === '#fpft-tab') {
										const eGridDiv = document.querySelector('#table-form');
										new agGrid.createGrid(eGridDiv, gridOptions);
									} else if (tabId === '#missing-tab') {
										const eGridDiv = document.querySelector('#missing-table-form');
										new agGrid.createGrid(eGridDiv, gridOptions);
									} else if (tabId === '#lacking-tab') {
										const eGridDiv = document.querySelector('#lacking-table-form');
										new agGrid.createGrid(eGridDiv, gridOptions);
									}
								});
							});
						});
						function updateNotificationCount() {
							// Get the tables
							const checkTable = document.getElementById('check-table');
							const testTable = document.getElementById('test-table');

							// Get counts for each table separately
							let checkCount = 0;
							let testCount = 0;

							// Count check table rows
							if (checkTable) {
								const checkTbody = checkTable.querySelector('tbody');
								if (checkTbody) {
									const checkRows = checkTbody.querySelectorAll('tr:not([style*="display: none"])');
									checkRows.forEach(row => {
										if (!row.querySelector('td[colspan]')) {
											checkCount++;
										}
									});
								}
							}

							// Count test table rows
							if (testTable) {
								const testTbody = testTable.querySelector('tbody');
								if (testTbody) {
									const testRows = testTbody.querySelectorAll('tr:not([style*="display: none"])');
									testRows.forEach(row => {
										if (!row.querySelector('td[colspan]')) {
											testCount++;
										}
									});
								}
							}

							// Update notification count for check tab
							const notifCountCheck = document.getElementById('notif-count-check');
							if (notifCountCheck) {
								if (checkCount > 0) {
									notifCountCheck.textContent = checkCount;
									notifCountCheck.style.display = 'inline';
								} else {
									notifCountCheck.style.display = 'none';
								}
							}

							// Update notification count for test tab
							const notifCountTest = document.getElementById('notif-count-test');
							if (notifCountTest) {
								if (testTable) {
									const testTbody = testTable.querySelector('tbody');
									if (testTbody) {
										const testRows = testTbody.querySelectorAll('tr:not([style*="display: none"])');
										let testRowsCount = 0;
										testRows.forEach(row => {
											// Skip rows with colspan (usually "No records found" message)
											if (row.querySelector('td[colspan]')) {
												return;
											}

											// Check if the 16th column (index 15) exists and has FOR_CHECKING value
											const col15 = row.querySelector('td:nth-child(16)');
											if (!col15 || col15.textContent !== 'FOR_CHECKING') {
												testRowsCount++;
											}
										});

										if (testRowsCount > 0) {
											notifCountTest.textContent = testRowsCount;
											notifCountTest.style.display = 'inline';
										} else {
											notifCountTest.style.display = 'none';
										}
									} else {
										notifCountTest.style.display = 'none';
									}
								} else {
									notifCountTest.style.display = 'none';
								}
							}
						}

						// Call this function when the page loads
						document.addEventListener('DOMContentLoaded', function () {
							// Show tables if they're hidden
							const checkTable = document.getElementById('check-table');
							if (checkTable) {
								checkTable.style.display = 'table';
							}

							const testTable = document.getElementById('test-table');
							if (testTable) {
								testTable.style.display = 'table';
							}

							// Update the notification counts
							updateNotificationCount();
						});

						function filterTestTable() {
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
							filterTestTable();
						};

						function filterPartialTable() {
							var selectedSoNumber = document.getElementById("so_number").value;
							var tables = ["control-table", "completed-table", "check-table"];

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

						function viewPDF(event, controlNumber) {
							// Get the clicked row (the row where the viewPDF button is clicked)
							const clickedRow = event.target.closest('tr');

							// Get the data directly from the clicked row
							const soNumber = clickedRow.cells[1].innerText; // SO Number is in the 2nd column
							const itemNumber = clickedRow.cells[2].innerText; // Item Number is in the 3rd column
							const iphId = clickedRow.cells[13].innerText; // iph_id is in the 14th column
							const fpft_id = clickedRow.cells[14].innerText; // fpft_id is in the 15th column
							const ctrl_num = clickedRow.cells[16].innerText; // ctrl_num is in the 17th column

							// Log the retrieved data to the console
							console.log('SO Number:', soNumber);
							console.log('Item Number:', itemNumber);
							console.log('Control Number:', controlNumber);
							console.log('IPH ID:', iphId);
							console.log('FPFT ID:', fpft_id);

							// Open the PDF in a new window with the parameters
							window.open('fpft-pdf/test.php?so_number=' + encodeURIComponent(soNumber) +
								'&item_number=' + encodeURIComponent(itemNumber) +
								'&id=' + encodeURIComponent(iphId) +
								'&control_number=' + encodeURIComponent(ctrl_num) +
								'&fpft_id=' + encodeURIComponent(fpft_id));
						}

						function viewPDFCompleted(event, controlNumber) {
							// Get the clicked row (the row where the viewPDF button is clicked)
							const clickedRow = event.target.closest('tr');

							// Get the data directly from the clicked row
							const soNumber = clickedRow.cells[1].innerText; // SO Number is in the 2nd column
							const itemNumber = clickedRow.cells[2].innerText; // Item Number is in the 3rd column
							const fpft_id = clickedRow.cells[17].innerText; // fpft_id is in the 18th column
							const iphId = clickedRow.cells[18].innerText; // iph_id is in the 19th column

							// Log the retrieved data to the console
							console.log('SO Number:', soNumber);
							console.log('Item Number:', itemNumber);
							console.log('Control Number:', controlNumber);
							console.log('IPH ID:', iphId);
							console.log('FPFT ID:', fpft_id);

							// Open the PDF in a new window with the parameters
							window.open('fpft-pdf-completed/test.php?so_number=' + encodeURIComponent(soNumber) +
								'&item_number=' + encodeURIComponent(itemNumber) +
								'&id=' + encodeURIComponent(iphId) +
								'&fpft_id=' + encodeURIComponent(fpft_id));
						}

						$(document).ready(function () {
							$("#submit-report-to").click(function () {
								// Get selected report_to value
								var reportTo = $("#report_to").val();

								// Array to store selected SO numbers, item numbers, and control numbers
								var selectedItems = [];

								// Loop through all checked checkboxes for missing items
								$("input[name='selected-missing']:checked").each(function () {
									// Get the row data
									var row = $(this).closest('tr');

									// Get the SO number, item number, and control number from the row
									var soNumber = row.find('td:eq(1)').text();
									var itemNumber = row.find('td:eq(2)').text();
									var fpftNumber = row.find('td:eq(8)').text();

									// Add the item to the selectedItems array with type
									selectedItems.push({
										so_number: soNumber,
										item_number: itemNumber,
										fpft_number: fpftNumber,
										type: 'missing'
									});
								});

								// Loop through all checked checkboxes for lacking items
								$("input[name='selected-lacking']:checked").each(function () {
									// Get the row data
									var row = $(this).closest('tr');

									// Get the SO number, item number, and control number from the row
									var soNumber = row.find('td:eq(1)').text();
									var itemNumber = row.find('td:eq(2)').text();
									var fpftNumber = row.find('td:eq(9)').text();

									// Add the item to the selectedItems array with type
									selectedItems.push({
										so_number: soNumber,
										item_number: itemNumber,
										fpft_number: fpftNumber,
										type: 'lacking'
									});
								});

								// Check if any items are selected
								if (selectedItems.length === 0) {
									alert("Please select at least one item to report.");
									return;
								}

								// Confirm before submitting if multiple items are selected
								if (selectedItems.length > 1) {
									if (!confirm("You are about to update " + selectedItems.length + " items to " + reportTo.toUpperCase() + ". Continue?")) {
										return;
									}
								}

								// Show loading indicator
								var submitBtn = $(this);
								var originalText = submitBtn.html();
								submitBtn.html('<i class="icon icon-spinner icon-spin"></i> Processing...');
								submitBtn.prop('disabled', true);

								// If reportTo is MFG (1), first check for FPFT counts and show confirmation
								if (reportTo === 'mfg') {
									$.ajax({
										url: 'process/update_report_to.php',
										type: 'POST',
										data: {
											items: JSON.stringify(selectedItems),
											report_to: reportTo,
											action: 'check_fpft_counts' // Special action to check counts first
										},
										success: function (response) {
											try {
												var result = JSON.parse(response);
												if (result.success) {
													// Show the SweetAlert with FPFT counts
													if (result.fpft_counts && result.fpft_counts.length > 0) {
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
																// User confirmed, proceed with the actual update
																processUpdate(selectedItems, reportTo, submitBtn, originalText);
															} else {
																// User cancelled, reset button
																submitBtn.html(originalText);
																submitBtn.prop('disabled', false);
															}
														});
													} else {
														// No FPFT counts returned, just proceed
														processUpdate(selectedItems, reportTo, submitBtn, originalText);
													}
												} else {
													alert("Error: " + result.message);
													// Reset button
													submitBtn.html(originalText);
													submitBtn.prop('disabled', false);
												}
											} catch (e) {
												console.error(e);
												alert("Error processing response from server");
												// Reset button
												submitBtn.html(originalText);
												submitBtn.prop('disabled', false);
											}
										},
										error: function () {
											alert("An error occurred while checking FPFT counts.");
											// Reset button
											submitBtn.html(originalText);
											submitBtn.prop('disabled', false);
										}
									});
								} else {
									// For other departments, proceed directly
									processUpdate(selectedItems, reportTo, submitBtn, originalText);
								}
							});

							// Function to process the actual update
							function processUpdate(selectedItems, reportTo, submitBtn, originalText) {
								$.ajax({
									url: 'process/update_report_to.php',
									type: 'POST',
									data: {
										items: JSON.stringify(selectedItems),
										report_to: reportTo,
										action: 'update', // Action to perform the actual update
										confirmed: true // Flag indicating user confirmed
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
											console.error(e);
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
							}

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
									$("#retrieve-test").hide();
									$("#retrieve-check").hide();
									$("#fpft_container").hide();
									$("#control_widget").hide();
									$("#total-sets-row").hide();
								} else if (target === "#assign-tab") {
									$('#form-tab1').hide().removeClass('active');
									$("#control-table").hide();
									$('#form-tab2').hide().removeClass('active');
									$('#form-tab3').show().addClass('active');
									$("#assign-table").show();
									$("#report_to_div").hide();
									document.getElementById("control_tab_div").style.height = "120px";
									$("#missing-link").hide();
									$("#lacking-link").hide();
									$("#retrieve-test").hide();
									$("#retrieve-check").hide();
									$("#fpft_container").hide();
									$("#total_rem_div").hide();
									$("#total-sets-row").hide();
								} else if (target === "#test-tab") {
									$('#form-tab1').hide().removeClass('active');
									$("#control-table").hide();
									$('#form-tab2').show().addClass('active');
									$('#form-tab3').hide().removeClass('active');
									$("#test-table").show();
									$("#check_save").hide();
									$("#tbl_save").show();
									$("#report_to_div").hide();
									document.getElementById("control_tab_div").style.height = "120px";
									$("#missing-link").hide();
									$("#lacking-link").hide();
									$("#retrieve-test").show();
									$("#retrieve-check").hide();
									$("#fpft_container").show();
									$("#total_rem_div").show();
									$("#control_widget").show();
									$("#total-sets-row").show();
								}
								else if (target === "#check-tab") {
									$('#form-tab1').hide().removeClass('active');
									$("#control-table").hide();
									$('#form-tab2').show().addClass('active');
									$('#form-tab3').hide().removeClass('active');
									$("#check-table").show();
									$("#check_save").show();
									$("#tbl_save").hide();
									$("#report_to_div").show();
									document.getElementById("control_tab_div").style.height = "180px";
									$("#missing-link").show();
									$("#lacking-link").show();
									$("#retrieve-test").hide();
									$("#retrieve-check").show();
									$("#fpft_container").show();
									$("#total_rem_div").show();
									$("#control_widget").show();
									$("#total-sets-row").show();
								}
								else if (target === "#completed-tab") {
									$('#form-tab1').show().removeClass('active');
									$("#control-table").hide();
									$('#form-tab2').hide().addClass('active');
									$('#form-tab3').hide().removeClass('active');
									$("#test-table").hide();
									$("#completed-table").show();
									$("#check_save").hide();
									$("#tbl_save").hide();
									$("#missing-link").hide();
									$("#lacking-link").hide();
									$("#retrieve-test").hide();
									$("#retrieve-check").hide();
									$("#fpft_container").hide();
									$("#control_widget").hide();
									$("#report_to_div").hide();
									$("#total-sets-row").hide();
									document.getElementById("control_tab_div").style.height = "120px";
									document.getElementById("receive_fpft").style.display = "none";
									document.getElementById("partial_qty").style.display = "none";
									document.getElementById("partial_qty_label").style.display = "none";
									document.getElementById("partial_qty_label").parentElement.style.display = "none";
								}
								else if (target === "#returned-tab") {
									$('#form-tab1').show().removeClass('active');
									$("#control-table").hide();
									$('#form-tab2').hide().addClass('active');
									$('#form-tab3').hide().removeClass('active');
									$("#test-table").hide();
									$("#completed-table").show();
									$("#check_save").hide();
									$("#tbl_save").hide();
									$("#missing-link").hide();
									$("#lacking-link").hide();
									$("#retrieve-test").hide();
									$("#retrieve-check").hide();
									$("#fpft_container").hide();
									$("#control_widget").hide();
									$("#report_to_div").hide();
									$("#total-sets-row").hide();
									document.getElementById("control_tab_div").style.height = "120px";
									document.getElementById("receive_fpft").style.display = "none";
									document.getElementById("partial_qty").style.display = "none";
									document.getElementById("partial_qty_label").style.display = "none";
									document.getElementById("partial_qty_label").parentElement.style.display = "none";
								}
							});

							// Initially hide the update-table when the page loads
							$("#test-table").hide();
							$("#missing-link").hide();
							$("#lacking-link").hide();
							$("#total_rem_div").hide();
						});

						function searchFPFT(query) {
							const partialTable = document.getElementById("control-table");
							const testTable = document.getElementById("test-table");
							const checkTable = document.getElementById("check-table");
							const completedTable = document.getElementById("completed-table");
							const assignTable = document.getElementById("assign-table");

							filterSearch(partialTable, query);
							filterSearch(testTable, query);
							filterSearch(checkTable, query);
							filterSearch(completedTable, query);
							filterSearch(assignTable, query);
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
										// document.getElementById('control_num_update').value = response.fpft_number || '';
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
										document.getElementById('gen_remarks_update').value = response.gen_remarks || '';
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
											document.getElementById('gen_remarks').value = response.gen_remarks;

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

			<div class="container-fluid" id="fpft_container" style="display: none;">
				<div class="row mt-3" id="total-sets-row" style="display: none;">
					<div class="col-12 text-center">
						<div>
							<label for="total-sets" style="font-size: 1.5em;">FPFT Quantity:</label>
							<span id="total-sets" style="font-size: 1.5em;">0</span>
						</div>
					</div>
				</div>
				<div class="row-fluid">
					<div class="span12">
						<div class="widget-box">
							<div class="widget-title">
								<span class="icon"> <i class="icon-info-sign"></i> </span>
								<ul class="nav nav-tabs">
									<li class="active"><a href="#fpft-tab" data-toggle="tab">FPFT TABLE</a></li>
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
												<th>Report To</th>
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
												<th>Report To</th>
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
		</div>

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

							let so_return = data.so_return;

							// Second AJAX call to get items with qty
							$.ajax({
								type: "POST",
								url: "process/selectItem.php",
								data: { so_return: so_return },
								dataType: "json",
								success: function (data) {
									$('#item_number').empty(); // Clear existing options

									// Populate dropdown and include qty as a data attribute
									$.each(data, function (index, item) {
										$('#item_number').append($('<option>', {
											value: item.item_select,
											text: item.item_select,
											"data-qty": item.qty // Store qty in a data attribute
										}));
									});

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
				{ id: 1, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" },
				{ id: 2, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" },
				{ id: 3, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" },
				{ id: 4, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" },
				{ id: 5, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" },
				{ id: 6, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" },
				{ id: 7, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" },
				{ id: 8, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" },
				{ id: 9, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" },
				{ id: 10, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" },
				{ id: 11, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" },
				{ id: 12, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" },
				{ id: 13, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" },
				{ id: 14, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" },
				{ id: 15, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" },
				{ id: 16, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" },
				{ id: 17, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" },
				{ id: 18, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "", col7: "", col8: "", col9: "", col10: "" }
			];

			var newGivenTable = [];

			$(document).ready(function () {
				let gridHasChanges = false;

				const columnDefs = [
					{ field: 'col1', headerName: "", editable: false, width: 50, sortable: false, suppressMovable: true },
					{
						field: 'col2', headerName: "SELECT TYPE", editable: true, width: 200, sortable: false, suppressMovable: true, cellEditor: 'agSelectCellEditor',
						cellEditorParams: {
							values: ["", "CATEGORY:"]
						},
						onCellValueChanged: function (params) {
							if (params.data.col2 === "CATEGORY:") {
								// Set col9 to true when col2 is "CATEGORY:"
								params.data.col9 = true;

								// Refresh the relevant cells
								params.api.refreshCells({
									rowNodes: [params.node],
									columns: ["col5", "col6", "col8", "col9", "col10"], // Include col8 and col9 for updates
								});
							} else {
								// Reset col9 to false if col2 is not "CATEGORY:"
								params.data.col9 = false;

								params.api.refreshCells({
									rowNodes: [params.node],
									columns: ["col9", "col10"],
								});
							}
						}
					},
					{ field: 'col3', headerName: "DESCRIPTION", editable: true, sortable: false, suppressMovable: true, width: 400, cellEditor: 'col3AutoCom' },
					{ field: 'col4', headerName: "UNIT QTY", editable: false, sortable: false, suppressMovable: true, width: 120, cellEditor: 'col4NumOnly' },
					{ field: 'col5', headerName: "TOTAL QTY", editable: p => p.data.col2 !== "CATEGORY:", sortable: false, suppressMovable: true, cellEditor: 'col4NumOnly', width: 125 },
					{ field: 'col6', headerName: "UOM", editable: p => p.data.col2 !== "CATEGORY:", sortable: false, suppressMovable: true, width: 100, cellEditor: 'col5UOM' },
					{ field: 'col7', headerName: "REMARKS", editable: params => params.data.col2 !== "CATEGORY:", sortable: false, suppressMovable: true, width: 350 },
					{ field: 'col8', headerName: "ITEM ID", hide: true, editable: false, sortable: false, suppressMovable: true, width: 70 },
					{
						field: 'col9', headerName: "STATUS", editable: false, sortable: false, suppressMovable: true, width: 120, cellStyle: { 'text-align': 'center' }, width: 90,
						cellRenderer: params => {
							const checkbox = document.createElement('input');
							checkbox.type = 'checkbox';
							checkbox.checked = params.value;
							checkbox.disabled = params.data.col2 === "CATEGORY:";
							checkbox.addEventListener('change', function () {
								params.data.col9 = checkbox.checked;
								if (checkbox.checked) {
									params.data.col10 = "";
								}
								params.api.refreshCells({
									rowNodes: [params.node],
									columns: ["col10"]
								});
							});
							return checkbox;
						}
					},
					{
						field: 'col10', headerName: "QTY RECEIVED", editable: params => !params.data.col9, sortable: false, suppressMovable: true, width: 150, cellStyle: { 'text-align': 'center' }
					},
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
											col8: "",
											col9: false,
											col10: ""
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
									gridApi.getColumnDef('col6').editable = function (params) {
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
							// Get the last row's index
							const rowCount = gridApi.getDisplayedRowCount();
							const nextId = rowCount + 1; // Simple sequential ID

							const newRowData = {
								id: nextId, // Use sequential ID
								col1: "",
								col2: "",
								col3: "",
								col4: "",
								col5: "",
								col6: "",
								col7: "",
								col8: "",
								col9: false,
								col10: ""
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
										(row.col7 && row.col7.trim() !== '') ||
										(row.col8 && row.col8.trim() !== '') ||
										(row.col9 && row.col9.trim() !== false)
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
										(row.col8 && row.col8.trim() !== '') ||
										(row.col9 && row.col9.trim() !== false)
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
								rowData.col8 === "" ? null : rowData.col8,
								rowData.col9 === "" ? null : rowData.col9,
								rowData.col10 === "" ? null : rowData.col10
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
										rowData2.col9 === "" ? null : rowData2.col9,
										rowData2.col10 === "" ? null : rowData2.col10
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
											rowData3.col9 === "" ? null : rowData3.col9,
											rowData3.col10 === "" ? null : rowData3.col10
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
					var header_id = row.cells[8].innerText.trim();
					var ctrl_num = row.cells[13].innerText.trim();
					var qty_completed = row.cells[7].innerText.trim();

					if (sonum === "" || sonum === null) {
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
					}

					// Validate finalData only if it exists
					if (finalData && finalData.length > 0) {
						for (let i = 0; i < finalData.length; i++) {
							const category = finalData[i]; // Current category object
							const categoryType = category.type; // e.g., "CATEGORY", "OUT", or "NONE"
							const categoryData = category.data; // Array of data rows

							for (let j = 0; j < categoryData.length; j++) {
								const [_, desc, qty, uom, remarks, itemId, status, qtyReceived] = categoryData[j]; // Extract relevant fields

								// Check for empty or incomplete values
								const isDescEmpty = !desc;
								const isUomEmpty = !uom;
								const isStatusChecked = status; // col8 (checkbox)
								const isQtyReceivedEmpty = !qtyReceived; // col9

								// if ((desc && isUomEmpty) ||
								// 	(uom && isDescEmpty)) {
								// 	Swal.fire({
								// 		title: 'Data is INCOMPLETE',
								// 		text: `Please complete the data for type ${categoryType} at row ${j + 1}. Check DESCRIPTION and UOM.`,
								// 		icon: 'error',
								// 		confirmButtonText: 'OK'
								// 	});
								// 	return;
								// } else if (desc && isUomEmpty) {
								// 	Swal.fire({
								// 		title: 'Data is incomplete',
								// 		text: `Please complete the data for DESCRIPTION "${desc}" in type ${categoryType}. UOM is required.`,
								// 		icon: 'error',
								// 		confirmButtonText: 'OK'
								// 	});
								// 	return;
								// } else if (uom && isDescEmpty) {
								// 	Swal.fire({
								// 		title: 'Data is incomplete',
								// 		text: `Please complete the data for UOM "${uom}" in type ${categoryType}. DESCRIPTION is required.`,
								// 		icon: 'error',
								// 		confirmButtonText: 'OK'
								// 	});
								// 	return;
								// }

								// // New validation for col8 (STATUS) and col9 (QTY RECEIVED)
								// if (!isStatusChecked && isQtyReceivedEmpty) {
								// 	Swal.fire({
								// 		title: 'Missing QTY RECEIVED',
								// 		text: `Since STATUS is unchecked at row ${j + 1}, QTY RECEIVED must have a value.`,
								// 		icon: 'error',
								// 		confirmButtonText: 'OK'
								// 	});
								// 	return;
								// } else if (isStatusChecked) {
								// 	// If STATUS is checked, clear QTY RECEIVED (optional)
								// 	categoryData[j][7] = null; // Clear col9 (qtyReceived)
								// }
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
					formData.append("ctrl_num", JSON.stringify(ctrl_num));
					formData.append("qty_completed", JSON.stringify(qty_completed));
					formData.append("sonum", JSON.stringify(sonum));

					$.ajax({
						type: "POST",
						url: "process/fpft_for_testing.php",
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
								rowData.col9 === "" ? null : rowData.col9,
								rowData.col10 === "" ? null : rowData.col10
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
										rowData2.col9 === "" ? null : rowData2.col9,
										rowData2.col10 === "" ? null : rowData2.col10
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
											rowData3.col9 === "" ? null : rowData3.col9,
											rowData3.col10 === "" ? null : rowData3.col10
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
					var header_id = row.cells[8].innerText.trim();
					var ctrl_num = row.cells[12].innerText.trim();
					var qty_completed = row.cells[7].innerText.trim();

					if (sonum === "" || sonum === null) {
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
					}

					// Only validate finalData if it exists and has content
					if (finalData && finalData.length > 0) {
						for (let i = 0; i < finalData.length; i++) {
							const category = finalData[i]; // Current category object
							const categoryType = category.type; // e.g., "CATEGORY", "OUT", or "NONE"
							const categoryData = category.data; // Array of data rows

							for (let j = 0; j < categoryData.length; j++) {
								const [_, desc, qty, uom, remarks, itemId, status, qtyReceived] = categoryData[j]; // Extract relevant fields

								// Check for empty or incomplete values
								const isDescEmpty = !desc;
								const isUomEmpty = !uom;
								const isStatusChecked = status; // col8 (checkbox)
								const isQtyReceivedEmpty = !qtyReceived; // col9

								// if ((desc && isUomEmpty) ||
								// 	(uom && isDescEmpty)) {
								// 	Swal.fire({
								// 		title: 'Data is INCOMPLETE',
								// 		text: `Please complete the data for type ${categoryType} at row ${j + 1}. Check DESCRIPTION and UOM.`,
								// 		icon: 'error',
								// 		confirmButtonText: 'OK'
								// 	});
								// 	return;
								// } else if (desc && isUomEmpty) {
								// 	Swal.fire({
								// 		title: 'Data is incomplete',
								// 		text: `Please complete the data for DESCRIPTION "${desc}" in type ${categoryType}. UOM is required.`,
								// 		icon: 'error',
								// 		confirmButtonText: 'OK'
								// 	});
								// 	return;
								// } else if (uom && isDescEmpty) {
								// 	Swal.fire({
								// 		title: 'Data is incomplete',
								// 		text: `Please complete the data for UOM "${uom}" in type ${categoryType}. DESCRIPTION is required.`,
								// 		icon: 'error',
								// 		confirmButtonText: 'OK'
								// 	});
								// 	return;
								// }

								// // New validation for col8 (STATUS) and col9 (QTY RECEIVED)
								// if (!isStatusChecked && isQtyReceivedEmpty) {
								// 	Swal.fire({
								// 		title: 'Missing QTY RECEIVED',
								// 		text: `Since STATUS is unchecked at row ${j + 1}, QTY RECEIVED must have a value.`,
								// 		icon: 'error',
								// 		confirmButtonText: 'OK'
								// 	});
								// 	return;
								// } else if (isStatusChecked) {
								// 	// If STATUS is checked, clear QTY RECEIVED (optional)
								// 	categoryData[j][8] = null; // Clear col9 (qtyReceived)
								// }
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
					formData.append("ctrl_num", JSON.stringify(ctrl_num));
					formData.append("qty_completed", JSON.stringify(qty_completed));
					formData.append("sonum", JSON.stringify(sonum));

					$.ajax({
						type: "POST",
						url: "process/fpft_for_checking.php",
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
				});

				$("#receive_fpft").on("click", function () {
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
								url: "process/fpft_for_receive.php",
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

				$('#control-table thead tr th:first').html('<input type="checkbox" id="select-all" />');
				$('#assign-table thead tr th:first').html('<input type="checkbox" id="select-all" />');
				var gridApi; // Global variable for gridApi

				$("#assign_fpft").on("click", function () {
					// Get the selected QA engineer
					var qa_engineer = $("#qa_engineer").val();

					// Check if QA engineer is selected
					if (qa_engineer === "") {
						Swal.fire({
							title: 'Error!',
							text: 'Please select a QA Engineer first.',
							icon: 'error'
						});
						return;
					}

					// Get all selected checkboxes
					var selectedItems = [];
					$(".check-item:checked").each(function () {
						selectedItems.push($(this).closest("tr").find("td:eq(8)").text()); // iph_id is in the 9th column (index 8)
					});

					// Check if at least one item is selected
					if (selectedItems.length === 0) {
						alert("Please select at least one item to assign.");
						return;
					}

					// Send AJAX request
					$.ajax({
						url: "process/assign_fpft_qa.php",
						type: "POST",
						data: {
							qa_engineer: qa_engineer,
							fpft_ids: selectedItems
						},
						success: function (response) {
							var result = JSON.parse(response);
							if (result.status === "success") {
								Swal.fire({
									title: 'Success!',
									text: 'FPFT successfully assigned to ' + qa_engineer,
									icon: 'success'
								}).then(() => {
									location.reload();
								});
							} else {
								Swal.fire({
									title: 'Error!',
									text: result.message || 'An error occurred',
									icon: 'error'
								});
							}
						},
						error: function () {
							alert("Something went wrong. Please try again.");
						}
					});
				});

				$("#retrieve-test").on("click", function () {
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
						var header_id = row.cells[8].innerText.trim();

						$.ajax({
							url: 'process/populateData.php',
							type: 'POST',
							data: {
								so_number: sonum,
								item_number: itm,
								iph_id: header_id
							},
							success: function (response) {
								var data = JSON.parse(response);

								// Extracting values from the response
								var descriptions = data.descriptions || [];
								var bomItems = data.bom_items || [];

								// Check if no data was retrieved
								if (descriptions.length === 0 && bomItems.length === 0) {
									Swal.fire({
										title: 'Information',
										text: 'This FPFT is Enclosure Only',
										icon: 'info'
									});
									return;
								}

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

									// Function to populate rows with data
									function populateRows(items, isBom = false) {
										items.forEach(function (itemData) {
											var category = isBom ? itemData.bom_category_name : itemData.category;
											var description = isBom ? itemData.bom_description : itemData.description;
											var qty = isBom ? itemData.bom_qty : (itemData.boc_qty || itemData.desc_qty);
											var uom = isBom ? (itemData.bom_qty > 1 ? 'PCS' : 'PC') : itemData.uom;
											var remarks = isBom ? '' : itemData.remarks;
											var id = isBom ? '' : itemData.id;
											var cat_id = isBom ? itemData.bom_category_id : itemData.category_id;
											var testing_status = isBom ? '' : itemData.testing_status;
											var qty_received = isBom ? '' : itemData.qty_received;
											var total_bom_qty = itemData.total_bom_qty;

											// print number of sets for reference
											if (!isBom) {
												$("#total-sets").text(itemData.qty_completed || '');
											}

											// Add category row if it's a new category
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

											// Ensure we have enough rows
											while (rowIndex > gridApi.getDisplayedRowCount() - 2) {
												$("#add-new-row").click();
											}

											// Add item details
											gridApi.forEachNode(function (node) {
												if (node.data.id === rowIndex) {
													node.setDataValue('col3', description);
													node.setDataValue('col4', qty || '');
													node.setDataValue('col5', isBom ? itemData.total_bom_qty : (itemData.desc_qty || itemData.total_bom_qty));
													node.setDataValue('col6', uom || '');
													node.setDataValue('col7', remarks || '');
													node.setDataValue('col8', id || '');

													if (!isBom) {
														// Update col9 based on testing_status value
														var isPassed = testing_status === 'PASSED';
														node.data.col9 = isPassed;

														// Set col10 value based on testing_status
														node.setDataValue('col10', isPassed ? '' : (qty_received || ''));
													}
												}
											});
											rowIndex++;
										});
									}

									// Populate FPFT data first
									populateRows(descriptions);

									// Then populate BOM data (which already excludes duplicates)
									populateRows(bomItems, true);

									// Add empty row at the end
									gridApi.forEachNode(function (node) {
										if (node.data.id === rowIndex) {
											node.setDataValue('col2', '');
											node.setDataValue('col3', '');
										}
									});

									// Refresh grid
									gridApi.refreshCells({ force: true });

									// Make columns non-editable after data is retrieved
									gridApi.getColumnDef('col2').editable = false;
									gridApi.getColumnDef('col3').editable = false;
									gridApi.getColumnDef('col4').editable = false;
									gridApi.getColumnDef('col5').editable = false;
									gridApi.refreshCells();
								} else {
									console.error("gridApi is not initialized.");
								}

								// Trigger the logic again if needed
								if (attempt < 2) {
									triggerLogic(attempt + 1);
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
				// Variable to track if any items are selected
				var itemsSelected = false;

				// Modify the missing-tab display initially
				$(document).ready(function () {
					// Check if the table is empty or has no selections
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

				// Modify the retrieve-check click handler
				$("#retrieve-check").on("click", function () {
					// Disable and enable buttons
					$("#so_submit").prop("disabled", true);
					$("#tbl_save").prop("disabled", false);

					// Get the selected SO
					var selectedSoNumber = document.querySelector('input[name="selected-so"]:checked');

					if (!selectedSoNumber) {
						Swal.fire({
							title: 'Error',
							text: 'Please select SO first.',
							icon: 'error'
						});
						return;
					}

					// Get the selected row
					var row = selectedSoNumber.closest('tr');
					var soNumber = row.cells[1].innerText.trim();
					var itemNumber = row.cells[2].innerText.trim();
					var header_id = row.cells[8].innerText.trim();

					// Set the SO number and item number in the form
					$("#so_number_update").val(soNumber);
					$("#item_number_update").val(itemNumber);

					// Update the missing-tab with the same SO and item number
					// This uses the existing data from the table without making a new AJAX call
					var missingTableBody = $("#missing-tab table tbody");

					// Clear previous content
					missingTableBody.empty();

					// Filter the missing materials table to show only the selected SO and item
					$.ajax({
						url: 'process/get_missing_items.php',
						type: 'POST',
						data: {
							so_number: soNumber,
							item_number: itemNumber
						},
						success: function (response) {
							missingTableBody.html(response);

							// Set flag that items are selected
							itemsSelected = true;

							// Count missing materials and update the tab label
							var missingCount = $('#missing-table-form tbody tr').length;

							// If we have the "No missing items found" row, set count to 0
							if (missingCount === 1 && $('#missing-table-form tbody tr td[colspan]').length > 0) {
								missingCount = 0;
							}

							// Update the missing materials tab label with count
							if (missingCount > 0) {
								// Remove existing count span if it exists
								$("#missing-link span").remove();
								// Add new count span
								$("#missing-link").append('<span style="color: red; margin-left: 5px; font-weight: bold;">(' + missingCount + ')</span>');
							} else {
								// If no missing materials, remove the count
								$("#missing-link span").remove();
							}
						},
						error: function () {
							missingTableBody.html("<tr><td colspan='7' style='text-align:center;'>Error loading missing items</td></tr>");
							// Remove count on error
							$("#missing-link span").remove();
						}
					});

					// Update the lacking-tab with the same SO and item number
					var lackingTableBody = $("#lacking-tab table tbody");

					// Clear previous lacking content
					lackingTableBody.empty();

					// Fetch lacking items for the selected SO and item
					$.ajax({
						url: 'process/get_lacking_items.php',  // You'll need to create this PHP file
						type: 'POST',
						data: {
							so_number: soNumber,
							item_number: itemNumber
						},
						success: function (response) {
							lackingTableBody.html(response);

							// Count lacking items and update the tab label
							var lackingCount = $('#lacking-table-form tbody tr').length;

							// If we have the "No lacking items found" row, set count to 0
							if (lackingCount === 1 && $('#lacking-table-form tbody tr td[colspan]').length > 0) {
								lackingCount = 0;
							}

							// Update the lacking items tab label with count
							if (lackingCount > 0) {
								// Remove existing count span if it exists
								$("#lacking-link span").remove();
								// Add new count span
								$("#lacking-link").append('<span style="color: red; margin-left: 5px; font-weight: bold;">(' + lackingCount + ')</span>');
							} else {
								// If no lacking items, remove the count
								$("#lacking-link span").remove();
							}
						},
						error: function () {
							lackingTableBody.html("<tr><td colspan='7' style='text-align:center;'>Error loading lacking items</td></tr>");
							// Remove count on error
							$("#lacking-link span").remove();
						}
					});

					// Function to handle the logic
					function triggerLogic(attempt) {
						var sonum = $("#so_number_update").val();
						var itm = $("#item_number_update").val();

						$.ajax({
							url: 'process/populateData.php',
							type: 'POST',
							data: {
								so_number: sonum,
								item_number: itm,
								iph_id: header_id
							},
							success: function (response) {
								var data = JSON.parse(response);

								// Extracting values from the response
								var descriptions = data.descriptions || [];

								// Check if no data was retrieved
								if (descriptions.length === 0) {
									Swal.fire({
										title: 'Information',
										text: 'This FPFT is Enclosure Only',
										icon: 'info'
									});
									return;
								}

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

									// Populate data into the grid
									descriptions.forEach(function (descData) {
										var category = descData.category;
										var description = descData.description;
										var desc_qty = descData.desc_qty;
										var uom = descData.uom;
										var remarks = descData.remarks;
										var id = descData.id;
										var cat_id = descData.category_id;
										var testing_status = descData.testing_status;
										var qty_received = descData.qty_received;
										var boc_qty = descData.boc_qty;
										var qty_completed = descData.qty_completed;

										// print number of sets for reference
										$("#total-sets").text(qty_completed);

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
												node.setDataValue('col4', boc_qty || '');
												node.setDataValue('col5', desc_qty || '');
												node.setDataValue('col6', uom || '');
												node.setDataValue('col7', remarks || '');
												node.setDataValue('col8', id);

												// Update col9 based on testing_status value
												var isPassed = testing_status === 'PASSED';
												node.data.col9 = isPassed;

												// Set col10 value based on testing_status
												node.setDataValue('col10', isPassed ? '' : (qty_received || ''));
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

									// After updating all rows, add this:
									gridApi.refreshCells({ force: true });

									// Make columns non-editable after data is retrieved
									gridApi.getColumnDef('col2').editable = false;
									gridApi.getColumnDef('col3').editable = false;
									gridApi.getColumnDef('col5').editable = false;
									gridApi.getColumnDef('col6').editable = false;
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