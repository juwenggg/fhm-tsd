<?php

require 'boc_extract_logic.php';

include("../connection/connection.php");
// $host = "localhost";
// $username = "root";
// $password = "";
// $dbname = "fhe_mer";

try {
    // Create a PDO connection
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}

// Initialize variable for items
$itemsData = [];

// Check if an AJAX request is made
if (isset($_POST['so_number'])) {
    $so_number = $_POST['so_number'];

    // Check if request is for getting sales order details
    if (isset($_POST['get_details'])) {
        // Prepare and execute the query to fetch sales order details
        $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM so_number WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $salesOrderDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        // Prepare and execute the query to fetch items
        $stmt = $pdo->prepare("SELECT * FROM item WHERE so_number = :so_number AND is_approve = 'yes' AND STATUS = 'pending' AND item_type is NULL and engineer_id = :engr_id");
        $stmt->execute(['so_number' => $so_number, 'engr_id' => $_SESSION['id']]);
        $itemsData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch recent items by SO Number
        $recentItemsData = [];
        if (isset($_POST['get_recent_items'])) {
            $recentItemsData = fetchRecentItemsBySO($pdo, $so_number);
        }

        // Return combined data as JSON
        echo json_encode([
            'so_number' => $salesOrderDetails,
            'items' => $itemsData,
            'recent_items' => $recentItemsData
        ]);
        exit;
    }

    // Existing code for fetching items
    $stmt = $pdo->prepare("SELECT * FROM item WHERE so_number = :so_number AND is_approve = 'yes'");
    $stmt->execute(['so_number' => $so_number]);
    $itemsData = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return data as JSON and exit 
    echo json_encode($itemsData);
    exit; // Stop further execution 
}



$stmt4 = $pdo->query("SELECT a.*, u.fullname 
                     FROM boc_archived_files a
                     JOIN user u ON a.archived_by = u.user_id
                     ORDER BY a.date_archived DESC");
$archivedFiles = $stmt4->fetchAll(PDO::FETCH_ASSOC);

// remove to para gumanawa yung iba haha
if (isset($_SESSION['upload_warning'])): ?>
    <div id="archiveWarningModal" class="modal" tabindex="-1" role="dialog" style="display:block; position: fixed; top: 50%; left: 65%; transform: translate(-50%, -50%);">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 style="font-size: 2rem; color: #2a6086;" class="modal-title">File Exists</h5>
                </div>
                <div class="modal-body">
                    <p style="font-size: 1rem; text-align: center;"><?php echo htmlspecialchars($_SESSION['upload_warning']); ?></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-lg btn-block" style="border-radius: 5px" id="cancelArchive">No</button>
                    <!-- Pass file_name using data-file-name attribute -->
                    <button type="button" class="btn btn-primary btn-lg btn-block" style="border-radius: 5px" id="confirmArchive" data-file-name="<?php echo $_SESSION['duplicate_file_name']; ?>">Yes</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-backdrop" style="opacity:0.5;"></div>
<?php endif;
?>
<?php 
    $engr = $_SESSION['id'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOC Creation</title>
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
    <link rel="stylesheet" href="css/uniform.css" />
    <link rel="stylesheet" href="css/select2.css" />
    <link rel="stylesheet" href="css/matrix-style.css" />
    <link rel="stylesheet" href="css/matrix-media.css" />
    <link rel="stylesheet" href="css/datepicker.css" />
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!--for swal -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js"></script>
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <style>
        /* Custom styles for the file input button */
        .upload-form input[type="file"]::file-selector-button {
            background-color: #e1ecf4;
            border-radius: 3px;
            border: 1px solid #7aa7c7;
            color: #39739d;
            cursor: pointer;
            padding: 8px .8em;
        }

        .upload-form input[type="file"]::file-selector-button:hover {
            background-color: #b3d3ea;
        }

        /* General styling */
        h1 {
            font-size: 2.5rem;
            padding-bottom: 1rem;
            color: #2a6086;
        }

        /* tables */
        .widget-title h5 {
            font-size: .9rem;
            color: #2a6086;
        }

        /* .span7 {
            width: 70% !important;
        }

        .span5 {
            width: 30% !important;
        } */

        /* Styling for Error | Match Items table */
        .error-list-container {
            max-height: 17rem;
            overflow-y: auto;
        }

        .error-list-container table {
            width: 100%;
            margin-bottom: 0;
        }

        .error-list-container thead th {
            position: sticky;
            top: 0;
            background-color: #f8f9fa;
            z-index: 10;
        }

        /* Custom search input styling */
        .custom-search-input {
            width: 25%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            float: right;
            margin-top: -1rem;
        }

        /* Highlight for search matches */
        .search-highlight {
            background-color: yellow;
            font-weight: bold;
        }

        /* Container for tables with fixed header */
        .table-fixed-container {
            position: relative;
            max-height: 32rem;
            /* table height */
            overflow-y: auto;
        }

        .table-fixed-container .search-container {
            position: sticky;
            top: 0;
            background-color: white;
            z-index: 10;
            padding: 20px 0;
            margin-bottom: 10px;
        }



        .table-fixed-container table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-fixed-container thead {
            position: sticky;
            top: 40px;
            /* Adjust based on search bar height */
            background-color: #f8f9fa;
            z-index: 9;
        }

        .table-fixed-container thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
        }

        .custom-search-input {
            width: 25%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        /* error | match items table */
        .error-list .text-muted {
            text-decoration: line-through;
            color: rgb(125, 108, 108) !important;
        }

        .error-list .text-muted td {
            text-decoration: line-through;
            color: rgb(92, 184, 92) !important;
        }

        .error-list .text-muted input[type="checkbox"]:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .asc-icon,
        .desc-icon {
            margin-left: 5px;
            color: rgb(92, 184, 92);
        }

        .asc-icon:hover,
        .desc-icon:hover {
            color: rgb(92, 184, 92);
        }

        .d-none {
            display: none !important;
        }


        /* Proceed Button */
        .proceed-btn {
            position: relative;
        }

        .proceed-btn[disabled]:hover::after {
            content: "Cannot Proceed";
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            padding: 5px 10px;
            background-color: rgba(206, 12, 12, 0.8);
            color: white;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
            margin-bottom: 5px;
            z-index: 1000;
        }

        /* Add a small arrow to the tooltip */
        .proceed-btn[disabled]:hover::before {
            content: "";
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            border: 5px solid transparent;
            border-top-color: rgba(206, 12, 12, 0.8);
            margin-bottom: -5px;
        }

        /* Edit Modal Styling */
        .modal-xl {
            width: 100%;
        }

        #edit-items-table .form-control {
            font-size: 0.75rem;
            padding: 2px 5px;
            height: auto;
            border: 1px solid #ddd;
        }

        #edit-items-table .editable-field:focus {
            border-color: #007bff;
            box-shadow: 0 0 3px rgba(0, 123, 255, .25);
        }

        .modal-body {
            padding: 15px;
        }

        .modal-header .close {
            margin: -1rem -1rem -1rem auto;
            padding: 1rem;
        }

        /* Custom styles for Quill editors in table */
        .quill-editor-container {
            border: 1px solid #ccc;
            border-radius: 4px;
            background: white;
            min-height: 100px;
        }

        .quill-editor-container .ql-toolbar {
            border-bottom: 1px solid #ccc;
            border-top: none;
            border-left: none;
            border-right: none;
            padding: 5px;
        }

        .quill-editor-container .ql-container {
            border: none;
            min-height: 60px;
        }

        .quill-editor-container .ql-editor {
            min-height: 60px;
            padding: 8px;
            font-size: 12px;
            line-height: 1.4;
        }

        /* Adjust toolbar size for table display */
        .quill-editor-container .ql-toolbar .ql-formats {
            margin-right: 8px;
            width: 10px;
        }

        .quill-editor-container .ql-toolbar button {
            padding: 2px 4px;
            margin: 1px;
        }

        /* Make toolbar more compact */
        .quill-editor-container .ql-toolbar {
            padding: 3px 5px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .quill-editor-container {
                width: 200px !important;
            }

            .quill-editor-container .ql-editor {
                min-height: 50px;
                font-size: 11px;
            }
        }

        .ql-snow {
            width: 250px;
            margin-left: 10px;
        }

        .description-suggestions {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 4px;
        }

        .suggestion-item:hover {
            background-color: #f8f9fa !important;
        }

        .suggestion-item:last-child {
            border-bottom: none !important;
        }

        .quill-editor-container {
            position: relative;
        }

        .description-trigger {
            background: white;
            border: 1px solid #ccc;
        }

        .description-trigger:hover {
            background: #f8f9fa;
        }
    </style>
</head>

<body>


    <!--Header-part-->
    <div id="header">
        <h1><a href="index.php">Dashboard</a></h1>
    </div>
    <!--close-Header-part-->

    <?php include("include/header.php"); ?>
    <?php include("include/sidebar.php"); ?>

    <!--main-container-part-->
    <div id="content">
        <div id="content-header">
            <?php include("include/home.php") ?>
        </div>

        <?php
        if (isset($_SESSION['upload_error'])) {
            echo '<div class="alert alert-danger" style="text-align: center;">' .
                htmlspecialchars($_SESSION['upload_error']) .
                '</div>';
            // Clear the error message
            unset($_SESSION['upload_error']);
        }

        if (isset($_SESSION['upload_success'])) {
            echo '<div class="alert alert-success" style="text-align: center;">' .
                htmlspecialchars($_SESSION['upload_success']) .
                '</div>';
            // Clear the success message
            unset($_SESSION['upload_success']);
        }



        // if (isset($_SESSION['upload_success'])) {
        //     echo "<div class='success-message'>" . $_SESSION['upload_success'] . "</div>";
        //     unset($_SESSION['upload_success']); // Clear the message after displaying
        // }
        
        // // Display error message if it exists
        // if (isset($_SESSION['upload_error'])) {
        //     echo "<div class='error-message'>" . $_SESSION['upload_error'] . "</div>";
        //     unset($_SESSION['upload_error']); // Clear the message after displaying
        // }
        ?>



        <div class="text-center" style="padding-top: 1rem;">
            <h1>Quotation Extraction</h1>
        </div>
        <div class="container-fluid">
            <div style="display: flex; justify-content: space-between;">
                <div class="widget-box" style="width: 30%; margin-right: 0rem;">
                    <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                        <h5>Form</h5>

                    </div>
                    <!-- SELECT SO NUMBER -->
                    <div class="widget-content">
                        <div class="control-group">
                            <label class="control-label">Select SO Number</label>
                            <div class="controls">
                                <!-- <input type="text" id="" value="<?php echo $engr; ?>" /> -->
                                <select name="so_number" id="so_number" class="form-control" style="width: 100%; margin: 0 auto;" required>
                                    <option value="">Select Sales Order</option>
                                    <?php
                                    $sql_getSo = "
                                                SELECT DISTINCT 
                                                    so_number 
                                                FROM
                                                    item 
                                                WHERE is_approve = 'yes'
                                                    AND engineer_id = '$engr'
                                                    AND STATUS = 'pending' 
                                                    AND so_number != ''                                               
                                                ";
                                    $result = mysqli_query($con, $sql_getSo);
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            echo '<option value="' . htmlspecialchars($row['so_number']) . '">' . htmlspecialchars($row['so_number']) . '</option>';
                                        }
                                    } else {
                                        echo '<option value="">No sales orders available</option>';
                                    }
                                    ?>
                                </select>
                                <!-- <input type="text" id="" class="form-control" style="width: 97%;" name="" readonly value="<?php echo $engr; ?>"/> -->
                            </div>
                            <br>
                            <div class="control-group">
                                <label class="control-label">Project Name</label>
                                <div class="controls">
                                    <input type="text" id="prject_name" class="form-control" style="width: 97%;" name="prject_name" readonly />
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label">Customer Name</label>
                                <div class="controls">
                                    <input type="text" id="cust_name" class="form-control" style="width: 97%;" name="cust_name" readonly />
                                </div>
                            </div>
                        </div>

                        <!-- Upload Form -->
                        <div style="display: flex; justify-content: center;" class="control-group">
                            <form style="padding: 2rem;" class="upload-form" action="" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="selected_so_number" id="selected_so_number">
                                <input style="cursor: pointer;" type="file" name="file" accept=".xlsx,.xls" required>
                                <!-- <div class="control-group" style="text-align: center;"> -->
                                <button style="border-radius: 5px; width: 5rem; height: 2rem; font-size: 1rem;" type="submit" class="btn btn-primary">Upload</button>
                                <!-- </div> -->
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Error | Match Items -->
                <div class="widget-box" style="width: 67.5%;">
                    <div class="widget-title">
                        <span class="icon"> <i class="icon-info-sign"></i> </span>
                        <h5>Error | Match Items</h5>
                    </div>
                    <div class="widget-content">
                        <div class="error-list-container">
                            <table class="table table-bordered table">
                                <thead>
                                    <tr>
                                        <th style="font-size: .75rem; font-weight: bold;">
                                            <input type="checkbox" id="select-all-items">
                                            <i style="cursor: pointer;" class="fas fa-sort-amount-up-alt asc-icon"
                                                onclick="sortErrorMatchItemsTable('asc'); toggleSortIcons('asc')"></i>
                                            <i style="cursor: pointer;"
                                                class="fas fa-sort-amount-down-alt d-none desc-icon"
                                                onclick="sortErrorMatchItemsTable('desc'); toggleSortIcons('desc')"></i>
                                        </th>
                                        <th style="font-size: .75rem; font-weight: bold;">SO Number</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Item No.</th>
                                        <th style="font-size: .75rem; font-weight: bold;">QTY</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="error-list">
                                    <!-- Items will be populated here -->
                                </tbody>
                            </table>
                        </div>
                        <div style="padding-top: 1rem;" class="text-right mt-3">
                            <button style="border-radius: 5px; height: 2rem; font-size: .8rem;"
                                class="btn btn-primary edit-btn">Edit Items</button>
                            <button style="border-radius: 5px; height: 2rem; font-size: 1rem;"
                                class="btn btn-success proceed-btn" disabled>Proceed</button>
                        </div>
                    </div>
                </div>

            </div>




            <div class="row-fluid">
                <!-- Left Column -->
                <div class="span8">


                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="fa-solid fa-list"></i> </span>
                            <!-- <h5>List of Extracted Items</h5> -->
                            <ul class="nav nav-tabs" style="font-size: .9rem;">
                                <li class="active"><a id="#insert-link" data-toggle="tab" href="#tab1">Selected
                                        Items</a></li>
                                <li><a data-toggle="tab" href="#tab2">Compare Items</a></li>
                                <!-- <li><a data-toggle="tab" href="#tab3" >Inserted Items</a></li> -->
                                <li><a data-toggle="tab" href="#tab4">Archieve Items</a></li>
                                <!-- <li><a data-toggle="tab" href="#tab5" >Selected Items</a></li> -->
                            </ul>
                        </div>

                        <!-- Selected Items -->
                        <div class="widget-content nopadding table-responsive">
                            <div id="tab1" class="table-responsive-list table-fixed-container">
                                <div class="search-container">
                                    <input type="text" class="custom-search-input" id="selected-items-search"
                                        placeholder="Search Selected Items">
                                </div>
                                <table id="selected-items-table" class="table table-bordered table-striped htable">
                                    <thead>
                                        <tr>
                                            <!-- <th>Id</th> -->
                                            <th style="font-size: .75rem; font-weight: bold;">SO Number</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Item No.</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Item QTY</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Quotation QTY</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Unit</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Panel Name</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Panel Name Description
                                            </th>
                                            <th style="font-size: .75rem; font-weight: bold;">Section</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Type</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Model</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Description</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Brand</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody class="itemtbody-list">
                                        <!-- <?php foreach ($allItemDatas as $item): ?>
                                                <tr>
                                                    
                                                    <td style="text-align: center;"><?= htmlspecialchars($item['so_number']) ?></td>
                                                    <td style="text-align: center;"><?= htmlspecialchars($item['item_no']) ?></td>
                                                    <td><?= intval($item['qty']) ?></td>
                                                    <td style="text-align: center;"><?= intval($item['item_qty']) ?></td>
                                                    <td><?= htmlspecialchars($item['unit_of_pcs']) ?></td>
                                                    <td><?= htmlspecialchars($item['panel_name']) ?></td>
                                                    <td><?= htmlspecialchars($item['panel_name_desc']) ?></td>
                                                    <td><?= htmlspecialchars($item['section_name'] ?? 'No Section') ?></td>
                                                    <td><?= htmlspecialchars($item['type']) ?></td>
                                                    <td><?= htmlspecialchars($item['model']) ?></td>
                                                    <td><?= htmlspecialchars($item['description']) ?></td>
                                                    <td><?= htmlspecialchars($item['brand']) ?></td>
                                                    <td><?= htmlspecialchars($item['remarks']) ?></td>
                                                </tr>
                                            <?php endforeach; ?> -->
                                    </tbody>
                                </table>
                            </div>

                            <!-- Tab2 Compare Items -->
                            <div id="tab2" class="table-responsive-list table-fixed-container">
                                <div class="search-container">
                                    <input type="text" class="custom-search-input" id="compare-items-search"
                                        placeholder="Search Compare Items">
                                </div>
                                <table id="compare-items-table" class="table table-bordered table-striped htable">
                                    <thead>
                                        <tr>
                                            <th style="font-size: .75rem; font-weight: bold;">SO Number</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Item No.</th>
                                            <th style="font-size: .75rem; font-weight: bold;">QTY</th>
                                        </tr>
                                    </thead>
                                    <tbody class="itemtbody">
                                        <!-- Items will be populated dynamically via JavaScript -->
                                    </tbody>
                                </table>
                            </div>


                            <!-- Tab3 Inserted Items -->
                            <!-- <div id="tab3" class="table-responsive-list">
                                    <table class="table table-bordered table-striped data-table htable">
                                        <thead>
                                            <tr>
                                                <th style="font-size: .75rem; font-weight: bold;">SO Number</th>
                                                <th style="font-size: .75rem; font-weight: bold;">Item No.</th>
                                                <th style="font-size: .75rem; font-weight: bold;">QTY</th>
                                                <th style="font-size: .75rem; font-weight: bold;">Item QTY</th>
                                                <th style="font-size: .75rem; font-weight: bold;">Unit of pcs</th>
                                                <th style="font-size: .75rem; font-weight: bold;">Panel Name</th>
                                                <th style="font-size: .75rem; font-weight: bold;">Panel Name Description</th>
                                                <th style="font-size: .75rem; font-weight: bold;">Section</th>
                                                <th style="font-size: .75rem; font-weight: bold;">Type</th>
                                                <th style="font-size: .75rem; font-weight: bold;">Model</th>
                                                <th style="font-size: .75rem; font-weight: bold;">Description</th>
                                                <th style="font-size: .75rem; font-weight: bold;">Brand</th>
                                                <th style="font-size: .75rem; font-weight: bold;">Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody class="itemtbody">
                                            <?php foreach ($bocItems as $allItems): ?>
                                                <tr>
                                                    <td style="text-align: center;"><?= htmlspecialchars($allItems['so_number']) ?></td>
                                                    <td style="text-align: center;"><?= intval($allItems['boc_item_no']) ?></td>
                                                    <td style="text-align: center;"><?= intval($allItems['boc_qty']) ?></td>
                                                    <td><?= htmlspecialchars($allItems['boc_item_qty']) ?></td>
                                                    <td><?= htmlspecialchars($allItems['boc_unit_of_pcs']) ?></td>
                                                    <td><?= htmlspecialchars($allItems['boc_panel_name']) ?></td>
                                                    <td><?= htmlspecialchars($allItems['boc_panel_name_desc']) ?></td>
                                                    <td><?= htmlspecialchars($allItems['boc_section']) ?></td>
                                                    <td><?= htmlspecialchars($allItems['boc_type']) ?></td>
                                                    <td><?= htmlspecialchars($allItems['boc_model']) ?></td>
                                                    <td><?= htmlspecialchars($allItems['boc_description']) ?></td>
                                                    <td><?= htmlspecialchars($allItems['boc_brand']) ?></td>
                                                    <td><?= htmlspecialchars($allItems['boc_remarks']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div> -->


                            <!-- Tab4 ARchived Files -->
                            <div id="tab4" class="table-responsive-list table-fixed-container">
                                <div class="search-container">
                                    <input type="text" class="custom-search-input" id="archived-items-search"
                                        placeholder="Search Archived Items">
                                </div>
                                <table id="archived-items-table" class="table table-bordered table-striped htable">
                                    <thead>
                                        <tr>
                                            <th style="font-size: .75rem; font-weight: bold;">SO Number</th>
                                            <th style="font-size: .75rem; font-weight: bold;">File Name</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Archived By</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Version</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Date Archived</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Download</th>
                                        </tr>
                                    </thead>
                                    <tbody id="archived-files-tbody">
                                        <!-- Archived files will be populated dynamically -->
                                    </tbody>
                                </table>
                            </div>


                            <!-- Tab5 Selected Items -->
                            <div id="tab5" class="table-responsive-list">
                                <table class="table table-bordered table-striped htable">
                                    <thead>
                                        <tr>
                                            <th style="font-size: .75rem; font-weight: bold;">SO Number</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Item No.</th>
                                            <th style="font-size: .75rem; font-weight: bold;">QTY</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Item QTY</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Unit of pcs</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Panel Name</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Panel Name Description
                                            </th>
                                            <th style="font-size: .75rem; font-weight: bold;">Section</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Type</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Model</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Description</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Brand</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody class="selected-items-tbody">
                                        <!-- Selected Items will be populated here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column  Sales Order -->
                <div style="padding-left: 0rem;" class="span4">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="fa-solid fa-list"></i> </span>
                            <h5>Sales Order Items</h5>
                        </div>
                        <div class="widget-content nopadding table-responsive">
                            <div id="sales-order-table" class="table-fixed-container">
                                <div class="search-container">
                                    <input type="text" class="custom-search-input" id="sales-order-search"
                                        placeholder="Search Sales Order">
                                </div>
                                <table id="sales-order-table" class="table table-bordered table-striped htable">
                                    <thead>
                                        <tr>
                                            <th style="font-size: .75rem; font-weight: bold;">SO Number</th>
                                            <th style="font-size: .75rem; font-weight: bold;">Item Number</th>
                                            <th style="font-size: .75rem; font-weight: bold;">QTY</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Items will be populated here via AJAX -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <!-- <div style="padding-top: 0rem;" class="span4">
                        <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="fa-solid fa-clock-rotate-left"></i> </span>
                                <h5>Extracted Files</h5>
                            </div>
                            <div class="widget-content nopadding table-responsive">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped data-table htable">
                                        <thead>
                                            <tr>
                                                <!-- <th style="font-size: .75rem; font-weight: bold;">SO Used</th> -->
                <!-- <th style="font-size: .75rem; font-weight: bold;">Uploaded By</th> -->
                <!-- <th style="font-size: .75rem; font-weight: bold;">Date Uploaded</th> -->
                <!-- <th style="font-size: .75rem; font-weight: bold;">File Name</th> -->
                <!-- <th style="font-size: .75rem; font-weight: bold;">Download</th> -->
                <!-- <th>File Location</th> -->
                <!-- </tr> -->
                <!-- </thead> -->
                <!-- <tbody> -->
                <!-- <?php foreach ($uploadedData as $upload): ?> -->
                    <!-- <tr> -->
                    <!-- <td>Testing123</td> -->
                    <!-- <td><?= htmlspecialchars($upload['fullname']) ?></td> -->
                    <!-- <td style="text-align: center;"><?= htmlspecialchars($upload['created_at']) ?></td> -->
                    <!-- <td style="text-align: center;"><?= htmlspecialchars($upload['file_name']) ?></td> -->
                    <!-- <td style="text-align: center;"> -->
                    <!-- <a href="<?= htmlspecialchars($upload['file_location']) ?>" download> -->
                    <!-- <i style="font-size: 1rem; color: #555;" class="fa fa-download" aria-hidden="true" onmouseover="this.style.color='#007bff'" onmouseout="this.style.color='#555'"></i>  -->
                    <!-- </a> -->
                    <!-- </td> -->
                    <!-- <td style="text-align: center;"><?= htmlspecialchars($upload['file_location']) ?></td> -->
                    <!-- </tr> -->
                    <!-- <?php endforeach; ?> -->
                <!-- </tbody> -->
                <!-- </table> -->
                <!-- </div> -->
                <!-- </div> -->
                <!-- </div> -->
                <!-- </div> -->
            </div>
        </div>



        <!-- Edit Items Modal -->
        <div id="editItemsModal" class="modal fade" tabindex="-1" role="dialog"
            style="display: none; width: 1700px; position: absolute; top: 37%; left: 60%; transform: translate(-50%, -50%);">
            <div class="modal-dialog modal-xl" role="document" style="width: 1700px;">
                <div class="modal-content">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        style="font-size: 1.5rem;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="modal-header">
                        <h5 class="modal-title" style="font-size: 1.5rem; color: #2a6086;">Edit Selected Items</h5>
                    </div>
                    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                        <div class="table-responsive">
                            <table id="edit-items-table" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th style="font-size: .75rem; font-weight: bold;">SO Number</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Item No.</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Item QTY</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Quotation QTY</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Unit of pcs</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Panel Name</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Panel Name Description</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Section</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Type</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Model</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Description</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Brand</th>
                                        <th style="font-size: .75rem; font-weight: bold;">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody id="edit-items-tbody">
                                    <!-- Items will be populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="add-row-btn">Add Row</button>
                        <button type="button" class="btn btn-success" id="save-changes-btn">Save Changes</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            // Close the alert
            setTimeout(function () {
                $(".alert").alert("close");
            }, 10000); // 10 seconds

            // Fetch SO items and project/customer details via AJAX when SO number is selected
            $(document).ready(function () {
                // start of edit boc_items function
                $('.edit-btn').click(function () {
                    var soNumber = $('#so_number').val();

                    if (!soNumber) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'No SO Number Selected',
                            text: 'Please select an SO Number first.'
                        });
                        return;
                    }

                    // Fetch selected items data for editing
                    $.ajax({
                        url: '',
                        type: 'POST',
                        data: {
                            action: 'get_selected_items',
                            so_number: soNumber
                        },
                        dataType: 'json',
                        success: function (response) {
                            var editItemsTbody = $('#edit-items-tbody');
                            editItemsTbody.empty();

                            // Clear existing Quill editors array
                            window.quillEditors = [];
                            window.currentSONumber = soNumber; // Store SO number for adding new rows

                            if (response.length > 0) {
                                // Sort items numerically by item_no
                                response.sort(function (a, b) {
                                    return parseInt(a.item_no) - parseInt(b.item_no);
                                });

                                // Process section formatting
                                var previousSection = null;

                                $.each(response, function (index, item) {
                                    // Format section name
                                    var currentSection = item.section_name || 'Null';
                                    var displaySection = '';

                                    // Convert "Null" to "N/A"
                                    if (currentSection === 'Null') {
                                        currentSection = 'N/A';
                                    }

                                    // Only show section name if it's different from previous row
                                    if (currentSection !== previousSection) {
                                        displaySection = currentSection;
                                    } else {
                                        displaySection = ''; // Empty for consecutive identical sections
                                    }

                                    // Update previous section for next iteration
                                    previousSection = currentSection;

                                    addRowToTable(editItemsTbody, item, index, displaySection, false);
                                });

                                // Initialize Quill editors after DOM elements are created
                                setTimeout(function () {
                                    $.each(response, function (index, item) {
                                        initializeQuillEditor(index, item.description || '');
                                    });

                                    // Initialize Excel-like navigation after all elements are ready
                                    initializeExcelNavigation();
                                }, 100);

                                // Show the modal
                                $('#editItemsModal').modal('show');
                            } else {
                                Swal.fire({
                                    icon: 'info',
                                    title: 'No Items Found',
                                    text: 'No items available for editing.'
                                });
                            }
                        },
                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to fetch items for editing.'
                            });
                        }
                    });
                });

                // Function to add a row to the table
                function addRowToTable(tbody, item, index, displaySection, isNewRow) {
                    var rowHtml = `
                            <tr data-item-id="${item.id || 'new-' + index}" data-is-new="${isNewRow ? 'true' : 'false'}">
                                <td style="text-align: center;">${item.so_number}</td>
                                <td style="text-align: center;">${item.item_no}</td>
                                <td style="text-align: center;">${item.qty}</td>
                                <td style="text-align: center;">
                                    <input type="number" class="form-control editable-field navigable-input" 
                                        data-field="item_qty" value="${item.item_qty || ''}" 
                                        data-row="${index}" data-col="0"
                                        style="width: 50px; margin: 0 auto; border: none; background: transparent;">
                                </td>
                                <td style="text-align: center;">
                                    <input type="text" class="form-control editable-field navigable-input" 
                                        data-field="unit_of_pcs" value="${item.unit_of_pcs || ''}" 
                                        data-row="${index}" data-col="1"
                                        style="width: 50px; margin: 0 auto; border: none; background: transparent;">
                                </td>
                                <td style="text-align: center;">
                                    <input type="text" class="form-control editable-field navigable-input" 
                                        data-field="panel_name" value="${item.panel_name || ''}" 
                                        data-row="${index}" data-col="2"
                                        style="width: 100px; margin: 0 auto; border: none; background: transparent;">
                                </td>
                                <td style="text-align: center;">
                                    <input type="text" class="form-control editable-field navigable-input" 
                                        data-field="panel_name_desc" value="${item.panel_name_desc || ''}" 
                                        data-row="${index}" data-col="3"
                                        style="width: 150px; margin: 0 auto; border: none; background: transparent;">
                                </td>
                                <td style="text-align: center;">
                                    <input type="text" class="form-control editable-field navigable-input" 
                                        data-field="section_name" value="${displaySection || ''}" 
                                        data-row="${index}" data-col="4" list="section-list"
                                        style="width: 100px; margin: 0 auto; border: none; background: transparent;">
                                </td>
                                <td style="text-align: center;">
                                    <input type="text" class="form-control editable-field navigable-input" 
                                        data-field="type" value="${item.type || ''}" 
                                        data-row="${index}" data-col="5" list="type-list"
                                        style="width: 50px; margin: 0 auto; border: none; background: transparent;">
                                </td>
                                <td style="text-align: center;">
                                    <input type="text" class="form-control editable-field navigable-input" 
                                        data-field="model" value="${item.model || ''}" 
                                        data-row="${index}" data-col="6" list="model-list"
                                        style="width: 100px; margin: 0 auto; border: none; background: transparent;">
                                </td>
                                <td style="text-align: center;">
                                    <div class="description-container" style="position: relative; width: 250px; margin: 0 auto;">
                                        <div id="quill-editor-${index}" class="quill-editor-container description-editor" 
                                            data-field="description" data-item-index="${index}"
                                            data-row="${index}" data-col="7"
                                            style="width: 100%; background: transparent; border: none;">
                                        </div>
                                        <button type="button" class="description-dropdown-btn" data-row="${index}" 
                                            style="position: absolute; right: 5px; top: 5px; background: none; border: none; cursor: pointer; font-size: 12px; color: #666;">
                                            ▼
                                        </button>
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <input type="text" class="form-control editable-field navigable-input" 
                                        data-field="brand" value="${item.brand || ''}" 
                                        data-row="${index}" data-col="8" list="brand-list"
                                        style="width: 100px; margin: 0 auto; border: none; background: transparent;">
                                </td>
                                <td style="text-align: center;">
                                    <textarea class="form-control editable-field navigable-input" 
                                        data-field="remarks" data-row="${index}" data-col="9"
                                        style="width: 100px; margin: 0 auto; height: 100px; border: none; background: transparent;">${item.remarks || ''}</textarea>
                                </td>
                                <td style="text-align: center; display: none;">${item.id || ''}</td>
                            </tr>
                        `;

                    tbody.append(rowHtml);
                }

                // Function to initialize DataLists
                function initializeDataLists() {
                    if ($('#datalist-container').length === 0) {
                        var datalistHtml = `
                            <div id="datalist-container" style="display: none;">
                                <datalist id="type-list"></datalist>
                                <datalist id="model-list"></datalist>
                                <datalist id="section-list"></datalist>
                                <datalist id="brand-list"></datalist>
                                <datalist id="description-list"></datalist>
                            </div>
                        `;
                        $('body').append(datalistHtml);
                    }
                }

                // Function to populate DataLists
                function populateDataLists() {
                    // Fetch types
                    $.ajax({
                        url: '',
                        type: 'POST',
                        data: { action: 'get_types' },
                        dataType: 'json',
                        success: function (response) {
                            var typeList = $('#type-list');
                            typeList.empty();
                            response.forEach(function (type) {
                                typeList.append('<option value="' + type.type_name + '">');
                            });
                        }
                    });

                    // Fetch models
                    $.ajax({
                        url: '',
                        type: 'POST',
                        data: { action: 'get_models' },
                        dataType: 'json',
                        success: function (response) {
                            var modelList = $('#model-list');
                            modelList.empty();
                            response.forEach(function (model) {
                                modelList.append('<option value="' + model.model_name + '">');
                            });
                        }
                    });

                    // Fetch sections
                    $.ajax({
                        url: '',
                        type: 'POST',
                        data: { action: 'get_sections' },
                        dataType: 'json',
                        success: function (response) {
                            var sectionList = $('#section-list');
                            sectionList.empty();
                            response.forEach(function (section) {
                                sectionList.append('<option value="' + section.section_name + '">');
                            });
                        }
                    });

                    // Fetch brands
                    $.ajax({
                        url: '',
                        type: 'POST',
                        data: { action: 'get_brands' },
                        dataType: 'json',
                        success: function (response) {
                            var brandList = $('#brand-list');
                            brandList.empty();
                            response.forEach(function (brand) {
                                brandList.append('<option value="' + brand.brand_name + '">');
                            });
                        }
                    });

                    // Fetch descriptions
                    $.ajax({
                        url: '',
                        type: 'POST',
                        data: { action: 'get_descriptions' },
                        dataType: 'json',
                        success: function (response) {
                            var descList = $('#description-list');
                            descList.empty();
                            response.forEach(function (desc) {
                                descList.append('<option value="' + desc.desc_name + '">');
                            });
                        }
                    });
                }

                // Initialize datalists when modal is shown
                $('#editItemsModal').on('show.bs.modal', function () {
                    initializeDataLists();
                    populateDataLists();
                });

                // Add Row button handler
                $('#add-row-btn').click(function () {
                    var editItemsTbody = $('#edit-items-tbody');
                    var currentRowCount = editItemsTbody.find('tr').length;
                    var newIndex = currentRowCount;

                    // Get the last item_no to increment
                    var lastItemNo = 1;
                    if (currentRowCount > 0) {
                        var lastRow = editItemsTbody.find('tr:last');
                        lastItemNo = parseInt(lastRow.find('td:nth-child(2)').text()) + 1;
                    }

                    // Create new empty row data
                    var newItem = {
                        so_number: window.currentSONumber || '',
                        item_no: lastItemNo,
                        qty: 0,
                        item_qty: '',
                        unit_of_pcs: '',
                        panel_name: '',
                        panel_name_desc: '',
                        section_name: '',
                        type: '',
                        model: '',
                        description: '',
                        brand: '',
                        remarks: '',
                        id: 'new-' + newIndex
                    };

                    // Add the new row
                    addRowToTable(editItemsTbody, newItem, newIndex, '', true);

                    // Initialize Quill editor for the new row
                    setTimeout(function () {
                        initializeQuillEditor(newIndex, '');

                        // Re-initialize navigation to include new row
                        initializeExcelNavigation();

                        // Focus on first editable field of new row
                        editItemsTbody.find('tr:last .navigable-input[data-col="0"]').focus();
                    }, 100);
                });

                // Excel-like navigation function
                function initializeExcelNavigation() {
                    // Handle keydown events for navigation
                    $(document).off('keydown.excelNav').on('keydown.excelNav', '.navigable-input, .quill-editor-container', function (e) {
                        var currentElement = $(this);
                        var currentRow = parseInt(currentElement.data('row'));
                        var currentCol = parseInt(currentElement.data('col'));
                        var totalRows = $('.navigable-input[data-col="0"]').length;
                        var totalCols = 10; // Total number of navigable columns

                        var preventDefault = false;
                        var targetRow = currentRow;
                        var targetCol = currentCol;

                        switch (e.keyCode) {
                            case 37: // Left arrow
                                if (currentCol > 0) {
                                    targetCol = currentCol - 1;
                                    preventDefault = true;
                                }
                                break;
                            case 39: // Right arrow
                                if (currentCol < totalCols - 1) {
                                    targetCol = currentCol + 1;
                                    preventDefault = true;
                                }
                                break;
                            case 38: // Up arrow
                                if (currentRow > 0) {
                                    targetRow = currentRow - 1;
                                    preventDefault = true;
                                }
                                break;
                            case 40: // Down arrow
                                if (currentRow < totalRows - 1) {
                                    targetRow = currentRow + 1;
                                    preventDefault = true;
                                }
                                break;
                            case 9: // Tab - move to next column or next row first column
                                if (e.shiftKey) {
                                    // Shift+Tab - move backwards
                                    if (currentCol > 0) {
                                        targetCol = currentCol - 1;
                                    } else if (currentRow > 0) {
                                        targetRow = currentRow - 1;
                                        targetCol = totalCols - 1;
                                    }
                                } else {
                                    // Tab - move forwards
                                    if (currentCol < totalCols - 1) {
                                        targetCol = currentCol + 1;
                                    } else if (currentRow < totalRows - 1) {
                                        targetRow = currentRow + 1;
                                        targetCol = 0;
                                    }
                                }
                                preventDefault = true;
                                break;
                        }

                        if (preventDefault) {
                            e.preventDefault();
                            e.stopPropagation();

                            // Find and focus the target element
                            var targetElement;
                            if (targetCol === 7) {
                                // Special handling for Quill editor
                                targetElement = $(`.quill-editor-container[data-row="${targetRow}"][data-col="${targetCol}"]`);
                                if (targetElement.length > 0) {
                                    var quillInstance = window.quillEditors[targetRow];
                                    if (quillInstance) {
                                        quillInstance.focus();
                                    }
                                }
                            } else {
                                // Regular input/textarea
                                targetElement = $(`.navigable-input[data-row="${targetRow}"][data-col="${targetCol}"]`);
                                if (targetElement.length > 0) {
                                    targetElement.focus();
                                    targetElement.select(); // Select all text for easy editing
                                }
                            }
                        }
                    });

                    // Add visual feedback for focused elements
                    $(document).off('focus.excelNav blur.excelNav', '.navigable-input')
                        .on('focus.excelNav', '.navigable-input', function () {
                            $(this).addClass('excel-focused');
                        })
                        .on('blur.excelNav', '.navigable-input', function () {
                            $(this).removeClass('excel-focused');
                        });
                }

                // Add CSS for visual feedback
                var excelNavStyles = `
                            <style id="excel-nav-styles">

                            .excel-focused {
                                border: 2px solid #007bff !important;
                                box-shadow: 0 0 5px rgba(0, 123, 255, 0.5) !important;
                                background-color: #f8f9ff !important;
                            }

                            .navigable-input:focus {
                                outline: none;
                            }

                            .quill-editor-container .ql-editor:focus {
                                border: 2px solid #007bff !important;
                                box-shadow: 0 0 5px rgba(0, 123, 255, 0.5) !important;
                            }

                            /* Description dropdown styles */
                            .description-container {
                                position: relative;
                            }

                            .description-dropdown-btn {
                                position: absolute;
                                right: 5px;
                                top: 5px;
                                background: none;
                                border: none;
                                cursor: pointer;
                                font-size: 12px;
                                color: #666;
                                z-index: 10;
                                padding: 2px 5px;
                                border-radius: 3px;
                            }

                            .description-dropdown-btn:hover {
                                color: #007bff;
                                background-color: #f8f9fa;
                            }

                            .description-dropdown {
                                background: white;
                                border: 1px solid #ddd;
                                border-radius: 4px;
                                box-shadow: 0 4px 15px rgba(0,0,0,0.2);
                                max-height: 200px;
                                overflow-y: auto;
                                z-index: 1070 !important; /* Higher than Bootstrap modal (1050) */
                            }

                            .description-suggestion {
                                padding: 8px 12px;
                                cursor: pointer;
                                border-bottom: 1px solid #f0f0f0;
                                font-size: 14px;
                            }

                            .description-suggestion:hover {
                                background-color: #007bff;
                                color: white;
                            }

                            .description-suggestion:last-child {
                                border-bottom: none;
                            }

                            /* Ensure Quill editor doesn't interfere with dropdown button */
                            .ql-toolbar {
                                padding-right: 25px !important;
                            }

                            .ql-container {
                                min-height: 100px;
                            }
                            
                            .validation-error {
                                border: 2px solid #dc3545 !important;
                                background-color: #fff5f5 !important;
                            }

                            .quill-editor-container .ql-editor:focus {
                                border: 2px solid #007bff !important;
                                box-shadow: 0 0 5px rgba(0, 123, 255, 0.5) !important;
                            }
                            </style>
                        `;

                // Append styles to head if not already added
                if (!$('#excel-nav-styles').length) {
                    $('head').append(excelNavStyles);
                }

                // Clean up event listeners when modal is closed
                $('#editItemsModal').on('hidden.bs.modal', function () {
                    $(document).off('keydown.excelNav focus.excelNav blur.excelNav');
                    // Remove description dropdown if exists
                    $('#description-dropdown').remove();
                });

                // Function to initialize Quill editor
                function initializeQuillEditor(index, content) {
                    var containerId = '#quill-editor-' + index;

                    // Check if container exists
                    if ($(containerId).length === 0) {
                        console.error('Quill container not found:', containerId);
                        return;
                    }

                    var quill = new Quill(containerId, {
                        theme: 'snow',
                        modules: {
                            toolbar: [
                                ['bold', 'italic', 'underline', 'strike'],
                                [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                                [{ 'align': [] }],
                                [{ 'color': [] }, { 'background': [] }]
                            ]
                        },
                        formats: [
                            'bold', 'italic', 'underline', 'strike', 'blockquote', 'code-block',
                            'list', 'bullet', 'script', 'indent', 'size', 'header',
                            'color', 'background', 'align'
                        ]
                    });

                    // Set initial content
                    if (content) {
                        quill.root.innerHTML = content;
                    }

                    // Store reference to the editor
                    if (!window.quillEditors) {
                        window.quillEditors = [];
                    }
                    window.quillEditors[index] = quill;

                    // Adjust the editor height to accommodate the dropdown button
                    var editorElement = $(containerId).find('.ql-editor');
                    if (editorElement.length) {
                        editorElement.css('min-height', '100px');
                    }
                }

                // Function to show description suggestions - FIXED VERSION WITH SEARCH
                function showDescriptionSuggestions(rowIndex) {
                    // Remove any existing dropdown first
                    $('#description-dropdown').remove();

                    // Create dropdown with search input
                    var dropdown = $('<div id="description-dropdown" class="description-dropdown"></div>');
                    var searchInput = $('<input type="text" id="description-search" class="description-search-input" placeholder="Search descriptions..." />');
                    var suggestionsList = $('<div class="description-suggestions-list"></div>');

                    dropdown.append(searchInput);
                    dropdown.append(suggestionsList);

                    // Append to modal body instead of body to maintain proper z-index context
                    $('#editItemsModal .modal-body').append(dropdown);

                    // Position dropdown near the description editor
                    var editorContainer = $(`.description-container [data-row="${rowIndex}"]`).closest('.description-container');
                    var modalBody = $('#editItemsModal .modal-body');

                    // Get offsets
                    var editorOffset = editorContainer.offset();
                    var modalBodyOffset = modalBody.offset();
                    var modalBodyScrollTop = modalBody.scrollTop();

                    // Calculate position relative to the modal body
                    var topPosition = (editorOffset.top - modalBodyOffset.top) + editorContainer.outerHeight() + modalBodyScrollTop + 5;
                    var leftPosition = editorOffset.left - modalBodyOffset.left;

                    dropdown.css({
                        position: 'absolute',
                        top: topPosition + 'px',
                        left: leftPosition + 'px',
                        width: editorContainer.outerWidth() + 'px',
                        'z-index': 1070
                    });

                    // Get all descriptions
                    var allDescriptions = [];
                    $('#description-list option').each(function () {
                        var descValue = $(this).val();
                        if (descValue) {
                            allDescriptions.push(descValue);
                        }
                    });

                    // Function to filter and display suggestions
                    function filterSuggestions(searchTerm) {
                        var filteredDescriptions = allDescriptions;

                        if (searchTerm) {
                            searchTerm = searchTerm.toLowerCase();
                            filteredDescriptions = allDescriptions.filter(function (desc) {
                                return desc.toLowerCase().indexOf(searchTerm) !== -1;
                            });
                        }

                        var suggestionsHtml = '';
                        if (filteredDescriptions.length > 0) {
                            filteredDescriptions.forEach(function (desc) {
                                suggestionsHtml += `<div class="description-suggestion" data-value="${escapeHtml(desc)}">${escapeHtml(desc)}</div>`;
                            });
                        } else {
                            suggestionsHtml = '<div class="description-suggestion" style="cursor: default; color: #999;">No results found</div>';
                        }

                        suggestionsList.html(suggestionsHtml);
                    }

                    // Initial display of all descriptions
                    filterSuggestions('');

                    // Show dropdown
                    dropdown.show();

                    // Focus on search input
                    setTimeout(function () {
                        searchInput.focus();
                    }, 100);

                    // Handle search input
                    searchInput.on('input', function () {
                        var searchTerm = $(this).val();
                        filterSuggestions(searchTerm);
                    });

                    // Handle Enter key on search input
                    searchInput.on('keydown', function (e) {
                        if (e.keyCode === 13) { // Enter key
                            e.preventDefault();
                            var firstSuggestion = suggestionsList.find('.description-suggestion:first');
                            if (firstSuggestion.length && firstSuggestion.data('value')) {
                                firstSuggestion.click();
                            }
                        } else if (e.keyCode === 27) { // Escape key
                            dropdown.remove();
                        }
                    });

                    // Handle suggestion click
                    suggestionsList.on('click', '.description-suggestion', function () {
                        var selectedValue = $(this).data('value');
                        if (selectedValue && window.quillEditors && window.quillEditors[rowIndex]) {
                            // Replace the entire content with the selected description
                            window.quillEditors[rowIndex].root.innerHTML = selectedValue;
                        }
                        dropdown.remove();
                    });

                    // Hide dropdown when clicking outside
                    setTimeout(function () {
                        $(document).one('click', function (e) {
                            if (!$(e.target).closest('.description-container, #description-dropdown, .description-dropdown-btn').length) {
                                dropdown.remove();
                            }
                        });
                    }, 100);
                }

                // Helper function to escape HTML
                function escapeHtml(text) {
                    var map = {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    };
                    return text.replace(/[&<>"']/g, function (m) { return map[m]; });
                }

                // Event handler for description dropdown buttons
                $(document).on('click', '.description-dropdown-btn', function (e) {
                    e.preventDefault();
                    e.stopPropagation();

                    var rowIndex = $(this).data('row');
                    showDescriptionSuggestions(rowIndex);
                });

                // Function to get data from all form fields including Quill editors with validation
                function collectFormData() {
                    var formData = [];
                    var validationErrors = [];
                    var hasErrors = false;

                    // Clear any previous error styling
                    $('.navigable-input, .quill-editor-container .ql-editor').removeClass('validation-error');

                    $('#edit-items-tbody tr').each(function (rowIndex) {
                        var row = $(this);
                        var isNewRow = row.data('is-new') === 'true' || row.data('is-new') === true;
                        var rowErrors = [];

                        var itemData = {
                            id: row.find('td:last').text(),
                            is_new: isNewRow
                        };

                        // Collect data from regular input fields
                        row.find('.editable-field').each(function () {
                            var field = $(this);
                            var fieldName = field.data('field');

                            if (fieldName !== 'description') {
                                itemData[fieldName] = field.val();
                            }
                        });

                        // Get SO number and item_no from table cells
                        itemData['so_number'] = row.find('td:nth-child(1)').text();
                        itemData['item_no'] = row.find('td:nth-child(2)').text();
                        itemData['qty'] = row.find('td:nth-child(3)').text();

                        // Get description from Quill editor
                        if (window.quillEditors && window.quillEditors[rowIndex]) {
                            itemData['description'] = window.quillEditors[rowIndex].root.innerHTML;
                        } else {
                            itemData['description'] = '';
                        }

                        // Validation - Check required fields
                        var itemNoDisplay = itemData['item_no'];

                        // Validate item_qty (Quotation Qty)
                        if (!itemData['item_qty'] || itemData['item_qty'].trim() === '') {
                            rowErrors.push('Quotation Qty');
                            row.find('input[data-field="item_qty"]').addClass('validation-error');
                            hasErrors = true;
                        }

                        // Validate unit_of_pcs
                        if (!itemData['unit_of_pcs'] || itemData['unit_of_pcs'].trim() === '') {
                            rowErrors.push('Unit of Pcs');
                            row.find('input[data-field="unit_of_pcs"]').addClass('validation-error');
                            hasErrors = true;
                        }

                        // Validate panel_name
                        if (!itemData['panel_name'] || itemData['panel_name'].trim() === '') {
                            rowErrors.push('Panel Name');
                            row.find('input[data-field="panel_name"]').addClass('validation-error');
                            hasErrors = true;
                        }

                        // Validate panel_name_desc
                        if (!itemData['panel_name_desc'] || itemData['panel_name_desc'].trim() === '') {
                            rowErrors.push('Panel Name Description');
                            row.find('input[data-field="panel_name_desc"]').addClass('validation-error');
                            hasErrors = true;
                        }

                        // Validate type
                        if (!itemData['type'] || itemData['type'].trim() === '') {
                            rowErrors.push('Type');
                            row.find('input[data-field="type"]').addClass('validation-error');
                            hasErrors = true;
                        }

                        // Validate description
                        var descText = itemData['description'].replace(/<[^>]*>/g, '').trim();
                        if (!descText || descText === '') {
                            rowErrors.push('Description');
                            if (window.quillEditors && window.quillEditors[rowIndex]) {
                                $(window.quillEditors[rowIndex].root).addClass('validation-error');
                            }
                            hasErrors = true;
                        }

                        if (rowErrors.length > 0) {
                            validationErrors.push('Item #' + itemNoDisplay + ': ' + rowErrors.join(', '));
                        }

                        formData.push(itemData);
                    });

                    return {
                        data: formData,
                        hasErrors: hasErrors,
                        errors: validationErrors
                    };
                }

                // Save changes button handler with validation
                $('#save-changes-btn').click(function () {
                    var result = collectFormData();

                    if (result.hasErrors) {
                        var errorMessage = 'Please complete the following required fields:\n\n';
                        errorMessage += result.errors.join('\n');
                        alert(errorMessage);
                        return;
                    }

                    $.ajax({
                        url: '',
                        type: 'POST',
                        data: {
                            action: 'update_selected_items',
                            updated_items: JSON.stringify(result.data)
                        },
                        dataType: 'json',
                        success: function (response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: response.message
                                });
                                $('#editItemsModal').modal('hide');
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message
                                });
                            }
                        },
                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to update items.'
                            });
                        }
                    });
                });
                // end of edit boc_items function

                $('#so_number').change(function () {
                    const soNumber = $(this).val();
                    $('#selected_so_number').val(soNumber);

                    if (soNumber) {
                        $.ajax({
                            url: '',
                            type: 'POST',
                            data: {
                                so_number: soNumber,
                                get_details: true,
                                get_recent_items: true
                            },
                            dataType: 'json',
                            success: function (response) {
                                // Existing code for project and customer details
                                if (response.so_number) {
                                    $('#prject_name').val(response.so_number.prject_name);
                                    $('#cust_name').val(response.so_number.cust_name);
                                }

                                // Sales Order Table
                                var salesOrderTbody = $('#sales-order-table tbody');
                                salesOrderTbody.empty();
                                if (response.items && response.items.length > 0) {
                                    $.each(response.items, function (index, item) {
                                        salesOrderTbody.append('<tr>' +
                                            '<td style="text-align: center;">' + item.so_number + '</td>' +
                                            '<td style="text-align: center;">' + item.item_number + '</td>' +
                                            '<td style="text-align: center;">' + item.qty + '</td>' +
                                            '</tr>');
                                    });
                                } else {
                                    salesOrderTbody.append('<tr><td colspan="3" style="text-align: center;">No items found</td></tr>');
                                }

                                // Recent Items Table (Tab2)
                                var recentItemsTbody = $('#tab2 tbody');
                                recentItemsTbody.empty();
                                if (response.recent_items && response.recent_items.length > 0) {
                                    $.each(response.recent_items, function (index, item) {
                                        recentItemsTbody.append('<tr>' +
                                            '<td style="text-align: center;">' + item.so_number + '</td>' +
                                            '<td style="text-align: center;">' + item.item_no + '</td>' +
                                            '<td style="text-align: center;">' + item.qty + '</td>' +
                                            '</tr>');
                                    });
                                } else {
                                    recentItemsTbody.append('<tr><td colspan="3" style="text-align: center;">No recent items found</td></tr>');
                                }

                                // Populate Selected Items Table
                                var selectedItemsTbody = $('.itemtbody-list');
                                selectedItemsTbody.empty();
                                $.ajax({
                                    url: '',
                                    type: 'POST',
                                    data: {
                                        action: 'get_selected_items',
                                        so_number: soNumber
                                    },
                                    dataType: 'json',
                                    success: function (selectedItems) {
                                        if (selectedItems.length > 0) {
                                            selectedItems.sort(function (a, b) {
                                                return a.item_no - b.item_no;
                                            });

                                            // Track duplicate components
                                            var duplicatesMap = {};
                                            var duplicateItemNos = [];

                                            // Identify duplicates
                                            $.each(selectedItems, function (index, item) {
                                                // Create unique key for comparison
                                                var key = [
                                                    item.so_number,
                                                    item.item_no,
                                                    item.qty,
                                                    item.unit_of_pcs,
                                                    item.section_name,
                                                    item.type,
                                                    item.model,
                                                    item.description,
                                                    item.brand
                                                ].join('|');

                                                if (!duplicatesMap[key]) {
                                                    duplicatesMap[key] = [];
                                                }
                                                duplicatesMap[key].push(item);
                                            });

                                            // Collect duplicate item numbers
                                            for (var key in duplicatesMap) {
                                                if (duplicatesMap[key].length > 1) {
                                                    var itemNo = duplicatesMap[key][0].item_no;
                                                    if (duplicateItemNos.indexOf(itemNo) === -1) {
                                                        duplicateItemNos.push(itemNo);
                                                    }
                                                }
                                            }

                                            // Build table rows
                                            $.each(selectedItems, function (index, item) {
                                                // Check if current item is a duplicate
                                                var currentKey = [
                                                    item.so_number,
                                                    item.item_no,
                                                    item.qty,
                                                    item.unit_of_pcs,
                                                    item.section_name,
                                                    item.type,
                                                    item.model,
                                                    item.description,
                                                    item.brand
                                                ].join('|');

                                                var isDuplicate = duplicatesMap[currentKey].length > 1;

                                                // Create row with highlighting
                                                var row = $('<tr>');
                                                if (isDuplicate) {
                                                    row.css('background-color', '#ffcccc'); // Light red background
                                                }

                                                row.append(
                                                    '<td style="text-align: center;">' + item.so_number + '</td>' +
                                                    '<td style="text-align: center;">' + item.item_no + '</td>' +
                                                    '<td style="text-align: center;">' + item.qty + '</td>' +
                                                    '<td style="text-align: center;">' + item.item_qty + '</td>' +
                                                    '<td style="text-align: center;">' + item.unit_of_pcs + '</td>' +
                                                    '<td style="text-align: center;">' + item.panel_name + '</td>' +
                                                    '<td style="text-align: center;">' + item.panel_name_desc + '</td>' +
                                                    '<td style="text-align: center;">' + (item.section_name || 'N/A') + '</td>' +
                                                    '<td style="text-align: center;">' + item.type + '</td>' +
                                                    '<td style="text-align: center;">' + item.model + '</td>' +
                                                    '<td style="text-align: center;">' + item.description + '</td>' +
                                                    '<td style="text-align: center;">' + item.brand + '</td>' +
                                                    '<td style="text-align: center;">' + item.remarks + '</td>'
                                                );

                                                selectedItemsTbody.append(row);
                                            });

                                            // Show duplicate warning
                                            if (duplicateItemNos.length > 0) {
                                                selectedItemsTbody.prepend(
                                                    '<tr><td colspan="13" style="text-align: center; color: red; font-size: 1rem;">' +
                                                    'Duplicate components found. Verify Item No: <b>' + duplicateItemNos.join(', ') + '</b>' +
                                                    '</td></tr>'
                                                );
                                            }
                                        } else {
                                            selectedItemsTbody.append('<tr><td colspan="13" style="text-align: center;"><b>No items found</b></td></tr>');
                                        }

                                        // Fetch archived files
                                        if (soNumber) {
                                            fetchArchivedFiles(soNumber);
                                        } else {
                                            $('#archived-files-tbody').empty();
                                        }
                                    }
                                });

                                // Fetch archived files
                                fetchArchivedFiles(soNumber);

                                // Existing comparison logic
                                compareItemsWithSalesOrder(response.items, response.recent_items);
                            },
                            error: function () {
                                alert('Error fetching data');
                            }
                        });
                    } else {
                        // Clear all fields and tables when no SO Number is selected
                        $('#prject_name').val('');
                        $('#cust_name').val('');
                        $('#sales-order-table tbody').empty().append('<tr><td colspan="3" style="text-align: center;">No items found</td></tr>');
                        $('#tab2 tbody').empty().append('<tr><td colspan="3" style="text-align: center;">No recent items found</td></tr>');
                        $('.itemtbody-list').empty().append('<tr><td colspan="13" style="text-align: center;">No selected items found</td></tr>');
                    }
                });


                // Handle file upload and form submission
                $('.upload-form').on('submit', function (e) {
                    e.preventDefault(); // Prevent default form submission

                    var formData = new FormData(this);

                    $.ajax({
                        url: '', // Current page
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        dataType: 'json',
                        success: function (response) {
                            if (response.success) {
                                // Success scenario
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Upload Successful',
                                    text: response.message
                                }).then(() => {
                                    // Trigger change event on SO Number dropdown to refresh tables
                                    var soNumber = $('#selected_so_number').val();
                                    $('#so_number').val(soNumber).trigger('change');
                                });
                            } else if (response.duplicate) {
                                // Duplicate file scenario
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Duplicate File',
                                    text: response.message,
                                    showCancelButton: true,
                                    confirmButtonText: 'Yes, Archive Existing File',
                                    cancelButtonText: 'No, Cancel'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        // Trigger archive process
                                        $.ajax({
                                            url: '', // Same page
                                            type: 'POST',
                                            data: {
                                                action: 'confirm_archive',
                                                file_name: response.existing_file_name,
                                                so_number: $('#selected_so_number').val()
                                            },
                                            dataType: 'json',
                                            success: function (archiveResponse) {
                                                if (archiveResponse.success) {
                                                    // Resubmit the file upload
                                                    $('.upload-form').submit();
                                                } else {
                                                    Swal.fire({
                                                        icon: 'error',
                                                        title: 'Archive Failed',
                                                        text: archiveResponse.message || 'Unable to archive existing file.'
                                                    });
                                                }
                                            },
                                            error: function () {
                                                Swal.fire({
                                                    icon: 'error',
                                                    title: 'Error',
                                                    text: 'An unexpected error occurred during archiving.'
                                                });
                                            }
                                        });
                                    }
                                });
                            } else {
                                // Error scenario
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Upload Failed',
                                    text: response.message
                                });
                            }
                        },
                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An unexpected error occurred during upload.'
                            });
                        }
                    });
                });

            });

            // for tabs
            $(document).ready(function () {
                // Initially hide all tabs except the first
                $('.table-responsive-list').hide();
                $('#tab1').show(); // Show the first tab by default

                $('.nav-tabs a').click(function (e) {
                    e.preventDefault();
                    var target = $(this).attr('href'); // Get the target tab

                    // Hide all tab content and remove active class from all tabs
                    $('.table-responsive-list').hide();
                    $('.nav-tabs li').removeClass('active');

                    // Show the target tab and add active class to the clicked tab
                    $(target).show();
                    $(this).parent().addClass('active');
                });
            });


            // function sortItemsNumerically(items) {
            //     return items.sort((a, b) => {
            //         // Extract numeric part from the item number
            //         const extractNumericPart = (itemNo) => {
            //             // Remove any non-numeric characters and convert to number
            //             const numericPart = itemNo.replace(/\D/g, '');
            //             return parseInt(numericPart, 10);
            //         };

            //         const numA = extractNumericPart(a.item_no || a.item_number);
            //         const numB = extractNumericPart(b.item_no || b.item_number);

            //         return numA - numB;
            //     });
            // }


            // Compare Sales Order and Recent Items
            $(document).ready(function () {
                // Variable to track if comparison is possible
                let isComparisonPossible = false;
                let matchedItems = [];

                // Helper function to sort items numerically by itemNo
                function sortItemsNumerically(items) {
                    return items.sort((a, b) => {
                        // Extract numbers from itemNo strings
                        const numA = parseInt(a.itemNo.replace(/\D/g, '')) || 0;
                        const numB = parseInt(b.itemNo.replace(/\D/g, '')) || 0;
                        return numA - numB;
                    });
                }

                $('#so_number').change(function () {
                    var so_number = $(this).val();

                    isComparisonPossible = false;
                    matchedItems = [];
                    $('.proceed-btn').prop('disabled', true);

                    if (so_number) {
                        $.ajax({
                            url: '',
                            type: 'POST',
                            data: {
                                so_number: so_number,
                                get_details: true,
                                get_recent_items: true
                            },
                            dataType: 'json',
                            success: function (response) {
                                var salesOrderTbody = $('#sales-order-table tbody');
                                var recentItemsTbody = $('#tab2 tbody');
                                var errorListTbody = $('.error-list');

                                errorListTbody.empty();
                                salesOrderTbody.empty();

                                if (!response.recent_items || response.recent_items.length === 0) {
                                    Swal.fire({
                                        icon: 'info',
                                        title: 'No Items Found!',
                                        text: 'No data have been extracted to the selected SO Number. Kindly extract the data first to proceed.',
                                        position: 'center'
                                    });
                                    return;
                                }

                                if (response.items && response.items.length > 0) {
                                    // Sort Sales Order data numerically by Item Number
                                    response.items.sort((a, b) => {
                                        const numA = parseInt(a.item_number.replace(/\D/g, '')) || 0;
                                        const numB = parseInt(b.item_number.replace(/\D/g, '')) || 0;
                                        return numA - numB;
                                    });

                                    // Create a map of sales order items for easier lookup
                                    const salesItemsMap = new Map();
                                    response.items.forEach(item => {
                                        salesItemsMap.set(item.item_number, item);
                                    });

                                    // Populate Sales Order table
                                    response.items.forEach(item => {
                                        salesOrderTbody.append(`
                                        <tr>
                                            <td style="text-align: center;">${item.so_number}</td>
                                            <td style="text-align: center;">${item.item_number}</td>
                                            <td style="text-align: center;">${item.qty}</td>
                                        </tr>
                                    `);
                                    });

                                    var nonMatchingItems = [];
                                    var matchingItems = [];
                                    var allItemsMatch = true;

                                    // Compare each Recent Item with Sales Order Items
                                    response.recent_items.forEach(recentItem => {
                                        const salesItem = salesItemsMap.get(recentItem.item_no);

                                        if (!salesItem) {
                                            // Item exists in recent items but not in sales order
                                            nonMatchingItems.push({
                                                itemNo: recentItem.item_no,
                                                qty: recentItem.qty,
                                                type: 'Extra Item - Not in Sales Order Items',
                                                soNumber: so_number
                                            });
                                            allItemsMatch = false;
                                        } else {
                                            // Item exists in both - check quantity
                                            if (recentItem.qty !== salesItem.qty) {
                                                nonMatchingItems.push({
                                                    itemNo: recentItem.item_no,
                                                    qty: recentItem.qty,
                                                    type: 'Quantity Mismatch',
                                                    soNumber: so_number
                                                });
                                                allItemsMatch = false;
                                            } else {
                                                matchingItems.push({
                                                    itemNo: recentItem.item_no,
                                                    qty: recentItem.qty,
                                                    soNumber: so_number
                                                });
                                            }
                                        }
                                    });

                                    // Check for items in sales order that aren't in recent items
                                    response.items.forEach(salesItem => {
                                        const recentItem = response.recent_items.find(item => item.item_no === salesItem.item_number);
                                        if (!recentItem) {
                                            nonMatchingItems.push({
                                                itemNo: salesItem.item_number,
                                                qty: salesItem.qty,
                                                type: 'Missing Item - Not in Recent Items',
                                                soNumber: so_number
                                            });
                                            allItemsMatch = false;
                                        }
                                    });

                                    // Sort both arrays numerically by itemNo
                                    nonMatchingItems = sortItemsNumerically(nonMatchingItems);
                                    matchingItems = sortItemsNumerically(matchingItems);

                                    // Populate Error List
                                    errorListTbody.empty();

                                    // Function to append items to error list
                                    function appendToErrorList(items, defaultClass) {
                                        items.forEach(item => {
                                            $.ajax({
                                                url: '',
                                                type: 'POST',
                                                data: {
                                                    action: 'check_item_processed',
                                                    so_number: item.soNumber,
                                                    item_no: item.itemNo,
                                                    qty: item.qty
                                                },
                                                dataType: 'json',
                                                success: function (checkResponse) {
                                                    var rowClass = checkResponse.processed ? 'text-muted' : defaultClass;
                                                    var checkboxDisabled = checkResponse.processed ? 'disabled' : '';
                                                    var textStyle = checkResponse.processed ? 'style="text-decoration: line-through;"' : '';

                                                    errorListTbody.append(`
                                                    <tr class="${rowClass}">
                                                        <td style="text-align: center;">
                                                            <input type="checkbox" class="item-checkbox"
                                                                data-so-number="${item.soNumber}"
                                                                data-item-no="${item.itemNo}"
                                                                data-qty="${item.qty}"
                                                                ${checkboxDisabled}>
                                                        </td>
                                                        <td style="text-align: center;" ${textStyle}>${item.soNumber}</td>
                                                        <td style="text-align: center;" ${textStyle}>${item.itemNo}</td>
                                                        <td style="text-align: center;" ${textStyle}>${item.qty}</td>
                                                        <td style="text-align: center;" ${textStyle}>${item.type || 'Matched'}</td>
                                                    </tr>
                                                `);
                                                }
                                            });
                                        });
                                    }

                                    // Add Non-Matching Items first (in red)
                                    appendToErrorList(nonMatchingItems, 'text-danger');

                                    // Then add Matching Items (in green)
                                    appendToErrorList(matchingItems, 'text-success');

                                    // Handle matching/non-matching scenarios
                                    if (allItemsMatch) {
                                        Swal.fire({
                                            title: 'Perfect Match!',
                                            text: 'All items have been successfully matched!',
                                            icon: 'success'
                                        });
                                        isComparisonPossible = true;
                                        matchedItems = matchingItems;
                                        $('.proceed-btn').prop('disabled', false);
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Mismatched Items!',
                                            text: 'Some items do not match the existing data.',
                                            footer: '<b style="color: red;">Please review the Error | Match Items table</b>'
                                        });
                                        isComparisonPossible = false;
                                        matchedItems = [];
                                        $('.proceed-btn').prop('disabled', true);
                                    }
                                }
                            },
                            error: function () {
                                alert('Error fetching data');
                            }
                        });
                    }
                });








                // Handle item checkbox click
                // Sorting function for Error | Match Items table
                function sortErrorMatchItemsTable(order) {
                    const tbody = $('.error-list');
                    const rows = tbody.find('tr').get();

                    rows.sort(function (a, b) {
                        // Check if the rows are already processed
                        const aProcessed = $(a).hasClass('text-muted');
                        const bProcessed = $(b).hasClass('text-muted');

                        // Sorting logic based on order
                        if (order === 'asc') {
                            // Unprocessed items first
                            return aProcessed - bProcessed;
                        } else {
                            // Processed items first
                            return bProcessed - aProcessed;
                        }
                    });

                    // Reattach sorted rows to tbody
                    tbody.empty().append(rows);
                }

                // Toggle sorting icons
                function toggleSortIcons(order) {
                    const ascIcon = $('.asc-icon');
                    const descIcon = $('.desc-icon');

                    if (order === 'asc') {
                        ascIcon.addClass('d-none');
                        descIcon.removeClass('d-none');
                    } else {
                        ascIcon.removeClass('d-none');
                        descIcon.addClass('d-none');
                    }
                }

                // Event listeners for sorting
                $(document).ready(function () {
                    $('.asc-icon').click(function () {
                        sortErrorMatchItemsTable('asc');
                        toggleSortIcons('asc');
                    });

                    $('.desc-icon').click(function () {
                        sortErrorMatchItemsTable('desc');
                        toggleSortIcons('desc');
                    });
                });

                // Proceed button click handler
                $('.proceed-btn').click(function () {
                    // Collect checked items
                    var checkedItems = [];
                    $('.item-checkbox:checked').each(function () {
                        checkedItems.push({
                            soNumber: $(this).data('so-number'),
                            itemNo: $(this).data('item-no'),
                            qty: $(this).data('qty')
                        });
                    });

                    if (checkedItems.length === 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'No Items Selected',
                            text: 'Please select partial items or all items to proceed.'
                        });
                        return;
                    }

                    // First, get the excluded types and brands to show a preview
                    $.ajax({
                        url: '',
                        type: 'POST',
                        data: {
                            action: 'get_exclusions'
                        },
                        dataType: 'json',
                        success: function (exclusionResponse) {
                            // Now, get the types and brands of selected items
                            $.ajax({
                                url: '',
                                type: 'POST',
                                data: {
                                    action: 'get_items_details',
                                    matched_items: JSON.stringify(checkedItems)
                                },
                                dataType: 'json',
                                success: function (itemsResponse) {
                                    // Categorize items as BOC or BOM based on exclusions
                                    var bocItems = [];
                                    var bomItems = [];

                                    itemsResponse.items.forEach(item => {
                                        var isExcluded = false;

                                        // Check if type is excluded (and type is not empty)
                                        if (item.type && exclusionResponse.excludedTypes.includes(item.type)) {
                                            isExcluded = true;
                                        }

                                        // edited by jowee 6282025
                                        // Check if brand is excluded (and brand is not empty)
                                        // if (item.brand && exclusionResponse.excludedBrands.includes(item.brand)) {
                                        //     isExcluded = true;
                                        // }

                                        // If either type or brand is excluded (or the item has an empty value for one)
                                        // if (isExcluded || item.type === "" || item.brand === "") {
                                        if (isExcluded || item.type === "") {
                                            bomItems.push(item);  // Categorize as BOM item
                                        } else {
                                            bocItems.push(item);  // Categorize as BOC item
                                        }
                                    });

                                    // Show confirmation with categorized items
                                    var htmlContent = '<div class="text-start">';

                                    if (bocItems.length > 0) {
                                        htmlContent += '<h5>BOC Items (' + bocItems.length + ')</h5>';
                                        htmlContent += '<ul>';
                                        bocItems.forEach(item => {
                                            htmlContent += '<li>Item ' + item.item_no + ' - ' + item.type + ' - ' + item.brand + '</li>';
                                        });
                                        htmlContent += '</ul>';
                                    }

                                    if (bomItems.length > 0) {
                                        htmlContent += '<h5>BOM Items (' + bomItems.length + ')</h5>';
                                        htmlContent += '<ul>';
                                        bomItems.forEach(item => {
                                            htmlContent += '<li>Item ' + item.item_no + ' - ' + item.type + ' - ' + item.brand + '</li>';
                                        });
                                        htmlContent += '</ul>';
                                    }

                                    htmlContent += '</div>';

                                    Swal.fire({
                                        title: 'Confirm Proceeding',
                                        html: 'The selected items will be processed as follows:<br>' + htmlContent,
                                        icon: 'info',
                                        showCancelButton: true,
                                        confirmButtonColor: '#3085d6',
                                        cancelButtonColor: '#d33',
                                        confirmButtonText: 'Yes, Process',
                                        cancelButtonText: 'Cancel',
                                        width: '600px'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            // Proceed with the actual processing
                                            $.ajax({
                                                url: '',
                                                type: 'POST',
                                                data: {
                                                    action: 'process_boc_items',
                                                    matched_items: JSON.stringify(checkedItems)
                                                },
                                                dataType: 'json',
                                                success: function (response) {
                                                    if (response.success) {
                                                        var successMessage = 'Items processed successfully.<br>' +
                                                            'BOC Items: ' + response.processed_boc_count + '<br>' +
                                                            'BOM Items: ' + response.processed_bom_count;

                                                        Swal.fire({
                                                            icon: 'success',
                                                            title: 'Processing Successful',
                                                            html: successMessage
                                                        }).then(() => {
                                                            // Refresh
                                                            // location.reload();
                                                                                $.ajax({
                        url: '',
                        type: 'POST',
                        data: {
                            action: 'get_exclusions'
                        },
                        dataType: 'json',
                        success: function (exclusionResponse) {
                            // Now, get the types and brands of selected items
                            $.ajax({
                                url: '',
                                type: 'POST',
                                data: {
                                    action: 'get_items_details',
                                    matched_items: JSON.stringify(checkedItems)
                                },
                                dataType: 'json',
                                success: function (itemsResponse) {
                                    // Categorize items as BOC or BOM based on exclusions
                                    var bocItems = [];
                                    var bomItems = [];

                                    itemsResponse.items.forEach(item => {
                                        var isExcluded = false;

                                        // Check if type is excluded (and type is not empty)
                                        if (item.type && exclusionResponse.excludedTypes.includes(item.type)) {
                                            isExcluded = true;
                                        }

                                        // edited by jowee 6282025
                                        // Check if brand is excluded (and brand is not empty)
                                        // if (item.brand && exclusionResponse.excludedBrands.includes(item.brand)) {
                                        //     isExcluded = true;
                                        // }

                                        // If either type or brand is excluded (or the item has an empty value for one)
                                        // if (isExcluded || item.type === "" || item.brand === "") {
                                        if (isExcluded || item.type === "") {
                                            bomItems.push(item);  // Categorize as BOM item
                                        } else {
                                            bocItems.push(item);  // Categorize as BOC item
                                        }
                                    });

                                    // Show confirmation with categorized items
                                    var htmlContent = '<div class="text-start">';

                                    if (bocItems.length > 0) {
                                        htmlContent += '<h5>BOC Items (' + bocItems.length + ')</h5>';
                                        htmlContent += '<ul>';
                                        bocItems.forEach(item => {
                                            htmlContent += '<li>Item ' + item.item_no + ' - ' + item.type + ' - ' + item.brand + '</li>';
                                        });
                                        htmlContent += '</ul>';
                                    }

                                    if (bomItems.length > 0) {
                                        htmlContent += '<h5>BOM Items (' + bomItems.length + ')</h5>';
                                        htmlContent += '<ul>';
                                        bomItems.forEach(item => {
                                            htmlContent += '<li>Item ' + item.item_no + ' - ' + item.type + ' - ' + item.brand + '</li>';
                                        });
                                        htmlContent += '</ul>';
                                    }

                                    htmlContent += '</div>';

                                    Swal.fire({
                                        title: 'Confirm Proceeding',
                                        html: 'The selected items will be processed as follows:<br>' + htmlContent,
                                        icon: 'info',
                                        showCancelButton: true,
                                        confirmButtonColor: '#3085d6',
                                        cancelButtonColor: '#d33',
                                        confirmButtonText: 'Yes, Process',
                                        cancelButtonText: 'Cancel',
                                        width: '600px'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            // Proceed with the actual processing
                                            $.ajax({
                                                url: '',
                                                type: 'POST',
                                                data: {
                                                    action: 'process_boc_items',
                                                    matched_items: JSON.stringify(checkedItems)
                                                },
                                                dataType: 'json',
                                                success: function (response) {
                                                    if (response.success) {
                                                        var successMessage = 'Items processed successfully.<br>' +
                                                            'BOC Items: ' + response.processed_boc_count + '<br>' +
                                                            'BOM Items: ' + response.processed_bom_count;

                                                        Swal.fire({
                                                            icon: 'success',
                                                            title: 'Processing Successful',
                                                            html: successMessage
                                                        }).then(() => {
                                                            $.ajax({
                                                                type: "POST",
                                                                url: '',
                                                                data: {
                                                                    action: 'update_bom_body',
                                                                    so_number: $("#so_number").val()
                                                                },
                                                                dataType: "json",
                                                                success: function (response) {
                                                                    if (response.success) {
                                                                        location.reload();
                                                                    }
                                                                }
                                                            });
                                                            
                                                        });
                                                    } else {
                                                        Swal.fire({
                                                            icon: 'error',
                                                            title: 'Processing Failed',
                                                            text: response.message
                                                        });
                                                    }
                                                },
                                                error: function () {
                                                    Swal.fire({
                                                        icon: 'error',
                                                        title: 'Error',
                                                        text: 'An unexpected error occurred.'
                                                    });
                                                }
                                            });
                                        }
                                    });
                                },
                                error: function () {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Failed to retrieve item details.'
                                    });
                                }
                            });
                        },
                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to retrieve exclusion lists.'
                            });
                        }
                    });


here is my php code:
if (isset($_POST['action']) && $_POST['action'] === 'process_boc_items') {
    try {
        // Decode the matched items
        $matchedItems = json_decode($_POST['matched_items'], true);

        // Validate input
        if (empty($matchedItems)) {
            throw new Exception("No items to process");
        }

        $soNumber = $matchedItems[0]['soNumber'];

        // Prepare to collect all items to process
        $itemsToProcess = [];

        // Loop through matched items
        foreach ($matchedItems as $matchedItem) {
            // Fetch ALL matching items from boc_items based on SO number, item_no, and qty
            $stmt = $pdo->prepare("SELECT 
                b.so_number,
                b.item_no,
                b.qty, 
                b.unit_of_pcs, 
                b.panel_name, 
                b.panel_name_desc, 
                s.section_name as section,
                (SELECT id FROM item_category WHERE category = s.section_name) AS category_id,
                b.type, 
                b.model, 
                b.description, 
                b.brand, 
                b.item_qty, 
                b.remarks,
                b.file_name,
                b.file_location
            FROM boc_items b
            LEFT JOIN boc_sections s ON b.section_id = s.id
            WHERE 
                b.so_number = :so_number 
                AND b.item_no = :item_no 
                AND b.qty = :qty");
            
            $stmt->execute([
                ':so_number' => $matchedItem['soNumber'],
                ':item_no' => $matchedItem['itemNo'],
                ':qty' => $matchedItem['qty']
            ]);
            
            // Fetch all matching rows
            $matchingItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Validate that matching items exist
            if (empty($matchingItems)) {
                throw new Exception("No matching items found for SO Number: {$matchedItem['soNumber']}, Item No: {$matchedItem['itemNo']}, Qty: {$matchedItem['qty']}");
            }
            
            // Merge with existing items to process
            $itemsToProcess = array_merge($itemsToProcess, $matchingItems);
        }

        // process and insert brands
        $brandResult = processBrands($pdo, $itemsToProcess);
        if (!$brandResult) {
            throw new Exception("Failed to process brands");
        }

        // process and insert types
        $typeResult = processTypes($pdo, $itemsToProcess);
        if (!$typeResult) {
            throw new Exception("Failed to process types");
        }

        // process and insert models
        $modelResult = processModels($pdo, $itemsToProcess);
        if (!$modelResult) {
            throw new Exception("Failed to process models");
        }

        // process and insert descriptions
        $descriptionResult = processDescriptions($pdo, $itemsToProcess);
        if (!$descriptionResult) {
            throw new Exception("Failed to process descriptions");
        }

        // Split items into BOC and BOM based on exclusion criteria
        $bocItems = [];
        $bomItems = [];

        // Get excluded types and brands from the database
        $excludedTypesStmt = $pdo->prepare("SELECT exclude_type FROM boc_exclude_type");
        $excludedTypesStmt->execute();
        $excludedTypes = $excludedTypesStmt->fetchAll(PDO::FETCH_COLUMN);

        $excludedBrandsStmt = $pdo->prepare("SELECT exclude_brand FROM boc_exclude_brand");
        $excludedBrandsStmt->execute();
        $excludedBrands = $excludedBrandsStmt->fetchAll(PDO::FETCH_COLUMN);

        // Sort items into BOC and BOM categories
        foreach ($itemsToProcess as $item) {
            $isExcluded = false;
            
            // Check if the item's type is in the excluded types list
            if (in_array($item['type'], $excludedTypes)) {
                $isExcluded = true;
            }
            
            // Check if the item's brand is in the excluded brands list
            if (in_array($item['brand'], $excludedBrands)) {
                $isExcluded = true;
            }
            
            // Add to appropriate array based on exclusion
            if ($isExcluded) {
                $bomItems[] = $item;
            } else {
                $bocItems[] = $item;
            }
        }

        // Process BOC items if any
        $bocResult = true;
        if (!empty($bocItems)) {
            $bocResult = processItemsForBOC($pdo, $bocItems, $userId);
        }

        // Process BOM items if any
        $bomResult = true;
        if (!empty($bomItems)) {
            $bomResult = processItemsForBOM($pdo, $bomItems, $userId);
        }

        // JOWEE UPDATE FOR LUGS (10-15-2025)
        $stmt = $pdo->prepare("SELECT project_type FROM so_number WHERE so_number = :so_number");
        $stmt->execute([':so_number' => $soNumber]);
        $so = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt = $pdo->prepare("SELECT item_number, prod_line FROM item WHERE so_number = :so_number");
        $stmt->execute([':so_number' => $soNumber]);
        $prod = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch lugs from boc_items table
        // $stmt = $pdo->prepare("
        //     SELECT DISTINCT 
        //         b.description,
        //         SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1) AS Ampacity,
        //         TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) AS Poles,
        //         b.item_no,
        //         b.qty,
        //         b.type,
        //         b.model,
        //         b.brand,
        //         b.section_id AS boc_section,
        //         (SELECT id FROM item_category WHERE category = (SELECT section_name FROM boc_sections WHERE id = b.section_id)) AS category_id,
        //         b.so_number,
        //         b.item_qty,
        //         a.id AS amp_id,
        //         a.ampacity,
        //         a.wire_size,
        //         a.wire_size_multiplier,
        //         a.ground,
        //         i.prod_line,
        //         CASE 
        //             WHEN a.wire_size >= 125 THEN
        //                 CASE 
        //                     WHEN i.prod_line = 'LVSG' OR i.prod_line LIKE '%LVSG%' THEN 
        //                         COALESCE(NULLIF(a.crimping_lugs_commercial_LVSG, ''), a.crimmping_lugs_commercial)
        //                     WHEN i.prod_line IN ('LP', 'DP', 'ECB', 'METER CENTER') OR i.prod_line LIKE '%LP%' OR i.prod_line LIKE '%DP%' OR i.prod_line LIKE '%ECB%' OR i.prod_line LIKE '%METER CENTER%' THEN 
        //                         a.crimmping_lugs_commercial
        //                     ELSE 
        //                         IF(:projType = 1, a.crimmping_lugs_japanese, a.crimmping_lugs_commercial)
        //                 END
        //             ELSE
        //                 IF(:projType = 1, a.crimmping_lugs_japanese, a.crimmping_lugs_commercial)
        //         END AS crimping_lugs,
        //         a.crimping_lugs_commercial_multiplier,
        //         a.crimping_lugs_japanese_multiplier,
        //         a.mechanical_lugs,
        //         a.mechanical_lugs_multiplier,
        //         CASE 
        //             WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('3', '4') 
        //             THEN m.4p_3p_multiplier
        //             WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('1', '2') 
        //             THEN m.2p_1p_multiplier
        //             ELSE NULL
        //         END AS pole_multiplier,
        //         m.ground_multiplier AS grounds_multiplier
        //     FROM boc_items b
        //     LEFT JOIN bom_ampacity a ON a.id = (
        //         SELECT ba.id
        //         FROM bom_ampacity ba
        //         WHERE ba.ampacity > 0
        //         ORDER BY ABS(ba.ampacity - CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1) AS DECIMAL(10,2)))
        //         LIMIT 1
        //     )
        //     LEFT JOIN item i ON i.item_number = b.item_no
        //     LEFT JOIN bom_lugs_multiplier m ON m.product_line = (
        //         CASE 
        //             WHEN i.prod_line LIKE '%LVSG%' THEN 'LVSG'
        //             WHEN i.prod_line LIKE '%METER CENTER%' THEN 'METER CENTER'
        //             WHEN i.prod_line LIKE '%ECB%' THEN 'ECB'
        //             WHEN i.prod_line LIKE '%DP%' THEN 'DP'
        //             WHEN i.prod_line LIKE '%LP%' THEN 'LP'
        //             ELSE i.prod_line
        //         END
        //     )
        //     WHERE b.so_number = :so_number
        //     AND b.description LIKE '%AT%'
        //     AND b.description LIKE '%P%'
        //     AND b.description REGEXP '^[0-9]'
        // ");

        $stmt = $pdo->prepare("
            SELECT DISTINCT 
                b.description,
                SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1) AS Ampacity,
                TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) AS Poles,
                b.item_no,
                b.qty,
                b.type,
                b.model,
                b.brand,
                b.section_id AS boc_section,
                (SELECT id FROM item_category WHERE category = (SELECT section_name FROM boc_sections WHERE id = b.section_id)) AS category_id,
                b.so_number,
                b.item_qty,
                a.id AS amp_id,
                a.ampacity,
                a.wire_size,
                a.wire_size_multiplier,
                a.ground,
                i.prod_line,
                CASE 
                    WHEN a.wire_size >= 125 THEN
                        CASE 
                            WHEN i.prod_line = 'LVSG' OR i.prod_line LIKE '%LVSG%' THEN 
                                COALESCE(NULLIF(a.crimping_lugs_commercial_LVSG, ''), a.crimmping_lugs_commercial)
                            WHEN i.prod_line IN ('LP', 'DP', 'ECB', 'METER CENTER') OR i.prod_line LIKE '%LP%' OR i.prod_line LIKE '%DP%' OR i.prod_line LIKE '%ECB%' OR i.prod_line LIKE '%METER CENTER%' THEN 
                                COALESCE(NULLIF(a.crimmping_lugs_commercial, ''), a.crimping_lugs_commercial_LVSG)
                            ELSE 
                                IF(:projType = 1, a.crimmping_lugs_japanese, a.crimmping_lugs_commercial)
                        END
                    ELSE
                        IF(:projType = 1, a.crimmping_lugs_japanese, a.crimmping_lugs_commercial)
                END AS crimping_lugs,
                a.crimping_lugs_commercial_multiplier,
                a.crimping_lugs_japanese_multiplier,
                a.mechanical_lugs,
                a.mechanical_lugs_multiplier,
                CASE 
                    WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('3', '4') 
                    THEN m.4p_3p_multiplier
                    WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('1', '2') 
                    THEN m.2p_1p_multiplier
                    ELSE NULL
                END AS pole_multiplier,
                m.ground_multiplier AS grounds_multiplier
            FROM boc_items b
            LEFT JOIN bom_ampacity a ON a.id = (
                SELECT ba.id
                FROM bom_ampacity ba
                WHERE ba.ampacity > 0
                ORDER BY ABS(ba.ampacity - CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1) AS DECIMAL(10,2)))
                LIMIT 1
            )
            LEFT JOIN item i ON i.item_number = b.item_no AND i.so_number = b.so_number
            LEFT JOIN bom_lugs_multiplier m ON m.product_line = (
                CASE 
                    WHEN i.prod_line LIKE '%LVSG%' THEN 'LVSG'
                    WHEN i.prod_line LIKE '%METER CENTER%' THEN 'METER CENTER'
                    WHEN i.prod_line LIKE '%ECB%' THEN 'ECB'
                    WHEN i.prod_line LIKE '%DP%' THEN 'DP'
                    WHEN i.prod_line LIKE '%LP%' THEN 'LP'
                    ELSE i.prod_line
                END
            )
            WHERE b.so_number = :so_number
            AND b.description LIKE '%AT%'
            AND b.description LIKE '%P%'
            AND b.description REGEXP '^[0-9]'
        ");
        $stmt->execute(['so_number' => $soNumber, 'projType' => $so['project_type']]);
        $lugs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // $groundLugs = [];
        // foreach ($lugs as $lug) {
        //     if (!empty($lug['ground'])) {  // Add validation
        //         $groundLugs[] = $lug['ground'];
        //     }
        // }

        $groundLugs = [];
        foreach ($lugs as $lug) {
            $groundLugs[] = $lug;  // Store entire lug array
        }

        foreach ($lugs as $lug) {
            $stmt = $pdo->prepare("
                INSERT INTO item_bom_body (
                    qty,
                    comp_partial_qty,
                    ordering_unit,
                    type,
                    model,
                    brand,
                    category_id,
                    description,
                    bom_symbol,
                    ampacity_id,
                    lugs,
                    lugs_type,
                    w_multiplier,
                    temp_id,
                    pole_multiplier,
                    ground_multiplier,
                    ord_code
                )
                VALUES (
                    :bom_item_qty,
                    :comp_partial_qty,
                    :ordering_unit,
                    :type,
                    :model,
                    :brand,
                    :category_id,
                    :description,
                    :bom_symbol,
                    :amp_id,
                    :crimping_lugs,
                    :lugs_type,
                    :w_multiplier,
                    :header_id,
                    :pole_multiplier,
                    :ground_multiplier,
                    :ord_code
                )
            ");
            
            $stmt->execute([
                'header_id' => $lug['item_no'],
                'bom_item_qty' => $lug['item_qty'],
                'ordering_unit' => "pcs",
                'comp_partial_qty' => $lug['qty'],
                'type' => $lug['type'],
                'w_multiplier' => $lug['wire_size_multiplier'],
                'model' => $lug['model'],
                'brand' => $lug['brand'],
                'category_id' => $lug['category_id'],
                'description' => $lug['description'],
                'bom_symbol' => "CL",
                'amp_id' => $lug['amp_id'],
                'crimping_lugs' => $lug['crimping_lugs'],
                'lugs_type' => "CL",
                'pole_multiplier' => $lug['pole_multiplier'],
                'ground_multiplier' => $lug['grounds_multiplier'],
                'ord_code' => ""
            ]);
        }

        foreach ($prod as $prodline) {
            $stmt = $pdo->prepare("UPDATE item_bom_header
                SET prod_line = :prod_line
                WHERE item_number = :item_number
            ");
            $stmt->execute([
                'prod_line' => $prodline['prod_line'],
                'item_number' => $prodline['item_number']
            ]);
        }

        // if (!empty($groundLugs)) {
        //     // Remove duplicates
        //     $groundLugs = array_unique($groundLugs);
            
        //     // Create placeholders for prepared statement
        //     $placeholders = implode(',', array_fill(0, count($groundLugs), '?'));
            
        //     $stmt = $pdo->prepare("
        //         SELECT DISTINCT 
        //             b.description,
        //             SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1) AS Ampacity,
        //             TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) AS Poles,
        //             b.item_no,
        //             b.qty,
        //             b.type,
        //             b.model,
        //             b.brand,
        //             b.section_id AS boc_section,
        //             (SELECT id FROM item_category WHERE category = (SELECT section_name FROM boc_sections WHERE id = b.section_id)) AS category_id,
        //             b.so_number,
        //             b.item_qty,
        //             a.id AS amp_id,
        //             a.ampacity,
        //             a.wire_size,
        //             a.wire_size_multiplier,
        //             a.crimmping_lugs_commercial,
        //             a.crimping_lugs_commercial_LVSG,
        //             a.crimping_lugs_commercial_multiplier,
        //             a.crimmping_lugs_japanese,
        //             a.crimping_lugs_japanese_multiplier,
        //             a.mechanical_lugs,
        //             a.mechanical_lugs_multiplier,
        //             a.ground,
        //             CASE
        //                 WHEN i.prod_line = 'ECB' THEN a.mechanical_lugs
        //                 ELSE IF(? = 1, a.crimmping_lugs_japanese, a.crimmping_lugs_commercial)
        //             END AS crimping_lugs,
        //             CASE 
        //                 WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('3', '4') 
        //                 THEN m.4p_3p_multiplier
        //                 WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('1', '2') 
        //                 THEN m.2p_1p_multiplier
        //                 ELSE NULL
        //             END AS pole_multiplier,
        //             m.ground_multiplier AS grounds_multiplier
        //         FROM boc_items b
        //         LEFT JOIN bom_ampacity orig_amp ON orig_amp.ampacity = SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, 'AT', 1), '/', -1)
        //         LEFT JOIN bom_ampacity a ON a.id = (
        //             SELECT ba.id
        //             FROM bom_ampacity ba
        //             WHERE ba.wire_size = CASE 
        //                 WHEN orig_amp.ground = 50 THEN 38
        //                 ELSE orig_amp.ground
        //             END
        //             AND orig_amp.ground IN ($placeholders)
        //             ORDER BY ba.id
        //             LIMIT 1
        //         )
        //         LEFT JOIN item i ON i.item_number = b.item_no
        //         LEFT JOIN bom_lugs_multiplier m ON m.product_line = (
        //             CASE 
        //                 WHEN i.prod_line LIKE '%LVSG%' THEN 'LVSG'
        //                 WHEN i.prod_line LIKE '%METER CENTER%' THEN 'METER CENTER'
        //                 WHEN i.prod_line LIKE '%ECB%' THEN 'ECB'
        //                 WHEN i.prod_line LIKE '%DP%' THEN 'DP'
        //                 WHEN i.prod_line LIKE '%LP%' THEN 'LP'
        //                 ELSE i.prod_line
        //             END
        //         )
        //         WHERE b.so_number = ?
        //         AND b.description LIKE '%AT%'
        //         AND b.description LIKE '%P%'
        //         AND b.description REGEXP '^[0-9]'
        //         AND a.wire_size IS NOT NULL
        //     ");
            
        //     // Merge parameters: projType, ground lugs, then so_number
        //     $params = array_merge(
        //         [$so['project_type']], 
        //         $groundLugs,
        //         [$soNumber]
        //     );
            
        //     $stmt->execute($params);
        //     $ground = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // } else {
        //     $ground = [];
        // }

        // // Create a mapping of wire_size to GL counter
        // $wireSizeMap = [];
        // $ground_counter = 1;

        // foreach ($ground as $groundLug) {
        //     $wireSize = $groundLug['wire_size'];
            
        //     // If this wire_size hasn't been seen before, assign it a new counter
        //     if (!isset($wireSizeMap[$wireSize])) {
        //         $wireSizeMap[$wireSize] = $ground_counter++;
        //     }
            
        //     // Use the mapped counter for this wire_size
        //     $glDescription = "GL-" . $wireSizeMap[$wireSize];
            
        //     $stmt = $pdo->prepare("
        //         INSERT INTO item_bom_body (
        //             qty,
        //             comp_partial_qty,
        //             ordering_unit,
        //             type,
        //             model,
        //             brand,
        //             category_id,
        //             description,
        //             bom_symbol,
        //             ampacity_id,
        //             lugs,
        //             lugs_type,
        //             temp_id,
        //             pole_multiplier,
        //             ground_multiplier,
        //             ord_code
        //         )
        //         VALUES (
        //             :boc_item_qty,
        //             :comp_partial_qty,
        //             :ordering_unit,
        //             :type,
        //             :model,
        //             :brand,
        //             :category_id,
        //             :description,
        //             :bom_symbol,
        //             :amp_id,
        //             :crimping_lugs,
        //             :lugs_type,
        //             :header_id,
        //             :pole_multiplier,
        //             :ground_multiplier,
        //             :ord_code
        //         )
        //     ");
            
        //     $stmt->execute([
        //         'header_id' => $groundLug['item_no'],      
        //         'boc_item_qty' => $groundLug['item_qty'],  
        //         'comp_partial_qty' => $groundLug['qty'],   
        //         'ordering_unit' => "pcs",
        //         'type' => $groundLug['type'],              
        //         'model' => $groundLug['model'],            
        //         'brand' => $groundLug['brand'],  
        //         'category_id' => $groundLug['category_id'],          
        //         'description' => $groundLug['description'] . " | Grounds",
        //         'bom_symbol' => strpos($groundLug['crimping_lugs'], 'A-') === 0 ? 'ML' : 'CL',
        //         'amp_id' => $groundLug['amp_id'],          
        //         'crimping_lugs' => $groundLug['crimping_lugs'], 
        //         'lugs_type' => "GL",
        //         'pole_multiplier' => $groundLug['pole_multiplier'],
        //         'ground_multiplier' => $groundLug['grounds_multiplier'],
        //         'ord_code' => ""
        //     ]);
        // }

        // foreach ($groundLugs as $groundLug) {
        //     // Always process all lugs, regardless of whether they have ground value or not
        //     $groundAmpacity = null;
            
        //     if (!empty($groundLug['ground'])) {
        //         $stmt = $pdo->prepare("
        //             SELECT 
        //                 a.id AS amp_id,
        //                 a.ampacity,
        //                 a.wire_size,
        //                 a.wire_size_multiplier,
        //                 a.crimmping_lugs_commercial,
        //                 a.crimping_lugs_commercial_LVSG,
        //                 a.crimping_lugs_commercial_multiplier,
        //                 a.crimmping_lugs_japanese,
        //                 a.crimping_lugs_japanese_multiplier,
        //                 a.mechanical_lugs,
        //                 a.mechanical_lugs_multiplier,
        //                 a.ground
        //             FROM bom_ampacity a
        //             WHERE a.ampacity > 0
        //             ORDER BY 
        //                 CASE 
        //                     WHEN :ground_value = 50 AND a.wire_size = 38 THEN 0
        //                     ELSE ABS(a.wire_size - :ground_value)
        //                 END,
        //                 a.id
        //             LIMIT 1
        //         ");
                
        //         $stmt->execute(['ground_value' => $groundLug['ground']]);
        //         $groundAmpacity = $stmt->fetch(PDO::FETCH_ASSOC);
        //     }
            
        //     // Determine which crimping lug to use based on prod_line and project type
        //     $groundCrimpingLug = '';
        //     $groundAmpId = null;
            
        //     if ($groundAmpacity) {
        //         $groundAmpId = $groundAmpacity['amp_id'];
                
        //         if ($groundAmpacity['wire_size'] >= 125) {
        //             if ($groundLug['prod_line'] == 'LVSG' || strpos($groundLug['prod_line'], 'LVSG') !== false) {
        //                 $groundCrimpingLug = !empty($groundAmpacity['crimping_lugs_commercial_LVSG']) 
        //                     ? $groundAmpacity['crimping_lugs_commercial_LVSG'] 
        //                     : $groundAmpacity['crimmping_lugs_commercial'];
        //             } elseif (in_array($groundLug['prod_line'], ['LP', 'DP', 'ECB', 'METER CENTER']) || 
        //                       strpos($groundLug['prod_line'], 'LP') !== false ||
        //                       strpos($groundLug['prod_line'], 'DP') !== false ||
        //                       strpos($groundLug['prod_line'], 'ECB') !== false ||
        //                       strpos($groundLug['prod_line'], 'METER CENTER') !== false) {
        //                 $groundCrimpingLug = $groundAmpacity['crimmping_lugs_commercial'];
        //             } else {
        //                 $groundCrimpingLug = ($so['project_type'] == 1) 
        //                     ? $groundAmpacity['crimmping_lugs_japanese'] 
        //                     : $groundAmpacity['crimmping_lugs_commercial'];
        //             }
        //         } else {
        //             $groundCrimpingLug = ($so['project_type'] == 1) 
        //                 ? $groundAmpacity['crimmping_lugs_japanese'] 
        //                 : $groundAmpacity['crimmping_lugs_commercial'];
        //         }
        //     }
            
        //     // Insert ground lug into item_bom_body - ALWAYS insert, even if no match found
        //     $stmt = $pdo->prepare("
        //         INSERT INTO item_bom_body (
        //             qty,
        //             comp_partial_qty,
        //             ordering_unit,
        //             type,
        //             model,
        //             brand,
        //             category_id,
        //             description,
        //             bom_symbol,
        //             ampacity_id,
        //             lugs,
        //             lugs_type,
        //             temp_id,
        //             pole_multiplier,
        //             ground_multiplier,
        //             ord_code
        //         )
        //         VALUES (
        //             :boc_item_qty,
        //             :comp_partial_qty,
        //             :ordering_unit,
        //             :type,
        //             :model,
        //             :brand,
        //             :category_id,
        //             :description,
        //             :bom_symbol,
        //             :amp_id,
        //             :crimping_lugs,
        //             :lugs_type,
        //             :header_id,
        //             :pole_multiplier,
        //             :ground_multiplier,
        //             :ord_code
        //         )
        //     ");
            
        //     $stmt->execute([
        //         'header_id' => $groundLug['item_no'],
        //         'boc_item_qty' => $groundLug['item_qty'],
        //         'ordering_unit' => "pcs",
        //         'comp_partial_qty' => $groundLug['qty'],
        //         'type' => $groundLug['type'],
        //         'model' => $groundLug['model'],
        //         'brand' => $groundLug['brand'],
        //         'category_id' => $groundLug['category_id'],
        //         'description' => $groundLug['description'],
        //         // 'description' => $groundLug['description'] . " | Grounds",
        //         'bom_symbol' => "CL",
        //         'amp_id' => $groundAmpId,
        //         'crimping_lugs' => $groundCrimpingLug,
        //         'lugs_type' => "GL",
        //         'pole_multiplier' => $groundLug['pole_multiplier'],
        //         'ground_multiplier' => $groundLug['grounds_multiplier'],
        //         'ord_code' => ""
        //     ]);
        // }

        foreach ($groundLugs as $groundLug) {
            // Always process all lugs, regardless of whether they have ground value or not
            $groundAmpacity = null;
            
            if (!empty($groundLug['ground'])) {
                $stmt = $pdo->prepare("
                    SELECT 
                        a.id AS amp_id,
                        a.ampacity,
                        a.wire_size,
                        a.wire_size_multiplier,
                        a.crimmping_lugs_commercial,
                        a.crimping_lugs_commercial_LVSG,
                        a.crimping_lugs_commercial_multiplier,
                        a.crimmping_lugs_japanese,
                        a.crimping_lugs_japanese_multiplier,
                        a.mechanical_lugs,
                        a.mechanical_lugs_multiplier,
                        a.ground
                    FROM bom_ampacity a
                    WHERE a.ampacity > 0
                    ORDER BY 
                        CASE 
                            WHEN :ground_value = 50 AND a.wire_size = 38 THEN 0
                            ELSE ABS(a.wire_size - :ground_value)
                        END,
                        a.id
                    LIMIT 1
                ");
                
                $stmt->execute(['ground_value' => $groundLug['ground']]);
                $groundAmpacity = $stmt->fetch(PDO::FETCH_ASSOC);
            }
            
            // Determine which crimping lug to use based on prod_line and project type
            $groundCrimpingLug = '';
            $groundAmpId = null;
            
            if ($groundAmpacity) {
                $groundAmpId = $groundAmpacity['amp_id'];
                
                // Check if prod_line is ECB first
                if ($groundLug['prod_line'] == 'ECB' || strpos($groundLug['prod_line'], 'ECB') !== false) {
                    // For ECB, use mechanical_lugs
                    $groundCrimpingLug = $groundAmpacity['mechanical_lugs'];
                } elseif ($groundAmpacity['wire_size'] >= 125) {
                    if ($groundLug['prod_line'] == 'LVSG' || strpos($groundLug['prod_line'], 'LVSG') !== false) {
                        $groundCrimpingLug = !empty($groundAmpacity['crimping_lugs_commercial_LVSG']) 
                            ? $groundAmpacity['crimping_lugs_commercial_LVSG'] 
                            : $groundAmpacity['crimmping_lugs_commercial'];
                    } elseif (in_array($groundLug['prod_line'], ['LP', 'DP', 'METER CENTER']) || 
                            strpos($groundLug['prod_line'], 'LP') !== false ||
                            strpos($groundLug['prod_line'], 'DP') !== false ||
                            strpos($groundLug['prod_line'], 'METER CENTER') !== false) {
                        $groundCrimpingLug = $groundAmpacity['crimmping_lugs_commercial'];
                    } else {
                        $groundCrimpingLug = ($so['project_type'] == 1) 
                            ? $groundAmpacity['crimmping_lugs_japanese'] 
                            : $groundAmpacity['crimmping_lugs_commercial'];
                    }
                } else {
                    $groundCrimpingLug = ($so['project_type'] == 1) 
                        ? $groundAmpacity['crimmping_lugs_japanese'] 
                        : $groundAmpacity['crimmping_lugs_commercial'];
                }
            }
            
            // Insert ground lug into item_bom_body - ALWAYS insert, even if no match found
            $stmt = $pdo->prepare("
                INSERT INTO item_bom_body (
                    qty,
                    comp_partial_qty,
                    ordering_unit,
                    type,
                    model,
                    brand,
                    category_id,
                    description,
                    bom_symbol,
                    ampacity_id,
                    lugs,
                    lugs_type,
                    w_multiplier,
                    temp_id,
                    pole_multiplier,
                    ground_multiplier,
                    ord_code
                )
                VALUES (
                    :boc_item_qty,
                    :comp_partial_qty,
                    :ordering_unit,
                    :type,
                    :model,
                    :brand,
                    :category_id,
                    :description,
                    :bom_symbol,
                    :amp_id,
                    :crimping_lugs,
                    :lugs_type,
                    :w_multiplier,
                    :header_id,
                    :pole_multiplier,
                    :ground_multiplier,
                    :ord_code
                )
            ");
            
            $stmt->execute([
                'header_id' => $groundLug['item_no'],
                'boc_item_qty' => $groundLug['item_qty'],
                'ordering_unit' => "pcs",
                'comp_partial_qty' => $groundLug['qty'],
                'type' => $groundLug['type'],
                'model' => $groundLug['model'],
                'brand' => $groundLug['brand'],
                'category_id' => $groundLug['category_id'],
                'description' => $groundLug['description'],
                // 'description' => $groundLug['description'] . " | Grounds",
                'bom_symbol' => (strpos($groundCrimpingLug, 'A-') === 0) ? 'ML' : 'CL',
                'amp_id' => $groundAmpId,
                'crimping_lugs' => $groundCrimpingLug,
                'lugs_type' => "GL",
                'w_multiplier' => $groundLug['wire_size_multiplier'],
                'pole_multiplier' => $groundLug['pole_multiplier'],
                'ground_multiplier' => $groundLug['grounds_multiplier'],
                'ord_code' => ""
            ]);
        }

        // END OF JOWEE UPDATE FOR LUGS

        // Update is_bocUpload to 'yes' for the SO Number
        if (($bocResult || $bomResult) && !empty($itemsToProcess)) {
            $soNumber = $itemsToProcess[0]['so_number'];
            $updateStmt = $pdo->prepare("UPDATE item SET is_bocUpload = 'yes' WHERE so_number = :so_number");
            $updateStmt->execute([':so_number' => $soNumber]);
        }

        // Send JSON response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => ($bocResult && $bomResult),
            'message' => ($bocResult && $bomResult) ? 'Items processed successfully' : 'Error processing items',
            'processed_boc_count' => count($bocItems),
            'processed_bom_count' => count($bomItems) + count($lugs) + count($groundLugs),
            'total_processed' => count($itemsToProcess),
            'processed_lugs_count' => count($lugs),
            'processed_gl_count' => count($groundLugs),
            'total_ground_lugs' => $groundLugs,
            'total_lugs' => $lugs
            // 'total_lugs_count' => $hihi
        ]);
        exit;
    } catch (Exception $e) {
        // Send error response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
        exit;
    }
}

if (isset($_POST['action']) && $_POST['action'] === 'update_bom_body') {
    try {
        // Decode the matched items
        $so_number = $_POST['so_number'];

        // Fetch BOM header details
        $stmt = $pdo->prepare("SELECT prject_name, cust_name, project_type FROM so_number WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $salesOrderDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        // Fetch BOM body details
        $stmt = $pdo->prepare("SELECT * FROM item_bom_body WHERE temp_id <> 0");
        $stmt->execute();
        $bomBody = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($bomBody)) {
            foreach ($bomBody as $bom) {
                // Fetch BOM header details
                $stmt = $pdo->prepare("SELECT id FROM item_bom_header
                    WHERE so_number = :so_number
                    AND item_number = :item_number
                    AND bom_qty = :bom_qty
                ");
                $stmt->execute([
                    'so_number' => $so_number,
                    'item_number' => $bom['temp_id'],
                    'bom_qty' => $bom['comp_partial_qty'] 
                ]);
                $bomHeader = $stmt->fetch(PDO::FETCH_ASSOC);

                // get the id from item_boc_body
                $stmt = $pdo->prepare("SELECT b.id FROM item_boc_body b
                    LEFT JOIN item_boc_header h ON b.header_id = h.id
                    WHERE so_number = :so_number
                    AND h.boc_item_no = :item_number
                    AND b.boc_item_qty = :item_qty
                    AND b.boc_type = :item_type
                    AND b.boc_model = :item_model
                    AND b.boc_brand = :item_brand
                    AND b.boc_description = :item_description
                ");
                $stmt->execute([
                    'so_number' => $so_number,
                    'item_number' => $bom['temp_id'],
                    'item_qty' => $bom['qty'],
                    'item_type' => $bom['type'],
                    'item_model' => $bom['model'],
                    'item_brand' => $bom['brand'],
                    'item_description' => $bom['description']
                ]);
                $bomDescId = $stmt->fetch(PDO::FETCH_COLUMN);

                $stmt = $pdo->prepare("UPDATE item_bom_body
                    SET bom_header_id = :bom_header_id,
                        boc_desc_id = :bom_desc_id,
                        temp_id = 0,
                        comp_partial_qty = 0
                    WHERE temp_id = :item_number
                    AND comp_partial_qty = :comp_partial_qty
                ");
                $stmt->execute([
                    'bom_header_id' => $bomHeader['id'],
                    'bom_desc_id' => $bomDescId,
                    'item_number' => $bom['temp_id'],
                    'comp_partial_qty' => $bom['comp_partial_qty']
                ]);
            }
        }

        // // Send JSON response
        // header('Content-Type: application/json');
        // echo json_encode([
        //     'success' => ($bocResult && $bomResult),
        //     'message' => ($bocResult && $bomResult) ? 'Items processed successfully' : 'Error processing items',
        //     'processed_boc_count' => count($bocItems),
        //     'processed_bom_count' => count($bomItems) + count($lugs) + count($groundLugs),
        //     'total_processed' => count($itemsToProcess),
        //     'processed_lugs_count' => count($lugs),
        //     'processed_gl_count' => count($groundLugs),
        //     'total_ground_lugs' => $groundLugs,
        //     'total_lugs' => $lugs
        //     // 'total_lugs_count' => $hihi
        // ]);
        // exit;
    } catch (Exception $e) {
        // Send error response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
        exit;
    }
}



// get selected items by SO Number
if (isset($_POST['action']) && $_POST['action'] === 'get_selected_items') {
    $soNumber = $_POST['so_number'];
    
    // Fetch selected items from boc_items with section name
    $stmt = $pdo->prepare("SELECT 
        b.so_number, 
        b.item_no, 
        b.qty, 
        b.item_qty, 
        b.unit_of_pcs, 
        b.panel_name, 
        b.panel_name_desc, 
        s.section_name, 
        b.type, 
        b.model, 
        b.description, 
        b.brand, 
        b.remarks
    FROM boc_items b
    LEFT JOIN boc_sections s ON b.section_id = s.id
    WHERE b.so_number = :so_number
    ORDER BY b.item_no");
    
    $stmt->execute([':so_number' => $soNumber]);
    
    $selectedItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Send JSON response
    header('Content-Type: application/json');
    echo json_encode($selectedItems);
    exit;
}
                                                        });
                                                    } else {
                                                        Swal.fire({
                                                            icon: 'error',
                                                            title: 'Processing Failed',
                                                            text: response.message
                                                        });
                                                    }
                                                },
                                                error: function () {
                                                    Swal.fire({
                                                        icon: 'error',
                                                        title: 'Error',
                                                        text: 'An unexpected error occurred.'
                                                    });
                                                }
                                            });
                                        }
                                    });
                                },
                                error: function () {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Failed to retrieve item details.'
                                    });
                                }
                            });
                        },
                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to retrieve exclusion lists.'
                            });
                        }
                    });
                });

                // Select all checkbox functionality
                $('#select-all-items').change(function () {
                    $('.item-checkbox:not(:disabled)').each(function () {
                        if ($(this).prop('checked')) {
                            $(this).closest('tr').css('background-color', '#86bafc');
                        } else {
                            $(this).closest('tr').css('background-color', '');
                        }
                    });
                });


                // item checkbox change color
                $(document).on('change', '.item-checkbox', function () {
                    if ($(this).is(':checked')) {
                        $(this).closest('tr').css('background-color', '#86bafc');
                    } else {
                        $(this).closest('tr').css('background-color', '');
                    }
                });

            });
            // remove to para gumanawa yung iba haha
            $(document).ready(function () {
                // Handle archive confirmation
                $('#confirmArchive').click(function () {
                    var fileName = $(this).data('file-name');  // Get file name from the data-file-name attribute

                    $.ajax({
                        url: '', // Same page
                        type: 'POST',
                        data: {
                            action: 'confirm_archive',
                            file_name: fileName  // Send the file name from the data- attribute
                        },
                        dataType: 'json',
                        success: function (response) {
                            if (response.success) {
                                // Reload the page to continue with file upload
                                location.reload();
                            } else {
                                alert('Error archiving file');
                            }
                        },
                        error: function () {
                            alert('Error sending data to server');
                        }
                    });
                });

                // Handle cancel
                $('#cancelArchive').click(function () {
                    // Close the modal and clear the session
                    $('#archiveWarningModal, .modal-backdrop').remove();
                    <?php
                    unset($_SESSION['upload_warning']);
                    unset($_SESSION['duplicate_file_name']);
                    ?>
                });
            });


            // Function to fetch and populate archived files for a specific SO Number
            function fetchArchivedFiles(soNumber) {
                $.ajax({
                    url: '', // Same page
                    type: 'POST',
                    data: {
                        action: 'get_archived_files',
                        so_number: soNumber
                    },
                    dataType: 'json',
                    success: function (response) {
                        var archivedFilesTbody = $('#archived-files-tbody');
                        archivedFilesTbody.empty();

                        if (response.length > 0) {
                            $.each(response, function (index, file) {
                                archivedFilesTbody.append('<tr>' +
                                    '<td style="text-align: center;">' + file.so_number + '</td>' +
                                    '<td style="text-align: center;">' + file.file_name + '</td>' +
                                    '<td style="text-align: center;">' + file.fullname + '</td>' +
                                    '<td style="text-align: center;">' + file.version + '</td>' +
                                    '<td style="text-align: center;">' + file.date_archived + '</td>' +
                                    '<td style="text-align: center;">' +
                                    '<a href="' + file.file_location + '" download>' +
                                    '<i style="font-size: 1rem; color: #555;" class="fa fa-download" aria-hidden="true" onmouseover="this.style.color=\'#007bff\'" onmouseout="this.style.color=\'#555\'"></i>' +
                                    '</a>' +
                                    '</td>' +
                                    '</tr>');
                            });
                        } else {
                            archivedFilesTbody.append('<tr><td colspan="6" style="text-align: center;">No archived files found for this SO Number</td></tr>');
                        }
                    },
                    error: function () {
                        alert('Error fetching archived files');
                    }
                });
            }

            // Show items by the selected SO number in the List of Items tab 
            // $(document).ready(function() {
            //     $('#so_number').change(function() {
            //         const soNumber = $(this).val();

            //         if (soNumber) {
            //             $.ajax({
            //                 url: '', // Same page
            //                 type: 'POST',
            //                 data: { 
            //                     action: 'get_selected_items', 
            //                     so_number: soNumber 
            //                 },
            //                 dataType: 'json',
            //                 success: function(response) {
            //                     var selectedItemsTbody = $('.itemtbody-list');
            //                     selectedItemsTbody.empty();

            //                     if (response.length > 0) {
            //                         $.each(response, function(index, item) {
            //                             selectedItemsTbody.append('<tr>' +
            //                                 '<td style="text-align: center;">' + item.so_number + '</td>' +
            //                                 '<td style="text-align: center;">' + item.item_no + '</td>' +
            //                                 '<td style="text-align: center;">' + item.qty + '</td>' +
            //                                 '<td style="text-align: center;">' + item.item_qty + '</td>' +
            //                                 '<td style="text-align: center;">' + item.unit_of_pcs + '</td>' +
            //                                 '<td style="text-align: center;">' + item.panel_name + '</td>' +
            //                                 '<td style="text-align: center;">' + item.panel_name_desc + '</td>' +
            //                                 '<td style="text-align: center;">' + item.section_name + '</td>' +
            //                                 '<td style="text-align: center;">' + item.type + '</td>' +
            //                                 '<td style="text-align: center;">' + item.model + '</td>' +
            //                                 '<td style="text-align: center;">' + item.description + '</td>' +
            //                                 '<td style="text-align: center;">' + item.brand + '</td>' +
            //                                 '<td style="text-align: center;">' + item.remarks + '</td>' +
            //                             '</tr>');
            //                         });
            //                     } else {
            //                         selectedItemsTbody.append('<tr><td colspan="13" style="text-align: center;">No items found for this SO Number</td></tr>');
            //                     }
            //                 },
            //                 error: function() {
            //                     alert('Error fetching selected items');
            //                 }
            //             });
            //         } else {
            //             $('.itemtbody-list').empty();
            //         }

            //         // Fetch and populate archived files for the selected SO Number
            //         if (soNumber) {
            //             fetchArchivedFiles(soNumber);
            //         } else {
            //             $('#archived-files-tbody').empty();
            //         }
            //     });
            // });

            // Custom search function
            function performSearch(inputId, tableId) {
                const searchInput = document.getElementById(inputId);
                const table = document.getElementById(tableId);
                const rows = table.getElementsByTagName('tr');
                const searchTerm = searchInput.value.toLowerCase();

                for (let i = 1; i < rows.length; i++) {  // Start from 1 to skip header row
                    let row = rows[i];
                    let cells = row.getElementsByTagName('td');
                    let shouldShow = false;

                    for (let j = 0; j < cells.length; j++) {
                        let cellText = cells[j].textContent.toLowerCase();
                        if (cellText.includes(searchTerm)) {
                            shouldShow = true;
                            break;
                        }
                    }

                    row.style.display = shouldShow ? '' : 'none';
                }
            }

            // event listeners for search inputs
            document.getElementById('selected-items-search').addEventListener('input', function () {
                performSearch('selected-items-search', 'selected-items-table');
            });

            document.getElementById('compare-items-search').addEventListener('input', function () {
                performSearch('compare-items-search', 'compare-items-table');
            });

            document.getElementById('archived-items-search').addEventListener('input', function () {
                performSearch('archived-items-search', 'archived-items-table');
            });

            document.getElementById('sales-order-search').addEventListener('input', function () {
                performSearch('sales-order-search', 'sales-order-table');
            });

        </script>

        <script src="js/jquery.min.js"></script>
        <script src="js/jquery.ui.custom.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/jquery.uniform.js"></script>
        <script src="js/select2.min.js"></script>
        <script src="js/jquery.dataTables.min.js"></script>
        <script src="js/matrix.js"></script>
        <script src="js/matrix.tables.js"></script>
        <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

</body>

</html>