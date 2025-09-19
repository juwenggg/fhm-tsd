<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "mfg") {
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
			.checker {
				opacity: 0;
			}

			.ag-range-selection-border-style {
				background: green !important;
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
									<li class="active"><a id="#insert-link"data-toggle="tab" href="#tab1">INSERT</a></li>
									<!-- onclick="location.hash='#tab1'"> -->
									<!-- <li><a data-toggle="tab" href="#tab2" >UPDATE</a></li>onclick="location.hash='#tab2'" TO RWMOVW-->
								</ul>
							</div>
							<div class="widget-content">
								<div id="tab1" class="tab-pane active">
									<div id="form-tab1" class="form-container active">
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
													<select name="so_number" id="so_number" class="span10">
														<option value="">----------------------------------</option>
														<?php
														//i.is_bocUpload IN ('no')
														$sql_getSo = "SELECT
														i.so_number
														FROM item i
														LEFT JOIN so_number s
														ON i.so_number = s.so_number
														WHERE s.`status` IN ('pending')
														AND i.`status` IN ('pending')
														GROUP BY i.so_number";
														$result = mysqli_query($con, $sql_getSo);
														if (mysqli_num_rows($result) > 0) {
															while ($row = mysqli_fetch_assoc($result)) {
																$_SESSION['so_num'] = $row['so_number'];
																?>
																<option value="<?php echo $_SESSION['so_num']; ?>">
																	<?php echo $row['so_number']; ?>
																</option>
																<?php
															}
														}
														?>
													</select>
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
											<!-- remove later -->
											<!--<input type="checkbox" class="ui-checkbox">-->
											<div class="control-group">
												<label class="control-label">SELECT ITEM NUMBER :</label>
												<div class="controls">
													<select name="item_number" id="item_number" class="span10">
														<!--<option value=""></option>-->
														<!-- this will render base on the script-->
													</select>
												</div>
											</div>

											<div class="control-group">
												<label class="control-label">FPFT CONTROL NUMBER :</label>
												<div class="controls">
													<input type="text" name="control_num" id="control_num" class="span10">
												</div>
											</div>

											<div class="control-group">
												<label class="control-label">ENCLOSURE :</label>
												<div class="controls">
													<input type="text" name="encl" id="encl" class="span10">
												</div>
											</div>

											<div class="control-group">
												<label class="control-label">GENERAL REMARKS :</label>
												<div class="controls">
													<textarea type="text" name="gen_remarks" id="gen_remarks"
														class="span10"></textarea>
												</div>
											</div>

											<div class="form-actions">
												<button type="button" id="so_submit" name="so_submit"
													class="btn btn-success btn-sub-1" disabled>SUBMIT</button>
												<!--<button type="button" id="test_button" class="btn btn-info">Test</button>-->
											</div>
											<p id="errorlogs"></p>
										</form>
									</div>
									<!-- both for tab switching -->
								</div>

								<!-- both for tab switching -->




								<div id="tab2" class="tab-pane">
									<div id="form-tab2" class="form-container">
										<form action="" method="post" class="form-horizontal">
											<div class="control-group">
												<label class="control-label">UPDATE SO NUMBER :</label>
												<div class="controls">
													<span class="add-on bg_lg"></span><input type="text"
														id="so_number_update" class="span10" name="so_number_update"
														readonly />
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
											<!-- remove later -->
											<!--<input type="checkbox" class="ui-checkbox">-->
											<div class="control-group">
												<label class="control-label">SELECT ITEM NUMBER :</label>
												<div class="controls">
													<span class="add-on bg_lg"></span><input type="text"
														id="item_number_update" class="span10" name="item_number_update"
														readonly />
												</div>
											</div>

											<div class="control-group">
												<label class="control-label">FPFT CONTROL NUMBER :</label>
												<div class="controls">
													<input type="text" name="control_num" id="control_num" class="span10">
												</div>
											</div>

											<div class="control-group">
												<label class="control-label">ENCLOSURE :</label>
												<div class="controls">
													<input type="text" name="encl" id="encl" class="span10">
												</div>
											</div>

											<div class="control-group">
												<label class="control-label">GENERAL REMARKS :</label>
												<div class="controls">
													<textarea type="text" name="gen_remarks" id="gen_remarks"
														class="span10"></textarea>
												</div>
											</div>

											<div class="form-actions">
												<button type="button" id="so_submit" name="so_submit"
													class="btn btn-success btn-sub-1" disabled>SUBMIT</button>
												<!--<button type="button" id="test_button" class="btn btn-info">Test</button>-->
											</div>
											<p id="errorlogs"></p>
										</form>
									</div>
								</div>
								<!--wigdet content -->
							</div>

						</div>
					</div>

					<script type="text/javascript">
						//this is for the tab switch also the form will switch
						$(document).ready(function () {
							$('.form-container').not('.active').hide();
							$('.nav-tabs a').click(function (e) {
								e.preventDefault();
								var target = $(this).attr('href');
								$('.form-container').hide();
								$(target + ' .form-container').show().siblings('.form-container').hide();
								$(target + ' .form-container').first().addClass('active').show();
								$(target + ' .form-container').not(':first').removeClass('active').hide();

								if (target === '#tab1') {
									$('#form-tab1').show().addClass('active');
								} else if (target === '#tab2') {
									$('#form-tab2').show().addClass('active');
									$('#form-tab1').hide().removeClass('active');
								}
							});

							/*var hash = window.location.hash;
							if (hash) {
								if (hash === '#tab1') {
									$('a[href="#tab1"]').tab('show');
								$('#form-tab1').show(); // show the #form-tab3 div
								$('#form-tab2').hide();
							  }else if(hash === '#tab2'){
									$('a[href="#tab2"]').tab('show');
									$('#form-tab1').hide();
							  } else {
									$('a[href="' + hash + '"]').tab('show');
							  }
							}
								*/
						});
					</script>
					<!--DO NOT REMOVE PURPOSE IS TO CHANGE THIS LATER TO OOP-->
					<!--<div class="span6">
  <div class="widget-box">
	<div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
	  <h5>Item Numbers</h5>
	  <?php
	  //dont remove yet for testing
  	/*		require_once 'class/item.fhm.php';
																																																						  $item = new Item($con); // create a new instance of the Item class
																																																						  // Retrieve the item number from the database
																																																						  $item_numbers = $item->getItems();
																																																						  $item_list = array();
																																																						  $qty_list = array();

																																																						  foreach ($item_numbers as $item_number) {
																																																							  $item_data = $item->getItem($item_number['item_number'], $item_number['qty']);
																																																							  $item_list[] = $item_data['item_number'];
																																																							  $qty_list[] = $item_data['qty'];
																																																						  }
																																																			  */
	  /*
																																																			   $item = new Item($con);
																																																			   $item_numbers = $item->getItems();
																																																			   $item_list = array();
																																																			   $qty_list = array();

																																																			   function getItemLists($item, $item_numbers) {
																																																				   $item_list = array();
																																																				   $qty_list = array();
																																																				   foreach ($item_numbers as $item_number) {
																																																					   $item_data = $item->getItem($item_number['item_number'], $item_number['qty']);
																																																					   $item_list[] = $item_data['item_number'];
																																																					   $qty_list[] = $item_data['qty'];
																																																				   }
																																																				   return array($item_list, $qty_list);
																																																			   }
																																																			   */
	  ?>
	</div>
	<div class="widget-content">
	</div>
  </div>
</div>-->

					<div class="span7">
						<div class="widget-box">
							<div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
								<h5>Control Table</h5>
							</div>
							<div class="widget-content">
								<button id="add-row-btn" class="btn"><i class="icon icon-plus"></i> Add Row</button>
								<button id="delete-row-btn" class="btn"><i class="icon icon-trash"></i> Delete Row</button>
								<!--	<button id="undo-btn" class="btn"><i class="icon icon-undo"></i> Undo</button>
			<button id="redo-btn" class="btn"><i class="icon icon-repeat"></i> Redo</button>
			<button id="test-btn" class="btn"><i class="icon icon-repeat"></i> test</button>-->

								<!--USE THIS LATER -->
								<button id="tbl_save" class="btn btn-outline-success"><i class="icon icon-save"></i> Save
									Table</button>
								<button id="tbl_update" class="btn btn-outline-success"><i class="icon icon-edit"></i>
									Update
									Table</button>


							</div>
						</div>

					</div>
					<div class="span7">
						<div class="widget-box" style="height: 410px; margin-top: 6px;">
							<div class="widget-title">
								<span class="icon"><i class="icon-info-sign"></i></span>
								<h5>Choose an SO to update</h5>
							</div>
							<div class="widget-content" style="height: 300px; overflow-y: scroll;">
								<table id="control-table" class="table table-bordered">
									<thead>
										<tr>
											<th>Check</th>
											<th>SO Number</th>
											<th>Item Number</th>
											<th>Project Name</th>
											<th>Customer Name</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$query = "
                        SELECT so.so_number, so.prject_name, so.cust_name, item.item_number 
                        FROM so_number AS so
                        LEFT JOIN item ON so.so_number = item.so_number
                    ";
										$result = mysqli_query($con, $query);

										if ($result->num_rows > 0) {
											while ($row = $result->fetch_assoc()) {
												echo "<tr>";
												echo "<td style='text-align: center;'><input type='radio' class='check-item' name='selected-so' data-so='{$row['so_number']}' data-item='{$row['item_number']}' style='zoom: 1;' onchange=\"populateData()\" /></td>";
												echo "<td>{$row['so_number']}</td>";
												echo "<td>{$row['item_number']}</td>";
												echo "<td>{$row['prject_name']}</td>";
												echo "<td>{$row['cust_name']}</td>";
												echo "</tr>";
											}
										} else {
											echo "<tr><td colspan='5'>No records found</td></tr>";
										}
										?>
									</tbody>
								</table>
							</div>
							<div style="position: absolute; bottom: 8px; right: 10px;">
								<button id="retrieve-btn" class="btn btn-success">Retrieve</button>
							</div>
						</div>
					</div>
					<script>
						function populateData() {
							// Get selected SO number from the radio button
							var selectedSoNumber = document.querySelector('input[name="selected-so"]:checked');
							if (!selectedSoNumber) {
								alert("Please select a SO Number");
								return;
							}
							// Get the SO number from the selected radio button's data-so attribute
							var soNumber = selectedSoNumber.getAttribute("data-so");
							// Find the corresponding row in the table
							var row = selectedSoNumber.closest('tr');
							// Extract item_number from the table (it should be in the third column, index 2)
							var itemNumber = row.cells[2].innerText.trim(); // Get the item number

							// Fetch data from the server using AJAX (POST request)
							var xhr = new XMLHttpRequest();
							xhr.open('POST', 'process_fhm/populate_data.php', true);
							xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
							// Send the so_number and item_number to the server
							xhr.send('so_number=' + encodeURIComponent(soNumber) + '&item_number=' + encodeURIComponent(itemNumber));
							xhr.onload = function () {
								if (xhr.status === 200) {
									var response = JSON.parse(xhr.responseText);
									// Check if the response contains the expected data
									if (response.success) {
										// Populate the fields with the received data
										document.getElementById('so_number').value = response.so_number;
										document.getElementById('project_name').value = response.project_name;
										document.getElementById('cust_name').value = response.cust_name;
										// Populate the item_number select dropdown (if applicable)
										var itemNumberSelect = document.getElementById('item_number');
										itemNumberSelect.innerHTML = ''; // Clear existing options
										// Create a new option for the received item number (if the server sends it)
										var option = document.createElement('option');
										option.value = response.item_number;
										option.text = response.item_number;
										// Add the new option to the select element
										itemNumberSelect.appendChild(option);
										// Populate other fields like control number, remarks, etc.
										document.getElementById('control_num').value = response.fpft_number || '';
										document.getElementById('encl').value = response.enc_type || '';
										document.getElementById('gen_remarks').value = response.remarks || '';
										// Populate the description
										populateDesc(soNumber, itemNumber);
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
						function populateDesc(soNumber, itemNumber) {
							var xhr = new XMLHttpRequest();
							xhr.open('POST', 'process_fhm/populate_desc.php', true);
							xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
							// Send the so_number and item_number to the server
							xhr.send('so_number=' + encodeURIComponent(soNumber) + '&item_number=' + encodeURIComponent(itemNumber));
							// Handle the response when it arrives
							xhr.onload = function () {
								if (xhr.status === 200) {
									var response = JSON.parse(xhr.responseText);
									// Check if the response contains the expected data
									if (response.success) {
										var data = response.data;
										var output = "";
										var currentCategory = null;

										data.forEach(function (item) {
											if (item.category !== currentCategory) {
												if (currentCategory !== null) {
													output += "\n"; // Add a newline before starting a new category
												}
												currentCategory = item.category;
												output += "Category: " + (currentCategory || 'N/A') + "\n";
											}
											output += "Description: " + item.description + "\n" +
												"Quantity: " + item.qty + "\n" +
												"UOM: " + item.uom + "\n" +
												"Remarks: " + item.remarks + "\n\n";
										});

										console.log(output);
									} else {
										alert('No description data found for the selected SO Number and Item Number');
									}
								} else {
									alert('Error: ' + xhr.status);
								}
							};
							// Handle network errors
							xhr.onerror = function () {
								alert('Network error occurred while fetching description data.');
							};
						}
					</script>

				</div>
			</div>

			<div class="container-fluid">
				<div class="row-fluid">
					<div class="span12">
						<div class="widget-box">
							<div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
								<h5>FPFT TABLE</h5>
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
		<script type="text/javascript">
			$(document).ready(function () {
				$("#so_number").change(function () {
					sonum = $("#so_number").val();
					$('#so_submit').removeAttr('disabled', 'disabled');
					$('#results').html("");
					$.ajax({
						type: "POST",
						url: "process_fhm/selectProject.php",
						data: {
							sonum: sonum
						},
						dataType: "json",
						success: function (data) {
							$('#project_name').val(data.project);
							$('#cust_name').val(data.customer);
							var so_return = data.so_return;
							$.ajax({
								type: "POST",
								url: "process_fhm/selectItem.php",
								data: {
									so_return: so_return
								},
								dataType: "json",
								success: function (data) {
									$('#item_number').empty(); // clear existing options
									$.each(data, function (index, item) {
										$('#item_number').append($('<option>', {
											value: item.item_select,
											text: item.item_select
										}));
									});
									$('#item_number').trigger('change'); // trigger change event to reset selected option
								}
							})
						}
					})
				})

				var itmMatValues = [];
				$.ajax({
					type: 'POST',
					url: 'process_fhm/tmp_item_material.php',
					dataType: 'json',
					success: function (data) {
						itmMatValues = data; // Update the uomValues variable
						//  initTabulatorTable();// Initialize the Tabulator table only after the uomValues variable is populated
					}
				});

			});
		</script>

		<script type="text/javascript">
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
		<script>
			var gridApi;
			var givenTable = [
				{ id: 1, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "" },
				{ id: 2, col1: "", col2: "NAME:", col3: "", col4: "", col5: "", col6: "" },
				{ id: 3, col1: "", col2: "DESC:", col3: "", col4: "", col5: "", col6: "" },
				{ id: 4, col1: "", col2: "TYPE:", col3: "", col4: "", col5: "", col6: "" },
				{ id: 5, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "" },
				{ id: 6, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "" },
				{ id: 7, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "" },
				{ id: 8, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "" },
				{ id: 9, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "" },
				{ id: 10, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "" },
				{ id: 11, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "" },
				{ id: 12, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "" },
				{ id: 13, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "" },
				{ id: 14, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "" },
				{ id: 15, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "" },
				{ id: 16, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "" },
				{ id: 17, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "" },
				{ id: 18, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "" }

			];

			$(document).ready(function () {

				const columnDefs = [
					//{ field: 'id', editable: false },
					{ field: 'col1', headerName: "", editable: false, width: 100, sortable: false, suppressMovable: true },
					{
						field: 'col2', headerName: "", editable: true, width: 200, sortable: false, suppressMovable: true, cellEditor: 'agSelectCellEditor', cellEditorParams: {
							values: ["CATEGORY:", "NAME:", "DESC:", "TYPE:", ""]
						}
					},
					{ field: 'col3', headerName: "DESCRIPTION", editable: true, sortable: false, suppressMovable: true, width: 500, cellEditor: 'col3AutoCom' },
					{ field: 'col4', headerName: "QUANTITY", editable: true, sortable: false, suppressMovable: true, cellEditor: 'col4NumOnly', width: 200, },//',    cellEditor: 'agNumberCellEditor', cellEditorParams: { min: 0}  the agNumberCellEditor is given in the script
					{ field: 'col5', headerName: "UOM", editable: true, sortable: false, suppressMovable: true, width: 200, cellEditor: 'col5UOM' },
					{ field: 'col6', headerName: "REMARKS", editable: true, sortable: false, suppressMovable: true, width: 500 },
				];

				const rowData = givenTable;// already define at the very top
				const gridOptions = {
					suppressMovable: true,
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
					//for the add
					onGridReady: function (params) {
						gridApi = params.api;
						gridApi.sizeColumnsToFit();
						//for add button
						$('#add-row-btn').on('click', function () {
							var nextId = gridApi.getDisplayedRowCount() + 1;    // Get the next ID
							// Add a new row to the grid
							gridApi.applyTransaction({
								add: [{ id: nextId, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "" }]
							});
						});
						//delete button
						$('#delete-row-btn').on('click', function () {
							const selectedRows = gridApi.getSelectedRows(); // Get selected rows
							gridApi.applyTransaction({ remove: selectedRows }); // Remove selected rows
						});



					},


				};
				/*const eGridDiv = document.querySelector('#table-form');
						new agGrid.Grid(eGridDiv, gridOptions);*/ //alternative new
				//   new agGrid.Grid(document.getElementById('table-form'), gridOptions);//old already
				const eGridDiv = document.querySelector('#table-form');
				new agGrid.Grid(eGridDiv, gridOptions);

				/*  document.addEventListener('DOMContentLoaded', function() {
							  const gridDiv = document.querySelector('#table-form');
							  const gridApi = agGrid.createGrid(gridDiv, gridOptions);
						  });
		  */
				//test-btn
				//tbl_save
				$("#tbl_save").on("click", function () {
					// Get the grid API
					//	var gridApi = gridOptions.api;
					// Get the rendered row nodes
					//var renderedRowNodes = gridApi.getRenderedNodes();
					// Get the data for each row node
					//	renderedRowNodes.forEach(function(rowNode) {
					//  var rowData = rowNode.data;
					//  console.log(rowData);
					//});

					//SOME DATA OF TABLES
					var categoryFound = false;
					var categoryOut = []; // to push the data inside here
					var extractedOut = [];
					var categoryData = [];
					var categoryNone = [];
					var extractedData = [];
					var extractedNone = [];

					// Get the grid API
					var gridApi = gridOptions.api;

					// Get the rendered row nodes
					var renderedRowNodes = gridApi.getRenderedNodes();

					// Get the data for each row node
					renderedRowNodes.forEach(function (rowNode) {
						var rowData = rowNode.data;
						if (rowData.col2 === "CATEGORY:") {
							categoryFound = true;
						} else if (!categoryFound && (rowData.col2 === "" && (rowData.col3 !== "" || rowData.col4 !== "" || rowData.col5 !== "" || rowData.col6 !== ""))) {
							categoryOut.push([
								rowData.id,
								rowData.col3 === "" ? null : rowData.col3,
								rowData.col4 === "" ? null : rowData.col4,
								rowData.col5 === "" ? null : rowData.col5,
								rowData.col6 === "" ? null : rowData.col6
							]);
						}
					});
					if (categoryOut.length > 0) {//to not push if no data
						extractedOut.push({
							category: "OUT",
							data: categoryOut
						});
					}
					cat_out = extractedOut;
					console.log(cat_out);
					// Get the category index
					// Process the data after the category index
					var cut_none = false;
					var categoryData = [];
					var categoryNone = [];
					var extractedData = [];
					var extractedNone = [];

					for (var i = 0; i < renderedRowNodes.length; i++) {
						var rowData = renderedRowNodes[i].data;
						if (rowData.col2 === "CATEGORY:") {
							// Process the data for this category
							var category = [];
							for (var j = i + 1; j < renderedRowNodes.length; j++) {
								var rowData2 = renderedRowNodes[j].data;
								if (rowData2.col2 === "CATEGORY:") {
									break;
								}
								if (rowData2.col3 !== "" || rowData2.col4 !== "" || rowData2.col5 !== "" || rowData2.col6 !== "") {
									category.push([
										rowData2.id,
										rowData2.col3 === "" ? null : rowData2.col3,
										rowData2.col4 === "" ? null : rowData2.col4,
										rowData2.col5 === "" ? null : rowData2.col5,
										rowData2.col6 === "" ? null : rowData2.col6
									]);
								} else {
									cut_none = true;
									break;
								}
							}
							if (category.length > 0) {
								extractedData.push({
									category: rowData.col3,
									data: category
								});
							}
							if (cut_none) {
								var categoryNone = []; //do not remove this it will stabilize the data for none
								// Process the remaining data
								for (var k = j; k < renderedRowNodes.length; k++) {
									var rowData3 = renderedRowNodes[k].data;
									if (rowData3.col2 === "CATEGORY:") {
										break;
									}
									if (rowData3.col2 === "CATEGORY:" && rowData3.col3 !== "") {
										break;
									}
									if (rowData3.col2 == null && rowData3.col3 === null && rowData3.col4 === null && rowData3.col5 === null && rowData3.col6 === null) {
										break;
									}
									if (rowData3.col3 !== "" || rowData3.col4 !== "" || rowData3.col5 !== "" || rowData3.col6 !== "") {
										categoryNone.push([
											rowData3.id,
											rowData3.col3 === "" ? null : rowData3.col3,
											rowData3.col4 === "" ? null : rowData3.col4,
											rowData3.col5 === "" ? null : rowData3.col5,
											rowData3.col6 === "" ? null : rowData3.col6
										]);
									}
								}
								if (categoryNone.length > 0) {
									extractedNone.push({
										category: "NONE",
										data: categoryNone
									});
								}
							}
						}
					}
					// Push the two remaining data
					cat_data = extractedData;
					cat_none = extractedNone;
					/*
					   if (Array.isArray(cat_data) && cat_data.length === 0) {
								console.log("cat_data is an empty array");
							} else {
								console.log("cat_data:", cat_data); // Log the value if not empty
							}
					*/


					//STARTING HERE THE DATA FROM THE FORM
					var sonum = $("#so_number").val();
					var itm = $("#item_number").val();
					var control_num = $("#control_num").val();
					var encl_move = $("#encl").val();
					var gen_move = $("#gen_remarks").val();

					if ((Array.isArray(cat_data) && cat_data.length === 0) && (Array.isArray(cat_none) && cat_none.length === 0) && (Array.isArray(cat_out) && cat_out.length === 0)) {
						Swal.fire({
							title: 'No Table Data',
							text: 'Input any data to proceed there are no current data in the table below',
							icon: 'error',
							confirmButtonText: 'OK'
						});
						return;
					} else if (sonum === "" || null) { // no need to place item number because user cant leave that blank without selecting this
						Swal.fire({
							title: 'So Number is empty',
							text: 'The So Number is required to proceed please select a So Number',
							icon: 'error',
							confirmButtonText: 'OK'
						});
						return;
					} else if (control_num === "" || null) {
						Swal.fire({
							title: 'Control Number is empty',
							text: 'The Control Number is required to proceed',
							icon: 'error',
							confirmButtonText: 'OK'
						});
						return;
					} else {



						// For validations only of cat_out
						const catOut = (Array.isArray(cat_out) && cat_out.length > 0) ? cat_out[0].data : [];
						for (let i = 0; i < catOut.length; i++) {
							const [_, catout_desc, catout_qty, catout_uom] = catOut[i];// ignore the _, it is the id
							// Check for empty values
							const isDescEmpty1 = !catout_desc;
							const isQtyEmpty1 = !catout_qty;
							const isUomEmpty1 = !catout_uom;
							if ((catout_desc && catout_qty && isUomEmpty1) || (catout_uom && catout_qty && isDescEmpty1) || (catout_desc && catout_uom && isQtyEmpty1)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the row check DESCRIPTION, QTY and UOM',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catout_desc && (isQtyEmpty1 || isUomEmpty1)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the ' + catout_desc + ' the QTY and UOM are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catout_qty && (isDescEmpty1 || isUomEmpty1)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the' + catout_qty + ' the DESCRIPTION and UOM are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catout_uom && (isQtyEmpty1 || isDescEmpty1)) {
								Swal.fire({
									title: 'Error',
									text: 'Please complete the data for the ' + catout_uom + ' the DESCRIPTION and QTY are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							}
						}
						// For validations only of cat_data
						const catData = (Array.isArray(cat_data) && cat_data.length > 0) ? cat_data[0].data : [];
						for (let i = 0; i < catData.length; i++) {
							const [_, catdata_desc, catdata_qty, catdata_uom] = catData[i];// ignore the _, it is the id
							// Check for empty values
							const isDescEmpty2 = !catdata_desc;
							const isQtyEmpty2 = !catdata_qty;
							const isUomEmpty2 = !catdata_uom;
							if ((catdata_desc && catdata_qty && isUomEmpty2) || (catdata_uom && catdata_qty && isDescEmpty2) || (catdata_desc && catdata_uom && isQtyEmpty2)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the row check DESCRIPTION, QTY and UOM',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catdata_desc && (isQtyEmpty2 || isUomEmpty2)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the ' + catdata_desc + ' the QTY and UOM are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catdata_qty && (isDescEmpty2 || isUomEmpty2)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the' + catdata_qty + ' the DESCRIPTION and UOM are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catdata_uom && (isQtyEmpty2 || isDescEmpty2)) {
								Swal.fire({
									title: 'Error',
									text: 'Please complete the data for the ' + catdata_uom + ' the DESCRIPTION and QTY are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							}
						}
						// For validations only of cat_none
						const catNone = (Array.isArray(cat_none) && cat_none.length > 0) ? cat_none[0].data : [];
						for (let i = 0; i < catNone.length; i++) {
							const [_, catnone_desc, catnone_qty, catnone_uom] = catNone[i];// ignore the _, it is the id
							// Check for empty values
							const isDescEmpty3 = !catnone_desc;
							const isQtyEmpty3 = !catnone_qty;
							const isUomEmpty3 = !catnone_uom;
							if ((catnone_desc && catnone_qty && isUomEmpty3) || (catnone_uom && catnone_qty && isDescEmpty3) || (catnone_desc && catnone_uom && isQtyEmpty3)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the row check DESCRIPTION, QTY and UOM',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catnone_desc && (isQtyEmpty3 || isUomEmpty3)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the ' + catnone_desc + ' the QTY and UOM are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catnone_qty && (isDescEmpty3 || isUomEmpty3)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the' + catnone_qty + ' the DESCRIPTION and UOM are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catnone_uom && (isQtyEmpty3 || isDescEmpty3)) {
								Swal.fire({
									title: 'Error',
									text: 'Please complete the data for the ' + catnone_uom + ' the DESCRIPTION and QTY are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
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
						$.ajax({
							type: "POST",
							url: "process_fhm/tmp_tbl_insert.php",
							data: formData,
							contentType: false,
							processData: false,
							success: function (response) {
								Swal.fire({
									title: 'Success!',
									text: 'Data sent successfully!',
									icon: 'success'
								}).then(() => {
									location.reload();
								});
							},
							error: function (xhr, status, error) {
								console.log("Error sending data:", error);
							}
						});


					}//else of the first if array isarray


					/* OLD i use to get the obj in
						for (let i = 0; i < catOut.length; i++) {
							const innerArrayOut = catOut[i];
							const catout_desc = innerArrayOut[1];
							const catout_qty = innerArrayOut[2];
							const catout_uom = innerArrayOut[3];
					*/




					/*
						 var formData = new FormData();
								  formData.append("cat_data", JSON.stringify(cat_data));
								  formData.append("cat_none", JSON.stringify(cat_none));
								  formData.append("cat_out", JSON.stringify(cat_out));
								  formData.append("sonum", JSON.stringify(sonum));
								  formData.append("itm", JSON.stringify(itm));
								  formData.append("encl_move", JSON.stringify(encl_move));
								  formData.append("gen_move", JSON.stringify(gen_move));
								  formData.append("control_num", JSON.stringify(control_num));
								  $.ajax({
									type: "POST",
									url: "process_fhm/tmp_tbl_insert.php",
									data: formData,
									contentType: false,
									processData: false,
									success: function(response) {
									  Swal.fire({
										title: 'Success!',
										text: 'Data sent successfully!',
										icon: 'success'
									  }).then(() => {
										location.reload();
									  });
									},
									error: function(xhr, status, error) {
									  console.log("Error sending data:", error);
									}
								  });
							*/
				});

				$("#tbl_update").on("click", function () {

					var categoryFound = false;
					var categoryOut = []; // to push the data inside here
					var extractedOut = [];
					var categoryData = [];
					var categoryNone = [];
					var extractedData = [];
					var extractedNone = [];

					// Get the grid API
					var gridApi = gridOptions.api;

					// Get the rendered row nodes
					var renderedRowNodes = gridApi.getRenderedNodes();

					// Get the data for each row node
					renderedRowNodes.forEach(function (rowNode) {
						var rowData = rowNode.data;
						if (rowData.col2 === "CATEGORY:") {
							categoryFound = true;
						} else if (!categoryFound && (rowData.col2 === "" && (rowData.col3 !== "" || rowData.col4 !== "" || rowData.col5 !== "" || rowData.col6 !== ""))) {
							categoryOut.push([
								rowData.id,
								rowData.col3 === "" ? null : rowData.col3,
								rowData.col4 === "" ? null : rowData.col4,
								rowData.col5 === "" ? null : rowData.col5,
								rowData.col6 === "" ? null : rowData.col6
							]);
						}
					});
					if (categoryOut.length > 0) {//to not push if no data
						extractedOut.push({
							category: "OUT",
							data: categoryOut
						});
					}
					cat_out = extractedOut;
					console.log(cat_out);
					// Get the category index
					// Process the data after the category index
					var cut_none = false;
					var categoryData = [];
					var categoryNone = [];
					var extractedData = [];
					var extractedNone = [];

					for (var i = 0; i < renderedRowNodes.length; i++) {
						var rowData = renderedRowNodes[i].data;
						if (rowData.col2 === "CATEGORY:") {
							// Process the data for this category
							var category = [];
							for (var j = i + 1; j < renderedRowNodes.length; j++) {
								var rowData2 = renderedRowNodes[j].data;
								if (rowData2.col2 === "CATEGORY:") {
									break;
								}
								if (rowData2.col3 !== "" || rowData2.col4 !== "" || rowData2.col5 !== "" || rowData2.col6 !== "") {
									category.push([
										rowData2.id,
										rowData2.col3 === "" ? null : rowData2.col3,
										rowData2.col4 === "" ? null : rowData2.col4,
										rowData2.col5 === "" ? null : rowData2.col5,
										rowData2.col6 === "" ? null : rowData2.col6
									]);
								} else {
									cut_none = true;
									break;
								}
							}
							if (category.length > 0) {
								extractedData.push({
									category: rowData.col3,
									data: category
								});
							}
							if (cut_none) {
								var categoryNone = []; //do not remove this it will stabilize the data for none
								// Process the remaining data
								for (var k = j; k < renderedRowNodes.length; k++) {
									var rowData3 = renderedRowNodes[k].data;
									if (rowData3.col2 === "CATEGORY:") {
										break;
									}
									if (rowData3.col2 === "CATEGORY:" && rowData3.col3 !== "") {
										break;
									}
									if (rowData3.col2 == null && rowData3.col3 === null && rowData3.col4 === null && rowData3.col5 === null && rowData3.col6 === null) {
										break;
									}
									if (rowData3.col3 !== "" || rowData3.col4 !== "" || rowData3.col5 !== "" || rowData3.col6 !== "") {
										categoryNone.push([
											rowData3.id,
											rowData3.col3 === "" ? null : rowData3.col3,
											rowData3.col4 === "" ? null : rowData3.col4,
											rowData3.col5 === "" ? null : rowData3.col5,
											rowData3.col6 === "" ? null : rowData3.col6
										]);
									}
								}
								if (categoryNone.length > 0) {
									extractedNone.push({
										category: "NONE",
										data: categoryNone
									});
								}
							}
						}
					}
					// Push the two remaining data
					cat_data = extractedData;
					cat_none = extractedNone;

					//STARTING HERE THE DATA FROM THE FORM
					var sonum = $("#so_number").val();
					var itm = $("#item_number").val();
					var control_num = $("#control_num").val();
					var encl_move = $("#encl").val();
					var gen_move = $("#gen_remarks").val();

					if ((Array.isArray(cat_data) && cat_data.length === 0) && (Array.isArray(cat_none) && cat_none.length === 0) && (Array.isArray(cat_out) && cat_out.length === 0)) {
						Swal.fire({
							title: 'No Table Data',
							text: 'Input any data to proceed there are no current data in the table below',
							icon: 'error',
							confirmButtonText: 'OK'
						});
						return;
					} else if (sonum === "" || null) { // no need to place item number because user cant leave that blank without selecting this
						Swal.fire({
							title: 'So Number is empty',
							text: 'The So Number is required to proceed please select a So Number',
							icon: 'error',
							confirmButtonText: 'OK'
						});
						return;
					} else if (control_num === "" || null) {
						Swal.fire({
							title: 'Control Number is empty',
							text: 'The Control Number is required to proceed',
							icon: 'error',
							confirmButtonText: 'OK'
						});
						return;
					} else {



						// For validations only of cat_out
						const catOut = (Array.isArray(cat_out) && cat_out.length > 0) ? cat_out[0].data : [];
						for (let i = 0; i < catOut.length; i++) {
							const [_, catout_desc, catout_qty, catout_uom] = catOut[i];// ignore the _, it is the id
							// Check for empty values
							const isDescEmpty1 = !catout_desc;
							const isQtyEmpty1 = !catout_qty;
							const isUomEmpty1 = !catout_uom;
							if ((catout_desc && catout_qty && isUomEmpty1) || (catout_uom && catout_qty && isDescEmpty1) || (catout_desc && catout_uom && isQtyEmpty1)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the row check DESCRIPTION, QTY and UOM',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catout_desc && (isQtyEmpty1 || isUomEmpty1)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the ' + catout_desc + ' the QTY and UOM are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catout_qty && (isDescEmpty1 || isUomEmpty1)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the' + catout_qty + ' the DESCRIPTION and UOM are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catout_uom && (isQtyEmpty1 || isDescEmpty1)) {
								Swal.fire({
									title: 'Error',
									text: 'Please complete the data for the ' + catout_uom + ' the DESCRIPTION and QTY are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							}
						}
						// For validations only of cat_data
						const catData = (Array.isArray(cat_data) && cat_data.length > 0) ? cat_data[0].data : [];
						for (let i = 0; i < catData.length; i++) {
							const [_, catdata_desc, catdata_qty, catdata_uom] = catData[i];// ignore the _, it is the id
							// Check for empty values
							const isDescEmpty2 = !catdata_desc;
							const isQtyEmpty2 = !catdata_qty;
							const isUomEmpty2 = !catdata_uom;
							if ((catdata_desc && catdata_qty && isUomEmpty2) || (catdata_uom && catdata_qty && isDescEmpty2) || (catdata_desc && catdata_uom && isQtyEmpty2)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the row check DESCRIPTION, QTY and UOM',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catdata_desc && (isQtyEmpty2 || isUomEmpty2)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the ' + catdata_desc + ' the QTY and UOM are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catdata_qty && (isDescEmpty2 || isUomEmpty2)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the' + catdata_qty + ' the DESCRIPTION and UOM are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catdata_uom && (isQtyEmpty2 || isDescEmpty2)) {
								Swal.fire({
									title: 'Error',
									text: 'Please complete the data for the ' + catdata_uom + ' the DESCRIPTION and QTY are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							}
						}
						// For validations only of cat_none
						const catNone = (Array.isArray(cat_none) && cat_none.length > 0) ? cat_none[0].data : [];
						for (let i = 0; i < catNone.length; i++) {
							const [_, catnone_desc, catnone_qty, catnone_uom] = catNone[i];// ignore the _, it is the id
							// Check for empty values
							const isDescEmpty3 = !catnone_desc;
							const isQtyEmpty3 = !catnone_qty;
							const isUomEmpty3 = !catnone_uom;
							if ((catnone_desc && catnone_qty && isUomEmpty3) || (catnone_uom && catnone_qty && isDescEmpty3) || (catnone_desc && catnone_uom && isQtyEmpty3)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the row check DESCRIPTION, QTY and UOM',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catnone_desc && (isQtyEmpty3 || isUomEmpty3)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the ' + catnone_desc + ' the QTY and UOM are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catnone_qty && (isDescEmpty3 || isUomEmpty3)) {
								Swal.fire({
									title: 'Data is empty',
									text: 'Please complete the data for the' + catnone_qty + ' the DESCRIPTION and UOM are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
							} else if (catnone_uom && (isQtyEmpty3 || isDescEmpty3)) {
								Swal.fire({
									title: 'Error',
									text: 'Please complete the data for the ' + catnone_uom + ' the DESCRIPTION and QTY are required',
									icon: 'error',
									confirmButtonText: 'OK'
								});
								return;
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
						$.ajax({
							type: "POST",
							url: "process_fhm/tmp_tbl_update.php",
							data: formData,
							contentType: false,
							processData: false,
							success: function (response) {
								Swal.fire({
									title: 'Success!',
									text: 'Data sent successfully!',
									icon: 'success'
								}).then(() => {
									location.reload();
								});
							},
							error: function (xhr, status, error) {
								console.log("Error sending data:", error);
							}
						});


					}
				});

				var gridApi; // Global variable for gridApi

				$("#so_submit").on("click", function () {
					// Get values from input fields
					var sonum = $("#so_number").val(); // Get the Sales Order number value
					var itm = $("#item_number").val(); // Get item number (used for TYPE row)

					// Get the grid API
					var gridApi = gridOptions.api;

					// Step 1: Make an AJAX call to get prod_line, panel_desc, ium, based on so_number and item_number
					$.ajax({
						url: 'process_fhm/getPnlName.php', // This is the PHP file that fetches the data
						type: 'POST',
						data: {
							so_number: sonum,  // Send the so_number from the input field
							item_number: itm   // Send the item_number from the input field
						},
						success: function (response) {
							var data = JSON.parse(response);

							// Step 2: Check if the data is valid and received
							if (data.prod_line && data.panel_desc && data.ium) {
								// Find the rows based on col2 values and update col3/col5
								gridApi.forEachNode(function (node) {
									if (node.data.col2 === "NAME:") {
										node.setDataValue('col3', data.prod_line); // Update col3 with prod_line
										node.setDataValue('col5', data.ium);       // Update col5 with ium
									} else if (node.data.col2 === "DESC:") {
										node.setDataValue('col3', data.panel_desc); // Update col3 with panel_desc
									}
								});

								// Optionally, refresh the grid if necessary
								gridApi.refreshCells();
							} else {
								console.error("Error: Missing data (prod_line, panel_desc, or ium).");
							}
						},
						error: function (xhr, status, error) {
							console.error("Error fetching data: " + error);
						}
					});
				});


				$("#retrieve-btn").on("click", function () {
					var sonum = $("#so_number").val();
					var itm = $("#item_number").val();

					$.ajax({
						url: 'process_fhm/populateData.php',
						type: 'POST',
						data: {
							so_number: sonum,
							item_number: itm
						},
						success: function (response) {
							var data = JSON.parse(response);
							// Extracting values from the response
							var prodLine = data.prod_line;
							var panelDesc = data.panel_desc;
							var encType = data.enc_type;
							var panelQty = data.panelQty;
							var panelUom = data.ium;
							var descriptions = data.descriptions || []; // Updated to handle descriptions array
							var quantity = data.uom; // Default UOM for grid (optional)
							var remarks = data.remarks; // Default remarks for grid (optional)

							if (gridApi) {
								// Step 1: Clear all rows in the grid (except for static ones like NAME:, DESC:, and TYPE:)
								gridApi.forEachNode(function (node) {
									if (node.data.col2 !== "NAME:" && node.data.col2 !== "DESC:" && node.data.col2 !== "TYPE:") {
										node.setDataValue('col3', '');
										node.setDataValue('col4', '');
										node.setDataValue('col5', '');
										node.setDataValue('col6', '');
									}
								});

								// Step 2: Repopulate static fields ("NAME:", "DESC:", "TYPE:")
								gridApi.forEachNode(function (node) {
									if (node.data.col2 === "NAME:") {
										node.setDataValue('col3', prodLine);
										node.setDataValue('col4', panelQty.toString());
										node.setDataValue('col5', panelUom);
									} else if (node.data.col2 === "DESC:") {
										node.setDataValue('col3', panelDesc);
									} else if (node.data.col2 === "TYPE:") {
										node.setDataValue('col3', encType);
									}
								});

								// Step 3: Clear previous "CATEGORY:" values before repopulating
								gridApi.forEachNode(function (node) {
									if (node.data.col2 === "CATEGORY:") {
										node.setDataValue('col2', ''); // Clear previous CATEGORY value
									}
								});

								// Step 4: Populate categories and descriptions dynamically
								var rowIndex = 5; // Start at row 5 (after static fields)
								var lastCategory = ''; // To keep track of the last printed category

								// Loop through descriptions and populate category, description, quantity, uom, and remarks
								descriptions.forEach(function (descData) {
									var category = descData.category;
									var description = descData.description;
									var desc_qty = descData.desc_qty;
									var uom = descData.uom;
									var remarks = descData.remarks;

									// Step 4.1: Only print category if it's not empty and different from the last one
									if (category && category !== lastCategory) {
										gridApi.forEachNode(function (node) {
											if (node.data.id === rowIndex) {
												node.setDataValue('col2', 'CATEGORY:');
												node.setDataValue('col3', category);
											}
										});
										lastCategory = category; // Update the last printed category
										rowIndex++; // Move to the next row after category
									}

									// Step 4.2: Populate description, qty, uom, and remarks for each category
									gridApi.forEachNode(function (node) {
										if (node.data.id === rowIndex) {
											node.setDataValue('col3', description);
											node.setDataValue('col4', desc_qty || ''); // Populating qty
											node.setDataValue('col5', uom || '');     // Populating UOM
											node.setDataValue('col6', remarks || '');  // Populating remarks
										}
									});

									rowIndex++; // Move to the next row for the next description

									// Step 4.3: Check if we need to add a new row
									if (rowIndex > 18) {
										// Trigger the "Add Row" button if row index exceeds 18
										$("#add-row-btn").click();

										// Ensure gridApi is refreshed and populated after adding the new row
										setTimeout(function () {
											gridApi.refreshCells();
										}, 100); // Delay to ensure the grid is ready
									}
								});

								// Step 5: Refresh the grid to reflect the updates
								gridApi.refreshCells();

							} else {
								console.error("gridApi is not initialized.");
							}
						},
						error: function (xhr, status, error) {
							console.error("Error fetching data: " + error);
						}
					});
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
		<!-- <script src="js/jquery.uniform.js"></script>--><!--UP THIS, in AG GRID it causing double border for the checkbox -->
		<script src="js/jquery.min.js"></script> <!-- -->
		<script src="js/jquery.ui.custom.js"></script>
		<script src="js/bootstrap.min.js"></script>
		<!-- <script src="js/jquery.uniform.js"></script> -->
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