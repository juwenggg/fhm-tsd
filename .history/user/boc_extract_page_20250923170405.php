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
            <h1>Quotation Extraction </h1>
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
                        <button type="button" class="btn btn-primary" id="save-changes-btn">Save Changes</button>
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

                                    editItemsTbody.append(`
                        <tr data-item-id="${item.id || index}">
                            <td style="text-align: center;">${item.so_number}</td>
                            <td style="text-align: center;">${item.item_no}</td>
                            <td style="text-align: center;">${item.qty}</td>
                            <td style="text-align: center;">
                                <input type="number" class="form-control editable-field navigable-input" 
                                    data-field="item_qty" value="${item.item_qty}" 
                                    data-row="${index}" data-col="0"
                                    style="width: 50px; margin: 0 auto;">
                            </td>
                            <td style="text-align: center;">
                                <input type="text" class="form-control editable-field navigable-input" 
                                    data-field="unit_of_pcs" value="${item.unit_of_pcs}" 
                                    data-row="${index}" data-col="1"
                                    style="width: 50px; margin: 0 auto;">
                            </td>
                            <td style="text-align: center;">
                                <input type="text" class="form-control editable-field navigable-input" 
                                    data-field="panel_name" value="${item.panel_name}" 
                                    data-row="${index}" data-col="2"
                                    style="width: 100px; margin: 0 auto;">
                            </td>
                            <td style="text-align: center;">
                                <input type="text" class="form-control editable-field navigable-input" 
                                    data-field="panel_name_desc" value="${item.panel_name_desc}" 
                                    data-row="${index}" data-col="3"
                                    style="width: 150px; margin: 0 auto;">
                            </td>
                            <td style="text-align: center;">
                                <input type="text" class="form-control editable-field navigable-input" 
                                    data-field="section_name" value="${displaySection}" 
                                    data-row="${index}" data-col="4"
                                    style="width: 100px; margin: 0 auto;">
                            </td>
                            <td style="text-align: center;">
                                <input type="text" class="form-control editable-field navigable-input" 
                                    data-field="type" value="${item.type}" 
                                    data-row="${index}" data-col="5"
                                    style="width: 50px; margin: 0 auto;">
                            </td>
                            <td style="text-align: center;">
                                <input type="text" class="form-control editable-field navigable-input" 
                                    data-field="model" value="${item.model}" 
                                    data-row="${index}" data-col="6"
                                    style="width: 100px; margin: 0 auto;">
                            </td>
                            <td style="text-align: center;">
                                <div id="quill-editor-${index}" class="quill-editor-container" 
                                     data-field="description" data-item-index="${index}"
                                     data-row="${index}" data-col="7"
                                     style="width: 250px; margin: 0 auto; background: white;">
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <input type="text" class="form-control editable-field navigable-input" 
                                    data-field="brand" value="${item.brand}" 
                                    data-row="${index}" data-col="8"
                                    style="width: 100px; margin: 0 auto;">
                            </td>
                            <td style="text-align: center;">
                                <textarea class="form-control editable-field navigable-input" 
                                    data-field="remarks" data-row="${index}" data-col="9"
                                    style="width: 100px; margin: 0 auto; height: 100px;">${item.remarks}</textarea>
                            </td>
                            <td style="text-align: center; display: none;">${item.id}</td>
                        </tr>
                    `);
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
                            case 13: // Enter - move to next row, same column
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

                // Add CSS for visual feedback (add this to your CSS file or in a style tag)
                var excelNavStyles = `
                        <style>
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
                        </style>
                        `;

                // Append styles to head if not already added
                if (!$('#excel-nav-styles').length) {
                    $('head').append(excelNavStyles.replace('<style>', '<style id="excel-nav-styles">'));
                }

                // Clean up event listeners when modal is closed
                $('#editItemsModal').on('hidden.bs.modal', function () {
                    $(document).off('keydown.excelNav focus.excelNav blur.excelNav');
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
                                ['bold', 'italic', 'underline', 'strike']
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
                }

                // Function to get data from all form fields including Quill editors
                function collectFormData() {
                    var formData = [];

                    $('#edit-items-tbody tr').each(function (rowIndex) {
                        var row = $(this);
                        var itemData = {
                            id: row.find('td:last').text(), // Hidden ID column
                        };

                        // Collect data from regular input fields
                        row.find('.editable-field').each(function () {
                            var field = $(this);
                            var fieldName = field.data('field');

                            if (fieldName !== 'description') {
                                itemData[fieldName] = field.val();
                            }
                        });

                        // Get description from Quill editor
                        if (window.quillEditors && window.quillEditors[rowIndex]) {
                            itemData['description'] = window.quillEditors[rowIndex].root.innerHTML;
                        } else {
                            itemData['description'] = '';
                        }

                        formData.push(itemData);
                    });

                    return formData;
                }

                // Example save function (modify your existing save button handler)
                $('#save-changes-btn').click(function () {
                    var updatedItems = collectFormData();

                    $.ajax({
                        url: '',
                        type: 'POST',
                        data: {
                            action: 'update_selected_items',
                            updated_items: JSON.stringify(updatedItems)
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
                                                            location.reload();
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

                    // Update selected items
    if (isset($_POST['action']) && $_POST['action'] === 'update_selected_items') {
        $updatedItems = json_decode($_POST['updated_items'], true);

        if (!$updatedItems) {
            echo json_encode(['success' => false, 'message' => 'No items to update']);
            exit;
        }

        try {
            $pdo->beginTransaction();

            // First, collect all sections to handle empty section logic
            $sectionsMap = [];
            $lastKnownSection = null;

            foreach ($updatedItems as $index => $item) {
                $sectionName = trim($item['section_name']);

                // If section is empty or N/A, use the last known section
                if (empty($sectionName) || $sectionName === 'N/A') {
                    $sectionsMap[$index] = $lastKnownSection;
                } else {
                    $lastKnownSection = $sectionName;
                    $sectionsMap[$index] = $sectionName;
                }
            }

            // Now update each item
            foreach ($updatedItems as $index => $item) {
                $itemId = $item['id'];
                $sectionName = $sectionsMap[$index];

                // Get or create section_id
                $sectionId = null;
                if (!empty($sectionName) && $sectionName !== 'N/A') {
                    // Check if section exists
                    $sectionStmt = $pdo->prepare("SELECT id FROM boc_sections WHERE section_name = :section_name");
                    $sectionStmt->execute([':section_name' => $sectionName]);
                    $sectionResult = $sectionStmt->fetch(PDO::FETCH_ASSOC);

                    if ($sectionResult) {
                        $sectionId = $sectionResult['id'];
                    } else {
                        // Create new section
                        $insertSectionStmt = $pdo->prepare("INSERT INTO boc_sections (section_name) VALUES (:section_name)");
                        $insertSectionStmt->execute([':section_name' => $sectionName]);
                        $sectionId = $pdo->lastInsertId();
                    }
                }

                // Update the boc_items record
                $updateStmt = $pdo->prepare("
                UPDATE boc_items 
                SET 
                    item_qty = :item_qty,
                    unit_of_pcs = :unit_of_pcs,
                    panel_name = :panel_name,
                    panel_name_desc = :panel_name_desc,
                    section_id = :section_id,
                    type = :type,
                    model = :model,
                    description = :description,
                    brand = :brand,
                    remarks = :remarks
                WHERE id = :id
            ");

                $updateStmt->execute([
                    ':item_qty' => $item['item_qty'],
                    ':unit_of_pcs' => $item['unit_of_pcs'],
                    ':panel_name' => $item['panel_name'],
                    ':panel_name_desc' => $item['panel_name_desc'],
                    ':section_id' => $sectionId,
                    ':type' => $item['type'],
                    ':model' => $item['model'],
                    ':description' => $item['description'],
                    ':brand' => $item['brand'],
                    ':remarks' => $item['remarks'],
                    ':id' => $itemId
                ]);
            }

            $pdo->commit();

            echo json_encode([
                'success' => true,
                'message' => 'Items updated successfully',
                'updated_count' => count($updatedItems)
            ]);

        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode([
                'success' => false,
                'message' => 'Error updating items: ' . $e->getMessage()
            ]);
        }

        exit;
    }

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