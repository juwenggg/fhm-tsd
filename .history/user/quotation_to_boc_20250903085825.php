<?php
// $base_path = '/FHM_DEL2/user/tsd/';
session_start();
include("../connection/connection.php");
require 'vendor/autoload.php';

// require_once("{$base_path}libraries/includes.php");
// require_once('./tsd/libraries/includes.php');

// Autoload classes


use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$engr = $_SESSION['id'];

if (isset($_SESSION['username']) && $_SESSION['department'] == "tsd") {
    include("include/cookie.php");


?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>BOC Data Extraction</title>
        <link rel="stylesheet" href="css/bootstrap.min.css" />
        <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
        <link rel="stylesheet" href="css/uniform.css" />
        <link rel="stylesheet" href="css/select2.css" />
        <link rel="stylesheet" href="css/matrix-style.css" />
        <link rel="stylesheet" href="css/matrix-media.css" />
        <link rel="stylesheet" href="css/datepicker.css" />
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

        <!-- STYLE SHEET -->
        <link rel="stylesheet" href="./tsd/csss/quotation_to_boc.css">

        <!--for swal -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js"></script>

        <!-- Includes all JS & CSS for the JavaScript Data Grid -->
        <!-- <script src="https://cdn.jsdelivr.net/npm/ag-grid-community@30.0.0/dist/ag-grid-community.min.js"></script> -->
        <script src="https://cdn.jsdelivr.net/npm/ag-grid-community/dist/ag-grid-community.min.js"></script>
        <style>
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
            <div class="text-center">
                <h3>Generate BOC</h3>
            </div>
            <div class="container-fluid">
                <div class="row-fluid">
                    <div class="span6">
                        <div class="widget-box" style="width: 100%; margin-right: 0rem;">
                            <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                                <h5>Form</h5>
                            </div>
                            <!-- SELECT SO NUMBER -->
                            <div class="widget-content">
                                <form action="" method="POST" class="form-horizontal">
                                    <div class="control-group">
                                        <label class="control-label">SELECT SO NUMBER :</label>

                                        <div class="controls">
                                            <!-- <input type="text" id="" value="<?php echo $engr; ?>" /> -->
                                            <select name="so_number" id="text_so_number" class="span10">
                                                <option value="">----------------------------------</option>


                                                <?php
                                                // Assuming $con is your database connection object created like this:
                                                // $con = new mysqli($host, $username, $password, $dbname);

                                                // $sql_getSo = "SELECT DISTINCT so_number FROM item_boc_header";
                                                $sql_getSo = "SELECT DISTINCT ibh.so_number
                                                                FROM item_boc_header ibh
                                                                JOIN item i
                                                                ON ibh.so_number = i.so_number
                                                                WHERE i.engineer_id = '$engr'";
                                                $stmt = $con->prepare($sql_getSo);

                                                if ($stmt) {
                                                    // Execute the prepared statement 
                                                    $stmt->execute();

                                                    // Bind the result to a variable
                                                    $stmt->bind_result($so_number);

                                                    // Fetch and display the results
                                                    while ($stmt->fetch()) {
                                                ?>
                                                        <option value="<?php echo $so_number; ?>"><?php echo $so_number; ?></option>
                                                <?php
                                                    }

                                                    // Close the statement
                                                    $stmt->close();
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <label class="control-label">PROJECT NAME</label>
                                        <div class="controls">
                                            <span class="add-on bg_lg"></span><input type="text" id="project_name" class="span10" name="project_name" readonly />
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <label class="control-label">CUSTOMER NAME</label>
                                        <div class="controls">
                                            <span class="add-on bg_lg"></span><input type="text" id="cust_name" class="span10" name="cust_name" readonly />
                                        </div>
                                    </div>


                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="span6">
                        <div class="widget-box" style="width: 100%; margin-right: 0rem;">
                            <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                                <h5>Buttons</h5>
                            </div>
                            <div class="widget-content">
                                <div class="control-group">
                                    <form method="post">
                                        <div class="control-group">
                                            <div class="controls" style="text-align: center; margin: 1rem;">
                                                <button type="submit" name="generate_excel" class="btn btn-primary btn-generate" id="generate-excel"><i class="icon-download-alt"></i> Generate BOC</button>
                                                <button type="submit" name="generate-addendum" style="display: none;" class="btn btn-primary btn-generate" id="generate-addendum"><i class="icon-download-alt"></i> Generate Addendum</button>
                                                <button type="submit" name="save" class="btn btn-success btn-save" id="save"><i class="icon-save"></i> Save</button>
                                                <button type="submit" name="save" style="display: none;" class="btn btn-success btn-save" id="save-as-draft"><i class="icon-file-alt"></i> Save as Draft</button>
                                                <button type="button" name="reported" class="btn btn-danger" id="reported"><i class="icon-warning-sign"></i> Reported Missing Components <span id="reported-count" style="font-weight: bold; color: black;"></span></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="span6" style="display: none;">
                        <div class="widget-box" style="width: 100%; margin-right: 0rem;">
                            <div class="widget-title"> <span class="icon"> <i class="icon-warning-sign"></i> </span>
                                <h5>Warning</h5>
                            </div>
                            <div class="widget-content">
                                <div class="control-group">
                                    <form method="post">
                                        <div class="control-group">
                                            <div class="controls" style="text-align: center; margin: 1rem;">
                                                <label for="" style="color: red;">Highlighted rows means the components are currently undergoing of Checking and Approval. Users are not allowed to edit or delete these components.</label>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    
                    <div class="span6" id="warning-label" style="display: none; margin-top: 1rem;">
                        
                    </div>

                </div>
                <div class="row-fluid">
                    <div class="span12">
                        <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
                                <h5>BOC Items</h5>
                            </div>
                            <div class="widget-content">
                                <ul class="nav nav-tabs">
                                    <li class="active"><a href="#tab1" data-toggle="tab"><i class="icon-list" style="margin-right: .5rem;"></i>BOC Items</a></li>
                                    <li><a href="#tab5" data-toggle="tab"><i class="icon-plus" style="margin-right: .5rem;"></i>BOC Creation</a></li>
                                    <li><a href="#tab4" data-toggle="tab"><i class="icon-list-alt" style="margin-right: .5rem;"></i>BOC Batch</a></li>
                                    <li><a href="#tab7" data-toggle="tab"><i class="icon-ban-circle" style="margin-right: .5rem;"></i>Rejections / Disapprovals</a></li>
                                    <li><a href="#tab3" data-toggle="tab"><i class="icon-plus-sign"></i> / <i class="icon-minus-sign" style="margin-right: .5rem;"></i>Addendum Items</a></li>
                                    <li><a href="#tab6" data-toggle="tab"><i class="icon-edit" style="margin-right: .5rem;"></i>Drafts</a></li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="tab1">
                                        <div class="table-container">
                                            <div id="final-items-table-div">
                                                <table class="table table-bordered table-striped" style="width: 100%;" id="final-items-table">
                                                    <thead style="position: sticky; top: 0;">
                                                        <tr>
                                                            <th rowspan="3"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                </th>
                                                            <th rowspan="3"
                                                                style="width: 30px; border-bottom: 5px solid #8c8c8c !important;">
                                                                <input type="checkbox" id="select-all-items">
                                                            </th>
                                                            <th rowspan="3"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                No.</th>
                                                            <th rowspan="3"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                Type</th>
                                                            <th rowspan="3"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                Model</th>
                                                            <th rowspan="3"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                Ordering Code</th>
                                                            <th rowspan="3"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                Description</th>
                                                            <th rowspan="3"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                Brand</th>
                                                            <th rowspan="3"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                Partial</th>
                                                            <th rowspan="3"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                Remaining</th>
                                                            <th style="font-size: .75rem; font-weight: bold; ">Item #</th>
                                                        </tr>
                                                        <tr>
                                                            <th style="font-size: .75rem; font-weight: bold; position: sticky; left: 1200px; background-color: #fff; z-index: 1; border-right: 5px solid #8c8c8c !important;">QTY</th>
                                                        </tr>
                                                        <tr>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; background-color: #daeef3; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 1200px; z-index: 1; border-right: 5px solid #8c8c8c !important;">
                                                                Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <!-- Items will be populated here via AJAX -->
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab5">
                                        <div class="table-container">
                                            <div id="div">
                                                <table class="table table-bordered table-striped" style="width: 100%;" id="p-items-table">
                                                    <thead style="position: sticky; top: 0;">
                                                        <tr>
                                                            <th rowspan="4"
                                                                style="width: 30px; border-bottom: 5px solid #8c8c8c !important;">
                                                                <input type="checkbox" id="select-all-partial">
                                                            </th>
                                                            <th rowspan="4"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                No.</th>
                                                            <th rowspan="4"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                Type</th>
                                                            <th rowspan="4"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                Model</th>
                                                            <th rowspan="4"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                Ordering Code</th>
                                                            <th rowspan="4"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                Description</th>
                                                            <th rowspan="4"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                Brand</th>
                                                            <th rowspan="4"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                Partial</th>
                                                            <th rowspan="4"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                Remaining</th>
                                                            <th rowspan="4"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                Remarks</th>
                                                            <th style="font-size: .75rem; font-weight: bold; position: sticky; left: 1500px; z-index: 1; background-color: #fff; border-right: 5px solid #8c8c8c !important;">Item #</th>
                                                        </tr>
                                                        <tr>
                                                            <th style="font-size: .75rem; font-weight: bold; position: sticky; left: 1500px; z-index: 1; background-color: #fff; border-right: 5px solid #8c8c8c !important;">QTY</th>
                                                        </tr>
                                                        <tr>
                                                            <th rowspan="2"
                                                                style="font-size: .75rem; font-weight: bold; background-color: #daeef3; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 1500px; z-index: 1; border-right: 5px solid #8c8c8c !important;">
                                                                Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <!-- Items will be populated here via AJAX -->
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab3">
                                        <div class="table-container">
                                            <div id="addendum-items-table">
                                                <table class="table table-bordered table-striped" style="width: 100%;">
                                                    <thead style="position: sticky; top: 0;">
                                                        <tr>
                                                            <th rowspan="3"
                                                                style="width: 30px; border-bottom: 5px solid #8c8c8c !important;">
                                                                <input type="checkbox" id="select-all-addendum-items">
                                                            </th>
                                                            <th rowspan="3"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                NO</th>
                                                            <th rowspan="3"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                SYMBOL</th>
                                                            <th rowspan="3"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                ORDERING CODE</th>
                                                            <th rowspan="3"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                DESCRIPTION</th>
                                                            <th rowspan="3"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                BRAND</th>
                                                            <th rowspan="3"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                ADDITIVE/DEDUCTIVE</th>
                                                            <th rowspan="3"
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                TOTAL (NEW)</th>
                                                            <th style="font-size: .75rem; font-weight: bold; border-right: 5px solid #8c8c8c !important; ">ITEM #</th>
                                                        </tr>
                                                        <tr>
                                                            <th style="font-size: .75rem; font-weight: bold; border-right: 5px solid #8c8c8c !important;">QTY</th>
                                                        </tr>
                                                        <tr>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; background-color: #daeef3; border-bottom: 5px solid; border-right: 5px solid #8c8c8c !important;">
                                                                TOTAL (OLD)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <!-- Items will be populated here via AJAX -->
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab4">
                                        <div class="table-container">
                                            <div id="partial-batches-table">
                                                <table class="table table-bordered table-striped" style="width: 100%;">
                                                    <thead style="position: sticky; top: 0;">
                                                        <tr>
                                                            <!-- <th
                                                                style="width: 30px; border-bottom: 5px solid #8c8c8c !important;">
                                                                <input type="checkbox" id="select-all-batches-items">
                                                            </th> -->
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                SO NUMBER</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                CUSTOMER NAME</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                PROJECT NAME</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                BOC FILE</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                PREPARED BY</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                DATE PREPARED</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                CHECKED BY</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                DATE CHECKED</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                APPROVED BY</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                DATE APPROVED</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                BOC</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                BATCH #</th>
                                                    </thead>
                                                    <tbody>
                                                        <!-- Items will be populated here via AJAX -->
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab7">
                                        <div class="table-container">
                                            <div id="disapproved-batches-table">
                                                <table class="table table-bordered table-striped" style="width: 100%;">
                                                    <thead style="position: sticky; top: 0;">
                                                        <tr>
                                                            <!-- <th
                                                                style="width: 30px; border-bottom: 5px solid #8c8c8c !important;">
                                                                <input type="checkbox" id="select-all-batches-items">
                                                            </th> -->
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                SO NUMBER</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                CUSTOMER NAME</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                PROJECT NAME</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                BOC FILE</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                PREPARED BY</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                DATE PREPARED</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                REJECTED BY</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                DATE REJECTED</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                REASON FOR REJECTION</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                DISAPPROVED BY</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                DATE DISAPPROVED</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                REASON FOR DISAPPROVAL</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                BOC</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                BATCH #</th>
                                                    </thead>
                                                    <tbody>
                                                        <!-- Items will be populated here via AJAX -->
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab6">
                                        <div class="table-container">
                                            <div id="div">
                                                <table class="table table-bordered table-striped" style="width: 100%;" id="drafts-table">
                                                    <thead style="position: sticky; top: 0;">
                                                        <tr>
                                                            <!-- <th 
                                                                style="width: 30px; border-bottom: 5px solid #8c8c8c !important;">
                                                                <input type="checkbox" id="">
                                                            </th> -->
                                                            <th 
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                No.</th>
                                                            <th 
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                TITLE</th>
                                                            <th 
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                Batch #</th>
                                                            <th 
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                DATE</th>
                                                            <th 
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                TIME</th>
                                                            <th 
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                ACTIONS</th>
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
                            </div>
                        </div>


                    </div>
                </div>
            </div>

            <!-- Modal for batches -->
            <div class="modal hide fade" id="batch-modal" tabindex="-1" role="dialog">
                <div class="modal-header" style="display: block; padding: 15px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <h5 style="margin: 0;">SO Number : <span id="batch-so-number" style="font-weight: bold; text-decoration: underline"></span></h5>
                        <button type="button" class="close" data-dismiss="modal" style="margin: 0; padding: 0; background: none; border: none; font-size: 1.5rem;">×</button>
                    </div>
                    
                    <!-- Row 2: Batch # and Checked By -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <h5 style="margin: 0;">Batch # : <span id="batch-batch-number" style="font-weight: bold; text-decoration: underline"></span></h5>
                        <h5 style="margin: 0;">Checked By : <span id="batch-checked-by" style="font-weight: bold; text-decoration: underline"></span></h5>
                    </div>
                    
                    <!-- Row 3: Prepared By and Approved By -->
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <h5 style="margin: 0;">Prepared By : <span id="batch-prepared-by" style="font-weight: bold; text-decoration: underline"></span></h5>
                        <h5 style="margin: 0;">Approved By : <span id="batch-approved-by" style="font-weight: bold; text-decoration: underline"></span></h5>
                    </div>
                </div>
                <div class="modal-body" style="max-height: 85%; overflow-y: auto; height: 1400px;">
                    <!-- <h3 class="modal-title text-center" id="batchModalLabel">BOC BATCH</h3> -->
                    <div class="table-container" style="height: 600px;"> <!--dating 1400px-->
                        <div id="partial-batches-info-table">
                            <table class="table table-bordered table-striped" style="width: 100%;">
                                <thead style="position: sticky; top: 0;">
                                    <tr>
                                        <th rowspan="4"
                                            style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                            No.</th>
                                        <th rowspan="4"
                                            style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                            Type</th>
                                        <th rowspan="4"
                                            style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                            Model</th>
                                        <th rowspan="4"
                                            style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                            Ordering Code</th>
                                        <th rowspan="4"
                                            style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                            Description</th>
                                        <th rowspan="4"
                                            style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                            Brand</th>
                                        <th rowspan="4"
                                            style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                            Remarks</th>
                                        <th style="font-size: .75rem; font-weight: bold; position: sticky; left: 610px; background-color: #fff; border-right: 5px solid #8c8c8c !important;">Item #</th>
                                    </tr>
                                    <tr>
                                        <th style="font-size: .75rem; font-weight: bold; position: sticky; left: 610px; z-index: 1; background-color: #fff; border-right: 5px solid #8c8c8c !important;">QTY</th>
                                    </tr>
                                    <tr>
                                        <th rowspan="2"
                                            style="font-size: .75rem; font-weight: bold; background-color: #daeef3; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 610px; z-index: 1; border-right: 5px solid #8c8c8c !important;">
                                            Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Items will be populated here via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div style="display: flex; justify-content: flex-end;">
                        <button type="button" class="btn" style="background-color: #8c8c8c; color: #fff; border-radius: 5px;" data-dismiss="modal"><i class="fas fa-times"></i> Close</button>
                    </div>
                </div>
            </div>

            <!-- Modal for Drafts Info -->
            <div class="modal hide fade" id="drafts-modal" tabindex="-1" role="dialog">
                <div class="modal-header">
                    <!-- <h3 class="modal-title" id="batchModalLabel">BOC BATCH</h3> -->
                    <button type="button" class="close" data-dismiss="modal">×</button>
                    <h5>Draft Title : <span id="text_title" style="font-weight: bold; text-decoration: underline"></span></h5>
                    <h5>Date & Time : <span id="text_date_time" style="font-weight: bold; text-decoration: underline"></span></h5>
                    <h5 style="display: none;">Batch # : <span id="text-batch" style="font-weight: bold; text-decoration: underline"></span></h5>
                </div>
                <div class="modal-body" style="max-height: 80%; overflow-y: auto; overflow-x: auto; height: 100%;">
                    <div class="drafts-tbl" style="height: 900px;">
                        <div id="drafts" style="max-height: 80%; overflow-y: auto; overflow-x: auto; height: 100%;">
                            <table class="table table-bordered table-striped" style="width: 100%;" id="drafts-info-table">
                                <thead style="position: sticky; top: 0;">
                                    <tr>
                                        <!-- <th rowspan="4"
                                            style="width: 30px; border-bottom: 5px solid #8c8c8c !important;">
                                            <input type="checkbox" id="select-all-drafts-info">
                                        </th> -->
                                        <th rowspan="4"
                                            style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; border-top: 1px solid #8c8c8c !important;">
                                            Action</th>
                                        <th rowspan="4"
                                            style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; border-top: 1px solid #8c8c8c !important;">
                                            No.</th>
                                        <th rowspan="4"
                                            style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; border-top: 1px solid #8c8c8c !important;">
                                            Type</th>
                                        <th rowspan="4"
                                            style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; border-top: 1px solid #8c8c8c !important;">
                                            Model</th>
                                        <th rowspan="4"
                                            style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; border-top: 1px solid #8c8c8c !important;">
                                            Ordering Code</th>
                                        <th rowspan="4"
                                            style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; border-top: 1px solid #8c8c8c !important;">
                                            Description</th>
                                        <th rowspan="4"
                                            style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; border-top: 1px solid #8c8c8c !important;">
                                            Brand</th>
                                        <th rowspan="4"
                                            style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; border-top: 1px solid #8c8c8c !important;">
                                            Partial</th>
                                        <th rowspan="4"
                                            style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; border-top: 1px solid #8c8c8c !important;">
                                            Remaining</th>
                                        <th rowspan="4"
                                            style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; border-top: 1px solid #8c8c8c !important;">
                                            Remarks</th>
                                        <th style="font-size: .75rem; font-weight: bold; position: sticky; left: 1500px; background-color: #fff; border-top: 1px solid #8c8c8c !important; border-right: 5px solid #8c8c8c !important;">Item #</th>
                                    </tr>
                                    <tr>
                                        <th style="font-size: .75rem; font-weight: bold; position: sticky; left: 1500px; z-index: 1; background-color: #fff; border-right: 5px solid #8c8c8c !important;">QTY</th>
                                    </tr>
                                    <tr>
                                        <th rowspan="2"
                                            style="font-size: .75rem; font-weight: bold; background-color: #daeef3; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 1500px; z-index: 1; border-right: 5px solid #8c8c8c !important;">
                                            Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Items will be populated here via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="control-group">
                        <div class="controls" style="text-align: right; margin: 1rem;">
                            <input type="hidden" id="delete_draft_id" name="delete_draft_id">
                            <button type="button" class="btn" style="background-color: #8c8c8c; color: #fff; border-radius: 5px;" data-dismiss="modal"><i class="fas fa-times" style="margin-right: 5px;"></i> Close</button>
                            <button type="submit" name="save_changes" class="btn" style="background-color: #51A351; color: #fff; border-radius: 5px;" id="save-draft"><i class="fas fa-save" style="margin-right: 5px;"></i>SAVE CHANGES</button>
                        </div>
                    </div>

                </div>
            </div>


            <!-- Modal for Missing Components -->
            <div class="modal fade" id="missingComponentsModal" tabindex="-1"
                aria-labelledby="missingComponentsModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <button type="button" class="close" style="font-size: 30px;"
                            data-dismiss="modal">&times;</button>
                        <div class="modal-header">
                            <h5 class="modal-title" id="missingComponentsModalLabel">Missing Components</h5>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr class="bg-light">
                                            <th style="text-align: center;">SO Number</th>
                                            <th style="text-align: center;">Item Number</th>
                                            <th>Category</th>
                                            <th>Description</th>
                                            <th style="text-align: center;">Missing Quantity</th>
                                            <th>Remarks</th>
                                            <th style="text-align: center;">Date Reported</th>
                                            <th style="text-align: center;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="missing-items-data">
                                        <!-- Data will be loaded here via AJAX -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
    <!-- JQUERY CODES -->
        <script>
            $(document).ready(function() {

                var originalFormState = {};

                let handler = "./tsd/handler/handler.php";
                toDeleteDrafts = [];

                $('.nav-tabs a').click(function(e) {
                    e.preventDefault();
                    $(this).tab('show');
                    
                    // Hide all buttons first
                    // $('#generate-excel').hide();
                    $('#generate-addendum').hide();
                    // $('#save').hide();
                    $('#save-as-draft').hide();
                    $('#reported').hide();
                    
                    // Get the target tab from the clicked link
                    var targetTab = $(this).attr('href');
                    
                    // Show buttons based on active tab
                    if(targetTab === '#tab1') {
                        $('#generate-excel').show();
                        $('#save').show();
                        $('#reported').show();

                        // $('#warning-label').attr('style', 'margin-top: 1rem; color: red; font-weight: bold; font-size: 0.9rem;');
                    } 
                    else if(targetTab === '#tab5') {
                        $('#generate-excel').hide();
                        $('#save').show();
                        $('#save-as-draft').show();
                        $('#reported').show();

                        // $('#warning-label').attr('style', 'margin-top: 1rem; color: red; font-weight: bold; font-size: 0.9rem;');
                    }
                    else if(targetTab === '#tab3') {
                        $('#generate-excel').hide();
                        $('#save').hide();
                        $('#generate-addendum').show();
                        $('#reported').show();

                        // $('#warning-label').attr('style', 'display: none; margin-top: 1rem;');
                    } 
                    else if(targetTab === '#tab6') {
                        $('#generate-excel').hide();
                        $('#generate-addendum').hide();
                        $('#save').hide();
                        $('#save-as-draft').hide();
                        $('#reported').show();

                        // $('#warning-label').attr('style', 'display: none; margin-top: 1rem;');
                    } 
                    else if(targetTab === '#tab4') {
                        $('#generate-excel').hide();
                        $('#save').hide();
                        $('#save-as-draft').hide();
                        $('#reported').show();

                        // $('#warning-label').attr('style', 'display: none; margin-top: 1rem;');
                    }
                    else {
                        // For tab2 and tab4, only show reported
                        $('#reported').show();
                    }
                });
                
                // When SO number changes, So details will be fetched
                $('#text_so_number').change(function() {
                    let so_number = $(this).val();

                    // alert(so_number);

                    $.ajax({
                        url: handler,
                        type: 'POST',
                        data: {
                            so_number: so_number,
                            get_so_details: true
                        },
                        dataType: 'json',
                        success: function(response) {
                            // console.log(response);
                            if (response.success) {
                                // alert("Success");
                                $('#project_name').val(response.project_name);
                                $('#cust_name').val(response.cust_name);
                            } 
                            else {
                                alert('Sales order not found.');
                            }

                            var tbody = $('#final-items-table tbody');
                            tbody.empty();

                            var partialTbody1 = $('#p-items-table tbody');
                            partialTbody1.empty();

                            // Process Addendum Items (tab3)
                            var addendumTbody = $('#tab3 tbody');
                            addendumTbody.empty();
                            
                            var draftsTBody = $('#drafts-table tbody');
                            draftsTBody.empty();

                            var batchTbody = $('#partial-batches-table tbody');
                            batchTbody.empty();

                            var disapprovedBatchTbody = $('#disapproved-batches-table tbody');
                            disapprovedBatchTbody.empty();

                            var panelNames = [];
                            var itemNumbers = [];
                            var itemPanelMap = {};
                            var matrix = {};
                            var addendumData = response.addendums || {};

                            // First pass: collect and organize data
                            response.items.forEach(function (item) {
                                var key = item.boc_type + '|' +
                                    item.boc_model + '|' +
                                    item.boc_ord_code + '|' +
                                    item.boc_description + '|' +
                                    item.boc_brand + '|' +
                                    item.boc_remarks + '|' + // added by jowee
                                    item.so_number + '|' + // added by jowee
                                    item.prject_name + '|' + // added by jowee
                                    item.cust_name + '|' + // added by jowee
                                    item.current_status; // added by jowee

                                // Initialize matrix entry if not exists
                                if (!matrix[key]) {
                                    matrix[key] = {
                                        id: item.id,
                                        partial: 0, // added by jowee
                                        type: item.boc_type,
                                        model: item.boc_model,
                                        ord_code: item.boc_ord_code,
                                        description: item.boc_description,
                                        brand: item.boc_brand,
                                        remarks: item.boc_remarks, // added by jowee
                                        so_number: item.so_number, // added by jowee
                                        project_name: item.prject_name, // added by jowee
                                        cust_name: item.cust_name, // added by jowee
                                        current_status: item.current_status, // added by jowee
                                        qty: item.boc_qty,
                                        items: {},
                                        panels: {}
                                    };
                                }

                                matrix[key].partial += item.comp_partial_qty;

                                // Track unique item numbers and panel names
                                if (!itemNumbers.includes(item.boc_item_no)) {
                                    itemNumbers.push(item.boc_item_no);
                                    itemPanelMap[item.boc_item_no] = item.boc_panel_name;
                                }
                                if (!panelNames.includes(item.boc_panel_name)) {
                                    panelNames.push(item.boc_panel_name);
                                }

                                // Create a unique key for this item and panel combination
                                var itemPanelKey = item.boc_item_no + '|' + item.boc_panel_name;

                                // Sum up initial quantities for same items in same panel before multiplication
                                if (!matrix[key].items[itemPanelKey]) {
                                    matrix[key].items[itemPanelKey] = {
                                        item_no: item.boc_item_no,
                                        qty: item.boc_qty,
                                        panel: item.boc_panel_name,
                                        initial_qty: item.boc_item_qty,
                                        comp_partial_qty: item.comp_partial_qty,
                                        grouped_items: [item]
                                    };

                                    // Store the original quantity from latest addendum if available
                                    if (addendumData[item.id]) {
                                        matrix[key].items[itemPanelKey].orig_qty = addendumData[item.id].boc_orig_qty;
                                        matrix[key].items[itemPanelKey].diff_qty = addendumData[item.id].boc_dif_qty;
                                    } else {
                                        // If no addendum exists, current quantity is the original
                                        matrix[key].items[itemPanelKey].orig_qty = item.boc_item_qty;
                                        matrix[key].items[itemPanelKey].diff_qty = 0;
                                    }
                                } else {
                                    // Add to existing initial quantity
                                    matrix[key].items[itemPanelKey].initial_qty += item.boc_item_qty;
                                    matrix[key].items[itemPanelKey].grouped_items.push(item);

                                    matrix[key].items[itemPanelKey].comp_partial_qty += item.comp_partial_qty;

                                    // Update with addendum data if available
                                    if (addendumData[item.id]) {
                                        matrix[key].items[itemPanelKey].orig_qty =
                                            (matrix[key].items[itemPanelKey].orig_qty || 0) + addendumData[item.id].boc_orig_qty;
                                        matrix[key].items[itemPanelKey].diff_qty =
                                            (matrix[key].items[itemPanelKey].diff_qty || 0) + addendumData[item.id].boc_dif_qty;
                                    } else {
                                        matrix[key].items[itemPanelKey].orig_qty =
                                            (matrix[key].items[itemPanelKey].orig_qty || 0) + item.boc_item_qty;
                                    }
                                }

                                // Calculate final quantity after grouping
                                matrix[key].items[itemPanelKey].calculated_qty =
                                    matrix[key].items[itemPanelKey].initial_qty *
                                    matrix[key].items[itemPanelKey].qty;

                                matrix[key].items[itemPanelKey].calculated_partial_qty =
                                    matrix[key].items[itemPanelKey].comp_partial_qty *
                                    matrix[key].items[itemPanelKey].qty;

                                // Update panel totals with new calculated quantity
                                matrix[key].panels[item.boc_panel_name] =
                                    matrix[key].items[itemPanelKey].calculated_qty;

                                // Update panel totals with accumulated comp_partial_qty
                                matrix[key].panels[item.boc_panel_name + '_comp_partial'] =
                                    matrix[key].items[itemPanelKey].calculated_partial_qty;
                            });

                            // Rest of your existing code for sorting and rendering remains the same
                            itemNumbers.sort(function (a, b) {
                                return parseInt(a) - parseInt(b);
                            });

                            var sortedMatrix = Object.values(matrix).sort(function (a, b) {
                                const typeOrder = ['VCB', 'ACB', 'MCCB', 'MCB'];
                                const aIndex = typeOrder.indexOf(a.type);
                                const bIndex = typeOrder.indexOf(b.type);
                                if (aIndex !== -1 && bIndex !== -1) return aIndex - bIndex;
                                if (aIndex !== -1) return -1;
                                if (bIndex !== -1) return 1;
                                return a.type.localeCompare(b.type);
                            });

                            // Sort panel names based on the sorted item numbers
                            panelNames = itemNumbers.map(function (itemNo) {
                                return itemPanelMap[itemNo];
                            });

                            // Remove duplicates while preserving order
                            panelNames = [...new Set(panelNames)];

                            // Render the table
                            let hasNonZeroStatus = false;
                            var rowNum = 1;
                            sortedMatrix.forEach(function (item) {
                                // Calculate row total
                                var rowTotal = Object.values(item.items).reduce((sum, itemData) =>
                                    sum + itemData.calculated_qty, 0);

                                // var total_remaining = rowTotal - item.partial;
                                var total_remaining = rowTotal - item.partial;

                                // Create row HTML
                                var rowHtml = `<tr 
                                    data-id="${item.id}"
                                    data-orig-type="${item.type}"
                                    data-orig-model="${item.model}"
                                    data-orig-ord-code="${item.ord_code}"
                                    data-orig-description="${item.description}"
                                    data-orig-brand="${item.brand}"
                                    data-orig-remaining="${total_remaining}"
                                    data-orig-partial="${item.partial}"
                                    data-current-status="${item.current_status}">
                                    <td style="width: 30px; text-align: center; vertical-align: middle;">
                                        <button class="btn btn-sm delete-row-btn ml-2" style="margin-left: 5px; background: transparent; border: none; ${![0, 3, 5, 6].includes(item.current_status) || (item.current_status === 3 && total_remaining === 0) ? 'pointer-events: none; opacity: 0.7;' : ''}" data-item-id="${item.id}">
                                            <i class="fas fa-trash" style="color: red;"></i>
                                        </button>
                                    </td>
                                    <td style="width: 30px; text-align: center; vertical-align: middle;">
                                        <input type="checkbox" class="item-checkbox" data-item-id="${item.id}">
                                    </td>
                                    <td style="text-align: center; vertical-align: middle;">${rowNum++}</td>
                                    <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="type-list">${item.type}</td>
                                    <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="model-list">${item.model}</td>
                                    <td style="text-align: center; vertical-align: middle;" contenteditable="false">${item.ord_code}</td>  
                                    <td style="text-align: center; vertical-align: middle; font-size: 15px;" contenteditable="false" list="description-list">${formatDescription(item.description)}</td>
                                    <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="brand-list">${item.brand}</td>
                                    <td style="text-align: center; vertical-align: middle;" contenteditable="false">${item.partial}</td>  
                                    <td style="text-align: center; vertical-align: middle;" contenteditable="false">${total_remaining}</td>
                                    <td style="font-size: .75rem; font-weight: bold; background-color: #daeef3; text-align: center; vertical-align: middle;">${rowTotal}</td>`;

                                // Add columns for each item number
                                itemNumbers.forEach(function (itemNo) {
                                    // Find the calculated qty for this item number
                                    var columnValue = '';
                                    Object.values(item.items).forEach(function (itemData) {
                                        if (itemData.item_no === itemNo) {
                                            columnValue = itemData.calculated_qty;
                                        }
                                    });
                                    rowHtml += `<td style="text-align: center; vertical-align: middle;">${columnValue === '0' ? '' : columnValue}</td>`;
                                });

                                // // Highlight the row yellow if the current-status is not equal to 0 and 4
                                // if (item.current_status !== 0 && item.current_status !== 3) { //  && item.current_status !== 4
                                //     hasNonZeroStatus = true;
                                //     // Use a more sophisticated approach to append background-color to existing styles
                                //     rowHtml = rowHtml.replace(/style="([^"]*)"/g, function(match, existingStyles) {
                                //         // Check if background-color already exists in the style
                                //         if (existingStyles.includes('background-color:')) {
                                //             // Replace existing background-color with yellow
                                //             return 'style="' + existingStyles.replace(/background-color:\s*[^;]+;?/, 'background-color: #83d9f5ff;') + '"' + ' title="Unable to edit or delete this data due to it is for checking and approving"';
                                //         } else {
                                //             // Append background-color: yellow to existing styles
                                //             return 'style="' + existingStyles + (existingStyles.endsWith(';') ? '' : ';') + ' background-color: #83d9f5ff;"' + ' title="Unable to edit or delete this data due to it is for checking and approving"';
                                //         }
                                //     });
                                // } else if (total_remaining === 0) {
                                //     hasNonZeroStatus = true;
                                //     // Use a more sophisticated approach to append background-color to existing styles
                                //     rowHtml = rowHtml.replace(/style="([^"]*)"/g, function(match, existingStyles) {
                                //         // Check if background-color already exists in the style
                                //         if (existingStyles.includes('background-color:')) {
                                //             // Replace existing background-color with yellow
                                //             return 'style="' + existingStyles.replace(/background-color:\s*[^;]+;?/, 'background-color: #83f59cff;') + '"' + ' title="Unable to edit or delete this data due it is already completed and approved"';
                                //         } else {
                                //             // Append background-color: yellow to existing styles
                                //             return 'style="' + existingStyles + (existingStyles.endsWith(';') ? '' : ';') + ' background-color: #83f59cff;"' + ' title="Unable to edit or delete this data due it is already completed and approved"';
                                //         }
                                //     });
                                // }

                                // working na colors
                                // Highlight the row yellow if the current-status is not equal to 0 and 4
                                if (item.current_status !== 0 && item.current_status !== 3) { //  && item.current_status !== 4
                                    if (item.current_status === 5 || item.current_status === 6) {
                                        // hasNonZeroStatus = true;
                                        // Use a more sophisticated approach to append background-color to existing styles
                                        rowHtml = rowHtml.replace(/style="([^"]*)"/g, function(match, existingStyles) {
                                            // Check if background-color already exists in the style
                                            if (existingStyles.includes('background-color:')) {
                                                // Replace existing background-color with yellow
                                                return 'style="' + existingStyles.replace(/background-color:\s*[^;]+;?/, 'background-color: #f58383ff;') + '"' + ' title="Rejected / Disapproved Components: Users can now edit or delete these components."';
                                            } else {
                                                // Append background-color: yellow to existing styles
                                                return 'style="' + existingStyles + (existingStyles.endsWith(';') ? '' : ';') + ' background-color: #f58383ff;"' + ' title="Rejected / Disapproved Components: Users can now edit or delete these components."';
                                            }
                                        });
                                    } else {
                                        hasNonZeroStatus = true;
                                    // Use a more sophisticated approach to append background-color to existing styles
                                        rowHtml = rowHtml.replace(/style="([^"]*)"/g, function(match, existingStyles) {
                                            // Check if background-color already exists in the style
                                            if (existingStyles.includes('background-color:')) {
                                                // Replace existing background-color with yellow
                                                return 'style="' + existingStyles.replace(/background-color:\s*[^;]+;?/, 'background-color: #83d9f5ff;') + '"' + ' title="for Checking / for Approval Components: Users are not allowed to edit or delete these components."';
                                            } else {
                                                // Append background-color: yellow to existing styles
                                                return 'style="' + existingStyles + (existingStyles.endsWith(';') ? '' : ';') + ' background-color: #83d9f5ff;"' + ' title="for Checking / for Approval Components: Users are not allowed to edit or delete these components."';
                                            }
                                        });
                                    }
                                } else if (item.current_status === 3 && total_remaining === 0) {
                                    hasNonZeroStatus = true;
                                    // Use a more sophisticated approach to append background-color to existing styles
                                    rowHtml = rowHtml.replace(/style="([^"]*)"/g, function(match, existingStyles) {
                                        // Check if background-color already exists in the style
                                        if (existingStyles.includes('background-color:')) {
                                            // Replace existing background-color with yellow
                                            return 'style="' + existingStyles.replace(/background-color:\s*[^;]+;?/, 'background-color: #5be278ff;') + '"' + ' title="Completed and Approved Components: Users are not allowed to edit or delete these components."';
                                        } else {
                                            // Append background-color: yellow to existing styles
                                            return 'style="' + existingStyles + (existingStyles.endsWith(';') ? '' : ';') + ' background-color: #83f59cff;"' + ' title="Completed and Approved Components: Users are not allowed to edit or delete these components."';
                                        }
                                    });
                                }

                                rowHtml += '</tr>';
                                tbody.append(rowHtml);
                            });

                            // ====================================================================================================================================================

                            // Render the table for partial-items-table
                            let hasNonZeroStatusPartial = false;

                            var partialRowNum1 = 1;
                            sortedMatrix.forEach(function (item) {
                                // Calculate row total
                                var rowTotal = Object.values(item.items).reduce((sum, itemData) =>
                                    sum + itemData.calculated_qty, 0);

                                // Calculate total partial (using calculated_partial_qty)
                                var totalPartial = Object.values(item.items).reduce((sum, itemData) =>
                                    sum + (itemData.comp_partial_qty || 0), 0);

                                var total_remaining = rowTotal - totalPartial;

                                var final_remarks = item.remarks ? item.remarks : '';

                                // Create row HTML
                                var rowHtml1 = `<tr 
                                    data-id="${item.id}"
                                    data-orig-type="${item.type}"
                                    data-orig-model="${item.model}"
                                    data-orig-ord-code="${item.ord_code}"
                                    data-orig-description="${item.description}"
                                    data-orig-brand="${item.brand}"
                                    data-orig-remaining="${total_remaining}"
                                    data-orig-partial="${totalPartial}"
                                    data-orig-remarks="${item.remarks}"
                                    data-current-status="${item.current_status}">
                                    <td style="width: 30px; text-align: center; vertical-align: middle;">
                                        <input type="checkbox"
                                        class="${![0, 3, 5, 6].includes(item.current_status) || (item.current_status === 3 && total_remaining === 0) ? 'item-checkbox-disabled' : 'item-checkbox-partial'}"
                                        data-item-id="${item.id}" data-current-status="${item.current_status}"
                                        style="${![0, 3, 5, 6].includes(item.current_status) || (item.current_status === 3 && total_remaining === 0) ? 'pointer-events: none; opacity: 0.7;' : ''}"
                                        ${![0, 3, 5, 6].includes(item.current_status) || (item.current_status === 3 && total_remaining === 0) ? 'disabled' : ''}>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle;">${partialRowNum1++}</td>
                                    <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="type-list">${item.type}</td>
                                    <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="model-list">${item.model}</td>
                                    <td style="text-align: center; vertical-align: middle;" contenteditable="false">${item.ord_code}</td>  
                                    <td style="vertical-align: middle;" contenteditable="false" list="description-list">
                                        ${item.description.split('- ').map((desc, idx) => idx === 0 ? desc : '<br>' + desc).join('')}
                                    </td>
                                    <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="brand-list">${item.brand}</td>
                                    <td style="text-align: center; vertical-align: middle;" contenteditable="false";>${totalPartial}</td>  
                                    <td style="text-align: center; vertical-align: middle;" contenteditable="false">${total_remaining}</td>
                                    <td style="text-align: center; vertical-align: middle;" contenteditable="false">${![0, 3, 5, 6].includes(item.current_status) || (item.current_status === 3 && total_remaining === 0) ? final_remarks : ''}</td>
                                    <td style="font-size: .75rem; font-weight: bold; background-color: #daeef3; text-align: center; vertical-align: middle;">${rowTotal}</td>`;

                                // ETO YUNG VALUES/NUMBERS NG ITEM AT QTY 
                                // Add columns for each item number
                                itemNumbers.forEach(function (itemNo) {
                                    // Find the calculated qty for this item number
                                    var columnValue = '';
                                    var partialValue = '';

                                    var initialValue = '';
                                    var productValue = '';
                                    Object.values(item.items).forEach(function (itemData) {
                                        if (itemData.item_no === itemNo) {
                                            columnValue = itemData.calculated_qty;
                                            initialValue = itemData.initial_qty;
                                            partialValue = itemData.comp_partial_qty || 0; // Use calculated_partial_qty
                                            productValue = itemData.calculated_partial_qty || 0;
                                        }
                                    });
                                    
                                    rowHtml1 += `<td class="item-qty" style="text-align: center; vertical-align: middle;" data-original="${initialValue}">${columnValue}</td>`;
                                    rowHtml1 += `<td style="background-color: #f2f2f2; text-align: center; vertical-align: middle;" title="Add partial components to this item" class="partial-qty" data-original="${columnValue === '' ? '' : partialValue}" data-item-no="${itemNo}" data-initial-qty="${initialValue}">${columnValue === '' ? '' : partialValue}</td>`;
                                });

                                // // Highlight the row yellow if the current-status is not equal to 0 and 4
                                // if (item.current_status !== 0 && item.current_status !== 3) { //  && item.current_status !== 4
                                //     hasNonZeroStatusPartial = true;
                                //     // Use a more sophisticated approach to append background-color to existing styles
                                //     rowHtml1 = rowHtml1.replace(/style="([^"]*)"/g, function(match, existingStyles) {
                                //         // Check if background-color already exists in the style
                                //         if (existingStyles.includes('background-color:')) {
                                //             // Replace existing background-color with yellow
                                //             return 'style="' + existingStyles.replace(/background-color:\s*[^;]+;?/, 'background-color: #83d9f5ff;') + '"' + ' title="Unable to edit or delete this data due to it is for checking and approving"';
                                //         } else {
                                //             // Append background-color: yellow to existing styles
                                //             return 'style="' + existingStyles + (existingStyles.endsWith(';') ? '' : ';') + ' background-color: #83d9f5ff;"' + ' title="Unable to edit or delete this data due to it is for checking and approving"';
                                //         }
                                //     });
                                    
                                // } else if (total_remaining === 0) {
                                //     hasNonZeroStatus = true;
                                //     // Use a more sophisticated approach to append background-color to existing styles
                                //     rowHtml1 = rowHtml1.replace(/style="([^"]*)"/g, function(match, existingStyles) {
                                //         // Check if background-color already exists in the style
                                //         if (existingStyles.includes('background-color:')) {
                                //             // Replace existing background-color with yellow
                                //             return 'style="' + existingStyles.replace(/background-color:\s*[^;]+;?/, 'background-color: #83d9f5ff;') + '"' + ' title="Unable to edit or delete this data due it is already completed and approved"';
                                //         } else {
                                //             // Append background-color: yellow to existing styles
                                //             return 'style="' + existingStyles + (existingStyles.endsWith(';') ? '' : ';') + ' background-color: #83d9f5ff;"' + ' title="Unable to edit or delete this data due it is already completed and approved"';
                                //         }
                                //     });
                                // }

                                // Highlight the row yellow if the current-status is not equal to 0 and 4
                                if (item.current_status !== 0 && item.current_status !== 3) { //  && item.current_status !== 4
                                    if (item.current_status === 5 || item.current_status === 6) {
                                        // hasNonZeroStatus = true;
                                        // Use a more sophisticated approach to append background-color to existing styles
                                        rowHtml1 = rowHtml1.replace(/style="([^"]*)"/g, function(match, existingStyles) {
                                            // Check if background-color already exists in the style
                                            if (existingStyles.includes('background-color:')) {
                                                // Replace existing background-color with yellow
                                                return 'style="' + existingStyles.replace(/background-color:\s*[^;]+;?/, 'background-color: #f89696ff;') + '"' + ' title="Rejected / Disapproved Components: Users can now edit or delete these components."';
                                            } else {
                                                // Append background-color: yellow to existing styles
                                                return 'style="' + existingStyles + (existingStyles.endsWith(';') ? '' : ';') + ' background-color: #f89696ff;"' + ' title="Rejected / Disapproved Components: Users can now edit or delete these components."';
                                            }
                                        });
                                    } else {
                                        hasNonZeroStatus = true;
                                    // Use a more sophisticated approach to append background-color to existing styles
                                        rowHtml1 = rowHtml1.replace(/style="([^"]*)"/g, function(match, existingStyles) {
                                            // Check if background-color already exists in the style
                                            if (existingStyles.includes('background-color:')) {
                                                // Replace existing background-color with yellow
                                                return 'style="' + existingStyles.replace(/background-color:\s*[^;]+;?/, 'background-color: #83d9f5ff;') + '"' + ' title="for Checking / for Approval Components: Users are not allowed to edit or delete these components."';
                                            } else {
                                                // Append background-color: yellow to existing styles
                                                return 'style="' + existingStyles + (existingStyles.endsWith(';') ? '' : ';') + ' background-color: #83d9f5ff;"' + ' title="for Checking / for Approval Components: Users are not allowed to edit or delete these components."';
                                            }
                                        });
                                    }
                                } else if (item.current_status === 3 && total_remaining === 0) {
                                    hasNonZeroStatus = true;
                                    // Use a more sophisticated approach to append background-color to existing styles
                                    rowHtml1 = rowHtml1.replace(/style="([^"]*)"/g, function(match, existingStyles) {
                                        // Check if background-color already exists in the style
                                        if (existingStyles.includes('background-color:')) {
                                            // Replace existing background-color with yellow
                                            return 'style="' + existingStyles.replace(/background-color:\s*[^;]+;?/, 'background-color: #5be278ff;') + '"' + ' title="Completed and Approved Components: Users are not allowed to edit or delete these components."';
                                        } else {
                                            // Append background-color: yellow to existing styles
                                            return 'style="' + existingStyles + (existingStyles.endsWith(';') ? '' : ';') + ' background-color: #83f59cff;"' + ' title="Completed and Approved Components: Users are not allowed to edit or delete these components."';
                                        }
                                    });
                                }

                                rowHtml1 += '</tr>';
                                partialTbody1.append(rowHtml1);
                            });
                            
                            function updateWarningLabel() {
                                let activeTab = $('.nav-tabs .active a').attr('href');

                                if (
                                    (hasNonZeroStatus || hasNonZeroStatusPartial) &&
                                    (activeTab === '#tab1' || activeTab === '#tab5')
                                ) {
                                    $('#warning-label')
                                        .show()
                                        .css({
                                            color: 'red',
                                            'font-weight': 'bold',
                                            'font-size': '0.9rem',
                                            'margin-top': '1rem',
                                            'font-style': 'italic'
                                        })
                                        .text('Note: Highlighted rows indicate different statuses. Hover over a row to view its meaning.');
                                } else {
                                    $('#warning-label').hide();
                                }
                            }

                            // Call once after rendering both tables
                            updateWarningLabel();

                            // Also re-run when the user switches tabs
                            $('.nav-tabs a').on('shown.bs.tab', function () {
                                updateWarningLabel();
                            });

                            $.ajax({
                                url: handler,
                                type: 'POST',
                                data: { action: 'get_recomm' },
                                dataType: 'json',
                                success: function (response) {
                                    // Create a datalist with brand
                                    var brandListHtml = '<datalist id="brand-list">';
                                    response.brands.forEach(function (brand) {
                                        brandListHtml += `<option value="${brand.brand_name}">`;
                                    });
                                    brandListHtml += '</datalist>';

                                    // Create a datalist with type
                                    var typeListHtml = '<datalist id="type-list">';
                                    response.types.forEach(function (type) {
                                        typeListHtml += `<option value="${type.type_name}">`;
                                    });
                                    typeListHtml += '</datalist>';

                                    // Create a datalist with model
                                    var modelListHtml = '<datalist id="model-list">';
                                    response.models.forEach(function (model) {
                                        modelListHtml += `<option value="${model.model_name}">`;
                                    });
                                    modelListHtml += '</datalist>';

                                    // Create a datalist with description
                                    var descriptionListHtml = '<datalist id="description-list">';
                                    response.descriptions.forEach(function (description) {
                                        descriptionListHtml += `<option value="${description.desc_name}">`;
                                    });
                                    descriptionListHtml += '</datalist>';

                                    // Append the datalists to the body if they don't exist
                                    if ($('#brand-list').length === 0) {
                                        $('body').append(brandListHtml);
                                    }
                                    if ($('#type-list').length === 0) {
                                        $('body').append(typeListHtml);
                                    }
                                    if ($('#model-list').length === 0) {
                                        $('body').append(modelListHtml);
                                    }
                                    if ($('#description-list').length === 0) {
                                        $('body').append(descriptionListHtml);
                                    }

                                    // ORIGINAL
                                    // Make specific columns editable for final-items-table
                                    // $('#final-items-table tbody tr').each(function () {
                                    //     var $row = $(this);
                                    //     var currentStatus = $row.data('current-status'); // Get the current_status from data attribute
                                    //     var remaining = $row.data('remaining');
                                    //     var remainingStatus = (remaining === 0);
                                        
                                    //     // Select only Type, Model, Description, and Brand columns
                                    //     var editableColumns = [2, 3, 4, 5, 6, 7, 9]; // Column indices (0-based)

                                    //     var isEditable = (currentStatus === 0 || currentStatus === 3 || currentStatus === 5 || currentStatus === 6);

                                    //     $(this).find('td').each(function (index) {
                                    //         // Check if this is an editable column AND current_status is 0 and 3
                                    //         if (editableColumns.includes(index)) {
                                    //             if (isEditable || remainingStatus) {
                                    //                 var currentText = $(this).text().trim();

                                    //                 // Handle Type column (index 3)
                                    //                 if (index === 3) { // Type column
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}" 
                                    //                         class="form-control" 
                                    //                         list="type-list"
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                     >
                                    //                 `);
                                    //                 } else if (index === 7) { // Brand column
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}" 
                                    //                         class="form-control" 
                                    //                         list="brand-list"
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                     >
                                    //                 `);
                                    //                 } else if (index === 4) { // Model column
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}"
                                    //                         class="form-control"
                                    //                         list="model-list"
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                     >
                                    //                 `);
                                    //                 } else if (index === 6) { // Description column
                                    //                     var descriptions = currentText.split('- ').filter(Boolean);
                                    //                     var descriptionHtml = '';
                                    //                     descriptions.forEach(description => {
                                    //                         descriptionHtml += `
                                    //                             <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                                 <textarea
                                    //                                     class="form-control original-description"
                                    //                                     id="original-description"
                                    //                                     style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                    //                                     title="Left click on the mouse then press enter to add a new description"
                                    //                                     rows="3"
                                    //                                     readonly
                                    //                                 >${description}</textarea>

                                    //                                 <span class="remove-current-description-btn" style="cursor: pointer; margin-left: 10px; display: none;">
                                    //                                     <i class="fas fa-minus-circle text-danger"></i>
                                    //                                 </span>
                                                                    
                                    //                             </div>
                                    //                         `;
                                    //                     });
                                    //                     $(this).html(`
                                    //                         <div class="description-container">
                                    //                             <div class="original-description-wrapper">
                                    //                                 ${descriptionHtml}
                                    //                             </div>
                                    //                             <div class="additional-descriptions-wrapper">
                                    //                                 <!-- Additional description fields will be added here -->
                                    //                             </div>
                                    //                         </div>
                                    //                     `);
                                                    
                                    //                 } else if (index === 9) { // Remaining column
                                    //                     $(this).html(`
                                    //                     <div class="partial-container">
                                    //                         <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                             <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                    //                         </div>
                                    //                     </div>
                                    //                 `);
                                    //                 } else if (index === 10) { // Total column
                                    //                     $(this).html(`
                                    //                     <div class="partial-container">
                                    //                         <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                             <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                    //                         </div>
                                    //                     </div>
                                    //                 `);
                                    //                 } else {
                                    //                     // For other editable columns
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}" 
                                    //                         class="form-control" 
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                     >
                                    //                 `);
                                    //                 }
                                    //             }
                                    //         }
                                    //         // If current_status is not 0 or 3, keep cells as non-editable (just text)
                                    //         else if (editableColumns.includes(index)) {
                                    //             if (!isEditable || !remainingStatus) {
                                    //                 // Make sure the cell stays as plain text and is not editable
                                    //                 $(this).attr('contenteditable', 'false');
                                    //                 $(this).css({
                                    //                     'cursor': 'not-allowed'
                                    //                     // 'background-color': '#83d9f5ff',
                                    //                 });
                                    //                 $(this).prop('title', 'Unable to edit this row, it is pending for checking and approval.');

                                    //                 var currentText = $(this).text().trim();

                                    //                 // Handle Type column (index 3)
                                    //                 if (index === 3) { // Type column
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}" 
                                    //                         class="form-control" 
                                    //                         list="type-list"
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                         readonly
                                    //                         disabled
                                    //                     >
                                    //                 `);
                                    //                 } else if (index === 7) { // Brand column
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}" 
                                    //                         class="form-control" 
                                    //                         list="brand-list"
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                         readonly
                                    //                         disabled
                                    //                     >
                                    //                 `);

                                    //                 } else if (index === 4) { // Model column
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}"
                                    //                         class="form-control"
                                    //                         list="model-list"
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                         readonly
                                    //                         disabled
                                    //                     >
                                    //                 `);

                                    //                 } else if (index === 6) { // Description column
                                    //                     var descriptions = currentText.split('- ').filter(Boolean);
                                    //                     var descriptionHtml = '';
                                    //                     descriptions.forEach(description => {
                                    //                         descriptionHtml += `
                                    //                             <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                                 <textarea
                                    //                                     class="form-control original-description"
                                    //                                     id="original-description"
                                    //                                     style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                    //                                     title="Left click on the mouse then press enter to add a new description"
                                    //                                     rows="3"
                                    //                                     readonly
                                    //                                 >${description}</textarea>
                                                                    
                                    //                             </div>
                                    //                         `;
                                    //                     });
                                                    
                                    //                 } else if (index === 9) { // Remaining column
                                    //                     $(this).html(`
                                    //                     <div class="partial-container">
                                    //                         <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                             <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                    //                         </div>
                                    //                     </div>
                                    //                 `);
                                                    
                                    //                 } else if (index === 10) { // Total column
                                    //                     $(this).html(`
                                    //                     <div class="partial-container">
                                    //                         <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                             <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                    //                         </div>
                                    //                     </div>
                                    //                 `);
                                                    
                                    //                 } else {
                                    //                     // For other editable columns
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}" 
                                    //                         class="form-control" 
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                         readonly
                                    //                         disabled
                                    //                     >
                                    //                 `);
                                    //                 }
                                    //             }
                                    //         }

                                    //         // Make cells from column 11 onwards editable (quantity columns) ONLY if current_status is 0
                                    //         if (index >= 11) {
                                    //             if (isEditable || remainingStatus) {
                                    //                 var currentText = $(this).text().trim();
                                    //                     $(this).html(`
                                    //                     <input type="number" 
                                    //                         id="item-qty"
                                    //                         value="${currentText == 0 ? '' : currentText}" 
                                    //                         class="form-control quantity-input" 
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                         min="0"
                                    //                         data-original="${currentText}"
                                    //                     >
                                    //                 `);
                                    //             }
                                    //         }
                                    //         // If current_status is not 0, make quantity columns read-only
                                    //         else if (index >= 11) {
                                    //             if (!isEditable || !remainingStatus) {
                                    //                 var currentText = $(this).text().trim();
                                    //                 $(this).html(`
                                    //                     <input type="number" 
                                    //                         value="${currentText == 0 ? '' : currentText}" 
                                    //                         class="form-control" 
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;
                                    //                         color: #666;
                                    //                         cursor: not-allowed;"
                                    //                         readonly
                                    //                         disabled
                                    //                     >
                                    //                 `);
                                    //             }
                                    //         }
                                    //     });

                                    //     var $noColumn = $row.find('td:nth-child(0)');
                                        
                                    //     // Add keypress event for special character prevention
                                    //     $(this).find('input.quantity-input').on('keypress', function (e) {
                                    //         var char = String.fromCharCode(e.which);
                                    //         if (char === '+' || char === '-') {
                                    //             e.preventDefault(); // Prevent the character from being entered
                                    //             Swal.fire({
                                    //                 title: 'Invalid Quantity!',
                                    //                 text: 'Value cannot contain special characters like - or +',
                                    //                 icon: 'info',
                                    //                 confirmButtonText: 'OK'
                                    //             });
                                    //             return false;
                                    //         }
                                    //     });

                                    //     // Add keydown event to trigger validation on Enter key
                                    //     $(this).find('input.quantity-input').on('keydown', function (e) {
                                    //         if (e.which === 13 || e.keyCode === 13) { // Enter key
                                    //             e.preventDefault(); // Prevent default Enter behavior
                                                
                                    //             var $input = $(this);
                                    //             var initialValue = $input.data('original');
                                    //             var currentValue = $input.val();
                                                
                                    //             // Get the column index
                                    //             var columnIndex = $input.closest('td').index();
                                                
                                    //             var secondRowHeaders = $('#final-items-table thead tr:nth-child(2) th');
                                    //             var qtyText = secondRowHeaders.eq(columnIndex - 10).text().trim();

                                    //             // Only validate if there's a value entered
                                    //             if (currentValue.trim() !== '') {
                                    //                 var numericValue = parseInt(currentValue);
                                                    
                                    //                 // Check for special characters (backup check)
                                    //                 if (/[+-]/.test(currentValue)) {
                                    //                     Swal.fire({
                                    //                         title: 'Invalid Quantity!',
                                    //                         text: 'Value cannot contain special characters like - or +',
                                    //                         icon: 'info',
                                    //                         confirmButtonText: 'OK'
                                    //                     });
                                    //                     $input.val(initialValue);
                                    //                     return;
                                    //                 }

                                    //                 // Check divisibility
                                    //                 if (!isNaN(numericValue) && numericValue % parseInt(qtyText) !== 0) {
                                    //                     Swal.fire({
                                    //                         title: 'Invalid Quantity!',
                                    //                         text: 'Value must be divisible by ' + qtyText,
                                    //                         icon: 'info',
                                    //                         confirmButtonText: 'OK'
                                    //                     });
                                    //                     $input.val(initialValue);
                                    //                 }
                                    //             }
                                    //         }
                                    //     });

                                    //     $(this).find('input.quantity-input').on('blur', function () {
                                    //         var $input = $(this);
                                    //         var initialValue = $input.data('original');
                                    //         var currentValue = $input.val();
                                            
                                    //         // Get the column index
                                    //         var columnIndex = $(this).closest('td').index();
                                            
                                    //         var secondRowHeaders = $('#final-items-table thead tr:nth-child(2) th');

                                    //         var qtyText = secondRowHeaders.eq(columnIndex - 10).text().trim();
                                            
                                    //         // alert('Changed from ' + initialValue + ' to ' + newValue + ' for: ' + qtyText);

                                    //         // Only validate if there's a value entered
                                    //         if (currentValue.trim() !== '') {
                                    //             var numericValue = parseInt(currentValue);
                                                
                                    //             // Check for special characters (backup check)
                                    //             if (/[+-]/.test(currentValue)) {
                                    //                 Swal.fire({
                                    //                     title: 'Invalid Quantity!',
                                    //                     text: 'Value cannot contain special characters like - or +',
                                    //                     icon: 'info',
                                    //                     confirmButtonText: 'OK'
                                    //                 });
                                    //                 $input.val(initialValue);
                                    //                 return;
                                    //             }

                                    //             // Check divisibility
                                    //             if (!isNaN(numericValue) && numericValue % parseInt(qtyText) !== 0) {
                                    //                 Swal.fire({
                                    //                     title: 'Invalid Quantity!',
                                    //                     text: 'Value must be divisible by ' + qtyText,
                                    //                     icon: 'info',
                                    //                     confirmButtonText: 'OK'
                                    //                 });
                                    //                 $input.val(initialValue);
                                    //             }
                                    //         }
                                    //     });

                                    //     // Add paste event handling
                                    //     $(this).find('input.quantity-input').on('paste', function () {
                                    //         var $input = $(this);
                                    //         var initialValue = $input.data('original');

                                    //         setTimeout(function() {
                                    //             var currentValue = $input.val();
                                                
                                    //             // Check for special characters in pasted content
                                    //             if (/[+-]/.test(currentValue)) {
                                    //                 Swal.fire({
                                    //                     title: 'Invalid Quantity!',
                                    //                     text: 'Value cannot contain special characters like - or +',
                                    //                     icon: 'info',
                                    //                     confirmButtonText: 'OK'
                                    //                 });
                                    //                 $input.val(initialValue);
                                    //             }
                                    //         }, 10);
                                    //     });

                                    //     // delete button functionality
                                    //     $row.find('.delete-row-btn').click(function () {
                                    //         var $currentRow = $(this).closest('tr');
                                    //         var rowId = $currentRow.data('id');
                                    //         console.log('Row ID:', rowId);


                                    //         // SweetAlert confirmation
                                    //         Swal.fire({
                                    //             title: 'Do you want to delete the selected item?',
                                    //             icon: 'warning',
                                    //             showCancelButton: true,
                                    //             confirmButtonColor: '#3085d6',
                                    //             cancelButtonColor: '#d33',
                                    //             confirmButtonText: 'Yes'
                                    //         }).then((result) => {
                                    //             if (result.isConfirmed) {
                                    //                 // AJAX call to delete the item
                                    //                 $.ajax({
                                    //                     url: handler,
                                    //                     type: 'POST',
                                    //                     data: {
                                    //                         delete_item: true,
                                    //                         item_id: rowId
                                    //                     },
                                    //                     dataType: 'json',
                                    //                     success: function (response) {
                                    //                         if (response.status === 'success') {
                                    //                             // Remove the row from the table
                                    //                             $currentRow.remove();

                                    //                             // Show success message
                                    //                             Swal.fire({
                                    //                                 title: 'Deleted!',
                                    //                                 text: 'The item has been successfully deleted.',
                                    //                                 icon: 'success'
                                    //                             });
                                    //                             $('#so_number').trigger('change');

                                    //                         } else {
                                    //                             // Show error message
                                    //                             Swal.fire({
                                    //                                 title: 'Error!',
                                    //                                 text: response.message || 'Failed to delete the item.',
                                    //                                 icon: 'error'
                                    //                             });
                                    //                         }
                                    //                     },
                                    //                     error: function (xhr, status, error) {
                                    //                         Swal.fire({
                                    //                             title: 'Error!',
                                    //                             text: 'An error occurred while deleting the item: ' + error,
                                    //                             icon: 'error'
                                    //                         });
                                    //                     }
                                    //                 });
                                    //             }
                                    //         });
                                    //     });
                                    // });

                                    $('#final-items-table tbody tr').each(function () {
                                        var $row = $(this);
                                        var currentStatus = $row.data('current-status'); // Get the current_status from data attribute
                                        var remaining = $row.data('orig-remaining');
                                        var remainingStatus = (remaining === 0);
                                        var withRemaining = (currentStatus === 3 && remaining > 0);
                                        
                                        // Select only Type, Model, Description, and Brand columns
                                        var editableColumns = [2, 3, 4, 5, 6, 7, 9]; // Column indices (0-based)

                                        var isEditable = (currentStatus === 0 || currentStatus === 5 || currentStatus === 6 || withRemaining);

                                        $(this).find('td').each(function (index) {
                                            // Check if this is an editable column AND current_status is 0 and 3
                                            if (editableColumns.includes(index)) {
                                                if (isEditable) {
                                                    var currentText = $(this).text().trim();

                                                    // Handle Type column (index 3)
                                                    if (index === 3) { // Type column
                                                        $(this).html(`
                                                        <input type="text" value="${currentText}" 
                                                            class="form-control" 
                                                            list="type-list"
                                                            style="width: 80%;
                                                            background: transparent;
                                                            border: none;
                                                            -webkit-box-shadow: none;
                                                            -moz-box-shadow: none;
                                                            text-align: center;"
                                                        >
                                                    `);
                                                    } else if (index === 7) { // Brand column
                                                        $(this).html(`
                                                        <input type="text" value="${currentText}" 
                                                            class="form-control" 
                                                            list="brand-list"
                                                            style="width: 80%;
                                                            background: transparent;
                                                            border: none;
                                                            -webkit-box-shadow: none;
                                                            -moz-box-shadow: none;
                                                            text-align: center;"
                                                        >
                                                    `);
                                                    } else if (index === 4) { // Model column
                                                        $(this).html(`
                                                        <input type="text" value="${currentText}"
                                                            class="form-control"
                                                            list="model-list"
                                                            style="width: 80%;
                                                            background: transparent;
                                                            border: none;
                                                            -webkit-box-shadow: none;
                                                            -moz-box-shadow: none;
                                                            text-align: center;"
                                                        >
                                                    `);
                                                    } else if (index === 6) { // Description column
                                                        var descriptions = currentText.split('- ').filter(Boolean);
                                                        var descriptionHtml = '';
                                                        descriptions.forEach(description => {
                                                            descriptionHtml += `
                                                                <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                                                    <textarea
                                                                        class="form-control original-description"
                                                                        id="original-description"
                                                                        style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                                                        title="Left click on the mouse then press enter to add a new description"
                                                                        rows="3"
                                                                        readonly
                                                                    >${description}</textarea>

                                                                    <span class="remove-current-description-btn" style="cursor: pointer; margin-left: 10px; display: none;">
                                                                        <i class="fas fa-minus-circle text-danger"></i>
                                                                    </span>
                                                                    
                                                                </div>
                                                            `;
                                                        });
                                                        $(this).html(`
                                                            <div class="description-container">
                                                                <div class="original-description-wrapper">
                                                                    ${descriptionHtml}
                                                                </div>
                                                                <div class="additional-descriptions-wrapper">
                                                                    <!-- Additional description fields will be added here -->
                                                                </div>
                                                            </div>
                                                        `);
                                                    
                                                    } else if (index === 9) { // Remaining column
                                                        $(this).html(`
                                                        <div class="partial-container">
                                                            <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                                                <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                                            </div>
                                                        </div>
                                                    `);
                                                    } else if (index === 10) { // Total column
                                                        $(this).html(`
                                                        <div class="partial-container">
                                                            <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                                                <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                                            </div>
                                                        </div>
                                                    `);
                                                    } else {
                                                        // For other editable columns
                                                        $(this).html(`
                                                        <input type="text" value="${currentText}" 
                                                            class="form-control" 
                                                            style="width: 80%;
                                                            background: transparent;
                                                            border: none;
                                                            -webkit-box-shadow: none;
                                                            -moz-box-shadow: none;
                                                            text-align: center;"
                                                        >
                                                    `);
                                                    }
                                                }
                                            }
                                            // // if currentStatus is 3 and remainingStatus is true
                                            // else if (editableColumns.includes(index)) {
                                            //     if (currentStatus === 3 && remainingStatus) {
                                            //         // Make sure the cell stays as plain text and is not editable
                                            //         $(this).attr('contenteditable', 'false');
                                            //         $(this).css({
                                            //             'cursor': 'not-allowed'
                                            //             // 'background-color': '#83d9f5ff',
                                            //         });
                                            //         $(this).prop('title', 'Unable to edit this row, it is pending for checking and approval.');

                                            //         var currentText = $(this).text().trim();

                                            //         // Handle Type column (index 3)
                                            //         if (index === 3) { // Type column
                                            //             $(this).html(`
                                            //             <input type="text" value="${currentText}" 
                                            //                 class="form-control" 
                                            //                 list="type-list"
                                            //                 style="width: 80%;
                                            //                 background: transparent;
                                            //                 border: none;
                                            //                 -webkit-box-shadow: none;
                                            //                 -moz-box-shadow: none;
                                            //                 text-align: center;"
                                            //                 readonly
                                            //                 disabled
                                            //             >
                                            //         `);
                                            //         } else if (index === 7) { // Brand column
                                            //             $(this).html(`
                                            //             <input type="text" value="${currentText}" 
                                            //                 class="form-control" 
                                            //                 list="brand-list"
                                            //                 style="width: 80%;
                                            //                 background: transparent;
                                            //                 border: none;
                                            //                 -webkit-box-shadow: none;
                                            //                 -moz-box-shadow: none;
                                            //                 text-align: center;"
                                            //                 readonly
                                            //                 disabled
                                            //             >
                                            //         `);

                                            //         } else if (index === 4) { // Model column
                                            //             $(this).html(`
                                            //             <input type="text" value="${currentText}"
                                            //                 class="form-control"
                                            //                 list="model-list"
                                            //                 style="width: 80%;
                                            //                 background: transparent;
                                            //                 border: none;
                                            //                 -webkit-box-shadow: none;
                                            //                 -moz-box-shadow: none;
                                            //                 text-align: center;"
                                            //                 readonly
                                            //                 disabled
                                            //             >
                                            //         `);

                                            //         } else if (index === 6) { // Description column
                                            //             var descriptions = currentText.split('- ').filter(Boolean);
                                            //             var descriptionHtml = '';
                                            //             descriptions.forEach(description => {
                                            //                 descriptionHtml += `
                                            //                     <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                            //                         <textarea
                                            //                             class="form-control original-description"
                                            //                             id="original-description"
                                            //                             style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                            //                             title="Left click on the mouse then press enter to add a new description"
                                            //                             rows="3"
                                            //                             readonly
                                            //                         >${description}</textarea>
                                                                    
                                            //                     </div>
                                            //                 `;
                                            //             });
                                                    
                                            //         } else if (index === 9) { // Remaining column
                                            //             $(this).html(`
                                            //             <div class="partial-container">
                                            //                 <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                            //                     <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                            //                 </div>
                                            //             </div>
                                            //         `);
                                                    
                                            //         } else if (index === 10) { // Total column
                                            //             $(this).html(`
                                            //             <div class="partial-container">
                                            //                 <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                            //                     <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                            //                 </div>
                                            //             </div>
                                            //         `);
                                                    
                                            //         } else {
                                            //             // For other editable columns
                                            //             $(this).html(`
                                            //             <input type="text" value="${currentText}" 
                                            //                 class="form-control" 
                                            //                 style="width: 80%;
                                            //                 background: transparent;
                                            //                 border: none;
                                            //                 -webkit-box-shadow: none;
                                            //                 -moz-box-shadow: none;
                                            //                 text-align: center;"
                                            //                 readonly
                                            //                 disabled
                                            //             >
                                            //         `);
                                            //         }
                                            //     }
                                            // }
                                            // If current_status is not 0 or 3, keep cells as non-editable (just text)
                                            else if (editableColumns.includes(index)) {
                                                if (!isEditable) {
                                                    // Make sure the cell stays as plain text and is not editable
                                                    $(this).attr('contenteditable', 'false');
                                                    $(this).css({
                                                        'cursor': 'not-allowed'
                                                        // 'background-color': '#83d9f5ff',
                                                    });
                                                    $(this).prop('title', 'Unable to edit this row, it is pending for checking and approval.');

                                                    var currentText = $(this).text().trim();

                                                    // Handle Type column (index 3)
                                                    if (index === 3) { // Type column
                                                        $(this).html(`
                                                        <input type="text" value="${currentText}" 
                                                            class="form-control" 
                                                            list="type-list"
                                                            style="width: 80%;
                                                            background: transparent;
                                                            border: none;
                                                            -webkit-box-shadow: none;
                                                            -moz-box-shadow: none;
                                                            text-align: center;"
                                                            readonly
                                                            disabled
                                                        >
                                                    `);
                                                    } else if (index === 7) { // Brand column
                                                        $(this).html(`
                                                        <input type="text" value="${currentText}" 
                                                            class="form-control" 
                                                            list="brand-list"
                                                            style="width: 80%;
                                                            background: transparent;
                                                            border: none;
                                                            -webkit-box-shadow: none;
                                                            -moz-box-shadow: none;
                                                            text-align: center;"
                                                            readonly
                                                            disabled
                                                        >
                                                    `);

                                                    } else if (index === 4) { // Model column
                                                        $(this).html(`
                                                        <input type="text" value="${currentText}"
                                                            class="form-control"
                                                            list="model-list"
                                                            style="width: 80%;
                                                            background: transparent;
                                                            border: none;
                                                            -webkit-box-shadow: none;
                                                            -moz-box-shadow: none;
                                                            text-align: center;"
                                                            readonly
                                                            disabled
                                                        >
                                                    `);

                                                    } else if (index === 6) { // Description column
                                                        var descriptions = currentText.split('- ').filter(Boolean);
                                                        var descriptionHtml = '';
                                                        descriptions.forEach(description => {
                                                            descriptionHtml += `
                                                                <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                                                    <textarea
                                                                        class="form-control original-description"
                                                                        id="original-description"
                                                                        style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                                                        title="Left click on the mouse then press enter to add a new description"
                                                                        rows="3"
                                                                        readonly
                                                                    >${description}</textarea>
                                                                    
                                                                </div>
                                                            `;
                                                        });
                                                    
                                                    } else if (index === 9) { // Remaining column
                                                        $(this).html(`
                                                        <div class="partial-container">
                                                            <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                                                <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                                            </div>
                                                        </div>
                                                    `);
                                                    
                                                    } else if (index === 10) { // Total column
                                                        $(this).html(`
                                                        <div class="partial-container">
                                                            <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                                                <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                                            </div>
                                                        </div>
                                                    `);
                                                    
                                                    } else {
                                                        // For other editable columns
                                                        $(this).html(`
                                                        <input type="text" value="${currentText}" 
                                                            class="form-control" 
                                                            style="width: 80%;
                                                            background: transparent;
                                                            border: none;
                                                            -webkit-box-shadow: none;
                                                            -moz-box-shadow: none;
                                                            text-align: center;"
                                                            readonly
                                                            disabled
                                                        >
                                                    `);
                                                    }
                                                }
                                            }

                                            // Make cells from column 11 onwards editable (quantity columns) ONLY if current_status is 0
                                            if (index >= 11) {
                                                if (isEditable) {
                                                    var currentText = $(this).text().trim();
                                                        $(this).html(`
                                                        <input type="number" 
                                                            id="item-qty"
                                                            value="${currentText == 0 ? '' : currentText}" 
                                                            class="form-control quantity-input" 
                                                            style="width: 80%;
                                                            background: transparent;
                                                            border: none;
                                                            -webkit-box-shadow: none;
                                                            -moz-box-shadow: none;
                                                            text-align: center;"
                                                            min="0"
                                                            data-original="${currentText}"
                                                        >
                                                    `);
                                                }
                                            }
                                            // If current_status is not 0, make quantity columns read-only
                                            else if (index >= 11) {
                                                if (!isEditable) {
                                                    var currentText = $(this).text().trim();
                                                    $(this).html(`
                                                        <input type="number" 
                                                            value="${currentText == 0 ? '' : currentText}" 
                                                            class="form-control" 
                                                            style="width: 80%;
                                                            background: transparent;
                                                            border: none;
                                                            -webkit-box-shadow: none;
                                                            -moz-box-shadow: none;
                                                            text-align: center;
                                                            color: #666;
                                                            cursor: not-allowed;"
                                                            readonly
                                                            disabled
                                                        >
                                                    `);
                                                }
                                            }
                                        });

                                        var $noColumn = $row.find('td:nth-child(0)');
                                        
                                        // Add keypress event for special character prevention
                                        $(this).find('input.quantity-input').on('keypress', function (e) {
                                            var char = String.fromCharCode(e.which);
                                            if (char === '+' || char === '-') {
                                                e.preventDefault(); // Prevent the character from being entered
                                                Swal.fire({
                                                    title: 'Invalid Quantity!',
                                                    text: 'Value cannot contain special characters like - or +',
                                                    icon: 'info',
                                                    confirmButtonText: 'OK'
                                                });
                                                return false;
                                            }
                                        });

                                        // Add keydown event to trigger validation on Enter key
                                        $(this).find('input.quantity-input').on('keydown', function (e) {
                                            if (e.which === 13 || e.keyCode === 13) { // Enter key
                                                e.preventDefault(); // Prevent default Enter behavior
                                                
                                                var $input = $(this);
                                                var initialValue = $input.data('original');
                                                var currentValue = $input.val();
                                                
                                                // Get the column index
                                                var columnIndex = $input.closest('td').index();
                                                
                                                var secondRowHeaders = $('#final-items-table thead tr:nth-child(2) th');
                                                var qtyText = secondRowHeaders.eq(columnIndex - 10).text().trim();

                                                // Only validate if there's a value entered
                                                if (currentValue.trim() !== '') {
                                                    var numericValue = parseInt(currentValue);
                                                    
                                                    // Check for special characters (backup check)
                                                    if (/[+-]/.test(currentValue)) {
                                                        Swal.fire({
                                                            title: 'Invalid Quantity!',
                                                            text: 'Value cannot contain special characters like - or +',
                                                            icon: 'info',
                                                            confirmButtonText: 'OK'
                                                        });
                                                        $input.val(initialValue);
                                                        return;
                                                    }

                                                    // Check divisibility
                                                    if (!isNaN(numericValue) && numericValue % parseInt(qtyText) !== 0) {
                                                        Swal.fire({
                                                            title: 'Invalid Quantity!',
                                                            text: 'Value must be divisible by ' + qtyText,
                                                            icon: 'info',
                                                            confirmButtonText: 'OK'
                                                        });
                                                        $input.val(initialValue);
                                                    }
                                                }
                                            }
                                        });

                                        $(this).find('input.quantity-input').on('blur', function () {
                                            var $input = $(this);
                                            var initialValue = $input.data('original');
                                            var currentValue = $input.val();
                                            
                                            // Get the column index
                                            var columnIndex = $(this).closest('td').index();
                                            
                                            var secondRowHeaders = $('#final-items-table thead tr:nth-child(2) th');

                                            var qtyText = secondRowHeaders.eq(columnIndex - 10).text().trim();
                                            
                                            // alert('Changed from ' + initialValue + ' to ' + newValue + ' for: ' + qtyText);

                                            // Only validate if there's a value entered
                                            if (currentValue.trim() !== '') {
                                                var numericValue = parseInt(currentValue);
                                                
                                                // Check for special characters (backup check)
                                                if (/[+-]/.test(currentValue)) {
                                                    Swal.fire({
                                                        title: 'Invalid Quantity!',
                                                        text: 'Value cannot contain special characters like - or +',
                                                        icon: 'info',
                                                        confirmButtonText: 'OK'
                                                    });
                                                    $input.val(initialValue);
                                                    return;
                                                }

                                                // Check divisibility
                                                if (!isNaN(numericValue) && numericValue % parseInt(qtyText) !== 0) {
                                                    Swal.fire({
                                                        title: 'Invalid Quantity!',
                                                        text: 'Value must be divisible by ' + qtyText,
                                                        icon: 'info',
                                                        confirmButtonText: 'OK'
                                                    });
                                                    $input.val(initialValue);
                                                }
                                            }
                                        });

                                        // Add paste event handling
                                        $(this).find('input.quantity-input').on('paste', function () {
                                            var $input = $(this);
                                            var initialValue = $input.data('original');

                                            setTimeout(function() {
                                                var currentValue = $input.val();
                                                
                                                // Check for special characters in pasted content
                                                if (/[+-]/.test(currentValue)) {
                                                    Swal.fire({
                                                        title: 'Invalid Quantity!',
                                                        text: 'Value cannot contain special characters like - or +',
                                                        icon: 'info',
                                                        confirmButtonText: 'OK'
                                                    });
                                                    $input.val(initialValue);
                                                }
                                            }, 10);
                                        });

                                        // delete button functionality
                                        $row.find('.delete-row-btn').click(function () {
                                            var $currentRow = $(this).closest('tr');
                                            var rowId = $currentRow.data('id');
                                            console.log('Row ID:', rowId);


                                            // SweetAlert confirmation
                                            Swal.fire({
                                                title: 'Do you want to delete the selected item?',
                                                icon: 'warning',
                                                showCancelButton: true,
                                                confirmButtonColor: '#3085d6',
                                                cancelButtonColor: '#d33',
                                                confirmButtonText: 'Yes'
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    // AJAX call to delete the item
                                                    $.ajax({
                                                        url: handler,
                                                        type: 'POST',
                                                        data: {
                                                            delete_item: true,
                                                            item_id: rowId
                                                        },
                                                        dataType: 'json',
                                                        success: function (response) {
                                                            if (response.status === 'success') {
                                                                // Remove the row from the table
                                                                $currentRow.remove();

                                                                // Show success message
                                                                Swal.fire({
                                                                    title: 'Deleted!',
                                                                    text: 'The item has been successfully deleted.',
                                                                    icon: 'success'
                                                                });
                                                                $('#so_number').trigger('change');

                                                            } else {
                                                                // Show error message
                                                                Swal.fire({
                                                                    title: 'Error!',
                                                                    text: response.message || 'Failed to delete the item.',
                                                                    icon: 'error'
                                                                });
                                                            }
                                                        },
                                                        error: function (xhr, status, error) {
                                                            Swal.fire({
                                                                title: 'Error!',
                                                                text: 'An error occurred while deleting the item: ' + error,
                                                                icon: 'error'
                                                            });
                                                        }
                                                    });
                                                }
                                            });
                                        });
                                    });

                                    // // NESTED IF ELSE
                                    // // Make specific columns editable for final-items-table
                                    // $('#final-items-table tbody tr').each(function () {
                                    //     var $row = $(this);
                                    //     var currentStatus = $row.data('current-status'); // Get the current_status from data attribute
                                    //     var remaining = $row.data('remaining');
                                    //     var remainingStatus = (remaining === 0);
                                        
                                    //     // Select only Type, Model, Description, and Brand columns
                                    //     var editableColumns = [2, 3, 4, 5, 6, 7, 9]; // Column indices (0-based)

                                    //     var isEditable = (currentStatus === 0 || currentStatus === 5 || currentStatus === 6);

                                    //     $(this).find('td').each(function (index) {
                                    //         // Check if this is an editable column AND current_status is 0 and 3
                                    //         if (editableColumns.includes(index)) {
                                    //             if (isEditable) {
                                    //                 if (remainingStatus) {
                                    //                     var currentText = $(this).text().trim();

                                    //                     // Handle Type column (index 3)
                                    //                     if (index === 3) { // Type column
                                    //                         $(this).html(`
                                    //                         <input type="text" value="${currentText}" 
                                    //                             class="form-control" 
                                    //                             list="type-list"
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;"
                                    //                         >
                                    //                     `);
                                    //                     } else if (index === 7) { // Brand column
                                    //                         $(this).html(`
                                    //                         <input type="text" value="${currentText}" 
                                    //                             class="form-control" 
                                    //                             list="brand-list"
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;"
                                    //                         >
                                    //                     `);
                                    //                     } else if (index === 4) { // Model column
                                    //                         $(this).html(`
                                    //                         <input type="text" value="${currentText}"
                                    //                             class="form-control"
                                    //                             list="model-list"
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;"
                                    //                         >
                                    //                     `);
                                    //                     } else if (index === 6) { // Description column
                                    //                         var descriptions = currentText.split('- ').filter(Boolean);
                                    //                         var descriptionHtml = '';
                                    //                         descriptions.forEach(description => {
                                    //                             descriptionHtml += `
                                    //                                 <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                                     <textarea
                                    //                                         class="form-control original-description"
                                    //                                         id="original-description"
                                    //                                         style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                    //                                         title="Left click on the mouse then press enter to add a new description"
                                    //                                         rows="3"
                                    //                                         readonly
                                    //                                     >${description}</textarea>

                                    //                                     <span class="remove-current-description-btn" style="cursor: pointer; margin-left: 10px; display: none;">
                                    //                                         <i class="fas fa-minus-circle text-danger"></i>
                                    //                                     </span>
                                                                        
                                    //                                 </div>
                                    //                             `;
                                    //                         });
                                    //                         $(this).html(`
                                    //                             <div class="description-container">
                                    //                                 <div class="original-description-wrapper">
                                    //                                     ${descriptionHtml}
                                    //                                 </div>
                                    //                                 <div class="additional-descriptions-wrapper">
                                    //                                     <!-- Additional description fields will be added here -->
                                    //                                 </div>
                                    //                             </div>
                                    //                         `);
                                                        
                                    //                     } else if (index === 9) { // Remaining column
                                    //                         $(this).html(`
                                    //                         <div class="partial-container">
                                    //                             <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                                 <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                    //                             </div>
                                    //                         </div>
                                    //                     `);
                                    //                     } else if (index === 10) { // Total column
                                    //                         $(this).html(`
                                    //                         <div class="partial-container">
                                    //                             <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                                 <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                    //                             </div>
                                    //                         </div>
                                    //                     `);
                                    //                     } else {
                                    //                         // For other editable columns
                                    //                         $(this).html(`
                                    //                         <input type="text" value="${currentText}" 
                                    //                             class="form-control" 
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;"
                                    //                         >
                                    //                     `);
                                    //                     }
                                    //                 }
                                    //             }
                                    //         }
                                    //         // If current_status is not 0 or 3, keep cells as non-editable (just text)
                                    //         else if (editableColumns.includes(index)) {
                                    //             if (!isEditable) {
                                    //                 if (!remainingStatus) {
                                    //                     // Make sure the cell stays as plain text and is not editable
                                    //                     $(this).attr('contenteditable', 'false');
                                    //                     $(this).css({
                                    //                         'cursor': 'not-allowed'
                                    //                         // 'background-color': '#83d9f5ff',
                                    //                     });
                                    //                     $(this).prop('title', 'Unable to edit this row, it is pending for checking and approval.');

                                    //                     var currentText = $(this).text().trim();

                                    //                     // Handle Type column (index 3)
                                    //                     if (index === 3) { // Type column
                                    //                         $(this).html(`
                                    //                         <input type="text" value="${currentText}" 
                                    //                             class="form-control" 
                                    //                             list="type-list"
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;"
                                    //                             readonly
                                    //                             disabled
                                    //                         >
                                    //                     `);
                                    //                     } else if (index === 7) { // Brand column
                                    //                         $(this).html(`
                                    //                         <input type="text" value="${currentText}" 
                                    //                             class="form-control" 
                                    //                             list="brand-list"
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;"
                                    //                             readonly
                                    //                             disabled
                                    //                         >
                                    //                     `);

                                    //                     } else if (index === 4) { // Model column
                                    //                         $(this).html(`
                                    //                         <input type="text" value="${currentText}"
                                    //                             class="form-control"
                                    //                             list="model-list"
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;"
                                    //                             readonly
                                    //                             disabled
                                    //                         >
                                    //                     `);

                                    //                     } else if (index === 6) { // Description column
                                    //                         var descriptions = currentText.split('- ').filter(Boolean);
                                    //                         var descriptionHtml = '';
                                    //                         descriptions.forEach(description => {
                                    //                             descriptionHtml += `
                                    //                                 <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                                     <textarea
                                    //                                         class="form-control original-description"
                                    //                                         id="original-description"
                                    //                                         style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                    //                                         title="Left click on the mouse then press enter to add a new description"
                                    //                                         rows="3"
                                    //                                         readonly
                                    //                                     >${description}</textarea>
                                                                        
                                    //                                 </div>
                                    //                             `;
                                    //                         });
                                                        
                                    //                     } else if (index === 9) { // Remaining column
                                    //                         $(this).html(`
                                    //                         <div class="partial-container">
                                    //                             <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                                 <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                    //                             </div>
                                    //                         </div>
                                    //                     `);
                                                        
                                    //                     } else if (index === 10) { // Total column
                                    //                         $(this).html(`
                                    //                         <div class="partial-container">
                                    //                             <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                                 <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                    //                             </div>
                                    //                         </div>
                                    //                     `);
                                                        
                                    //                     } else {
                                    //                         // For other editable columns
                                    //                         $(this).html(`
                                    //                         <input type="text" value="${currentText}" 
                                    //                             class="form-control" 
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;"
                                    //                             readonly
                                    //                             disabled
                                    //                         >
                                    //                     `);
                                    //                     }
                                    //                 }
                                    //             }
                                    //         }

                                    //         // Make cells from column 11 onwards editable (quantity columns) ONLY if current_status is 0
                                    //         if (index >= 11) {
                                    //             if (isEditable) {
                                    //                 if (remainingStatus) {
                                    //                     var currentText = $(this).text().trim();
                                    //                         $(this).html(`
                                    //                         <input type="number" 
                                    //                             id="item-qty"
                                    //                             value="${currentText == 0 ? '' : currentText}" 
                                    //                             class="form-control quantity-input" 
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;"
                                    //                             min="0"
                                    //                             data-original="${currentText}"
                                    //                         >
                                    //                     `);
                                    //                 }
                                    //             }
                                    //         }
                                    //         // If current_status is not 0, make quantity columns read-only
                                    //         else if (index >= 11) {
                                    //             if (!isEditable) {
                                    //                 if (remainingStatus) {
                                    //                     var currentText = $(this).text().trim();
                                    //                     $(this).html(`
                                    //                         <input type="number" 
                                    //                             value="${currentText == 0 ? '' : currentText}" 
                                    //                             class="form-control" 
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;
                                    //                             color: #666;
                                    //                             cursor: not-allowed;"
                                    //                             readonly
                                    //                             disabled
                                    //                         >
                                    //                     `);
                                    //                 }
                                    //             }
                                    //         }
                                    //     });

                                    //     var $noColumn = $row.find('td:nth-child(0)');
                                        
                                    //     // Add keypress event for special character prevention
                                    //     $(this).find('input.quantity-input').on('keypress', function (e) {
                                    //         var char = String.fromCharCode(e.which);
                                    //         if (char === '+' || char === '-') {
                                    //             e.preventDefault(); // Prevent the character from being entered
                                    //             Swal.fire({
                                    //                 title: 'Invalid Quantity!',
                                    //                 text: 'Value cannot contain special characters like - or +',
                                    //                 icon: 'info',
                                    //                 confirmButtonText: 'OK'
                                    //             });
                                    //             return false;
                                    //         }
                                    //     });

                                    //     // Add keydown event to trigger validation on Enter key
                                    //     $(this).find('input.quantity-input').on('keydown', function (e) {
                                    //         if (e.which === 13 || e.keyCode === 13) { // Enter key
                                    //             e.preventDefault(); // Prevent default Enter behavior
                                                
                                    //             var $input = $(this);
                                    //             var initialValue = $input.data('original');
                                    //             var currentValue = $input.val();
                                                
                                    //             // Get the column index
                                    //             var columnIndex = $input.closest('td').index();
                                                
                                    //             var secondRowHeaders = $('#final-items-table thead tr:nth-child(2) th');
                                    //             var qtyText = secondRowHeaders.eq(columnIndex - 10).text().trim();

                                    //             // Only validate if there's a value entered
                                    //             if (currentValue.trim() !== '') {
                                    //                 var numericValue = parseInt(currentValue);
                                                    
                                    //                 // Check for special characters (backup check)
                                    //                 if (/[+-]/.test(currentValue)) {
                                    //                     Swal.fire({
                                    //                         title: 'Invalid Quantity!',
                                    //                         text: 'Value cannot contain special characters like - or +',
                                    //                         icon: 'info',
                                    //                         confirmButtonText: 'OK'
                                    //                     });
                                    //                     $input.val(initialValue);
                                    //                     return;
                                    //                 }

                                    //                 // Check divisibility
                                    //                 if (!isNaN(numericValue) && numericValue % parseInt(qtyText) !== 0) {
                                    //                     Swal.fire({
                                    //                         title: 'Invalid Quantity!',
                                    //                         text: 'Value must be divisible by ' + qtyText,
                                    //                         icon: 'info',
                                    //                         confirmButtonText: 'OK'
                                    //                     });
                                    //                     $input.val(initialValue);
                                    //                 }
                                    //             }
                                    //         }
                                    //     });

                                    //     $(this).find('input.quantity-input').on('blur', function () {
                                    //         var $input = $(this);
                                    //         var initialValue = $input.data('original');
                                    //         var currentValue = $input.val();
                                            
                                    //         // Get the column index
                                    //         var columnIndex = $(this).closest('td').index();
                                            
                                    //         var secondRowHeaders = $('#final-items-table thead tr:nth-child(2) th');

                                    //         var qtyText = secondRowHeaders.eq(columnIndex - 10).text().trim();
                                            
                                    //         // alert('Changed from ' + initialValue + ' to ' + newValue + ' for: ' + qtyText);

                                    //         // Only validate if there's a value entered
                                    //         if (currentValue.trim() !== '') {
                                    //             var numericValue = parseInt(currentValue);
                                                
                                    //             // Check for special characters (backup check)
                                    //             if (/[+-]/.test(currentValue)) {
                                    //                 Swal.fire({
                                    //                     title: 'Invalid Quantity!',
                                    //                     text: 'Value cannot contain special characters like - or +',
                                    //                     icon: 'info',
                                    //                     confirmButtonText: 'OK'
                                    //                 });
                                    //                 $input.val(initialValue);
                                    //                 return;
                                    //             }

                                    //             // Check divisibility
                                    //             if (!isNaN(numericValue) && numericValue % parseInt(qtyText) !== 0) {
                                    //                 Swal.fire({
                                    //                     title: 'Invalid Quantity!',
                                    //                     text: 'Value must be divisible by ' + qtyText,
                                    //                     icon: 'info',
                                    //                     confirmButtonText: 'OK'
                                    //                 });
                                    //                 $input.val(initialValue);
                                    //             }
                                    //         }
                                    //     });

                                    //     // Add paste event handling
                                    //     $(this).find('input.quantity-input').on('paste', function () {
                                    //         var $input = $(this);
                                    //         var initialValue = $input.data('original');

                                    //         setTimeout(function() {
                                    //             var currentValue = $input.val();
                                                
                                    //             // Check for special characters in pasted content
                                    //             if (/[+-]/.test(currentValue)) {
                                    //                 Swal.fire({
                                    //                     title: 'Invalid Quantity!',
                                    //                     text: 'Value cannot contain special characters like - or +',
                                    //                     icon: 'info',
                                    //                     confirmButtonText: 'OK'
                                    //                 });
                                    //                 $input.val(initialValue);
                                    //             }
                                    //         }, 10);
                                    //     });

                                    //     // delete button functionality
                                    //     $row.find('.delete-row-btn').click(function () {
                                    //         var $currentRow = $(this).closest('tr');
                                    //         var rowId = $currentRow.data('id');
                                    //         console.log('Row ID:', rowId);


                                    //         // SweetAlert confirmation
                                    //         Swal.fire({
                                    //             title: 'Do you want to delete the selected item?',
                                    //             icon: 'warning',
                                    //             showCancelButton: true,
                                    //             confirmButtonColor: '#3085d6',
                                    //             cancelButtonColor: '#d33',
                                    //             confirmButtonText: 'Yes'
                                    //         }).then((result) => {
                                    //             if (result.isConfirmed) {
                                    //                 // AJAX call to delete the item
                                    //                 $.ajax({
                                    //                     url: handler,
                                    //                     type: 'POST',
                                    //                     data: {
                                    //                         delete_item: true,
                                    //                         item_id: rowId
                                    //                     },
                                    //                     dataType: 'json',
                                    //                     success: function (response) {
                                    //                         if (response.status === 'success') {
                                    //                             // Remove the row from the table
                                    //                             $currentRow.remove();

                                    //                             // Show success message
                                    //                             Swal.fire({
                                    //                                 title: 'Deleted!',
                                    //                                 text: 'The item has been successfully deleted.',
                                    //                                 icon: 'success'
                                    //                             });
                                    //                             $('#so_number').trigger('change');

                                    //                         } else {
                                    //                             // Show error message
                                    //                             Swal.fire({
                                    //                                 title: 'Error!',
                                    //                                 text: response.message || 'Failed to delete the item.',
                                    //                                 icon: 'error'
                                    //                             });
                                    //                         }
                                    //                     },
                                    //                     error: function (xhr, status, error) {
                                    //                         Swal.fire({
                                    //                             title: 'Error!',
                                    //                             text: 'An error occurred while deleting the item: ' + error,
                                    //                             icon: 'error'
                                    //                         });
                                    //                     }
                                    //                 });
                                    //             }
                                    //         });
                                    //     });
                                    // });

                                    // NESTED IF ELSE v2
                                    // Make specific columns editable for final-items-table
                                    // $('#final-items-table tbody tr').each(function () {
                                    //     var $row = $(this);
                                    //     var currentStatus = $row.data('current-status'); // Get the current_status from data attribute
                                    //     var remaining = $row.data('remaining');
                                    //     var remainingStatus = (remaining === 0);
                                        
                                    //     // Select only Type, Model, Description, and Brand columns
                                    //     var editableColumns = [2, 3, 4, 5, 6, 7, 9]; // Column indices (0-based)

                                    //     var isEditable = (currentStatus === 0 || currentStatus === 3 || currentStatus === 5 || currentStatus === 6);

                                    //     $(this).find('td').each(function (index) {
                                    //         // Check if this is an editable column AND current_status is 0 and 3
                                    //         if (editableColumns.includes(index)) {
                                    //             if (currentStatus === 0 || currentStatus === 3 || currentStatus === 5 || currentStatus === 6) {
                                    //                 var currentText = $(this).text().trim();

                                    //                 // Handle Type column (index 3)
                                    //                 if (index === 3) { // Type column
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}" 
                                    //                         class="form-control" 
                                    //                         list="type-list"
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                     >
                                    //                 `);
                                    //                 } else if (index === 7) { // Brand column
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}" 
                                    //                         class="form-control" 
                                    //                         list="brand-list"
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                     >
                                    //                 `);
                                    //                 } else if (index === 4) { // Model column
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}"
                                    //                         class="form-control"
                                    //                         list="model-list"
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                     >
                                    //                 `);
                                    //                 } else if (index === 6) { // Description column
                                    //                     var descriptions = currentText.split('- ').filter(Boolean);
                                    //                     var descriptionHtml = '';
                                    //                     descriptions.forEach(description => {
                                    //                         descriptionHtml += `
                                    //                             <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                                 <textarea
                                    //                                     class="form-control original-description"
                                    //                                     id="original-description"
                                    //                                     style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                    //                                     title="Left click on the mouse then press enter to add a new description"
                                    //                                     rows="3"
                                    //                                     readonly
                                    //                                 >${description}</textarea>

                                    //                                 <span class="remove-current-description-btn" style="cursor: pointer; margin-left: 10px; display: none;">
                                    //                                     <i class="fas fa-minus-circle text-danger"></i>
                                    //                                 </span>
                                                                    
                                    //                             </div>
                                    //                         `;
                                    //                     });
                                    //                     $(this).html(`
                                    //                         <div class="description-container">
                                    //                             <div class="original-description-wrapper">
                                    //                                 ${descriptionHtml}
                                    //                             </div>
                                    //                             <div class="additional-descriptions-wrapper">
                                    //                                 <!-- Additional description fields will be added here -->
                                    //                             </div>
                                    //                         </div>
                                    //                     `);
                                                    
                                    //                 } else if (index === 9) { // Remaining column
                                    //                     $(this).html(`
                                    //                     <div class="partial-container">
                                    //                         <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                             <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                    //                         </div>
                                    //                     </div>
                                    //                 `);
                                    //                 } else if (index === 10) { // Total column
                                    //                     $(this).html(`
                                    //                     <div class="partial-container">
                                    //                         <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                             <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                    //                         </div>
                                    //                     </div>
                                    //                 `);
                                    //                 } else {
                                    //                     // For other editable columns
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}" 
                                    //                         class="form-control" 
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                     >
                                    //                 `);
                                    //                 }
                                    //             } else if (currentStatus == 3 && remainingStatus) {
                                    //                 // Make sure the cell stays as plain text and is not editable
                                    //                 $(this).attr('contenteditable', 'false');
                                    //                 $(this).css({
                                    //                     'cursor': 'not-allowed'
                                    //                     // 'background-color': '#83d9f5ff',
                                    //                 });
                                    //                 $(this).prop('title', 'Unable to edit this row, it is pending for checking and approval.');

                                    //                 var currentText = $(this).text().trim();

                                    //                 // Handle Type column (index 3)
                                    //                 if (index === 3) { // Type column
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}" 
                                    //                         class="form-control" 
                                    //                         list="type-list"
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                         readonly
                                    //                         disabled
                                    //                     >
                                    //                 `);
                                    //                 } else if (index === 7) { // Brand column
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}" 
                                    //                         class="form-control" 
                                    //                         list="brand-list"
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                         readonly
                                    //                         disabled
                                    //                     >
                                    //                 `);

                                    //                 } else if (index === 4) { // Model column
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}"
                                    //                         class="form-control"
                                    //                         list="model-list"
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                         readonly
                                    //                         disabled
                                    //                     >
                                    //                 `);

                                    //                 } else if (index === 6) { // Description column
                                    //                     var descriptions = currentText.split('- ').filter(Boolean);
                                    //                     var descriptionHtml = '';
                                    //                     descriptions.forEach(description => {
                                    //                         descriptionHtml += `
                                    //                             <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                                 <textarea
                                    //                                     class="form-control original-description"
                                    //                                     id="original-description"
                                    //                                     style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                    //                                     title="Left click on the mouse then press enter to add a new description"
                                    //                                     rows="3"
                                    //                                     readonly
                                    //                                 >${description}</textarea>
                                                                    
                                    //                             </div>
                                    //                         `;
                                    //                     });
                                                    
                                    //                 } else if (index === 9) { // Remaining column
                                    //                     $(this).html(`
                                    //                     <div class="partial-container">
                                    //                         <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                             <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                    //                         </div>
                                    //                     </div>
                                    //                 `);
                                                    
                                    //                 } else if (index === 10) { // Total column
                                    //                     $(this).html(`
                                    //                     <div class="partial-container">
                                    //                         <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                             <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                    //                         </div>
                                    //                     </div>
                                    //                 `);
                                                    
                                    //                 } else {
                                    //                     // For other editable columns
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}" 
                                    //                         class="form-control" 
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                         readonly
                                    //                         disabled
                                    //                     >
                                    //                 `);
                                    //                 }
                                    //             } else {
                                    //                 // Make sure the cell stays as plain text and is not editable
                                    //                 $(this).attr('contenteditable', 'false');
                                    //                 $(this).css({
                                    //                     'cursor': 'not-allowed'
                                    //                     // 'background-color': '#83d9f5ff',
                                    //                 });
                                    //                 $(this).prop('title', 'Unable to edit this row, it is pending for checking and approval.');

                                    //                 var currentText = $(this).text().trim();

                                    //                 // Handle Type column (index 3)
                                    //                 if (index === 3) { // Type column
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}" 
                                    //                         class="form-control" 
                                    //                         list="type-list"
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                         readonly
                                    //                         disabled
                                    //                     >
                                    //                 `);
                                    //                 } else if (index === 7) { // Brand column
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}" 
                                    //                         class="form-control" 
                                    //                         list="brand-list"
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                         readonly
                                    //                         disabled
                                    //                     >
                                    //                 `);

                                    //                 } else if (index === 4) { // Model column
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}"
                                    //                         class="form-control"
                                    //                         list="model-list"
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                         readonly
                                    //                         disabled
                                    //                     >
                                    //                 `);

                                    //                 } else if (index === 6) { // Description column
                                    //                     var descriptions = currentText.split('- ').filter(Boolean);
                                    //                     var descriptionHtml = '';
                                    //                     descriptions.forEach(description => {
                                    //                         descriptionHtml += `
                                    //                             <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                                 <textarea
                                    //                                     class="form-control original-description"
                                    //                                     id="original-description"
                                    //                                     style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                    //                                     title="Left click on the mouse then press enter to add a new description"
                                    //                                     rows="3"
                                    //                                     readonly
                                    //                                 >${description}</textarea>
                                                                    
                                    //                             </div>
                                    //                         `;
                                    //                     });
                                                    
                                    //                 } else if (index === 9) { // Remaining column
                                    //                     $(this).html(`
                                    //                     <div class="partial-container">
                                    //                         <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                             <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                    //                         </div>
                                    //                     </div>
                                    //                 `);
                                                    
                                    //                 } else if (index === 10) { // Total column
                                    //                     $(this).html(`
                                    //                     <div class="partial-container">
                                    //                         <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                             <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                    //                         </div>
                                    //                     </div>
                                    //                 `);
                                                    
                                    //                 } else {
                                    //                     // For other editable columns
                                    //                     $(this).html(`
                                    //                     <input type="text" value="${currentText}" 
                                    //                         class="form-control" 
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                         readonly
                                    //                         disabled
                                    //                     >
                                    //                 `);
                                    //                 }
                                    //             }
                                    //         }

                                    //         // Make cells from column 11 onwards editable (quantity columns) ONLY if current_status is 0
                                    //         if (index >= 11) {
                                    //             if (currentStatus === 0 || currentStatus === 3 || currentStatus === 5 || currentStatus === 6) {
                                    //                 var currentText = $(this).text().trim();
                                    //                     $(this).html(`
                                    //                     <input type="number" 
                                    //                         id="item-qty"
                                    //                         value="${currentText == 0 ? '' : currentText}" 
                                    //                         class="form-control quantity-input" 
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                         min="0"
                                    //                         data-original="${currentText}"
                                    //                     >
                                    //                 `);
                                    //             } else if (current_status === 3 && remainingStatus) {
                                    //                 var currentText = $(this).text().trim();
                                    //                     $(this).html(`
                                    //                     <input type="number" 
                                    //                         value="${currentText == 0 ? '' : currentText}" 
                                    //                         class="form-control" 
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;
                                    //                         color: #666;
                                    //                         cursor: not-allowed;"
                                    //                         readonly
                                    //                         disabled
                                    //                     >
                                    //                 `);
                                    //             } else {
                                    //                 var currentText = $(this).text().trim();
                                    //                     $(this).html(`
                                    //                     <input type="number" 
                                    //                         value="${currentText == 0 ? '' : currentText}" 
                                    //                         class="form-control" 
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;
                                    //                         color: #666;
                                    //                         cursor: not-allowed;"
                                    //                         readonly
                                    //                         disabled
                                    //                     >
                                    //                 `);
                                    //             }
                                    //         }
                                    //     });

                                    //     var $noColumn = $row.find('td:nth-child(0)');
                                        
                                    //     // Add keypress event for special character prevention
                                    //     $(this).find('input.quantity-input').on('keypress', function (e) {
                                    //         var char = String.fromCharCode(e.which);
                                    //         if (char === '+' || char === '-') {
                                    //             e.preventDefault(); // Prevent the character from being entered
                                    //             Swal.fire({
                                    //                 title: 'Invalid Quantity!',
                                    //                 text: 'Value cannot contain special characters like - or +',
                                    //                 icon: 'info',
                                    //                 confirmButtonText: 'OK'
                                    //             });
                                    //             return false;
                                    //         }
                                    //     });

                                    //     // Add keydown event to trigger validation on Enter key
                                    //     $(this).find('input.quantity-input').on('keydown', function (e) {
                                    //         if (e.which === 13 || e.keyCode === 13) { // Enter key
                                    //             e.preventDefault(); // Prevent default Enter behavior
                                                
                                    //             var $input = $(this);
                                    //             var initialValue = $input.data('original');
                                    //             var currentValue = $input.val();
                                                
                                    //             // Get the column index
                                    //             var columnIndex = $input.closest('td').index();
                                                
                                    //             var secondRowHeaders = $('#final-items-table thead tr:nth-child(2) th');
                                    //             var qtyText = secondRowHeaders.eq(columnIndex - 10).text().trim();

                                    //             // Only validate if there's a value entered
                                    //             if (currentValue.trim() !== '') {
                                    //                 var numericValue = parseInt(currentValue);
                                                    
                                    //                 // Check for special characters (backup check)
                                    //                 if (/[+-]/.test(currentValue)) {
                                    //                     Swal.fire({
                                    //                         title: 'Invalid Quantity!',
                                    //                         text: 'Value cannot contain special characters like - or +',
                                    //                         icon: 'info',
                                    //                         confirmButtonText: 'OK'
                                    //                     });
                                    //                     $input.val(initialValue);
                                    //                     return;
                                    //                 }

                                    //                 // Check divisibility
                                    //                 if (!isNaN(numericValue) && numericValue % parseInt(qtyText) !== 0) {
                                    //                     Swal.fire({
                                    //                         title: 'Invalid Quantity!',
                                    //                         text: 'Value must be divisible by ' + qtyText,
                                    //                         icon: 'info',
                                    //                         confirmButtonText: 'OK'
                                    //                     });
                                    //                     $input.val(initialValue);
                                    //                 }
                                    //             }
                                    //         }
                                    //     });

                                    //     $(this).find('input.quantity-input').on('blur', function () {
                                    //         var $input = $(this);
                                    //         var initialValue = $input.data('original');
                                    //         var currentValue = $input.val();
                                            
                                    //         // Get the column index
                                    //         var columnIndex = $(this).closest('td').index();
                                            
                                    //         var secondRowHeaders = $('#final-items-table thead tr:nth-child(2) th');

                                    //         var qtyText = secondRowHeaders.eq(columnIndex - 10).text().trim();
                                            
                                    //         // alert('Changed from ' + initialValue + ' to ' + newValue + ' for: ' + qtyText);

                                    //         // Only validate if there's a value entered
                                    //         if (currentValue.trim() !== '') {
                                    //             var numericValue = parseInt(currentValue);
                                                
                                    //             // Check for special characters (backup check)
                                    //             if (/[+-]/.test(currentValue)) {
                                    //                 Swal.fire({
                                    //                     title: 'Invalid Quantity!',
                                    //                     text: 'Value cannot contain special characters like - or +',
                                    //                     icon: 'info',
                                    //                     confirmButtonText: 'OK'
                                    //                 });
                                    //                 $input.val(initialValue);
                                    //                 return;
                                    //             }

                                    //             // Check divisibility
                                    //             if (!isNaN(numericValue) && numericValue % parseInt(qtyText) !== 0) {
                                    //                 Swal.fire({
                                    //                     title: 'Invalid Quantity!',
                                    //                     text: 'Value must be divisible by ' + qtyText,
                                    //                     icon: 'info',
                                    //                     confirmButtonText: 'OK'
                                    //                 });
                                    //                 $input.val(initialValue);
                                    //             }
                                    //         }
                                    //     });

                                    //     // Add paste event handling
                                    //     $(this).find('input.quantity-input').on('paste', function () {
                                    //         var $input = $(this);
                                    //         var initialValue = $input.data('original');

                                    //         setTimeout(function() {
                                    //             var currentValue = $input.val();
                                                
                                    //             // Check for special characters in pasted content
                                    //             if (/[+-]/.test(currentValue)) {
                                    //                 Swal.fire({
                                    //                     title: 'Invalid Quantity!',
                                    //                     text: 'Value cannot contain special characters like - or +',
                                    //                     icon: 'info',
                                    //                     confirmButtonText: 'OK'
                                    //                 });
                                    //                 $input.val(initialValue);
                                    //             }
                                    //         }, 10);
                                    //     });

                                    //     // delete button functionality
                                    //     $row.find('.delete-row-btn').click(function () {
                                    //         var $currentRow = $(this).closest('tr');
                                    //         var rowId = $currentRow.data('id');
                                    //         console.log('Row ID:', rowId);


                                    //         // SweetAlert confirmation
                                    //         Swal.fire({
                                    //             title: 'Do you want to delete the selected item?',
                                    //             icon: 'warning',
                                    //             showCancelButton: true,
                                    //             confirmButtonColor: '#3085d6',
                                    //             cancelButtonColor: '#d33',
                                    //             confirmButtonText: 'Yes'
                                    //         }).then((result) => {
                                    //             if (result.isConfirmed) {
                                    //                 // AJAX call to delete the item
                                    //                 $.ajax({
                                    //                     url: handler,
                                    //                     type: 'POST',
                                    //                     data: {
                                    //                         delete_item: true,
                                    //                         item_id: rowId
                                    //                     },
                                    //                     dataType: 'json',
                                    //                     success: function (response) {
                                    //                         if (response.status === 'success') {
                                    //                             // Remove the row from the table
                                    //                             $currentRow.remove();

                                    //                             // Show success message
                                    //                             Swal.fire({
                                    //                                 title: 'Deleted!',
                                    //                                 text: 'The item has been successfully deleted.',
                                    //                                 icon: 'success'
                                    //                             });
                                    //                             $('#so_number').trigger('change');

                                    //                         } else {
                                    //                             // Show error message
                                    //                             Swal.fire({
                                    //                                 title: 'Error!',
                                    //                                 text: response.message || 'Failed to delete the item.',
                                    //                                 icon: 'error'
                                    //                             });
                                    //                         }
                                    //                     },
                                    //                     error: function (xhr, status, error) {
                                    //                         Swal.fire({
                                    //                             title: 'Error!',
                                    //                             text: 'An error occurred while deleting the item: ' + error,
                                    //                             icon: 'error'
                                    //                         });
                                    //                     }
                                    //                 });
                                    //             }
                                    //         });
                                    //     });
                                    // });

                                    // ai (nagiging editable yung currentStatus is 3 AND remaining is 0)
                                    // $('#final-items-table tbody tr').each(function () {
                                    //     var $row = $(this);
                                    //     var currentStatus = $row.data('current-status');
                                    //     var remaining = $row.data('remaining');
                                        
                                    //     // Select only Type, Model, Description, and Brand columns
                                    //     var editableColumns = [2, 3, 4, 5, 6, 7, 9]; // Column indices (0-based)

                                    //     // Determine if row should be editable based on your requirements
                                    //     var isRowEditable = false;
                                        
                                    //     if (currentStatus === 0 || currentStatus === 5 || currentStatus === 6 || currentStatus === 3) {
                                    //         isRowEditable = true;
                                    //     } else if (currentStatus === 3 && remaining !== 0) {
                                    //         // currentStatus 3 is editable ONLY if remaining is NOT 0
                                    //         isRowEditable = true;
                                    //     }
                                    //     // All other cases (including currentStatus === 3 AND remaining === 0) are not editable

                                    //     $(this).find('td').each(function (index) {
                                    //         var currentText = $(this).text().trim();
                                            
                                    //         // Handle editable columns (2-9)
                                    //         if (editableColumns.includes(index)) {
                                    //             if (isRowEditable) {
                                    //                 // Make editable
                                    //                 if (index === 3) { // Type column
                                    //                     $(this).html(`
                                    //                         <input type="text" value="${currentText}" 
                                    //                             class="form-control" 
                                    //                             list="type-list"
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;"
                                    //                         >
                                    //                     `);
                                    //                 } else if (index === 7) { // Brand column
                                    //                     $(this).html(`
                                    //                         <input type="text" value="${currentText}" 
                                    //                             class="form-control" 
                                    //                             list="brand-list"
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;"
                                    //                         >
                                    //                     `);
                                    //                 } else if (index === 4) { // Model column
                                    //                     $(this).html(`
                                    //                         <input type="text" value="${currentText}"
                                    //                             class="form-control"
                                    //                             list="model-list"
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;"
                                    //                         >
                                    //                     `);
                                    //                 } else if (index === 6) { // Description column
                                    //                     var descriptions = currentText.split('- ').filter(Boolean);
                                    //                     var descriptionHtml = '';
                                    //                     descriptions.forEach(description => {
                                    //                         descriptionHtml += `
                                    //                             <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                                 <textarea
                                    //                                     class="form-control original-description"
                                    //                                     id="original-description"
                                    //                                     style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                    //                                     title="Left click on the mouse then press enter to add a new description"
                                    //                                     rows="3"
                                    //                                     readonly
                                    //                                 >${description}</textarea>

                                    //                                 <span class="remove-current-description-btn" style="cursor: pointer; margin-left: 10px; display: none;">
                                    //                                     <i class="fas fa-minus-circle text-danger"></i>
                                    //                                 </span>
                                                                    
                                    //                             </div>
                                    //                         `;
                                    //                     });
                                    //                     $(this).html(`
                                    //                         <div class="description-container">
                                    //                             <div class="original-description-wrapper">
                                    //                                 ${descriptionHtml}
                                    //                             </div>
                                    //                             <div class="additional-descriptions-wrapper">
                                    //                                 <!-- Additional description fields will be added here -->
                                    //                             </div>
                                    //                         </div>
                                    //                     `);
                                    //                 } else if (index === 9) { // Remaining column
                                    //                     $(this).html(`
                                    //                         <div class="partial-container">
                                    //                             <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                                 <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                    //                             </div>
                                    //                         </div>
                                    //                     `);
                                    //                 } else {
                                    //                     // For other editable columns
                                    //                     $(this).html(`
                                    //                         <input type="text" value="${currentText}" 
                                    //                             class="form-control" 
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;"
                                    //                         >
                                    //                     `);
                                    //                 }
                                    //             } else {
                                    //                 // Make non-editable
                                    //                 $(this).attr('contenteditable', 'false');
                                    //                 $(this).css({
                                    //                     'cursor': 'not-allowed'
                                    //                 });
                                    //                 $(this).prop('title', 'Unable to edit this row, it is pending for checking and approval.');

                                    //                 if (index === 3) { // Type column
                                    //                     $(this).html(`
                                    //                         <input type="text" value="${currentText}" 
                                    //                             class="form-control" 
                                    //                             list="type-list"
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;"
                                    //                             readonly
                                    //                             disabled
                                    //                         >
                                    //                     `);
                                    //                 } else if (index === 7) { // Brand column
                                    //                     $(this).html(`
                                    //                         <input type="text" value="${currentText}" 
                                    //                             class="form-control" 
                                    //                             list="brand-list"
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;"
                                    //                             readonly
                                    //                             disabled
                                    //                         >
                                    //                     `);
                                    //                 } else if (index === 4) { // Model column
                                    //                     $(this).html(`
                                    //                         <input type="text" value="${currentText}"
                                    //                             class="form-control"
                                    //                             list="model-list"
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;"
                                    //                             readonly
                                    //                             disabled
                                    //                         >
                                    //                     `);
                                    //                 } else if (index === 6) { // Description column
                                    //                     var descriptions = currentText.split('- ').filter(Boolean);
                                    //                     var descriptionHtml = '';
                                    //                     descriptions.forEach(description => {
                                    //                         descriptionHtml += `
                                    //                             <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                                 <textarea
                                    //                                     class="form-control original-description"
                                    //                                     id="original-description"
                                    //                                     style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                    //                                     title="Left click on the mouse then press enter to add a new description"
                                    //                                     rows="3"
                                    //                                     readonly
                                    //                                 >${description}</textarea>
                                                                    
                                    //                             </div>
                                    //                         `;
                                    //                     });
                                    //                     $(this).html(descriptionHtml);
                                    //                 } else if (index === 9) { // Remaining column
                                    //                     $(this).html(`
                                    //                         <div class="partial-container">
                                    //                             <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                    //                                 <input class="form-control original-partial" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${currentText}" type="text" readonly>
                                    //                             </div>
                                    //                         </div>
                                    //                     `);
                                    //                 } else {
                                    //                     // For other non-editable columns
                                    //                     $(this).html(`
                                    //                         <input type="text" value="${currentText}" 
                                    //                             class="form-control" 
                                    //                             style="width: 80%;
                                    //                             background: transparent;
                                    //                             border: none;
                                    //                             -webkit-box-shadow: none;
                                    //                             -moz-box-shadow: none;
                                    //                             text-align: center;"
                                    //                             readonly
                                    //                             disabled
                                    //                         >
                                    //                     `);
                                    //                 }
                                    //             }
                                    //         }

                                    //         // Handle quantity columns (index >= 11)
                                    //         if (index >= 11) {
                                    //             if (isRowEditable) {
                                    //                 // Make quantity columns editable
                                    //                 $(this).html(`
                                    //                     <input type="number" 
                                    //                         id="item-qty"
                                    //                         value="${currentText == 0 ? '' : currentText}" 
                                    //                         class="form-control quantity-input" 
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;"
                                    //                         min="0"
                                    //                         data-original="${currentText}"
                                    //                     >
                                    //                 `);
                                    //             } else {
                                    //                 // Make quantity columns non-editable
                                    //                 $(this).html(`
                                    //                     <input type="number" 
                                    //                         value="${currentText == 0 ? '' : currentText}" 
                                    //                         class="form-control" 
                                    //                         style="width: 80%;
                                    //                         background: transparent;
                                    //                         border: none;
                                    //                         -webkit-box-shadow: none;
                                    //                         -moz-box-shadow: none;
                                    //                         text-align: center;
                                    //                         color: #666;
                                    //                         cursor: not-allowed;"
                                    //                         readonly
                                    //                         disabled
                                    //                     >
                                    //                 `);
                                    //             }
                                    //         }
                                    //     });

                                    //     // Add keypress event for special character prevention
                                    //     $(this).find('input.quantity-input').on('keypress', function (e) {
                                    //         var char = String.fromCharCode(e.which);
                                    //         if (char === '+' || char === '-') {
                                    //             e.preventDefault();
                                    //             Swal.fire({
                                    //                 title: 'Invalid Quantity!',
                                    //                 text: 'Value cannot contain special characters like - or +',
                                    //                 icon: 'info',
                                    //                 confirmButtonText: 'OK'
                                    //             });
                                    //             return false;
                                    //         }
                                    //     });

                                    //     // Add keydown event to trigger validation on Enter key
                                    //     $(this).find('input.quantity-input').on('keydown', function (e) {
                                    //         if (e.which === 13 || e.keyCode === 13) {
                                    //             e.preventDefault();
                                                
                                    //             var $input = $(this);
                                    //             var initialValue = $input.data('original');
                                    //             var currentValue = $input.val();
                                                
                                    //             var columnIndex = $input.closest('td').index();
                                    //             var secondRowHeaders = $('#final-items-table thead tr:nth-child(2) th');
                                    //             var qtyText = secondRowHeaders.eq(columnIndex - 10).text().trim();

                                    //             if (currentValue.trim() !== '') {
                                    //                 var numericValue = parseInt(currentValue);
                                                    
                                    //                 if (/[+-]/.test(currentValue)) {
                                    //                     Swal.fire({
                                    //                         title: 'Invalid Quantity!',
                                    //                         text: 'Value cannot contain special characters like - or +',
                                    //                         icon: 'info',
                                    //                         confirmButtonText: 'OK'
                                    //                     });
                                    //                     $input.val(initialValue);
                                    //                     return;
                                    //                 }

                                    //                 if (!isNaN(numericValue) && numericValue % parseInt(qtyText) !== 0) {
                                    //                     Swal.fire({
                                    //                         title: 'Invalid Quantity!',
                                    //                         text: 'Value must be divisible by ' + qtyText,
                                    //                         icon: 'info',
                                    //                         confirmButtonText: 'OK'
                                    //                     });
                                    //                     $input.val(initialValue);
                                    //                 }
                                    //             }
                                    //         }
                                    //     });

                                    //     $(this).find('input.quantity-input').on('blur', function () {
                                    //         var $input = $(this);
                                    //         var initialValue = $input.data('original');
                                    //         var currentValue = $input.val();
                                            
                                    //         var columnIndex = $(this).closest('td').index();
                                    //         var secondRowHeaders = $('#final-items-table thead tr:nth-child(2) th');
                                    //         var qtyText = secondRowHeaders.eq(columnIndex - 10).text().trim();

                                    //         if (currentValue.trim() !== '') {
                                    //             var numericValue = parseInt(currentValue);
                                                
                                    //             if (/[+-]/.test(currentValue)) {
                                    //                 Swal.fire({
                                    //                     title: 'Invalid Quantity!',
                                    //                     text: 'Value cannot contain special characters like - or +',
                                    //                     icon: 'info',
                                    //                     confirmButtonText: 'OK'
                                    //                 });
                                    //                 $input.val(initialValue);
                                    //                 return;
                                    //             }

                                    //             if (!isNaN(numericValue) && numericValue % parseInt(qtyText) !== 0) {
                                    //                 Swal.fire({
                                    //                     title: 'Invalid Quantity!',
                                    //                     text: 'Value must be divisible by ' + qtyText,
                                    //                     icon: 'info',
                                    //                     confirmButtonText: 'OK'
                                    //                 });
                                    //                 $input.val(initialValue);
                                    //             }
                                    //         }
                                    //     });

                                    //     // Add paste event handling
                                    //     $(this).find('input.quantity-input').on('paste', function () {
                                    //         var $input = $(this);
                                    //         var initialValue = $input.data('original');

                                    //         setTimeout(function() {
                                    //             var currentValue = $input.val();
                                                
                                    //             if (/[+-]/.test(currentValue)) {
                                    //                 Swal.fire({
                                    //                     title: 'Invalid Quantity!',
                                    //                     text: 'Value cannot contain special characters like - or +',
                                    //                     icon: 'info',
                                    //                     confirmButtonText: 'OK'
                                    //                 });
                                    //                 $input.val(initialValue);
                                    //             }
                                    //         }, 10);
                                    //     });

                                    //     // Delete button functionality
                                    //     $row.find('.delete-row-btn').click(function () {
                                    //         var $currentRow = $(this).closest('tr');
                                    //         var rowId = $currentRow.data('id');
                                    //         console.log('Row ID:', rowId);

                                    //         Swal.fire({
                                    //             title: 'Do you want to delete the selected item?',
                                    //             icon: 'warning',
                                    //             showCancelButton: true,
                                    //             confirmButtonColor: '#3085d6',
                                    //             cancelButtonColor: '#d33',
                                    //             confirmButtonText: 'Yes'
                                    //         }).then((result) => {
                                    //             if (result.isConfirmed) {
                                    //                 $.ajax({
                                    //                     url: handler,
                                    //                     type: 'POST',
                                    //                     data: {
                                    //                         delete_item: true,
                                    //                         item_id: rowId
                                    //                     },
                                    //                     dataType: 'json',
                                    //                     success: function (response) {
                                    //                         if (response.status === 'success') {
                                    //                             $currentRow.remove();
                                    //                             Swal.fire({
                                    //                                 title: 'Deleted!',
                                    //                                 text: 'The item has been successfully deleted.',
                                    //                                 icon: 'success'
                                    //                             });
                                    //                             $('#so_number').trigger('change');
                                    //                         } else {
                                    //                             Swal.fire({
                                    //                                 title: 'Error!',
                                    //                                 text: response.message || 'Failed to delete the item.',
                                    //                                 icon: 'error'
                                    //                             });
                                    //                         }
                                    //                     },
                                    //                     error: function (xhr, status, error) {
                                    //                         Swal.fire({
                                    //                             title: 'Error!',
                                    //                             text: 'An error occurred while deleting the item: ' + error,
                                    //                             icon: 'error'
                                    //                         });
                                    //                     }
                                    //                 });
                                    //             }
                                    //         });
                                    //     });
                                    // });

                                    // // Make specific columns editable for partial-items-table
                                    $('#p-items-table tbody tr').each(function () {
                                        // Select only Remarks columns
                                        var editableColumns = [9]; // Column indices (0-based)

                                        var row = $(this);
                                        var checkbox = row.find('.item-checkbox-partial');
                                        var inputs = row.find('input, select, textarea');
                                        var partialQtyInputs = row.find('td.partial-qty input.partial-qty');

                                        checkbox.change(function () {
                                            if (checkbox.is(':checked')) {
                                                // Enable editing when checkbox is checked
                                                row.find('td').each(function (index) {
                                                    if (editableColumns.includes(index)) {
                                                        var currentText = $(this).text().trim();

                                                        // Handle Remarks column (index 9)
                                                        if (index === 9) { // Remarks column
                                                            $(this).html(`
                                                                <textarea
                                                                    class="form-control remarks"
                                                                    id="remarks"
                                                                    style=" width: 80%; background: transparent; border: none; box-shadow: none; text-align: center;"
                                                                    title="Add Remarks"
                                                                    rows="3"
                                                                >${(currentText === "null") ? '' : currentText}</textarea>
                                                            `);
                                                        }
                                                    }
                                                });
                                                
                                                // Enable partial-qty inputs ONLY if they're not complete
                                                row.find('td.partial-qty').each(function() {
                                                    var input = $(this).find('input.partial-qty');
                                                    var currentValue = input.val();
                                                    var itemQty = $(this).prev().text().trim();
                                                    
                                                    // Only enable if not complete
                                                    var isComplete = (itemQty == currentValue || itemQty === '');
                                                    if (!isComplete) {
                                                        input.prop('readonly', false);
                                                    }
                                                });
                                                
                                                inputs.not('.partial-qty').prop('readonly', false);
                                                
                                            } else {
                                                // Disable editing when checkbox is unchecked
                                                row.find('td').each(function (index) {
                                                    if (editableColumns.includes(index)) {
                                                        var input = $(this).find('textarea, input, select');
                                                        if (input.length > 0) {
                                                            var currentValue = input.val() || input.text();
                                                            $(this).html(currentValue);
                                                        }
                                                    }
                                                });
                                                
                                                // Disable ALL partial-qty inputs when unchecked
                                                row.find('td.partial-qty input.partial-qty').prop('readonly', true);
                                                inputs.prop('readonly', true);
                                            }
                                        });

                                        // Initialize each row based on checkbox state
                                        row.find('td').each(function (index) {
                                            if ($(this).hasClass('partial-qty')) {
                                                var itemNo = $(this).prev('.item-qty').data('original'); // hindi naka-times sa qty
                                                var currentText = $(this).text().trim();
                                                var itemQty = $(this).prev().text().trim(); // nakatimes na sa qty value

                                                var partialColor = (itemQty == currentText) ? 'color: green;' : 'color: red;';
                                                var value = (itemQty === '') ? '' : currentText;

                                                // console.log("itemQty:", itemQty);
                                                // console.log("currentText:", currentText);

                                                // Create the input but set readonly based on checkbox state and completion status
                                                // If itemQty equals currentText or itemQty is empty, always readonly
                                                // Otherwise, readonly only if checkbox is not checked
                                                var isComplete = (itemQty == currentText || itemQty === '');
                                                var isReadonly = isComplete || !checkbox.is(':checked');
                                                var readonlyAttr = isReadonly ? 'readonly' : '';

                                                // console.log("isComplete:", isComplete);
                                                // console.log("isReadonly:", isReadonly);

                                                var disabledCheckbox = row.find('.item-checkbox-disabled');
    
                                                // Prevent any interaction with disabled checkboxes
                                                disabledCheckbox.on('change click', function(e) {
                                                    e.preventDefault();
                                                    e.stopPropagation();
                                                    $(this).prop('checked', false); // Always keep unchecked
                                                    return false;
                                                });

                                                $(this).html(`
                                                    <input class="form-control partial-qty" 
                                                        style="${partialColor} width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-decoration: underline; font-size: .75rem; text-align: center;" 
                                                        value="${value}" 
                                                        type="number" 
                                                        min="0" 
                                                        max="${itemQty}" 
                                                        data-original="${value}" 
                                                        data-item-no="${$(this).data('item-no')}" 
                                                        data-initial-qty="${itemNo}"
                                                        ${readonlyAttr}>
                                                `);

                                                // Add keypress event for special character prevention
                                                $(this).find('input.partial-qty').on('keypress', function (e) {
                                                    var char = String.fromCharCode(e.which);
                                                    if (char === '+' || char === '-') {
                                                        e.preventDefault(); // Prevent the character from being entered
                                                        Swal.fire({
                                                            title: 'Invalid Quantity!',
                                                            text: 'Value cannot contain special characters like - or +',
                                                            icon: 'info',
                                                            confirmButtonText: 'OK'
                                                        });
                                                        return false;
                                                    }
                                                });

                                                // Add keydown event to trigger validation on Enter key
                                                $(this).find('input.partial-qty').on('keydown', function (e) {
                                                    if (e.which === 13 || e.keyCode === 13) { // Enter key
                                                        e.preventDefault(); // Prevent default Enter behavior
                                                        
                                                        var $input = $(this);
                                                        var initialValue = parseInt($input.data('original')) || 0;
                                                        var currentValue = $input.val();
                                                        
                                                        // Only validate if there's a value entered
                                                        if (currentValue.trim() !== '') {
                                                            var numericValue = parseInt(currentValue) || 0;
                                                            
                                                            // Check for special characters (backup check)
                                                            if (/[+-]/.test(currentValue)) {
                                                                Swal.fire({
                                                                    title: 'Invalid Quantity!',
                                                                    text: 'Value cannot contain special characters like - or +',
                                                                    icon: 'info',
                                                                    confirmButtonText: 'OK'
                                                                });
                                                                $input.val($input.data('original'));
                                                                return;
                                                            }

                                                            // Calculate how much can be added
                                                            var remainingQty = itemQty - initialValue;
                                                            
                                                            // Check if input exceeds remaining quantity
                                                            if (!isNaN(numericValue) && numericValue > remainingQty) {
                                                                Swal.fire({
                                                                    title: 'Invalid Input!',
                                                                    text: 'You can only add ' + remainingQty + ' more for this component',
                                                                    icon: 'info',
                                                                    confirmButtonText: 'OK'
                                                                });
                                                                $input.val($input.data('original'));
                                                                return;
                                                            }

                                                            // Check if total would exceed itemQty
                                                            var totalAfterInput = initialValue + numericValue;
                                                            if (!isNaN(numericValue) && totalAfterInput > itemQty) {
                                                                Swal.fire({
                                                                    title: 'Invalid Input!',
                                                                    text: 'Value must not exceed ' + itemQty,
                                                                    icon: 'info',
                                                                    confirmButtonText: 'OK'
                                                                });
                                                                $input.val($input.data('original'));
                                                            }
                                                        }
                                                    }
                                                });

                                                $(this).find('input.partial-qty').on('blur', function () {
                                                    var $input = $(this);
                                                    var initialValue = parseInt($input.data('original')) || 0;
                                                    var currentValue = $input.val();

                                                    // Only validate if there's a value entered
                                                    if (currentValue.trim() !== '') {
                                                        var numericValue = parseInt(currentValue) || 0;
                                                        
                                                        // Check for special characters (backup check)
                                                        if (/[+-]/.test(currentValue)) {
                                                            Swal.fire({
                                                                title: 'Invalid Quantity!',
                                                                text: 'Value cannot contain special characters like - or +',
                                                                icon: 'info',
                                                                confirmButtonText: 'OK'
                                                            });
                                                            $input.val($input.data('original'));
                                                            return;
                                                        }

                                                        // Calculate how much can be added
                                                        var remainingQty = itemQty - initialValue;
                                                        
                                                        // Check if input exceeds remaining quantity
                                                        if (!isNaN(numericValue) && numericValue > remainingQty) {
                                                            Swal.fire({
                                                                title: 'Invalid Input!',
                                                                text: 'You can only add ' + remainingQty + ' more for this component',
                                                                icon: 'info',
                                                                confirmButtonText: 'OK'
                                                            });
                                                            $input.val($input.data('original'));
                                                            return;
                                                        }

                                                        // Check if total would exceed itemQty
                                                        var totalAfterInput = initialValue + numericValue;
                                                        if (!isNaN(numericValue) && totalAfterInput > itemQty) {
                                                            Swal.fire({
                                                                title: 'Invalid Input!',
                                                                text: 'Value must not exceed ' + itemQty,
                                                                icon: 'info',
                                                                confirmButtonText: 'OK'
                                                            });
                                                            $input.val($input.data('original'));
                                                        }
                                                    }
                                                });

                                                // Add paste event handling
                                                $(this).find('input.partial-qty').on('paste', function () {
                                                    var $input = $(this);
                                                    var initialValue = $input.data('original');

                                                    setTimeout(function() {
                                                        var currentValue = $input.val();
                                                        
                                                        // Check for special characters in pasted content
                                                        if (/[+-]/.test(currentValue)) {
                                                            Swal.fire({
                                                                title: 'Invalid Quantity!',
                                                                text: 'Value cannot contain special characters like - or +',
                                                                icon: 'info',
                                                                confirmButtonText: 'OK'
                                                            });
                                                            $input.val(initialValue);
                                                        }
                                                    }, 10);
                                                });
                                            }
                                        });

                                        // Initialize remarks column based on checkbox state
                                        if (!checkbox.is(':checked')) {
                                            row.find('td').each(function (index) {
                                                if (editableColumns.includes(index)) {
                                                    var currentText = $(this).text().trim();
                                                    $(this).html(currentText);
                                                }
                                            });
                                        }
                                    });
                                    
                                    // Select/Deselect all checkboxes - ROBUST VERSION
                                    $(document).on('change', '#select-all-partial', function () {
                                        var isChecked = $(this).prop('checked');
                                        
                                        // Only affect checkboxes with 'item-checkbox-partial' class (current-status = 0)
                                        $('.item-checkbox-partial').each(function() {
                                            $(this).prop('checked', isChecked).trigger('change');
                                        });
                                        
                                        // Ensure disabled checkboxes stay unchecked
                                        $('.item-checkbox').prop('checked', false);
                                        $('.addendum-checkbox').prop('checked', false);
                                        $('.item-checkbox-disabled').prop('checked', false);
                                    });

                                    // Update select-all checkbox state when individual checkboxes change
                                    $(document).on('change', '.item-checkbox-partial', function () {
                                        // Count only checkboxes with 'item-checkbox-partial' class
                                        var totalSelectableCheckboxes = $('.item-checkbox-partial').length;
                                        var checkedSelectableCheckboxes = $('.item-checkbox-partial:checked').length;
                                        
                                        // Update select-all checkbox state
                                        $('#select-all-partial').prop('checked', totalSelectableCheckboxes > 0 && totalSelectableCheckboxes === checkedSelectableCheckboxes);
                                    });

                                },
                                error: function () {
                                    alert('Error fetching brands');
                                }
                            });


                            // Addendum
                            var addendumRowNum = 1;
                            sortedMatrix.forEach(function (item) {
                                // Calculate total for TOTAL NEW
                                var rowTotal = Object.values(item.items).reduce((sum, itemData) => sum + itemData.calculated_qty, 0);

                                // Calculate OLD TOTAL from orig_qty multiplied by dynamic header quantity
                                var oldTotal = Object.values(item.items).reduce((sum, itemData) => {
                                    // Find the quantity for this item from the dynamic headers
                                    var headerQty = 1;
                                    itemNumbers.forEach(function (itemNo) {
                                        if (itemData.item_no === itemNo) {
                                            headerQty = itemData.qty;
                                        }
                                    });

                                    // Multiply orig_qty by the header quantity
                                    return sum + (itemData.orig_qty * headerQty);
                                }, 0);

                                // Calculate total difference for ADDITIVE/DEDUCTIVE column
                                var totalDiff = Object.values(item.items).reduce((sum, itemData) => sum + (itemData.diff_qty || 0), 0);

                                // Build DESCRIPTION
                                var descriptionLine2 = [item.model, item.description].filter(Boolean).join(', ');
                                var descriptionHtml = `<b>${item.type}</b><br>${descriptionLine2}`;

                                // Build the row HTML
                                var rowHtml = `<tr>
                                    <td style="width: 30px; text-align: center;">
                                        <input type="checkbox" class="addendum-checkbox" data-item-id="${item.id}">
                                    </td>
                                    <td style="text-align: center;">${addendumRowNum++}</td>
                                    <td style="text-align: center;">${item.type}</td>
                                    <td style="text-align: center;">${item.ord_code}</td>
                                    <td style="text-align: center;">${descriptionHtml}</td>
                                    <td style="text-align: center;">${item.brand}</td>
                                    <td style="text-align: center;">`;

                                // Display additive/deductive based on the diff_qty
                                if (totalDiff > 0) {
                                    rowHtml += `<span style="color:green">+${totalDiff}</span>`;
                                } else if (totalDiff < 0) {
                                    rowHtml += `<span style="color:red">${totalDiff}</span>`;
                                } else {
                                    rowHtml += `0`;
                                }

                                rowHtml += `</td>
                                    <td style="text-align: center; color:rgb(1, 66, 6); font-weight: bold; text-decoration: underline; ">${rowTotal}</td> 
                                    <td style="text-align: center; background-color: #daeef3; border-right: 5px solid #8c8c8c">${oldTotal}</td>`;

                                // Add dynamic columns (TOTAL per item)
                                itemNumbers.forEach(function (itemNo) {
                                    var columnValue = '';
                                    Object.values(item.items).forEach(function (itemData) {
                                        if (itemData.item_no === itemNo) {
                                            columnValue = itemData.calculated_qty;
                                            if (itemData.diff_qty > 0) {
                                                columnValue = `<span style="color:green; font-weight: bold">${columnValue}</span>`;
                                            } else if (itemData.diff_qty < 0) {
                                                columnValue = `<span style="color:red; font-weight: bold">${columnValue}</span>`;
                                            }
                                        }
                                    });
                                    rowHtml += `<td style="text-align: center;">${columnValue}</td>`;
                                });

                                rowHtml += '</tr>';
                                addendumTbody.append(rowHtml);
                            });

                            // Select/Deselect all checkboxes - ROBUST VERSION
                            $(document).on('change', '#select-all-addendum-items', function () {
                                var isChecked = $(this).prop('checked');
                                
                                // Only affect checkboxes with 'addendum-checkbox' class
                                $('.addendum-checkbox').each(function() {
                                    $(this).prop('checked', isChecked).trigger('change');
                                });
                                
                                // Ensure disabled checkboxes stay unchecked
                                $('.item-checkbox-partial').prop('checked', false);
                                $('.item-checkbox-disabled').prop('checked', false);
                                $('.item-checkbox').prop('checked', false);
                            });

                            // Update select-all checkbox state when individual checkboxes change
                            $(document).on('change', '.addendum-checkbox', function () {
                                // Count only checkboxes with 'addendum-checkbox' class
                                var totalSelectableCheckboxes = $('.addendum-checkbox').length;
                                var checkedSelectableCheckboxes = $('.addendum-checkbox:checked').length;
                                
                                // Update select-all checkbox state
                                $('#select-all-addendum-items').prop('checked', totalSelectableCheckboxes > 0 && totalSelectableCheckboxes === checkedSelectableCheckboxes);
                            });

                            // partial batches table
                            $.ajax({
                                type: "POST",
                                url: handler,
                                data: {
                                    so_num: $("#text_so_number").val(),
                                    action: 'get_partial_batches'
                                },
                                dataType: "json",
                                success: function (response) {
                                    if (response.length === 0) {
                                        var rowHtml = `<tr><td colspan="12" style="text-align: center; vertical-align: middle;">No Batch(es) Found</td></tr>`;
                                        batchTbody.append(rowHtml);
                                    } else {
                                        $.each(response, function(index, value) {
                                            // Determine who checked the item, or set default text if unavailable
                                            var cBy = value.checked_by_name ? value.checked_by_name : 'for Checking';
                                            var aBy = value.approved_by_name ? value.approved_by_name : 'for Approval';
                                            var cDate = value.date_checked ? value.date_checked : '----';
                                            var aDate = value.date_approved ? value.date_approved : '----';

                                            // value.id is the boc_header_id column sa boc_batch_history
                                            
                                            // Create row HTML
                                            var rowHtml = `<tr>
                                                <td style="text-align: center; vertical-align: middle;">${value.so_number}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="type-list">${value.cust_name}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="model-list">${value.prject_name}</td>
                                                <td style="font-size: .75rem; font-weight: bold; text-align: center; vertical-align: middle;">
                                                    <button type="submit" class="btn btn-info generate-batch-boc" style="color: white; text-decoration: underline;" id="generate-batch-boc" data-so-number="${value.so_number}" data-batch-number="${value.final_batch}"><i class="fa fa-print" style="margin-right: 5px;"></i>GENERATE BOC</button>
                                                </td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${value.prepared_by_name}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="description-list">${value.date_prepared}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="brand-list">${cBy}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${cDate}</td>  
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${aBy}</td>
                                                <td style="text-align: center; vertical-align: middle;">${aDate}</td>
                                                <td style="text-align: center; vertical-align: middle;">
                                                    <button class="btn btn-warning view-batch" style="color: white; style="color: orange; text-decoration: underline;"
                                                    data-h_id="${value.boc_header_id}"
                                                    data-b_id="${value.boc_body_id}"
                                                    data-so-number="${value.so_number}"
                                                    data-cust-name="${value.final_batch}"
                                                    data-prepared-by="${value.prepared_by_name}"
                                                    data-checked-by="${value.checked_by_name}"
                                                    data-approved-by="${value.approved_by_name}" data-toggle="modal" data-target="#batch-modal"
                                                    onclick="$('#batch-so-number').text($(this).data('so-number'));
                                                    $('#batch-batch-number').text($(this).data('cust-name'));
                                                    $('#batch-prepared-by').text($(this).data('prepared-by'));
                                                    $('#batch-checked-by').text($(this).data('checked-by'));
                                                    $('#batch-approved-by').text($(this).data('approved-by'));">
                                                    <i class="fa fa-eye" style="margin-right: 5px;"></i>VIEW</button>
                                                </td>
                                                <td style="text-align: center; vertical-align: middle;">${value.final_batch}</td>`;
                                            rowHtml += '</tr>';

                                            
                                            // <td style="width: 30px; text-align: center; vertical-align: middle;">
                                            //     <input type="checkbox" class="item-checkbox-batch" data-item-id="${value.id}">
                                            // </td>

                                            batchTbody.append(rowHtml);

                                            $(document).on('click', '.view-batch', function() {
                                                var h_id = $(this).data('h_id');
                                                var b_id = $(this).data('b_id');
                                                var so_number = $(this).data('so-number');
                                                var cust_name = $(this).data('cust-name');

                                                // displays only 2 rowdata because of the sorting function
                                                $.ajax({
                                                    type: "POST",
                                                    url: handler,
                                                    data: {
                                                        action: 'get_partial_batches_info',
                                                        so_num: so_number,
                                                        batch: cust_name
                                                    },
                                                    dataType: "json",
                                                    success: function(response) {
                                                        // console.log(response);

                                                        // Check if response has error
                                                        if (response.error) {
                                                            console.error('Error:', response.error);
                                                            return;
                                                        }

                                                        // Initialize variables outside the loop
                                                        var panelNames = [];
                                                        var itemNumbers = [];
                                                        var itemPanelMap = {};
                                                        var matrix = {};

                                                        // First pass: collect and organize data
                                                        response.forEach(function (item) {
                                                            var key = item.boc_type + '|' +
                                                                item.boc_model + '|' +
                                                                item.boc_ord_code + '|' +
                                                                item.boc_description + '|' +
                                                                item.boc_brand + '|' +
                                                                item.Remarks + '|' +
                                                                item.so_number + '|' +
                                                                item.prject_name + '|' +
                                                                item.cust_name;

                                                            // Initialize matrix entry if not exists
                                                            if (!matrix[key]) {
                                                                matrix[key] = {
                                                                    id: item.id,
                                                                    partial: 0,
                                                                    type: item.boc_type,
                                                                    model: item.boc_model,
                                                                    ord_code: item.boc_ord_code,
                                                                    description: item.boc_description,
                                                                    brand: item.boc_brand,
                                                                    remarks: item.Remarks,
                                                                    so_number: item.so_number,
                                                                    project_name: item.prject_name,
                                                                    cust_name: item.cust_name,
                                                                    items: {},
                                                                    panels: {}
                                                                };
                                                            }

                                                            matrix[key].partial += item.comp_partial_qty || 0;

                                                            // Track unique item numbers and panel names
                                                            if (!itemNumbers.includes(item.boc_item_no)) {
                                                                itemNumbers.push(item.boc_item_no);
                                                                itemPanelMap[item.boc_item_no] = item.boc_panel_name;
                                                            }
                                                            if (!panelNames.includes(item.boc_panel_name)) {
                                                                panelNames.push(item.boc_panel_name);
                                                            }

                                                            // Create a unique key for this item and panel combination
                                                            var itemPanelKey = item.boc_item_no + '|' + item.boc_panel_name;

                                                            // Sum up initial quantities for same items in same panel before multiplication
                                                            if (!matrix[key].items[itemPanelKey]) {
                                                                matrix[key].items[itemPanelKey] = {
                                                                    item_no: item.boc_item_no,
                                                                    qty: item.boc_qty || 0,
                                                                    panel: item.boc_panel_name,
                                                                    initial_qty: item.boc_item_qty || 0,
                                                                    comp_partial_qty: item.comp_partial_qty || 0,
                                                                    body_qty: item.body_qty,
                                                                    grouped_items: [item]
                                                                };
                                                            } else {
                                                                // Add to existing initial quantity
                                                                matrix[key].items[itemPanelKey].initial_qty += item.boc_item_qty || 0;
                                                                matrix[key].items[itemPanelKey].grouped_items.push(item);
                                                                matrix[key].items[itemPanelKey].comp_partial_qty += item.comp_partial_qty || 0;
                                                            }

                                                            // Calculate final quantity after grouping
                                                            matrix[key].items[itemPanelKey].calculated_qty =
                                                                matrix[key].items[itemPanelKey].initial_qty *
                                                                matrix[key].items[itemPanelKey].qty;

                                                            matrix[key].items[itemPanelKey].calculated_partial_qty =
                                                                matrix[key].items[itemPanelKey].comp_partial_qty *
                                                                matrix[key].items[itemPanelKey].qty;

                                                            // Update panel totals with new calculated quantity
                                                            matrix[key].panels[item.boc_panel_name] =
                                                                matrix[key].items[itemPanelKey].calculated_qty;

                                                            // Update panel totals with accumulated comp_partial_qty
                                                            matrix[key].panels[item.boc_panel_name + '_comp_partial'] =
                                                                matrix[key].items[itemPanelKey].calculated_partial_qty;
                                                        });

                                                        // Sort item numbers
                                                        itemNumbers.sort(function (a, b) {
                                                            return parseInt(a) - parseInt(b);
                                                        });

                                                        // Sort matrix by type
                                                        var sortedMatrix = Object.values(matrix).sort(function (a, b) {
                                                            const typeOrder = ['VCB', 'ACB', 'MCCB', 'MCB'];
                                                            const aIndex = typeOrder.indexOf(a.type);
                                                            const bIndex = typeOrder.indexOf(b.type);
                                                            if (aIndex !== -1 && bIndex !== -1) return aIndex - bIndex;
                                                            if (aIndex !== -1) return -1;
                                                            if (bIndex !== -1) return 1;
                                                            return a.type.localeCompare(b.type);
                                                        });

                                                        // Sort panel names based on the sorted item numbers
                                                        panelNames = itemNumbers.map(function (itemNo) {
                                                            return itemPanelMap[itemNo];
                                                        });

                                                        // Remove duplicates while preserving order
                                                        panelNames = [...new Set(panelNames)];

                                                        // Clear existing table content
                                                        var batchInfoTbody = $('#partial-batches-info-table tbody');
                                                        batchInfoTbody.empty();

                                                        // Render the table rows
                                                        sortedMatrix.forEach(function (item, index) {
                                                            var infoRowNum = index + 1;
                                                            var rowTotal = Object.values(item.items).reduce((sum, itemData) =>
                                                                sum + itemData.calculated_qty, 0);

                                                            // Create row HTML - Fixed the syntax error in data attributes
                                                            var rowHtml = `<tr 
                                                                data-id="${item.id}"
                                                                data-orig-type="${item.type}"
                                                                data-orig-model="${item.model}"
                                                                data-orig-ord-code="${item.ord_code}"
                                                                data-orig-description="${item.description}"
                                                                data-orig-brand="${item.brand}"
                                                                data-orig-remarks="${item.remarks}">
                                                                <td style="text-align: center; vertical-align: middle;">${infoRowNum}</td>
                                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="type-list">${item.type}</td>
                                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="model-list">${item.model}</td>
                                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${item.ord_code}</td>  
                                                                <td style="vertical-align: middle;" contenteditable="false" list="description-list">
                                                                    ${item.description.split('- ').map((desc, idx) => idx === 0 ? desc : '<br>' + desc).join('')}
                                                                </td>
                                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="brand-list">${item.brand}</td>
                                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${item.remarks}</td>
                                                                <td style="font-size: .75rem; font-weight: bold; background-color: #daeef3; text-align: center; vertical-align: middle;">${rowTotal}</td>`;

                                                            // Add columns for each item number
                                                            itemNumbers.forEach(function (itemNo) {
                                                                // Find the calculated qty for this item number
                                                                var columnValue = '';
                                                                var partialValue = '';
                                                                var initialValue = '';
                                                                var productValue = '';
                                                                
                                                                Object.values(item.items).forEach(function (itemData) {
                                                                    console.log(itemData);
                                                                    if (itemData.item_no === itemNo) {
                                                                        columnValue = itemData.calculated_qty;
                                                                        initialValue = itemData.initial_qty;
                                                                        partialValue = itemData.body_qty;
                                                                        productValue = itemData.calculated_partial_qty || 0;
                                                                    }
                                                                });
                                                                
                                                                rowHtml += `<td class="item-qty" style="text-align: center; vertical-align: middle;" data-original="${initialValue}">${columnValue}</td>`;
                                                                rowHtml += `<td style="background-color: #f2f2f2; text-align: center; vertical-align: middle; text-decoration: underline" title="Add partial components to this item" class="partial-qty" data-original="${columnValue === '' ? '' : partialValue}" data-item-no="${itemNo}" data-item-column="${initialValue}">${columnValue === '' ? '' : partialValue}</td>`;
                                                            });

                                                            rowHtml += '</tr>';
                                                            batchInfoTbody.append(rowHtml);
                                                        });

                                                        // Update header rows dynamically
                                                        var $partialThead = $('#partial-batches-info-table thead');
                                                        var $partialItemNoRow = $partialThead.find('tr:nth-child(1)');
                                                        var $partialQtyRow = $partialThead.find('tr:nth-child(2)');
                                                        var $partialTotalRow = $partialThead.find('tr:nth-child(3)');

                                                        // Check if 4th row exists, if not create it, if yes just clear its dynamic content
                                                        var $partialRowLabel = $partialThead.find('tr:nth-child(4)');
                                                        if ($partialRowLabel.length === 0) {
                                                            // Create the 4th row only if it doesn't exist
                                                            $partialTotalRow.after($('<tr>'));
                                                            $partialRowLabel = $partialThead.find('tr:nth-child(4)');
                                                        }

                                                        // Clear existing dynamic columns by class for partial-items-table
                                                        $partialItemNoRow.find('.dynamic-header').remove();
                                                        $partialQtyRow.find('.dynamic-header').remove();
                                                        $partialTotalRow.find('.dynamic-header').remove();
                                                        $partialRowLabel.find('.dynamic-header').remove();

                                                        // Add item numbers to the first row with a class for partial-items-table
                                                        itemNumbers.forEach(function (itemNo) {
                                                            $partialItemNoRow.append($('<th>', {
                                                                class: 'dynamic-header',
                                                                style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                                                colspan: '2',
                                                                text: itemNo
                                                            }));
                                                        });

                                                        // Add qty values to the second row with a class for partial-items-table
                                                        itemNumbers.forEach(function (itemNo) {
                                                            var qtyValue = '-';
                                                            sortedMatrix.forEach(function (item) {
                                                                Object.values(item.items).forEach(function (itemData) {
                                                                    if (itemData.item_no === itemNo) {
                                                                        qtyValue = itemData.qty;
                                                                        return;
                                                                    }
                                                                });
                                                            });
                                                            $partialQtyRow.append($('<th>', {
                                                                class: 'dynamic-header',
                                                                style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                                                colspan: '2',
                                                                text: qtyValue
                                                            }));
                                                        });

                                                        // Add panel names to the third row with a class for partial-items-table
                                                        panelNames.forEach(function (panel) {
                                                            $partialTotalRow.append($('<th>', {
                                                                class: 'dynamic-header',
                                                                style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                                                colspan: '2',
                                                                text: panel
                                                            }));
                                                        });

                                                        // Add VALUE and PARTIAL headers for each panel
                                                        panelNames.forEach(function (panel) {
                                                            $partialRowLabel.append($('<th>', {
                                                                class: 'dynamic-header',
                                                                style: 'font-size: .70rem; font-weight: bold; color: #BEBEBE; min-width: 16px; max-width: 16px; text-align: center;',
                                                                text: 'QTY'
                                                            }));
                                                            $partialRowLabel.append($('<th>', {
                                                                class: 'dynamic-header',
                                                                style: 'font-size: .70rem; font-weight: bold; color: #BEBEBE; min-width: 16px; max-width: 16px; text-align: center;',
                                                                text: 'PAR'
                                                            }));
                                                        });
                                                    },
                                                    error: function(xhr, status, error) {
                                                        console.error('AJAX Error:', error);
                                                        console.error('Status:', status);
                                                        console.error('Response:', xhr.responseText);
                                                    }
                                                });
                                            });
                                        });
                                    }
                                }
                            });

                            // disapproved partial batches table
                            $.ajax({
                                type: "POST",
                                url: handler,
                                data: {
                                    so_num: $("#text_so_number").val(),
                                    action: 'get_disapproved_partial_batches'
                                },
                                dataType: "json",
                                success: function (response) {
                                    if (response.length === 0) {
                                        var rowHtml = `<tr><td colspan="12" style="text-align: center; vertical-align: middle;">No Batch(es) Found</td></tr>`;
                                        disapprovedBatchTbody.append(rowHtml);
                                    } else {
                                        $.each(response, function(index, value) {
                                            // Determine who checked the item, or set default text if unavailable
                                            var cBy = value.checked_by_name ? value.checked_by_name : 'for Checking';
                                            var aBy = value.approved_by_name ? value.approved_by_name : 'for Approval';
                                            var cRemarks = value.checker_remarks ? value.checker_remarks : '----';
                                            var cDate = value.date_checked ? value.date_checked : '----';
                                            var aDate = value.date_approved ? value.date_approved : '----';
                                            var aRemarks = value.approver_remarks ? value.approver_remarks : '----';

                                            // value.id is the boc_header_id column sa boc_batch_history
                                            
                                            // Create row HTML
                                            var rowHtml = `<tr>
                                                <td style="text-align: center; vertical-align: middle;">${value.so_number}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="type-list">${value.cust_name}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="model-list">${value.prject_name}</td>
                                                <td style="font-size: .75rem; font-weight: bold; text-align: center; vertical-align: middle;">
                                                    <button type="submit" class="btn btn-info generate-disapproved-batch-boc" style="color: white; text-decoration: underline;" id="generate-disapproved-batch-boc" data-so-number="${value.so_number}" data-batch-number="${value.final_batch}"><i class="fa fa-print" style="margin-right: 5px;"></i>GENERATE BOC</button>
                                                </td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${value.prepared_by_name}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="description-list">${value.date_prepared}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="brand-list">${cBy}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${cDate}</td>  
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${cRemarks}</td>  
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${aBy}</td>
                                                <td style="text-align: center; vertical-align: middle;">${aDate}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${aRemarks}</td>  
                                                <td style="text-align: center; vertical-align: middle;">
                                                    <button class="btn btn-warning view-batch" style="color: white; style="color: orange; text-decoration: underline;"
                                                    data-h_id="${value.boc_header_id}"
                                                    data-b_id="${value.boc_body_id}"
                                                    data-so-number="${value.so_number}"
                                                    data-cust-name="${value.final_batch}" data-toggle="modal" data-target="#batch-modal"
                                                    onclick="$('#batch-so-number').text($(this).data('so-number')); $('#batch-batch-number').text($(this).data('cust-name'));">
                                                    <i class="fa fa-eye" style="margin-right: 5px;"></i>VIEW</button>
                                                </td>
                                                <td style="text-align: center; vertical-align: middle;">${value.final_batch}</td>`;
                                            rowHtml += '</tr>';

                                            
                                            // <td style="width: 30px; text-align: center; vertical-align: middle;">
                                            //     <input type="checkbox" class="item-checkbox-batch" data-item-id="${value.id}">
                                            // </td>

                                            disapprovedBatchTbody.append(rowHtml);

                                            $(document).on('click', '.view-batch', function() {
                                                var h_id = $(this).data('h_id');
                                                var b_id = $(this).data('b_id');
                                                var so_number = $(this).data('so-number');
                                                var cust_name = $(this).data('cust-name');

                                                // displays only 2 rowdata because of the sorting function
                                                $.ajax({
                                                    type: "POST",
                                                    url: handler,
                                                    data: {
                                                        action: 'get_disapproved_partial_batches_info',
                                                        so_num: so_number,
                                                        batch: cust_name
                                                    },
                                                    dataType: "json",
                                                    success: function(response) {
                                                        // console.log(response);

                                                        // Check if response has error
                                                        if (response.error) {
                                                            console.error('Error:', response.error);
                                                            return;
                                                        }

                                                        // Initialize variables outside the loop
                                                        var panelNames = [];
                                                        var itemNumbers = [];
                                                        var itemPanelMap = {};
                                                        var matrix = {};

                                                        // First pass: collect and organize data
                                                        response.forEach(function (item) {
                                                            var key = item.boc_type + '|' +
                                                                item.boc_model + '|' +
                                                                item.boc_ord_code + '|' +
                                                                item.boc_description + '|' +
                                                                item.boc_brand + '|' +
                                                                item.Remarks + '|' +
                                                                item.so_number + '|' +
                                                                item.prject_name + '|' +
                                                                item.cust_name;

                                                            // Initialize matrix entry if not exists
                                                            if (!matrix[key]) {
                                                                matrix[key] = {
                                                                    id: item.id,
                                                                    partial: 0,
                                                                    type: item.boc_type,
                                                                    model: item.boc_model,
                                                                    ord_code: item.boc_ord_code,
                                                                    description: item.boc_description,
                                                                    brand: item.boc_brand,
                                                                    remarks: item.Remarks,
                                                                    so_number: item.so_number,
                                                                    project_name: item.prject_name,
                                                                    cust_name: item.cust_name,
                                                                    items: {},
                                                                    panels: {}
                                                                };
                                                            }

                                                            matrix[key].partial += item.comp_partial_qty || 0;

                                                            // Track unique item numbers and panel names
                                                            if (!itemNumbers.includes(item.boc_item_no)) {
                                                                itemNumbers.push(item.boc_item_no);
                                                                itemPanelMap[item.boc_item_no] = item.boc_panel_name;
                                                            }
                                                            if (!panelNames.includes(item.boc_panel_name)) {
                                                                panelNames.push(item.boc_panel_name);
                                                            }

                                                            // Create a unique key for this item and panel combination
                                                            var itemPanelKey = item.boc_item_no + '|' + item.boc_panel_name;

                                                            // Sum up initial quantities for same items in same panel before multiplication
                                                            if (!matrix[key].items[itemPanelKey]) {
                                                                matrix[key].items[itemPanelKey] = {
                                                                    item_no: item.boc_item_no,
                                                                    qty: item.boc_qty || 0,
                                                                    panel: item.boc_panel_name,
                                                                    initial_qty: item.boc_item_qty || 0,
                                                                    comp_partial_qty: item.comp_partial_qty || 0,
                                                                    body_qty: item.body_qty,
                                                                    grouped_items: [item]
                                                                };
                                                            } else {
                                                                // Add to existing initial quantity
                                                                matrix[key].items[itemPanelKey].initial_qty += item.boc_item_qty || 0;
                                                                matrix[key].items[itemPanelKey].grouped_items.push(item);
                                                                matrix[key].items[itemPanelKey].comp_partial_qty += item.comp_partial_qty || 0;
                                                            }

                                                            // Calculate final quantity after grouping
                                                            matrix[key].items[itemPanelKey].calculated_qty =
                                                                matrix[key].items[itemPanelKey].initial_qty *
                                                                matrix[key].items[itemPanelKey].qty;

                                                            matrix[key].items[itemPanelKey].calculated_partial_qty =
                                                                matrix[key].items[itemPanelKey].comp_partial_qty *
                                                                matrix[key].items[itemPanelKey].qty;

                                                            // Update panel totals with new calculated quantity
                                                            matrix[key].panels[item.boc_panel_name] =
                                                                matrix[key].items[itemPanelKey].calculated_qty;

                                                            // Update panel totals with accumulated comp_partial_qty
                                                            matrix[key].panels[item.boc_panel_name + '_comp_partial'] =
                                                                matrix[key].items[itemPanelKey].calculated_partial_qty;
                                                        });

                                                        // Sort item numbers
                                                        itemNumbers.sort(function (a, b) {
                                                            return parseInt(a) - parseInt(b);
                                                        });

                                                        // Sort matrix by type
                                                        var sortedMatrix = Object.values(matrix).sort(function (a, b) {
                                                            const typeOrder = ['VCB', 'ACB', 'MCCB', 'MCB'];
                                                            const aIndex = typeOrder.indexOf(a.type);
                                                            const bIndex = typeOrder.indexOf(b.type);
                                                            if (aIndex !== -1 && bIndex !== -1) return aIndex - bIndex;
                                                            if (aIndex !== -1) return -1;
                                                            if (bIndex !== -1) return 1;
                                                            return a.type.localeCompare(b.type);
                                                        });

                                                        // Sort panel names based on the sorted item numbers
                                                        panelNames = itemNumbers.map(function (itemNo) {
                                                            return itemPanelMap[itemNo];
                                                        });

                                                        // Remove duplicates while preserving order
                                                        panelNames = [...new Set(panelNames)];

                                                        // Clear existing table content
                                                        var batchInfoTbody = $('#partial-batches-info-table tbody');
                                                        batchInfoTbody.empty();

                                                        // Render the table rows
                                                        sortedMatrix.forEach(function (item, index) {
                                                            var infoRowNum = index + 1;
                                                            var rowTotal = Object.values(item.items).reduce((sum, itemData) =>
                                                                sum + itemData.calculated_qty, 0);

                                                            // Create row HTML - Fixed the syntax error in data attributes
                                                            var rowHtml = `<tr 
                                                                data-id="${item.id}"
                                                                data-orig-type="${item.type}"
                                                                data-orig-model="${item.model}"
                                                                data-orig-ord-code="${item.ord_code}"
                                                                data-orig-description="${item.description}"
                                                                data-orig-brand="${item.brand}"
                                                                data-orig-remarks="${item.remarks}">
                                                                <td style="text-align: center; vertical-align: middle;">${infoRowNum}</td>
                                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="type-list">${item.type}</td>
                                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="model-list">${item.model}</td>
                                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${item.ord_code}</td>  
                                                                <td style="vertical-align: middle;" contenteditable="false" list="description-list">
                                                                    ${item.description.split('- ').map((desc, idx) => idx === 0 ? desc : '<br>' + desc).join('')}
                                                                </td>
                                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="brand-list">${item.brand}</td>
                                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${item.remarks}</td>
                                                                <td style="font-size: .75rem; font-weight: bold; background-color: #daeef3; text-align: center; vertical-align: middle;">${rowTotal}</td>`;

                                                            // Add columns for each item number
                                                            itemNumbers.forEach(function (itemNo) {
                                                                // Find the calculated qty for this item number
                                                                var columnValue = '';
                                                                var partialValue = '';
                                                                var initialValue = '';
                                                                var productValue = '';
                                                                
                                                                Object.values(item.items).forEach(function (itemData) {
                                                                    console.log(itemData);
                                                                    if (itemData.item_no === itemNo) {
                                                                        columnValue = itemData.calculated_qty;
                                                                        initialValue = itemData.initial_qty;
                                                                        partialValue = itemData.body_qty;
                                                                        productValue = itemData.calculated_partial_qty || 0;
                                                                    }
                                                                });
                                                                
                                                                rowHtml += `<td class="item-qty" style="text-align: center; vertical-align: middle;" data-original="${initialValue}">${columnValue}</td>`;
                                                                rowHtml += `<td style="background-color: #f2f2f2; text-align: center; vertical-align: middle; text-decoration: underline" title="Add partial components to this item" class="partial-qty" data-original="${columnValue === '' ? '' : partialValue}" data-item-no="${itemNo}" data-item-column="${initialValue}">${columnValue === '' ? '' : partialValue}</td>`;
                                                            });

                                                            rowHtml += '</tr>';
                                                            batchInfoTbody.append(rowHtml);
                                                        });

                                                        // Update header rows dynamically
                                                        var $partialThead = $('#partial-batches-info-table thead');
                                                        var $partialItemNoRow = $partialThead.find('tr:nth-child(1)');
                                                        var $partialQtyRow = $partialThead.find('tr:nth-child(2)');
                                                        var $partialTotalRow = $partialThead.find('tr:nth-child(3)');

                                                        // Check if 4th row exists, if not create it, if yes just clear its dynamic content
                                                        var $partialRowLabel = $partialThead.find('tr:nth-child(4)');
                                                        if ($partialRowLabel.length === 0) {
                                                            // Create the 4th row only if it doesn't exist
                                                            $partialTotalRow.after($('<tr>'));
                                                            $partialRowLabel = $partialThead.find('tr:nth-child(4)');
                                                        }

                                                        // Clear existing dynamic columns by class for partial-items-table
                                                        $partialItemNoRow.find('.dynamic-header').remove();
                                                        $partialQtyRow.find('.dynamic-header').remove();
                                                        $partialTotalRow.find('.dynamic-header').remove();
                                                        $partialRowLabel.find('.dynamic-header').remove();

                                                        // Add item numbers to the first row with a class for partial-items-table
                                                        itemNumbers.forEach(function (itemNo) {
                                                            $partialItemNoRow.append($('<th>', {
                                                                class: 'dynamic-header',
                                                                style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                                                colspan: '2',
                                                                text: itemNo
                                                            }));
                                                        });

                                                        // Add qty values to the second row with a class for partial-items-table
                                                        itemNumbers.forEach(function (itemNo) {
                                                            var qtyValue = '-';
                                                            sortedMatrix.forEach(function (item) {
                                                                Object.values(item.items).forEach(function (itemData) {
                                                                    if (itemData.item_no === itemNo) {
                                                                        qtyValue = itemData.qty;
                                                                        return;
                                                                    }
                                                                });
                                                            });
                                                            $partialQtyRow.append($('<th>', {
                                                                class: 'dynamic-header',
                                                                style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                                                colspan: '2',
                                                                text: qtyValue
                                                            }));
                                                        });

                                                        // Add panel names to the third row with a class for partial-items-table
                                                        panelNames.forEach(function (panel) {
                                                            $partialTotalRow.append($('<th>', {
                                                                class: 'dynamic-header',
                                                                style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                                                colspan: '2',
                                                                text: panel
                                                            }));
                                                        });

                                                        // Add VALUE and PARTIAL headers for each panel
                                                        panelNames.forEach(function (panel) {
                                                            $partialRowLabel.append($('<th>', {
                                                                class: 'dynamic-header',
                                                                style: 'font-size: .70rem; font-weight: bold; color: #BEBEBE; min-width: 16px; max-width: 16px; text-align: center;',
                                                                text: 'QTY'
                                                            }));
                                                            $partialRowLabel.append($('<th>', {
                                                                class: 'dynamic-header',
                                                                style: 'font-size: .70rem; font-weight: bold; color: #BEBEBE; min-width: 16px; max-width: 16px; text-align: center;',
                                                                text: 'PAR'
                                                            }));
                                                        });
                                                    },
                                                    error: function(xhr, status, error) {
                                                        console.error('AJAX Error:', error);
                                                        console.error('Status:', status);
                                                        console.error('Response:', xhr.responseText);
                                                    }
                                                });
                                            });
                                        });
                                    }
                                }
                            });

                            // drafts table
                            $.ajax({
                                type: "POST",
                                url: handler,
                                data: {
                                    so_num: $("#text_so_number").val(),
                                    action: 'get_drafts'
                                },
                                dataType: "json",
                                success: function (response) {
                                    var rowNum = 1;
                                    if (response.length === 0) {
                                        var rowHtml = `<tr><td colspan="6" style="text-align: center; vertical-align: middle;">No Draft(s) Found</td></tr>`;
                                        draftsTBody.append(rowHtml);
                                    } else {
                                        $.each(response, function(index, value) {
                                        
                                            var oldDate = new Date(value.date_time_drafted);
                                            var date = ('0' + (oldDate.getMonth() + 1)).slice(-2) + '/' + ('0' + oldDate.getDate()).slice(-2) + '/' + oldDate.getFullYear();
                                            var time = oldDate.toLocaleTimeString('en-GB');
                                            
                                            // Create row HTML
                                            var rowHtml = `
                                                <tr>
                                                <td style="text-align: center; vertical-align: middle;">${rowNum++}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="type-list">${value.general_remarks}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="type-list">${value.batch}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="model-list">${date}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${time}</td>
                                                <td style="text-align: center; vertical-align: middle;">
                                                    <button class="btn btn-warning view-drafts" style="color: white; style="color: orange; text-decoration: underline;"
                                                    data-title="${value.general_remarks}"
                                                    data-date-time="${date} : ${time}" 
                                                    data-old-date="${value.date_time_drafted}"
                                                    data-batch="${value.batch}" data-toggle="modal" data-target="#drafts-modal"
                                                    onclick="$('#text_title').text($(this).data('title')); $('#text_date_time').text($(this).data('date-time')); $('#text-batch').text($(this).data('batch'));"><i class="fa fa-eye" style="margin-right: 5px;"></i>VIEW</button>
                                                </td>`;

                                                // <td style="width: 30px; text-align: center; vertical-align: middle;">
                                                //     <input type="checkbox" class="item-checkbox" data-item-id="${value.ibb_id}">
                                                // </td>

                                                //  <button type="submit" class="btn btn-success save-draft" style="color: white; style="color: orange; text-decoration: underline;"
                                                //     data-title="${value.general_remarks}"
                                                //     data-date-time="${date} : ${time}" 
                                                //     data-old-date="${value.date_time_drafted}">
                                                //  SAVE</button>
                                                
                                                // <td style="width: 30px; text-align: center; vertical-align: middle;">
                                                //     <input type="checkbox" class="item-checkbox" data-item-id="${value.ibb_id}">
                                                // </td>

                                            rowHtml += '</tr>';

                                            draftsTBody.append(rowHtml);

                                            $(document).on('click', '.view-drafts', function() {
                                                var title = $(this).data('title');
                                                var dateTime = $(this).data('old-date');
                                                var batch = $(this).data('batch');

                                                // alert(dateTime);
                                                
                                                $.ajax({
                                                    type: "POST",
                                                    url: handler,
                                                    data: {
                                                        action: 'get_drafts_info',
                                                        so_num: $("#text_so_number").val(),
                                                        title: title,
                                                        dateTime: dateTime
                                                    },
                                                    dataType: "json",
                                                    success: function(response) {
                                                        // console.log(response);

                                                        // Check if response has error or if success is false
                                                        if (response.error || !response.success) {
                                                            console.error('Error:', response.error || response.message);
                                                            return;
                                                        }

                                                        // Check if items array exists
                                                        if (!response.items || !Array.isArray(response.items)) {
                                                            console.error('No items found in response');
                                                            return;
                                                        }

                                                        // Initialize variables outside the loop
                                                        var panelNames = [];
                                                        var itemNumbers = [];
                                                        var itemPanelMap = {};
                                                        var matrix = {};

                                                        // First pass: collect and organize data
                                                        response.items.forEach(function (item) {
                                                            var key = item.boc_type + '|' +
                                                                item.boc_model + '|' +
                                                                item.boc_ord_code + '|' +
                                                                item.boc_description + '|' +
                                                                item.boc_brand + '|' +
                                                                item.Remarks + '|' +
                                                                item.so_number + '|' +
                                                                item.prject_name + '|' +
                                                                item.cust_name + '|' +
                                                                item.current_status + '|' +
                                                                item.batch;

                                                            // Initialize matrix entry if not exists
                                                            if (!matrix[key]) {
                                                                matrix[key] = {
                                                                    id: item.id,
                                                                    partial: 0,
                                                                    type: item.boc_type,
                                                                    model: item.boc_model,
                                                                    ord_code: item.boc_ord_code,
                                                                    description: item.boc_description,
                                                                    brand: item.boc_brand,
                                                                    remarks: item.boc_remarks,
                                                                    so_number: item.so_number,
                                                                    project_name: item.prject_name,
                                                                    cust_name: item.cust_name,
                                                                    current_status: item.current_status,
                                                                    batch: item.batch,
                                                                    items: {},
                                                                    panels: {}
                                                                };
                                                            }

                                                            matrix[key].partial += item.comp_partial_qty || 0;

                                                            // Track unique item numbers and panel names
                                                            if (!itemNumbers.includes(item.boc_item_no)) {
                                                                itemNumbers.push(item.boc_item_no);
                                                                itemPanelMap[item.boc_item_no] = item.boc_panel_name;
                                                            }
                                                            if (!panelNames.includes(item.boc_panel_name)) {
                                                                panelNames.push(item.boc_panel_name);
                                                            }

                                                            // Create a unique key for this item and panel combination
                                                            var itemPanelKey = item.boc_item_no + '|' + item.boc_panel_name;

                                                            // Sum up initial quantities for same items in same panel before multiplication
                                                            if (!matrix[key].items[itemPanelKey]) {
                                                                matrix[key].items[itemPanelKey] = {
                                                                    item_no: item.boc_item_no,
                                                                    qty: item.boc_qty || 0,
                                                                    panel: item.boc_panel_name,
                                                                    initial_qty: item.boc_item_qty || 0,
                                                                    comp_partial_qty: item.comp_partial_qty || 0,
                                                                    // body_qty: item.body_qty,
                                                                    grouped_items: [item]
                                                                };
                                                            } else {
                                                                // Add to existing initial quantity
                                                                matrix[key].items[itemPanelKey].initial_qty += item.boc_item_qty || 0;
                                                                matrix[key].items[itemPanelKey].grouped_items.push(item);
                                                                matrix[key].items[itemPanelKey].comp_partial_qty += item.comp_partial_qty || 0;
                                                            }

                                                            // Calculate final quantity after grouping
                                                            matrix[key].items[itemPanelKey].calculated_qty =
                                                                matrix[key].items[itemPanelKey].initial_qty *
                                                                matrix[key].items[itemPanelKey].qty;

                                                            matrix[key].items[itemPanelKey].calculated_partial_qty =
                                                                matrix[key].items[itemPanelKey].comp_partial_qty *
                                                                matrix[key].items[itemPanelKey].qty;

                                                            // Update panel totals with new calculated quantity
                                                            matrix[key].panels[item.boc_panel_name] =
                                                                matrix[key].items[itemPanelKey].calculated_qty;

                                                            // Update panel totals with accumulated comp_partial_qty
                                                            matrix[key].panels[item.boc_panel_name + '_comp_partial'] =
                                                                matrix[key].items[itemPanelKey].calculated_partial_qty;
                                                        });

                                                        // Sort item numbers
                                                        itemNumbers.sort(function (a, b) {
                                                            return parseInt(a) - parseInt(b);
                                                        });

                                                        // Sort matrix by type
                                                        var sortedMatrix = Object.values(matrix).sort(function (a, b) {
                                                            const typeOrder = ['VCB', 'ACB', 'MCCB', 'MCB'];
                                                            const aIndex = typeOrder.indexOf(a.type);
                                                            const bIndex = typeOrder.indexOf(b.type);
                                                            if (aIndex !== -1 && bIndex !== -1) return aIndex - bIndex;
                                                            if (aIndex !== -1) return -1;
                                                            if (bIndex !== -1) return 1;
                                                            return a.type.localeCompare(b.type);
                                                        });

                                                        // Sort panel names based on the sorted item numbers
                                                        panelNames = itemNumbers.map(function (itemNo) {
                                                            return itemPanelMap[itemNo];
                                                        });

                                                        // Remove duplicates while preserving order
                                                        panelNames = [...new Set(panelNames)];

                                                        // Clear existing table content
                                                        var draftsInfoTBody = $('#drafts-info-table tbody');
                                                        draftsInfoTBody.empty();

                                                        // Render the table rows
                                                        sortedMatrix.forEach(function (item, index) {
                                                            var infoRowNum = index + 1;
                                                            var rowTotal = Object.values(item.items).reduce((sum, itemData) =>
                                                                sum + itemData.calculated_qty, 0);

                                                            // Calculate total partial (using calculated_partial_qty)
                                                            var totalPartial = Object.values(item.items).reduce((sum, itemData) =>
                                                                sum + (itemData.comp_partial_qty || 0), 0);

                                                            var total_remaining = rowTotal - totalPartial;

                                                            // Create row HTML - Fixed the syntax error in data attributes
                                                            var rowHtml = `<tr 
                                                                data-id="${item.id}"
                                                                data-orig-type="${item.type}"
                                                                data-orig-model="${item.model}"
                                                                data-orig-ord-code="${item.ord_code}"
                                                                data-orig-description="${item.description}"
                                                                data-orig-brand="${item.brand}"
                                                                data-orig-remarks="${item.remarks}"
                                                                data-orig-partial="${item.partial}"
                                                                data-current-status="${item.current_status}"
                                                                data-batch="${item.batch}">
                                                                <td style="width: 30px; text-align: center; vertical-align: middle;">
                                                                    <button class="btn btn-sm delete-draft-row-btn ml-2" style="margin-left: 5px; background: transparent; border: none;" data-item-id="${item.id}">
                                                                        <i class="fas fa-trash" style="color: red;"></i>
                                                                    </button>
                                                                </td>
                                                                <td style="text-align: center; vertical-align: middle;">${infoRowNum}</td>
                                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="type-list">${item.type}</td>
                                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="model-list">${item.model}</td>
                                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${item.ord_code}</td>  
                                                                <td style="vertical-align: middle;" contenteditable="false" list="description-list">
                                                                    ${item.description.split('- ').map((desc, idx) => idx === 0 ? desc : '<br>' + desc).join('')}
                                                                </td>
                                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="brand-list">${item.brand}</td>
                                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false";>${totalPartial}</td>  
                                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${total_remaining}</td>
                                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${item.remarks}</td>
                                                                <td style="font-size: .75rem; font-weight: bold; background-color: #daeef3; text-align: center; vertical-align: middle;">${rowTotal}</td>`;

                                                            // Add columns for each item number
                                                            itemNumbers.forEach(function (itemNo) {
                                                                // Find the calculated qty for this item number
                                                                var columnValue = '';
                                                                var partialValue = '';
                                                                var initialValue = '';
                                                                var productValue = '';
                                                                
                                                                Object.values(item.items).forEach(function (itemData) {
                                                                    console.log(itemData);
                                                                    if (itemData.item_no === itemNo) {
                                                                        columnValue = itemData.calculated_qty;
                                                                        initialValue = itemData.initial_qty;
                                                                        partialValue = itemData.comp_partial_qty;
                                                                        productValue = itemData.calculated_partial_qty || 0;
                                                                    }
                                                                });
                                                                
                                                                rowHtml += `<td class="item-qty-drafts" style="text-align: center; vertical-align: middle;" data-original="${initialValue}">${columnValue}</td>`;
                                                                rowHtml += `<td style="background-color: #f2f2f2; text-align: center; vertical-align: middle; text-decoration: underline" title="Add partial components to this item" class="partial-qty-drafts" data-original="${columnValue === '' ? '' : partialValue}" data-item-no="${itemNo}" data-item-column="${initialValue}">${columnValue === '' ? '' : partialValue}</td>`;
                                                            });
                                                            
                                                            // <td style="width: 30px; text-align: center; vertical-align: middle;">
                                                            //     <input type="checkbox" class="item-checkbox-drafts" data-item-id="${item.id}" >
                                                            // </td>

                                                            // Highlight the row yellow if the current-status is equal to 4
                                                            if (item.current_status === 4 && item.batch === batch) {
                                                                // Use a more sophisticated approach to append background-color to existing styles
                                                                rowHtml = rowHtml.replace(/style="([^"]*)"/g, function(match, existingStyles) {
                                                                    // Check if background-color already exists in the style
                                                                    if (existingStyles.includes('background-color:')) {
                                                                        // Replace existing background-color with yellow
                                                                        return 'style="' + existingStyles.replace(/background-color:\s*[^;]+;?/, 'background-color: #83d9f5ff;') + '"';
                                                                    } else {
                                                                        // Append background-color: yellow to existing styles
                                                                        return 'style="' + existingStyles + (existingStyles.endsWith(';') ? '' : ';') + ' background-color: #83d9f5ff;"';
                                                                    }
                                                                });
                                                            }

                                                            rowHtml += '</tr>';
                                                            draftsInfoTBody.append(rowHtml);
                                                        });

                                                        // Update header rows dynamically
                                                        var $partialThead = $('#drafts-info-table thead');
                                                        var $partialItemNoRow = $partialThead.find('tr:nth-child(1)');
                                                        var $partialQtyRow = $partialThead.find('tr:nth-child(2)');
                                                        var $partialTotalRow = $partialThead.find('tr:nth-child(3)');

                                                        // Check if 4th row exists, if not create it, if yes just clear its dynamic content
                                                        var $partialRowLabel = $partialThead.find('tr:nth-child(4)');
                                                        if ($partialRowLabel.length === 0) {
                                                            // Create the 4th row only if it doesn't exist
                                                            $partialTotalRow.after($('<tr>'));
                                                            $partialRowLabel = $partialThead.find('tr:nth-child(4)');
                                                        }

                                                        // Clear existing dynamic columns by class for partial-items-table
                                                        $partialItemNoRow.find('.dynamic-header').remove();
                                                        $partialQtyRow.find('.dynamic-header').remove();
                                                        $partialTotalRow.find('.dynamic-header').remove();
                                                        $partialRowLabel.find('.dynamic-header').remove();

                                                        // Add item numbers to the first row with a class for partial-items-table
                                                        itemNumbers.forEach(function (itemNo) {
                                                            $partialItemNoRow.append($('<th>', {
                                                                class: 'dynamic-header',
                                                                style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px; border-top: 1px solid #8c8c8c !important;',
                                                                colspan: '2',
                                                                text: itemNo
                                                            }));
                                                        });

                                                        // Add qty values to the second row with a class for partial-items-table
                                                        itemNumbers.forEach(function (itemNo) {
                                                            var qtyValue = '-';
                                                            sortedMatrix.forEach(function (item) {
                                                                Object.values(item.items).forEach(function (itemData) {
                                                                    if (itemData.item_no === itemNo) {
                                                                        qtyValue = itemData.qty;
                                                                        return;
                                                                    }
                                                                });
                                                            });
                                                            $partialQtyRow.append($('<th>', {
                                                                class: 'dynamic-header',
                                                                style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                                                colspan: '2',
                                                                text: qtyValue
                                                            }));
                                                        });

                                                        // Add panel names to the third row with a class for partial-items-table
                                                        panelNames.forEach(function (panel) {
                                                            $partialTotalRow.append($('<th>', {
                                                                class: 'dynamic-header',
                                                                style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                                                colspan: '2',
                                                                text: panel
                                                            }));
                                                        });

                                                        // Add VALUE and PARTIAL headers for each panel
                                                        panelNames.forEach(function (panel) {
                                                            $partialRowLabel.append($('<th>', {
                                                                class: 'dynamic-header',
                                                                style: 'font-size: .70rem; font-weight: bold; color: #BEBEBE; min-width: 16px; max-width: 16px; text-align: center;',
                                                                text: 'QTY'
                                                            }));
                                                            $partialRowLabel.append($('<th>', {
                                                                class: 'dynamic-header',
                                                                style: 'font-size: .70rem; font-weight: bold; color: #BEBEBE; min-width: 16px; max-width: 16px; text-align: center;',
                                                                text: 'PAR'
                                                            }));
                                                        });

                                                        // Make specific columns editable for drafts-info-table
                                                        $('#drafts-info-table tbody tr').each(function () {
                                                            var $row = $(this);
                                                            // Select only Remarks columns
                                                            var editableColumns = [2, 3, 4, 5, 6, 9]; // Column indices (0-based)

                                                            $(this).find('td').each(function (index) {

                                                                // Make cells navigable using arrow keys
                                                                var $editableCells = $('#drafts-info-table tbody tr td input.form-control');
                                                                var currentIndex = 0;

                                                                // Check if this is an editable column
                                                                if (editableColumns.includes(index)) {
                                                                    var currentText = $(this).text().trim();

                                                                    // Handle Remarks column (index 9)
                                                                    if (index === 9) { // Remarks column
                                                                        $(this).html(`
                                                                        <textarea
                                                                            class="form-control remarksDraft"
                                                                            id="remarks"
                                                                            style=" width: 80%; background: transparent; border: none; box-shadow: none; text-align: center;"
                                                                            title="Add Remarks"
                                                                            rows="3"
                                                                        >${(currentText === "null") ? '' : currentText}</textarea>
                                                                    `);
                                                                    } else if (index === 2) { // Type column
                                                                        $(this).html(`
                                                                        <input type="text" value="${currentText}" 
                                                                            class="form-control type" 
                                                                            list="type-list"
                                                                            style="width: 80%;
                                                                            background: transparent;
                                                                            border: none;
                                                                            -webkit-box-shadow: none;
                                                                            -moz-box-shadow: none;
                                                                            text-align: center;"
                                                                        >
                                                                    `);
                                                                    } else if (index === 6) { // Brand column
                                                                        $(this).html(`
                                                                        <input type="text" value="${currentText}" 
                                                                            class="form-control brand" 
                                                                            list="brand-list"
                                                                            style="width: 80%;
                                                                            background: transparent;
                                                                            border: none;
                                                                            -webkit-box-shadow: none;
                                                                            -moz-box-shadow: none;
                                                                            text-align: center;"
                                                                        >
                                                                    `);

                                                                    } else if (index === 3) { // Model column
                                                                        $(this).html(`
                                                                        <input type="text" value="${currentText}"
                                                                            class="form-control model"
                                                                            list="model-list"
                                                                            style="width: 80%;
                                                                            background: transparent;
                                                                            border: none;
                                                                            -webkit-box-shadow: none;
                                                                            -moz-box-shadow: none;
                                                                            text-align: center;"
                                                                        >
                                                                    `);

                                                                    } else if (index === 4) { // Ordering Code column
                                                                        $(this).html(`
                                                                        <input type="text" value="${currentText}"
                                                                            class="form-control ordCode"
                                                                            style="width: 80%;
                                                                            background: transparent;
                                                                            border: none;
                                                                            -webkit-box-shadow: none;
                                                                            -moz-box-shadow: none;
                                                                            text-align: center;"
                                                                        >
                                                                    `);

                                                                    } else if (index === 5) { // Description column
                                                                        var descriptions = currentText.split('- ').filter(Boolean);
                                                                        var descriptionHtml = '';
                                                                        descriptions.forEach(description => {
                                                                            descriptionHtml += `
                                                                                <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                                                                    <textarea
                                                                                        class="form-control original-description"
                                                                                        id="original-description"
                                                                                        style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                                                                        title="Left click on the mouse then press enter to add a new description"
                                                                                        rows="3"
                                                                                        readonly
                                                                                    >${description}</textarea>

                                                                                    <span class="remove-current-description-btn" style="cursor: pointer; margin-left: 10px; display: none;">
                                                                                        <i class="fas fa-minus-circle text-danger"></i>
                                                                                    </span>
                                                                                    
                                                                                </div>
                                                                            `;
                                                                        });
                                                                        $(this).html(`
                                                                            <div class="description-container">
                                                                                <div class="original-description-wrapper">
                                                                                    ${descriptionHtml}
                                                                                </div>
                                                                                <div class="additional-descriptions-wrapper">
                                                                                    <!-- Additional description fields will be added here -->
                                                                                </div>
                                                                            </div>
                                                                        `);

                                                                    } 
                                                                }
                                                            });

                                                            $(this).find('td').each(function (index) {
                                                                if ($(this).hasClass('partial-qty-drafts')) {
                                                                    var itemNo = $(this).prev('.item-qty').data('original'); // hindi naka-times sa qty
                                                                    var currentText = $(this).text().trim();
                                                                    var itemQty = $(this).prev().text().trim(); // nakatimes na sa qty value

                                                                    var partialColor = (itemQty == currentText) ? 'color: green;' : 'color: red;';
                                                                    var readonly = (itemQty == currentText || itemQty === '') ? 'readonly' : '';
                                                                    var value = (itemQty === '') ? '' : currentText;

                                                                    $(this).html(`
                                                                        <input class="form-control partial-qty-drafts"
                                                                        style="${partialColor} 
                                                                        width: 100%; 
                                                                        background: transparent; 
                                                                        border: none; 
                                                                        -webkit-box-shadow: none; 
                                                                        -moz-box-shadow: none; 
                                                                        text-decoration: underline; 
                                                                        font-size: .75rem; text-align: center;" 
                                                                        value="${value}" type="number" min="0" max="${itemQty}" 
                                                                        data-original="${value}" 
                                                                        data-item-no="${$(this).data('item-no')}" 
                                                                        ${readonly}>
                                                                    `);

                                                                    // Add keypress event for special character prevention
                                                                    $(this).find('input.partial-qty-drafts').on('keypress', function (e) {
                                                                        var char = String.fromCharCode(e.which);
                                                                        if (char === '+' || char === '-') {
                                                                            e.preventDefault(); // Prevent the character from being entered
                                                                            Swal.fire({
                                                                                title: 'Invalid Quantity!',
                                                                                text: 'Value cannot contain special characters like - or +',
                                                                                icon: 'info',
                                                                                confirmButtonText: 'OK',
                                                                                customClass: {
                                                                                    container: 'swal-on-top'
                                                                                },
                                                                                didOpen: () => {
                                                                                    const swalContainer = document.querySelector('.swal2-container');
                                                                                    if (swalContainer) {
                                                                                        swalContainer.style.zIndex = '99999';
                                                                                    }
                                                                                }
                                                                            });
                                                                            return false;
                                                                        }
                                                                    });

                                                                    // Add keydown event to trigger validation on Enter key
                                                                    $(this).find('input.partial-qty-drafts').on('keydown', function (e) {
                                                                        if (e.which === 13 || e.keyCode === 13) { // Enter key
                                                                            e.preventDefault(); // Prevent default Enter behavior
                                                                            
                                                                            var $input = $(this);
                                                                            var initialValue = $input.data('original');
                                                                            var currentValue = $input.val();
                                                                            
                                                                            var final = initialValue + currentValue;
                                                                            var lastCounter;
                                                                            var quotient = 0;
                                                                            for (var counter = initialValue; counter < itemQty; counter++) {
                                                                                lastCounter = counter;
                                                                                quotient++;
                                                                                // console.log(lastCounter);
                                                                            }

                                                                            // Only validate if there's a value entered
                                                                            if (currentValue.trim() !== '') {
                                                                                var numericValue = parseInt(currentValue);
                                                                                
                                                                                // Check for special characters (backup check)
                                                                                if (/[+-]/.test(currentValue)) {
                                                                                    Swal.fire({
                                                                                        title: 'Invalid Quantity!',
                                                                                        text: 'Value cannot contain special characters like - or +',
                                                                                        icon: 'info',
                                                                                        confirmButtonText: 'OK',
                                                                                        customClass: {
                                                                                            container: 'swal-on-top'
                                                                                        },
                                                                                        didOpen: () => {
                                                                                            const swalContainer = document.querySelector('.swal2-container');
                                                                                            if (swalContainer) {
                                                                                                swalContainer.style.zIndex = '99999';
                                                                                            }
                                                                                        }
                                                                                    });
                                                                                    $input.val(initialValue);
                                                                                    return;
                                                                                }

                                                                                // Check divisibility
                                                                                if (!isNaN(numericValue) && numericValue > itemQty) {
                                                                                    Swal.fire({
                                                                                        title: 'Invalid Input!',
                                                                                        text: 'Value must not exceed ' + itemQty,
                                                                                        icon: 'info',
                                                                                        confirmButtonText: 'OK',
                                                                                        customClass: {
                                                                                            container: 'swal-on-top'
                                                                                        },
                                                                                        didOpen: () => {
                                                                                            const swalContainer = document.querySelector('.swal2-container');
                                                                                            if (swalContainer) {
                                                                                                swalContainer.style.zIndex = '99999';
                                                                                            }
                                                                                        }
                                                                                    });
                                                                                    $input.val(initialValue);
                                                                                }
                                                                            }
                                                                        }
                                                                    });

                                                                    // Add blur event for divisibility validation (when user leaves the field)
                                                                    $(this).find('input.partial-qty-drafts').on('blur', function () {
                                                                        var $input = $(this);
                                                                        var initialValue = $input.data('original');
                                                                        var currentValue = $input.val();
                                                                        
                                                                        var final = initialValue + currentValue;
                                                                        var lastCounter;
                                                                        var quotient = 0;
                                                                        for (var counter = initialValue; counter < itemQty; counter++) {
                                                                            lastCounter = counter;
                                                                            quotient++;
                                                                            // console.log(lastCounter);
                                                                        }

                                                                        // Only validate if there's a value entered
                                                                        if (currentValue.trim() !== '') {
                                                                            var numericValue = parseInt(currentValue);
                                                                            
                                                                            // Check for special characters (backup check)
                                                                            if (/[+-]/.test(currentValue)) {
                                                                                Swal.fire({
                                                                                    title: 'Invalid Quantity!',
                                                                                    text: 'Value cannot contain special characters like - or +',
                                                                                    icon: 'info',
                                                                                    confirmButtonText: 'OK',
                                                                                    customClass: {
                                                                                        container: 'swal-on-top'
                                                                                    },
                                                                                    didOpen: () => {
                                                                                        const swalContainer = document.querySelector('.swal2-container');
                                                                                        if (swalContainer) {
                                                                                            swalContainer.style.zIndex = '99999';
                                                                                        }
                                                                                    }
                                                                                });
                                                                                $input.val(initialValue);
                                                                                return;
                                                                            }

                                                                            // Check divisibility
                                                                            if (!isNaN(numericValue) && numericValue > itemQty) {
                                                                                Swal.fire({
                                                                                    title: 'Invalid Input!',
                                                                                    text: 'Value must not exceed ' + itemQty,
                                                                                    icon: 'info',
                                                                                    confirmButtonText: 'OK',
                                                                                    customClass: {
                                                                                        container: 'swal-on-top'
                                                                                    },
                                                                                    didOpen: () => {
                                                                                        const swalContainer = document.querySelector('.swal2-container');
                                                                                        if (swalContainer) {
                                                                                            swalContainer.style.zIndex = '99999';
                                                                                        }
                                                                                    }
                                                                                });
                                                                                $input.val(initialValue);
                                                                            }
                                                                        }
                                                                    });

                                                                    // Add paste event handling
                                                                    $(this).find('input.partial-qty-drafts').on('paste', function () {
                                                                        var $input = $(this);
                                                                        var initialValue = $input.data('original');

                                                                        setTimeout(function() {
                                                                            var currentValue = $input.val();
                                                                            
                                                                            // Check for special characters in pasted content
                                                                            if (/[+-]/.test(currentValue)) {
                                                                                Swal.fire({
                                                                                    title: 'Invalid Quantity!',
                                                                                    text: 'Value cannot contain special characters like - or +',
                                                                                    icon: 'info',
                                                                                    confirmButtonText: 'OK',
                                                                                    customClass: {
                                                                                        container: 'swal-on-top'
                                                                                    },
                                                                                    didOpen: () => {
                                                                                        const swalContainer = document.querySelector('.swal2-container');
                                                                                        if (swalContainer) {
                                                                                            swalContainer.style.zIndex = '99999';
                                                                                        }
                                                                                    }
                                                                                });
                                                                                $input.val(initialValue);
                                                                            }
                                                                        }, 10);
                                                                    });
                                                                }
                                                            });

                                                            //  goods na, '+' na lang for qty-input validation
                                                            $(this).find('td').each(function (index) {
                                                                if ($(this).hasClass('item-qty-drafts')) {
                                                                    var currentText = $(this).text().trim();
                                                                    var $currentTd = $(this);

                                                                    $(this).html(`
                                                                        <input type="number" 
                                                                        id="item-qty"
                                                                        value="${currentText == 0 ? '' : currentText}" 
                                                                        class="form-control quantity-input" 
                                                                        style="width: 80%;
                                                                        background: transparent;
                                                                        border: none;
                                                                        -webkit-box-shadow: none;
                                                                        -moz-box-shadow: none;
                                                                        text-align: center;"
                                                                        min="0"
                                                                        data-original="${currentText}"
                                                                        data-column-index="${index}"
                                                                    >
                                                                    `);

                                                                    // Add keypress event for special character prevention
                                                                    $(this).find('input.quantity-input').on('keypress', function (e) {
                                                                        var char = String.fromCharCode(e.which);
                                                                        if (char === '+' || char === '-') {
                                                                            e.preventDefault(); // Prevent the character from being entered
                                                                            Swal.fire({
                                                                                title: 'Invalid Quantity!',
                                                                                text: 'Value cannot contain special characters like - or +',
                                                                                icon: 'info',
                                                                                confirmButtonText: 'OK',
                                                                                customClass: {
                                                                                    container: 'swal-on-top'
                                                                                },
                                                                                didOpen: () => {
                                                                                    const swalContainer = document.querySelector('.swal2-container');
                                                                                    if (swalContainer) {
                                                                                        swalContainer.style.zIndex = '99999';
                                                                                    }
                                                                                }
                                                                            });
                                                                            return false;
                                                                        }
                                                                    });

                                                                    // Add keydown event to trigger validation on Enter key
                                                                    $(this).find('input.quantity-input').on('keydown', function (e) {
                                                                        if (e.which === 13 || e.keyCode === 13) { // Enter key
                                                                            e.preventDefault(); // Prevent default Enter behavior
                                                                            
                                                                            var $input = $(this);
                                                                            var initialValue = $input.data('original');
                                                                            var currentValue = $input.val();

                                                                            // Get the actual column position in the table
                                                                            var actualColumnIndex = $currentTd.index();
                                                                            
                                                                            // Count static columns (non-dynamic columns before the dynamic ones)
                                                                            var staticColumnsCount = $('#drafts-info-table thead tr:first-child th').not('.dynamic-header').length;
                                                                            
                                                                            // Calculate which dynamic column group this belongs to
                                                                            var dynamicColumnIndex = actualColumnIndex - staticColumnsCount;
                                                                            
                                                                            // Since each qtyText header spans 2 columns (QTY and PAR), divide by 2 and round down
                                                                            var qtyHeaderIndex = Math.floor(dynamicColumnIndex / 2);
                                                                            
                                                                            // Get the qtyText from the second row header
                                                                            var qtyText = $('#drafts-info-table thead tr:nth-child(2) th.dynamic-header').eq(qtyHeaderIndex).text().trim();

                                                                            // Only validate if there's a value entered
                                                                            if (currentValue.trim() !== '') {
                                                                                var numericValue = parseInt(currentValue);
                                                                                
                                                                                // Check for special characters (backup check)
                                                                                if (/[+-]/.test(currentValue)) {
                                                                                    Swal.fire({
                                                                                        title: 'Invalid Quantity!',
                                                                                        text: 'Value cannot contain special characters like - or +',
                                                                                        icon: 'info',
                                                                                        confirmButtonText: 'OK',
                                                                                        customClass: {
                                                                                            container: 'swal-on-top'
                                                                                        },
                                                                                        didOpen: () => {
                                                                                            const swalContainer = document.querySelector('.swal2-container');
                                                                                            if (swalContainer) {
                                                                                                swalContainer.style.zIndex = '99999';
                                                                                            }
                                                                                        }
                                                                                    });
                                                                                    $input.val(initialValue);
                                                                                    return;
                                                                                }

                                                                                // Check divisibility
                                                                                if (!isNaN(numericValue) && numericValue % parseInt(qtyText) !== 0) {
                                                                                    Swal.fire({
                                                                                        title: 'Invalid Quantity!',
                                                                                        text: 'Value must be divisible by ' + qtyText,
                                                                                        icon: 'info',
                                                                                        confirmButtonText: 'OK',
                                                                                        customClass: {
                                                                                            container: 'swal-on-top'
                                                                                        },
                                                                                        didOpen: () => {
                                                                                            const swalContainer = document.querySelector('.swal2-container');
                                                                                            if (swalContainer) {
                                                                                                swalContainer.style.zIndex = '99999';
                                                                                            }
                                                                                        }
                                                                                    });
                                                                                    $input.val(initialValue);
                                                                                }
                                                                            }
                                                                        }
                                                                    });

                                                                    // Add blur event for divisibility validation (when user leaves the field)
                                                                    $(this).find('input.quantity-input').on('blur', function () {
                                                                        var $input = $(this);
                                                                        var initialValue = $input.data('original');
                                                                        var currentValue = $input.val();

                                                                        // Get the actual column position in the table
                                                                        var actualColumnIndex = $currentTd.index();
                                                                        
                                                                        // Count static columns (non-dynamic columns before the dynamic ones)
                                                                        var staticColumnsCount = $('#drafts-info-table thead tr:first-child th').not('.dynamic-header').length;
                                                                        
                                                                        // Calculate which dynamic column group this belongs to
                                                                        var dynamicColumnIndex = actualColumnIndex - staticColumnsCount;
                                                                        
                                                                        // Since each qtyText header spans 2 columns (QTY and PAR), divide by 2 and round down
                                                                        var qtyHeaderIndex = Math.floor(dynamicColumnIndex / 2);
                                                                        
                                                                        // Get the qtyText from the second row header
                                                                        var qtyText = $('#drafts-info-table thead tr:nth-child(2) th.dynamic-header').eq(qtyHeaderIndex).text().trim();

                                                                        // Only validate if there's a value entered
                                                                        if (currentValue.trim() !== '') {
                                                                            var numericValue = parseInt(currentValue);
                                                                            
                                                                            // Check for special characters (backup check)
                                                                            if (/[+-]/.test(currentValue)) {
                                                                                Swal.fire({
                                                                                    title: 'Invalid Quantity!',
                                                                                    text: 'Value cannot contain special characters like - or +',
                                                                                    icon: 'info',
                                                                                    confirmButtonText: 'OK',
                                                                                    customClass: {
                                                                                        container: 'swal-on-top'
                                                                                    },
                                                                                    didOpen: () => {
                                                                                        const swalContainer = document.querySelector('.swal2-container');
                                                                                        if (swalContainer) {
                                                                                            swalContainer.style.zIndex = '99999';
                                                                                        }
                                                                                    }
                                                                                });
                                                                                $input.val(initialValue);
                                                                                return;
                                                                            }

                                                                            // Check divisibility
                                                                            if (!isNaN(numericValue) && numericValue % parseInt(qtyText) !== 0) {
                                                                                Swal.fire({
                                                                                    title: 'Invalid Quantity!',
                                                                                    text: 'Value must be divisible by ' + qtyText,
                                                                                    icon: 'info',
                                                                                    confirmButtonText: 'OK',
                                                                                    customClass: {
                                                                                        container: 'swal-on-top'
                                                                                    },
                                                                                    didOpen: () => {
                                                                                        const swalContainer = document.querySelector('.swal2-container');
                                                                                        if (swalContainer) {
                                                                                            swalContainer.style.zIndex = '99999';
                                                                                        }
                                                                                    }
                                                                                });
                                                                                $input.val(initialValue);
                                                                            }
                                                                        }
                                                                    });

                                                                    // Add paste event handling
                                                                    $(this).find('input.quantity-input').on('paste', function () {
                                                                        var $input = $(this);
                                                                        var initialValue = $input.data('original');

                                                                        setTimeout(function() {
                                                                            var currentValue = $input.val();
                                                                            
                                                                            // Check for special characters in pasted content
                                                                            if (/[+-]/.test(currentValue)) {
                                                                                Swal.fire({
                                                                                    title: 'Invalid Quantity!',
                                                                                    text: 'Value cannot contain special characters like - or +',
                                                                                    icon: 'info',
                                                                                    confirmButtonText: 'OK',
                                                                                    customClass: {
                                                                                        container: 'swal-on-top'
                                                                                    },
                                                                                    didOpen: () => {
                                                                                        const swalContainer = document.querySelector('.swal2-container');
                                                                                        if (swalContainer) {
                                                                                            swalContainer.style.zIndex = '99999';
                                                                                        }
                                                                                    }
                                                                                });
                                                                                $input.val(initialValue);
                                                                            }
                                                                        }, 10);
                                                                    });
                                                                }
                                                            });

                                                            var $noColumn = $row.find('td:nth-child(0)');

                                                            // delete button functionality
                                                            $row.find('.delete-draft-row-btn').click(function () {
                                                                var $currentRow = $(this).closest('tr');
                                                                var rowId = $currentRow.data('id');
                                                                console.log('Row ID:', rowId);

                                                                // SweetAlert confirmation
                                                                Swal.fire({
                                                                    title: 'Do you want to remove the selected item?',
                                                                    icon: 'warning',
                                                                    showCancelButton: true,
                                                                    confirmButtonColor: '#3085d6',
                                                                    cancelButtonColor: '#d33',
                                                                    confirmButtonText: 'Yes',
                                                                    customClass: {
                                                                        container: 'swal-on-top'
                                                                    },
                                                                    didOpen: () => {
                                                                        // Ensure SweetAlert appears above modal
                                                                        const swalContainer = document.querySelector('.swal2-container');
                                                                        if (swalContainer) {
                                                                            swalContainer.style.zIndex = '99999';
                                                                        }
                                                                    }
                                                                }).then((result) => {
                                                                    if (result.isConfirmed) {
                                                                        // Show success message
                                                                        Swal.fire({
                                                                            title: 'Removed!',
                                                                            text: 'The item has been removed. Item will be permanently deleted after saving changes.',
                                                                            icon: 'success',
                                                                            customClass: {
                                                                                container: 'swal-on-top'
                                                                            },
                                                                            didOpen: () => {
                                                                                // Ensure SweetAlert appears above modal
                                                                                const swalContainer = document.querySelector('.swal2-container');
                                                                                if (swalContainer) {
                                                                                    swalContainer.style.zIndex = '99999';
                                                                                }
                                                                            }
                                                                        });

                                                                        toDeleteDrafts.push(rowId);
                                                                        $currentRow.remove();
                                                                        $('#delete_draft_id').val(toDeleteDrafts.join(','));
                                                                    }
                                                                });
                                                            });
                                                        });

                                                    },
                                                    error: function(xhr, status, error) {
                                                        console.error('AJAX Error:', error);
                                                        console.error('Status:', status);
                                                        console.error('Response:', xhr.responseText);
                                                    }
                                                });
                                            });
                                        });
                                    }
                                }
                            });


                            // Update header rows dynamically
                            var $thead = $('#final-items-table thead');
                            var $itemNoRow = $thead.find('tr:nth-child(1)');
                            var $qtyRow = $thead.find('tr:nth-child(2)');
                            var $totalRow = $thead.find('tr:nth-child(3)');

                            // Update header rows dynamically for partial-items-table
                            var $partialThead = $('#p-items-table thead');
                            var $partialItemNoRow = $partialThead.find('tr:nth-child(1)');
                            var $partialQtyRow = $partialThead.find('tr:nth-child(2)');
                            var $partialTotalRow = $partialThead.find('tr:nth-child(3)');

                            // Check if 4th row exists, if not create it, if yes just clear its dynamic content
                            var $partialRowLabel = $partialThead.find('tr:nth-child(4)');
                            if ($partialRowLabel.length === 0) {
                                // Create the 4th row only if it doesn't exist
                                $partialTotalRow.after($('<tr>'));
                                $partialRowLabel = $partialThead.find('tr:nth-child(4)');
                            }

                            // Update headers for Addendum Items (tab3)
                            var $tab2Thead = $('#tab3 thead');
                            var $tab2ItemNoRow = $tab2Thead.find('tr:nth-child(1)');
                            var $tab2QtyRow = $tab2Thead.find('tr:nth-child(2)');
                            var $tab2TotalRow = $tab2Thead.find('tr:nth-child(3)');

                            // Clear existing dynamic columns by class
                            $itemNoRow.find('.dynamic-header').remove();
                            $qtyRow.find('.dynamic-header').remove();
                            $totalRow.find('.dynamic-header').remove();
                            
                            // Clear existing dynamic columns by class for partial-items-table
                            $partialItemNoRow.find('.dynamic-header').remove();
                            $partialQtyRow.find('.dynamic-header').remove();
                            $partialTotalRow.find('.dynamic-header').remove();
                            $partialRowLabel.find('.dynamic-header').remove();

                            // Clear existing dynamic headers
                            $tab2ItemNoRow.find('.dynamic-header').remove();
                            $tab2QtyRow.find('.dynamic-header').remove();
                            $tab2TotalRow.find('.dynamic-header').remove();

                            // Add item numbers to the first row with a class
                            itemNumbers.forEach(function (itemNo) {
                                $itemNoRow.append($('<th>', {
                                    class: 'dynamic-header',
                                    style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                    text: itemNo
                                }));
                            });

                            // Add item numbers to the first row with a class for partial-items-table
                            itemNumbers.forEach(function (itemNo) {
                                $partialItemNoRow.append($('<th>', {
                                    class: 'dynamic-header',
                                    style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                    colspan: '2',
                                    text: itemNo
                                }));
                            });

                            // Populate headers for tab3 Addendum
                            itemNumbers.forEach(function (itemNo) {
                                $tab2ItemNoRow.append($('<th>', {
                                    class: 'dynamic-header',
                                    style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                    text: itemNo
                                }));
                            });

                            // Add qty values to the second row with a class
                            itemNumbers.forEach(function (itemNo) {
                                var qtyValue = '-';
                                sortedMatrix.forEach(function (item) {
                                    Object.values(item.items).forEach(function (itemData) {
                                        if (itemData.item_no === itemNo) {
                                            qtyValue = itemData.qty;
                                            return;
                                        }
                                    });
                                });
                                $qtyRow.append($('<th>', {
                                    class: 'dynamic-header',
                                    style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                    text: qtyValue
                                }));
                            });

                            // Add qty values to the second row with a class for partial-items-table
                            itemNumbers.forEach(function (itemNo) {
                                var qtyValue = '-';
                                sortedMatrix.forEach(function (item) {
                                    Object.values(item.items).forEach(function (itemData) {
                                        if (itemData.item_no === itemNo) {
                                            qtyValue = itemData.qty;
                                            return;
                                        }
                                    });
                                });
                                $partialQtyRow.append($('<th>', {
                                    class: 'dynamic-header',
                                    style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                    colspan: '2',
                                    text: qtyValue
                                }));
                            });

                            // Populate headers for tab3 Addendum
                            itemNumbers.forEach(function (itemNo) {
                                var qtyValue = '-';
                                sortedMatrix.forEach(function (item) {
                                    Object.values(item.items).forEach(function (itemData) {
                                        if (itemData.item_no === itemNo) {
                                            qtyValue = itemData.qty;
                                            return;
                                        }
                                    });
                                });
                                $tab2QtyRow.append($('<th>', {
                                    class: 'dynamic-header',
                                    style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                    text: qtyValue
                                }));
                            });

                            // Add panel names to the third row with a class
                            panelNames.forEach(function (panel) {
                                $totalRow.append($('<th>', {
                                    class: 'dynamic-header',
                                    style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                    text: panel
                                }));
                            });

                            // Add panel names to the third row with a class for partial-items-table
                            panelNames.forEach(function (panel) {
                                $partialTotalRow.append($('<th>', {
                                    class: 'dynamic-header',
                                    style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                    colspan: '2',
                                    text: panel
                                }));
                            });

                            // Add panel names for tab3 Addendum
                            panelNames.forEach(function (panel) {
                                $tab2TotalRow.append($('<th>', {
                                    class: 'dynamic-header',
                                    style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                    text: panel
                                }));
                            });

                            // Add VALUE and PARTIAL headers for each panel - FIXED VERSION
                            panelNames.forEach(function (panel) {
                                $partialRowLabel.append($('<th>', {
                                    class: 'dynamic-header',
                                    style: 'font-size: .70rem; font-weight: bold; color: #BEBEBE; min-width: 16px; max-width: 16px; text-align: center;',
                                    text: 'QTY'
                                }));
                                $partialRowLabel.append($('<th>', {
                                    class: 'dynamic-header',
                                    style: 'font-size: .70rem; font-weight: bold; color: #BEBEBE; min-width: 16px; max-width: 16px; text-align: center;',
                                    text: 'PARTIAL'
                                }));
                            });
                        }
                    });
                });

// ****************************************************************************************************************************************************************************************

                // Select/Deselect all checkboxes - ROBUST VERSION
                $(document).on('change', '#select-all-items', function () {
                    var isChecked = $(this).prop('checked');
                    
                    // Only affect checkboxes with 'item-checkbox' class
                    $('.item-checkbox').each(function() {
                        $(this).prop('checked', isChecked).trigger('change');
                    });
                    
                    // Ensure disabled checkboxes stay unchecked
                    $('.item-checkbox-partial').prop('checked', false);
                    $('.item-checkbox-disabled').prop('checked', false);
                    $('.addendum-checkbox').prop('checked', false);
                });

                // Update select-all checkbox state when individual checkboxes change
                $(document).on('change', '.item-checkbox', function () {
                    // Count only checkboxes with 'item-checkbox' class
                    var totalSelectableCheckboxes = $('.item-checkbox').length;
                    var checkedSelectableCheckboxes = $('.item-checkbox:checked').length;
                    
                    // Update select-all checkbox state
                    $('#select-all-items').prop('checked', totalSelectableCheckboxes > 0 && totalSelectableCheckboxes === checkedSelectableCheckboxes);
                });

// ****************************************************************************************************************************************************************************************

                function formatDescription(description) {
                    // Remove text within parentheses that contains "in lieu"
                    description = description.replace(/\s*\(.*in\s+lieu.*\)/i, '');

                    // Replace line breaks with <br>
                    return description.replace(/\n/g, '<br>');
                }

                // Helper function to format description (if you have one)
                function formatDescription(description) {
                    // Remove text within parentheses that contains "in lieu"
                    description = description.replace(/\s*\(.*in\s+lieu.*\)/i, '');
                    return description;
                }

// ****************************************************************************************************************************************************************************************

                // When you select a value from the datalist
                let currentContainer = null; // Variable to store the current container

                // Listen for Enter key on the container or input
                $(document).keydown(function (e) {
                    // Check if the Enter key (keyCode 13) is pressed
                    if (e.keyCode === 13) {
                        var $container = $(e.target).closest('.description-container');
                        currentContainer = $container; // Store the reference to the container
                        $container.find('.remove-current-description-btn').show();
                        $('.additional-descriptions-wrapper').find('.remove-description-btn').show();
                        $('.additional-description-item').find('.remove-description-btn').show();
                        var $additionalWrapper = $container.find('.additional-descriptions-wrapper');

                        // Add new input field with remove button
                        var newDescriptionField = `
                            <input type="text" list="description-list" class="form-control additional-description-selection" 
                                style="flex-grow: 1; width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" 
                                placeholder="Select Additional description" title="Select Additional description"
                            >
                        `;

                        $additionalWrapper.append(newDescriptionField);
                    }
                });

                $(document).on('change', '.additional-description-selection', function() {
                    var $input = $(this);
                    var selectedValue = $input.val();

                    // Only proceed if a value is selected
                    if (selectedValue) {
                        $input.val('');  // Clear the value after selection
                        $('.additional-description-selection').hide();
                        $('.description-container').find('.remove-current-description-btn').hide();
                        
                        // Create a new description field with the selected value
                        var newDescriptionField = `<div class="additional-description-item" style="display: flex; flex-direction: row; align-items: center; margin-bottom: 2px;">
                            <textarea
                                class="form-control additional-description"
                                style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                placeholder="Additional Description"
                                rows="3" readonly>${selectedValue}</textarea>
                            <span class="remove-description-btn" style="cursor: pointer; margin-left: 10px;">
                                <i class="fas fa-minus-circle text-danger"></i>
                            </span>
                        </div>`;

                        // Append the new input field to the specific container (currentContainer)
                        if (currentContainer) {
                            currentContainer.find('.additional-descriptions-wrapper').append(newDescriptionField);
                        }

                        $('.additional-description-item').find('.remove-description-btn').hide();
                        $('.new-additional-description-item').find('.remove-description-btn').hide();

                        // Set up event handler for the new "remove" button
                        currentContainer.find('.remove-description-btn:last').click(function () {
                            $(this).closest('.additional-description-item').remove();
                        });
                    }
                });

                // Event handler for the "remove-current-description-btn"
                $(document).on('click', '.remove-current-description-btn', function() {
                    $(this).closest('.original-description-wrapper').remove();
                });

// ****************************************************************************************************************************************************************************************

                // Add new row when arrow down is clicked
                document.addEventListener("keydown", function (e) {
                    if (e.keyCode === 40) {
                    // if (e.keyCode === 40 && $(".nav-tabs .active a").attr('href') === "#tab1" && $(".modal:visible").length === 0) {

                        navTab = $(".nav-tabs .active a").attr('href');

                        // alert(navTab);

                        // if (navTab === "#tab1" && !$(".modal").hasClass("in")) {
                        //     const $table = $("#final-items-table tbody");
                        //     if (!$table.length) return;

                        //     const $row = $("<tr>").addClass("newly-added");

                        //     // newRow_Number = $("#final-items-table tr:last").find("td:nth-child(4) input').val()") + 1;
                        //     // newRow_Number = parseInt($("#final-items-table tr:last").find("td:nth-child(3) input").val(), 10) + 1;
                        //     newRow_Number = $("#final-items-table tbody tr").length + 1;

                        //     // Column 1: Delete button
                        //     $row.append(`
                        //         <td style="text-align: center; vertical-align: middle;">
                        //             <button class="btn btn-sm delete-added-row-btn ml-2" style="margin-left: 5px; background: transparent; border: none;" data-item-id="">
                        //                 <i class="fas fa-trash" style="color: red;"></i>
                        //             </button>
                        //         </td>
                        //     `);

                        //     // Column 2: Checkbox
                        //     $row.append(`
                        //         <td style="text-align: center; vertical-align: middle;">
                        //             <input type="checkbox" class="item-checkbox" style="display: block; margin: auto;">
                        //         </td>
                        //     `);

                        //     // Column 3: Row Number
                        //     $row.append(`
                        //         <td style="text-align: center; vertical-align: middle;">
                        //             <input type="text" class="form-control newRowNumber" 
                        //                 style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${newRow_Number}">
                        //         </td>
                        //     `);

                        //     // Column 4: Type
                        //     $row.append(`
                        //         <td style="text-align: center; vertical-align: middle;">
                        //             <input type="text" class="form-control newRowType" list="type-list"
                        //                 style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                        //         </td>
                        //     `);

                        //     // Column 5: Model
                        //     $row.append(`
                        //         <td style="text-align: center; vertical-align: middle;">
                        //             <input type="text" class="form-control newRowModel" list="model-list"
                        //                 style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                        //         </td>
                        //     `);

                        //     // Column 6: Order Code
                        //     $row.append(`
                        //         <td style="text-align: center; vertical-align: middle;">
                        //             <input type="text" class="form-control newRowOrdCode"
                        //                 style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                        //         </td>
                        //     `);

                        //     // Column 7: Description (with container)
                        //     $row.append(`
                        //         <td style="text-align: center; vertical-align: middle;">
                        //             <div class="description-container">
                        //                 <div additional-descriptions-wrapper style="display: flex; flex-direction: row; align-items: center; margin-bottom: 5px;">
                        //                     <input type="text" list="description-list" class="form-control new-additional-description-selection" 
                        //                         style="flex-grow: 1; width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" 
                        //                         placeholder="Select Additional description" title="Select Additional description">
                        //                 </div>
                        //                 <div class="additional-descriptions-wrapper"></div>
                        //             </div>
                        //         </td>
                        //     `);

                        //     // Column 8: Brand
                        //     $row.append(`
                        //         <td style="text-align: center; vertical-align: middle;">
                        //             <input type="text" class="form-control newRowBrand" list="brand-list"
                        //                 style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                        //         </td>
                        //     `);

                        //     // Column 9: Partial
                        //     $row.append(`
                        //         <td style="text-align: center; vertical-align: middle;">
                        //             <input type="text" class="form-control newRowPartial"
                        //                 style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                        //         </td>
                        //     `);

                        //     // Column 10: Remaining
                        //     $row.append(`
                        //         <td style="text-align: center; vertical-align: middle;">
                        //             <input type="text" class="form-control newRowRemaining" readonly
                        //                 style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                        //         </td>
                        //     `);

                        //     // Column 11: Total
                        //     $row.append(`
                        //         <td style="background-color: #daeef3; text-align: center; vertical-align: middle;">
                        //             <input type="text" class="form-control newRowTotal" readonly
                        //                 style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                        //         </td>
                        //     `);

                        //     // Columns 12 onward: Dynamic quantity columns (match header count)
                        //     const headerCount = $("#final-items-table thead tr:first-child th").length;
                        //     const quantityColumnStartIndex = 11; // 0-based index, so 12th column

                        //     for (let i = quantityColumnStartIndex; i < headerCount; i++) {
                        //         $row.append(`
                        //             <td style="text-align: center; vertical-align: middle;">
                        //                 <input type="number" class="form-control quantity-input"
                        //                     style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;"
                        //                     min="0" value="0" data-original="0">
                        //             </td>
                        //         `);
                        //     }

                        //     $(this).find('input.quantity-input').on('keypress', function (e) {
                        //         var char = String.fromCharCode(e.which);
                        //         if (char === '+' || char === '-') {
                        //             e.preventDefault(); // Prevent the character from being entered
                        //             Swal.fire({
                        //                 title: 'Invalid Quantity!',
                        //                 text: 'Value cannot contain special characters like - or +',
                        //                 icon: 'info',
                        //                 confirmButtonText: 'OK'
                        //             });
                        //             return false;
                        //         }
                        //     });

                        //     // Add keydown event to trigger validation on Enter key
                        //     $(this).find('input.quantity-input').on('keydown', function (e) {
                        //         if (e.which === 13 || e.keyCode === 13) { // Enter key
                        //             e.preventDefault(); // Prevent default Enter behavior
                                    
                        //             var $input = $(this);
                        //             var initialValue = $input.data('original');
                        //             var currentValue = $input.val();
                                    
                        //             // Get the column index
                        //             var columnIndex = $input.closest('td').index();
                                    
                        //             var secondRowHeaders = $('#final-items-table thead tr:nth-child(2) th');
                        //             var qtyText = secondRowHeaders.eq(columnIndex - 10).text().trim();

                        //             // Only validate if there's a value entered
                        //             if (currentValue.trim() !== '') {
                        //                 var numericValue = parseInt(currentValue);
                                        
                        //                 // Check for special characters (backup check)
                        //                 if (/[+-]/.test(currentValue)) {
                        //                     Swal.fire({
                        //                         title: 'Invalid Quantity!',
                        //                         text: 'Value cannot contain special characters like - or +',
                        //                         icon: 'info',
                        //                         confirmButtonText: 'OK'
                        //                     });
                        //                     $input.val(initialValue);
                        //                     return;
                        //                 }

                        //                 // Check divisibility
                        //                 if (!isNaN(numericValue) && numericValue % parseInt(qtyText) !== 0) {
                        //                     Swal.fire({
                        //                         title: 'Invalid Quantity!',
                        //                         text: 'Value must be divisible by ' + qtyText,
                        //                         icon: 'info',
                        //                         confirmButtonText: 'OK'
                        //                     });
                        //                     $input.val(initialValue);
                        //                 }
                        //             }
                        //         }
                        //     });

                        //     $(this).find('input.quantity-input').on('blur', function () {
                        //         var $input = $(this);
                        //         var initialValue = $input.data('original');
                        //         var currentValue = $input.val();
                                
                        //         // Get the column index
                        //         var columnIndex = $(this).closest('td').index();
                                
                        //         var secondRowHeaders = $('#final-items-table thead tr:nth-child(2) th');

                        //         var qtyText = secondRowHeaders.eq(columnIndex - 10).text().trim();
                                
                        //         // alert('Changed from ' + initialValue + ' to ' + newValue + ' for: ' + qtyText);

                        //         // Only validate if there's a value entered
                        //         if (currentValue.trim() !== '') {
                        //             var numericValue = parseInt(currentValue);
                                    
                        //             // Check for special characters (backup check)
                        //             if (/[+-]/.test(currentValue)) {
                        //                 Swal.fire({
                        //                     title: 'Invalid Quantity!',
                        //                     text: 'Value cannot contain special characters like - or +',
                        //                     icon: 'info',
                        //                     confirmButtonText: 'OK'
                        //                 });
                        //                 $input.val(initialValue);
                        //                 return;
                        //             }

                        //             // Check divisibility
                        //             if (!isNaN(numericValue) && numericValue % parseInt(qtyText) !== 0) {
                        //                 Swal.fire({
                        //                     title: 'Invalid Quantity!',
                        //                     text: 'Value must be divisible by ' + qtyText,
                        //                     icon: 'info',
                        //                     confirmButtonText: 'OK'
                        //                 });
                        //                 $input.val(initialValue);
                        //             }
                        //         }
                        //     });

                        //     // Add paste event handling
                        //     $(this).find('input.quantity-input').on('paste', function () {
                        //         var $input = $(this);
                        //         var initialValue = $input.data('original');

                        //         setTimeout(function() {
                        //             var currentValue = $input.val();
                                    
                        //             // Check for special characters in pasted content
                        //             if (/[+-]/.test(currentValue)) {
                        //                 Swal.fire({
                        //                     title: 'Invalid Quantity!',
                        //                     text: 'Value cannot contain special characters like - or +',
                        //                     icon: 'info',
                        //                     confirmButtonText: 'OK'
                        //                 });
                        //                 $input.val(initialValue);
                        //             }
                        //         }, 10);
                        //     });

                        //     $table.append($row);

                        // }

                        navTab = $(".nav-tabs .active a").attr('href');

                            if (navTab === "#tab1" && !$(".modal").hasClass("in")) {
                                const $table = $("#final-items-table tbody");
                                if (!$table.length) return;

                                const $row = $("<tr>").addClass("newly-added");
                                newRow_Number = $("#final-items-table tbody tr").length + 1;

                                // Column 1: Delete button
                                $row.append(`
                                    <td style="text-align: center; vertical-align: middle;">
                                        <button class="btn btn-sm delete-added-row-btn ml-2" style="margin-left: 5px; background: transparent; border: none;" data-item-id="">
                                            <i class="fas fa-trash" style="color: red;"></i>
                                        </button>
                                    </td>
                                `);

                                // Column 2: Checkbox
                                $row.append(`
                                    <td style="text-align: center; vertical-align: middle;">
                                        <input type="checkbox" class="item-checkbox" style="display: block; margin: auto;">
                                    </td>
                                `);

                                // Column 3: Row Number
                                $row.append(`
                                    <td style="text-align: center; vertical-align: middle;">
                                        <input type="text" class="form-control newRowNumber" 
                                            style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${newRow_Number}">
                                    </td>
                                `);

                                // Column 4: Type
                                $row.append(`
                                    <td style="text-align: center; vertical-align: middle;">
                                        <input type="text" class="form-control newRowType" list="type-list"
                                            style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                                    </td>
                                `);

                                // Column 5: Model
                                $row.append(`
                                    <td style="text-align: center; vertical-align: middle;">
                                        <input type="text" class="form-control newRowModel" list="model-list"
                                            style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                                    </td>
                                `);

                                // Column 6: Order Code
                                $row.append(`
                                    <td style="text-align: center; vertical-align: middle;">
                                        <input type="text" class="form-control newRowOrdCode"
                                            style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                                    </td>
                                `);

                                // Column 7: Description (with container)
                                $row.append(`
                                    <td style="text-align: center; vertical-align: middle;">
                                        <div class="description-container">
                                            <div additional-descriptions-wrapper style="display: flex; flex-direction: row; align-items: center; margin-bottom: 5px;">
                                                <input type="text" list="description-list" class="form-control new-additional-description-selection" 
                                                    style="flex-grow: 1; width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" 
                                                    placeholder="Select Additional description" title="Select Additional description">
                                            </div>
                                            <div class="additional-descriptions-wrapper"></div>
                                        </div>
                                    </td>
                                `);

                                // Column 8: Brand
                                $row.append(`
                                    <td style="text-align: center; vertical-align: middle;">
                                        <input type="text" class="form-control newRowBrand" list="brand-list"
                                            style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                                    </td>
                                `);

                                // Column 9: Partial
                                $row.append(`
                                    <td style="text-align: center; vertical-align: middle;">
                                        <input type="text" class="form-control newRowPartial"
                                            style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                                    </td>
                                `);

                                // Column 10: Remaining
                                $row.append(`
                                    <td style="text-align: center; vertical-align: middle;">
                                        <input type="text" class="form-control newRowRemaining" readonly
                                            style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                                    </td>
                                `);

                                // Column 11: Total
                                $row.append(`
                                    <td style="background-color: #daeef3; text-align: center; vertical-align: middle;">
                                        <input type="text" class="form-control newRowTotal" readonly
                                            style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                                    </td>
                                `);

                                // Columns 12 onward: Dynamic quantity columns (match header count)
                                const headerCount = $("#final-items-table thead tr:first-child th").length;
                                const quantityColumnStartIndex = 11; // 0-based index, so 12th column

                                for (let i = quantityColumnStartIndex; i < headerCount; i++) {
                                    $row.append(`
                                        <td style="text-align: center; vertical-align: middle;">
                                            <input type="number" class="form-control quantity-input"
                                                style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;"
                                                min="0" value="0" data-original="0">
                                        </td>
                                    `);
                                }

                                // Append row to table FIRST
                                $table.append($row);

                                // Function to validate quantity input
                                function validateQuantityInput($input, currentValue, showAlert = true) {
                                    var initialValue = $input.data('original');
                                    var columnIndex = $input.closest('td').index();
                                    var secondRowHeaders = $('#final-items-table thead tr:nth-child(2) th');
                                    var qtyText = secondRowHeaders.eq(columnIndex - 10).text().trim();

                                    // Check for special characters
                                    if (/[+-]/.test(currentValue)) {
                                        if (showAlert) {
                                            Swal.fire({
                                                title: 'Invalid Quantity!',
                                                text: 'Value cannot contain special characters like - or +',
                                                icon: 'info',
                                                confirmButtonText: 'OK'
                                            });
                                        }
                                        $input.val(initialValue);
                                        return false;
                                    }

                                    // Only validate divisibility if there's a numeric value
                                    if (currentValue.trim() !== '') {
                                        var numericValue = parseInt(currentValue);
                                        
                                        // Check divisibility
                                        if (!isNaN(numericValue) && parseInt(qtyText) > 0 && numericValue % parseInt(qtyText) !== 0) {
                                            if (showAlert) {
                                                Swal.fire({
                                                    title: 'Invalid Quantity!',
                                                    text: 'Value must be divisible by ' + qtyText,
                                                    icon: 'info',
                                                    confirmButtonText: 'OK'
                                                });
                                            }
                                            $input.val(initialValue);
                                            return false;
                                        }
                                    }
                                    
                                    return true;
                                }

                                // NOW attach event listeners to the newly created row's quantity inputs
                                $row.find('input.quantity-input').on('keypress', function (e) {
                                    var char = String.fromCharCode(e.which);
                                    if (char === '+' || char === '-') {
                                        e.preventDefault();
                                        Swal.fire({
                                            title: 'Invalid Quantity!',
                                            text: 'Value cannot contain special characters like - or +',
                                            icon: 'info',
                                            confirmButtonText: 'OK'
                                        });
                                        return false;
                                    }
                                });

                                // Add change event validation
                                $row.find('input.quantity-input').on('change', function () {
                                    var $input = $(this);
                                    var currentValue = $input.val();
                                    validateQuantityInput($input, currentValue, true);
                                });

                                // Add input event for real-time validation (optional - more responsive)
                                $row.find('input.quantity-input').on('input', function () {
                                    var $input = $(this);
                                    var currentValue = $input.val();
                                    // Validate without showing alert for real-time feedback
                                    validateQuantityInput($input, currentValue, false);
                                });

                                // Add keydown event to trigger validation on Enter key
                                $row.find('input.quantity-input').on('keydown', function (e) {
                                    if (e.which === 13 || e.keyCode === 13) { // Enter key
                                        e.preventDefault();
                                        var $input = $(this);
                                        var currentValue = $input.val();
                                        validateQuantityInput($input, currentValue, true);
                                    }
                                });

                                $row.find('input.quantity-input').on('blur', function () {
                                    var $input = $(this);
                                    var currentValue = $input.val();
                                    validateQuantityInput($input, currentValue, true);
                                });

                                // Add paste event handling
                                $row.find('input.quantity-input').on('paste', function () {
                                    var $input = $(this);

                                    setTimeout(function() {
                                        var currentValue = $input.val();
                                        validateQuantityInput($input, currentValue, true);
                                    }, 10);
                                });
                            }
                        else if ($("#drafts-modal").hasClass("in")) {
                            const $table = $("#drafts-info-table tbody");
                            if (!$table.length) return;

                            const $row = $("<tr>").addClass("newly-added-drafts");

                            newRow_Number_drafts = $("#drafts-info-table tbody tr").length + 1;

                            // Column 1: Delete button
                            $row.append(`
                                <td style="text-align: center; vertical-align: middle;">
                                    <button class="btn btn-sm delete-added-draft-row-btn ml-2" style="margin-left: 5px; background: transparent; border: none;" data-item-id="">
                                        <i class="fas fa-trash" style="color: red;"></i>
                                    </button>
                                </td>
                            `);

                            // Column 2: Row Number
                            $row.append(`
                                <td style="text-align: center; vertical-align: middle;">
                                    <input type="text" class="form-control newRowNumberDraft" 
                                        style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${newRow_Number_drafts}">
                                </td>
                            `);

                            // Column 3: Type
                            $row.append(`
                                <td style="text-align: center; vertical-align: middle;">
                                    <input type="text" class="form-control newRowTypeDraft" list="type-list"
                                        style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                                </td>
                            `);

                            // Column 4: Model
                            $row.append(`
                                <td style="text-align: center; vertical-align: middle;">
                                    <input type="text" class="form-control newRowModelDraft" list="model-list"
                                        style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                                </td>
                            `);

                            // Column 5: Order Code
                            $row.append(`
                                <td style="text-align: center; vertical-align: middle;">
                                    <input type="text" class="form-control newRowOrdCodeDraft"
                                        style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                                </td>
                            `);

                            // Column 6: Description (with container)
                            $row.append(`
                                <td style="text-align: center; vertical-align: middle;">
                                    <div class="description-container">
                                        <div additional-descriptions-wrapper style="display: flex; flex-direction: row; align-items: center; margin-bottom: 5px;">
                                            <input type="text" list="description-list" class="form-control new-additional-description-selectionDraft" 
                                                style="flex-grow: 1; width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" 
                                                placeholder="Select Additional description" title="Select Additional description">
                                        </div>
                                        <div class="additional-descriptions-wrapper"></div>
                                    </div>
                                </td>
                            `);

                            // Column 7: Brand
                            $row.append(`
                                <td style="text-align: center; vertical-align: middle;">
                                    <input type="text" class="form-control newRowBrandDraft" list="brand-list"
                                        style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                                </td>
                            `);

                            // Column 8: Partial
                            $row.append(`
                                <td style="text-align: center; vertical-align: middle;">
                                    <input type="text" class="form-control newRowPartialDraft" readonly
                                        style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                                </td>
                            `);

                            // Column 9: Remaining
                            $row.append(`
                                <td style="text-align: center; vertical-align: middle;">
                                    <input type="text" class="form-control newRowRemainingDraft" readonly
                                        style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                                </td>
                            `);

                            // Column 10: Remarks
                            $row.append(`
                                <td style="text-align: center; vertical-align: middle;">
                                    <textarea class="form-control newRowRemarksDraft" style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;"></textarea>
                                </td>
                            `);

                            // Column 11: Total
                            $row.append(`
                                <td style="background-color: #daeef3; text-align: center; vertical-align: middle;">
                                    <input type="text" class="form-control newRowTotalDraft" readonly
                                        style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" row="3">
                                </td>
                            `);

                            // Columns 11 onward: Dynamic quantity columns (match header count)
                            const headerCount = $("#drafts-info-table thead tr:first-child th").length;
                            const quantityColumnStartIndex = 11; // 0-based index, so 11th column

                            for (let i = quantityColumnStartIndex; i < headerCount; i++) {
                                $row.append(`
                                    <td style="text-align: center; vertical-align: middle;">
                                        <input type="number" class="form-control quantity-inputDraft"
                                            style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;"
                                            min="0" value="0" data-original="0">
                                    </td>
                                    <td style="background-color: #f2f2f2; text-align: center; vertical-align: middle;">
                                        <input type="number" class="form-control partial-inputDraft"
                                            style="width: 80%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center; text-decoration: underline;"
                                            min="0" value="0" data-original="0">
                                    </td>
                                `);
                            }

                            $table.append($row);
                        }
                        
                        
                    }
                });

// ****************************************************************************************************************************************************************************************

                // When you select a value from the datalist on a new row
                $(document).on('change', '.new-additional-description-selection', function() {
                    var $input = $(this);
                    var selectedValue = $input.val();
                    
                    // Only proceed if a value is selected
                    if (selectedValue) {
                        $input.val('');  // Clear the value after selection
                        $input.hide();  // Hide the current input that was selected

                        // Create a new description field with the selected value
                        var newDescriptionField = `<div class="new-additional-description-item" style="display: flex; flex-direction: row; align-items: center; margin-bottom: 2px;">
                            <textarea
                                class="newRowDescription"
                                style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                placeholder="Additional Description"
                                rows="3" readonly>${selectedValue}</textarea>
                            <span class="remove-description-btn" style="cursor: pointer; margin-left: 10px;">
                                <i class="fas fa-minus-circle text-danger"></i>
                            </span>
                        </div>`;

                        // Append the new description field to the current row's specific wrapper
                        $input.closest('.description-container').find('.additional-descriptions-wrapper').append(newDescriptionField);

                        // Hide the "remove" button initially
                        $input.closest('.description-container').find('.new-additional-description-item').find('.remove-description-btn').hide();
                        // $('.new-additional-description-item').find('.remove-description-btn').hide();

                        // Set up event handler for the new "remove" button
                        $input.closest('.description-container').find('.remove-description-btn:last').click(function () {
                            $(this).closest('.new-additional-description-item').remove();
                        });
                    }
                });

                // Event listener for the new row delete button
                document.addEventListener("click", function(e) {
                    // Check if the clicked element or one of its parents has the class
                    if (e.target.closest(".delete-added-row-btn")) {
                        const btn = e.target.closest(".delete-added-row-btn");
                        const row = btn.closest("tr");
                        // SweetAlert confirmation
                        Swal.fire({
                            title: 'Do you want to delete the selected item?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // AJAX call to delete the item
                                if (row) {
                                            // Remove the row from the table
                                    row.remove(); 

                                    // Show success message
                                    Swal.fire({
                                        title: 'Deleted!',
                                        text: 'The item has been successfully deleted.',
                                        icon: 'success'
                                    });

                                } else {
                                    // Show error message
                                    Swal.fire({
                                        title: 'Error!',
                                        text: response.message || 'Failed to delete the item.',
                                        icon: 'error'
                                    });
                                }
                            }
                        });
                    }
                });

// ****************************************************************************************************************************************************************************************

                // When you select a value from the datalist on a new row
                $(document).on('change', '.new-additional-description-selectionDraft', function() {
                    var $input = $(this);
                    var selectedValue = $input.val();
                    
                    // Only proceed if a value is selected
                    if (selectedValue) {
                        $input.val('');  // Clear the value after selection
                        $input.hide();  // Hide the current input that was selected

                        // Create a new description field with the selected value
                        var newDescriptionField = `<div class="new-additional-description-item" style="display: flex; flex-direction: row; align-items: center; margin-bottom: 2px;">
                            <textarea
                                class="newRowDescriptionDraft"
                                style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                placeholder="Additional Description"
                                rows="3" readonly>${selectedValue}</textarea>
                            <span class="remove-description-btn" style="cursor: pointer; margin-left: 10px;">
                                <i class="fas fa-minus-circle text-danger"></i>
                            </span>
                        </div>`;

                        // Append the new description field to the current row's specific wrapper
                        $input.closest('.description-container').find('.additional-descriptions-wrapper').append(newDescriptionField);

                        // Hide the "remove" button initially
                        $input.closest('.description-container').find('.new-additional-description-item').find('.remove-description-btn').hide();
                        // $('.new-additional-description-item').find('.remove-description-btn').hide();

                        // Set up event handler for the new "remove" button
                        $input.closest('.description-container').find('.remove-description-btn:last').click(function () {
                            $(this).closest('.new-additional-description-item').remove();
                        });
                    }
                });

                // Event listener for the new row delete button
                document.addEventListener("click", function(e) {
                    // Check if the clicked element or one of its parents has the class
                    if (e.target.closest(".delete-added-draft-row-btn")) {
                        const btn = e.target.closest(".delete-added-draft-row-btn");
                        const row = btn.closest("tr");
                        // SweetAlert confirmation
                        Swal.fire({
                            title: 'Do you want to delete the selected item?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes',
                            customClass: {
                                container: 'swal-on-top'
                            },
                            didOpen: () => {
                                // Ensure SweetAlert appears above modal
                                const swalContainer = document.querySelector('.swal2-container');
                                if (swalContainer) {
                                    swalContainer.style.zIndex = '99999';
                                }
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // AJAX call to delete the item
                                if (row) {
                                            // Remove the row from the table
                                    row.remove(); 

                                    // Show success message
                                    Swal.fire({
                                        title: 'Deleted!',
                                        text: 'The item has been successfully deleted.',
                                        icon: 'success',
                                        customClass: {
                                            container: 'swal-on-top'
                                        },
                                        didOpen: () => {
                                            // Ensure SweetAlert appears above modal
                                            const swalContainer = document.querySelector('.swal2-container');
                                            if (swalContainer) {
                                                swalContainer.style.zIndex = '99999';
                                            }
                                        }
                                    });

                                } else {
                                    // Show error message
                                    Swal.fire({
                                        title: 'Error!',
                                        text: response.message || 'Failed to delete the item.',
                                        icon: 'error'
                                    });
                                }
                            }
                        });
                    }
                });

// ****************************************************************************************************************************************************************************************

                $(document).on('click', '#generate-batch-boc', function(e) {
                    e.preventDefault();
                    
                    var $clickedButton = $(this); // Reference the actual clicked button
                    
                    var $form = $('<form>', {
                        'action': './tsd/excel_files/boc_batch_excel.php',
                        'method': 'POST'
                    });

                    $('<input>')
                        .attr('type', 'hidden')
                        .attr('name', 'generate_excel')
                        .val('true')
                        .appendTo($form);

                    $('<input>')
                        .attr('type', 'hidden')
                        .attr('name', 'batch_number')
                        .val($clickedButton.data('batch-number')) // Use $(this) instead of $('#generate-batch-boc')
                        .appendTo($form);

                    $('<input>')
                        .attr('type', 'hidden')
                        .attr('name', 'so_number')
                        .val($clickedButton.data('so-number')) // Use $(this) instead of $('#generate-batch-boc')
                        .appendTo($form);

                    $form.appendTo('body').submit();
                });

// ****************************************************************************************************************************************************************************************

                $(document).on('click', '#generate-disapproved-batch-boc', function(e) {
                    e.preventDefault();
                    
                    var $clickedButton = $(this); // Reference the actual clicked button
                    
                    var $form = $('<form>', {
                        'action': './tsd/excel_files/boc_disapproved_batch_excel.php',
                        'method': 'POST'
                    });

                    $('<input>')
                        .attr('type', 'hidden')
                        .attr('name', 'generate_excel')
                        .val('true')
                        .appendTo($form);

                    $('<input>')
                        .attr('type', 'hidden')
                        .attr('name', 'batch_number')
                        .val($clickedButton.data('batch-number')) // Use $(this) instead of $('#generate-batch-boc')
                        .appendTo($form);

                    $('<input>')
                        .attr('type', 'hidden')
                        .attr('name', 'so_number')
                        .val($clickedButton.data('so-number')) // Use $(this) instead of $('#generate-batch-boc')
                        .appendTo($form);

                    $form.appendTo('body').submit();
                });

                


// ****************************************************************************************************************************************************************************************

                // generate Excel button click handler for BOC
                $('#generate-excel').click(function (e) {
                    // Prevent default form submission
                    e.preventDefault();

                    // Get selected item IDs
                    var selectedItemIds = [];
                    $('.item-checkbox:checked').each(function () {
                        selectedItemIds.push($(this).data('item-id'));
                    });

                    // Check if any items are selected
                    if (selectedItemIds.length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'No Items Selected',
                            text: 'Please select at least one item to generate BOC.'
                        });
                        return;
                    }

                    console.log(selectedItemIds);

                    // alert("OKAY!");

                    // Create a form dynamically to submit selected items
                    var $form = $('<form>', {
                        'action': './tsd/excel_files/boc_excel.php',
                        'method': 'POST'
                    });

                    // Add hidden inputs
                    $('<input>')
                        .attr('type', 'hidden')
                        .attr('name', 'generate_excel', 'true')
                        .appendTo($form);

                    // Add selected item IDs
                    selectedItemIds.forEach(function (itemId) {
                        $('<input>')
                            .attr('type', 'hidden')
                            .attr('name', 'selected_item_ids[]')
                            .val(itemId)
                            .appendTo($form);
                    });

                    // Add SO number
                    $('<input>')
                        .attr('type', 'hidden')
                        .attr('name', 'so_number')
                        .val($('#text_so_number').val())
                        .appendTo($form);

                    // Append form to body and submit
                    $form.appendTo('body').submit();
                });

// ****************************************************************************************************************************************************************************************

                // generate Excel button click handler for Addendum
                $('#generate-addendum').click(function (e) {
                    // Prevent default form submission
                    e.preventDefault();

                    // Get selected item IDs, specifically from the addendum tab
                    var selectedItemIds = [];
                    $('#tab3 .addendum-checkbox:checked').each(function () {
                        selectedItemIds.push($(this).data('item-id'));
                    });

                    // Check if any items are selected
                    if (selectedItemIds.length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'No Items Selected',
                            text: 'Please select at least one item from the Addendum tab to generate the Addendum.'
                        });
                        return;
                    }

                    // alert("OKAY!");

                    // Create a form dynamically to submit selected items
                    var $form = $('<form>', {
                        'action': './tsd/excel_files/addendum_excel.php',
                        'method': 'POST'
                    });

                    // Add hidden inputs
                    $('<input>')
                        .attr('type', 'hidden')
                        .attr('name', 'generate_addendum')
                        .val('true')
                        .appendTo($form);

                    // Add selected item IDs
                    selectedItemIds.forEach(function (itemId) {
                        $('<input>')
                            .attr('type', 'hidden')
                            .attr('name', 'selected_item_ids[]')
                            .val(itemId)
                            .appendTo($form);
                    });

                    // Add SO number
                    $('<input>')
                        .attr('type', 'hidden')
                        .attr('name', 'so_number')
                        .val($('#text_so_number').val())
                        .appendTo($form);

                    // Append form to body and submit
                    $form.appendTo('body').submit();
                });

// ****************************************************************************************************************************************************************************************

                $('#save').click(function (e) {
                    e.preventDefault();

                    // if (!isEditing) return;

                    // Collect edited items and quantity changes
                    var editedItems = [];
                    var quantityUpdates = [];
                    var quantityAddition = [];
                    var addedItems = [];
                    var partialItems = [];
                    var validationFailed = false;

                    var rowNums = [];

                    // Loop through all rows
                    $('#final-items-table tbody tr').each(function () {
                        var $row = $(this);

                        if ($row.hasClass('newly-added')) {
                            var $descriptionContainer = $row.find('.description-container');
                            var originalDescription = $descriptionContainer.find('.newRowDescription').val();
                            var additionalDescriptions = $descriptionContainer.find('.additional-description')
                                .map(function () {
                                    return $(this).val().trim();
                                }).get().filter(desc => desc !== '');

                            var fullDescription = originalDescription;
                            if (additionalDescriptions.length > 0) {
                                fullDescription += '\n' + additionalDescriptions.map(desc => '- ' + desc).join('\n');
                            } else {
                                fullDescription = originalDescription;
                            }

                            let baseItem = {
                                boc_type: $row.find('td:nth-child(4) input').val(),
                                boc_model: $row.find('td:nth-child(5) input').val(),
                                boc_ord_code: $row.find('td:nth-child(6) input').val(),
                                boc_description: fullDescription,
                                boc_brand: $row.find('td:nth-child(8) input').val(),
                                boc_partial_qty: $row.find('td:nth-child(9) input').val()
                            };

                            const totalColumns = $row.find('td').length;

                            for (let colIndex = 12; colIndex <= totalColumns; colIndex++) {
                                const $cell = $row.find('td:nth-child(' + colIndex + ') input');
                                const qty = parseInt($cell.val()) || 0;

                                if (qty > 0) {
                                    const headerText = $('#final-items-table thead tr:first-child th:nth-child(' + colIndex + ')').text().trim();

                                    addedItems.push({
                                        ...baseItem,
                                        boc_item_no: headerText,
                                        boc_item_qty: qty
                                    });
                                }
                            }

                            return; // Skip rest of the loop for this row
                        }

                        // Existing row logic for edits

                        var $descriptionContainer = $row.find('.description-container');
                        var Description = $descriptionContainer.find('.original-description')
                            .map(function () {
                                return $(this).val().trim();
                            }).get().filter(desc => desc !== '');

                        var originalDescription = '';

                        if (Description.length > 1) {
                            originalDescription = $descriptionContainer.find('.original-description').map(function (index) {
                                let desc = $(this).val().trim();
                                return index === 0 ? desc : '- ' + desc;
                            }).get().join('\n');
                        } else {
                            originalDescription += Description[0];
                        }

                        var additionalDescriptions = $descriptionContainer.find('.additional-description')
                            .map(function () {
                                return $(this).val().trim();
                            }).get().filter(desc => desc !== '');

                        var fullDescription = '';

                        // Check if originalDescription is defined and not empty
                        if (originalDescription && originalDescription !== undefined) {
                            fullDescription += originalDescription;
                        }

                        // If there are additional descriptions, append them to fullDescription
                        if (additionalDescriptions.length > 0) {
                            if (fullDescription) {
                                fullDescription += '\n'; // Add a newline between original and additional descriptions
                            }
                            fullDescription += additionalDescriptions.map(desc => '- ' + desc).join('\n');
                        }

                        // Compare current and original values to detect edits
                        var type = typeof $row.find('td:nth-child(4) input').val() === 'undefined' ? $row.find('td:nth-child(4)').text().trim() : $row.find('td:nth-child(4) input').val();
                        var model = typeof $row.find('td:nth-child(5) input').val() === 'undefined' ? $row.find('td:nth-child(5)').text().trim() : $row.find('td:nth-child(5) input').val();
                        var ord_code = typeof $row.find('td:nth-child(6) input').val() === 'undefined' ? $row.find('td:nth-child(6)').text().trim() : $row.find('td:nth-child(6) input').val();
                        var brand = typeof $row.find('td:nth-child(8) input').val() === 'undefined' ? $row.find('td:nth-child(8)').text().trim() : $row.find('td:nth-child(8) input').val();
                        var description = fullDescription; // Assuming description is in a <input> tag

                        // alert($row.data('orig-description') + " + " + " = " + fullDescription);

                        // Detect changes
                        var isEdited = true;

                        if(type == $row.attr('data-orig-type')) {
                            if(model == $row.attr('data-orig-model')) {
                                if(ord_code == $row.attr('data-orig-ord-code')) {
                                    // alert(ord_code + " === " + $row.attr('data-orig-ord-code'));
                                    if(brand == $row.attr('data-orig-brand')) {
                                        // if(partial == $row.data('data-orig-partial')) {
                                            if(description == originalDescription) {
                                                isEdited = false;
                                            }
                                        // }
                                    }
                                }
                            }
                        } else {
                            isEdited = true;
                            // alert(type + " === " + $row.data('orig-type') + "\n\n" +
                            //     model + " === " + $row.data('orig-model') + "\n\n" +
                            //     ord_code + " === " + $row.data('orig-ord-code') + "\n\n" +
                            //     brand + " === " + $row.data('orig-brand') + "\n\n" +
                            //     originalDescription + " === " + fullDescription + "\n\n" +
                            //     isEdited);
                        }

                        // If any change, add to editedItems
                        if (isEdited) {
                            // alert($row.data('orig-description') + " + " + " = " + fullDescription);
                            editedItems.push({
                                so_number: $('#text_so_number').val(),
                                orig_type: $row.attr('data-orig-type'),
                                orig_model: $row.attr('data-orig-model'),
                                orig_ord_code: $row.attr('data-orig-ord-code'),
                                orig_description: $row.attr('data-orig-description'),
                                orig_brand: $row.attr('data-orig-brand'),
                                rowNumber: $row.find('td:nth-child(3) input').val(),
                                type: type,
                                model: model,
                                ord_code: ord_code,
                                description: fullDescription,
                                brand: brand
                                // partial: partial
                            });
                        }

                        // For QuantityAddition and QuantityUpdates
                        $row.find('td:nth-child(n+12) input.quantity-input').each(function (index) {
                            var $input = $(this);
                            var newValue = parseInt($input.val()) || 0;
                            var originalValue = parseInt($input.data('original')) || 0;
                            
                            const headerText = $('#final-items-table thead tr:first-child th:nth-child(' + (index + 12) + ')').text().trim();
                            const qtyText = $('#final-items-table thead tr:nth-child(2) th.dynamic-header').eq(index).text().trim();

                            if (newValue !== originalValue) {
                                // if (newValue % qtyText !== 0) {
                                //     // console.log("mali nganiii:" + qtyText);
                                //     alert("\n                       Invalid Quantity! Added value not saved." + "\n\n                               Value must be divisible by " + qtyText + ".");
                                //     validationFailed = true;
                                //     return false;
                                // } else {
                                //     // console.log("okay na" + qtyText);
                                //     if (originalValue === 0) {
                                //         var $descriptionContainer = $row.find('.description-container');
                                //         var originalDescription = $descriptionContainer.find('.original-description').val().trimStart().trimEnd();
                                //         var additionalDescriptions = $descriptionContainer.find('.additional-description')
                                //             .map(function () {
                                //                 return $(this).val().trim();
                                //             }).get().filter(desc => desc !== '');

                                //         var fullDescription = '';

                                //         // Check if originalDescription is defined and not empty
                                //         if (originalDescription && originalDescription !== undefined) {
                                //             fullDescription += originalDescription;
                                //         }

                                //         // If there are additional descriptions, append them to fullDescription
                                //         if (additionalDescriptions.length > 0) {
                                //             if (fullDescription) {
                                //                 fullDescription += '\n'; // Add a newline between original and additional descriptions
                                //             }
                                //             fullDescription += additionalDescriptions.map(desc => '- ' + desc).join('\n');
                                //         }

                                //         let baseItem = {
                                //             item_id: $row.data('id'),
                                //             orig_type: $row.data('orig-type'),
                                //             orig_model: $row.data('orig-model'),
                                //             orig_ord_code: $row.data('orig-ord-code'),
                                //             orig_description: $row.data('orig-description'),
                                //             orig_brand: $row.data('orig-brand'),
                                //             orig_partial: $row.data('orig-partial')
                                //         };

                                //         quantityAddition.push({
                                //             ...baseItem,
                                //             boc_item_no: headerText,
                                //             boc_item_qty: newValue
                                //         });
                                //     } else {
                                //         quantityUpdates.push({
                                //             item_id: $row.data('id'),
                                //             column_index: index + 12,
                                //             original_value: originalValue,
                                //             new_value: newValue,
                                //             rowNumber: $row.find('td:nth-child(3) input').val(),
                                //             boc_item_no: $('#final-items-table thead tr:first-child th:nth-child(' + (index + 12) + ')').text(),
                                //             orig_type: $row.data('orig-type'),
                                //             orig_model: $row.data('orig-model'),
                                //             orig_ord_code: $row.data('orig-ord-code'),
                                //             orig_description: $row.data('orig-description'),
                                //             orig_brand: $row.data('orig-brand'),
                                //             orig_partial: $row.data('orig-partial')
                                //         });
                                //     }
                                // }
                                
                                if (originalValue === 0) {
                                    var $descriptionContainer = $row.find('.description-container');
                                    var originalDescription = $descriptionContainer.find('.original-description').val().trimStart().trimEnd();
                                    var additionalDescriptions = $descriptionContainer.find('.additional-description')
                                        .map(function () {
                                            return $(this).val().trim();
                                        }).get().filter(desc => desc !== '');

                                    var fullDescription = '';

                                    // Check if originalDescription is defined and not empty
                                    if (originalDescription && originalDescription !== undefined) {
                                        fullDescription += originalDescription;
                                    }

                                    // If there are additional descriptions, append them to fullDescription
                                    if (additionalDescriptions.length > 0) {
                                        if (fullDescription) {
                                            fullDescription += '\n'; // Add a newline between original and additional descriptions
                                        }
                                        fullDescription += additionalDescriptions.map(desc => '- ' + desc).join('\n');
                                    }

                                    let baseItem = {
                                        item_id: $row.data('id'),
                                        orig_type: $row.data('orig-type'),
                                        orig_model: $row.data('orig-model'),
                                        orig_ord_code: $row.data('orig-ord-code'),
                                        orig_description: $row.data('orig-description'),
                                        orig_brand: $row.data('orig-brand'),
                                        orig_partial: $row.data('orig-partial')
                                    };

                                    quantityAddition.push({
                                        ...baseItem,
                                        boc_item_no: headerText,
                                        boc_item_qty: newValue
                                    });
                                } else {
                                    quantityUpdates.push({
                                        item_id: $row.data('id'),
                                        column_index: index + 12,
                                        original_value: originalValue,
                                        new_value: newValue,
                                        rowNumber: $row.find('td:nth-child(3) input').val(),
                                        boc_item_no: $('#final-items-table thead tr:first-child th:nth-child(' + (index + 12) + ')').text(),
                                        orig_type: $row.data('orig-type'),
                                        orig_model: $row.data('orig-model'),
                                        orig_ord_code: $row.data('orig-ord-code'),
                                        orig_description: $row.data('orig-description'),
                                        orig_brand: $row.data('orig-brand'),
                                        orig_partial: $row.data('orig-partial')
                                    });
                                }

                            }
                        });
                    });

                    // for partial items
                    $('#p-items-table tbody tr').each(function(rowIndex) {
                        var $row = $(this);
                        var rowNumber = $row.find('td:nth-child(2)').text().trim();
                        
                        // Check if the checkbox is checked
                        var isChecked = $row.find('.item-checkbox-partial').is(':checked');
                        
                        if (isChecked) {
                            // First, check if remarks are filled
                            var orig_remarks = $row.find('td:nth-child(10)').find('textarea.remarks').data('orig-remarks');
                            var remarks = $row.find('td:nth-child(10)').find('textarea.remarks').val();
                            
                            var hasValidRemarks = remarks && remarks.trim() !== ''; // && remarks !== orig_remarks
                            
                            // Then, check if at least one partial-qty has been modified
                            var hasModifiedPartialQty = false;
                            var validPartialItems = [];
                            
                            $row.find('input.partial-qty').each(function(inputIndex) {
                                var $input = $(this);
                                var newValue = parseInt($input.val()) || 0;
                                var originalValue = parseInt($input.data('original')) || 0;
                                var initialQty = parseInt($input.data('initial-qty')) || 0 ;

                                // alert("newValue: " + newValue + ", originalValue: " + originalValue + ", initialQty: " + initialQty);
                                
                                // Check if this partial-qty has been modified
                                // if (newValue !== originalValue && newValue > 0 && initialQty === 2 && newValue === 1) {
                                if (newValue !== originalValue && newValue > 0) {
                                    hasModifiedPartialQty = true;
                                    
                                    // Calculate the actual column index (accounting for the first 9 columns)
                                    var actualColumnIndex = 12 + inputIndex;
                                    var itemNo = $input.data('item-no');
                                    
                                    // Get header text and qty text
                                    const headerText = $('#p-items-table thead tr:first-child th:nth-child(' + actualColumnIndex + ')').text().trim();
                                    const qtyText = $('#p-items-table thead tr:nth-child(2) th.dynamic-header').eq(inputIndex).text().trim();
                                    
                                    var productValue = newValue * parseInt(qtyText);
                                    var originalProductValue = originalValue * parseInt(qtyText);
                                    
                                    // Validate if the product value is divisible by qty
                                    if (productValue % parseInt(qtyText) !== 0) {
                                        alert("Invalid Quantity! Added value (" + productValue + ") not saved.\n\nValue must be divisible by " + qtyText + ".");
                                        validationFailed = true;
                                        return false; // Break out of the loop
                                    } else {
                                        // Store valid partial item
                                        validPartialItems.push({
                                            item_id: $row.attr('data-id'),
                                            item_no: headerText,
                                            qty: qtyText,
                                            column_index: actualColumnIndex,
                                            original_value: originalValue,
                                            new_value: newValue,
                                            remarks: remarks,
                                            rowNumber: rowNumber,
                                            boc_item_no: itemNo,
                                            orig_type: $row.attr('data-orig-type'),
                                            orig_model: $row.attr('data-orig-model'),
                                            orig_ord_code: $row.attr('data-orig-ord-code'),
                                            orig_description: $row.attr('data-orig-description'),
                                            orig_brand: $row.attr('data-orig-brand'),
                                            orig_partial: $row.attr('data-orig-partial')
                                        });
                                    }
                                } else if (newValue === originalValue) {
                                    if (initialQty === 2 && newValue === 1) {
                                        hasModifiedPartialQty = true;

                                        // Calculate the actual column index (accounting for the first 9 columns)
                                        var actualColumnIndex = 12 + inputIndex;
                                        var itemNo = $input.data('item-no');
                                        
                                        // Get header text and qty text
                                        const headerText = $('#p-items-table thead tr:first-child th:nth-child(' + actualColumnIndex + ')').text().trim();
                                        const qtyText = $('#p-items-table thead tr:nth-child(2) th.dynamic-header').eq(inputIndex).text().trim();
                                        
                                        var productValue = newValue * parseInt(qtyText);
                                        var originalProductValue = originalValue * parseInt(qtyText);
                                        
                                        // Validate if the product value is divisible by qty
                                        if (productValue % parseInt(qtyText) !== 0) {
                                            alert("Invalid Quantity! Added value (" + productValue + ") not saved.\n\nValue must be divisible by " + qtyText + ".");
                                            validationFailed = true;
                                            return false; // Break out of the loop
                                        } else {
                                            // Store valid partial item
                                            validPartialItems.push({
                                                item_id: $row.attr('data-id'),
                                                item_no: headerText,
                                                qty: qtyText,
                                                column_index: actualColumnIndex,
                                                original_value: originalValue,
                                                new_value: newValue,
                                                remarks: remarks,
                                                rowNumber: rowNumber,
                                                boc_item_no: itemNo,
                                                orig_type: $row.attr('data-orig-type'),
                                                orig_model: $row.attr('data-orig-model'),
                                                orig_ord_code: $row.attr('data-orig-ord-code'),
                                                orig_description: $row.attr('data-orig-description'),
                                                orig_brand: $row.attr('data-orig-brand'),
                                                orig_partial: $row.attr('data-orig-partial')
                                            });
                                        }
                                    }
                                }
                            });
                            
                            // Original
                            // // Validation for checked rows
                            // if (!hasValidRemarks && !hasModifiedPartialQty) {
                            //     alert('Row #' + rowNumber + ' doesn\'t have any remarks or partial quantity values. Please add remarks and modify at least one partial quantity, or uncheck the checkbox to proceed.');
                            //     validationFailed = true;
                            //     return false; // Break out of the main loop
                            // } else if (!hasValidRemarks) {
                            //     alert('Row #' + rowNumber + ' doesn\'t have valid remarks. Please add remarks to proceed.');
                            //     validationFailed = true;
                            //     return false;
                            // } else if (!hasModifiedPartialQty) {
                            //     alert('Row #' + rowNumber + ' doesn\'t have any modified partial quantity values. Please modify at least one partial quantity or uncheck the checkbox to proceed.');
                            //     validationFailed = true;
                            //     return false;
                            // } else {
                            //     // All validations passed, add the valid items to the main array
                            //     partialItems.push(...validPartialItems);
                            // }

                            // Now check validation conditions for this row
                            if (hasModifiedPartialQty && !hasValidRemarks) { // Row has modified quantities but no valid remarks
                                rowNums.push(rowNumber);
                            } else if (!hasModifiedPartialQty) { // Row has no modified quantities
                                if (!hasValidRemarks) { // No remarks AND no modified quantities
                                    alert('Row #' + rowNumber + ' doesn\'t have any remarks and partial quantity values. Please add remarks and modify at least one partial quantity, or uncheck the checkbox to proceed.');
                                } else { // Has remarks but no modified quantities  
                                    alert('Row #' + rowNumber + ' doesn\'t have any modified partial quantity values. Please modify at least one partial quantity or uncheck the checkbox to proceed.');
                                }
                                validationFailed = true;
                                return false;
                            } else if (hasValidRemarks && hasModifiedPartialQty) { // All validations passed, add the valid items to the main array
                                partialItems.push(...validPartialItems);
                            }
                        }
                    });

                    // After checking all rows, show alert for rows missing remarks
                    if (rowNums.length > 0) {
                        alert('Row #' + rowNums.join(', ') + ' doesn\'t have valid remarks. Please add remarks to proceed.');
                        validationFailed = true;
                    }

                    console.log("addedItems:", addedItems);
                    console.log("editedItems:", editedItems);
                    console.log("quantityAddition:", quantityAddition);
                    console.log("quantityUpdates:", quantityUpdates);
                    console.log("partialItems:", partialItems);
                    console.log("rowNums:", rowNums);
                    

                    // Check if any actual changes were made
                    var hasChanges = addedItems.length > 0 || editedItems.length > 0 || quantityUpdates.length > 0 || quantityAddition.length > 0 || partialItems.length > 0;

                    // alert("addedItems:" + addedItems.length + " " + "editedItems:" + editedItems.length + " " + "quantityUpdates:" + quantityUpdates.length + " " + "quantityAddition:" + quantityAddition.length + " " + "partialItems:" + partialItems.length);

                    if (!hasChanges || validationFailed) {
                        Swal.fire({
                            icon: 'info',
                            title: 'No Changes',
                            text: 'No changes have been saved.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            // $('#text_so_number').trigger('change');
                        });
                        return;
                    }

                    // Send both edited items and quantity updates to server
                    $.ajax({
                        url: handler,
                        type: 'POST',
                        data: {
                            save_edited_items: true,
                            so_number: $('#text_so_number').val(),
                            edited_items: JSON.stringify(editedItems),
                            quantity_updates: JSON.stringify(quantityUpdates),
                            quantity_addition: JSON.stringify(quantityAddition),
                            added_items: JSON.stringify(addedItems),
                            partial_items: JSON.stringify(partialItems)
                        },
                        dataType: 'json',
                        success: function (response) {
                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Saved Successfully',
                                    text: 'Items and quantities have been updated.',
                                    confirmButtonText: 'Okay'
                                });

                                $('#text_so_number').trigger('change');
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message || 'Failed to save changes'
                                });
                            }
                        },
                        error: function (xhr, status, error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Error ' + xhr.status + ': ' + error
                            });
                        }
                    });
                });

// ****************************************************************************************************************************************************************************************

                $('#save-as-draft').click(function (e) {
                    e.preventDefault();

                    // Prompt for draft title
                    Swal.fire({
                        title: 'Enter Draft Title',
                        input: 'text',
                        inputPlaceholder: 'Enter title here',
                        inputAttributes: {
                            style: 'height: 3em'
                        },
                        showCancelButton: true,
                        confirmButtonText: 'Save',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.value) {
                            
                            var partialItems = [];
                            var validationFailed = false;

                            // for partial items
                            $('#p-items-table tbody tr').each(function(rowIndex) {
                                var $row = $(this);
                                var rowNumber = $row.find('td:nth-child(2)').text().trim();
                                
                                // Check if the checkbox is checked
                                var isChecked = $row.find('.item-checkbox-partial').is(':checked');
                                
                                if (isChecked) {
                                    // First, check if remarks are filled
                                    var orig_remarks = $row.find('td:nth-child(10)').find('textarea.remarks').attr('data-orig-remarks');
                                    var remarks = $row.find('td:nth-child(10)').find('textarea.remarks').val();
                                    
                                    var hasValidRemarks = remarks && remarks.trim() !== ''; // && remarks !== orig_remarks
                                    
                                    // Then, check if at least one partial-qty has been modified
                                    var hasModifiedPartialQty = false;
                                    var validPartialItems = [];
                                    
                                    $row.find('input.partial-qty').each(function(inputIndex) {
                                        var $input = $(this);
                                        var newValue = parseInt($input.val()) || 0;
                                        var originalValue = parseInt($input.attr('data-original')) || 0;
                                        var initialQty = parseInt($input.attr('data-initial-qty')) || 0 ;

                                        // alert("newValue: " + newValue + ", originalValue: " + originalValue + ", initialQty: " + initialQty);
                                        
                                        // Check if this partial-qty has been modified
                                        if (newValue !== originalValue && newValue > 0) {
                                            hasModifiedPartialQty = true;
                                            
                                            // Calculate the actual column index (accounting for the first 9 columns)
                                            var actualColumnIndex = 12 + inputIndex;
                                            var itemNo = $input.attr('data-item-no');
                                            
                                            // Get header text and qty text
                                            const headerText = $('#p-items-table thead tr:first-child th:nth-child(' + actualColumnIndex + ')').text().trim();
                                            const qtyText = $('#p-items-table thead tr:nth-child(2) th.dynamic-header').eq(inputIndex).text().trim();
                                            
                                            var productValue = newValue * parseInt(qtyText);
                                            var originalProductValue = originalValue * parseInt(qtyText);
                                            
                                            // Validate if the product value is divisible by qty
                                            if (productValue % parseInt(qtyText) !== 0) {
                                                alert("Invalid Quantity! Added value (" + productValue + ") not saved.\n\nValue must be divisible by " + qtyText + ".");
                                                validationFailed = true;
                                                return false; // Break out of the loop
                                            } else {
                                                // Store valid partial item
                                                validPartialItems.push({
                                                    item_id: $row.attr('data-id'),
                                                    item_no: headerText,
                                                    qty: qtyText,
                                                    column_index: actualColumnIndex,
                                                    original_value: originalValue,
                                                    new_value: newValue,
                                                    remarks: remarks,
                                                    rowNumber: rowNumber,
                                                    boc_item_no: itemNo,
                                                    orig_type: $row.attr('data-orig-type'),
                                                    orig_model: $row.attr('data-orig-model'),
                                                    orig_ord_code: $row.attr('data-orig-ord-code'),
                                                    orig_description: $row.attr('data-orig-description'),
                                                    orig_brand: $row.attr('data-orig-brand'),
                                                    orig_partial: $row.attr('data-orig-partial')
                                                });
                                            }
                                        } else if (newValue === originalValue) {
                                            if (initialQty === 2 && newValue === 1) {
                                                hasModifiedPartialQty = true;

                                                // Calculate the actual column index (accounting for the first 9 columns)
                                                var actualColumnIndex = 12 + inputIndex;
                                                var itemNo = $input.attr('data-item-no');
                                                
                                                // Get header text and qty text
                                                const headerText = $('#p-items-table thead tr:first-child th:nth-child(' + actualColumnIndex + ')').text().trim();
                                                const qtyText = $('#p-items-table thead tr:nth-child(2) th.dynamic-header').eq(inputIndex).text().trim();
                                                
                                                var productValue = newValue * parseInt(qtyText);
                                                var originalProductValue = originalValue * parseInt(qtyText);
                                                
                                                // Validate if the product value is divisible by qty
                                                if (productValue % parseInt(qtyText) !== 0) {
                                                    alert("Invalid Quantity! Added value (" + productValue + ") not saved.\n\nValue must be divisible by " + qtyText + ".");
                                                    validationFailed = true;
                                                    return false; // Break out of the loop
                                                } else {
                                                    // Store valid partial item
                                                    validPartialItems.push({
                                                        item_id: $row.attr('data-id'),
                                                        item_no: headerText,
                                                        qty: qtyText,
                                                        column_index: actualColumnIndex,
                                                        original_value: originalValue,
                                                        new_value: newValue,
                                                        remarks: remarks,
                                                        rowNumber: rowNumber,
                                                        boc_item_no: itemNo,
                                                        orig_type: $row.attr('data-orig-type'),
                                                        orig_model: $row.attr('data-orig-model'),
                                                        orig_ord_code: $row.attr('data-orig-ord-code'),
                                                        orig_description: $row.attr('data-orig-description'),
                                                        orig_brand: $row.attr('data-orig-brand'),
                                                        orig_partial: $row.attr('data-orig-partial')
                                                    });
                                                }
                                            }
                                        }
                                    });
                                    
                                    // Validation for checked rows
                                    if (!hasValidRemarks && !hasModifiedPartialQty) {
                                        alert('Row #' + rowNumber + ' doesn\'t have any remarks or partial quantity values. Please add remarks and modify at least one partial quantity, or uncheck the checkbox to proceed.');
                                        validationFailed = true;
                                        return false; // Break out of the main loop
                                    } else if (!hasValidRemarks) {
                                        alert('Row #' + rowNumber + ' doesn\'t have valid remarks. Please add remarks to proceed.');
                                        validationFailed = true;
                                        return false;
                                    } else if (!hasModifiedPartialQty) {
                                        alert('Row #' + rowNumber + ' doesn\'t have any modified partial quantity values. Please modify at least one partial quantity or uncheck the checkbox to proceed.');
                                        validationFailed = true;
                                        return false;
                                    } else {
                                        // All validations passed, add the valid items to the main array
                                        partialItems.push(...validPartialItems);
                                    }
                                }
                            });
                            // console.log("partialItems:", partialItems);
                            

                            // Check if any actual changes were made
                            var hasChanges = partialItems.length > 0;

                            alert("partialItems:" + partialItems.length);

                            if (!hasChanges || validationFailed) {
                                Swal.fire({
                                    icon: 'info',
                                    title: 'No Changes',
                                    text: 'No changes have been saved.',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    // $('#text_so_number').trigger('change');
                                });
                                return;
                            }

                            // Save draft with title
                            $.ajax({
                                url: handler,
                                type: 'POST',
                                data: {
                                    save_as_draft_edited_items: true,
                                    so_number: $('#text_so_number').val(),
                                    partial_items: JSON.stringify(partialItems),
                                    draft_title: result.value
                                },
                                dataType: 'json',
                                success: function (response) {
                                    if (response.status === 'success') {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Saved as Draft',
                                            text: 'The changes have been saved as a draft.',
                                            confirmButtonText: 'Okay'
                                        });

                                        $('#text_so_number').trigger('change');
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Error',
                                            text: response.message || 'Failed to save as draft'
                                        });
                                    }
                                },
                                error: function (xhr, status, error) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Error ' + xhr.status + ': ' + error
                                    });
                                }
                            });
                        }
                    });
                    return;

                
                });

// ****************************************************************************************************************************************************************************************

                // Function to capture original form state when modal opens
                function captureOriginalFormState() {
                    originalFormState = {
                        rows: []
                    };
                    
                    $('#drafts-info-table tbody tr').each(function(index) {
                        var $row = $(this);
                        var rowData = {
                            index: index,
                            inputs: {},
                            textareas: {},
                            isNewlyAdded: $row.hasClass('newly-added-drafts')
                        };
                        
                        // Capture all input values
                        $row.find('input').each(function() {
                            var $input = $(this);
                            var identifier = this.className + '_' + $input.closest('td').index();
                            rowData.inputs[identifier] = $input.val();
                        });
                        
                        // Capture all textarea values
                        $row.find('textarea').each(function() {
                            var $textarea = $(this);
                            var identifier = this.className + '_' + $textarea.closest('td').index();
                            rowData.textareas[identifier] = $textarea.val();
                        });
                        
                        originalFormState.rows.push(rowData);
                    });
                }

                // Function to restore original form state
                function restoreOriginalFormState() {
                    // Remove any newly added rows
                    $('#drafts-info-table tbody tr.newly-added-drafts').remove();
                    
                    // Restore original values for existing rows
                    originalFormState.rows.forEach(function(rowData) {
                        if (!rowData.isNewlyAdded) {
                            var $row = $('#drafts-info-table tbody tr').eq(rowData.index);
                            
                            // Restore input values
                            Object.keys(rowData.inputs).forEach(function(identifier) {
                                var parts = identifier.split('_');
                                var className = parts.slice(0, -1).join('_');
                                var columnIndex = parseInt(parts[parts.length - 1]);
                                
                                var $input = $row.find('td').eq(columnIndex).find('input.' + className.replace(/ /g, '.'));
                                if ($input.length > 0) {
                                    $input.val(rowData.inputs[identifier]);
                                }
                            });
                            
                            // Restore textarea values
                            Object.keys(rowData.textareas).forEach(function(identifier) {
                                var parts = identifier.split('_');
                                var className = parts.slice(0, -1).join('_');
                                var columnIndex = parseInt(parts[parts.length - 1]);
                                
                                var $textarea = $row.find('td').eq(columnIndex).find('textarea.' + className.replace(/ /g, '.'));
                                if ($textarea.length > 0) {
                                    $textarea.val(rowData.textareas[identifier]);
                                }
                            });
                        }
                    });
                }

// ****************************************************************************************************************************************************************************************

                // Call this function when the modal opens (add this to your modal open event)
                $('#drafts-modal').on('shown.bs.modal', function() {
                    captureOriginalFormState();
                });

// ****************************************************************************************************************************************************************************************

                $('#save-draft').click(function (e) {
                    e.preventDefault();

                    // Collect edited items and quantity changes
                    var editedItems = [];
                    var quantityUpdates = [];
                    var quantityAddition = [];
                    var addedItems = [];
                    var partialItems = [];
                    var allItems = [];
                    var validationFailed = false;

                    // Loop through all rows
                    $('#drafts-info-table tbody tr').each(function () {
                        var $row = $(this);
                        
                        if ($row.hasClass('newly-added-drafts')) {
                            var $descriptionContainer = $row.find('.description-container');
                            var originalDescription = $descriptionContainer.find('.newRowDescriptionDraft').val();
                            var additionalDescriptions = $descriptionContainer.find('.additional-description')
                                .map(function () {
                                    return $(this).val().trim();
                                }).get().filter(desc => desc !== '');

                            var fullDescription = originalDescription;
                            if (additionalDescriptions.length > 0) {
                                fullDescription += '\n' + additionalDescriptions.map(desc => '- ' + desc).join('\n');
                            } else {
                                fullDescription = originalDescription;
                            }

                            let baseItem = {
                                boc_type: $row.find('td:nth-child(3) input').val(),
                                boc_model: $row.find('td:nth-child(4) input').val(),
                                boc_ord_code: $row.find('td:nth-child(5) input').val(),
                                boc_description: fullDescription,
                                boc_brand: $row.find('td:nth-child(7) input').val(),
                                remarks: $row.find('td:nth-child(10) textarea.newRowRemarksDraft').val()
                            };

                            const totalColumns = $row.find('td').length;

                            // Process columns in pairs: quantity column + partial column
                            for (let colIndex = 12; colIndex <= totalColumns; colIndex += 2) {
                                const qtyColumnIndex = colIndex;
                                const partialColumnIndex = colIndex + 1;
                                
                                // Get the quantity input from current column
                                const $qtyCell = $row.find('td:nth-child(' + qtyColumnIndex + ')');
                                const $qtyInput = $qtyCell.find('input.quantity-inputDraft');
                                
                                // Get the partial input from next column
                                const $partialCell = $row.find('td:nth-child(' + partialColumnIndex + ')');
                                const $partialInput = $partialCell.find('input.partial-inputDraft');
                                
                                // Skip if no quantity input found in current column
                                if ($qtyInput.length === 0) continue;
                                
                                const qty = parseInt($qtyInput.val()) || 0;
                                const partialValue = $partialInput.length > 0 ? ($partialInput.val() || '') : '';

                                if (qty > 0) {
                                    // Calculate header indices for colspan structure
                                    // For columns 12,14,16... the headers are at positions 12,13,14...
                                    const headerRowIndex = Math.floor((qtyColumnIndex - 12) / 2) + 12;
                                    
                                    // Get header text from first header row
                                    const headerText = $('#drafts-info-table thead tr:first-child th:nth-child(' + headerRowIndex + ')').text().trim();
                                    
                                    // Get header text from second header row
                                    const dynamicHeaderIndex = (qtyColumnIndex - 12) / 2;
                                    const qtyText = $('#drafts-info-table thead tr:nth-child(2) th.dynamic-header').eq(dynamicHeaderIndex).text().trim();
                                    
                                    // Alternative method for qtyText
                                    const alternativeQtyText = $('#drafts-info-table thead tr:nth-child(2) th:nth-child(' + headerRowIndex + ')').text().trim();
                                    
                                    const item = {
                                        ...baseItem,
                                        boc_item_no: headerText,
                                        boc_item_qty: qtyText || alternativeQtyText,
                                        qtyInput: qty,
                                        boc_partial_qty: partialValue
                                    };
                                    
                                    addedItems.push(item);
                                }
                            }

                            return; // Skip rest of the loop for this row
                        }

                        // Existing row logic for edits

                        var $descriptionContainer = $row.find('.description-container');
                        var Description = $descriptionContainer.find('.original-description')
                            .map(function () {
                                return $(this).val().trim();
                            }).get().filter(desc => desc !== '');

                        var originalDescription = '';

                        if (Description.length > 1) {
                            originalDescription = $descriptionContainer.find('.original-description').map(function (index) {
                                let desc = $(this).val().trim();
                                return index === 0 ? desc : '- ' + desc;
                            }).get().join('\n');
                        } else {
                            originalDescription += Description[0];
                        }

                        var additionalDescriptions = $descriptionContainer.find('.additional-description')
                            .map(function () {
                                return $(this).val().trim();
                            }).get().filter(desc => desc !== '');

                        var fullDescription = '';

                        // Check if originalDescription is defined and not empty
                        if (originalDescription && originalDescription !== undefined) {
                            fullDescription += originalDescription;
                        }

                        // If there are additional descriptions, append them to fullDescription
                        if (additionalDescriptions.length > 0) {
                            if (fullDescription) {
                                fullDescription += '\n'; // Add a newline between original and additional descriptions
                            }
                            fullDescription += additionalDescriptions.map(desc => '- ' + desc).join('\n');
                        }

                        // Compare current and original values to detect edits
                        var type = $row.find('td:nth-child(3)').find('input.type').val();
                        var model = $row.find('td:nth-child(4)').find('input.model').val();
                        var ord_code = $row.find('td:nth-child(5)').find('input.ordCode').val();
                        var brand = $row.find('td:nth-child(7)').find('input.brand').val();
                        var description = fullDescription; // Assuming description is in a <input> tag

                        // alert($row.data('orig-description') + " + " + " = " + fullDescription);

                        // Detect changes
                        var isEdited = true;

                        if(type == $row.attr('data-orig-type')) {
                            if(model == $row.attr('data-orig-model')) {
                                if(ord_code == $row.attr('data-orig-ord-code')) {
                                    if(brand == $row.attr('data-orig-brand')) {
                                        // if(partial == $row.attr('data-orig-partial')) {
                                            if(description == originalDescription) {
                                                isEdited = false;
                                            }
                                        // }
                                    }
                                }
                            }
                        } else {
                            isEdited = true;
                            // alert(originalDescription + " + " + " = " + fullDescription);
                        }

                        // If any change, add to editedItems
                        if (isEdited) {
                            // alert($row.data('orig-description') + " + " + " = " + fullDescription);
                            editedItems.push({
                                so_number: $('#text_so_number').val(),
                                orig_type: $row.attr('data-orig-type'),
                                orig_model: $row.attr('data-orig-model'),
                                orig_ord_code: $row.attr('data-orig-ord-code'),
                                orig_description: $row.attr('data-orig-description'),
                                orig_brand: $row.attr('data-orig-brand'),
                                rowNumber: $row.find('td:nth-child(2)').text().trim(),
                                type: type,
                                model: model,
                                ord_code: ord_code,
                                description: fullDescription,
                                brand: brand,
                            });
                        }

                        // For QuantityAddition and QuantityUpdates
                        $row.find('td:nth-child(n+12) input.quantity-input').each(function (index) {
                            var $input = $(this);
                            var newValue = parseInt($input.val()) || 0;
                            var originalValue = parseInt($input.attr('data-original')) || 0;
                            
                            const headerText = $('#final-items-table thead tr:first-child th:nth-child(' + (index + 12) + ')').text().trim();
                            const qtyText = $('#final-items-table thead tr:nth-child(2) th.dynamic-header').eq(index).text().trim();

                            if (newValue !== originalValue) {
                                if (newValue % qtyText !== 0) {
                                    // console.log("mali nganiii:" + qtyText);
                                    alert("\n                       Invalid Quantity! Added value not saved." + "\n\n                               Value must be divisible by " + qtyText + ".");
                                    validationFailed = true;
                                    return false;
                                } else {
                                    // console.log("okay na" + qtyText);
                                    if (originalValue === 0) {
                                        var $descriptionContainer = $row.find('.description-container');
                                        var originalDescription = $descriptionContainer.find('.original-description').val().trimStart().trimEnd();
                                        var additionalDescriptions = $descriptionContainer.find('.additional-description')
                                            .map(function () {
                                                return $(this).val().trim();
                                            }).get().filter(desc => desc !== '');

                                        var fullDescription = '';

                                        // Check if originalDescription is defined and not empty
                                        if (originalDescription && originalDescription !== undefined) {
                                            fullDescription += originalDescription;
                                        }

                                        // If there are additional descriptions, append them to fullDescription
                                        if (additionalDescriptions.length > 0) {
                                            if (fullDescription) {
                                                fullDescription += '\n'; // Add a newline between original and additional descriptions
                                            }
                                            fullDescription += additionalDescriptions.map(desc => '- ' + desc).join('\n');
                                        }

                                        let baseItem = {
                                            item_id: $row.attr('data-id'),
                                            orig_type: $row.attr('data-orig-type'),
                                            orig_model: $row.attr('data-orig-model'),
                                            orig_ord_code: $row.attr('data-orig-ord-code'),
                                            orig_description: $row.attr('data-orig-description'),
                                            orig_brand: $row.attr('data-orig-brand'),
                                            orig_partial: $row.attr('data-orig-partial')
                                        };

                                        quantityAddition.push({
                                            ...baseItem,
                                            boc_item_no: headerText,
                                            boc_item_qty: newValue
                                        });
                                    } else {
                                        quantityUpdates.push({
                                            item_id: $row.attr('data-id'),
                                            column_index: index + 12,
                                            original_value: originalValue,
                                            new_value: newValue,
                                            rowNumber: $row.find('td:nth-child(2)').text().trim(),
                                            boc_item_no: $('#final-items-table thead tr:first-child th:nth-child(' + (index + 12) + ')').text(),
                                            orig_type: $row.attr('data-orig-type'),
                                            orig_model: $row.attr('data-orig-model'),
                                            orig_ord_code: $row.attr('data-orig-ord-code'),
                                            orig_description: $row.attr('data-orig-description'),
                                            orig_brand: $row.attr('data-orig-brand'),
                                            orig_partial: $row.attr('data-orig-partial')
                                        });
                                    }
                                }
                            }
                        });
                    });

                    // for partial items
                    $('#drafts-info-table tbody tr').each(function (rowIndex) {
                        var $row = $(this);
                        
                        // Loop through each partial-qty input in this row
                        var hasRemarksError = false;

                        $row.find('input.partial-qty-drafts').each(function(inputIndex) {
                            var $input = $(this);
                            var newValue = $input.val();
                            var originalValue = $input.attr('data-original');
                            var itemNo = $input.attr('data-item-no');
                            
                            // Calculate the actual column index (accounting for the first 12 columns)
                            var actualColumnIndex = 12 + inputIndex;
                            
                            // Get header text and qty text
                            const headerText = $('#drafts-info-table thead tr:first-child th:nth-child(' + actualColumnIndex + ')').text().trim();
                            const qtyText = $('#drafts-info-table thead tr:nth-child(2) th.dynamic-header').eq(inputIndex).text().trim();

                            var remarks = $row.find('td:nth-child(10)').find('textarea.remarksDraft').val();
                            
                            if (newValue != originalValue) {
                                var productValue = newValue * parseInt(qtyText);
                                var originalProductValue = originalValue * parseInt(qtyText);

                                // alert("newValue: " + newValue + "\n\n originalValue: " + originalValue);

                                if (remarks === '') {
                                    alert("\n                       Incomplete Details! Added value(s) not saved." + "\n\n                                          Please add remarks.");
                                    validationFailed = true;
                                    hasRemarksError = true;
                                } else if (remarks !== '') {
                                    partialItems.push({
                                        item_id: $row.attr('data-id'),
                                        item_no: headerText,
                                        qty: qtyText,
                                        column_index: actualColumnIndex,
                                        original_value: originalValue,
                                        new_value: newValue,
                                        remarks: remarks,
                                        boc_item_no: itemNo,
                                        rowNumber: $row.find('td:nth-child(1)').text().trim(), // Get text, not input text
                                        boc_item_no: itemNo, // Use the stored item number
                                        orig_type: $row.attr('data-orig-type'),
                                        orig_model: $row.attr('data-orig-model'),
                                        orig_ord_code: $row.attr('data-orig-ord-code'),
                                        orig_description: $row.attr('data-orig-description'),
                                        orig_brand: $row.attr('data-orig-brand'),
                                        orig_partial: $row.attr('data-orig-partial')
                                    });
                                }
                            }
                        });
                    });

                    // for all items
                    $('#drafts-info-table tbody tr').each(function (rowIndex) {
                        var $row = $(this);
                        
                        // Loop through each partial-qty input in this row
                        var hasRemarksError = false;

                        $row.find('input.partial-qty-drafts').each(function(inputIndex) {
                            var $input = $(this);
                            var newValue = $input.val();
                            var originalValue = $input.attr('data-original');
                            var itemNo = $input.attr('data-item-no');
                            var currentStatus = $row.attr('data-current-status');
                            var batch = $row.attr('data-batch');
                            var batchNo = $('#text-batch').text().trim();

                            // console.log(batchNo);
                            
                            // Calculate the actual column index (accounting for the first 9 columns)
                            var actualColumnIndex = 12 + inputIndex;
                            
                            // Get header text and qty text
                            const headerText = $('#drafts-info-table thead tr:first-child th:nth-child(' + actualColumnIndex + ')').text().trim();
                            const qtyText = $('#drafts-info-table thead tr:nth-child(2) th.dynamic-header').eq(inputIndex).text().trim();

                            var remarks = $row.find('td:nth-child(10)').find('textarea.remarksDraft').val();
                            
                            var productValue = newValue * parseInt(qtyText);
                            var originalProductValue = originalValue * parseInt(qtyText);

                            if (currentStatus == 4 && batch == batchNo) {
                                allItems.push({
                                    item_id: $row.attr('data-id'),
                                    item_no: headerText,
                                    qty: qtyText,
                                    column_index: actualColumnIndex,
                                    original_value: originalValue,
                                    new_value: newValue,
                                    remarks: remarks,
                                    boc_item_no: itemNo,
                                    rowNumber: $row.find('td:nth-child(1)').text().trim(), // Get text, not input text
                                    boc_item_no: itemNo, // Use the stored item number
                                    orig_type: $row.attr('data-orig-type'),
                                    orig_model: $row.attr('data-orig-model'),
                                    orig_ord_code: $row.attr('data-orig-ord-code'),
                                    orig_description: $row.attr('data-orig-description'),
                                    orig_brand: $row.attr('data-orig-brand'),
                                    orig_partial: $row.attr('data-orig-partial'),
                                    current_status: currentStatus
                                });
                                // alert("Item#: " + headerText + "\nqty: " + qtyText + "\nColumn #: " + actualColumnIndex + "\nnewValue: " + newValue + "\noriginalValue: " + originalProductValue  + " \nRemarks: " + remarks);
                            }
                            
                            // alert("Item#: " + headerText + "\nqty: " + qtyText + "\nColumn #: " + actualColumnIndex + "\nnewValue: " + newValue + "\noriginalValue: " + originalProductValue  + " \nRemarks: " + remarks);
                        });
                    });

                    console.log("addedItems:", addedItems);
                    console.log("editedItems:", editedItems);
                    console.log("quantityAddition:", quantityAddition);
                    console.log("quantityUpdates:", quantityUpdates);
                    console.log("partialItems:", partialItems);
                    console.log("allItems:", allItems);
                    

                    // Check if any actual changes were made
                    var hasChanges = addedItems.length > 0 || editedItems.length > 0 || quantityUpdates.length > 0 || quantityAddition.length > 0 || partialItems.length > 0;

                    // alert("addedItems:" + addedItems.length + " " + "editedItems:" + editedItems.length + " " + "quantityUpdates:" + quantityUpdates.length + " " + "quantityAddition:" + quantityAddition.length + " " + "partialItems:" + partialItems.length + " " + "allItems:" + allItems.length + " " + "toDeleteDrafts:" + toDeleteDrafts.length);

                    if (hasChanges || toDeleteDrafts.length > 0) {
                            Swal.fire({
                            icon: 'question',
                            title: 'You have changes made',
                            text: 'Are you sure you want to save the changes made?',
                            showCancelButton: true,
                            confirmButtonText: 'Yes, save it!',
                            cancelButtonText: 'Cancel',
                            customClass: {
                                container: 'swal-on-top'
                            },
                            didOpen: () => {
                                // Ensure SweetAlert appears above modal
                                const swalContainer = document.querySelector('.swal2-container');
                                if (swalContainer) {
                                    swalContainer.style.zIndex = '99999';
                                }
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {

                                // Send both edited items and quantity updates to server
                                $.ajax({
                                    url: handler,
                                    type: 'POST',
                                    data: {
                                        save_draft_records: true,
                                        so_number: $('#text_so_number').val(),
                                        partial_items: JSON.stringify(partialItems),
                                        edited_items: JSON.stringify(editedItems),
                                        added_items: JSON.stringify(addedItems),
                                        quantity_updates: JSON.stringify(quantityUpdates),
                                        quantity_addition: JSON.stringify(quantityAddition),
                                        all_items: JSON.stringify(allItems),
                                        deleteDrafts: JSON.stringify(toDeleteDrafts)
                                    },
                                    dataType: 'json',
                                    success: function (response) {
                                        if (response.status === 'success') {
                                            Swal.fire({
                                                icon: 'success',
                                                title: 'Saved Successfully',
                                                text: 'Items and quantities have been updated.',
                                                confirmButtonText: 'Okay',
                                                customClass: {
                                                    container: 'swal-on-top'
                                                },
                                                didOpen: () => {
                                                    // Ensure SweetAlert appears above modal
                                                    const swalContainer = document.querySelector('.swal2-container');
                                                    if (swalContainer) {
                                                        swalContainer.style.zIndex = '99999';
                                                    }
                                                }
                                            });

                                            $('#text_so_number').trigger('change');
                                            // Force close the modal immediately
                                            $('#drafts-modal').removeClass('in');
                                            $('.modal-backdrop').remove();
                                            $('body').removeClass('modal-open');
                                            $('#drafts-modal').hide();
                                        } else {
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Error',
                                                text: response.message || 'Failed to save changes',
                                                customClass: {
                                                    container: 'swal-on-top'
                                                },
                                                didOpen: () => {
                                                    // Ensure SweetAlert appears above modal
                                                    const swalContainer = document.querySelector('.swal2-container');
                                                    if (swalContainer) {
                                                        swalContainer.style.zIndex = '99999';
                                                    }
                                                }
                                            });
                                        }
                                    },
                                    error: function (xhr, status, error) {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Error',
                                            text: 'Error ' + xhr.status + ': ' + error,
                                            customClass: {
                                                container: 'swal-on-top'
                                            },
                                            didOpen: () => {
                                                // Ensure SweetAlert appears above modal
                                                const swalContainer = document.querySelector('.swal2-container');
                                                if (swalContainer) {
                                                    swalContainer.style.zIndex = '99999';
                                                }
                                            }
                                        });
                                    }
                                });
                            } else if (result.isDismissed && result.dismiss === Swal.DismissReason.cancel) {
                                // User cancelled - restore original values
                                restoreOriginalFormState();
                                
                                Swal.fire({
                                    icon: 'info',
                                    title: 'Changes Cancelled',
                                    text: 'All changes have been reverted to original values.',
                                    confirmButtonText: 'Okay',
                                    customClass: {
                                        container: 'swal-on-top'
                                    },
                                    didOpen: () => {
                                        const swalContainer = document.querySelector('.swal2-container');
                                        if (swalContainer) {
                                            swalContainer.style.zIndex = '99999';
                                        }
                                    }
                                });
                            }
                        });
                        return;
                    } else {
                        Swal.fire({
                            icon: 'question',
                            title: 'You don\'t have any changes made',
                            text: 'Are you sure you want to save the drafted record (highlighted in blue)?',
                            showCancelButton: true,
                            confirmButtonText: 'Yes, save it!',
                            cancelButtonText: 'Cancel',
                            customClass: {
                                container: 'swal-on-top'
                            },
                            didOpen: () => {
                                // Ensure SweetAlert appears above modal
                                const swalContainer = document.querySelector('.swal2-container');
                                if (swalContainer) {
                                    swalContainer.style.zIndex = '99999';
                                }
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {

                                // Send both edited items and quantity updates to server
                                $.ajax({
                                    url: handler,
                                    type: 'POST',
                                    data: {
                                        save_draft_records: true,
                                        so_number: $('#text_so_number').val(),
                                        partial_items: JSON.stringify(partialItems),
                                        edited_items: JSON.stringify(editedItems),
                                        added_items: JSON.stringify(addedItems),
                                        quantity_updates: JSON.stringify(quantityUpdates),
                                        quantity_addition: JSON.stringify(quantityAddition),
                                        all_items: JSON.stringify(allItems),
                                        deleteDrafts: JSON.stringify(toDeleteDrafts)
                                    },
                                    dataType: 'json',
                                    success: function (response) {
                                        if (response.status === 'success') {
                                            Swal.fire({
                                                icon: 'success',
                                                title: 'Saved Successfully',
                                                text: 'Items and quantities have been updated.',
                                                confirmButtonText: 'Okay',
                                                customClass: {
                                                    container: 'swal-on-top'
                                                },
                                                didOpen: () => {
                                                    // Ensure SweetAlert appears above modal
                                                    const swalContainer = document.querySelector('.swal2-container');
                                                    if (swalContainer) {
                                                        swalContainer.style.zIndex = '99999';
                                                    }
                                                }
                                            });

                                            $('#text_so_number').trigger('change');
                                            // Force close the modal immediately
                                            $('#drafts-modal').removeClass('in');
                                            $('.modal-backdrop').remove();
                                            $('body').removeClass('modal-open');
                                            $('#drafts-modal').hide();
                                        } else {
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Error',
                                                text: response.message || 'Failed to save changes',
                                                customClass: {
                                                    container: 'swal-on-top'
                                                },
                                                didOpen: () => {
                                                    // Ensure SweetAlert appears above modal
                                                    const swalContainer = document.querySelector('.swal2-container');
                                                    if (swalContainer) {
                                                        swalContainer.style.zIndex = '99999';
                                                    }
                                                }
                                            });
                                        }
                                    },
                                    error: function (xhr, status, error) {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Error',
                                            text: 'Error ' + xhr.status + ': ' + error,
                                            customClass: {
                                                container: 'swal-on-top'
                                            },
                                            didOpen: () => {
                                                // Ensure SweetAlert appears above modal
                                                const swalContainer = document.querySelector('.swal2-container');
                                                if (swalContainer) {
                                                    swalContainer.style.zIndex = '99999';
                                                }
                                            }
                                        });
                                    }
                                });
                            } else if (result.isDismissed && result.dismiss === Swal.DismissReason.cancel) {
                                // User cancelled - restore original values
                                restoreOriginalFormState();
                                
                                Swal.fire({
                                    icon: 'info',
                                    title: 'Saving Cancelled',
                                    text: 'All changes have been reverted to original values.',
                                    confirmButtonText: 'Okay',
                                    customClass: {
                                        container: 'swal-on-top'
                                    },
                                    didOpen: () => {
                                        const swalContainer = document.querySelector('.swal2-container');
                                        if (swalContainer) {
                                            swalContainer.style.zIndex = '99999';
                                        }
                                    }
                                });
                            }
                        });
                        return;
                    }
                });

// ****************************************************************************************************************************************************************************************

                $(document).on('click', '#reported', function() {
                    // No need to get SO number and item number
                    // Just load all missing items
                    loadMissingItems();
                    // Show the modal
                    $("#missingComponentsModal").modal('show');
                });

                // Modified function to load missing items via AJAX without parameters
                function loadMissingItems() {
                    $.ajax({
                        url: 'get_missing_items.php',
                        type: 'POST',
                        success: function (response) {
                            $("#missing-items-data").html(response);
                        },
                        error: function (xhr, status, error) {
                            $("#missing-items-data").html("<tr><td colspan='7' class='text-center'>Error loading data</td></tr>");
                            console.error("AJAX Error:", error);
                        }
                    });
                }

                function updateMissingItemsCount() {
                    $.ajax({
                        url: 'get_missing_items.php', // Update with the correct path
                        type: 'GET',
                        data: { count_only: 1 },
                        success: function (count) {
                            if (count > 0) {
                                // Update the span with the count in parentheses
                                $('#reported-count').html(' (' + count + ')');
                            } else {
                                // If no items, just show empty
                                $('#reported-count').html('');
                            }
                        },
                        error: function () {
                            console.error('Failed to fetch missing items count');
                        }
                    });
                }

                // Initial update of the count
                updateMissingItemsCount();

                $(document).on('click', '.completed-btn', function () {
                    const btn = $(this);
                    const row = btn.closest('tr');
                    const soNumber = row.data('so-number');
                    const itemNumber = row.find('td:eq(1)').text();
                    const fpft_number = row.find('td:eq(9)').text();

                    if (confirm('Are you sure you want to mark this item as completed?')) {
                        // Show loading indicator
                        btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...');
                        btn.prop('disabled', true);

                        // Send AJAX request to process the completed item
                        $.ajax({
                            url: 'process_completed_item.php',
                            type: 'POST',
                            data: {
                                so_number: soNumber,
                                item_number: itemNumber,
                                fpft_number: fpft_number
                            },
                            success: function (response) {
                                try {
                                    const result = JSON.parse(response);
                                    if (result.status === 'success') {
                                        // Remove the row with animation
                                        row.fadeOut(400, function () {
                                            $(this).remove();

                                            // If no rows left, show "No missing items" message
                                            if ($('#missing-items-data tr').length === 0) {
                                                $('#missing-items-data').html('<tr><td colspan="8" style="text-align:center;">No missing items found</td></tr>');
                                            }

                                            // Update counter in the sidebar if it exists
                                            updateMissingItemsCounter();
                                        });

                                        // Show success message
                                        showNotification('Item marked as completed successfully!', 'success');
                                    } else {
                                        // Show error message
                                        showNotification('Error: ' + result.message, 'danger');
                                        btn.html('Completed');
                                        btn.prop('disabled', false);
                                    }
                                } catch (e) {
                                    console.error('Invalid JSON response:', response);
                                    showNotification('Error processing the request', 'danger');
                                    btn.html('Completed');
                                    btn.prop('disabled', false);
                                }
                            },
                            error: function () {
                                showNotification('Server error occurred', 'danger');
                                btn.html('Completed');
                                btn.prop('disabled', false);
                            }
                        });
                    }
                });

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

    </body>
<?php
}
?>