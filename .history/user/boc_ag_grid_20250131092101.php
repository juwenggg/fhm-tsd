<?php
session_start();
require_once("../connection/connection.php");
require_once("include/header.php");
require_once("include/sidebar.php");



require 'boc_extract_logic.php';
// require 'boc_extract_page.php';

include("../connection/connection.php");
$host = "localhost";
$username = "root";
$password = "";
$dbname = "fhe_mer";

try {
// Create a PDO connection
$pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
die("Could not connect to the database: " . $e->getMessage());
}


$stmt = $pdo->query("SELECT a.*, u.fullname 
                     FROM boc_archived_files a
                     JOIN user u ON a.archived_by = u.user_id
                     ORDER BY a.date_archived DESC");
$archivedFiles = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Check if SO number is passed
if (!isset($_GET['so_number']) || empty($_GET['so_number'])) {
    echo "<script>
        alert('Please select a Sales Order first.');
        window.location.href = 'quotation_to_boc.php';
    </script>";
    exit();
}

$so_number = $_GET['so_number'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BOC AG Grid View</title>
    <!-- Include your existing CSS and JS files -->
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/ag-grid-community/dist/ag-grid-community.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js"></script>
    
    <style>
        /* Add any specific styles for this page */
        #myGrid {
            height: 80vh;
            width: 100%;
        }
    </style>
</head>
<body>
    <!--Header-part-->
    <div id="header">
        <h1><a href="index.php">Dashboard</a></h1>
    </div>

    <?php include("include/header.php"); ?>
    <?php include("include/sidebar.php"); ?>

    <div id="content">
        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-title">
                            <span class="icon"><i class="icon-th"></i></span>
                            <h5>BOC AG Grid - Sales Order: <?php echo htmlspecialchars($so_number); ?></h5>
                        </div>
                        <div class="widget-content">
                            <div class="btn-group">
                                <button id="save-ag-grid" class="btn btn-success">Save Items</button>
                                <button id="add-item-ag-grid" class="btn btn-info">Add Item</button>
                                <a href="quotation_to_boc.php" class="btn btn-secondary">Back to BOC</a>
                            </div>
                            <div id="myGrid"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const soNumber = '<?php echo $so_number; ?>';
        
        const gridOptions = {
                columnDefs: [
                    { headerName: 'NO.', field: 'no', width: 80, pinned: "left", valueGetter: (params) => params.node.rowIndex + 1, cellStyle: { 'text-align': 'center' }, rowspan: 3, lockPinned: true },
                    { headerName: 'TYPE', field: 'type', width: 100, editable: true, pinned: "left", cellStyle: { 'text-align': 'center' }, rowspan: 3, lockPinned: true },
                    { headerName: 'MODEL', field: 'model', width: 100, editable: true, pinned: "left", cellStyle: { 'text-align': 'center' }, rowspan: 3, lockPinned: true },
                    { headerName: 'ORDERING CODE', field: 'ord_code', width: 140, editable: true, pinned: "left", cellStyle: { 'text-align': 'center' }, rowspan: 3, lockPinned: true },
                    { headerName: 'DESCRIPTION', field: 'description', width: 200, editable: true, pinned: "left", cellStyle: { 'text-align': 'center' }, cellRenderer: (params) => params.value.replace(/\s*\(.*in\s+lieu.*\)/i, ''), rowspan: 3, lockPinned: true },
                    { headerName: 'BRAND', field: 'brand', width: 130, editable: true, pinned: "left", cellStyle: { 'text-align': 'center' }, rowspan: 3, lockPinned: true },
                    { headerName: 'ITEM #', width: 120, pinned: "left", cellStyle: { 'text-align': 'center' }, rowspan: 3, lockPinned: true,
                    children: [
                            {
                                headerName: 'QTY', width: 120, pinned: "left", lockPinned: true,
                                children: [
                                    { headerName: 'TOTAL', field: 'rowTotal',width: 120, pinned: "left", lockPinned: true, 
                                        cellStyle: { 
                                        'text-align': 'center', 
                                        // 'font-weight': 'bold', 
                                        'background-color': '#daeef3' 
                                    }},
                                ]
                            },
                        ]
                    }
                ],
                rowData: [],
                defaultColDef: {
                    resizable: true,
                    sortable: true,
                    filter: true,
                    suppressMenu: true,
                    editable: true  // Enable editing
                },
                pagination: true,
                onGridReady: function(params) {
                    gridApi = params.api;
                    gridColumnApi = params.columnApi;

                    // Keep track of the original data for each node
                    gridApi.forEachNode(function(node) {
                        node.oldData = { ...node.data };
                    });
                }

            };

            const gridElement = document.querySelector("#myGrid");
            gridApi = agGrid.createGrid(gridElement, gridOptions);

        // Fetch data for the grid
        fetch('', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `so_number=${soNumber}&get_details=true`
        })
        .then(response => response.json())
        .then(data => {
            // Your existing data processing logic
            // Similar to what you had in the modal's success callback
        })
        .catch(error => {
            Swal.fire({
                title: 'Error',
                text: 'Failed to fetch grid data',
                icon: 'error'
            });
        });

        // Save AG Grid button handler
        document.getElementById('save-ag-grid').addEventListener('click', function() {
            // Your existing save logic, similar to the previous implementation
        });
    });
    </script>

    <!-- Include your existing JS files -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <!-- Other JS files -->
</body>
</html>