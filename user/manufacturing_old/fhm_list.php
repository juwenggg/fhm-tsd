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
				so.so_number, 
				item.item_number, 
				iph.fpft_number, 
				iph.qty_completed,
				item.qty,
				u.user_id,
				u.fullname,
				iph.date_prepared,
				item.panel_desc,
				iph.isEnclOnly
				FROM 
					so_number AS so
				LEFT JOIN 
					item ON so.so_number = item.so_number
				LEFT JOIN 
					item_part_header AS iph ON item.item_id = iph.item_id
				LEFT JOIN 
					user AS u ON iph.prepared_by = u.user_id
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
				'fpft_number' => $row['fpft_number'],
				'qty' => $row['qty'],
				'qty_completed' => $row['qty_completed'],
				'fullname' => $row['fullname'],
				'date_prepared' => $row['date_prepared'],
				'isEnclOnly' => $row['isEnclOnly'] === 'yes' ? 'Enclosure Only' : ($row['isEnclOnly'] === 'no' ? 'With Elements' : $row['isEnclOnly'])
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
									<div id="view-tbl" class="ag-theme-quartz" style="height: 700px"></div>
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
					{ field: "col1", headerName: "SO Number", filter: 'agTextColumnFilter', filterParams: { filterOptions: ['contains']}, width: 250 },
					{ field: "col2", headerName: "Item NO.",  filter: 'agTextColumnFilter', filterParams: { filterOptions: ['contains']}, width: 250 },
					{ field: "col3", headerName: "Control Number", filter: 'agTextColumnFilter', filterParams: { filterOptions: ['contains']}, width: 250 },
					{ field: "col4", headerName: "Overall Quantity", filter: 'agTextColumnFilter', filterParams: { filterOptions: ['contains']}, hide: true, width: 250 },
					{ field: "col5", headerName: "Quantity Completed", filter: 'agTextColumnFilter', filterParams: { filterOptions: ['contains']}, hide: true, width: 250 },
					{ field: "col6", headerName: "Prepared By", filter: 'agTextColumnFilter', filterParams: { filterOptions: ['contains']}, width: 250 },
					{
						field: "col7",
						headerName: "Date Prepared",
						filter: 'agDateColumnFilter',
						filterParams: {
							comparator: (filterDate, cellValue) => {
								if (!cellValue) return -1; // If there's no date, exclude it
								const [month, day, year] = cellValue.split('/'); // Split MM/DD/YYYY format
								const cellDate = new Date(`${year}-${month}-${day}`); // Convert to valid Date object

								if (cellDate.getTime() < filterDate.getTime()) return -1; // Before the filter date
								if (cellDate.getTime() > filterDate.getTime()) return 1; // After the filter date
								return 0; // Exactly matches the filter date
							},
							filterOptions: ['startsWith', 'endsWith'],
						},
						width: 250

					},
					{ field: "col8", headerName: "ID", hide: true },
					{ field: "col9", headerName: "", width: 150, filter: 'agTextColumnFilter', filterParams: { filterOptions: ['contains']}, width: 250 },
					{
						headerName: "View PDF",
						suppressMovable: true,
						cellRenderer: function (params) {
							const button = document.createElement('button');
							button.innerText = 'View PDF';
							button.addEventListener('click', function () {
								const soNumber = params.data.col1;
								const itemNumber = params.data.col2;
								const idNum = params.data.col8;
								const controlNumber = params.data.col3;

								console.log('SO Number:', soNumber);
								console.log('Item Number:', itemNumber);
								console.log('ID:', idNum);
								console.log('Control Number:', controlNumber);

								window.open('fpft-pdf/test.php?so_number=' + encodeURIComponent(soNumber) + '&item_number=' + encodeURIComponent(itemNumber) + '&id=' + encodeURIComponent(idNum) +
							'&control_number=' + encodeURIComponent(controlNumber));
							});
							return button;
						},
						filter: false,
						width: 300
					}
				],
				defaultColDef: {
					filter: true, // Enable filtering by default
					sortable: true, // Enable sorting by default
					resizable: true // Allow columns to be resized
				},
				pagination: true,
				paginationPageSize: 20
			};

			// Function to fetch data from the PHP backend
			function fetchData() {
				fetch('process_fhm/tmp_tbl_list.php')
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