<?php
// $base_path = '/FHM_DEL2/user/tsd/';
session_start();
include("../connection/connection.php");
require 'vendor/autoload.php';

// require_once("{$base_path}libraries/includes.php");
require_once('./tsd/libraries/includes.php');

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
                <h3>Approve Partial BOC Items</h3>
            </div>
            <div class="container-fluid">
                <div class="row-fluid">
                    <div class="span12">
                        <div class="widget-box" style="width: 100%; margin-right: 0rem;">
                            <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                                <h5>Form</h5>
                            </div>
                            <!-- SELECT SO NUMBER -->
                            <div class="widget-content">
                                <form action="" method="POST" class="form-horizontal">
                                    <div class="control-group">
                                        <div class="row-fluid">
                                            <div class="span6" style="float: left;">
                                                <label class="control-label">SELECT SO NUMBER :</label>
                                                <div class="controls">
                                                    <select name="so_number" id="text_so_number" class="span12">
                                                        <option value="">----------------------------------</option>
                                                        <?php
                                                        $sql_getSo = "SELECT DISTINCT 
                                                                        ibh.so_number, 
                                                                        COALESCE(COUNT(DISTINCT CASE WHEN ibb.current_status = 2 THEN ibb.batch END), 0) as batch_count
                                                                    FROM item_boc_header ibh
                                                                    JOIN item i ON ibh.so_number = i.so_number
                                                                    LEFT JOIN item_boc_body ibb ON ibh.id = ibb.header_id
                                                                    GROUP BY ibh.so_number
                                                                    ORDER BY 
                                                                        CASE WHEN COUNT(DISTINCT CASE WHEN ibb.current_status = 2 THEN ibb.batch END) > 0 THEN 0 ELSE 1 END,
                                                                        batch_count DESC,
                                                                        ibh.so_number ASC;";
                                                        $stmt = $con->prepare($sql_getSo);
                                                        if ($stmt) {
                                                            $stmt->execute();
                                                            $stmt->bind_result($so_number, $batch_count);
                                                            while ($stmt->fetch()) {
                                                        ?>
                                                                <option value="<?php echo $so_number; ?>">
                                                                    <?php echo $so_number; ?>
                                                                    <?php if ($batch_count > 0): ?> for approval: 
                                                                        (<?php echo $batch_count; ?>)
                                                                    <?php endif; ?>
                                                                </option>
                                                        <?php
                                                            }
                                                            $stmt->close();
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            
                                            <div class="span6" style="float: left;">
                                                <label class="control-label">APPROVED?</label>
                                                <div class="controls" style="display: flex; align-items: center; margin-top: 5px;">
                                                    <label style="margin-left: 10px;">
                                                        <input type="radio" name="is_approved" value="Yes" /> Yes
                                                    </label>
                                                    <label style="margin-left: 50px;">
                                                        <input type="radio" name="is_approved" value="No" /> No
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <div class="row-fluid">
                                            <div class="span6" style="float: left;">
                                                <label class="control-label">PROJECT NAME :</label>
                                                <div class="controls">
                                                    <span class="add-on bg_lg"></span><input type="text" id="project_name" class="span10" name="project_name" readonly />
                                                </div>
                                            </div>
                                            
                                            <div class="span6" style="float: left;">
                                                <label class="control-label">REMARKS :</label>
                                                <div class="controls">
                                                    <span class="add-on bg_lg"></span><textarea id="text_approver_remarks" class="span10" name=""></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <div class="row-fluid">
                                            <div class="span6" style="float: left;">
                                                <label class="control-label">CUSTOMER NAME :</label>
                                                <div class="controls">
                                                    <span class="add-on bg_lg"></span><input type="text" id="cust_name" class="span10" name="cust_name" readonly />
                                                </div>
                                            </div>
                                            
                                            <div class="span6" style="float: left;">
                                                <div class="controls">
                                                    <button type="submit" class="btn btn-info" id="submit"><i class="fa fa-save" style="margin-right: 5px;"></i> Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    


                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row-fluid">
                    <div class="span12">
                        <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
                                <h5>BOC Partial Items</h5>
                            </div>
                            <div class="widget-content">
                                <ul class="nav nav-tabs">
                                    <li class="active"><a href="#pendings" data-toggle="tab"><i class="icon-list" style="margin-right: 5px;"></i> Pendings</a></li>
                                    <li><a href="#toApprove" data-toggle="tab"><i class="icon-ok" style="margin-right: 5px;"></i> Approved</a></li>
                                    <li><a href="#disapproved" data-toggle="tab"><i class="icon-remove" style="margin-right: 5px;"></i> Disapproved</a></li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="pendings">
                                        <div class="table-container">
                                            <div id="pendings-table">
                                                <table class="table table-bordered table-striped" style="width: 100%;">
                                                    <thead style="position: sticky; top: 0;">
                                                        <tr>
                                                            <th
                                                                style="width: 30px; border-bottom: 5px solid #8c8c8c !important;">
                                                                <input type="checkbox" id="select-all-batches-items">
                                                            </th>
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

                                    
                                    <div class="tab-pane" id="toApprove">
                                        <div class="table-container">
                                            <div id="approved-table">
                                                <table class="table table-bordered table-striped" style="width: 100%;">
                                                    <thead style="position: sticky; top: 0;">
                                                        <tr>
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

                                    
                                    <div class="tab-pane" id="disapproved">
                                        <div class="table-container">
                                            <div id="disapproved-table">
                                                <table class="table table-bordered table-striped" style="width: 100%;">
                                                    <thead style="position: sticky; top: 0;">
                                                        <tr>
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
                                                                DISAPPROVED BY</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                DATE DISAPPROVED</th>
                                                            <th
                                                                style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">
                                                                REMARKS</th>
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

                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>

            <!-- Modal for pendings -->
            <div class="modal hide fade" id="batch-modal" tabindex="-1" role="dialog">
                <div class="modal-header">
                    <!-- <h3 class="modal-title" id="batchModalLabel">BOC BATCH</h3> -->
                    <button type="button" class="close" data-dismiss="modal">×</button>
                    <h5>SO Number : <span id="batch-so-number" style="font-weight: bold; text-decoration: underline"></span></h5>
                    <h5>Batch # : <span id="batch-batch-number" style="font-weight: bold; text-decoration: underline"></span></h5>
                </div>
                <div class="modal-body" style="max-height: 80%; overflow-y: auto; height: 1400px;">
                    <div class="table-container" style="height: 570px;">
                        <div id="pendings-info-table">
                            <table class="table table-bordered table-striped" style="width: 100%;">
                                <thead style="position: sticky; top: 0;">
                                    <tr>
                                        <th rowspan="4" style="width: 30px; border-bottom: 5px solid #8c8c8c !important; vertical-align: middle; text-align: center;">
                                            <!-- <input type="checkbox" id="select-all-per-batches-items"> -->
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

                    <div class="div">
                        <div class="control-group" style="text-align: right;">
                            <textarea name="Remarks" id="remarks_batch" style="margin-bottom: 1rem; resize: vertical; width: 20%;" placeholder="Remarks" rows="3"></textarea>
                        </div>
                        <!-- <div class="control-group" style="text-align: right;">
                            <button type="button" class="btn btn-success btn-save" id="approve" style="margin-right: 5px;"><i class="icon-ok" style="margin-right: 5px;"></i> Approve</button>
                            <button type="button" class="btn btn-danger btn-delete" id="disapproveBtn"><i class="icon-remove" style="margin-right: 5px;"></i> Disapprove</button>
                        </div> -->
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" style="background-color: #8c8c8c; color: #fff; border-radius: 5px;" data-dismiss="modal"><i class="fas fa-times"></i> Close</button>
                    <button type="button" class="btn btn-success" id="approve" style="border-radius: 5px;"><i class="icon-ok" style="margin-right: 5px;"></i> Approve</button>
                    <button type="button" class="btn btn-danger" id="disapproveBtn" style="border-radius: 5px;"><i class="fas fa-ban" style="margin-right: 5px;"></i> Disapprove</button>
                </div>
            </div>

            <!-- Modal for approved & dispproved -->
            <div class="modal hide fade" id="ad_batch-modal" tabindex="-1" role="dialog">
                <div class="modal-header">
                    <!-- <h3 class="modal-title" id="batchModalLabel">BOC BATCH</h3> -->
                    <button type="button" class="close" data-dismiss="modal">×</button>
                    <h5>SO Number : <span id="ad-so-number" style="font-weight: bold; text-decoration: underline"></span></h5>
                    <h5>Batch # : <span id="ad-batch-number" style="font-weight: bold; text-decoration: underline"></span></h5>
                </div>
                <div class="modal-body" style="max-height: 80%; overflow-y: auto; height: 1400px;">
                    <div class="table-container" style="height: 400px;">
                        <div id="approved-disapproved-info-table">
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
                    <!-- <div style="display: flex; justify-content: flex-end;">
                        <button type="button" class="btn" style="background-color: #8c8c8c; color: #fff; border-radius: 5px;" data-dismiss="modal"><i class="fas fa-times"></i> Close</button>
                    </div> -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" style="background-color: #8c8c8c; color: #fff; border-radius: 5px;" data-dismiss="modal"><i class="fas fa-times"></i> Close</button>
                </div>
            </div>
            
    <!-- JQUERY CODES -->
        <script>
            $(document).ready(function() {

                let handler = "./tsd/handler/handler.php";

                // Check if there's a stored SO number to restore after reload
                var storedSoNumber = sessionStorage.getItem('selected_so_number');
                if (storedSoNumber) {
                    $('#text_so_number').val(storedSoNumber).trigger('change');
                    // Clear the stored value after restoring
                    sessionStorage.removeItem('selected_so_number');
                }
                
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
                            console.log(response);
                            if (response.success) {
                                // alert("Success");
                                $('#project_name').val(response.project_name);
                                $('#cust_name').val(response.cust_name);
                            } 
                            else {
                                alert('Sales order not found.');
                            }

                            var pendingsTbody = $('#pendings-table tbody');
                            pendingsTbody.empty();

                            var approvedTbody = $('#approved-table tbody');
                            approvedTbody.empty();

                            var disapprovedTbody = $('#disapproved-table tbody');
                            disapprovedTbody.empty();

                            // pendings-table
                            $.ajax({
                                type: "POST",
                                url: handler,
                                data: {
                                    so_num: $("#text_so_number").val(),
                                    action: 'get_partial_batches_for_approver'
                                },
                                dataType: "json",
                                success: function (response) {
                                    if (response.length === 0) {
                                        var rowHtml = `<tr><td colspan="11" style="text-align: center; vertical-align: middle;">No Batch(es) Found to Approve</td></tr>`;
                                        pendingsTbody.append(rowHtml);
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
                                                <td style="width: 30px; text-align: center; vertical-align: middle;">
                                                    <input type="checkbox" class="item-checkbox-batch" name="item-checkbox-batch"
                                                    data-h_id="${value.boc_header_id}"
                                                    data-b_id="${value.boc_body_id}"
                                                    data-so-number="${value.so_number}"
                                                    data-batch-number="${value.final_batch}" 
                                                    data-item-id="${value.id}">
                                                </td>
                                                <td style="text-align: center; vertical-align: middle;">${value.so_number}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="type-list">${value.cust_name}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="model-list">${value.prject_name}</td>
                                                <td style="font-size: .75rem; font-weight: bold; text-align: center; vertical-align: middle;">
                                                    <button type="button" class="btn btn-info" style="color: white; text-decoration: underline;" id="generate-batch-boc" data-h_id="${value.boc_header_id}"
                                                    data-b_id="${value.boc_body_id}"
                                                    data-so-number="${value.so_number}"
                                                    data-batch-number="${value.final_batch}"><i class="fa fa-print" style="margin-right: 5px;"></i> GENERATE BOC
                                                    </button>
                                                </td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${value.prepared_by_name}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="description-list">${value.date_prepared}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${cBy}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="description-list">${cDate}</td>
                                                <td style="font-size: .75rem; font-weight: bold; text-align: center; vertical-align: middle;">
                                                    <button type="button" class="btn-warning view-batch" style="color: white; text-decoration: underline;"
                                                    data-h_id="${value.boc_header_id}"
                                                    data-b_id="${value.boc_body_id}"
                                                    data-so-number="${value.so_number}"
                                                    data-batch-number="${value.final_batch}" data-toggle="modal" data-target="#batch-modal"
                                                    onclick="$('#batch-so-number').text($(this).data('so-number')); $('#batch-batch-number').text($(this).data('batch-number'));">
                                                    <i class="fa fa-eye" style="margin-right: 5px;"></i>VIEW</button>
                                                </td>
                                                <td style="font-size: .75rem; font-weight: bold; text-align: center; vertical-align: middle;">${value.final_batch}</td>`;
                                            rowHtml += '</tr>';
                                            pendingsTbody.append(rowHtml);

                                            $(document).on('click', '.view-batch', function() {
                                                var h_id = $(this).data('h_id');
                                                var b_id = $(this).data('b_id');
                                                var so_number = $(this).data('so-number');
                                                var batch_number = $(this).data('batch-number');
                                                var status = 2;

                                                // partial batches info
                                                $.ajax({
                                                    type: "POST",
                                                    url: handler,
                                                    data: {
                                                        action: 'get_partial_batches_info_for_approver',
                                                        so_num: so_number,
                                                        batch: batch_number,
                                                        status: status
                                                    },
                                                    dataType: "json",
                                                    success: function(response) {
                                                        console.log(response);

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
                                                                    body_qty: item.body_qty || 0,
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
                                                        var pendingsInfoTbody = $('#pendings-info-table tbody');
                                                        pendingsInfoTbody.empty();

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
                                                                <td style="width: 30px; text-align: center; vertical-align: middle;">
                                                                    <input type="checkbox" class="item-checkbox-per-batch" name="item-checkbox-per-batch"
                                                                    data-item-id="${item.id}"
                                                                    data-orig-type="${item.type}"
                                                                    data-orig-model="${item.model}"
                                                                    data-orig-ord-code="${item.ord_code}"
                                                                    data-orig-description="${item.description}"
                                                                    data-orig-brand="${item.brand}"
                                                                    data-orig-remarks="${item.remarks}">
                                                                </td>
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

                                                            // // Add columns for each item number
                                                            // itemNumbers.forEach(function (itemNo) {
                                                            //     // Find the calculated qty for this item number
                                                            //     var columnValue = '';
                                                            //     var partialValue = '';
                                                            //     var initialValue = '';
                                                            //     var productValue = '';
                                                                
                                                            //     Object.values(item.items).forEach(function (itemData) {
                                                            //         if (itemData.item_no === itemNo) {
                                                            //             columnValue = itemData.calculated_qty;
                                                            //             initialValue = itemData.initial_qty;
                                                            //             partialValue = itemData.body_qty;
                                                            //             productValue = itemData.calculated_partial_qty || 0;
                                                            //         }
                                                            //     });
                                                                
                                                            //     rowHtml += `<td class="item-qty" style="text-align: center; vertical-align: middle;" data-original="${initialValue}">${columnValue}</td>`;
                                                            //     rowHtml += `<td style="background-color: #f2f2f2; text-align: center; vertical-align: middle; text-decoration: underline" title="Add partial components to this item" class="partial-qty" data-original="${columnValue === '' ? '' : partialValue}" data-item-no="${itemNo}" data-item-column="${initialValue}">${columnValue === '' ? '' : partialValue}</td>`;
                                                            // });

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
                                                                
                                                                rowHtml += `<td class="item-qty" style="text-align: center; vertical-align: middle;" data-original="${initialValue}">${columnValue}</td>`;
                                                                rowHtml += `<td style="background-color: #f2f2f2; text-align: center; vertical-align: middle;" title="Add partial components to this item" class="partial-qty" data-original="${columnValue === '' ? '' : partialValue}" data-item-no="${itemNo}" data-initial-qty="${initialValue}">${columnValue === '' ? '' : partialValue}</td>`;
                                                            });

                                                            rowHtml += '</tr>';
                                                            pendingsInfoTbody.append(rowHtml);
                                                        });

                                                        // Update header rows dynamically
                                                        var $partialThead = $('#pendings-info-table thead');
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

                            // approved-table
                            $.ajax({
                                type: "POST",
                                url: handler,
                                data: {
                                    so_num: $("#text_so_number").val(),
                                    action: 'get_approved_batches_for_approver'
                                },
                                dataType: "json",
                                success: function (response) {
                                    if (response.length === 0) {
                                        var rowHtml = `<tr><td colspan="11" style="text-align: center; vertical-align: middle;">No Approved Batch(es) Found</td></tr>`;
                                        approvedTbody.append(rowHtml);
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
                                                    <button type="button" class="btn btn-info" style="color: white; text-decoration: underline;" id="generate-approved-batch-boc" data-h_id="${value.boc_header_id}"
                                                    data-b_id="${value.boc_body_id}"
                                                    data-so-number="${value.so_number}"
                                                    data-batch-number="${value.final_batch}"><i class="fa fa-print" style="margin-right: 5px;"></i> GENERATE BOC
                                                    </button>
                                                </td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${value.prepared_by_name}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="description-list">${value.date_prepared}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${cBy}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="description-list">${cDate}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${aBy}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="description-list">${aDate}</td>
                                                <td style="font-size: .75rem; font-weight: bold; text-align: center; vertical-align: middle;">
                                                    <button type="button" class="btn-warning view-batch" style="color: white; text-decoration: underline;"
                                                    data-h_id="${value.boc_header_id}"
                                                    data-b_id="${value.boc_body_id}"
                                                    data-so-number="${value.so_number}"
                                                    data-batch-number="${value.final_batch}" data-toggle="modal" data-target="#ad_batch-modal"
                                                    onclick="$('#ad-so-number').text($(this).data('so-number')); $('#ad-batch-number').text($(this).data('batch-number'));">
                                                    <i class="fa fa-eye" style="margin-right: 5px;"></i>VIEW</button>
                                                </td>
                                                <td style="font-size: .75rem; font-weight: bold; text-align: center; vertical-align: middle;">${value.final_batch}</td>`;
                                            rowHtml += '</tr>';
                                            approvedTbody.append(rowHtml);

                                            $(document).on('click', '.view-batch', function() {
                                                var h_id = $(this).data('h_id');
                                                var b_id = $(this).data('b_id');
                                                var so_number = $(this).data('so-number');
                                                var batch_number = $(this).data('batch-number');
                                                var status = 3;

                                                // partial batches info
                                                $.ajax({
                                                    type: "POST",
                                                    url: handler,
                                                    data: {
                                                        action: 'get_partial_batches_info_for_approver',
                                                        so_num: so_number,
                                                        batch: batch_number,
                                                        status: status
                                                    },
                                                    dataType: "json",
                                                    success: function(response) {
                                                        console.log(response);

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
                                                                    body_qty: item.body_qty || 0,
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
                                                        var approvedDisapprovedInfoTbody = $('#approved-disapproved-info-table tbody');
                                                        approvedDisapprovedInfoTbody.empty();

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

                                                            // // Add columns for each item number
                                                            // itemNumbers.forEach(function (itemNo) {
                                                            //     // Find the calculated qty for this item number
                                                            //     var columnValue = '';
                                                            //     var partialValue = '';
                                                            //     var initialValue = '';
                                                            //     var productValue = '';
                                                                
                                                            //     Object.values(item.items).forEach(function (itemData) {
                                                            //         if (itemData.item_no === itemNo) {
                                                            //             columnValue = itemData.calculated_qty;
                                                            //             initialValue = itemData.initial_qty;
                                                            //             partialValue = itemData.body_qty;
                                                            //             productValue = itemData.calculated_partial_qty || 0;
                                                            //         }
                                                            //     });
                                                                
                                                            //     rowHtml += `<td class="item-qty" style="text-align: center; vertical-align: middle;" data-original="${initialValue}">${columnValue}</td>`;
                                                            //     rowHtml += `<td style="background-color: #f2f2f2; text-align: center; vertical-align: middle; text-decoration: underline" title="Add partial components to this item" class="partial-qty" data-original="${columnValue === '' ? '' : partialValue}" data-item-no="${itemNo}" data-item-column="${initialValue}">${columnValue === '' ? '' : partialValue}</td>`;
                                                            // });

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
                                                                
                                                                rowHtml += `<td class="item-qty" style="text-align: center; vertical-align: middle;" data-original="${initialValue}">${columnValue}</td>`;
                                                                rowHtml += `<td style="background-color: #f2f2f2; text-align: center; vertical-align: middle;" title="Add partial components to this item" class="partial-qty" data-original="${columnValue === '' ? '' : partialValue}" data-item-no="${itemNo}" data-initial-qty="${initialValue}">${columnValue === '' ? '' : partialValue}</td>`;
                                                            });

                                                            rowHtml += '</tr>';
                                                            approvedDisapprovedInfoTbody.append(rowHtml);
                                                        });

                                                        // Update header rows dynamically
                                                        var $partialThead = $('#approved-disapproved-info-table thead');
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

                            // disapproved-table
                            $.ajax({
                                type: "POST",
                                url: handler,
                                data: {
                                    so_num: $("#text_so_number").val(),
                                    action: 'get_disapproved_batches_for_approver'
                                },
                                dataType: "json",
                                success: function (response) {
                                    if (response.length === 0) {
                                        var rowHtml = `<tr><td colspan="11" style="text-align: center; vertical-align: middle;">No Disapproved Batch(es) Found</td></tr>`;
                                        disapprovedTbody.append(rowHtml);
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
                                                    <button type="button" class="btn btn-info" style="color: white; text-decoration: underline;" id="generate-disapproved-batch-boc" data-h_id="${value.boc_header_id}"
                                                    data-b_id="${value.boc_body_id}"
                                                    data-so-number="${value.so_number}"
                                                    data-batch-number="${value.final_batch}"><i class="fa fa-print" style="margin-right: 5px;"></i> GENERATE BOC
                                                    </button>
                                                </td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${value.prepared_by_name}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="description-list">${value.date_prepared}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${cBy}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="description-list">${cDate}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${aBy}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="description-list">${aDate}</td>
                                                <td style="text-align: center; vertical-align: middle;" contenteditable="false">${value.approver_remarks}</td>
                                                <td style="font-size: .75rem; font-weight: bold; text-align: center; vertical-align: middle;">
                                                    <button type="button" class="btn-warning view-batch" style="color: white; text-decoration: underline;"
                                                    data-h_id="${value.boc_header_id}"
                                                    data-b_id="${value.boc_body_id}"
                                                    data-so-number="${value.so_number}"
                                                    data-batch-number="${value.final_batch}" data-toggle="modal" data-target="#ad_batch-modal"
                                                    onclick="$('#ad-so-number').text($(this).data('so-number')); $('#ad-batch-number').text($(this).data('batch-number'));">
                                                    <i class="fa fa-eye" style="margin-right: 5px;"></i>VIEW</button>
                                                </td>
                                                <td style="font-size: .75rem; font-weight: bold; text-align: center; vertical-align: middle;">${value.final_batch}</td>`;
                                            rowHtml += '</tr>';
                                            disapprovedTbody.append(rowHtml);

                                            $(document).on('click', '.view-batch', function() {
                                                var h_id = $(this).data('h_id');
                                                var b_id = $(this).data('b_id');
                                                var so_number = $(this).data('so-number');
                                                var batch_number = $(this).data('batch-number');
                                                var status = 6;

                                                // partial batches info
                                                $.ajax({
                                                    type: "POST",
                                                    url: handler,
                                                    data: {
                                                        action: 'get_partial_batches_info_for_approver',
                                                        so_num: so_number,
                                                        batch: batch_number,
                                                        status: status
                                                    },
                                                    dataType: "json",
                                                    success: function(response) {
                                                        console.log(response);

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
                                                                    body_qty: item.body_qty || 0,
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
                                                        var approvedDisapprovedInfoTbody = $('#approved-disapproved-info-table tbody');
                                                        approvedDisapprovedInfoTbody.empty();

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

                                                            // // Add columns for each item number
                                                            // itemNumbers.forEach(function (itemNo) {
                                                            //     // Find the calculated qty for this item number
                                                            //     var columnValue = '';
                                                            //     var partialValue = '';
                                                            //     var initialValue = '';
                                                            //     var productValue = '';
                                                                
                                                            //     Object.values(item.items).forEach(function (itemData) {
                                                            //         if (itemData.item_no === itemNo) {
                                                            //             columnValue = itemData.calculated_qty;
                                                            //             initialValue = itemData.initial_qty;
                                                            //             partialValue = itemData.body_qty;
                                                            //             productValue = itemData.calculated_partial_qty || 0;
                                                            //         }
                                                            //     });
                                                                
                                                            //     rowHtml += `<td class="item-qty" style="text-align: center; vertical-align: middle;" data-original="${initialValue}">${columnValue}</td>`;
                                                            //     rowHtml += `<td style="background-color: #f2f2f2; text-align: center; vertical-align: middle; text-decoration: underline" title="Add partial components to this item" class="partial-qty" data-original="${columnValue === '' ? '' : partialValue}" data-item-no="${itemNo}" data-item-column="${initialValue}">${columnValue === '' ? '' : partialValue}</td>`;
                                                            // });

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

                                                            rowHtml += '</tr>';
                                                            approvedDisapprovedInfoTbody.append(rowHtml);
                                                        });

                                                        // Update header rows dynamically
                                                        var $partialThead = $('#approved-disapproved-info-table thead');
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
                        }
                    });
                });

// ****************************************************************************************************************************************************************************************

                // generate Excel button click handler for BOC Batches (pending)
                $(document).on('click', '#generate-batch-boc', function(e) {
                    e.preventDefault();
                    
                    var $clickedButton = $(this); // Reference the actual clicked button
                    
                    var $form = $('<form>', {
                        'action': './tsd/excel_files/boc_batch_pending_approverExcel.php',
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

                // generate Excel button click handler for BOC Batches (approved)
                $(document).on('click', '#generate-approved-batch-boc', function(e) {
                    e.preventDefault();
                    
                    var $clickedButton = $(this); // Reference the actual clicked button
                    
                    var $form = $('<form>', {
                        'action': './tsd/excel_files/boc_batch_approved_approverExcel.php',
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

                // generate Excel button click handler for BOC Batches (disapproved)
                $(document).on('click', '#generate-disapproved-batch-boc', function(e) {
                    e.preventDefault();
                    
                    var $clickedButton = $(this); // Reference the actual clicked button
                    
                    var $form = $('<form>', {
                        'action': './tsd/excel_files/boc_batch_disapproved_approverExcel.php',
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

                // Select/Deselect all checkboxes
                $(document).on('change', '#select-all-batches-items', function () {
                    $('.item-checkbox-batch').prop('checked', $(this).prop('checked'));
                    // alert($('.item-checkbox-batch').data('so-number') + "==" + $('.item-checkbox-batch').data('batch-number'));
                });

                // Prevent select-all checkbox from being checked when manually unchecking items
                $(document).on('change', '.item-checkbox-batch', function () {
                    var allChecked = $('.item-checkbox-batch').length === $('.item-checkbox-batch:checked').length;
                    $('#select-all-batches-items').prop('checked', allChecked);
                });

// ****************************************************************************************************************************************************************************************
                $('#approve').click(function (e) {
                    e.preventDefault();

                    var soNum = $('#batch-so-number').text().trim();
                    var remarks = $('#remarks_batch').val(); 
                    var batchNo = $('#batch-batch-number').text().trim();
                    var body_status = 3;
                    var batch_status = 2;
                    
                    var batches = [];
                    $('input[name="item-checkbox-per-batch"]:checked').each(function() {
                        batches.push({
                            itemId: $(this).data('item-id'),
                            orig_type: $(this).data('orig-type'),
                            orig_model: $(this).data('orig-model'),
                            orig_ord_code: $(this).data('orig-ord-code'),
                            orig_description: $(this).data('orig-description'),
                            orig_brand: $(this).data('orig-brand'),
                            orig_remarks: $(this).data('orig-remarks'),
                            batchNo: batchNo,
                            SoNum: soNum,
                            remarks: remarks,
                            body_status: body_status,
                            batch_status: batch_status
                        });
                    });

                    if (batches.length === 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'No Item/s Selected',
                            text: 'Please select at least one item to proceed.',
                            confirmButtonText: 'OK',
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
                        }).then(() => {
                            $('#remarks_batch').val("");
                            $('#text_so_number').trigger('change');
                            // $('#batch-modal').removeClass('in');
                            // $('.modal-backdrop').remove();
                            // $('body').removeClass('modal-open');
                            // $('#batch-modal').hide();
                        });
                        return;
                    }

                    console.log("batches:", batches);

                    // Send both edited items and quantity updates to server
                    $.ajax({
                        url: handler,
                        type: 'POST',
                        data: {
                            submit_approved_batches_items: true,
                            so_number: soNum,
                            remarks: remarks,
                            batch_number: batchNo,
                            body_status: body_status,
                            batch_status: batch_status,
                            batches: JSON.stringify(batches)
                        },
                        dataType: 'json',
                        success: function (response) {
                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Submitted Successfully',
                                    text: 'Partial Items have been approved.',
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

                                $('#remarks_batch').val("");
                                $('#text_so_number').trigger('change');
                                $('#batch-modal').removeClass('in');
                                $('.modal-backdrop').remove();
                                $('body').removeClass('modal-open');
                                $('#batch-modal').hide();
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
                $('#disapproveBtn').click(function (e) {
                    e.preventDefault();

                    var soNum = $('#batch-so-number').text().trim();
                    var remarks = $('#remarks_batch').val(); 
                    var batchNo = $('#batch-batch-number').text().trim();
                    var body_status = 6;
                    var batch_status = 5;
                    
                    var batches = [];
                    $('input[name="item-checkbox-per-batch"]:checked').each(function() {
                        batches.push({
                            itemId: $(this).data('item-id'),
                            orig_type: $(this).data('orig-type'),
                            orig_model: $(this).data('orig-model'),
                            orig_ord_code: $(this).data('orig-ord-code'),
                            orig_description: $(this).data('orig-description'),
                            orig_brand: $(this).data('orig-brand'),
                            orig_remarks: $(this).data('orig-remarks'),
                            batchNo: batchNo,
                            SoNum: soNum,
                            remarks: remarks,
                            body_status: body_status,
                            batch_status: batch_status
                        });
                    });

                    if (!remarks) {
                        Swal.fire({
                            icon: 'error',
                            title: 'No Remarks Entered',
                            text: 'Please enter remarks to proceed.',
                            confirmButtonText: 'OK',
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
                        }).then(() => {
                            $('#remarks_batch').val("");
                            $('#text_so_number').trigger('change');
                            // $('#batch-modal').removeClass('in');
                            // $('.modal-backdrop').remove();
                            // $('body').removeClass('modal-open');
                            // $('#batch-modal').hide();
                        });
                        return;
                    } else if (batches.length === 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'No Item/s Selected',
                            text: 'Please select at least one item to proceed.',
                            confirmButtonText: 'OK',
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
                        }).then(() => {
                            $('#remarks_batch').val("");
                            $('#text_so_number').trigger('change');
                            // $('#batch-modal').removeClass('in');
                            // $('.modal-backdrop').remove();
                            // $('body').removeClass('modal-open');
                            // $('#batch-modal').hide();
                        });
                        return;
                    }

                    console.log("batches:", batches);

                    // Send both edited items and quantity updates to server
                    $.ajax({
                        url: handler,
                        type: 'POST',
                        data: {
                            submit_approved_batches_items: true,
                            so_number: soNum,
                            remarks: remarks,
                            batch_number: batchNo,
                            body_status: body_status,
                            batch_status: batch_status,
                            batches: JSON.stringify(batches)
                        },
                        dataType: 'json',
                        success: function (response) {
                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Submitted Successfully',
                                    text: 'Partial Items have been disapproved.',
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

                                $('#remarks_batch').val("");
                                $('#text_so_number').trigger('change');
                                $('#batch-modal').removeClass('in');
                                $('.modal-backdrop').remove();
                                $('body').removeClass('modal-open');
                                $('#batch-modal').hide();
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
                $('#submit').click(function (e) {
                    e.preventDefault();

                    var soNum = $('#text_so_number').val();
                    var if_approved = $('input[name="is_approved"]:checked').val();
                    var remarks = $('#text_approver_remarks').val();
                    // var batch = $('input[name="item-checkbox-batch"]:checked').data('batch-number');
                    var body_status = 0;
                    var batch_status = 0;
                    var label = '';

                    if (if_approved === 'Yes') {
                        body_status = 3;
                        batch_status = 2;
                        label = 'approved';
                    } else if (if_approved === 'No') {
                        body_status = 6;
                        batch_status = 5;
                        label = 'disapproved';
                    }
                    
                    var batches = [];
                    $('input[name="item-checkbox-batch"]:checked').each(function() {
                        batches.push({
                            batchNo: $(this).data('batch-number'),
                            SoNum: soNum,
                            body_status: body_status,
                            batch_status: batch_status,
                            remarks: remarks
                        });
                    });
                    // var batch = batches.join(', ');
                    
                    // alert(soNum + "\n\n" + is_approved + "\n\n" + remarks + "\n\n" + batches);

                    if (!if_approved) {
                        Swal.fire({
                            icon: 'error',
                            title: 'No Radio Button Selected',
                            text: 'Please select a radio button to proceed.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            $('#text_so_number').trigger('change');
                            $('input[name="is_approved"]').prop('checked', false);
                            $('#text_approver_remarks').val("");
                        });
                        return;
                    } else if (if_approved && if_approved === 'No' && !remarks) {
                        Swal.fire({
                            icon: 'error',
                            title: 'No Remarks Entered',
                            text: 'Please enter remarks to proceed.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            $('#text_so_number').trigger('change');
                            $('input[name="is_approved"]').prop('checked', false);
                            $('#text_approver_remarks').val("");
                        });
                        return;
                    } else if (batches.length === 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'No Batch/es Selected',
                            text: 'Please select at least one batch to proceed.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            $('#text_so_number').trigger('change');
                            $('input[name="is_approved"]').prop('checked', false);
                            $('#text_approver_remarks').val("");
                        });
                        return;
                    }

                    console.log("batches:", batches);

                    sessionStorage.setItem('selectedSoNumber', soNum);

                    // Send both edited items and quantity updates to server
                    $.ajax({
                        url: handler,
                        type: 'POST',
                        data: {
                            submit_approved_batches: true,
                            so_number: soNum,
                            body_status: body_status,
                            batch_status: batch_status,
                            remarks: remarks,
                            batches: JSON.stringify(batches)
                        },
                        dataType: 'json',
                        success: function (response) {
                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Submitted Successfully',
                                    text: 'Partial Batches have been ' + label + '.',
                                    confirmButtonText: 'Okay'
                                }).then((result) => {
                                    location.reload();
                                });
                                    // $('#text_so_number').trigger('change');
                                    // $('input[name="is_approved"]').prop('checked', false);
                                    // $('#text_approver_remarks').val("");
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

            });

        $(document).ready(function() {
            // Check if there's a saved SO number after page reload
            var savedSoNumber = sessionStorage.getItem('selectedSoNumber');
            if (savedSoNumber) {
                console.log('Found saved SO number:', savedSoNumber); // Debug log
                
                // Set the SO number back to the input field
                $('#text_so_number').val(savedSoNumber);
                
                // Trigger the change event to load the details
                $('#text_so_number').trigger('change');
                
                // Clean up
                sessionStorage.removeItem('selectedSoNumber');
                
                // console.log('SO number has been restored and triggered'); // Debug log
            }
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