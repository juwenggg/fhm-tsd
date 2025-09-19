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



		<!--USE LATER --><!--for autocomplete jquery + ui -->
		<!--
		<link rel="stylesheet" href="https://code.jquery.com/ui/1.14.0/themes/base/jquery-ui.css">
		<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
		<script src="https://code.jquery.com/ui/1.14.0/jquery-ui.js"></script>
		-->

		<!---AG GRID --->
	<script src="https://unpkg.com/ag-grid-community/dist/ag-grid-community.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/ag-grid-community/dist/ag-grid-community.min.js"></script>

	<!--this is for the tabulator-->
		<script src="https://cdn.jsdelivr.net/npm/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script>
		<!--	<link href="https://cdn.jsdelivr.net/npm/tabulator-tables@4.9.3/dist/css/tabulator.min.css" rel="stylesheet"> -->
		<link href="https://cdn.jsdelivr.net/npm/tabulator-tables@4.9.3/dist/css/bulma/tabulator_bulma.min.css"
			rel="stylesheet">
		<!---->
		<style type="text/css">
			/*** THIS DESIGN IS FOR THE LIST FOR UOM, CATEGORY AND MAYBE DESCRIPTION***/
			.ui-autocomplete {
				background-color: #f0f0f0;
				border: 1px solid #ccc;
				padding: 10px;
				font-size: 15px;
			}

			.ui-autocomplete-list {
				list-style: none;
				padding: 0;
				margin: 0;
			}

			/*THIS CHECKER IF NOT OPACITY WILL SHOW 2 CHECKBOX BECAUSE OF ANOTHER CSS*/
			.checker {
				opacity: 0;
			}



			/**/
		</style>

	</head>

	<body>

		<!--Header-part-->
		<div id="header">
			<h1></h1>
		</div>
		<!--close-Header-part-->

		<?php
		// Fetch data from the database
		$query = "
    SELECT 
        sn.so_number,
        i.item_number,
        i.qty,
        i.panel_desc
    FROM 
        so_number sn
    LEFT JOIN 
        item i ON sn.so_number = i.so_number
    LEFT JOIN 
        item_part_body ipb ON i.item_id = ipb.id
";

		$result = $con->query($query);

		if (!$result) {
			die("Error fetching data: " . $con->error);
		}

		// Prepare an array to hold the result data
		$rows = [];
		while ($row = $result->fetch_assoc()) {
			$rows[] = [
				'so_number' => $row['so_number'],
				'item_number' => $row['item_number'],
				'qty' => $row['qty'],
				'panel_desc' => $row['panel_desc'],
			];
		}

		$con->close();

		// Convert the PHP array to JSON for use in JavaScript
		$dataJson = json_encode($rows);
		?>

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
				<!-- TABLE 1 -->
				<div class="row-fluid">
					<div class="span12">
						<div class="widget-box">
							<div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
								<h5>List Of Line Item</h5>
							</div>
							<div class="widget-content">
								<!-- table 1 select buttons -->
								<div id="table-container">
									<!--<table>
									<thead>
										<tr>
											<th>Item Number</th>
											<th>title2</th>
											<th>title3</th>
											<th>title4</th>
										</tr>
									</thead>
									<tbody id="table-body"></tbody>
								</table>
							  -->

									<div id="view-tbl" class="ag-theme-quartz" style="height: 500px"></div>
								</div>
							</div>
						</div>
						<div class="widget-box">
							<div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
								<h5>For Update</h5>
							</div>
							<div class="widget-content">
								<!-- table 2 view table update-->
								<div id="table-container">
									<!--<table>
									<thead>
										<tr>
											<th>Item Number</th>
											<th>title2</th>
											<th>title3</th>
											<th>title4</th>
										</tr>
									</thead>
									<tbody id="table-body"></tbody>
								</table>
							  -->

									<div id="update-tbl" class="ag-theme-quartz" style="height: 500px"></div>
								</div>
							</div>

						</div>

					</div>
				</div>
				<!--END OF TABLE 1 -->

			</div><!-- container-fluid -->
		</div><!--for content -->

		<script type="text/javascript">
			var data_used = [];
			const gridOptions = {

				columnDefs: [
					{ field: "col1", headerName: "SO Number", width: 300 },
					{ field: "col2", headerName: "Item Number" },
					{ field: "col3", headerName: "Quantity" },
					{ field: "col4", headerName: "Panel Description" },
					// {
					//   headerName: "Update", // New column for the button
					//   suppressMovable: true,
					//   cellRenderer: function(params) {
					//       // Create a button element
					//   	const button = document.createElement('button');
					//   	button.innerText = 'Click Me';
					//   	button.addEventListener('click', function() {
					//           // Action to perform when the button is clicked
					//   		alert('Button clicked for SO Number: ' + params.data.col1);
					//   	      data_used.push(params.data.col1);
					//   	      data_used.push(params.data.col2);
					//   	      data_used.push(params.data.col3);
					//  // 		console.log("col1", params.data.col1);
					//   	});
					//       return button; // Return the button element
					//     }
					//   },
					{
						headerName: "View PDF", 
						suppressMovable: true,
						cellRenderer: function (params) {
							const button = document.createElement('button');
							button.innerText = 'View PDF';

							function printRow(soNumber, itemNumber) {
								console.log('SO Number:', soNumber);
								console.log('Item Number:', itemNumber);
								window.open('fpft-pdf/test.php?so_number=' + encodeURIComponent(soNumber) + '&item_number=' + encodeURIComponent(itemNumber));
 							}

							button.addEventListener('click', function () {
								const soNumber = params.data.col1;
								const itemNumber = params.data.col2;
								printRow(soNumber, itemNumber);
							});

							return button;
						}
					}

				],
				pagination: true,
				paginationPageSize: 20,
			};


			// Function to fetch data from the PHP backend
			function fetchData() {
				fetch('process_fhm/tmp_tbl_list.php')// this is the data or alternative for the ajax
					.then(response => response.json())
					.then(data => {
						gridOptions.rowData = data; // Set the row data
						agGrid.createGrid(document.querySelector('#view-tbl'), gridOptions); // Create the grid with the new data
					})
					.catch(error => console.error('Error fetching data:', error));
			}

			// Call the fetchData function to load the data
			fetchData();
			console.log("used", data_used);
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
				{ id: 18, col1: "", col2: "", col3: "", col4: "", col5: "", col6: "" },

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
					{ field: 'col4', headerName: "QUANTITY", editable: true, sortable: false, suppressMovable: true, width: 200, cellEditor: 'col4NumOnly' },
					{ field: 'col5', headerName: "UOM", editable: true, sortable: false, suppressMovable: true, width: 200, cellEditor: 'col5UOM' },
					{ field: 'col6', headerName: "REMARKS", editable: true, sortable: false, suppressMovable: true, width: 500 },
				];

				const rowData = givenTable;// already define at the very top
				const gridOptions = {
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
				const eGridDiv = document.querySelector('#update-tbl');
				new agGrid.Grid(eGridDiv, gridOptions);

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
		<script type="text/javascript">
			// Set up the table container
			/*var tableContainer = document.getElementById("table-container");
			function fetchTableData() {
				$.ajax({
					type: "GET",
					url: "process_fhm/tmp_tbl_list.php",
					contentType: "application/json",
					dataType: "json",
					success: function(response) {
						// Update the table data
						table.setData(response);
					},
					error: function(xhr, status, error) {
						console.error(xhr.responseText);
					},
				});
			}
			fetchTableData();
	
			// Initialize the Tabulator table
			var table = new Tabulator("#table-container", {
				data: [], // Initialize with an empty array
				layout: "fitColumns",
				tooltips: true,
				resizableRows: false,
				headerSort: true,
				movableRows: false,
				pagination:"local", //paginate the data
				paginationSize:10, //allow 10 rows per page of data
				keybindings: {
					"navLeft": "37",
					"navRight": "39",
				},
				columns: [
					{ title: "title1", field: "col1", width: 280 },
					{ title: "title2", field: "col2", sorter: "date", width: 100 },
					{ title: "title3", field: "col3", width: 100 },
					{ title: "title4", field: "col4", width: 420 },
						{
							title: "Data View",
							field: "view",
							width: 120,
							formatter: function(cell, formatterParams, onRendered) {
								return "<button class='open-browser-btn'><i class='icon icon-download-alt'></i></button>";
							},
							cellClick: function(e, cell) {
								var url = "fhm_list.php"; // place the buttons and data here
								var windowFeatures = "width=400,height=300,left=100,top=100,scrollbars=yes,resizable=yes";
								var newWindow = window.open(url, "_blank", windowFeatures);
								newWindow.moveTo(100, 100); // Move the window to a specific position
								newWindow.resizeTo(400, 300); // Resize the window to a specific size
							},
						},
	
				],
			});
			*/
		</script>





		<!--End-breadcrumbs-->


		<!--end-main-container-part-->

		<!--Footer-part-->

		<div class="row-fluid">
			<div id="footer" class="span12"><a href="#">Fujihaya Electric </a> </div>
		</div>

		<!--end-Footer-part-->

		<script src="js/jquery.min.js"></script>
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