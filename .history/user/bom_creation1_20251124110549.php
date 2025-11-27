<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

require 'boc_extract_logic.php';


include("../connection/connection.php");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if($_SESSION['department']=="tsd"){
    $userId = $_SESSION['id'];

// Function to update status to "Done" if all required fields are populated
function updateStatusIfComplete($pdo, $so_number) {
    $stmt = $pdo->prepare("UPDATE item_bom_header 
                          SET status = 1 
                          WHERE so_number = :so_number 
                          AND prepared_by IS NOT NULL 
                          AND checked_by IS NOT NULL 
                          AND approved_by IS NOT NULL");
    
    $params = [
        'so_number' => $so_number
    ];
    
    $stmt->execute($params);
    $rowsAffected = $stmt->rowCount();
    
    if ($rowsAffected) {
        $stmt = $pdo->prepare("INSERT INTO material_master (so_number, material_id, source_type) 
                              SELECT :so_number, id, 'BOM' 
                              FROM item_bom_header 
                              WHERE so_number = :so_number");
        $stmt->execute($params);
    }
    
    return $rowsAffected;
}

}

$engr = $_SESSION['id'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOM Creation</title>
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

    <!-- STYLE SHEET -->
    <link rel="stylesheet" href="./tsd/csss/bom_creation.css">

    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- AG Grid --->
    <script src="https://cdn.jsdelivr.net/npm/ag-grid-community/dist/ag-grid-community.min.js"></script>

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
            <?php include("include/home.php")?>
        </div>



        <div class="text-center" style="padding-top: 1rem;">
            <h1>Create BOM</h1>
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
                                        <select name="so_number" id="so_number" class="span10">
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
                                        <span class="add-on bg_lg"></span><input type="text" id="prject_name" class="span10" name="prject_name" readonly />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">CUSTOMER NAME</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="cust_name" class="span10" name="cust_name" readonly />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">PROJECT TYPE</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="proj_type" class="span10" name="proj_type" readonly />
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
                                            <button type="submit" name="generate_excel" class="btn btn-primary btn-generate" id="generate-excel"><i class="icon-download-alt"></i> Generate BOM</button>
                                            <button type="submit" name="generate-addendum" style="display: none;" class="btn btn-primary btn-generate" id="generate-addendum"><i class="icon-download-alt"></i> Generate Addendum</button>
                                            <button type="submit" name="save" class="btn btn-success btn-save" id="save"><i class="icon-save"></i> Save</button>
                                            <!-- <button type="button" name="add_bom" class="btn btn-dark btn-add-bom" id="add_bom" data-toggle="modal" data-target="#myModal"><i class="icon-plus-sign"></i> Add BOM</button> -->
                                            <button type="submit" name="save" style="display: none;" class="btn btn-success btn-save" id="save-as-draft"><i class="icon-file-alt"></i> Save as Draft</button>
                                            <!-- <button type="button" name="reported" class="btn btn-danger" id="reported"><i class="icon-warning-sign"></i> Reported Missing Materials <span id="reported-count" style="font-weight: bold; color: black;"></span></button> -->
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="span6" id="warning-label" style="display: none; margin-top: 1rem;">
                    
            </div>
            
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
                            <h5>BOM Items</h5>
                        </div>
                        <div class="widget-content">
                            <ul class="nav nav-tabs">
                                <li class="active"><a href="#tab1" data-toggle="tab"><i class="icon-list" style="margin-right: .5rem;"></i>BOM Items</a></li>
                                <li><a href="#tab2" data-toggle="tab"><i class="icon-plus" style="margin-right: .5rem;"></i>BOM Creation</a></li>
                                <li><a href="#tab4" data-toggle="tab"><i class="icon-list-alt" style="margin-right: .5rem;"></i>BOM Batch</a></li>
                                <li><a href="#tab6" data-toggle="tab"><i class="icon-ban-circle" style="margin-right: .5rem;"></i>Rejections / Disapprovals</a></li>
                                <li><a href="#tab3" data-toggle="tab"><i class="icon-plus-sign"></i> / <i class="icon-minus-sign" style="margin-right: .5rem;"></i>Addendum Items</a></li>
                                <li><a href="#tab5" data-toggle="tab"><i class="icon-edit" style="margin-right: .5rem;"></i>Drafts</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab1">
                                    <div style="position: sticky; top: 0; z-index: 100; background-color: #F9F9F9; padding: 10px 0; margin-bottom: 0.5rem;">
                                        <div style="display: flex; justify-content: space-between; align-items: center;">
                                            <!-- Left side: Display buttons -->
                                            <div style="display: flex; gap: 5px; align-items: center;">
                                                <button type="button" class="btn btn-default" id="display-all" style="display: none; border-top-left-radius: 4px; border-bottom-left-radius: 4px;">Display All</button>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" id="display" style="display: none; margin-left: -5px; border-top-right-radius: 4px; border-bottom-right-radius: 4px;">
                                                        Display
                                                        <span class="caret"></span>
                                                    </button>
                                                    <ul class="dropdown-menu" aria-labelledby="display">
                                                        <li><label class="dropdown-item-checkbox">
                                                            <input type="checkbox" id="display-action" data-column="action" checked> Action
                                                        </label></li>
                                                        <li><label class="dropdown-item-checkbox">
                                                            <input type="checkbox" id="display-no" data-column="no" checked> No.
                                                        </label></li>
                                                        <li><label class="dropdown-item-checkbox">
                                                            <input type="checkbox" id="display-type" data-column="type" checked> Type
                                                        </label></li>
                                                        <li><label class="dropdown-item-checkbox">
                                                            <input type="checkbox" id="display-model" data-column="model" checked> Model
                                                        </label></li>
                                                        <li><label class="dropdown-item-checkbox">
                                                            <input type="checkbox" id="display-order-code" data-column="order-code" checked> Order Code
                                                        </label></li>
                                                        <li><label class="dropdown-item-checkbox">
                                                            <input type="checkbox" id="display-description" data-column="description" checked> Description
                                                        </label></li>
                                                        <li><label class="dropdown-item-checkbox">
                                                            <input type="checkbox" id="display-brand" data-column="brand" checked> Brand
                                                        </label></li>
                                                        <li><label class="dropdown-item-checkbox">
                                                            <input type="checkbox" id="display-item" data-column="item" checked> Item #
                                                        </label></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            
                                            <!-- Right side: Search input -->
                                            <div>
                                                <input type="text" id="searchInput" placeholder="Search..." style="width: 20rem; margin-top: 10px; padding: 6px 12px; border: 1px solid #ccc; border-radius: 4px;">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Scrollable table container -->
                                    <div class="table-container" style="overflow-x: auto; overflow-y: visible;">
                                        <div>
                                            <table class="tg table table-bordered table-striped" style="width: 100%;" id="bom-itemss-table">
                                                <thead style="position: sticky; top: 0;">
                                                    <tr>
                                                        <td class="tg-wa1i" rowspan="3" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 0; z-index: 10;">Action</td>
                                                        <td class="tg-wa1i" rowspan="3" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 161.5px; z-index: 10;">No.</td>
                                                        <td class="tg-wa1i" rowspan="3" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 323px; z-index: 10;">Symbol / Type</td>
                                                        <td class="tg-wa1i" rowspan="3" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 484px; z-index: 10;">Ordering Code</td>
                                                        <td class="tg-wa1i" colspan="6" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; position: sticky; left: 645px; z-index: 10;">Description</td>
                                                        <td class="tg-wa1i" rowspan="3" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 1612.5px; z-index: 10;">Ordering Unit</td>
                                                        <td class="tg-wa1i" style="text-align: center; vertical-align: middle; background-color: #fff; font-weight: bold; border-right: 5px solid #8c8c8c !important; position: sticky; left: 1774px; z-index: 10;">Item #</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="tg-wa1i" rowspan="2" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 645px; z-index: 10;">Description</td>
                                                        <td class="tg-wa1i" rowspan="2" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 806px; z-index: 10;">Ampacity</td>
                                                        <td class="tg-wa1i" rowspan="2" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 967px; z-index: 10;">Wire Size (mm2)</td>
                                                        <td class="tg-wa1i" rowspan="2" style="text-align: center; vertical-align: middle; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 1129px; z-index: 10;">Selection</td>
                                                        <td class="tg-wa1i" rowspan="2" style="text-align: center; vertical-align: middle; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 1290px; z-index: 10;">Lugs</td>
                                                        <td class="tg-wa1i" rowspan="2" style="text-align: center; vertical-align: middle; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 1451.5px; z-index: 10;">Grounds (mm2)</td>
                                                        <td class="tg-wa1i" style="text-align: center; vertical-align: middle; font-weight:bold; background-color: #fff; border-right: 5px solid #8c8c8c !important; position: sticky; left: 1774px; z-index: 10;"><span>QTY</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="tg-wa1i" style="text-align: center; vertical-align: middle; background-color: #daeef3; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; border-right: 5px solid #8c8c8c !important; position: sticky; left: 1774px; z-index: 10;">Total</td>
                                                    </tr>
                                                </thead>
                                                <tbody id="bom-items-table-body">
                                                    <!-- Rows will be added via AJAX -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Pagination OUTSIDE table-container to prevent clipping -->
                                    <div id="pagination-container" style="display: ;">
                                        <div id="pagination" style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px; padding: 10px; background-color: #f5f5f5; border: 1px solid #ddd; border-radius: 4px; clear: both;">
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <button onclick="changePage(-1)" class="btn btn-default" style="min-width: 80px;">Previous</button>
                                                <span id="pageInfo" style="margin: 0 15px; white-space: nowrap; font-weight: 500;"></span>
                                                <button onclick="changePage(1)" class="btn btn-default" style="min-width: 80px;">Next</button>
                                            </div>
                                            
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <label for="rowsPerPageSelect" style="margin: 0; white-space: nowrap; font-weight: 500;">Rows per page:</label>
                                                <select id="rowsPerPageSelect" class="form-control" style="width: 80px; height: 34px; padding: 6px 12px; font-size: 14px; cursor: pointer; display: inline-block;">
                                                    <option value="5">5</option>
                                                    <option value="10" selected>10</option>
                                                    <option value="25">25</option>
                                                    <option value="50">50</option>
                                                    <option value="100">100</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="tab-pane" id="tab2">
                                    <!-- Fixed header with buttons - stays in place during scroll -->
                                    <div style="position: sticky; top: 0; z-index: 100; background-color: #F9F9F9; padding: 10px 0; margin-bottom: 0.5rem;">
                                        <div style="display: flex; justify-content: space-between; align-items: center;">
                                            <div style="display: flex; gap: 5px;">
                                                <button type="button" class="btn btn-default" id="display-all-partial" style="display: none; border-top-left-radius: 4px; border-bottom-left-radius: 4px;">Display All</button>
                                                <div class="btn-group-partial">
                                                    <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" id="display-partial" style="display: none; margin-left: -5px; border-top-right-radius: 4px; border-bottom-right-radius: 4px;">
                                                        Display
                                                        <span class="caret-partial"></span>
                                                    </button>
                                                    <ul class="dropdown-menu-partial" aria-labelledby="display">
                                                        <li><label class="dropdown-item-checkbox-partial">
                                                            <input type="checkbox" id="display-action-partial" data-column="action-partial" checked> Action
                                                        </label></li>
                                                        <li><label class="dropdown-item-checkbox-partial">
                                                            <input type="checkbox" id="display-no-partial" data-column="no-partial" checked> No.
                                                        </label></li>
                                                        <li><label class="dropdown-item-checkbox-partial">
                                                            <input type="checkbox" id="display-type-partial" data-column="type-partial" checked> Type
                                                        </label></li>
                                                        <li><label class="dropdown-item-checkbox-partial">
                                                            <input type="checkbox" id="display-model-partial" data-column="model-partial" checked> Model
                                                        </label></li>
                                                        <li><label class="dropdown-item-checkbox-partial">
                                                            <input type="checkbox" id="display-order-code-partial" data-column="order-code-partial" checked> Order Code
                                                        </label></li>
                                                        <li><label class="dropdown-item-checkbox-partial">
                                                            <input type="checkbox" id="display-description-partial" data-column="description-partial" checked> Description
                                                        </label></li>
                                                        <li><label class="dropdown-item-checkbox-partial">
                                                            <input type="checkbox" id="display-brand-partial" data-column="brand-partial" checked> Brand
                                                        </label></li>
                                                        <li><label class="dropdown-item-checkbox-partial">
                                                            <input type="checkbox" id="display-partial-partial" data-column="partial-partial" checked> Partial
                                                        </label></li>
                                                        <li><label class="dropdown-item-checkbox-partial">
                                                            <input type="checkbox" id="display-remaining-partial" data-column="remaining-partial" checked> Remaining
                                                        </label></li>
                                                        <li><label class="dropdown-item-checkbox-partial">
                                                            <input type="checkbox" id="display-remarks-partial" data-column="remarks-partial" checked> Remarks
                                                        </label></li>
                                                        <li><label class="dropdown-item-checkbox-partial">
                                                            <input type="checkbox" id="display-item-partial" data-column="item-partial" checked> Item #
                                                        </label></li>
                                                    </ul>
                                                </div>
                                            </div>

                                            <!-- Right side: Search input and Complete All button -->
                                            <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 10px;">
                                                <input type="text" id="searchInput" placeholder="Search..." style="width: 20rem; padding: 6px 12px; border: 1px solid #ccc; border-radius: 4px;">
                                                
                                                <button type="button" class="btn btn-success" id="complete-all" style="display: none; border-radius: 4px; white-space: nowrap;">
                                                    <i class="fas fa-check-double" style="margin-right: 5px;"></i>Complete All
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Scrollable table container -->
                                    <div class="table-container" style="overflow-x: auto; overflow-y: visible;">
                                        <div id="div">
                                            <table class="tg table table-bordered table-striped" style="width: 100%;" id="p-items-table">
                                                <thead style="position: sticky; top: 0;">
                                                    <tr>
                                                        <td class="tg-wa1i" rowspan="4" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 0; z-index: 10;">
                                                            <input type="checkbox" id="select-all-partial">
                                                        </td>
                                                        <td class="tg-wa1i" rowspan="4" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 161.5px; z-index: 10;">No.</td>
                                                        <td class="tg-wa1i" rowspan="4" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 323px; z-index: 10;">Symbol / Type</td>
                                                        <td class="tg-wa1i" rowspan="4" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 484px; z-index: 10;">Ordering Code</td>
                                                        <td class="tg-wa1i" colspan="6" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; position: sticky; left: 645px; z-index: 10;">Description</td>
                                                        <td class="tg-wa1i" rowspan="4" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 1612.5px; z-index: 10;">Ordering Unit</td>
                                                        <td class="tg-wa1i" style="text-align: center; vertical-align: middle; background-color: #fff; font-weight: bold; border-right: 5px solid #8c8c8c !important; position: sticky; left: 1774px; z-index: 10;">Item #</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="tg-wa1i" rowspan="3" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 645px; z-index: 10;">Description</td>
                                                        <td class="tg-wa1i" rowspan="3" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 806px; z-index: 10;">Ampacity</td>
                                                        <td class="tg-wa1i" rowspan="3" style="text-align: center; vertical-align: middle; background-color: #fff; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 967px; z-index: 10;">Wire Size (mm2)</td>
                                                        <td class="tg-wa1i" rowspan="3" style="text-align: center; vertical-align: middle; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 1129px; z-index: 10;">Selection</td>
                                                        <td class="tg-wa1i" rowspan="3" style="text-align: center; vertical-align: middle; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 1290px; z-index: 10;">Lugs</td>
                                                        <td class="tg-wa1i" rowspan="3" style="text-align: center; vertical-align: middle; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; position: sticky; left: 1451.5px; z-index: 10;">Grounds (mm2)</td>
                                                        <td class="tg-wa1i" style="text-align: center; vertical-align: middle; font-weight:bold; background-color: #fff; border-right: 5px solid #8c8c8c !important; position: sticky; left: 1774px; z-index: 10;"><span>QTY</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="tg-wa1i" rowspan="2" style="text-align: center; vertical-align: middle; background-color: #daeef3; font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important; border-right: 5px solid #8c8c8c !important; position: sticky; left: 1774px; z-index: 10;">Total</td>
                                                    </tr>
                                                </thead>
                                                <tbody id="bom-itemss-table-body">
                                                    <!-- Rows will be added via AJAX -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Pagination OUTSIDE table-container to prevent clipping
                                    <div id="pagination-container" style="display: ;">
                                        <div id="pagination" style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px; padding: 10px; background-color: #f5f5f5; border: 1px solid #ddd; border-radius: 4px; clear: both;">
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <button onclick="changePage(-1)" class="btn btn-default" style="min-width: 80px;">Previous</button>
                                                <span id="pageInfo" style="margin: 0 15px; white-space: nowrap; font-weight: 500;"></span>
                                                <button onclick="changePage(1)" class="btn btn-default" style="min-width: 80px;">Next</button>
                                            </div>
                                            
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <label for="rowsPerPageSelect" style="margin: 0; white-space: nowrap; font-weight: 500;">Rows per page:</label>
                                                <select id="rowsPerPageSelect" class="form-control" style="width: 80px; height: 34px; padding: 6px 12px; font-size: 14px; cursor: pointer; display: inline-block;">
                                                    <option value="5">5</option>
                                                    <option value="10" selected>10</option>
                                                    <option value="25">25</option>
                                                    <option value="50">50</option>
                                                    <option value="100">100</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div> -->
                                </div>

                                <div class="tab-pane" id="tab3">
                                    <div class="table-container">
                                        <div id="bom-addendum-items-table">
                                            <table class="table table-bordered table-striped" style="width: 100%;">
                                                <thead style="position: sticky; top: 0;">
                                                    <tr>
                                                        <th rowspan="3" style="width: 30px; border-bottom: 5px solid #8c8c8c !important;">
                                                            <input type="checkbox" id="select-all-bom-addendum-items">
                                                        </th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">NO.</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">SYMBOL</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">ORDERING CODE</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">DESCRIPTION</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">ORDERING UNIT</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">ADDITIVE/DEDUCTIVE</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">TOTAL (NEW)</th>
                                                        <!-- Modified column header -->
                                                        <th style="font-size: .75rem; font-weight: bold;">ITEM #</th>
                                                    </tr>
                                                    <tr>
                                                        <th style="font-size: .75rem; font-weight: bold; position: sticky; left: 1200px; z-index: 1; border-right: 5px solid #8c8c8c !important;">QTY</th>
                                                    </tr>
                                                    <tr>
                                                        <th style="font-size: .75rem; font-weight: bold; position: sticky; left: 1200px; z-index: 1; border-right: 5px solid #8c8c8c !important; background-color: #daeef3; border-bottom: 5px solid #8c8c8c !important;">TOTAL (OLD)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Rows will be added via AJAX -->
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
    </div>

    <!-- Modal
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="true" data-keyboard="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="myModalLabel">Add BOM</h4>
                </div>
                <div class="modal-body">
                    <form method="post">
                        <div class="control-group">
                            <label class="control-label">BOM NAME</label>
                            <div class="controls">
                                <span class="add-on bg_lg"></span><input type="text" id="bom_name" class="span10" name="bom_name" />
                            </div>
                        </div>
                        <div class="control-group">
                            <label class="control-label">BOM DESCRIPTION</label>
                            <div class="controls">
                                <span class="add-on bg_lg"></span><input type="text" id="bom_desc" class="span10" name="bom_desc" />
                            </div>
                        </div>
                        <div class="control-group">
                            <label class="control-label">BOM QUANTITY</label>
                            <div class="controls">
                                <span class="add-on bg_lg"></span><input type="number" id="bom_qty" class="span10" name="bom_qty" />
                            </div>
                        </div>
                        <div class="control-group">
                            <label class="control-label">BOM UNIT</label>
                            <div class="controls">
                                <span class="add-on bg_lg"></span><input type="text" id="bom_unit" class="span10" name="bom_unit" />
                            </div>
                        </div>
                        <div class="control-group">
                            <div class="controls" style="text-align: center; margin: 1rem;">
                                <button type="submit" name="add_bom" class="btn btn-success btn-save"><i class="icon-save"></i> Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> -->


    <script>

        let currentPage = 1;
        let rowsPerPage = 5; // Number of rows per page (now variable)
        let allTableRows = []; // Array to store actual DOM row elements
        let isRowProcessingInitialized = false; // Flag to track if we've initialized row processing
        let dropdownInitialized = false; // Flag to prevent multiple initializations

        // Initialize table data from HTML - store the actual row elements
        document.addEventListener('DOMContentLoaded', () => {
            const tableBody = document.getElementById('bom-items-table-body');
            allTableRows = Array.from(tableBody.children);
            renderTable();
            
            // Add event listener for rows per page dropdown
            setupRowsPerPageDropdown();
        });

        // Function to setup rows per page dropdown - simplified and more reliable
        function setupRowsPerPageDropdown() {
            // Only initialize once unless forced
            if (dropdownInitialized) {
                return;
            }
            
            const rowsPerPageSelect = document.getElementById('rowsPerPageSelect');
            if (!rowsPerPageSelect) {
                console.error('rowsPerPageSelect element not found');
                return;
            }
            
            // Simple direct event listener
            rowsPerPageSelect.onchange = function() {
                const newValue = parseInt(this.value);
                if (!isNaN(newValue) && newValue > 0) {
                    rowsPerPage = newValue;
                    currentPage = 1;
                    console.log('Rows per page changed to:', rowsPerPage);
                    renderTable();
                }
            };
            
            dropdownInitialized = true;
            console.log('Dropdown initialized successfully');
        }

        // Force re-initialization of dropdown (call this if needed)
        function reinitializeDropdown() {
            dropdownInitialized = false;
            setupRowsPerPageDropdown();
        }

        // Helper function to get cell value (handles inputs, textareas, and text content)
        function getCellValue(cell) {
            const input = cell.querySelector('input');
            const textarea = cell.querySelector('textarea');
            
            if (input) {
                return input.value || '';
            } else if (textarea) {
                return textarea.value || '';
            } else {
                return cell.textContent || '';
            }
        }

        // Search function
        document.getElementById('searchInput').addEventListener('keyup', function() {
            currentPage = 1; // Reset to first page on search
            renderTable();
        });

        // Sort function
        function sortTable(columnIndex) {
            // Get current sort direction by checking first two rows
            let isAscending = true;
            if (allTableRows.length > 1) {
                const val1 = getCellValue(allTableRows[0].children[columnIndex]).trim();
                const val2 = getCellValue(allTableRows[1].children[columnIndex]).trim();
                isAscending = val1 <= val2;
            }
            
            allTableRows.sort((rowA, rowB) => {
                const valA = getCellValue(rowA.children[columnIndex]).trim();
                const valB = getCellValue(rowB.children[columnIndex]).trim();
                
                // Try to parse as numbers
                const numA = parseFloat(valA);
                const numB = parseFloat(valB);
                
                if (!isNaN(numA) && !isNaN(numB)) {
                    return isAscending ? numB - numA : numA - numB;
                } else {
                    if (isAscending) {
                        return valB.localeCompare(valA);
                    } else {
                        return valA.localeCompare(valB);
                    }
                }
            });
            
            currentPage = 1; // Reset to first page on sort
            renderTable();
        }

        // Pagination function
        function changePage(direction) {
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            const filteredRows = allTableRows.filter(row => {
                const rowText = Array.from(row.children).map(cell => getCellValue(cell)).join(' ').toLowerCase();
                return rowText.includes(searchInput);
            });
            
            const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
            currentPage += direction;
            if (currentPage < 1) currentPage = 1;
            if (currentPage > totalPages) currentPage = totalPages;
            renderTable();
        }

        // Render table based on current state (search, sort, pagination)
        function renderTable() {
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            
            // Filter rows based on search
            const filteredRows = allTableRows.filter(row => {
                const rowText = Array.from(row.children).map(cell => getCellValue(cell)).join(' ').toLowerCase();
                return rowText.includes(searchInput);
            });

            const startIndex = (currentPage - 1) * rowsPerPage;
            const endIndex = startIndex + rowsPerPage;
            const paginatedRows = filteredRows.slice(startIndex, endIndex);

            const tableBody = document.getElementById('bom-items-table-body');
            tableBody.innerHTML = '';
            
            // Append the actual DOM elements (preserves all styling, inputs, and event handlers)
            paginatedRows.forEach(row => {
                tableBody.appendChild(row);
            });

            // Update pagination info
            const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
            const totalRows = filteredRows.length;
            const startRow = filteredRows.length > 0 ? startIndex + 1 : 0;
            const endRow = Math.min(endIndex, totalRows);
            
            document.getElementById('pageInfo').textContent = `Page ${currentPage} of ${totalPages || 1}`;
            
            // Update the showing info
            const showingInfo = document.getElementById('showingInfo');
            if (showingInfo) {
                showingInfo.textContent = `Showing ${startRow} to ${endRow} of ${totalRows} entries`;
            }
            
            // Re-apply row formatting if jQuery processing has been initialized
            if (isRowProcessingInitialized && typeof window.applyRowFormatting === 'function') {
                window.applyRowFormatting();
            }
            
            // Ensure dropdown value is set correctly
            const rowsPerPageSelect = document.getElementById('rowsPerPageSelect');
            if (rowsPerPageSelect && rowsPerPageSelect.value != rowsPerPage) {
                rowsPerPageSelect.value = rowsPerPage;
            }
        }

        // This function will be called by your jQuery code to signal that row processing is ready
        window.initializeRowProcessing = function() {
            isRowProcessingInitialized = true;
        };
        
        $(document).ready(function() {

            let handler = "./tsd/handler/handler.php";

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

            // for checked by and approved by
            var so_number = $('#so_number').val();
            $('input[name="so_number"]').val(so_number);
            
            // Update the hidden field when the dropdown changes
            $('#so_number').change(function() {
                var so_number = $(this).val();
                $('input[name="so_number"]').val(so_number);
            });

            // Helper function to format description
            function formatDescription(description) {
                return description ? description : '';
            }

            // Handle SO number change
            $('#so_number').change(function() {
                const soNumber = $(this).val();

                $('#display-all').show();
                $('#display').show();

                $('#display-all-partial').show();
                $('#display-partial').show();
                $('#complete-all').show();
                
                if (soNumber && soNumber !== 'Select Sales Order') {
                    // Get project and customer details
                    $.ajax({
                        type: "POST",
                        url: handler,
                        data: {
                            so_number: soNumber,
                            bom_get_details: true
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.success && response.so_number) {
                                $('#prject_name').val(response.so_number.prject_name);
                                $('#cust_name').val(response.so_number.cust_name);
                                $('#proj_type').val(response.so_number.project_type === 1 ? 'JAPANESE' : response.so_number.project_type === 2 ? 'COMMERCIAL' : '');
                            }

                            var bomTbody = $('#bom-itemss-table tbody');
                            bomTbody.empty();

                            var partialTbody = $('#p-items-table tbody');
                            partialTbody.empty();

                            // Process Addendum Items (tab3)
                            var addendumTbody = $('#tab3 tbody');
                            addendumTbody.empty();

                            // Process items only if available
                            if (response.items && response.items.length > 0) {
                                var panelNames = [];
                                var itemNumbers = [];
                                var itemPanelMap = {};
                                var matrix = {};
                                var addendumData = response.addendums || {};

                                // First pass: collect and organize data
                                response.items.forEach(function(item) {
                                    var key = item.type + '|' + 
                                            item.model + '|' + 
                                            item.ord_code + '|' +
                                            item.description + '|' + 
                                            item.brand + '|' +
                                            item.boc_remarks + '|' +
                                            item.so_number + '|' +
                                            item.prject_name + '|' +
                                            item.cust_name + '|' +
                                            item.current_status + '|' +
                                            item.bom_symbol + '|' +
                                            item.ampacity + '|' +
                                            item.wire_size + '|' +
                                            item.lugs + '|' +
                                            item.lugs_type + '|' +
                                            item.ground;
                                    
                                    // Initialize matrix entry if not exists
                                    if (!matrix[key]) {
                                        matrix[key] = {
                                            id: item.id,
                                            qty: item.bom_qty,
                                            item_qty: item.qty,
                                            partial: 0,
                                            type: item.type,
                                            model: item.model,
                                            ord_code: item.ord_code,
                                            description: item.description,
                                            brand: item.brand,
                                            remarks: item.boc_remarks,
                                            so_number: item.so_number,
                                            project_name: item.prject_name,
                                            cust_name: item.cust_name,
                                            current_status: item.current_status,
                                            unit_of_pcs: item.ordering_unit,
                                            prod_line: item.prod_line,
                                            bom_symbol: item.bom_symbol,
                                            amp_id: item.amp_id,
                                            ampacity: item.ampacity,
                                            wire_size: item.wire_size,
                                            lugs: item.lugs,
                                            lugs_type: item.lugs_type,
                                            pole_multiplier: item.pole_multiplier,
                                            ground_multiplier: item.ground_multiplier,
                                            wire_size_multiplier: item.w_multiplier,
                                            mechanical_lugs: item.mechanical_lugs,
                                            crimping_lugs: item.crimping_lugs,
                                            ground: item.ground,
                                            items: {},
                                            panels: {}
                                        };
                                    }

                                    matrix[key].partial += item.comp_partial_qty;

                                    // Track unique item numbers and panel names
                                    if (!itemNumbers.includes(item.item_number)) {
                                        itemNumbers.push(item.item_number);
                                        itemPanelMap[item.item_number] = item.panel_name;
                                    }
                                    if (!panelNames.includes(item.panel_name)) {
                                        panelNames.push(item.panel_name);
                                    }

                                    // Replace the section where you store items in matrix and calculate quantities
                                    var itemPanelKey = item.item_number + '|' + item.panel_name;

                                    if (!matrix[key].items[itemPanelKey]) {
                                        matrix[key].items[itemPanelKey] = {
                                            item_no: item.item_number,
                                            qty: parseFloat(item.bom_qty) || 0,  // This is bom_qty (stays the same)
                                            panel: item.panel_name,
                                            initial_qty: 0,  // Will accumulate adjusted qty values
                                            comp_partial_qty: 0,  // Will accumulate adjusted partial values
                                            grouped_items: [item]
                                        };
                                        
                                        // Store the original quantity from latest addendum if available
                                        if (addendumData[item.id]) {
                                            matrix[key].items[itemPanelKey].orig_qty = parseFloat(addendumData[item.id].bom_orig_qty) || 0;
                                            matrix[key].items[itemPanelKey].diff_qty = parseFloat(addendumData[item.id].bom_dif_qty) || 0;
                                        } else {
                                            matrix[key].items[itemPanelKey].orig_qty = parseFloat(item.qty) || 0;
                                            matrix[key].items[itemPanelKey].diff_qty = 0;
                                        }
                                    } else {
                                        matrix[key].items[itemPanelKey].grouped_items.push(item);
                                        
                                        // Update with addendum data if available
                                        if (addendumData[item.id]) {
                                            matrix[key].items[itemPanelKey].orig_qty = 
                                                (parseFloat(matrix[key].items[itemPanelKey].orig_qty) || 0) + (parseFloat(addendumData[item.id].bom_orig_qty) || 0);
                                            matrix[key].items[itemPanelKey].diff_qty = 
                                                (parseFloat(matrix[key].items[itemPanelKey].diff_qty) || 0) + (parseFloat(addendumData[item.id].bom_dif_qty) || 0);
                                        } else {
                                            matrix[key].items[itemPanelKey].orig_qty = 
                                                (parseFloat(matrix[key].items[itemPanelKey].orig_qty) || 0) + (parseFloat(item.qty) || 0);
                                        }
                                    }

                                    // Get values from current item
                                    var itemQty = parseFloat(item.qty) || 0;  // This is qty from database
                                    var itemCompPartial = parseFloat(item.comp_partial_qty) || 0;
                                    var lugsType = item.lugs_type;
                                    var poleMultiplier = parseFloat(item.pole_multiplier);
                                    var groundMultiplier = parseFloat(item.ground_multiplier);
                                    var lugs_multiplier = parseFloat(item.w_multiplier);
                                    var mlugs = parseFloat(item.mechanical_lugs_multiplier);

                                    // Apply multiplier to qty based on lugs_type
                                    var adjustedQty = itemQty;
                                    var adjustedPartial = itemCompPartial;

                                    if (lugsType === 'CL') {
                                        // For CL type: qty * pole_multiplier
                                        adjustedQty = itemQty * poleMultiplier;
                                        adjustedQty = adjustedQty * lugs_multiplier;
                                        adjustedPartial = itemCompPartial * poleMultiplier;
                                        adjustedPartial = adjustedPartial * lugs_multiplier;

                                        // adjustedQty = poleMultiplier * lugs_multiplier;
                                        // adjustedPartial = poleMultiplier * lugs_multiplier;
                                    } else if (lugsType === 'GL') {
                                        if (item.lugs === 'A-90') {
                                            // For A-90 lugs under GL type: qty * 1
                                            adjustedQty = itemQty * 1;
                                            adjustedQty = adjustedQty * mlugs;
                                            adjustedPartial = itemCompPartial * 1;
                                            adjustedPartial = adjustedPartial * mlugs;
                                        } else {
                                            // For GL type: qty * ground_multiplier
                                            adjustedQty = itemQty * groundMultiplier;
                                            adjustedQty = adjustedQty * lugs_multiplier;
                                            adjustedPartial = itemCompPartial * groundMultiplier;
                                            adjustedPartial = adjustedPartial * lugs_multiplier;

                                            // adjustedQty = groundMultiplier * lugs_multiplier;
                                            // adjustedPartial = groundMultiplier * lugs_multiplier;
                                        }
                                    }

                                    // Accumulate the adjusted quantities
                                    matrix[key].items[itemPanelKey].initial_qty += adjustedQty;
                                    matrix[key].items[itemPanelKey].comp_partial_qty += adjustedPartial;

                                    // Calculate final quantity: (accumulated adjusted qty) * bom_qty
                                    var bomQty = parseFloat(matrix[key].items[itemPanelKey].qty) || 0;
                                    matrix[key].items[itemPanelKey].calculated_qty = matrix[key].items[itemPanelKey].initial_qty * bomQty;
                                    matrix[key].items[itemPanelKey].calculated_partial_qty = matrix[key].items[itemPanelKey].comp_partial_qty * bomQty;

                                    // Update panel totals with new calculated quantity
                                    matrix[key].panels[item.panel_name] = matrix[key].items[itemPanelKey].calculated_qty;

                                    // Update panel totals with accumulated comp_partial_qty
                                    matrix[key].panels[item.boc_panel_name + '_comp_partial'] = matrix[key].items[itemPanelKey].calculated_partial_qty;
                                });

                                // Sort item numbers numerically
                                itemNumbers.sort(function(a, b) {
                                    return parseInt(a) - parseInt(b);
                                });

                                // Sort matrix items by lugs
                                // var sortedMatrix = Object.values(matrix).sort(function(a, b) {
                                //     // Check if description is 'A-90' (bottom priority)
                                //     const aIsA90 = a.description === 'A-90';
                                //     const bIsA90 = b.description === 'A-90';
                                    
                                //     // Check if description starts with a number
                                //     const aStartsWithNumber = /^\d/.test(a.description);
                                //     const bStartsWithNumber = /^\d/.test(b.description);
                                    
                                //     // Check if descriptions start with 'GL' OR end with 'Grounds'
                                //     const aIsGL = a.description.endsWith('Grounds');
                                //     const bIsGL = b.description.endsWith('Grounds');
                                    
                                //     // Extract lug numbers for SC pattern lugs (e.g., SC16-8 -> [16, 8])
                                //     const aLugMatch = a.lugs ? a.lugs.match(/^SC(\d+)-(\d+)/) : null;
                                //     const bLugMatch = b.lugs ? b.lugs.match(/^SC(\d+)-(\d+)/) : null;
                                    
                                //     // PRIORITY 1: A-90 descriptions always go to the bottom
                                //     if (aIsA90 && bIsA90) {
                                //         return 0; // Both are A-90, maintain order
                                //     }
                                //     if (aIsA90) {
                                //         return 1; // a is A-90, push to bottom
                                //     }
                                //     if (bIsA90) {
                                //         return -1; // b is A-90, push to bottom
                                //     }
                                    
                                //     // PRIORITY 2: GL items or items ending with 'Grounds' go near the bottom (but above A-90)
                                //     if (aIsGL && bIsGL) {
                                //         // Both are GL/Grounds items - sort by lug number if available
                                //         if (aLugMatch && bLugMatch) {
                                //             const aFirst = parseInt(aLugMatch[1]);
                                //             const aSecond = parseInt(aLugMatch[2]);
                                //             const bFirst = parseInt(bLugMatch[1]);
                                //             const bSecond = parseInt(bLugMatch[2]);
                                            
                                //             // Compare first number, if equal compare second number
                                //             if (aFirst !== bFirst) {
                                //                 return bFirst - aFirst; // Descending
                                //             }
                                //             return bSecond - aSecond; // Descending on second number
                                //         } else if (aLugMatch) {
                                //             return -1;
                                //         } else if (bLugMatch) {
                                //             return 1;
                                //         }
                                //         // If neither has SC pattern, sort by description
                                //         return a.description.localeCompare(b.description);
                                //     }
                                //     if (aIsGL) {
                                //         return 1; // a is GL/Grounds, push down
                                //     }
                                //     if (bIsGL) {
                                //         return -1; // b is GL/Grounds, push down
                                //     }
                                    
                                //     // PRIORITY 3: Non-number descriptions (like 'Surface Mounted') go to the top
                                //     if (!aStartsWithNumber && !bStartsWithNumber) {
                                //         // Both don't start with numbers - sort alphabetically
                                //         return a.description.localeCompare(b.description);
                                //     }
                                //     if (!aStartsWithNumber) {
                                //         return -1; // a doesn't start with number, push to top
                                //     }
                                //     if (!bStartsWithNumber) {
                                //         return 1; // b doesn't start with number, push to top
                                //     }
                                    
                                //     // PRIORITY 4: Descriptions that start with numbers - sort by lug number if available
                                //     if (aLugMatch && bLugMatch) {
                                //         const aFirst = parseInt(aLugMatch[1]);
                                //         const aSecond = parseInt(aLugMatch[2]);
                                //         const bFirst = parseInt(bLugMatch[1]);
                                //         const bSecond = parseInt(bLugMatch[2]);
                                        
                                //         // Compare first number, if equal compare second number
                                //         if (aFirst !== bFirst) {
                                //             return bFirst - aFirst; // Descending
                                //         }
                                //         return bSecond - aSecond; // Descending on second number
                                //     } else if (aLugMatch) {
                                //         return -1;
                                //     } else if (bLugMatch) {
                                //         return 1;
                                //     }
                                    
                                //     // If both don't have SC pattern, sort by description
                                //     return a.description.localeCompare(b.description);
                                // });

                                // OKAY NA GROUP 2
                                // var sortedMatrix = Object.values(matrix).sort(function(a, b) {
                                //     // Determine which group each item belongs to
                                //     const aIsNA = a.bom_symbol === 'N/A';
                                //     const bIsNA = b.bom_symbol === 'N/A';
                                //     const aIsCL = a.bom_symbol === 'CL';
                                //     const bIsCL = b.bom_symbol === 'CL';
                                    
                                //     // FIRST: Separate into two main groups
                                //     // Group 1 (N/A) comes before Group 2 (CL)
                                //     if (aIsNA && !bIsNA) return -1; // a is Group 1, b is not
                                //     if (!aIsNA && bIsNA) return 1;  // b is Group 1, a is not
                                //     if (!aIsNA && !aIsCL && !bIsNA && !bIsCL) {
                                //         // Both are neither N/A nor CL - maintain their position or sort as needed
                                //         return 0;
                                //     }
                                    
                                //     // GROUP 1: Both have bom_symbol === 'N/A'
                                //     if (aIsNA && bIsNA) {
                                //         // Check if description starts with a number
                                //         const aStartsWithNumber = /^\d/.test(a.description);
                                //         const bStartsWithNumber = /^\d/.test(b.description);
                                        
                                //         // Non-number descriptions go to the top
                                //         if (!aStartsWithNumber && bStartsWithNumber) return -1;
                                //         if (aStartsWithNumber && !bStartsWithNumber) return 1;
                                        
                                //         // Both start with numbers OR both don't - sort alphabetically
                                //         return a.description.localeCompare(b.description);
                                //     }
                                    
                                //     // GROUP 2: Both have bom_symbol === 'CL'
                                //     if (aIsCL && bIsCL) {
                                //         // Check if lugs start with 'CL' or 'A-'
                                //         const aStartsWithCL = a.lugs && a.lugs.substring(0, 2) === 'CL';
                                //         const bStartsWithCL = b.lugs && b.lugs.substring(0, 2) === 'CL';
                                //         const aStartsWithA = a.lugs && a.lugs.substring(0, 2) === 'A-';
                                //         const bStartsWithA = b.lugs && b.lugs.substring(0, 2) === 'A-';
                                        
                                //         // PRIORITY 1: CL lugs at top, A- lugs at bottom
                                //         if (aStartsWithCL && !bStartsWithCL && !bStartsWithA) return -1;
                                //         if (!aStartsWithCL && !aStartsWithA && bStartsWithCL) return 1;
                                //         if (aStartsWithA && !bStartsWithA) return 1;
                                //         if (!aStartsWithA && bStartsWithA) return -1;
                                        
                                //         // Helper function to extract numbers from lugs for numerical sorting
                                //         function extractNumbers(lugs) {
                                //             if (!lugs) return [];
                                //             // Extract all numbers from the string
                                //             const matches = lugs.match(/\d+/g);
                                //             return matches ? matches.map(num => parseInt(num)) : [];
                                //         }
                                        
                                //         // PRIORITY 2: Sort by lugs value numerically
                                //         const aNumbers = extractNumbers(a.lugs);
                                //         const bNumbers = extractNumbers(b.lugs);
                                        
                                //         // Compare numbers in order (biggest to smallest)
                                //         const maxLength = Math.max(aNumbers.length, bNumbers.length);
                                //         for (let i = 0; i < maxLength; i++) {
                                //             const aNum = aNumbers[i] || 0;
                                //             const bNum = bNumbers[i] || 0;
                                            
                                //             if (aNum !== bNum) {
                                //                 return bNum - aNum; // Sort descending (biggest first)
                                //             }
                                //         }
                                        
                                //         // If all numbers are equal, sort by the full lugs string
                                //         const lugCompare = (a.lugs || '').localeCompare(b.lugs || '');
                                //         if (lugCompare !== 0) return lugCompare;
                                        
                                //         // PRIORITY 3: Only if lugs are exactly the same, then sort by ampacity (biggest first)
                                //         return (b.ampacity || 0) - (a.ampacity || 0);
                                //     }
                                    
                                //     // One is CL, one is N/A (shouldn't reach here due to initial check, but just in case)
                                //     if (aIsCL) return 1;  // CL comes after N/A
                                //     if (bIsCL) return -1; // CL comes after N/A
                                    
                                //     return 0;
                                // });

                                // (OTI na ML SYMBOL NALANG)
                                // var sortedMatrix = Object.values(matrix).sort(function(a, b) {
                                //     // Determine which group each item belongs to
                                //     const aIsNA = a.bom_symbol === 'N/A';
                                //     const bIsNA = b.bom_symbol === 'N/A';
                                //     const aIsCL = a.bom_symbol === 'CL';
                                //     const bIsCL = b.bom_symbol === 'CL';
                                    
                                //     // FIRST: Separate into two main groups
                                //     // Group 1 (N/A) comes before Group 2 (CL)
                                //     if (aIsNA && !bIsNA) return -1; // a is Group 1, b is not
                                //     if (!aIsNA && bIsNA) return 1;  // b is Group 1, a is not
                                //     if (!aIsNA && !aIsCL && !bIsNA && !bIsCL) {
                                //         // Both are neither N/A nor CL - maintain their position or sort as needed
                                //         return 0;
                                //     }
                                    
                                //     // Helper function to extract numbers from a string
                                //     function extractNumbers(str) {
                                //         if (!str) return [];
                                //         // Extract all numbers from the string
                                //         const matches = str.match(/\d+/g);
                                //         return matches ? matches.map(num => parseInt(num)) : [];
                                //     }
                                    
                                //     // GROUP 1: Both have bom_symbol === 'N/A'
                                //     if (aIsNA && bIsNA) {
                                //         // Check if description starts with a number
                                //         const aStartsWithNumber = /^\d/.test(a.description);
                                //         const bStartsWithNumber = /^\d/.test(b.description);
                                        
                                //         // Non-number descriptions go to the top
                                //         if (!aStartsWithNumber && bStartsWithNumber) return -1;
                                //         if (aStartsWithNumber && !bStartsWithNumber) return 1;
                                        
                                //         // If both start with numbers, sort numerically (biggest to smallest)
                                //         if (aStartsWithNumber && bStartsWithNumber) {
                                //             const aNumbers = extractNumbers(a.description);
                                //             const bNumbers = extractNumbers(b.description);
                                            
                                //             // Compare numbers in order (biggest to smallest)
                                //             const maxLength = Math.max(aNumbers.length, bNumbers.length);
                                //             for (let i = 0; i < maxLength; i++) {
                                //                 const aNum = aNumbers[i] || 0;
                                //                 const bNum = bNumbers[i] || 0;
                                                
                                //                 if (aNum !== bNum) {
                                //                     return bNum - aNum; // Sort descending (biggest first)
                                //                 }
                                //             }
                                //         }
                                        
                                //         // If numbers are equal or both don't start with numbers, sort alphabetically
                                //         return a.description.localeCompare(b.description);
                                //     }
                                    
                                //     // GROUP 2: Both have bom_symbol === 'CL'
                                //     if (aIsCL && bIsCL) {
                                //         // Check if lugs start with 'CL' or 'A-'
                                //         const aStartsWithCL = a.lugs && a.lugs.substring(0, 2) === 'CL';
                                //         const bStartsWithCL = b.lugs && b.lugs.substring(0, 2) === 'CL';
                                //         const aStartsWithA = a.lugs && a.lugs.substring(0, 2) === 'A-';
                                //         const bStartsWithA = b.lugs && b.lugs.substring(0, 2) === 'A-';
                                        
                                //         // PRIORITY 1: CL lugs at top, A- lugs at bottom
                                //         if (aStartsWithCL && !bStartsWithCL && !bStartsWithA) return -1;
                                //         if (!aStartsWithCL && !aStartsWithA && bStartsWithCL) return 1;
                                //         if (aStartsWithA && !bStartsWithA) return 1;
                                //         if (!aStartsWithA && bStartsWithA) return -1;
                                        
                                //         // PRIORITY 2: Sort by lugs value numerically
                                //         const aNumbers = extractNumbers(a.lugs);
                                //         const bNumbers = extractNumbers(b.lugs);
                                        
                                //         // Compare numbers in order (biggest to smallest)
                                //         const maxLength = Math.max(aNumbers.length, bNumbers.length);
                                //         for (let i = 0; i < maxLength; i++) {
                                //             const aNum = aNumbers[i] || 0;
                                //             const bNum = bNumbers[i] || 0;
                                            
                                //             if (aNum !== bNum) {
                                //                 return bNum - aNum; // Sort descending (biggest first)
                                //             }
                                //         }
                                        
                                //         // If all numbers are equal, sort by the full lugs string
                                //         const lugCompare = (a.lugs || '').localeCompare(b.lugs || '');
                                //         if (lugCompare !== 0) return lugCompare;
                                        
                                //         // PRIORITY 3: Only if lugs are exactly the same, then sort by ampacity (biggest first)
                                //         return (b.ampacity || 0) - (a.ampacity || 0);
                                //     }
                                    
                                //     // One is CL, one is N/A (shouldn't reach here due to initial check, but just in case)
                                //     if (aIsCL) return 1;  // CL comes after N/A
                                //     if (bIsCL) return -1; // CL comes after N/A
                                    
                                //     return 0;
                                // });

                                var sortedMatrix = Object.values(matrix).sort(function(a, b) {
                                    // Determine which group each item belongs to
                                    const aIsNA = a.bom_symbol === 'N/A';
                                    const bIsNA = b.bom_symbol === 'N/A';
                                    const aIsCL = a.bom_symbol === 'CL';
                                    const bIsCL = b.bom_symbol === 'CL';
                                    const aIsML = a.bom_symbol === 'ML';
                                    const bIsML = b.bom_symbol === 'ML';
                                    
                                    // FIRST: Separate into three main groups
                                    // Group 1 (N/A) -> Group 2 (CL) -> Group 3 (ML)
                                    if (aIsNA && !bIsNA) return -1; // a is Group 1, b is not
                                    if (!aIsNA && bIsNA) return 1;  // b is Group 1, a is not
                                    
                                    // Between CL and ML: CL comes first
                                    if (aIsCL && bIsML) return -1; // CL before ML
                                    if (aIsML && bIsCL) return 1;  // ML after CL
                                    
                                    // Between CL and other (not N/A, not ML)
                                    if (aIsCL && !bIsNA && !bIsCL && !bIsML) return -1;
                                    if (!aIsNA && !aIsCL && !aIsML && bIsCL) return 1;
                                    
                                    // Between ML and other (not N/A, not CL)
                                    if (aIsML && !bIsNA && !bIsCL && !bIsML) return -1;
                                    if (!aIsNA && !aIsCL && !aIsML && bIsML) return 1;
                                    
                                    // Helper function to extract numbers from a string
                                    function extractNumbers(str) {
                                        if (!str) return [];
                                        // Extract all numbers from the string
                                        const matches = str.match(/\d+/g);
                                        return matches ? matches.map(num => parseInt(num)) : [];
                                    }
                                    
                                    // GROUP 1: Both have bom_symbol === 'N/A'
                                    if (aIsNA && bIsNA) {
                                        // Check if description starts with a number
                                        const aStartsWithNumber = /^\d/.test(a.description);
                                        const bStartsWithNumber = /^\d/.test(b.description);
                                        
                                        // Non-number descriptions go to the top
                                        if (!aStartsWithNumber && bStartsWithNumber) return -1;
                                        if (aStartsWithNumber && !bStartsWithNumber) return 1;
                                        
                                        // If both start with numbers, sort numerically (biggest to smallest)
                                        if (aStartsWithNumber && bStartsWithNumber) {
                                            const aNumbers = extractNumbers(a.description);
                                            const bNumbers = extractNumbers(b.description);
                                            
                                            // Compare numbers in order (biggest to smallest)
                                            const maxLength = Math.max(aNumbers.length, bNumbers.length);
                                            for (let i = 0; i < maxLength; i++) {
                                                const aNum = aNumbers[i] || 0;
                                                const bNum = bNumbers[i] || 0;
                                                
                                                if (aNum !== bNum) {
                                                    return bNum - aNum; // Sort descending (biggest first)
                                                }
                                            }
                                        }
                                        
                                        // If numbers are equal or both don't start with numbers, sort alphabetically
                                        return a.description.localeCompare(b.description);
                                    }
                                    
                                    // GROUP 2: Both have bom_symbol === 'CL'
                                    if (aIsCL && bIsCL) {
                                        // Check if lugs start with 'CL' or 'A-'
                                        const aStartsWithCL = a.lugs && a.lugs.substring(0, 2) === 'CL';
                                        const bStartsWithCL = b.lugs && b.lugs.substring(0, 2) === 'CL';
                                        const aStartsWithA = a.lugs && a.lugs.substring(0, 2) === 'A-';
                                        const bStartsWithA = b.lugs && b.lugs.substring(0, 2) === 'A-';
                                        
                                        // PRIORITY 1: CL lugs at top, A- lugs at bottom
                                        if (aStartsWithCL && !bStartsWithCL && !bStartsWithA) return -1;
                                        if (!aStartsWithCL && !aStartsWithA && bStartsWithCL) return 1;
                                        if (aStartsWithA && !bStartsWithA) return 1;
                                        if (!aStartsWithA && bStartsWithA) return -1;
                                        
                                        // PRIORITY 2: Sort by lugs value numerically
                                        const aNumbers = extractNumbers(a.lugs);
                                        const bNumbers = extractNumbers(b.lugs);
                                        
                                        // Compare numbers in order (biggest to smallest)
                                        const maxLength = Math.max(aNumbers.length, bNumbers.length);
                                        for (let i = 0; i < maxLength; i++) {
                                            const aNum = aNumbers[i] || 0;
                                            const bNum = bNumbers[i] || 0;
                                            
                                            if (aNum !== bNum) {
                                                return bNum - aNum; // Sort descending (biggest first)
                                            }
                                        }
                                        
                                        // If all numbers are equal, sort by the full lugs string
                                        const lugCompare = (a.lugs || '').localeCompare(b.lugs || '');
                                        if (lugCompare !== 0) return lugCompare;
                                        
                                        // PRIORITY 3: Only if lugs are exactly the same, then sort by ampacity (biggest first)
                                        return (b.ampacity || 0) - (a.ampacity || 0);
                                    }
                                    
                                    // GROUP 3: Both have bom_symbol === 'ML'
                                    if (aIsML && bIsML) {
                                        // PRIORITY 1: Sort by numbers after the first 2 characters of lugs (biggest to smallest)
                                        const aNumbers = extractNumbers(a.lugs);
                                        const bNumbers = extractNumbers(b.lugs);
                                        
                                        // Compare numbers in order (biggest to smallest)
                                        const maxLength = Math.max(aNumbers.length, bNumbers.length);
                                        for (let i = 0; i < maxLength; i++) {
                                            const aNum = aNumbers[i] || 0;
                                            const bNum = bNumbers[i] || 0;
                                            
                                            if (aNum !== bNum) {
                                                return bNum - aNum; // Sort descending (biggest first)
                                            }
                                        }
                                        
                                        // If all numbers are equal, sort by the full lugs string
                                        const lugCompare = (a.lugs || '').localeCompare(b.lugs || '');
                                        if (lugCompare !== 0) return lugCompare;
                                        
                                        // PRIORITY 2: Only if lugs are exactly the same, then sort by ampacity (biggest first)
                                        return (b.ampacity || 0) - (a.ampacity || 0);
                                    }
                                    
                                    return 0;
                                });

                                // Sort panel names based on the sorted item numbers
                                panelNames = itemNumbers.map(function(itemNo) {
                                    return itemPanelMap[itemNo];
                                });

                                // Remove duplicates while preserving order
                                panelNames = [...new Set(panelNames)];

                                // ====================================================================================================================================================                                
                                // Render the table
                                let hasNonZeroStatuss = false;
                                var rowNum = 1;
                                sortedMatrix.forEach(function(item) {
                                    // Calculate row total
                                    var rowTotal = Object.values(item.items).reduce((sum, itemData) => 
                                        sum + (itemData.calculated_qty || 0), 0);

                                    var total_remaining = rowTotal - item.partial;
                                    //  ${item.pole_multiplier} * ${item.qty} * ${item.wire_size_multiplier} * ${item.item_qty}

                                    // Create row HTML
                                    var bomRowHtml = `<tr 
                                        data-id="${item.id}"
                                        data-bom-symbol="${item.bom_symbol}"
                                        data-orig-ord-code="${item.ord_code}"
                                        data-orig-description="${item.description}"
                                        data-orig-model="${item.model}"
                                        data-orig-type="${item.type}"
                                        data-orig-prod-line="${item.prod_line}"
                                        data-orig-unit-of-pcs="${item.unit_of_pcs}"
                                        data-orig-amp-id="${item.amp_id}"
                                        data-orig-ampacity="${item.ampacity}"
                                        data-orig-wire-size="${item.wire_size}"
                                        data-orig-lugs-type="${item.lugs_type}"
                                        data-orig-lugs="${item.lugs}"
                                        data-orig-pole_multiplier="${item.pole_multiplier}"
                                        data-orig-ground_multiplier="${item.ground_multiplier}"
                                        data-orig-wire_size_multiplier="${item.wire_size_multiplier}"
                                        data-orig-m-lugs="${item.mechanical_lugs}"
                                        data-orig-ground="${item.ground}"
                                        data-orig-brand="${item.brand}"
                                        data-orig-remaining="${total_remaining}"
                                        data-orig-partial="${item.partial}"
                                        data-current-status="${item.current_status}">
                                        <td style="text-align: center; vertical-align: middle; position: sticky; left: 0px;">
                                            <button class="btn btn-sm delete-row-btn ml-2" style="margin-left: 5px; background: transparent; border: none; ${![0, 3, 5, 6].includes(item.current_status) || (item.current_status === 3 && total_remaining === 0) ? 'pointer-events: none; opacity: 0.7;' : ''}" data-item-id="${item.id}">
                                                <i class="fas fa-trash" style="color: red;"></i><br>
                                            </button>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; position: sticky; left: 161.5px; ">${rowNum++}</td>
                                        <td style="text-align: center; vertical-align: middle; position: sticky; left: 323px;">
                                            ${item.bom_symbol}
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; position: sticky; left: 484px;">${item.ord_code || ''}</td>  
                                        <td style="text-align: center; vertical-align: middle; position: sticky; left: 645px;">${formatDescription(item.description) || ''}</td>
                                        <td style="text-align: center; vertical-align: middle; position: sticky; left: 806px;">${item.ampacity || 'N/A'}</td>
                                        <td style="text-align: center; vertical-align: middle; position: sticky; left: 967px;">${item.wire_size || 'N/A'}</td>
                                        <td style="text-align: center; vertical-align: middle; background-color: #fff; position: sticky; left: 1129px;"></td>
                                        <td style="text-align: center; vertical-align: middle; background-color: #fff; position: sticky; left: 1290px;">${item.lugs || 'N/A'}</td>
                                        <td style="text-align: center; vertical-align: middle; background-color: #fff; position: sticky; left: 1451.5px;">${item.ground || 'N/A'}</td>
                                        <td style="text-align: center; vertical-align: middle; background-color: #fff; position: sticky; left: 1612.5px;">${item.unit_of_pcs ? item.unit_of_pcs : 'N/A'}</td>
                                        <td style="font-size: .75rem; font-weight: bold; background-color: #daeef3; text-align: center; vertical-align: middle; position: sticky; left: 1774px; border-right: 5px solid #8c8c8c !important;">${rowTotal.toFixed(1)}</td>`;

                                        // ${item.bom_symbol === 'N/A' ? item.type : item.bom_symbol}

                                    itemNumbers.forEach(function(itemNo) {
                                        var columnValue = '';
                                        Object.values(item.items).forEach(function(itemData) {
                                            if (itemData.item_no === itemNo) {
                                                columnValue = itemData.calculated_qty;
                                            }
                                        });
                                        bomRowHtml += `<td style="text-align: center; vertical-align: middle; max-width: 50px; min-width: 50px;">${columnValue === 0 ? '' : columnValue}</td>`;
                                    });

                                    // Highlight the row yellow if the current-status is not equal to 0 and 4
                                    if (item.current_status !== 0 && item.current_status !== 3) { //  && item.current_status !== 4
                                        if (item.current_status === 5 || item.current_status === 6) {
                                            // hasNonZeroStatuss = true;
                                            // Use a more sophisticated approach to append background-color to existing styles
                                            bomRowHtml = bomRowHtml.replace(/style="([^"]*)"/g, function(match, existingStyles) {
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
                                            hasNonZeroStatuss = true;
                                        // Use a more sophisticated approach to append background-color to existing styles
                                            bomRowHtml = bomRowHtml.replace(/style="([^"]*)"/g, function(match, existingStyles) {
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
                                        hasNonZeroStatuss = true;
                                        // Use a more sophisticated approach to append background-color to existing styles
                                        bomRowHtml = bomRowHtml.replace(/style="([^"]*)"/g, function(match, existingStyles) {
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

                                    bomRowHtml += '</tr>';
                                    bomTbody.append(bomRowHtml);
                                });

                                allTableRows = Array.from(document.getElementById('bom-items-table-body').children);
                                currentPage = 1;
                                renderTable();

                                // ====================================================================================================================================================                                
                                // Render the table
                                let hasNonZeroStatusPartial = false;
                                var partialRowNum = 1;
                                sortedMatrix.forEach(function(item) {
                                    // Calculate row total
                                    var rowTotal = Object.values(item.items).reduce((sum, itemData) => 
                                        sum + (itemData.calculated_qty || 0), 0);

                                    var total_remaining = rowTotal - item.partial;
                                    //  ${item.pole_multiplier} * ${item.qty} * ${item.wire_size_multiplier} * ${item.item_qty}

                                    // Create row HTML
                                    var partialRowHtml = `<tr 
                                        data-id="${item.id}"
                                        data-bom-symbol="${item.bom_symbol}"
                                        data-orig-ord-code="${item.ord_code}"
                                        data-orig-description="${item.description}"
                                        data-orig-model="${item.model}"
                                        data-orig-type="${item.type}"
                                        data-orig-prod-line="${item.prod_line}"
                                        data-orig-unit-of-pcs="${item.unit_of_pcs}"
                                        data-orig-amp-id="${item.amp_id}"
                                        data-orig-ampacity="${item.ampacity}"
                                        data-orig-wire-size="${item.wire_size}"
                                        data-orig-lugs-type="${item.lugs_type}"
                                        data-orig-lugs="${item.lugs}"
                                        data-orig-pole_multiplier="${item.pole_multiplier}"
                                        data-orig-ground_multiplier="${item.ground_multiplier}"
                                        data-orig-wire_size_multiplier="${item.wire_size_multiplier}"
                                        data-orig-m-lugs="${item.mechanical_lugs}"
                                        data-orig-ground="${item.ground}"
                                        data-orig-brand="${item.brand}"
                                        data-orig-remaining="${total_remaining}"
                                        data-orig-partial="${item.partial}"
                                        data-current-status="${item.current_status}">
                                        <td style="text-align: center; vertical-align: middle; position: sticky; left: 0px;">
                                            <input type="checkbox"
                                            class="${![0, 3, 5, 6].includes(item.current_status) || (item.current_status === 3 && total_remaining === 0) ? 'item-checkbox-disabled' : 'item-checkbox-partial'}"
                                            data-item-id="${item.id}" data-current-status="${item.current_status}"
                                            style="${![0, 3, 5, 6].includes(item.current_status) || (item.current_status === 3 && total_remaining === 0) ? 'pointer-events: none; opacity: 0.7;' : ''}"
                                            ${![0, 3, 5, 6].includes(item.current_status) || (item.current_status === 3 && total_remaining === 0) ? 'disabled' : ''}>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; position: sticky; left: 161.5px; ">${rowNum++}</td>
                                        <td style="text-align: center; vertical-align: middle; position: sticky; left: 323px;">
                                            ${item.bom_symbol}
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; position: sticky; left: 484px;">${item.ord_code || ''}</td>  
                                        <td style="text-align: center; vertical-align: middle; position: sticky; left: 645px;">${formatDescription(item.description) || ''}</td>
                                        <td style="text-align: center; vertical-align: middle; position: sticky; left: 806px;">${item.ampacity || 'N/A'}</td>
                                        <td style="text-align: center; vertical-align: middle; position: sticky; left: 967px;">${item.wire_size || 'N/A'}</td>
                                        <td style="text-align: center; vertical-align: middle; background-color: #fff; position: sticky; left: 1129px;"></td>
                                        <td style="text-align: center; vertical-align: middle; background-color: #fff; position: sticky; left: 1290px;">${item.lugs || 'N/A'}</td>
                                        <td style="text-align: center; vertical-align: middle; background-color: #fff; position: sticky; left: 1451.5px;">${item.ground || 'N/A'}</td>
                                        <td style="text-align: center; vertical-align: middle; background-color: #fff; position: sticky; left: 1612.5px;">${item.unit_of_pcs ? item.unit_of_pcs : 'N/A'}</td>
                                        <td style="font-size: .75rem; font-weight: bold; background-color: #daeef3; text-align: center; vertical-align: middle; position: sticky; left: 1774px; border-right: 5px solid #8c8c8c !important;">${rowTotal.toFixed(1)}</td>`;

                                        // ${item.bom_symbol === 'N/A' ? item.type : item.bom_symbol}

                                    itemNumbers.forEach(function(itemNo) {
                                        var columnValue = '';
                                        var partialValue = '';

                                        var initialValue = '';
                                        var productValue = '';
                                        Object.values(item.items).forEach(function(itemData) {
                                            if (itemData.item_no === itemNo) {
                                                columnValue = itemData.calculated_qty;
                                                initialValue = itemData.initial_qty;
                                                partialValue = itemData.comp_partial_qty || 0; // Use calculated_partial_qty
                                                productValue = itemData.calculated_partial_qty || 0;
                                            }
                                        });
                                        partialRowHtml += `<td style="text-align: center; vertical-align: middle; max-width: 50px; min-width: 50px;">${columnValue === 0 ? '' : columnValue}</td>`;
                                        partialRowHtml += `<td style="background-color: #f2f2f2; text-align: center; vertical-align: middle;" title="Add partial components to this item" class="partial-qty" data-original="${columnValue === '' ? '' : partialValue}" data-item-no="${itemNo}" data-initial-qty="${initialValue}">${columnValue === '' ? '' : partialValue}</td>`;
                                    });

                                    // Highlight the row yellow if the current-status is not equal to 0 and 4
                                    if (item.current_status !== 0 && item.current_status !== 3) { //  && item.current_status !== 4
                                        if (item.current_status === 5 || item.current_status === 6) {
                                            // hasNonZeroStatuss = true;
                                            // Use a more sophisticated approach to append background-color to existing styles
                                            partialRowHtml = partialRowHtml.replace(/style="([^"]*)"/g, function(match, existingStyles) {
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
                                            hasNonZeroStatuss = true;
                                        // Use a more sophisticated approach to append background-color to existing styles
                                            partialRowHtml = partialRowHtml.replace(/style="([^"]*)"/g, function(match, existingStyles) {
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
                                        hasNonZeroStatuss = true;
                                        // Use a more sophisticated approach to append background-color to existing styles
                                        partialRowHtml = partialRowHtml.replace(/style="([^"]*)"/g, function(match, existingStyles) {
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

                                    partialRowHtml += '</tr>';
                                    partialTbody.append(partialRowHtml);
                                });

                                // ====================================================================================================================================================

                                $.ajax({
                                    url: handler,
                                    type: 'POST',
                                    data: { action: 'bom_get_recomm', so_number: $('#so_number').val() },
                                    dataType: 'json',
                                    success: function (response) {
                                        // Create a datalist with brand
                                        var bocBrandListHtml = '<datalist id="boc-brands-list">';
                                        response.boc_brands.forEach(function (boc_brands) {
                                            bocBrandListHtml += `<option value="${boc_brands.brand_name}">`;
                                        });
                                        bocBrandListHtml += '</datalist>';

                                        // Create a datalist with type
                                        var bocTypeListHtml = '<datalist id="boc-types-list">';
                                        response.boc_types.forEach(function (boc_types) {
                                            bocTypeListHtml += `<option value="${boc_types.type_name}">`;
                                        });
                                        bocTypeListHtml += '</datalist>';

                                        // Create a datalist with model
                                        var bocModelListHtml = '<datalist id="boc-models-list">';
                                        response.boc_models.forEach(function (boc_models) {
                                            bocModelListHtml += `<option value="${boc_models.model_name}">`;
                                        });
                                        bocModelListHtml += '</datalist>';

                                        // Create a datalist with brand
                                        var brandListHtml = '<datalist id="brand-list">';
                                        response.brands.forEach(function (brand) {
                                            brandListHtml += `<option value="${brand.exclude_brand}">`;
                                        });
                                        brandListHtml += '</datalist>';

                                        // Create a datalist with type
                                        var typeListHtml = '<datalist id="type-list">';
                                        response.types.forEach(function (type) {
                                            typeListHtml += `<option value="${type.exclude_type}">`;
                                        });
                                        typeListHtml += '</datalist>';

                                        // Create a datalist with description
                                        var descriptionListHtml = '<datalist id="description-list">';
                                        response.descriptions.forEach(function (description) {
                                            descriptionListHtml += `<option value="${description.desc_name}">`;
                                        });
                                        descriptionListHtml += '</datalist>';

                                        // Create a datalist with type
                                        var ampacityListHtml = '<datalist id="ampacity-list">';
                                        response.ampacity.forEach(function (type) {
                                            ampacityListHtml += `<option value="${type.ampacity}">`;
                                        });
                                        ampacityListHtml += '</datalist>';

                                        var lugs_type = `<datalist id="lugs-type-list">
                                            <option selected disabled>Select Lugs</option>
                                            <option value="Crimping Lugs">Crimping Lugs</option>
                                            <option value="Mechanical Lugs">Mechanical Lugs</option>
                                        </datalist>`;

                                        var unit_type = `<datalist id="unit-list">
                                            <option selected disabled>Select Unit</option>
                                            <option value="assy">assy</option>
                                            <option value="pcs">pcs</option>
                                        </datalist>`;

                                        // Append the datalists to the body if they don't exist
                                        if ($('#boc-types-list').length === 0) {
                                            $('body').append(bocTypeListHtml);
                                        }
                                        if ($('#boc-brands-list').length === 0) {
                                            $('body').append(bocBrandListHtml);
                                        }
                                        if ($('#boc-models-list').length === 0) {
                                            $('body').append(bocModelListHtml);
                                        }

                                        if ($('#brand-list').length === 0) {
                                            $('body').append(brandListHtml);
                                        }
                                        if ($('#type-list').length === 0) {
                                            $('body').append(typeListHtml);
                                        }
                                        if ($('#ampacity-list').length === 0) {
                                            $('body').append(ampacityListHtml);
                                        }
                                        if ($('#description-list').length === 0) {
                                            $('body').append(descriptionListHtml);
                                        }
                                        if ($('#lugs-type-list').length === 0) {
                                            $('body').append(lugs_type);
                                        }
                                        if ($('#unit-list').length === 0) {
                                            $('body').append(unit_type);
                                        }

                                        window.applyRowFormatting = function () {
                                            // Make specific columns editable for bom-items-table
                                            $('#bom-itemss-table tbody tr').each(function () {
                                                var $row = $(this);
                                                var symbol = $row.data('bom-symbol');
                                                var currentStatus = $row.data('current-status'); // Get the current_status from data attribute
                                                var remaining = $row.data('orig-remaining');
                                                var remainingStatus = (remaining === 0);
                                                var withRemaining = (currentStatus === 3 && remaining > 0);
                                                
                                                // Select only Type, Model, Description, and Brand columns
                                                var editableColumns = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]; // Column indices (0-based)

                                                var isEditable = (currentStatus === 0 || currentStatus === 5 || currentStatus === 6 || withRemaining);

                                                $(this).find('td').each(function (index) {
                                                    if (editableColumns.includes(index)) {
                                                        if (isEditable) {
                                                            var currentText = $(this).text().trim();

                                                            // Handle Type column (index 1)
                                                            if (index === 2) { // Type/Symbol column
                                                                $(this).html(`
                                                                <input type="text" value="${currentText}" 
                                                                    class="form-control" 
                                                                    style="width: 100%;
                                                                    background: transparent;
                                                                    border: none;
                                                                    -webkit-box-shadow: none;
                                                                    -moz-box-shadow: none;
                                                                    text-align: center;"
                                                                    readonly
                                                                >
                                                            `);
                                                            } else if (index === 1) { // Row Number column
                                                                $(this).html(`
                                                                <input type="text" value="${currentText}" 
                                                                    class="form-control rowNumber" 
                                                                    style="width: 100%;
                                                                    background: transparent;
                                                                    border: none;
                                                                    -webkit-box-shadow: none;
                                                                    -moz-box-shadow: none;
                                                                    text-align: center;"
                                                                    readonly
                                                                >
                                                            `);
                                                            } else if (index === 3) { // Order Code column
                                                                $(this).html(`
                                                                <textarea
                                                                    class="form-control finalOrdCode"
                                                                    id="finalOrdCode"
                                                                    style=" width: 100%; background: transparent; border: none; box-shadow: none; text-align: center;"
                                                                    rows="3"
                                                                >${currentText}</textarea>
                                                            `);
                                                            } else if (index === 4) { // Description column
                                                                $(this).html(`
                                                                    <textarea
                                                                        class="form-control original-description"
                                                                        id="original-description"
                                                                        style=" width: 100%; background: transparent; border: none; box-shadow: none; text-align: center;"
                                                                        rows="3" readonly
                                                                    >${currentText}</textarea>
                                                                `);
                                                            } else if (index === 5) { // Ampacity column
                                                                $(this).html(`
                                                                <input type="text" value="${currentText}" 
                                                                    class="form-control"
                                                                    list="ampacity-list"
                                                                    style="width: 100%;
                                                                    background: transparent;
                                                                    border: none;
                                                                    -webkit-box-shadow: none;
                                                                    -moz-box-shadow: none;
                                                                    text-align: center;
                                                                    word-wrap: break-word;"
                                                                    readonly
                                                                >
                                                            `);
                                                            } else if (index === 6) { // Wire Size column
                                                                $(this).html(`
                                                                <input type="text" value="${currentText}" 
                                                                    class="form-control" 
                                                                    style="width: 100%;
                                                                    background: transparent;
                                                                    border: none;
                                                                    -webkit-box-shadow: none;
                                                                    -moz-box-shadow: none;
                                                                    text-align: center;
                                                                    word-wrap: break-word;"
                                                                    readonly
                                                                >
                                                            `);
                                                            } else if (index === 7) { // Lugs Selection column
                                                                if (symbol === "N/A") {
                                                                    $(this).html(`
                                                                        <input type="text" 
                                                                            value="N/A"
                                                                            class="form-control lugs-selection"
                                                                            style="width: 100%;
                                                                            background: transparent;
                                                                            border: none;
                                                                            -webkit-box-shadow: none;
                                                                            -moz-box-shadow: none;
                                                                            text-align: center;
                                                                            word-wrap: break-word;"
                                                                            readonly
                                                                        >
                                                                    `);
                                                                } else {
                                                                    $(this).html(`
                                                                        <input type="text" 
                                                                            placeholder="Select Lugs"
                                                                            class="form-control lugs-selection"
                                                                            list="lugs-type-list"
                                                                            style="width: 100%;
                                                                            background: transparent;
                                                                            border: none;
                                                                            -webkit-box-shadow: none;
                                                                            -moz-box-shadow: none;
                                                                            text-align: center;
                                                                            word-wrap: break-word;"
                                                                        >
                                                                    `);
                                                                }
                                                            } else if (index === 8) { // Lugs column
                                                                $(this).html(`
                                                                <input type="text" value="${currentText}" 
                                                                    class="form-control"
                                                                    style="width: 100%;
                                                                    background: transparent;
                                                                    border: none;
                                                                    -webkit-box-shadow: none;
                                                                    -moz-box-shadow: none;
                                                                    text-align: center;
                                                                    word-wrap: break-word;"
                                                                    readonly
                                                                >
                                                            `);
                                                            } else if (index === 9) { // Ground column
                                                                $(this).html(`
                                                                <input type="text" value="${currentText}" 
                                                                    class="form-control"
                                                                    style="width: 100%;
                                                                    background: transparent;
                                                                    border: none;
                                                                    -webkit-box-shadow: none;
                                                                    -moz-box-shadow: none;
                                                                    text-align: center;
                                                                    word-wrap: break-word;"
                                                                    readonly
                                                                >
                                                            `);
                                                            } else if (index === 10) { // ordering unit column
                                                                $(this).html(`
                                                                    <input type="text" value="${currentText}" 
                                                                        class="form-control" 
                                                                        style="width: 100%;
                                                                        background: transparent;
                                                                        border: none;
                                                                        -webkit-box-shadow: none;
                                                                        -moz-box-shadow: none;
                                                                        text-align: center;"
                                                                        readonly
                                                                    >
                                                                `);
                                                            } else {
                                                                // For other editable columns
                                                                $(this).html(`
                                                                <input type="text" value="${currentText}" 
                                                                    class="form-control" 
                                                                    style="width: 100%;
                                                                    background: transparent;
                                                                    border: none;
                                                                    -webkit-box-shadow: none;
                                                                    -moz-box-shadow: none;
                                                                    text-align: center;"
                                                                >
                                                            `);
                                                            }
                                                        }
                                                    } else if (editableColumns.includes(index)) {
                                                        // if (!isEditable) {
                                                            
                                                        //     var currentText = $(this).text().trim();

                                                        //     // Handle Type column (index 1)
                                                        //     if (index === 2) { // Type/Symbol column
                                                        //         $(this).html(`
                                                        //         <input type="text" value="${currentText}" 
                                                        //             class="form-control" 
                                                        //             list="type-list"
                                                        //             style="width: 80%;
                                                        //             background: transparent;
                                                        //             border: none;
                                                        //             -webkit-box-shadow: none;
                                                        //             -moz-box-shadow: none;
                                                        //             text-align: center;"
                                                        //             readonly
                                                        //         >
                                                        //     `);
                                                        //     } else if (index === 5) { // Brand column
                                                        //         $(this).html(`
                                                        //         <input type="text" value="${currentText}" 
                                                        //             class="form-control" 
                                                        //             list="brand-list"
                                                        //             style="width: 80%;
                                                        //             background: transparent;
                                                        //             border: none;
                                                        //             -webkit-box-shadow: none;
                                                        //             -moz-box-shadow: none;
                                                        //             text-align: center;"
                                                        //             readonly
                                                        //         >
                                                        //     `);
                                                        //     } else if (index === 3) { // Order Code column
                                                        //         $(this).html(`
                                                        //         <textarea
                                                        //             class="form-control"
                                                        //             id=""
                                                        //             style=" width: 100%; background: transparent; border: none; box-shadow: none; text-align: center;"
                                                        //             rows="3"
                                                        //         >${currentText}</textarea>
                                                        //     `);
                                                        //     } else if (index === 4) { // Description column
                                                        //         var descriptions = currentText.split('- ').filter(Boolean);
                                                        //         var descriptionHtml = '';
                                                        //         descriptions.forEach(description => {
                                                        //             descriptionHtml += `
                                                        //                 <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                                        //                     <textarea
                                                        //                         class="form-control original-description"
                                                        //                         id="original-description"
                                                        //                         style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                                        //                         rows="3"
                                                        //                     >${description}</textarea>
                                                        //                 </div>
                                                        //             `;
                                                        //         });
                                                        //     } else {
                                                        //         // For other editable columns
                                                        //         $(this).html(`
                                                        //         <input type="text" value="${currentText}" 
                                                        //             class="form-control" 
                                                        //             style="width: 80%;
                                                        //             background: transparent;
                                                        //             border: none;
                                                        //             -webkit-box-shadow: none;
                                                        //             -moz-box-shadow: none;
                                                        //             text-align: center;"
                                                        //             readonly
                                                        //         >
                                                        //     `);
                                                        //     }
                                                        // }
                                                    }

                                                    // Make cells from column 14 onwards editable (quantity columns)
                                                    if (index >= 12) {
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
                                                    } else if (index >= 12) {
                                                        if (!isEditable) {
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
                                                                    readonly
                                                                >
                                                            `);
                                                        }
                                                    }
                                                });

                                                $(document).off('change', '.lugs-selection').on('change', '.lugs-selection', function () {
                                                    var selectedValue = $(this).val();
                                                    
                                                    // Get the data from the parent row (tr), not from the input itself
                                                    var $row = $(this).closest('tr');

                                                    var ampId = $row.data('orig-amp-id');
                                                    var prodLine = $row.data('orig-prod-line');
                                                    var projType = $('#proj_type').val();

                                                    var origLugs = $row.data('orig-lugs');
                                                    var origMLugs = $row.data('orig-m-lugs');

                                                    if (selectedValue === 'Crimping Lugs') {
                                                        if (projType === 'COMMERCIAL') {
                                                            $.ajax({
                                                                type: "POST",
                                                                url: handler,
                                                                data: {
                                                                    action: 'get_crimping_lugs_comm',
                                                                    amp_id: ampId,
                                                                    prod_line: prodLine
                                                                },
                                                                dataType: "json",
                                                                success: function (response) {
                                                                    // console.log('Response:', response);
                                                                    if (response.crimping_lugs_commercial) {
                                                                        $row.find('td:nth-child(9) input').val(response.crimping_lugs_commercial);
                                                                        $row.find('td:nth-child(3) input').val("CL");
                                                                    } else {
                                                                        $row.find('td:nth-child(9) input').val('');
                                                                        $row.find('td:nth-child(3) input').val("");
                                                                    }
                                                                },
                                                                error: function(xhr, status, error) {
                                                                    console.error('AJAX Error:', status, error);
                                                                }
                                                            });
                                                        } else if (projType === 'JAPANESE') {
                                                            $.ajax({
                                                                type: "POST",
                                                                url: handler,
                                                                data: {
                                                                    action: 'get_crimping_lugs_jap',
                                                                    amp_id: ampId,
                                                                    prod_line: prodLine
                                                                },
                                                                dataType: "json",
                                                                success: function (response) {
                                                                    // console.log('Response:', response);
                                                                    if (response.crimping_lugs_jap) {
                                                                        $row.find('td:nth-child(9) input').val(response.crimping_lugs_jap);
                                                                        $row.find('td:nth-child(3) input').val("CL");
                                                                    } else {
                                                                        $row.find('td:nth-child(9) input').val('');
                                                                        $row.find('td:nth-child(3) input').val("");
                                                                    }
                                                                },
                                                                error: function(xhr, status, error) {
                                                                    console.error('AJAX Error:', status, error);
                                                                }
                                                            });
                                                        }
                                                    } else if (selectedValue === 'Mechanical Lugs') {
                                                        $row.find('td:nth-child(9) input').val(origMLugs);
                                                        $row.find('td:nth-child(3) input').val("ML");
                                                    }
                                                    
                                                    // alert(selectedValue + ' selected ' + origLugs + ' | ' + origMLugs + ' | ' + ampId + ' | ' + prodLine + ' | ' + projType);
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
                                                        
                                                        var secondRowHeaders = $('#bom-itemss-table thead tr:nth-child(2) th');
                                                        var qtyText = secondRowHeaders.eq(columnIndex - 12).text().trim();

                                                        // alert(qtyText);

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
                                                            } else {
                                                                console.log('Invalid divisor value:', qtyText);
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
                                                    
                                                    var secondRowHeaders = $('#bom-itemss-table thead tr:nth-child(2) th');

                                                    var qtyText = secondRowHeaders.eq(columnIndex - 12).text().trim();
                                                    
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
                                                        } else {
                                                            console.log('Invalid divisor value:', qtyText);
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

                                                // // delete button functionality (ORIGINAL CODE)
                                                // $row.find('.delete-row-btn').click(function () {
                                                //     var $currentRow = $(this).closest('tr');
                                                //     var rowId = $currentRow.data('id');
                                                //     console.log('Row ID:', rowId);


                                                //     // SweetAlert confirmation
                                                //     Swal.fire({
                                                //         title: 'Do you want to delete the selected item?',
                                                //         icon: 'warning',
                                                //         showCancelButton: true,
                                                //         confirmButtonColor: '#3085d6',
                                                //         cancelButtonColor: '#d33',
                                                //         confirmButtonText: 'Yes'
                                                //     }).then((result) => {
                                                //         if (result.isConfirmed) {
                                                //             // AJAX call to delete the item
                                                //             $.ajax({
                                                //                 url: handler,
                                                //                 type: 'POST',
                                                //                 data: {
                                                //                     delete_bom_item: true,
                                                //                     item_id: rowId
                                                //                 },
                                                //                 dataType: 'json',
                                                //                 success: function (response) {
                                                //                     if (response.status === 'success') {
                                                //                         // Remove the row from the table
                                                //                         $currentRow.remove();

                                                //                         // Show success message
                                                //                         Swal.fire({
                                                //                             title: 'Deleted!',
                                                //                             text: 'The item has been successfully deleted.',
                                                //                             icon: 'success'
                                                //                         });
                                                //                         $('#so_number').trigger('change');

                                                //                     } else {
                                                //                         // Show error message
                                                //                         Swal.fire({
                                                //                             title: 'Error!',
                                                //                             text: response.message || 'Failed to delete the item.',
                                                //                             icon: 'error'
                                                //                         });
                                                //                     }
                                                //                 },
                                                //                 error: function (xhr, status, error) {
                                                //                     Swal.fire({
                                                //                         title: 'Error!',
                                                //                         text: 'An error occurred while deleting the item: ' + error,
                                                //                         icon: 'error'
                                                //                     });
                                                //                 }
                                                //             });
                                                //         }
                                                //     });
                                                // });

                                                // // delete button functionality (OKAY FRONTEND)
                                                // $row.find('.delete-row-btn').click(function () {
                                                //     var $currentRow = $(this).closest('tr');
                                                //     var rowId = $currentRow.data('id');
                                                //     var item_numbers = [];

                                                //     // Check columns starting from column 13 (1-based index) onwards
                                                //     $currentRow.find('td:nth-child(n+13) input.quantity-input').each(function (index) {
                                                //         var $input = $(this);
                                                //         var inputValue = $input.val().trim();
                                                        
                                                //         // Only process if value is not empty
                                                //         if (inputValue !== "") {
                                                //             // Get the header text from the first header row
                                                //             // index + 13 because we start from column 13
                                                //             var columnIndex = index + 8;
                                                //             var headerText = $('#bom-itemss-table thead tr:first-child th:nth-child(' + columnIndex + ')').text().trim();
                                                //             var rowNumber = $currentRow.find('td:nth-child(2) input').val();

                                                //             item_numbers.push({
                                                //                 item_no: headerText,
                                                //                 item_qty: inputValue,
                                                //                 rowNumber: rowNumber
                                                //             });
                                                //         }
                                                //     });

                                                //     // If there are items with values, show selection dialog
                                                //     if (item_numbers.length > 0) {
                                                //         // Create options object for the select dropdown
                                                //         var selectOptions = {};
                                                //         item_numbers.forEach(function(item, idx) {
                                                //             selectOptions[idx] = item.item_no + ' (Qty: ' + item.item_qty + ')';
                                                //         });

                                                //         Swal.fire({
                                                //             title: 'Please select the Item Number you want to delete',
                                                //             input: 'select',
                                                //             inputOptions: selectOptions,
                                                //             inputPlaceholder: 'Select Item Number',
                                                //             showCancelButton: true,
                                                //             confirmButtonText: 'Delete',
                                                //             cancelButtonText: 'Cancel'
                                                //         }).then(function(result) {
                                                //             if (result.isConfirmed && result.value !== undefined) {
                                                //                 var selectedIndex = parseInt(result.value);
                                                //                 var selectedItem = item_numbers[selectedIndex];

                                                //                 // Confirmation dialog
                                                //                 Swal.fire({
                                                //                     title: 'Are you sure?',
                                                //                     html: 'You want to delete <strong>' + selectedItem.item_no + '</strong><br>' +
                                                //                         'Quantity: <strong>' + selectedItem.item_qty + '</strong><br>' +
                                                //                         'From row: <strong>' + selectedItem.rowNumber + '</strong>',
                                                //                     icon: 'warning',
                                                //                     showCancelButton: true,
                                                //                     confirmButtonColor: '#3085d6',
                                                //                     cancelButtonColor: '#d33',
                                                //                     confirmButtonText: 'Yes, delete it!'
                                                //                 }).then(function(confirmResult) {
                                                //                     if (confirmResult.isConfirmed) {
                                                //                         // AJAX call to delete the item
                                                //                         $.ajax({
                                                //                             url: handler,
                                                //                             type: 'POST',
                                                //                             data: {
                                                //                                 delete_bom_item: true,
                                                //                                 item_id: rowId,
                                                //                                 item_no: selectedItem.item_no,
                                                //                                 item_qty: selectedItem.item_qty,
                                                //                                 row_number: selectedItem.rowNumber
                                                //                             },
                                                //                             dataType: 'json',
                                                //                             success: function (response) {
                                                //                                 if (response.status === 'success') {
                                                //                                     // Remove the row from the table
                                                //                                     $currentRow.remove();

                                                //                                     // Show success message
                                                //                                     Swal.fire({
                                                //                                         title: 'Deleted!',
                                                //                                         text: 'The item has been successfully deleted.',
                                                //                                         icon: 'success'
                                                //                                     });
                                                //                                     $('#so_number').trigger('change');

                                                //                                 } else {
                                                //                                     // Show error message
                                                //                                     Swal.fire({
                                                //                                         title: 'Error!',
                                                //                                         text: response.message || 'Failed to delete the item.',
                                                //                                         icon: 'error'
                                                //                                     });
                                                //                                 }
                                                //                             },
                                                //                             error: function (xhr, status, error) {
                                                //                                 Swal.fire({
                                                //                                     title: 'Error!',
                                                //                                     text: 'An error occurred while deleting the item: ' + error,
                                                //                                     icon: 'error'
                                                //                                 });
                                                //                             }
                                                //                         });
                                                //                     }
                                                //                 });
                                                //             }
                                                //         });
                                                //     } else {
                                                //         // No items found with values
                                                //         Swal.fire({
                                                //             title: 'No Items Found',
                                                //             text: 'There are no items with values to delete in this row.',
                                                //             icon: 'info'
                                                //         });
                                                //     }
                                                // });

                                                // delete button functionality (NOT YET TESTED)
                                                $row.find('.delete-row-btn').click(function () {
                                                    var $currentRow = $(this).closest('tr');
                                                    var rowId = $currentRow.data('id');
                                                    var item_numbers = [];

                                                    // Check columns starting from column 13 (1-based index) onwards
                                                    $currentRow.find('td:nth-child(n+13) input.quantity-input').each(function (index) {
                                                        var $input = $(this);
                                                        var inputValue = $input.val().trim();
                                                        
                                                        // Only process if value is not empty
                                                        if (inputValue !== "") {
                                                            // Get the header text from the first header row
                                                            // index + 13 because we start from column 13
                                                            var columnIndex = index + 8;
                                                            var headerText = $('#bom-itemss-table thead tr:first-child th:nth-child(' + columnIndex + ')').text().trim();
                                                            var rowNumber = $currentRow.find('td:nth-child(2) input').val();

                                                            item_numbers.push({
                                                                item_no: headerText,
                                                                item_qty: inputValue,
                                                                rowNumber: rowNumber
                                                            });
                                                        }
                                                    });

                                                    // If there are items with values, show selection dialog
                                                    if (item_numbers.length > 1) {
                                                        // Create options object for the select dropdown
                                                        var selectOptions = {};
                                                        item_numbers.forEach(function(item, idx) {
                                                            selectOptions[idx] = item.item_no + ' (Qty: ' + item.item_qty + ')';
                                                        });

                                                        Swal.fire({
                                                            title: 'Please select the Item Number you want to delete',
                                                            input: 'select',
                                                            inputOptions: selectOptions,
                                                            inputPlaceholder: 'Select Item Number',
                                                            showCancelButton: true,
                                                            confirmButtonText: 'Delete',
                                                            cancelButtonText: 'Cancel',
                                                            customClass: {
                                                                input: 'swal2-select-large'
                                                            },
                                                        }).then(function(result) {
                                                            if (result.isConfirmed && result.value !== undefined) {
                                                                var selectedIndex = parseInt(result.value);
                                                                var selectedItem = item_numbers[selectedIndex];

                                                                // Confirmation dialog
                                                                Swal.fire({
                                                                    title: 'Are you sure?',
                                                                    html: 'You want to delete item#<strong>' + selectedItem.item_no + '</strong><br>' +
                                                                        'with quantity: <strong>' + selectedItem.item_qty + '</strong><br>' +
                                                                        'From row: <strong>' + selectedItem.rowNumber + '</strong>',
                                                                    icon: 'warning',
                                                                    showCancelButton: true,
                                                                    confirmButtonColor: '#3085d6',
                                                                    cancelButtonColor: '#d33',
                                                                    confirmButtonText: 'Yes, delete it!'
                                                                }).then(function(confirmResult) {
                                                                    if (confirmResult.isConfirmed) {
                                                                        // AJAX call to delete the item
                                                                        $.ajax({
                                                                            url: handler,
                                                                            type: 'POST',
                                                                            data: {
                                                                                delete_bom_item: true,
                                                                                item_id: rowId,
                                                                                item_no: selectedItem.item_no,
                                                                                item_qty: selectedItem.item_qty,
                                                                                row_number: selectedItem.rowNumber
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
                                                            }
                                                        });
                                                    } else if (item_numbers.length === 1) {
                                                        var item = item_numbers[0]; // <-- get the only item

                                                        Swal.fire({
                                                            title: 'Are you sure?',
                                                            html: 'You want to delete item#<strong>' + item.item_no + '</strong><br>' +
                                                                'with quantity: <strong>' + item.item_qty + '</strong><br>' +
                                                                'From row: <strong>' + item.rowNumber + '</strong>',
                                                            icon: 'warning',
                                                            showCancelButton: true,
                                                            confirmButtonColor: '#3085d6',
                                                            cancelButtonColor: '#d33',
                                                            confirmButtonText: 'Yes, delete it!'
                                                        }).then(function (confirmResult) {
                                                            if (confirmResult.isConfirmed) {
                                                                $.ajax({
                                                                    url: handler,
                                                                    type: 'POST',
                                                                    data: {
                                                                        delete_bom_item: true,
                                                                        item_id: rowId,
                                                                        item_no: item.item_no,
                                                                        item_qty: item.item_qty,
                                                                        row_number: item.rowNumber
                                                                    },
                                                                    dataType: 'json',
                                                                    success: function (response) {
                                                                        if (response.status === 'success') {
                                                                            $currentRow.remove();
                                                                            Swal.fire({
                                                                                title: 'Deleted!',
                                                                                text: 'The item has been successfully deleted.',
                                                                                icon: 'success'
                                                                            });
                                                                            $('#so_number').trigger('change');

                                                                        } else {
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
                                                    } else {
                                                        // No items found with values
                                                        Swal.fire({
                                                            title: 'No Items Found',
                                                            text: 'There are no items with values to delete in this row.',
                                                            icon: 'info'
                                                        });
                                                    }
                                                });
                                            });
                                        }

                                        // Apply formatting initially
                                        window.applyRowFormatting();
                                        
                                        // Signal that row processing is initialized
                                        window.initializeRowProcessing();

                                        // allTableRows = Array.from(document.getElementById('bom-items-table-body').children);
                                        // currentPage = 1;
                                        // renderTable();

                                        // Setup dropdown AFTER everything is initialized
                                        setTimeout(function() {
                                            setupRowsPerPageDropdown();
                                        }, 100);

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
                                sortedMatrix.forEach(function(item) {
                                    // Calculate total for TOTAL NEW
                                    var rowTotal = Object.values(item.items).reduce((sum, itemData) => sum + itemData.calculated_qty, 0);
                                    
                                    // Calculate OLD TOTAL from orig_qty multiplied by dynamic header quantity
                                    var oldTotal = Object.values(item.items).reduce((sum, itemData) => {
                                        // Find the quantity for this item from the dynamic headers
                                        var headerQty = 1;
                                        itemNumbers.forEach(function(itemNo) {
                                            if (itemData.item_no === itemNo) {
                                                headerQty = itemData.qty;
                                            }
                                        });
                                        
                                        // Multiply orig_qty by the header quantity
                                        return sum + (itemData.orig_qty * headerQty);
                                    }, 0);
                                    
                                    // Calculate total difference for ADDITIVE/DEDUCTIVE column
                                    var totalDiff = Object.values(item.items).reduce((sum, itemData) => {
                                        // Find the quantity for this item from the dynamic headers
                                        var headerQty = 1;
                                        itemNumbers.forEach(function(itemNo) {
                                            if (itemData.item_no === itemNo) {
                                                headerQty = itemData.qty;
                                            }
                                        });
                                        
                                        // Multiply diff_qty by the header quantity
                                        return sum + ((itemData.diff_qty || 0) * headerQty);
                                    }, 0);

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
                                        <td style="text-align: center;">${item.unit_of_pcs}</td>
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
                                        <td style="text-align: center; color:rgb(1, 66, 6); font-weight: bold; text-decoration: underline;">${rowTotal}</td> 
                                        <td style="text-align: center; background-color: #daeef3;">${oldTotal}</td>`;

                                    // Add dynamic columns (TOTAL per item)
                                    itemNumbers.forEach(function(itemNo) {
                                        var columnValue = '';
                                        Object.values(item.items).forEach(function(itemData) {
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

                                // partial batches table
                                // $.ajax({
                                //     type: "POST",
                                //     url: handler,
                                //     data: {
                                //         so_num: $("#so_number").val(),
                                //         action: 'bom_get_partial_batches'
                                //     },
                                //     dataType: "json",
                                //     success: function (response) {
                                //         if (response.length === 0) {
                                //             var rowHtml = `<tr><td colspan="12" style="text-align: center; vertical-align: middle;">No Batch(es) Found</td></tr>`;
                                //             batchTbody.append(rowHtml);
                                //         } else {
                                //             $.each(response, function(index, value) {
                                //                 // Determine who checked the item, or set default text if unavailable
                                //                 var cBy = value.checked_by_name ? value.checked_by_name : 'for Checking';
                                //                 var aBy = value.approved_by_name ? value.approved_by_name : 'for Approval';
                                //                 var cDate = value.date_checked ? value.date_checked : '----';
                                //                 var aDate = value.date_approved ? value.date_approved : '----';

                                //                 // value.id is the boc_header_id column sa boc_batch_history
                                                
                                //                 // Create row HTML
                                //                 var rowHtml = `<tr>
                                //                     <td style="text-align: center; vertical-align: middle;">${value.so_number}</td>
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="type-list">${value.cust_name}</td>
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="model-list">${value.prject_name}</td>
                                //                     <td style="font-size: .75rem; font-weight: bold; text-align: center; vertical-align: middle;">
                                //                         <button type="submit" class="btn btn-info generate-batch-boc" style="color: white; text-decoration: underline;" id="generate-batch-boc" data-so-number="${value.so_number}" data-batch-number="${value.final_batch}"><i class="fa fa-print" style="margin-right: 5px;"></i>GENERATE BOC</button>
                                //                     </td>
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false">${value.prepared_by_name}</td>
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="description-list">${value.date_prepared}</td>
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="brand-list">${cBy}</td>
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false">${cDate}</td>  
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false">${aBy}</td>
                                //                     <td style="text-align: center; vertical-align: middle;">${aDate}</td>
                                //                     <td style="text-align: center; vertical-align: middle;">
                                //                         <button class="btn btn-warning view-batch" style="color: white; style="color: orange; text-decoration: underline;"
                                //                         data-h_id="${value.boc_header_id}"
                                //                         data-b_id="${value.boc_body_id}"
                                //                         data-so-number="${value.so_number}"
                                //                         data-cust-name="${value.final_batch}"
                                //                         data-prepared-by="${value.prepared_by_name}"
                                //                         data-checked-by="${cBy}"
                                //                         data-approved-by="${aBy}" data-toggle="modal" data-target="#batch-modal"
                                //                         onclick="$('#batch-so-number').text($(this).data('so-number'));
                                //                         $('#batch-batch-number').text($(this).data('cust-name'));
                                //                         $('#batch-prepared-by').text($(this).data('prepared-by'));
                                //                         $('#batch-checked-by').text($(this).data('checked-by'));
                                //                         $('#batch-approved-by').text($(this).data('approved-by'));">
                                //                         <i class="fa fa-eye" style="margin-right: 5px;"></i>VIEW</button>
                                //                     </td>
                                //                     <td style="text-align: center; vertical-align: middle;">${value.final_batch}</td>`;
                                //                 rowHtml += '</tr>';

                                                
                                //                 // <td style="width: 30px; text-align: center; vertical-align: middle;">
                                //                 //     <input type="checkbox" class="item-checkbox-batch" data-item-id="${value.id}">
                                //                 // </td>

                                //                 batchTbody.append(rowHtml);

                                //                 $(document).on('click', '.view-batch', function() {
                                //                     var h_id = $(this).data('h_id');
                                //                     var b_id = $(this).data('b_id');
                                //                     var so_number = $(this).data('so-number');
                                //                     var cust_name = $(this).data('cust-name');

                                //                     // displays only 2 rowdata because of the sorting function
                                //                     $.ajax({
                                //                         type: "POST",
                                //                         url: handler,
                                //                         data: {
                                //                             action: 'get_partial_batches_info',
                                //                             so_num: so_number,
                                //                             batch: cust_name
                                //                         },
                                //                         dataType: "json",
                                //                         success: function(response) {
                                //                             // console.log(response);

                                //                             // Check if response has error
                                //                             if (response.error) {
                                //                                 console.error('Error:', response.error);
                                //                                 return;
                                //                             }

                                //                             // Initialize variables outside the loop
                                //                             var panelNames = [];
                                //                             var itemNumbers = [];
                                //                             var itemPanelMap = {};
                                //                             var matrix = {};

                                //                             // First pass: collect and organize data
                                //                             response.forEach(function (item) {
                                //                                 var key = item.boc_type + '|' +
                                //                                     item.boc_model + '|' +
                                //                                     item.boc_ord_code + '|' +
                                //                                     item.boc_description + '|' +
                                //                                     item.boc_brand + '|' +
                                //                                     item.Remarks + '|' +
                                //                                     item.so_number + '|' +
                                //                                     item.prject_name + '|' +
                                //                                     item.cust_name;

                                //                                 // Initialize matrix entry if not exists
                                //                                 if (!matrix[key]) {
                                //                                     matrix[key] = {
                                //                                         id: item.id,
                                //                                         partial: 0,
                                //                                         type: item.boc_type,
                                //                                         model: item.boc_model,
                                //                                         ord_code: item.boc_ord_code,
                                //                                         description: item.boc_description,
                                //                                         brand: item.boc_brand,
                                //                                         remarks: item.Remarks,
                                //                                         so_number: item.so_number,
                                //                                         project_name: item.prject_name,
                                //                                         cust_name: item.cust_name,
                                //                                         items: {},
                                //                                         panels: {}
                                //                                     };
                                //                                 }

                                //                                 matrix[key].partial += item.comp_partial_qty || 0;

                                //                                 // Track unique item numbers and panel names
                                //                                 if (!itemNumbers.includes(item.boc_item_no)) {
                                //                                     itemNumbers.push(item.boc_item_no);
                                //                                     itemPanelMap[item.boc_item_no] = item.boc_panel_name;
                                //                                 }
                                //                                 if (!panelNames.includes(item.boc_panel_name)) {
                                //                                     panelNames.push(item.boc_panel_name);
                                //                                 }

                                //                                 // Create a unique key for this item and panel combination
                                //                                 var itemPanelKey = item.boc_item_no + '|' + item.boc_panel_name;

                                //                                 // Sum up initial quantities for same items in same panel before multiplication
                                //                                 if (!matrix[key].items[itemPanelKey]) {
                                //                                     matrix[key].items[itemPanelKey] = {
                                //                                         item_no: item.boc_item_no,
                                //                                         qty: item.boc_qty || 0,
                                //                                         panel: item.boc_panel_name,
                                //                                         initial_qty: item.boc_item_qty || 0,
                                //                                         comp_partial_qty: item.comp_partial_qty || 0,
                                //                                         body_qty: item.body_qty,
                                //                                         grouped_items: [item]
                                //                                     };
                                //                                 } else {
                                //                                     // Add to existing initial quantity
                                //                                     matrix[key].items[itemPanelKey].initial_qty += item.boc_item_qty || 0;
                                //                                     matrix[key].items[itemPanelKey].grouped_items.push(item);
                                //                                     matrix[key].items[itemPanelKey].comp_partial_qty += item.comp_partial_qty || 0;
                                //                                 }

                                //                                 // Calculate final quantity after grouping
                                //                                 matrix[key].items[itemPanelKey].calculated_qty =
                                //                                     matrix[key].items[itemPanelKey].initial_qty *
                                //                                     matrix[key].items[itemPanelKey].qty;

                                //                                 matrix[key].items[itemPanelKey].calculated_partial_qty =
                                //                                     matrix[key].items[itemPanelKey].comp_partial_qty *
                                //                                     matrix[key].items[itemPanelKey].qty;

                                //                                 // Update panel totals with new calculated quantity
                                //                                 matrix[key].panels[item.boc_panel_name] =
                                //                                     matrix[key].items[itemPanelKey].calculated_qty;

                                //                                 // Update panel totals with accumulated comp_partial_qty
                                //                                 matrix[key].panels[item.boc_panel_name + '_comp_partial'] =
                                //                                     matrix[key].items[itemPanelKey].calculated_partial_qty;
                                //                             });

                                //                             // Sort item numbers
                                //                             itemNumbers.sort(function (a, b) {
                                //                                 return parseInt(a) - parseInt(b);
                                //                             });

                                //                             // Sort matrix by type
                                //                             var sortedMatrix = Object.values(matrix).sort(function (a, b) {
                                //                                 const typeOrder = ['VCB', 'ACB', 'MCCB', 'MCB'];
                                //                                 const aIndex = typeOrder.indexOf(a.type);
                                //                                 const bIndex = typeOrder.indexOf(b.type);
                                //                                 if (aIndex !== -1 && bIndex !== -1) return aIndex - bIndex;
                                //                                 if (aIndex !== -1) return -1;
                                //                                 if (bIndex !== -1) return 1;
                                //                                 return a.type.localeCompare(b.type);
                                //                             });

                                //                             // Sort panel names based on the sorted item numbers
                                //                             panelNames = itemNumbers.map(function (itemNo) {
                                //                                 return itemPanelMap[itemNo];
                                //                             });

                                //                             // Remove duplicates while preserving order
                                //                             panelNames = [...new Set(panelNames)];

                                //                             // Clear existing table content
                                //                             var batchInfoTbody = $('#partial-batches-info-table tbody');
                                //                             batchInfoTbody.empty();

                                //                             // Render the table rows
                                //                             sortedMatrix.forEach(function (item, index) {
                                //                                 var infoRowNum = index + 1;
                                //                                 var rowTotal = Object.values(item.items).reduce((sum, itemData) =>
                                //                                     sum + itemData.calculated_qty, 0);

                                //                                 // Create row HTML - Fixed the syntax error in data attributes
                                //                                 var rowHtml = `<tr 
                                //                                     data-id="${item.id}"
                                //                                     data-orig-type="${item.type}"
                                //                                     data-orig-model="${item.model}"
                                //                                     data-orig-ord-code="${item.ord_code}"
                                //                                     data-orig-description="${item.description}"
                                //                                     data-orig-brand="${item.brand}"
                                //                                     data-orig-remarks="${item.remarks}">
                                //                                     <td style="text-align: center; vertical-align: middle;">${infoRowNum}</td>
                                //                                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="type-list">${item.type}</td>
                                //                                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="model-list">${item.model}</td>
                                //                                     <td style="text-align: center; vertical-align: middle;" contenteditable="false">${item.ord_code}</td>  
                                //                                     <td style="vertical-align: middle;" contenteditable="false" list="description-list">
                                //                                         ${item.description.split('- ').map((desc, idx) => idx === 0 ? desc : '<br>' + desc).join('')}
                                //                                     </td>
                                //                                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="brand-list">${item.brand}</td>
                                //                                     <td style="text-align: center; vertical-align: middle;" contenteditable="false">${item.remarks}</td>
                                //                                     <td style="font-size: .75rem; font-weight: bold; background-color: #daeef3; text-align: center; vertical-align: middle;">${rowTotal}</td>`;

                                //                                 // Add columns for each item number
                                //                                 itemNumbers.forEach(function (itemNo) {
                                //                                     // Find the calculated qty for this item number
                                //                                     var columnValue = '';
                                //                                     var partialValue = '';
                                //                                     var initialValue = '';
                                //                                     var productValue = '';
                                                                    
                                //                                     Object.values(item.items).forEach(function (itemData) {
                                //                                         console.log(itemData);
                                //                                         if (itemData.item_no === itemNo) {
                                //                                             columnValue = itemData.calculated_qty;
                                //                                             initialValue = itemData.initial_qty;
                                //                                             partialValue = itemData.body_qty;
                                //                                             productValue = itemData.calculated_partial_qty || 0;
                                //                                         }
                                //                                     });
                                                                    
                                //                                     rowHtml += `<td class="item-qty" style="text-align: center; vertical-align: middle;" data-original="${initialValue}">${columnValue}</td>`;
                                //                                     rowHtml += `<td style="background-color: #f2f2f2; text-align: center; vertical-align: middle; text-decoration: underline" title="Add partial components to this item" class="partial-qty" data-original="${columnValue === '' ? '' : partialValue}" data-item-no="${itemNo}" data-item-column="${initialValue}">${columnValue === '' ? '' : partialValue}</td>`;
                                //                                 });

                                //                                 rowHtml += '</tr>';
                                //                                 batchInfoTbody.append(rowHtml);
                                //                             });

                                //                             // Update header rows dynamically
                                //                             var $partialThead = $('#partial-batches-info-table thead');
                                //                             var $partialItemNoRow = $partialThead.find('tr:nth-child(1)');
                                //                             var $partialQtyRow = $partialThead.find('tr:nth-child(2)');
                                //                             var $partialTotalRow = $partialThead.find('tr:nth-child(3)');

                                //                             // Check if 4th row exists, if not create it, if yes just clear its dynamic content
                                //                             var $partialRowLabel = $partialThead.find('tr:nth-child(4)');
                                //                             if ($partialRowLabel.length === 0) {
                                //                                 // Create the 4th row only if it doesn't exist
                                //                                 $partialTotalRow.after($('<tr>'));
                                //                                 $partialRowLabel = $partialThead.find('tr:nth-child(4)');
                                //                             }

                                //                             // Clear existing dynamic columns by class for partial-items-table
                                //                             $partialItemNoRow.find('.dynamic-header').remove();
                                //                             $partialQtyRow.find('.dynamic-header').remove();
                                //                             $partialTotalRow.find('.dynamic-header').remove();
                                //                             $partialRowLabel.find('.dynamic-header').remove();

                                //                             // Add item numbers to the first row with a class for partial-items-table
                                //                             itemNumbers.forEach(function (itemNo) {
                                //                                 $partialItemNoRow.append($('<th>', {
                                //                                     class: 'dynamic-header',
                                //                                     style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                //                                     colspan: '2',
                                //                                     text: itemNo
                                //                                 }));
                                //                             });

                                //                             // Add qty values to the second row with a class for partial-items-table
                                //                             itemNumbers.forEach(function (itemNo) {
                                //                                 var qtyValue = '-';
                                //                                 sortedMatrix.forEach(function (item) {
                                //                                     Object.values(item.items).forEach(function (itemData) {
                                //                                         if (itemData.item_no === itemNo) {
                                //                                             qtyValue = itemData.qty;
                                //                                             return;
                                //                                         }
                                //                                     });
                                //                                 });
                                //                                 $partialQtyRow.append($('<th>', {
                                //                                     class: 'dynamic-header',
                                //                                     style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                //                                     colspan: '2',
                                //                                     text: qtyValue
                                //                                 }));
                                //                             });

                                //                             // Add panel names to the third row with a class for partial-items-table
                                //                             panelNames.forEach(function (panel) {
                                //                                 $partialTotalRow.append($('<th>', {
                                //                                     class: 'dynamic-header',
                                //                                     style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                //                                     colspan: '2',
                                //                                     text: panel
                                //                                 }));
                                //                             });

                                //                             // Add VALUE and PARTIAL headers for each panel
                                //                             panelNames.forEach(function (panel) {
                                //                                 $partialRowLabel.append($('<th>', {
                                //                                     class: 'dynamic-header',
                                //                                     style: 'font-size: .70rem; font-weight: bold; color: #BEBEBE; min-width: 16px; max-width: 16px; text-align: center;',
                                //                                     text: 'QTY'
                                //                                 }));
                                //                                 $partialRowLabel.append($('<th>', {
                                //                                     class: 'dynamic-header',
                                //                                     style: 'font-size: .70rem; font-weight: bold; color: #BEBEBE; min-width: 16px; max-width: 16px; text-align: center;',
                                //                                     text: 'PAR'
                                //                                 }));
                                //                             });
                                //                         },
                                //                         error: function(xhr, status, error) {
                                //                             console.error('AJAX Error:', error);
                                //                             console.error('Status:', status);
                                //                             console.error('Response:', xhr.responseText);
                                //                         }
                                //                     });
                                //                 });
                                //             });
                                //         }
                                //     }
                                // });

                                // disapproved partial batches table
                                // $.ajax({
                                //     type: "POST",
                                //     url: handler,
                                //     data: {
                                //         so_num: $("#so_number").val(),
                                //         action: 'bom_get_disapproved_partial_batches'
                                //     },
                                //     dataType: "json",
                                //     success: function (response) {
                                //         if (response.length === 0) {
                                //             var rowHtml = `<tr><td colspan="12" style="text-align: center; vertical-align: middle;">No Batch(es) Found</td></tr>`;
                                //             disapprovedBatchTbody.append(rowHtml);
                                //         } else {
                                //             $.each(response, function(index, value) {

                                //                 var cBy = '';
                                //                 var aBy = '';
                                //                 var cRemarks = '';
                                //                 var cDate = '';
                                //                 var aDate = '';
                                //                 var aRemarks = '';

                                //                 if (value.current_status === 5) {
                                //                     cBy = value.checked_by_name ? value.checked_by_name : 'for Checking';
                                //                     cDate = value.date_checked ? value.date_checked : '----';
                                //                     cRemarks = value.checker_remarks ? value.checker_remarks : '----';
                                //                     aBy = '----';
                                //                     aDate = '----';
                                //                     aRemarks = '----';
                                //                 } else if (value.current_status === 6) {
                                //                     cBy = '----';
                                //                     cDate = '----';
                                //                     cRemarks = '----';
                                //                     aBy = value.approved_by_name ? value.approved_by_name : 'for Approval';
                                //                     aDate = value.date_approved ? value.date_approved : '----';
                                //                     aRemarks = value.approver_remarks ? value.approver_remarks : '----';
                                //                 }

                                //                 // value.id is the boc_header_id column sa boc_batch_history
                                                
                                //                 // Create row HTML
                                //                 var rowHtml = `<tr>
                                //                     <td style="text-align: center; vertical-align: middle;">${value.so_number}</td>
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="type-list">${value.cust_name}</td>
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="model-list">${value.prject_name}</td>
                                //                     <td style="font-size: .75rem; font-weight: bold; text-align: center; vertical-align: middle;">
                                //                         <button type="submit" class="btn btn-info generate-disapproved-batch-boc" style="color: white; text-decoration: underline;" id="generate-disapproved-batch-boc" data-so-number="${value.so_number}" data-batch-number="${value.final_batch}"><i class="fa fa-print" style="margin-right: 5px;"></i>GENERATE BOC</button>
                                //                     </td>
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false">${value.prepared_by_name}</td>
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="description-list">${value.date_prepared}</td>
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="brand-list">${cBy}</td>
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false">${cDate}</td>  
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false">${cRemarks}</td>  
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false">${aBy}</td>
                                //                     <td style="text-align: center; vertical-align: middle;">${aDate}</td>
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false">${aRemarks}</td>  
                                //                     <td style="text-align: center; vertical-align: middle;">
                                //                         <button class="btn btn-warning view-disapproved-batch" style="color: white; style="color: orange; text-decoration: underline;"
                                //                         data-h_id="${value.boc_header_id}"
                                //                         data-b_id="${value.boc_body_id}"
                                //                         data-so-number="${value.so_number}"
                                //                         data-cust-name="${value.final_batch}"
                                //                         data-prepared-by="${value.prepared_by_name}"
                                //                         data-checked-by="${cBy}"
                                //                         data-approved-by="${aBy}" data-toggle="modal" data-target="#disapproved-modal"
                                //                         onclick="$('#batch-d-so-number').text($(this).data('so-number'));
                                //                         $('#batch-d-batch-number').text($(this).data('cust-name'));
                                //                         $('#batch-d-prepared-by').text($(this).data('prepared-by'));
                                //                         $('#batch-rejected-by').text($(this).data('checked-by'));
                                //                         $('#batch-disapproved-by').text($(this).data('approved-by'));">
                                //                         <i class="fa fa-eye" style="margin-right: 5px;"></i>VIEW</button>
                                //                     </td>
                                //                     <td style="text-align: center; vertical-align: middle;">${value.final_batch}</td>`;
                                //                 rowHtml += '</tr>';

                                                
                                //                 // <td style="width: 30px; text-align: center; vertical-align: middle;">
                                //                 //     <input type="checkbox" class="item-checkbox-batch" data-item-id="${value.id}">
                                //                 // </td>

                                //                 disapprovedBatchTbody.append(rowHtml);

                                //                 $(document).on('click', '.view-disapproved-batch', function() {
                                //                     var h_id = $(this).data('h_id');
                                //                     var b_id = $(this).data('b_id');
                                //                     var so_number = $(this).data('so-number');
                                //                     var cust_name = $(this).data('cust-name');

                                //                     // displays only 2 rowdata because of the sorting function
                                //                     $.ajax({
                                //                         type: "POST",
                                //                         url: handler,
                                //                         data: {
                                //                             action: 'get_disapproved_partial_batches_info',
                                //                             so_num: so_number,
                                //                             batch: cust_name
                                //                         },
                                //                         dataType: "json",
                                //                         success: function(response) {
                                //                             // console.log(response);

                                //                             // Check if response has error
                                //                             if (response.error) {
                                //                                 console.error('Error:', response.error);
                                //                                 return;
                                //                             }

                                //                             // Initialize variables outside the loop
                                //                             var panelNames = [];
                                //                             var itemNumbers = [];
                                //                             var itemPanelMap = {};
                                //                             var matrix = {};

                                //                             // First pass: collect and organize data
                                //                             response.forEach(function (item) {
                                //                                 var key = item.boc_type + '|' +
                                //                                     item.boc_model + '|' +
                                //                                     item.boc_ord_code + '|' +
                                //                                     item.boc_description + '|' +
                                //                                     item.boc_brand + '|' +
                                //                                     item.Remarks + '|' +
                                //                                     item.so_number + '|' +
                                //                                     item.prject_name + '|' +
                                //                                     item.cust_name;

                                //                                 // Initialize matrix entry if not exists
                                //                                 if (!matrix[key]) {
                                //                                     matrix[key] = {
                                //                                         id: item.id,
                                //                                         partial: 0,
                                //                                         type: item.boc_type,
                                //                                         model: item.boc_model,
                                //                                         ord_code: item.boc_ord_code,
                                //                                         description: item.boc_description,
                                //                                         brand: item.boc_brand,
                                //                                         remarks: item.Remarks,
                                //                                         so_number: item.so_number,
                                //                                         project_name: item.prject_name,
                                //                                         cust_name: item.cust_name,
                                //                                         items: {},
                                //                                         panels: {}
                                //                                     };
                                //                                 }

                                //                                 matrix[key].partial += item.comp_partial_qty || 0;

                                //                                 // Track unique item numbers and panel names
                                //                                 if (!itemNumbers.includes(item.boc_item_no)) {
                                //                                     itemNumbers.push(item.boc_item_no);
                                //                                     itemPanelMap[item.boc_item_no] = item.boc_panel_name;
                                //                                 }
                                //                                 if (!panelNames.includes(item.boc_panel_name)) {
                                //                                     panelNames.push(item.boc_panel_name);
                                //                                 }

                                //                                 // Create a unique key for this item and panel combination
                                //                                 var itemPanelKey = item.boc_item_no + '|' + item.boc_panel_name;

                                //                                 // Sum up initial quantities for same items in same panel before multiplication
                                //                                 if (!matrix[key].items[itemPanelKey]) {
                                //                                     matrix[key].items[itemPanelKey] = {
                                //                                         item_no: item.boc_item_no,
                                //                                         qty: item.boc_qty || 0,
                                //                                         panel: item.boc_panel_name,
                                //                                         initial_qty: item.boc_item_qty || 0,
                                //                                         comp_partial_qty: item.comp_partial_qty || 0,
                                //                                         body_qty: item.body_qty,
                                //                                         grouped_items: [item]
                                //                                     };
                                //                                 } else {
                                //                                     // Add to existing initial quantity
                                //                                     matrix[key].items[itemPanelKey].initial_qty += item.boc_item_qty || 0;
                                //                                     matrix[key].items[itemPanelKey].grouped_items.push(item);
                                //                                     matrix[key].items[itemPanelKey].comp_partial_qty += item.comp_partial_qty || 0;
                                //                                 }

                                //                                 // Calculate final quantity after grouping
                                //                                 matrix[key].items[itemPanelKey].calculated_qty =
                                //                                     matrix[key].items[itemPanelKey].initial_qty *
                                //                                     matrix[key].items[itemPanelKey].qty;

                                //                                 matrix[key].items[itemPanelKey].calculated_partial_qty =
                                //                                     matrix[key].items[itemPanelKey].comp_partial_qty *
                                //                                     matrix[key].items[itemPanelKey].qty;

                                //                                 // Update panel totals with new calculated quantity
                                //                                 matrix[key].panels[item.boc_panel_name] =
                                //                                     matrix[key].items[itemPanelKey].calculated_qty;

                                //                                 // Update panel totals with accumulated comp_partial_qty
                                //                                 matrix[key].panels[item.boc_panel_name + '_comp_partial'] =
                                //                                     matrix[key].items[itemPanelKey].calculated_partial_qty;
                                //                             });

                                //                             // Sort item numbers
                                //                             itemNumbers.sort(function (a, b) {
                                //                                 return parseInt(a) - parseInt(b);
                                //                             });

                                //                             // Sort matrix by type
                                //                             var sortedMatrix = Object.values(matrix).sort(function (a, b) {
                                //                                 const typeOrder = ['VCB', 'ACB', 'MCCB', 'MCB'];
                                //                                 const aIndex = typeOrder.indexOf(a.type);
                                //                                 const bIndex = typeOrder.indexOf(b.type);
                                //                                 if (aIndex !== -1 && bIndex !== -1) return aIndex - bIndex;
                                //                                 if (aIndex !== -1) return -1;
                                //                                 if (bIndex !== -1) return 1;
                                //                                 return a.type.localeCompare(b.type);
                                //                             });

                                //                             // Sort panel names based on the sorted item numbers
                                //                             panelNames = itemNumbers.map(function (itemNo) {
                                //                                 return itemPanelMap[itemNo];
                                //                             });

                                //                             // Remove duplicates while preserving order
                                //                             panelNames = [...new Set(panelNames)];

                                //                             // Clear existing table content
                                //                             var disapprovedBatchInfoTbody = $('#partial-disapproved-batches-info-table tbody');
                                //                             disapprovedBatchInfoTbody.empty();

                                //                             // Render the table rows
                                //                             sortedMatrix.forEach(function (item, index) {
                                //                                 var infoRowNum = index + 1;
                                //                                 var rowTotal = Object.values(item.items).reduce((sum, itemData) =>
                                //                                     sum + itemData.calculated_qty, 0);

                                //                                 // Create row HTML - Fixed the syntax error in data attributes
                                //                                 var rowHtml = `<tr 
                                //                                     data-id="${item.id}"
                                //                                     data-orig-type="${item.type}"
                                //                                     data-orig-model="${item.model}"
                                //                                     data-orig-ord-code="${item.ord_code}"
                                //                                     data-orig-description="${item.description}"
                                //                                     data-orig-brand="${item.brand}"
                                //                                     data-orig-remarks="${item.remarks}">
                                //                                     <td style="text-align: center; vertical-align: middle;">${infoRowNum}</td>
                                //                                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="type-list">${item.type}</td>
                                //                                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="model-list">${item.model}</td>
                                //                                     <td style="text-align: center; vertical-align: middle;" contenteditable="false">${item.ord_code}</td>  
                                //                                     <td style="vertical-align: middle;" contenteditable="false" list="description-list">
                                //                                         ${item.description.split('- ').map((desc, idx) => idx === 0 ? desc : '<br>' + desc).join('')}
                                //                                     </td>
                                //                                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="brand-list">${item.brand}</td>
                                //                                     <td style="text-align: center; vertical-align: middle;" contenteditable="false">${item.remarks}</td>
                                //                                     <td style="font-size: .75rem; font-weight: bold; background-color: #daeef3; text-align: center; vertical-align: middle;">${rowTotal}</td>`;

                                //                                 // Add columns for each item number
                                //                                 itemNumbers.forEach(function (itemNo) {
                                //                                     // Find the calculated qty for this item number
                                //                                     var columnValue = '';
                                //                                     var partialValue = '';
                                //                                     var initialValue = '';
                                //                                     var productValue = '';
                                                                    
                                //                                     Object.values(item.items).forEach(function (itemData) {
                                //                                         console.log(itemData);
                                //                                         if (itemData.item_no === itemNo) {
                                //                                             columnValue = itemData.calculated_qty;
                                //                                             initialValue = itemData.initial_qty;
                                //                                             partialValue = itemData.body_qty;
                                //                                             productValue = itemData.calculated_partial_qty || 0;
                                //                                         }
                                //                                     });
                                                                    
                                //                                     rowHtml += `<td class="item-qty" style="text-align: center; vertical-align: middle;" data-original="${initialValue}">${columnValue}</td>`;
                                //                                     rowHtml += `<td style="background-color: #f2f2f2; text-align: center; vertical-align: middle; text-decoration: underline" title="Add partial components to this item" class="partial-qty" data-original="${columnValue === '' ? '' : partialValue}" data-item-no="${itemNo}" data-item-column="${initialValue}">${columnValue === '' ? '' : partialValue}</td>`;
                                //                                 });

                                //                                 rowHtml += '</tr>';
                                //                                 disapprovedBatchInfoTbody.append(rowHtml);
                                //                             });

                                //                             // Update header rows dynamically
                                //                             var $partialThead = $('#partial-disapproved-batches-info-table thead');
                                //                             var $partialItemNoRow = $partialThead.find('tr:nth-child(1)');
                                //                             var $partialQtyRow = $partialThead.find('tr:nth-child(2)');
                                //                             var $partialTotalRow = $partialThead.find('tr:nth-child(3)');

                                //                             // Check if 4th row exists, if not create it, if yes just clear its dynamic content
                                //                             var $partialRowLabel = $partialThead.find('tr:nth-child(4)');
                                //                             if ($partialRowLabel.length === 0) {
                                //                                 // Create the 4th row only if it doesn't exist
                                //                                 $partialTotalRow.after($('<tr>'));
                                //                                 $partialRowLabel = $partialThead.find('tr:nth-child(4)');
                                //                             }

                                //                             // Clear existing dynamic columns by class for partial-items-table
                                //                             $partialItemNoRow.find('.dynamic-header').remove();
                                //                             $partialQtyRow.find('.dynamic-header').remove();
                                //                             $partialTotalRow.find('.dynamic-header').remove();
                                //                             $partialRowLabel.find('.dynamic-header').remove();

                                //                             // Add item numbers to the first row with a class for partial-items-table
                                //                             itemNumbers.forEach(function (itemNo) {
                                //                                 $partialItemNoRow.append($('<th>', {
                                //                                     class: 'dynamic-header',
                                //                                     style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                //                                     colspan: '2',
                                //                                     text: itemNo
                                //                                 }));
                                //                             });

                                //                             // Add qty values to the second row with a class for partial-items-table
                                //                             itemNumbers.forEach(function (itemNo) {
                                //                                 var qtyValue = '-';
                                //                                 sortedMatrix.forEach(function (item) {
                                //                                     Object.values(item.items).forEach(function (itemData) {
                                //                                         if (itemData.item_no === itemNo) {
                                //                                             qtyValue = itemData.qty;
                                //                                             return;
                                //                                         }
                                //                                     });
                                //                                 });
                                //                                 $partialQtyRow.append($('<th>', {
                                //                                     class: 'dynamic-header',
                                //                                     style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                //                                     colspan: '2',
                                //                                     text: qtyValue
                                //                                 }));
                                //                             });

                                //                             // Add panel names to the third row with a class for partial-items-table
                                //                             panelNames.forEach(function (panel) {
                                //                                 $partialTotalRow.append($('<th>', {
                                //                                     class: 'dynamic-header',
                                //                                     style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                //                                     colspan: '2',
                                //                                     text: panel
                                //                                 }));
                                //                             });

                                //                             // Add VALUE and PARTIAL headers for each panel
                                //                             panelNames.forEach(function (panel) {
                                //                                 $partialRowLabel.append($('<th>', {
                                //                                     class: 'dynamic-header',
                                //                                     style: 'font-size: .70rem; font-weight: bold; color: #BEBEBE; min-width: 16px; max-width: 16px; text-align: center;',
                                //                                     text: 'QTY'
                                //                                 }));
                                //                                 $partialRowLabel.append($('<th>', {
                                //                                     class: 'dynamic-header',
                                //                                     style: 'font-size: .70rem; font-weight: bold; color: #BEBEBE; min-width: 16px; max-width: 16px; text-align: center;',
                                //                                     text: 'PAR'
                                //                                 }));
                                //                             });
                                //                         },
                                //                         error: function(xhr, status, error) {
                                //                             console.error('AJAX Error:', error);
                                //                             console.error('Status:', status);
                                //                             console.error('Response:', xhr.responseText);
                                //                         }
                                //                     });
                                //                 });
                                //             });
                                //         }
                                //     }
                                // });

                                // drafts table
                                // $.ajax({
                                //     type: "POST",
                                //     url: handler,
                                //     data: {
                                //         so_num: $("#so_number").val(),
                                //         action: 'bom_get_drafts'
                                //     },
                                //     dataType: "json",
                                //     success: function (response) {
                                //         var rowNum = 1;
                                //         if (response.length === 0) {
                                //             var rowHtml = `<tr><td colspan="6" style="text-align: center; vertical-align: middle;">No Draft(s) Found</td></tr>`;
                                //             draftsTBody.append(rowHtml);
                                //         } else {
                                //             $.each(response, function(index, value) {
                                            
                                //                 var oldDate = new Date(value.date_time_drafted);
                                //                 var date = ('0' + (oldDate.getMonth() + 1)).slice(-2) + '/' + ('0' + oldDate.getDate()).slice(-2) + '/' + oldDate.getFullYear();
                                //                 var time = oldDate.toLocaleTimeString('en-GB');
                                                
                                //                 // Create row HTML
                                //                 var rowHtml = `
                                //                     <tr>
                                //                     <td style="text-align: center; vertical-align: middle;">${rowNum++}</td>
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="type-list">${value.general_remarks}</td>
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="type-list">${value.batch}</td>
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="model-list">${date}</td>
                                //                     <td style="text-align: center; vertical-align: middle;" contenteditable="false">${time}</td>
                                //                     <td style="text-align: center; vertical-align: middle;">
                                //                         <button class="btn btn-warning view-drafts" style="color: white; style="color: orange; text-decoration: underline;"
                                //                         data-title="${value.general_remarks}"
                                //                         data-date-time="${date} : ${time}" 
                                //                         data-old-date="${value.date_time_drafted}"
                                //                         data-batch="${value.batch}" data-toggle="modal" data-target="#drafts-modal"
                                //                         onclick="$('#text_title').text($(this).data('title')); $('#text_date_time').text($(this).data('date-time')); $('#text-batch').text($(this).data('batch'));"><i class="fa fa-eye" style="margin-right: 5px;"></i>VIEW</button>
                                //                     </td>`;

                                //                 rowHtml += '</tr>';

                                //                 draftsTBody.append(rowHtml);

                                //                 $(document).on('click', '.view-drafts', function() {
                                //                     var title = $(this).data('title');
                                //                     var dateTime = $(this).data('old-date');
                                //                     var batch = $(this).data('batch');

                                //                     // alert(dateTime);
                                                    
                                //                     $.ajax({
                                //                         type: "POST",
                                //                         url: handler,
                                //                         data: {
                                //                             action: 'get_drafts_info',
                                //                             so_num: $("#so_number").val(),
                                //                             title: title,
                                //                             dateTime: dateTime
                                //                         },
                                //                         dataType: "json",
                                //                         success: function(response) {
                                //                             // console.log(response);

                                //                             // Check if response has error or if success is false
                                //                             if (response.error || !response.success) {
                                //                                 console.error('Error:', response.error || response.message);
                                //                                 return;
                                //                             }

                                //                             // Check if items array exists
                                //                             if (!response.items || !Array.isArray(response.items)) {
                                //                                 console.error('No items found in response');
                                //                                 return;
                                //                             }

                                //                             // Initialize variables outside the loop
                                //                             var panelNames = [];
                                //                             var itemNumbers = [];
                                //                             var itemPanelMap = {};
                                //                             var matrix = {};

                                //                             // First pass: collect and organize data
                                //                             response.items.forEach(function (item) {
                                //                                 var key = item.boc_type + '|' +
                                //                                     item.boc_model + '|' +
                                //                                     item.boc_ord_code + '|' +
                                //                                     item.boc_description + '|' +
                                //                                     item.boc_brand + '|' +
                                //                                     item.Remarks + '|' +
                                //                                     item.so_number + '|' +
                                //                                     item.prject_name + '|' +
                                //                                     item.cust_name + '|' +
                                //                                     item.current_status + '|' +
                                //                                     item.batch;

                                //                                 // Initialize matrix entry if not exists
                                //                                 if (!matrix[key]) {
                                //                                     matrix[key] = {
                                //                                         id: item.id,
                                //                                         partial: 0,
                                //                                         type: item.boc_type,
                                //                                         model: item.boc_model,
                                //                                         ord_code: item.boc_ord_code,
                                //                                         description: item.boc_description,
                                //                                         brand: item.boc_brand,
                                //                                         remarks: item.boc_remarks,
                                //                                         so_number: item.so_number,
                                //                                         project_name: item.prject_name,
                                //                                         cust_name: item.cust_name,
                                //                                         current_status: item.current_status,
                                //                                         batch: item.batch,
                                //                                         items: {},
                                //                                         panels: {}
                                //                                     };
                                //                                 }

                                //                                 matrix[key].partial += item.comp_partial_qty || 0;

                                //                                 // Track unique item numbers and panel names
                                //                                 if (!itemNumbers.includes(item.boc_item_no)) {
                                //                                     itemNumbers.push(item.boc_item_no);
                                //                                     itemPanelMap[item.boc_item_no] = item.boc_panel_name;
                                //                                 }
                                //                                 if (!panelNames.includes(item.boc_panel_name)) {
                                //                                     panelNames.push(item.boc_panel_name);
                                //                                 }

                                //                                 // Create a unique key for this item and panel combination
                                //                                 var itemPanelKey = item.boc_item_no + '|' + item.boc_panel_name;

                                //                                 // Sum up initial quantities for same items in same panel before multiplication
                                //                                 if (!matrix[key].items[itemPanelKey]) {
                                //                                     matrix[key].items[itemPanelKey] = {
                                //                                         item_no: item.boc_item_no,
                                //                                         qty: item.boc_qty || 0,
                                //                                         panel: item.boc_panel_name,
                                //                                         initial_qty: item.boc_item_qty || 0,
                                //                                         comp_partial_qty: item.comp_partial_qty || 0,
                                //                                         // body_qty: item.body_qty,
                                //                                         grouped_items: [item]
                                //                                     };
                                //                                 } else {
                                //                                     // Add to existing initial quantity
                                //                                     matrix[key].items[itemPanelKey].initial_qty += item.boc_item_qty || 0;
                                //                                     matrix[key].items[itemPanelKey].grouped_items.push(item);
                                //                                     matrix[key].items[itemPanelKey].comp_partial_qty += item.comp_partial_qty || 0;
                                //                                 }

                                //                                 // Calculate final quantity after grouping
                                //                                 matrix[key].items[itemPanelKey].calculated_qty =
                                //                                     matrix[key].items[itemPanelKey].initial_qty *
                                //                                     matrix[key].items[itemPanelKey].qty;

                                //                                 matrix[key].items[itemPanelKey].calculated_partial_qty =
                                //                                     matrix[key].items[itemPanelKey].comp_partial_qty *
                                //                                     matrix[key].items[itemPanelKey].qty;

                                //                                 // Update panel totals with new calculated quantity
                                //                                 matrix[key].panels[item.boc_panel_name] =
                                //                                     matrix[key].items[itemPanelKey].calculated_qty;

                                //                                 // Update panel totals with accumulated comp_partial_qty
                                //                                 matrix[key].panels[item.boc_panel_name + '_comp_partial'] =
                                //                                     matrix[key].items[itemPanelKey].calculated_partial_qty;
                                //                             });

                                //                             // Sort item numbers
                                //                             itemNumbers.sort(function (a, b) {
                                //                                 return parseInt(a) - parseInt(b);
                                //                             });

                                //                             // Sort matrix by type
                                //                             var sortedMatrix = Object.values(matrix).sort(function (a, b) {
                                //                                 const typeOrder = ['VCB', 'ACB', 'MCCB', 'MCB'];
                                //                                 const aIndex = typeOrder.indexOf(a.type);
                                //                                 const bIndex = typeOrder.indexOf(b.type);
                                //                                 if (aIndex !== -1 && bIndex !== -1) return aIndex - bIndex;
                                //                                 if (aIndex !== -1) return -1;
                                //                                 if (bIndex !== -1) return 1;
                                //                                 return a.type.localeCompare(b.type);
                                //                             });

                                //                             // Sort panel names based on the sorted item numbers
                                //                             panelNames = itemNumbers.map(function (itemNo) {
                                //                                 return itemPanelMap[itemNo];
                                //                             });

                                //                             // Remove duplicates while preserving order
                                //                             panelNames = [...new Set(panelNames)];

                                //                             // Clear existing table content
                                //                             var draftsInfoTBody = $('#drafts-info-table tbody');
                                //                             draftsInfoTBody.empty();

                                //                             // Render the table rows
                                //                             sortedMatrix.forEach(function (item, index) {
                                //                                 var infoRowNum = index + 1;
                                //                                 var rowTotal = Object.values(item.items).reduce((sum, itemData) =>
                                //                                     sum + itemData.calculated_qty, 0);

                                //                                 // Calculate total partial (using calculated_partial_qty)
                                //                                 var totalPartial = Object.values(item.items).reduce((sum, itemData) =>
                                //                                     sum + (itemData.comp_partial_qty || 0), 0);

                                //                                 var total_remaining = rowTotal - totalPartial;

                                //                                 // Create row HTML - Fixed the syntax error in data attributes
                                //                                 var rowHtml = `<tr 
                                //                                     data-id="${item.id}"
                                //                                     data-orig-type="${item.type}"
                                //                                     data-orig-model="${item.model}"
                                //                                     data-orig-ord-code="${item.ord_code}"
                                //                                     data-orig-description="${item.description}"
                                //                                     data-orig-brand="${item.brand}"
                                //                                     data-orig-remaining="${total_remaining}"
                                //                                     data-orig-remarks="${item.remarks}"
                                //                                     data-orig-partial="${item.partial}"
                                //                                     data-current-status="${item.current_status}"
                                //                                     data-batch="${item.batch}">
                                //                                     <td style="width: 30px; text-align: center; vertical-align: middle;">
                                //                                         <button class="btn btn-sm delete-draft-row-btn ml-2" style="margin-left: 5px; background: transparent; border: none; ${(item.current_status === 3 && total_remaining === 0) ? 'pointer-events: none; opacity: 0.7;' : ''}" data-item-id="${item.id}">
                                //                                             <i class="fas fa-trash" style="color: red;"></i>
                                //                                         </button>
                                //                                     </td>
                                //                                     <td style="text-align: center; vertical-align: middle;">${infoRowNum}</td>
                                //                                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="type-list">${item.type}</td>
                                //                                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="model-list">${item.model}</td>
                                //                                     <td style="text-align: center; vertical-align: middle;" contenteditable="false">${item.ord_code}</td>  
                                //                                     <td style="vertical-align: middle;" contenteditable="false" list="description-list">
                                //                                         ${item.description.split('- ').map((desc, idx) => idx === 0 ? desc : '<br>' + desc).join('')}
                                //                                     </td>
                                //                                     <td style="text-align: center; vertical-align: middle;" contenteditable="false" list="brand-list">${item.brand}</td>
                                //                                     <td style="text-align: center; vertical-align: middle;" contenteditable="false";>${totalPartial}</td>  
                                //                                     <td style="text-align: center; vertical-align: middle;" contenteditable="false">${total_remaining}</td>
                                //                                     <td style="text-align: center; vertical-align: middle;" contenteditable="false">${item.remarks}</td>
                                //                                     <td style="font-size: .75rem; font-weight: bold; background-color: #daeef3; text-align: center; vertical-align: middle;">${rowTotal}</td>`;

                                //                                 // Add columns for each item number
                                //                                 itemNumbers.forEach(function (itemNo) {
                                //                                     // Find the calculated qty for this item number
                                //                                     var columnValue = '';
                                //                                     var partialValue = '';
                                //                                     var initialValue = '';
                                //                                     var productValue = '';
                                                                    
                                //                                     Object.values(item.items).forEach(function (itemData) {
                                //                                         console.log(itemData);
                                //                                         if (itemData.item_no === itemNo) {
                                //                                             columnValue = itemData.calculated_qty;
                                //                                             initialValue = itemData.initial_qty;
                                //                                             partialValue = itemData.comp_partial_qty;
                                //                                             productValue = itemData.calculated_partial_qty || 0;
                                //                                         }
                                //                                     });
                                                                    
                                //                                     rowHtml += `<td class="item-qty-drafts" style="text-align: center; vertical-align: middle;" data-original="${initialValue}">${columnValue}</td>`;
                                //                                     rowHtml += `<td style="background-color: #f2f2f2; text-align: center; vertical-align: middle; text-decoration: underline" title="Add partial components to this item" class="partial-qty-drafts" data-original="${columnValue === '' ? '' : partialValue}" data-item-no="${itemNo}" data-item-column="${initialValue}">${columnValue === '' ? '' : partialValue}</td>`;
                                //                                 });
                                                                
                                //                                 // <td style="width: 30px; text-align: center; vertical-align: middle;">
                                //                                 //     <input type="checkbox" class="item-checkbox-drafts" data-item-id="${item.id}" >
                                //                                 // </td>

                                //                                 // Highlight the row yellow if the current-status is equal to 4
                                //                                 if (item.current_status === 4 && item.batch === batch) {
                                //                                     // Use a more sophisticated approach to append background-color to existing styles
                                //                                     rowHtml = rowHtml.replace(/style="([^"]*)"/g, function(match, existingStyles) {
                                //                                         // Check if background-color already exists in the style
                                //                                         if (existingStyles.includes('background-color:')) {
                                //                                             // Replace existing background-color with yellow
                                //                                             return 'style="' + existingStyles.replace(/background-color:\s*[^;]+;?/, 'background-color: #83d9f5ff;') + '"';
                                //                                         } else {
                                //                                             // Append background-color: yellow to existing styles
                                //                                             return 'style="' + existingStyles + (existingStyles.endsWith(';') ? '' : ';') + ' background-color: #83d9f5ff;"';
                                //                                         }
                                //                                     });
                                //                                 } else if (item.current_status === 3 && total_remaining === 0) {
                                //                                     hasNonZeroStatus = true;
                                //                                     // Use a more sophisticated approach to append background-color to existing styles
                                //                                     rowHtml = rowHtml.replace(/style="([^"]*)"/g, function(match, existingStyles) {
                                //                                         // Check if background-color already exists in the style
                                //                                         if (existingStyles.includes('background-color:')) {
                                //                                             // Replace existing background-color with yellow
                                //                                             return 'style="' + existingStyles.replace(/background-color:\s*[^;]+;?/, 'background-color: #5be278ff;') + '"' + ' title="Completed and Approved Components: Users are not allowed to edit or delete these components."';
                                //                                         } else {
                                //                                             // Append background-color: yellow to existing styles
                                //                                             return 'style="' + existingStyles + (existingStyles.endsWith(';') ? '' : ';') + ' background-color: #83f59cff;"' + ' title="Completed and Approved Components: Users are not allowed to edit or delete these components."';
                                //                                         }
                                //                                     });
                                //                                 }

                                //                                 rowHtml += '</tr>';
                                //                                 draftsInfoTBody.append(rowHtml);
                                //                             });

                                //                             // Update header rows dynamically
                                //                             var $partialThead = $('#drafts-info-table thead');
                                //                             var $partialItemNoRow = $partialThead.find('tr:nth-child(1)');
                                //                             var $partialQtyRow = $partialThead.find('tr:nth-child(2)');
                                //                             var $partialTotalRow = $partialThead.find('tr:nth-child(3)');

                                //                             // Check if 4th row exists, if not create it, if yes just clear its dynamic content
                                //                             var $partialRowLabel = $partialThead.find('tr:nth-child(4)');
                                //                             if ($partialRowLabel.length === 0) {
                                //                                 // Create the 4th row only if it doesn't exist
                                //                                 $partialTotalRow.after($('<tr>'));
                                //                                 $partialRowLabel = $partialThead.find('tr:nth-child(4)');
                                //                             }

                                //                             // Clear existing dynamic columns by class for partial-items-table
                                //                             $partialItemNoRow.find('.dynamic-header').remove();
                                //                             $partialQtyRow.find('.dynamic-header').remove();
                                //                             $partialTotalRow.find('.dynamic-header').remove();
                                //                             $partialRowLabel.find('.dynamic-header').remove();

                                //                             // Add item numbers to the first row with a class for partial-items-table
                                //                             itemNumbers.forEach(function (itemNo) {
                                //                                 $partialItemNoRow.append($('<th>', {
                                //                                     class: 'dynamic-header',
                                //                                     style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px; border-top: 1px solid #8c8c8c !important;',
                                //                                     colspan: '2',
                                //                                     text: itemNo
                                //                                 }));
                                //                             });

                                //                             // Add qty values to the second row with a class for partial-items-table
                                //                             itemNumbers.forEach(function (itemNo) {
                                //                                 var qtyValue = '-';
                                //                                 sortedMatrix.forEach(function (item) {
                                //                                     Object.values(item.items).forEach(function (itemData) {
                                //                                         if (itemData.item_no === itemNo) {
                                //                                             qtyValue = itemData.qty;
                                //                                             return;
                                //                                         }
                                //                                     });
                                //                                 });
                                //                                 $partialQtyRow.append($('<th>', {
                                //                                     class: 'dynamic-header',
                                //                                     style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                //                                     colspan: '2',
                                //                                     text: qtyValue
                                //                                 }));
                                //                             });

                                //                             // Add panel names to the third row with a class for partial-items-table
                                //                             panelNames.forEach(function (panel) {
                                //                                 $partialTotalRow.append($('<th>', {
                                //                                     class: 'dynamic-header',
                                //                                     style: 'font-size: .75rem; font-weight: bold; min-width: 32px; max-width: 32px;',
                                //                                     colspan: '2',
                                //                                     text: panel
                                //                                 }));
                                //                             });

                                //                             // Add VALUE and PARTIAL headers for each panel
                                //                             panelNames.forEach(function (panel) {
                                //                                 $partialRowLabel.append($('<th>', {
                                //                                     class: 'dynamic-header',
                                //                                     style: 'font-size: .70rem; font-weight: bold; color: #BEBEBE; min-width: 16px; max-width: 16px; text-align: center;',
                                //                                     text: 'QTY'
                                //                                 }));
                                //                                 $partialRowLabel.append($('<th>', {
                                //                                     class: 'dynamic-header',
                                //                                     style: 'font-size: .70rem; font-weight: bold; color: #BEBEBE; min-width: 16px; max-width: 16px; text-align: center;',
                                //                                     text: 'PAR'
                                //                                 }));
                                //                             });

                                //                             // Make specific columns editable for drafts-info-table
                                //                             $('#drafts-info-table tbody tr').each(function () {
                                //                                 var $row = $(this);
                                //                                 var currentStatus = $row.data('current-status'); // Get the current_status from data attribute
                                //                                 var remaining = $row.data('orig-remaining');
                                //                                 var withRemaining = (currentStatus === 3 && remaining === 0);

                                //                                 // Select only Remarks columns
                                //                                 var editableColumns = [2, 3, 4, 5, 6, 9]; // Column indices (0-based)

                                //                                 $(this).find('td').each(function (index) {

                                //                                     // Make cells navigable using arrow keys
                                //                                     var $editableCells = $('#drafts-info-table tbody tr td input.form-control');
                                //                                     var currentIndex = 0;

                                //                                     // // Check if this is an editable column ORIGINAL
                                //                                     // if (editableColumns.includes(index)) {
                                //                                     //     var currentText = $(this).text().trim();

                                //                                     //     // Handle Remarks column (index 9)
                                //                                     //     if (index === 9) { // Remarks column
                                //                                     //         $(this).html(`
                                //                                     //         <textarea
                                //                                     //             class="form-control remarksDraft"
                                //                                     //             id="remarks"
                                //                                     //             style=" width: 80%; background: transparent; border: none; box-shadow: none; text-align: center;"
                                //                                     //             title="Add Remarks"
                                //                                     //             rows="3"
                                //                                     //         >${(currentText === "null") ? '' : currentText}</textarea>
                                //                                     //     `);
                                //                                     //     } else if (index === 2) { // Type column
                                //                                     //         $(this).html(`
                                //                                     //         <input type="text" value="${currentText}" 
                                //                                     //             class="form-control type" 
                                //                                     //             list="type-list"
                                //                                     //             style="width: 80%;
                                //                                     //             background: transparent;
                                //                                     //             border: none;
                                //                                     //             -webkit-box-shadow: none;
                                //                                     //             -moz-box-shadow: none;
                                //                                     //             text-align: center;"
                                //                                     //         >
                                //                                     //     `);
                                //                                     //     } else if (index === 6) { // Brand column
                                //                                     //         $(this).html(`
                                //                                     //         <input type="text" value="${currentText}" 
                                //                                     //             class="form-control brand" 
                                //                                     //             list="brand-list"
                                //                                     //             style="width: 80%;
                                //                                     //             background: transparent;
                                //                                     //             border: none;
                                //                                     //             -webkit-box-shadow: none;
                                //                                     //             -moz-box-shadow: none;
                                //                                     //             text-align: center;"
                                //                                     //         >
                                //                                     //     `);

                                //                                     //     } else if (index === 3) { // Model column
                                //                                     //         $(this).html(`
                                //                                     //         <input type="text" value="${currentText}"
                                //                                     //             class="form-control model"
                                //                                     //             list="model-list"
                                //                                     //             style="width: 80%;
                                //                                     //             background: transparent;
                                //                                     //             border: none;
                                //                                     //             -webkit-box-shadow: none;
                                //                                     //             -moz-box-shadow: none;
                                //                                     //             text-align: center;"
                                //                                     //         >
                                //                                     //     `);

                                //                                     //     } else if (index === 4) { // Ordering Code column
                                //                                     //         $(this).html(`
                                //                                     //         <input type="text" value="${currentText}"
                                //                                     //             class="form-control ordCode"
                                //                                     //             style="width: 80%;
                                //                                     //             background: transparent;
                                //                                     //             border: none;
                                //                                     //             -webkit-box-shadow: none;
                                //                                     //             -moz-box-shadow: none;
                                //                                     //             text-align: center;"
                                //                                     //         >
                                //                                     //     `);

                                //                                     //     } else if (index === 5) { // Description column
                                //                                     //         var descriptions = currentText.split('- ').filter(Boolean);
                                //                                     //         var descriptionHtml = '';
                                //                                     //         descriptions.forEach(description => {
                                //                                     //             descriptionHtml += `
                                //                                     //                 <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                //                                     //                     <textarea
                                //                                     //                         class="form-control original-description"
                                //                                     //                         id="original-description"
                                //                                     //                         style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                //                                     //                         title="Left click on the mouse then press enter to add a new description"
                                //                                     //                         rows="3"
                                //                                     //                         readonly
                                //                                     //                     >${description}</textarea>

                                //                                     //                     <span class="remove-current-description-btn" style="cursor: pointer; margin-left: 10px; display: none;">
                                //                                     //                         <i class="fas fa-minus-circle text-danger"></i>
                                //                                     //                     </span>
                                                                                        
                                //                                     //                 </div>
                                //                                     //             `;
                                //                                     //         });
                                //                                     //         $(this).html(`
                                //                                     //             <div class="description-container">
                                //                                     //                 <div class="original-description-wrapper">
                                //                                     //                     ${descriptionHtml}
                                //                                     //                 </div>
                                //                                     //                 <div class="additional-descriptions-wrapper">
                                //                                     //                     <!-- Additional description fields will be added here -->
                                //                                     //                 </div>
                                //                                     //             </div>
                                //                                     //         `);

                                //                                     //     } 
                                //                                     // }

                                //                                     // Check if this is an editable column JOWEE
                                //                                     if (editableColumns.includes(index)) {
                                //                                         if (!withRemaining) {
                                //                                             var currentText = $(this).text().trim();

                                //                                             // Handle Remarks column (index 9)
                                //                                             if (index === 9) { // Remarks column
                                //                                                 $(this).html(`
                                //                                                 <textarea
                                //                                                     class="form-control remarksDraft"
                                //                                                     id="remarks"
                                //                                                     style=" width: 80%; background: transparent; border: none; box-shadow: none; text-align: center;"
                                //                                                     title="Add Remarks"
                                //                                                     rows="3"
                                //                                                 >${(currentText === "null") ? '' : currentText}</textarea>
                                //                                             `);
                                //                                             } else if (index === 2) { // Type column
                                //                                                 $(this).html(`
                                //                                                 <input type="text" value="${currentText}" 
                                //                                                     class="form-control type" 
                                //                                                     list="type-list"
                                //                                                     style="width: 80%;
                                //                                                     background: transparent;
                                //                                                     border: none;
                                //                                                     -webkit-box-shadow: none;
                                //                                                     -moz-box-shadow: none;
                                //                                                     text-align: center;"
                                //                                                 >
                                //                                             `);
                                //                                             } else if (index === 6) { // Brand column
                                //                                                 $(this).html(`
                                //                                                 <input type="text" value="${currentText}" 
                                //                                                     class="form-control brand" 
                                //                                                     list="brand-list"
                                //                                                     style="width: 80%;
                                //                                                     background: transparent;
                                //                                                     border: none;
                                //                                                     -webkit-box-shadow: none;
                                //                                                     -moz-box-shadow: none;
                                //                                                     text-align: center;"
                                //                                                 >
                                //                                             `);

                                //                                             } else if (index === 3) { // Model column
                                //                                                 $(this).html(`
                                //                                                 <input type="text" value="${currentText}"
                                //                                                     class="form-control model"
                                //                                                     list="model-list"
                                //                                                     style="width: 80%;
                                //                                                     background: transparent;
                                //                                                     border: none;
                                //                                                     -webkit-box-shadow: none;
                                //                                                     -moz-box-shadow: none;
                                //                                                     text-align: center;"
                                //                                                 >
                                //                                             `);

                                //                                             } else if (index === 4) { // Ordering Code column
                                //                                                 $(this).html(`
                                //                                                 <input type="text" value="${currentText}"
                                //                                                     class="form-control ordCode"
                                //                                                     style="width: 80%;
                                //                                                     background: transparent;
                                //                                                     border: none;
                                //                                                     -webkit-box-shadow: none;
                                //                                                     -moz-box-shadow: none;
                                //                                                     text-align: center;"
                                //                                                 >
                                //                                             `);

                                //                                             } else if (index === 5) { // Description column
                                //                                                 var descriptions = currentText.split('- ').filter(Boolean);
                                //                                                 var descriptionHtml = '';
                                //                                                 descriptions.forEach(description => {
                                //                                                     descriptionHtml += `
                                //                                                         <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                //                                                             <textarea
                                //                                                                 class="form-control original-description"
                                //                                                                 id="original-description"
                                //                                                                 style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                //                                                                 title="Left click on the mouse then press enter to add a new description"
                                //                                                                 rows="3"
                                //                                                                 readonly
                                //                                                             >${description}</textarea>

                                //                                                             <span class="remove-current-description-btn" style="cursor: pointer; margin-left: 10px; display: none;">
                                //                                                                 <i class="fas fa-minus-circle text-danger"></i>
                                //                                                             </span>
                                                                                            
                                //                                                         </div>
                                //                                                     `;
                                //                                                 });
                                //                                                 $(this).html(`
                                //                                                     <div class="description-container">
                                //                                                         <div class="original-description-wrapper">
                                //                                                             ${descriptionHtml}
                                //                                                         </div>
                                //                                                         <div class="additional-descriptions-wrapper">
                                //                                                             <!-- Additional description fields will be added here -->
                                //                                                         </div>
                                //                                                     </div>
                                //                                                 `);

                                //                                             }
                                //                                         }
                                //                                     } else if (editableColumns.includes(index)) {
                                //                                         if (withRemaining) {
                                //                                             var currentText = $(this).text().trim();

                                //                                             // Handle Remarks column (index 9)
                                //                                             if (index === 9) { // Remarks column
                                //                                                 $(this).html(`
                                //                                                 <textarea
                                //                                                     class="form-control"
                                //                                                     id="remarks"
                                //                                                     style=" width: 80%; background: transparent; border: none; box-shadow: none; text-align: center;"
                                //                                                     title="Add Remarks"
                                //                                                     rows="3"
                                //                                                     readonly
                                //                                                 >${(currentText === "null") ? '' : currentText}</textarea>
                                //                                             `);
                                //                                             } else if (index === 2) { // Type column
                                //                                                 $(this).html(`
                                //                                                 <input type="text" value="${currentText}" 
                                //                                                     class="form-control" 
                                //                                                     list="type-list"
                                //                                                     style="width: 80%;
                                //                                                     background: transparent;
                                //                                                     border: none;
                                //                                                     -webkit-box-shadow: none;
                                //                                                     -moz-box-shadow: none;
                                //                                                     text-align: center;"
                                //                                                     readonly
                                //                                                 >
                                //                                             `);
                                //                                             } else if (index === 6) { // Brand column
                                //                                                 $(this).html(`
                                //                                                 <input type="text" value="${currentText}" 
                                //                                                     class="form-control" 
                                //                                                     list="brand-list"
                                //                                                     style="width: 80%;
                                //                                                     background: transparent;
                                //                                                     border: none;
                                //                                                     -webkit-box-shadow: none;
                                //                                                     -moz-box-shadow: none;
                                //                                                     text-align: center;"
                                //                                                     readonly
                                //                                                 >
                                //                                             `);

                                //                                             } else if (index === 3) { // Model column
                                //                                                 $(this).html(`
                                //                                                 <input type="text" value="${currentText}"
                                //                                                     class="form-control"
                                //                                                     list="model-list"
                                //                                                     style="width: 80%;
                                //                                                     background: transparent;
                                //                                                     border: none;
                                //                                                     -webkit-box-shadow: none;
                                //                                                     -moz-box-shadow: none;
                                //                                                     text-align: center;"
                                //                                                     readonly
                                //                                                 >
                                //                                             `);

                                //                                             } else if (index === 4) { // Ordering Code column
                                //                                                 $(this).html(`
                                //                                                 <input type="text" value="${currentText}"
                                //                                                     class="form-control"
                                //                                                     style="width: 80%;
                                //                                                     background: transparent;
                                //                                                     border: none;
                                //                                                     -webkit-box-shadow: none;
                                //                                                     -moz-box-shadow: none;
                                //                                                     text-align: center;"
                                //                                                     readonly
                                //                                                 >
                                //                                             `);

                                //                                             } else if (index === 5) { // Description column
                                //                                                 var descriptions = currentText.split('- ').filter(Boolean);
                                //                                                 var descriptionHtml = '';
                                //                                                 descriptions.forEach(description => {
                                //                                                     descriptionHtml += `
                                //                                                         <div class="original-description-wrapper" style="display: flex; align-items: center; margin-bottom: 5px;">
                                //                                                             <textarea
                                //                                                                 class="form-control"
                                //                                                                 id="original-description"
                                //                                                                 style=" width: 100%; background: transparent; border: none; box-shadow: none;"
                                //                                                                 title="Left click on the mouse then press enter to add a new description"
                                //                                                                 rows="3"
                                //                                                                 readonly
                                //                                                             >${description}</textarea>
                                //                                                         </div>
                                //                                                     `;
                                //                                                 });
                                //                                             }
                                //                                         }
                                //                                     }
                                //                                 });

                                //                                 $(this).find('td').each(function (index) {
                                //                                     if (!withRemaining) {
                                //                                         if ($(this).hasClass('partial-qty-drafts')) {
                                //                                             var itemNo = $(this).prev('.item-qty').data('original'); // hindi naka-times sa qty
                                //                                             var currentText = $(this).text().trim();
                                //                                             var itemQty = $(this).prev().text().trim(); // nakatimes na sa qty value

                                //                                             var partialColor = (itemQty == currentText) ? 'color: green;' : 'color: red;';
                                //                                             var readonly = (itemQty == currentText || itemQty === '') ? 'readonly' : '';
                                //                                             var value = (itemQty === '') ? '' : currentText;

                                //                                             $(this).html(`
                                //                                                 <input class="form-control partial-qty-drafts"
                                //                                                 style="${partialColor} 
                                //                                                 width: 100%; 
                                //                                                 background: transparent; 
                                //                                                 border: none; 
                                //                                                 -webkit-box-shadow: none; 
                                //                                                 -moz-box-shadow: none; 
                                //                                                 text-decoration: underline; 
                                //                                                 font-size: .75rem; text-align: center;" 
                                //                                                 value="${value}" type="number" min="0" max="${itemQty}" 
                                //                                                 data-original="${value}" 
                                //                                                 data-item-no="${$(this).data('item-no')}" 
                                //                                                 ${readonly}>
                                //                                             `);

                                //                                             // Add keypress event for special character prevention
                                //                                             $(this).find('input.partial-qty-drafts').on('keypress', function (e) {
                                //                                                 var char = String.fromCharCode(e.which);
                                //                                                 if (char === '+' || char === '-') {
                                //                                                     e.preventDefault(); // Prevent the character from being entered
                                //                                                     Swal.fire({
                                //                                                         title: 'Invalid Quantity!',
                                //                                                         text: 'Value cannot contain special characters like - or +',
                                //                                                         icon: 'info',
                                //                                                         confirmButtonText: 'OK',
                                //                                                         customClass: {
                                //                                                             container: 'swal-on-top'
                                //                                                         },
                                //                                                         didOpen: () => {
                                //                                                             const swalContainer = document.querySelector('.swal2-container');
                                //                                                             if (swalContainer) {
                                //                                                                 swalContainer.style.zIndex = '99999';
                                //                                                             }
                                //                                                         }
                                //                                                     });
                                //                                                     return false;
                                //                                                 }
                                //                                             });

                                //                                             // Add keydown event to trigger validation on Enter key
                                //                                             $(this).find('input.partial-qty-drafts').on('keydown', function (e) {
                                //                                                 if (e.which === 13 || e.keyCode === 13) { // Enter key
                                //                                                     e.preventDefault(); // Prevent default Enter behavior
                                                                                    
                                //                                                     var $input = $(this);
                                //                                                     var initialValue = $input.data('original');
                                //                                                     var currentValue = $input.val();
                                                                                    
                                //                                                     var final = initialValue + currentValue;
                                //                                                     var lastCounter;
                                //                                                     var quotient = 0;
                                //                                                     for (var counter = initialValue; counter < itemQty; counter++) {
                                //                                                         lastCounter = counter;
                                //                                                         quotient++;
                                //                                                         // console.log(lastCounter);
                                //                                                     }

                                //                                                     // Only validate if there's a value entered
                                //                                                     if (currentValue.trim() !== '') {
                                //                                                         var numericValue = parseInt(currentValue);
                                                                                        
                                //                                                         // Check for special characters (backup check)
                                //                                                         if (/[+-]/.test(currentValue)) {
                                //                                                             Swal.fire({
                                //                                                                 title: 'Invalid Quantity!',
                                //                                                                 text: 'Value cannot contain special characters like - or +',
                                //                                                                 icon: 'info',
                                //                                                                 confirmButtonText: 'OK',
                                //                                                                 customClass: {
                                //                                                                     container: 'swal-on-top'
                                //                                                                 },
                                //                                                                 didOpen: () => {
                                //                                                                     const swalContainer = document.querySelector('.swal2-container');
                                //                                                                     if (swalContainer) {
                                //                                                                         swalContainer.style.zIndex = '99999';
                                //                                                                     }
                                //                                                                 }
                                //                                                             });
                                //                                                             $input.val(initialValue);
                                //                                                             return;
                                //                                                         }

                                //                                                         // Check divisibility
                                //                                                         if (!isNaN(numericValue) && numericValue > itemQty) {
                                //                                                             Swal.fire({
                                //                                                                 title: 'Invalid Input!',
                                //                                                                 text: 'Value must not exceed ' + itemQty,
                                //                                                                 icon: 'info',
                                //                                                                 confirmButtonText: 'OK',
                                //                                                                 customClass: {
                                //                                                                     container: 'swal-on-top'
                                //                                                                 },
                                //                                                                 didOpen: () => {
                                //                                                                     const swalContainer = document.querySelector('.swal2-container');
                                //                                                                     if (swalContainer) {
                                //                                                                         swalContainer.style.zIndex = '99999';
                                //                                                                     }
                                //                                                                 }
                                //                                                             });
                                //                                                             $input.val(initialValue);
                                //                                                         }
                                //                                                     }
                                //                                                 }
                                //                                             });

                                //                                             // Add blur event for divisibility validation (when user leaves the field)
                                //                                             $(this).find('input.partial-qty-drafts').on('blur', function () {
                                //                                                 var $input = $(this);
                                //                                                 var initialValue = $input.data('original');
                                //                                                 var currentValue = $input.val();
                                                                                
                                //                                                 var final = initialValue + currentValue;
                                //                                                 var lastCounter;
                                //                                                 var quotient = 0;
                                //                                                 for (var counter = initialValue; counter < itemQty; counter++) {
                                //                                                     lastCounter = counter;
                                //                                                     quotient++;
                                //                                                     // console.log(lastCounter);
                                //                                                 }

                                //                                                 // Only validate if there's a value entered
                                //                                                 if (currentValue.trim() !== '') {
                                //                                                     var numericValue = parseInt(currentValue);
                                                                                    
                                //                                                     // Check for special characters (backup check)
                                //                                                     if (/[+-]/.test(currentValue)) {
                                //                                                         Swal.fire({
                                //                                                             title: 'Invalid Quantity!',
                                //                                                             text: 'Value cannot contain special characters like - or +',
                                //                                                             icon: 'info',
                                //                                                             confirmButtonText: 'OK',
                                //                                                             customClass: {
                                //                                                                 container: 'swal-on-top'
                                //                                                             },
                                //                                                             didOpen: () => {
                                //                                                                 const swalContainer = document.querySelector('.swal2-container');
                                //                                                                 if (swalContainer) {
                                //                                                                     swalContainer.style.zIndex = '99999';
                                //                                                                 }
                                //                                                             }
                                //                                                         });
                                //                                                         $input.val(initialValue);
                                //                                                         return;
                                //                                                     }

                                //                                                     // Check divisibility
                                //                                                     if (!isNaN(numericValue) && numericValue > itemQty) {
                                //                                                         Swal.fire({
                                //                                                             title: 'Invalid Input!',
                                //                                                             text: 'Value must not exceed ' + itemQty,
                                //                                                             icon: 'info',
                                //                                                             confirmButtonText: 'OK',
                                //                                                             customClass: {
                                //                                                                 container: 'swal-on-top'
                                //                                                             },
                                //                                                             didOpen: () => {
                                //                                                                 const swalContainer = document.querySelector('.swal2-container');
                                //                                                                 if (swalContainer) {
                                //                                                                     swalContainer.style.zIndex = '99999';
                                //                                                                 }
                                //                                                             }
                                //                                                         });
                                //                                                         $input.val(initialValue);
                                //                                                     }
                                //                                                 }
                                //                                             });

                                //                                             // Add paste event handling
                                //                                             $(this).find('input.partial-qty-drafts').on('paste', function () {
                                //                                                 var $input = $(this);
                                //                                                 var initialValue = $input.data('original');

                                //                                                 setTimeout(function() {
                                //                                                     var currentValue = $input.val();
                                                                                    
                                //                                                     // Check for special characters in pasted content
                                //                                                     if (/[+-]/.test(currentValue)) {
                                //                                                         Swal.fire({
                                //                                                             title: 'Invalid Quantity!',
                                //                                                             text: 'Value cannot contain special characters like - or +',
                                //                                                             icon: 'info',
                                //                                                             confirmButtonText: 'OK',
                                //                                                             customClass: {
                                //                                                                 container: 'swal-on-top'
                                //                                                             },
                                //                                                             didOpen: () => {
                                //                                                                 const swalContainer = document.querySelector('.swal2-container');
                                //                                                                 if (swalContainer) {
                                //                                                                     swalContainer.style.zIndex = '99999';
                                //                                                                 }
                                //                                                             }
                                //                                                         });
                                //                                                         $input.val(initialValue);
                                //                                                     }
                                //                                                 }, 10);
                                //                                             });
                                //                                         }
                                //                                     } else if (withRemaining) {
                                //                                         if ($(this).hasClass('partial-qty-drafts')) {
                                //                                             var itemNo = $(this).prev('.item-qty').data('original'); // hindi naka-times sa qty
                                //                                             var currentText = $(this).text().trim();
                                //                                             var itemQty = $(this).prev().text().trim(); // nakatimes na sa qty value

                                //                                             var partialColor = (itemQty == currentText) ? 'color: green;' : 'color: red;';
                                //                                             var value = (itemQty === '') ? '' : currentText;

                                //                                             $(this).html(`
                                //                                                 <input class="form-control partial-qty-drafts"
                                //                                                 style="${partialColor} 
                                //                                                 width: 100%; 
                                //                                                 background: transparent; 
                                //                                                 border: none; 
                                //                                                 -webkit-box-shadow: none; 
                                //                                                 -moz-box-shadow: none; 
                                //                                                 text-decoration: underline; 
                                //                                                 font-size: .75rem; text-align: center;" 
                                //                                                 value="${value}" type="number" min="0" max="${itemQty}" 
                                //                                                 data-original="${value}" 
                                //                                                 data-item-no="${$(this).data('item-no')}" 
                                //                                                 readonly>
                                //                                             `);
                                //                                         }
                                //                                     }
                                //                                 });

                                //                                 //  goods na, '+' na lang for qty-input validation
                                //                                 $(this).find('td').each(function (index) {
                                //                                     if (!withRemaining) {
                                //                                         if ($(this).hasClass('item-qty-drafts')) {
                                //                                             var currentText = $(this).text().trim();
                                //                                             var $currentTd = $(this);

                                //                                             $(this).html(`
                                //                                                 <input type="number" 
                                //                                                 id="item-qty"
                                //                                                 value="${currentText == 0 ? '' : currentText}" 
                                //                                                 class="form-control quantity-input" 
                                //                                                 style="width: 80%;
                                //                                                 background: transparent;
                                //                                                 border: none;
                                //                                                 -webkit-box-shadow: none;
                                //                                                 -moz-box-shadow: none;
                                //                                                 text-align: center;"
                                //                                                 min="0"
                                //                                                 data-original="${currentText}"
                                //                                                 data-column-index="${index}"
                                //                                             >
                                //                                             `);

                                //                                             // Add keypress event for special character prevention
                                //                                             $(this).find('input.quantity-input').on('keypress', function (e) {
                                //                                                 var char = String.fromCharCode(e.which);
                                //                                                 if (char === '+' || char === '-') {
                                //                                                     e.preventDefault(); // Prevent the character from being entered
                                //                                                     Swal.fire({
                                //                                                         title: 'Invalid Quantity!',
                                //                                                         text: 'Value cannot contain special characters like - or +',
                                //                                                         icon: 'info',
                                //                                                         confirmButtonText: 'OK',
                                //                                                         customClass: {
                                //                                                             container: 'swal-on-top'
                                //                                                         },
                                //                                                         didOpen: () => {
                                //                                                             const swalContainer = document.querySelector('.swal2-container');
                                //                                                             if (swalContainer) {
                                //                                                                 swalContainer.style.zIndex = '99999';
                                //                                                             }
                                //                                                         }
                                //                                                     });
                                //                                                     return false;
                                //                                                 }
                                //                                             });

                                //                                             // Add keydown event to trigger validation on Enter key
                                //                                             $(this).find('input.quantity-input').on('keydown', function (e) {
                                //                                                 if (e.which === 13 || e.keyCode === 13) { // Enter key
                                //                                                     e.preventDefault(); // Prevent default Enter behavior
                                                                                    
                                //                                                     var $input = $(this);
                                //                                                     var initialValue = $input.data('original');
                                //                                                     var currentValue = $input.val();

                                //                                                     // Get the actual column position in the table
                                //                                                     var actualColumnIndex = $currentTd.index();
                                                                                    
                                //                                                     // Count static columns (non-dynamic columns before the dynamic ones)
                                //                                                     var staticColumnsCount = $('#drafts-info-table thead tr:first-child th').not('.dynamic-header').length;
                                                                                    
                                //                                                     // Calculate which dynamic column group this belongs to
                                //                                                     var dynamicColumnIndex = actualColumnIndex - staticColumnsCount;
                                                                                    
                                //                                                     // Since each qtyText header spans 2 columns (QTY and PAR), divide by 2 and round down
                                //                                                     var qtyHeaderIndex = Math.floor(dynamicColumnIndex / 2);
                                                                                    
                                //                                                     // Get the qtyText from the second row header
                                //                                                     var qtyText = $('#drafts-info-table thead tr:nth-child(2) th.dynamic-header').eq(qtyHeaderIndex).text().trim();

                                //                                                     // Only validate if there's a value entered
                                //                                                     if (currentValue.trim() !== '') {
                                //                                                         var numericValue = parseInt(currentValue);
                                                                                        
                                //                                                         // Check for special characters (backup check)
                                //                                                         if (/[+-]/.test(currentValue)) {
                                //                                                             Swal.fire({
                                //                                                                 title: 'Invalid Quantity!',
                                //                                                                 text: 'Value cannot contain special characters like - or +',
                                //                                                                 icon: 'info',
                                //                                                                 confirmButtonText: 'OK',
                                //                                                                 customClass: {
                                //                                                                     container: 'swal-on-top'
                                //                                                                 },
                                //                                                                 didOpen: () => {
                                //                                                                     const swalContainer = document.querySelector('.swal2-container');
                                //                                                                     if (swalContainer) {
                                //                                                                         swalContainer.style.zIndex = '99999';
                                //                                                                     }
                                //                                                                 }
                                //                                                             });
                                //                                                             $input.val(initialValue);
                                //                                                             return;
                                //                                                         }

                                //                                                         // Check divisibility
                                //                                                         if (!isNaN(numericValue) && numericValue % parseInt(qtyText) !== 0) {
                                //                                                             Swal.fire({
                                //                                                                 title: 'Invalid Quantity!',
                                //                                                                 text: 'Value must be divisible by ' + qtyText,
                                //                                                                 icon: 'info',
                                //                                                                 confirmButtonText: 'OK',
                                //                                                                 customClass: {
                                //                                                                     container: 'swal-on-top'
                                //                                                                 },
                                //                                                                 didOpen: () => {
                                //                                                                     const swalContainer = document.querySelector('.swal2-container');
                                //                                                                     if (swalContainer) {
                                //                                                                         swalContainer.style.zIndex = '99999';
                                //                                                                     }
                                //                                                                 }
                                //                                                             });
                                //                                                             $input.val(initialValue);
                                //                                                         }
                                //                                                     }
                                //                                                 }
                                //                                             });

                                //                                             // Add blur event for divisibility validation (when user leaves the field)
                                //                                             $(this).find('input.quantity-input').on('blur', function () {
                                //                                                 var $input = $(this);
                                //                                                 var initialValue = $input.data('original');
                                //                                                 var currentValue = $input.val();

                                //                                                 // Get the actual column position in the table
                                //                                                 var actualColumnIndex = $currentTd.index();
                                                                                
                                //                                                 // Count static columns (non-dynamic columns before the dynamic ones)
                                //                                                 var staticColumnsCount = $('#drafts-info-table thead tr:first-child th').not('.dynamic-header').length;
                                                                                
                                //                                                 // Calculate which dynamic column group this belongs to
                                //                                                 var dynamicColumnIndex = actualColumnIndex - staticColumnsCount;
                                                                                
                                //                                                 // Since each qtyText header spans 2 columns (QTY and PAR), divide by 2 and round down
                                //                                                 var qtyHeaderIndex = Math.floor(dynamicColumnIndex / 2);
                                                                                
                                //                                                 // Get the qtyText from the second row header
                                //                                                 var qtyText = $('#drafts-info-table thead tr:nth-child(2) th.dynamic-header').eq(qtyHeaderIndex).text().trim();

                                //                                                 // Only validate if there's a value entered
                                //                                                 if (currentValue.trim() !== '') {
                                //                                                     var numericValue = parseInt(currentValue);
                                                                                    
                                //                                                     // Check for special characters (backup check)
                                //                                                     if (/[+-]/.test(currentValue)) {
                                //                                                         Swal.fire({
                                //                                                             title: 'Invalid Quantity!',
                                //                                                             text: 'Value cannot contain special characters like - or +',
                                //                                                             icon: 'info',
                                //                                                             confirmButtonText: 'OK',
                                //                                                             customClass: {
                                //                                                                 container: 'swal-on-top'
                                //                                                             },
                                //                                                             didOpen: () => {
                                //                                                                 const swalContainer = document.querySelector('.swal2-container');
                                //                                                                 if (swalContainer) {
                                //                                                                     swalContainer.style.zIndex = '99999';
                                //                                                                 }
                                //                                                             }
                                //                                                         });
                                //                                                         $input.val(initialValue);
                                //                                                         return;
                                //                                                     }

                                //                                                     // Check divisibility
                                //                                                     if (!isNaN(numericValue) && numericValue % parseInt(qtyText) !== 0) {
                                //                                                         Swal.fire({
                                //                                                             title: 'Invalid Quantity!',
                                //                                                             text: 'Value must be divisible by ' + qtyText,
                                //                                                             icon: 'info',
                                //                                                             confirmButtonText: 'OK',
                                //                                                             customClass: {
                                //                                                                 container: 'swal-on-top'
                                //                                                             },
                                //                                                             didOpen: () => {
                                //                                                                 const swalContainer = document.querySelector('.swal2-container');
                                //                                                                 if (swalContainer) {
                                //                                                                     swalContainer.style.zIndex = '99999';
                                //                                                                 }
                                //                                                             }
                                //                                                         });
                                //                                                         $input.val(initialValue);
                                //                                                     }
                                //                                                 }
                                //                                             });

                                //                                             // Add paste event handling
                                //                                             $(this).find('input.quantity-input').on('paste', function () {
                                //                                                 var $input = $(this);
                                //                                                 var initialValue = $input.data('original');

                                //                                                 setTimeout(function() {
                                //                                                     var currentValue = $input.val();
                                                                                    
                                //                                                     // Check for special characters in pasted content
                                //                                                     if (/[+-]/.test(currentValue)) {
                                //                                                         Swal.fire({
                                //                                                             title: 'Invalid Quantity!',
                                //                                                             text: 'Value cannot contain special characters like - or +',
                                //                                                             icon: 'info',
                                //                                                             confirmButtonText: 'OK',
                                //                                                             customClass: {
                                //                                                                 container: 'swal-on-top'
                                //                                                             },
                                //                                                             didOpen: () => {
                                //                                                                 const swalContainer = document.querySelector('.swal2-container');
                                //                                                                 if (swalContainer) {
                                //                                                                     swalContainer.style.zIndex = '99999';
                                //                                                                 }
                                //                                                             }
                                //                                                         });
                                //                                                         $input.val(initialValue);
                                //                                                     }
                                //                                                 }, 10);
                                //                                             });
                                //                                         }
                                //                                     } else if (withRemaining) {
                                //                                         if ($(this).hasClass('item-qty-drafts')) {
                                //                                             var currentText = $(this).text().trim();
                                //                                             var $currentTd = $(this);

                                //                                             $(this).html(`
                                //                                                 <input type="number" 
                                //                                                 id="item-qty"
                                //                                                 value="${currentText == 0 ? '' : currentText}" 
                                //                                                 class="form-control quantity-input" 
                                //                                                 style="width: 80%;
                                //                                                 background: transparent;
                                //                                                 border: none;
                                //                                                 -webkit-box-shadow: none;
                                //                                                 -moz-box-shadow: none;
                                //                                                 text-align: center;"
                                //                                                 min="0"
                                //                                                 data-original="${currentText}"
                                //                                                 data-column-index="${index}"
                                //                                                 readonly
                                //                                             >
                                //                                             `);
                                //                                         }
                                //                                     }
                                //                                 });

                                //                                 var $noColumn = $row.find('td:nth-child(0)');

                                //                                 // delete button functionality
                                //                                 $row.find('.delete-draft-row-btn').click(function () {
                                //                                     var $currentRow = $(this).closest('tr');
                                //                                     var rowId = $currentRow.data('id');
                                //                                     console.log('Row ID:', rowId);

                                //                                     // SweetAlert confirmation
                                //                                     Swal.fire({
                                //                                         title: 'Do you want to remove the selected item?',
                                //                                         icon: 'warning',
                                //                                         showCancelButton: true,
                                //                                         confirmButtonColor: '#3085d6',
                                //                                         cancelButtonColor: '#d33',
                                //                                         confirmButtonText: 'Yes',
                                //                                         customClass: {
                                //                                             container: 'swal-on-top'
                                //                                         },
                                //                                         didOpen: () => {
                                //                                             // Ensure SweetAlert appears above modal
                                //                                             const swalContainer = document.querySelector('.swal2-container');
                                //                                             if (swalContainer) {
                                //                                                 swalContainer.style.zIndex = '99999';
                                //                                             }
                                //                                         }
                                //                                     }).then((result) => {
                                //                                         if (result.isConfirmed) {
                                //                                             // Show success message
                                //                                             Swal.fire({
                                //                                                 title: 'Removed!',
                                //                                                 text: 'The item has been removed. Item will be permanently deleted after saving changes.',
                                //                                                 icon: 'success',
                                //                                                 customClass: {
                                //                                                     container: 'swal-on-top'
                                //                                                 },
                                //                                                 didOpen: () => {
                                //                                                     // Ensure SweetAlert appears above modal
                                //                                                     const swalContainer = document.querySelector('.swal2-container');
                                //                                                     if (swalContainer) {
                                //                                                         swalContainer.style.zIndex = '99999';
                                //                                                     }
                                //                                                 }
                                //                                             });

                                //                                             toDeleteDrafts.push(rowId);
                                //                                             $currentRow.remove();
                                //                                             $('#delete_draft_id').val(toDeleteDrafts.join(','));
                                //                                         }
                                //                                     });
                                //                                 });
                                //                             });

                                //                         },
                                //                         error: function(xhr, status, error) {
                                //                             console.error('AJAX Error:', error);
                                //                             console.error('Status:', status);
                                //                             console.error('Response:', xhr.responseText);
                                //                         }
                                //                     });
                                //                 });
                                //             });
                                //         }
                                //     }
                                // });

                                // ==================================================================================================================================================================================

                                // Update header rows dynamically
                                var $thead = $('#bom-items-table thead');
                                var $itemNoRow = $thead.find('tr:nth-child(1)');
                                var $qtyRow = $thead.find('tr:nth-child(2)');
                                var $totalRow = $thead.find('tr:nth-child(3)');

                                // Clear existing dynamic columns by class
                                $itemNoRow.find('.dynamic-header').remove();
                                $qtyRow.find('.dynamic-header').remove();
                                $totalRow.find('.dynamic-header').remove();

                                // Add item numbers to the first row with a class
                                itemNumbers.forEach(function (itemNo) {
                                    $itemNoRow.append($('<th>', {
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

                                // Add panel names to the third row with a class
                                panelNames.forEach(function (panel) {
                                    $totalRow.append($('<th>', {
                                        class: 'dynamic-header',
                                        style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                        text: panel
                                    }));
                                });

                                // ==================================================================================================================================================================================

                                // bom_itemss_table
                                // Update header rows dynamically
                                var $bomThead = $('#bom-itemss-table thead');
                                var $bomItemNoRow = $bomThead.find('tr:nth-child(1)');
                                var $bomQtyRow = $bomThead.find('tr:nth-child(2)');
                                var $bomTotalRow = $bomThead.find('tr:nth-child(3)');

                                // Clear existing dynamic columns by class
                                $bomItemNoRow.find('.dynamic-header').remove();
                                $bomQtyRow.find('.dynamic-header').remove();
                                $bomTotalRow.find('.dynamic-header').remove();

                                // Add item numbers to the first row with a class
                                itemNumbers.sort(function(a, b) {
                                    return parseInt(a) - parseInt(b);
                                });

                                // Add item numbers to the first row with a class
                                itemNumbers.forEach(function (itemNo) {
                                    // Find the prod_line for this item number
                                    $.ajax({
                                        type: "POST",
                                        url: handler,
                                        data: {
                                            action: 'get_prod_line',
                                            item_no: itemNo
                                        },
                                        dataType: "json",
                                        success: function (response) {
                                            // console.log('Response:', response);
                                            if (response.prod_line) {
                                                // Find the correct position to insert based on itemNo
                                                var $existingHeaders = $bomItemNoRow.find('.dynamic-header');
                                                var inserted = false;
                                                
                                                $existingHeaders.each(function(index, header) {
                                                    var headerItemNo = parseInt($(header).text());
                                                    if (parseInt(itemNo) < headerItemNo) {
                                                        $(header).before($('<th>', {
                                                            class: 'dynamic-header',
                                                            style: 'font-size: .75rem; font-weight: bold; min-width: 25px; max-width: 25px;',
                                                            'data-prod-line': response.prod_line,
                                                            text: itemNo
                                                        }));
                                                        inserted = true;
                                                        return false; // break the loop
                                                    }
                                                });
                                                
                                                // If not inserted (largest number), append to end
                                                if (!inserted) {
                                                    $bomItemNoRow.append($('<th>', {
                                                        class: 'dynamic-header',
                                                        style: 'font-size: .75rem; font-weight: bold; min-width: 25px; max-width: 25px;',
                                                        'data-prod-line': response.prod_line,
                                                        text: itemNo
                                                    }));
                                                }
                                            }
                                        }
                                    });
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
                                    $bomQtyRow.append($('<th>', {
                                        class: 'dynamic-header',
                                        style: 'font-size: .75rem; font-weight: bold; min-width: 25px; max-width: 25px;',
                                        text: qtyValue
                                    }));
                                });

                                // Add panel names to the third row with a class
                                panelNames.forEach(function (panel) {
                                    $bomTotalRow.append($('<th>', {
                                        class: 'dynamic-header',
                                        style: 'font-size: .75rem; font-weight: bold; min-width: 25px; max-width: 25px;',
                                        text: panel
                                    }));
                                });

                                // ==================================================================================================================================================================================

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
                                        text: 'PAR'
                                    }));
                                });

                                // ==================================================================================================================================================================================

                                // Update headers for Addendum Items (tab3)
                                var $tab2Thead = $('#tab3 thead');
                                var $tab2ItemNoRow = $tab2Thead.find('tr:nth-child(1)');
                                var $tab2QtyRow = $tab2Thead.find('tr:nth-child(2)');
                                var $tab2TotalRow = $tab2Thead.find('tr:nth-child(3)');

                                // Clear existing dynamic headers
                                $tab2ItemNoRow.find('.dynamic-header').remove();
                                $tab2QtyRow.find('.dynamic-header').remove();
                                $tab2TotalRow.find('.dynamic-header').remove();

                                // Populate headers for tab3 Addendum
                                itemNumbers.forEach(function (itemNo) {
                                    $tab2ItemNoRow.append($('<th>', {
                                        class: 'dynamic-header',
                                        style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                        text: itemNo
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

                                // Add panel names for tab3 Addendum
                                panelNames.forEach(function (panel) {
                                    $tab2TotalRow.append($('<th>', {
                                        class: 'dynamic-header',
                                        style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                        text: panel
                                    }));
                                });
                            } else {
                                // No items found
                                tbody.append('<tr><td colspan="20" class="text-center">No items found for this sales order.</td></tr>');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error("AJAX Error:", status, error);
                            alert('Error fetching data: ' + error);
                        }
                    });
                } else {
                    // Clear fields if no SO number selected
                    $('#prject_name').val('');
                    $('#cust_name').val('');
                    $('#bom-items-table tbody').empty();
                }
            });

            // ==================================================================================================================================================

            // Add new row when arrow down is clicked
            document.addEventListener("keydown", function (e) {
                if (e.keyCode === 40) {
                // if (e.keyCode === 40 && $(".nav-tabs .active a").attr('href') === "#tab1" && $(".modal:visible").length === 0) {

                    navTab = $(".nav-tabs .active a").attr('href');

                    // alert(navTab);

                    if (navTab === "#tab1" && !$(".modal").hasClass("in")) {
                        const $table = $("#bom-itemss-table tbody");
                        if (!$table.length) return;

                        const $row = $("<tr>").addClass("newly-added");

                        // newRow_Number = $("#bom-itemss-table tr:last").find("td:nth-child(4) input').val()") + 1;
                        // newRow_Number = parseInt($("#bom-itemss-table tr:last").find("td:nth-child(3) input").val(), 10) + 1;
                        newRow_Number = $("#bom-itemss-table tbody tr").length + 1;

                        // Column 1: Delete button
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle;">
                                <button class="btn btn-sm delete-added-row-btn ml-2" style="margin-left: 5px; background: transparent; border: none;" data-item-id="">
                                    <i class="fas fa-trash" style="color: red;"></i>
                                </button>
                            </td>
                        `);

                        // Column 2: Row Number
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle;">
                                <input type="text" class="form-control newRowNumber" 
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${newRow_Number}">
                            </td>
                        `);

                        // Column 3: Symbol
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle;">
                                <input type="text" class="form-control newRowType" list="type-list"
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                            </td>
                        `);

                        // Column 4: Model
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle;">
                                <textarea class="form-control newRowOrdCode"
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center; resize: none;"
                                    rows="3"></textarea>
                            </td>
                        `);

                        // Column 5: Description
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle;">
                                <input type="text" list="description-list" class="form-control newRowDescription" 
                                    style="flex-grow: 1; width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" 
                                    placeholder="Select description" title="Select description">
                            </td>
                        `);

                        // Column 6: Ampacity
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle;">
                                <input type="text" class="form-control newRowAmpacity" list="ampacity-list"
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                            </td>
                        `);

                        // Column 7: Wire Size
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle;">
                                <input type="text" class="form-control newRowWireSize" readonly
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                            </td>
                        `);

                        // Column 8: Selection
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle; background-color: #fff;">
                                <input type="text" class="form-control newRowSelection" placeholder="Select Lugs" list="lugs-type-list"
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                            </td>
                        `);

                        // Column 9: Lugs
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle; background-color: #fff;">
                                <input type="text" class="form-control newRowLugs" readonly
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                            </td>
                        `);

                        // Column 10: Grounds
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle; background-color: #fff;">
                                <input type="text" class="form-control newRowGrounds" readonly
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                            </td>
                        `);

                        // Column 11: Ordering Unit
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle; background-color: #fff;">
                                <input type="text" class="form-control newOrderingUnit" placeholder="Select Unit" list="unit-list"
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                            </td>
                        `);

                        // Column 12: Total
                        $row.append(`
                            <td style="background-color: #daeef3; text-align: center; vertical-align: middle; position:sticky; left: 1650px; border-right: 5px solid #8c8c8c;">
                                <input type="text" class="form-control newRowTotal" readonly
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                            </td>
                        `);

                        // Columns 13 onward: Dynamic quantity columns (match header count)
                        const $existingRow = $("#bom-itemss-table tbody tr").first();
                        let dynamicColumnCount = 0;

                        if ($existingRow.length) {
                            // Count from an existing row's total columns
                            const totalColumns = $existingRow.find('td').length;
                            dynamicColumnCount = totalColumns - 12; // Subtract the 12 fixed columns
                        } else {
                            // Fallback: count quantity headers from row 2 (the numbers: 1, 1, 1, etc.)
                            dynamicColumnCount = $("#bom-itemss-table thead tr:nth-child(2) th").filter(function() {
                                return $(this).text().trim().match(/^\d+$/);
                            }).length;
                        }

                        console.log('Dynamic Columns:', dynamicColumnCount);

                        for (let i = 0; i < dynamicColumnCount; i++) {
                            $row.append(`
                                <td style="text-align: center; vertical-align: middle;">
                                    <input type="number" class="form-control quantity-input"
                                        style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;"
                                        min="0" value="0" data-original="0">
                                </td>
                            `);
                        }

                        // $(document).off('change', '.newRowAmpacity').on('change', '.newRowAmpacity', function () {
                        //     var selectedValue = $(this).val();
                        //     var $row = $(this).closest('tr');

                        //     console.log('Selected Ampacity:', selectedValue);

                        //     $.ajax({
                        //         type: "POST",
                        //         url: handler,
                        //         data: {
                        //             action: 'get_amp_data',
                        //             ampacity: selectedValue
                        //         },
                        //         dataType: "json",
                        //         success: function (response) {
                        //             console.log('Full Response:', response);
                                    
                        //             if (response.success && response.data) {
                        //                 console.log('Data:', response.data);
                        //                 $row.find('input.newRowWireSize').val(response.data.wire_size || '');
                        //                 $row.find('input.newRowLugs').val(response.data.crimmping_lugs_commercial || '');
                        //                 $row.find('input.newRowGrounds').val(response.data.ground || '');

                        //                 var amp_id = response.data.id;

                        //                 $(document).off('change', '.newRowSelection').on('change', '.newRowSelection', function () {
                        //                     var selectedValue = $(this).val();
                                            
                        //                     // Get the data from the parent row (tr)
                        //                     var $row = $(this).closest('tr');
                                            
                        //                     // Get all quantity inputs in the dynamic columns (after the Total column)
                        //                     var $quantityInputs = $row.find('input.quantity-input');
                                            
                        //                     // Array to store prod_line values from columns with qty > 0
                        //                     var prodLinesWithQty = [];
                                            
                        //                     // Check each quantity input
                        //                     $quantityInputs.each(function(index) {
                        //                         var qtyValue = parseFloat($(this).val()) || 0;
                                                
                        //                         if (qtyValue > 0) {
                        //                             // Get the corresponding header from the first row
                        //                             var $header = $('#bom-itemss-table thead tr:nth-child(1) th.dynamic-header').eq(index);
                        //                             var prodLine = $header.data('prod-line');
                                                    
                        //                             if (prodLine && !prodLinesWithQty.includes(prodLine)) {
                        //                                 prodLinesWithQty.push(prodLine);
                        //                                 console.log('Prod Line:', prodLinesWithQty);
                        //                             }
                        //                         }
                        //                     });
                                            
                        //                     // Check if any columns have qty > 0
                        //                     if (prodLinesWithQty.length === 0) {
                        //                         Swal.fire({
                        //                             title: 'No Quantity Added!',
                        //                             text: 'Kindly add a qty first on the Item # you want to add the Lugs. Thank you!',
                        //                             icon: 'warning',
                        //                             confirmButtonText: 'OK'
                        //                         });
                                                
                        //                         // Clear the selection
                        //                         $(this).val('');
                        //                         return;
                        //                     }
                        //                     else {
                        //                         var ampId = amp_id;
                        //                         var prodLine = prodLinesWithQty;
                        //                         var projType = $('#proj_type').val();

                        //                         if (selectedValue === 'Crimping Lugs') {
                        //                             if (projType === 'COMMERCIAL') {
                        //                                 $.ajax({
                        //                                     type: "POST",
                        //                                     url: handler,
                        //                                     data: {
                        //                                         action: 'get_crimping_lugs_comm',
                        //                                         amp_id: ampId,
                        //                                         prod_line: prodLine
                        //                                     },
                        //                                     dataType: "json",
                        //                                     success: function (response) {
                        //                                         console.log('Response:', response);
                        //                                         if (response.crimping_lugs_commercial) {
                        //                                             $row.find('td:nth-child(9) input').val(response.crimping_lugs_commercial);
                        //                                         } else {
                        //                                             $row.find('td:nth-child(9) input').val('');
                        //                                         }
                        //                                     },
                        //                                     error: function(xhr, status, error) {
                        //                                         console.error('AJAX Error:', status, error);
                        //                                     }
                        //                                 });
                        //                             } else if (projType === 'JAPANESE') {
                        //                                 $.ajax({
                        //                                     type: "POST",
                        //                                     url: handler,
                        //                                     data: {
                        //                                         action: 'get_crimping_lugs_jap',
                        //                                         amp_id: ampId,
                        //                                         prod_line: prodLine
                        //                                     },
                        //                                     dataType: "json",
                        //                                     success: function (response) {
                        //                                         console.log('Response:', response);
                        //                                         if (response.crimping_lugs_jap) {
                        //                                             $row.find('td:nth-child(9) input').val(response.crimping_lugs_jap);
                        //                                         } else {
                        //                                             $row.find('td:nth-child(9) input').val('');
                        //                                         }
                        //                                     },
                        //                                     error: function(xhr, status, error) {
                        //                                         console.error('AJAX Error:', status, error);
                        //                                     }
                        //                                 });
                        //                             }
                        //                         } else if (selectedValue === 'Mechanical Lugs') {
                        //                             $row.find('td:nth-child(9) input').val(origMLugs);
                        //                         }
                        //                     }
                                            
                        //                     // If there are quantities, proceed with your logic
                        //                     console.log('Prod Lines with quantities:', prodLinesWithQty);
                        //                     alert('Selected: ' + selectedValue + '\nProd Lines: ' + prodLinesWithQty.join(', '));
                        //                 });
                        //             } else {
                        //                 console.log('No data found or error:', response.message || response.error);
                        //                 $row.find('input.newRowWireSize').val('');
                        //                 $row.find('input.newRowLugs').val('');
                        //                 $row.find('input.newRowGrounds').val('');
                        //             }
                        //         },
                        //         error: function(xhr, status, error) {
                        //             console.error('AJAX Error:', error);
                        //             console.error('Response:', xhr.responseText);
                        //         }
                        //     });
                            
                        //     // alert(selectedValue);
                        // });

                        $(document).off('change', '.newRowDescription').on('change', '.newRowDescription', function () {
                            var selectedValue = $(this).val();
                            var $row = $(this).closest('tr');
                            var ampacityValue;

                            if (selectedValue.match(/\d+AT/)) {
                                ampacityValue = selectedValue.split('AT')[0];
                            } else {
                                ampacityValue = '';
                            }

                            $row.find('input.newRowAmpacity').val(ampacityValue).trigger('change');
                        });

                        // Store amp_id at row level
                        var rowAmpData = {};

                        $(document).off('change', '.newRowAmpacity').on('change', '.newRowAmpacity', function () {
                            var selectedValue = $(this).val();
                            var $row = $(this).closest('tr');
                            var rowIndex = $row.index();

                            console.log('Selected Ampacity:', selectedValue);

                            $.ajax({
                                type: "POST",
                                url: handler,
                                data: {
                                    action: 'get_amp_data',
                                    ampacity: selectedValue
                                },
                                dataType: "json",
                                success: function (response) {
                                    console.log('Full Response:', response);
                                    
                                    if (response.success && response.data) {
                                        console.log('Data:', response.data);
                                        $row.find('input.newRowWireSize').val(response.data.wire_size || '');
                                        $row.find('input.newRowLugs').val(response.data.crimmping_lugs_commercial || '');
                                        $row.find('input.newRowGrounds').val(response.data.ground || '');

                                        // Store amp_id and mechanical lugs for this row
                                        rowAmpData[rowIndex] = {
                                            amp_id: response.data.id,
                                            mechanical_lugs: response.data.mechanical_lugs,
                                            crimping_lugs_commercial: response.data.crimmping_lugs_commercial,
                                            crimping_lugs_commercial_LVSG: response.data.crimping_lugs_commercial_LVSG,
                                            crimping_lugs_jap: response.data.crimmping_lugs_japanese
                                        };
                                    } else {
                                        console.log('No data found or error:', response.message || response.error);
                                        $row.find('input.newRowWireSize').val('');
                                        $row.find('input.newRowLugs').val('');
                                        $row.find('input.newRowGrounds').val('');
                                        
                                        // Clear stored data for this row
                                        delete rowAmpData[rowIndex];
                                    }
                                },
                                error: function(xhr, status, error) {
                                    console.error('AJAX Error:', error);
                                    console.error('Response:', xhr.responseText);
                                }
                            });
                        });

                        // Separate event handler for newRowSelection (outside of newRowAmpacity)
                        $(document).off('change', '.newRowSelection').on('change', '.newRowSelection', function () {
                            var selectedValue = $(this).val();
                            var $row = $(this).closest('tr');
                            var rowIndex = $row.index();
                            
                            // Check if amp data exists for this row
                            if (!rowAmpData[rowIndex]) {
                                Swal.fire({
                                    title: 'Please Select Ampacity First!',
                                    text: 'You need to select an ampacity value before selecting lugs.',
                                    icon: 'warning',
                                    confirmButtonText: 'OK'
                                });
                                $(this).val('');
                                return;
                            }
                            
                            // Get all quantity inputs in the dynamic columns
                            var $quantityInputs = $row.find('input.quantity-input');
                            
                            // Array to store prod_line values from columns with qty > 0
                            var prodLinesWithQty = [];
                            
                            // Check each quantity input
                            $quantityInputs.each(function(index) {
                                var qtyValue = parseFloat($(this).val()) || 0;
                                
                                if (qtyValue > 0) {
                                    // Get the corresponding header from the first row
                                    var $header = $('#bom-itemss-table thead tr:nth-child(1) th.dynamic-header').eq(index);
                                    var prodLine = $header.data('prod-line');
                                    
                                    if (prodLine && !prodLinesWithQty.includes(prodLine)) {
                                        prodLinesWithQty.push(prodLine);
                                        console.log('Prod Line:', prodLine);
                                    }
                                }
                            });
                            
                            // Check if any columns have qty > 0
                            if (prodLinesWithQty.length === 0) {
                                Swal.fire({
                                    title: 'No Quantity Added!',
                                    text: 'Kindly add a qty first on the Item # you want to add the Lugs. Thank you!',
                                    icon: 'warning',
                                    confirmButtonText: 'OK'
                                });
                                
                                // Clear the selection
                                $(this).val('');
                                return;
                            }
                            
                            // Get amp data for this row
                            var ampId = rowAmpData[rowIndex].amp_id;
                            var mechanicalLugs = rowAmpData[rowIndex].mechanical_lugs;
                            var prodLine = prodLinesWithQty[0];
                            var projType = $('#proj_type').val();

                            console.log('Prod Lines with quantities:', prodLinesWithQty);

                            if (selectedValue === 'Crimping Lugs') {
                                if (projType === 'COMMERCIAL') {
                                    $.ajax({
                                        type: "POST",
                                        url: handler,
                                        data: {
                                            action: 'get_crimping_lugs_comm',
                                            amp_id: ampId,
                                            prod_line: prodLine
                                        },
                                        dataType: "json",
                                        success: function (response) {
                                            console.log('Crimping Lugs Commercial Response:', response);
                                            if (response.crimping_lugs_commercial) {
                                                $row.find('input.newRowLugs').val(response.crimping_lugs_commercial);
                                                $row.find('input.newRowType').val("CL");
                                            } else {
                                                $row.find('input.newRowLugs').val('');
                                            }
                                        },
                                        error: function(xhr, status, error) {
                                            console.error('AJAX Error:', status, error);
                                        }
                                    });
                                } else if (projType === 'JAPANESE') {
                                    $.ajax({
                                        type: "POST",
                                        url: handler,
                                        data: {
                                            action: 'get_crimping_lugs_jap',
                                            amp_id: ampId,
                                            prod_line: prodLine
                                        },
                                        dataType: "json",
                                        success: function (response) {
                                            console.log('Crimping Lugs Japanese Response:', response);
                                            if (response.crimping_lugs_jap) {
                                                $row.find('input.newRowLugs').val(response.crimping_lugs_jap);
                                                $row.find('input.newRowType').val("CL");
                                            } else {
                                                $row.find('input.newRowLugs').val('');
                                            }
                                        },
                                        error: function(xhr, status, error) {
                                            console.error('AJAX Error:', status, error);
                                        }
                                    });
                                }
                            } else if (selectedValue === 'Mechanical Lugs') {
                                $row.find('input.newRowLugs').val(mechanicalLugs);
                                $row.find('input.newRowType').val("ML");
                            }
                        });

                        // Add keypress event for special character prevention
                        $row.find('input.quantity-input').on('keypress', function (e) {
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
                        $row.find('input.quantity-input').on('keydown', function (e) {
                            if (e.which === 13 || e.keyCode === 13) { // Enter key
                                e.preventDefault(); // Prevent default Enter behavior
                                
                                var $input = $(this);
                                var initialValue = $input.data('original');
                                var currentValue = $input.val();
                                
                                // Get the column index
                                var columnIndex = $input.closest('td').index();
                                
                                var secondRowHeaders = $('#bom-itemss-table thead tr:nth-child(2) th');
                                var qtyText = secondRowHeaders.eq(columnIndex - 12).text().trim();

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

                        $row.find('input.quantity-input').on('blur', function () {
                            var $input = $(this);
                            var initialValue = $input.data('original');
                            var currentValue = $input.val();
                            
                            // Get the column index
                            var columnIndex = $(this).closest('td').index();
                            
                            var secondRowHeaders = $('#bom-itemss-table thead tr:nth-child(2) th');

                            var qtyText = secondRowHeaders.eq(columnIndex - 12).text().trim();
                            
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
                        $row.find('input.quantity-input').on('paste', function () {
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
                            }, 7);
                        });

                        $table.append($row);

                    } else if ($("#drafts-modal").hasClass("in")) {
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
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" value="${newRow_Number_drafts}">
                            </td>
                        `);

                        // Column 3: Type
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle;">
                                <input type="text" class="form-control newRowTypeDraft" list="type-list"
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                            </td>
                        `);

                        // Column 4: Model
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle;">
                                <input type="text" class="form-control newRowModelDraft" list="model-list"
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                            </td>
                        `);

                        // Column 5: Order Code
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle;">
                                <textarea class="form-control newRowOrdCodeDraft"
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center; resize: none;"
                                    rows="3"></textarea>
                            </td>
                        `);

                        // Column 6: Description (with container)
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle;">
                                <div class="description-container">
                                    <div additional-descriptions-wrapper style="display: flex; flex-direction: row; align-items: center; margin-bottom: 5px;">
                                        <input type="text" list="description-list" class="form-control new-additional-description-selectionDraft" 
                                            style="flex-grow: 1; width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" 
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
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                            </td>
                        `);

                        // Column 8: Partial
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle;">
                                <input type="text" class="form-control newRowPartialDraft" readonly
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                            </td>
                        `);

                        // Column 9: Remaining
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle;">
                                <input type="text" class="form-control newRowRemainingDraft" readonly
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;">
                            </td>
                        `);

                        // Column 10: Remarks
                        $row.append(`
                            <td style="text-align: center; vertical-align: middle;">
                                <textarea class="form-control newRowRemarksDraft" style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;"></textarea>
                            </td>
                        `);

                        // Column 11: Total
                        $row.append(`
                            <td style="background-color: #daeef3; text-align: center; vertical-align: middle;">
                                <input type="text" class="form-control newRowTotalDraft" readonly
                                    style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;" row="3">
                            </td>
                        `);

                        // Columns 11 onward: Dynamic quantity columns (match header count)
                        const headerCount = $("#drafts-info-table thead tr:first-child th").length;
                        const quantityColumnStartIndex = 11; // 0-based index, so 11th column

                        for (let i = quantityColumnStartIndex; i < headerCount; i++) {
                            $row.append(`
                                <td style="text-align: center; vertical-align: middle;">
                                    <input type="number" class="form-control quantity-inputDraft"
                                        style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center;"
                                        min="0" value="0" data-original="0">
                                </td>
                                <td style="background-color: #f2f2f2; text-align: center; vertical-align: middle;">
                                    <input type="number" class="form-control partial-inputDraft"
                                        style="width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-align: center; text-decoration: underline;"
                                        min="0" value="0" data-original="0">
                                </td>
                            `);
                        }

                        // Add keypress event for special character prevention
                        $row.find('input.quantity-inputDraft').on('keypress', function (e) {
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
                        $row.find('input.quantity-inputDraft').on('keydown', function (e) {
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

                        $row.find('input.quantity-inputDraft').on('blur', function () {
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
                        $row.find('input.quantity-inputDraft').on('paste', function () {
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

                        $table.append($row);
                    }
                    
                    
                }
            });

            // ==================================================================================================================================================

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

            // ==================================================================================================================================================

            // generate bom button click handler
            $('#generate-bom').click(function(e) {
                // Prevent default form submission
                e.preventDefault();

                // Get selected item IDs, specifically from the bom tab
                var selectedItemIds = [];
                $('#tab2 .item-checkbox:checked').each(function() {
                    selectedItemIds.push($(this).data('item-id'));
                });

                // Check if any items are selected
                if (selectedItemIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Items Selected',
                        text: 'Please select at least one item from the tab 2 to generate the BOM.'
                    });
                    return;
                }

                // Create a form dynamically to submit selected items
                var $form = $('<form>', {
                    'action': '',
                    'method': 'POST'
                });

                // Add hidden inputs
                $('<input>')
                    .attr('type', 'hidden')
                    .attr('name', 'generate_bom')
                    .val('true')
                    .appendTo($form);

                // Add selected item IDs
                selectedItemIds.forEach(function(itemId) {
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
                    .val($('#so_number').val())
                    .appendTo($form);

                // Append form to body and submit
                $form.appendTo('body').submit();
            });

            // ==================================================================================================================================================

            // generate bom addendum button click handler
            $('#generate-bom-addendum').click(function(e) {
                // Prevent default form submission
                e.preventDefault();

                // Get selected item IDs, specifically from the bom tab
                var selectedItemIds = [];
                $('#tab3 .addendum-checkbox:checked').each(function() {
                    selectedItemIds.push($(this).data('item-id'));
                });

                // Check if any items are selected
                if (selectedItemIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Items Selected',
                        text: 'Please select at least one item from the tab 3 to generate the BOM Addendum.'
                    });
                    return;
                }

                // Create a form dynamically to submit selected items
                var $form = $('<form>', {
                    'action': '',
                    'method': 'POST'
                });

                // Add hidden inputs
                $('<input>')
                    .attr('type', 'hidden')
                    .attr('name', 'generate_bom_addendum')
                    .val('true')
                    .appendTo($form);

                // Add selected item IDs
                selectedItemIds.forEach(function(itemId) {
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
                    .val($('#so_number').val())
                    .appendTo($form);

                // Append form to body and submit
                $form.appendTo('body').submit();
            });

            // ==================================================================================================================================================
            
            // Select/Deselect all checkboxes
            $(document).on('change', '#select-all-addendum-items', function() {
                $('.item-checkbox').prop('checked', $(this).prop('checked'));
            });

            // Prevent select-all checkbox from being checked when manually unchecking items
            $(document).on('change', '.item-checkbox', function() {
                var allChecked = $('.item-checkbox').length === $('.item-checkbox:checked').length;
                $('#select-all-addendum-items').prop('checked', allChecked);
            });

            // ==================================================================================================================================================

            $(document).on('change', '#select-all-bom-addendum-items', function() {
                $('.addendum-checkbox').prop('checked', $(this).prop('checked'));
            });

            // Prevent select-all checkbox from being checked when manually unchecking items
            $(document).on('change', '.addendum-checkbox', function() {
                var allChecked = $('.addendum-checkbox').length === $('.addendum-checkbox:checked').length;
                $('#select-all-bom-addendum-items').prop('checked', allChecked);
            });

            // ==================================================================================================================================================
            
            // Update select-all checkbox functionality
            $('#select-all-addendum-items').change(function() {
                const isChecked = $(this).prop('checked');
                $('.item-checkbox').prop('checked', isChecked);
            });

            $('#select-all-bom-addendum-items').change(function() {
                const isChecked = $(this).prop('checked');
                $('.addendum-checkbox').prop('checked', isChecked);
            });

            // ==================================================================================================================================================

            // $('#save').click(function (e) {
            //     e.preventDefault();
                
            //     // if (!isEditing) return;

            //     // Collect edited items and quantity changes
            //     var editedItems = [];
            //     var quantityUpdates = [];
            //     var quantityAddition = [];
            //     var addedItems = [];
            //     var partialItems = [];
            //     var validationFailed = false;

            //     var rowNums = [];

            //     // Loop through all rows
            //     $('#bom-itemss-table tbody tr').each(function () {
            //         var $row = $(this);

            //         if ($row.hasClass('newly-added')) {
            //             Swal.fire({
            //                 title: 'Enter Item Details',
            //                 html:
            //                     '<input id="swal-type" list="boc-types-list" class="swal2-input" placeholder="Type">' +
            //                     '<input id="swal-model" list="boc-models-list" class="swal2-input" placeholder="Model">' +
            //                     '<input id="swal-brand" list="boc-brands-list" class="swal2-input" placeholder="Brand">'
            //                 ,
            //                 confirmButtonText: 'Add Item',
            //                 showCancelButton: true,
            //                 preConfirm: () => {
            //                     var type = $('#swal-type').val().trim();
            //                     var model = $('#swal-model').val().trim();
            //                     var brand = $('#swal-brand').val().trim();

            //                     if (type === '' || model === '' || brand === '') {
            //                         Swal.showValidationMessage('Please fill in all fields');
            //                         return null;
            //                     }

            //                     return {
            //                         type: type,
            //                         model: model,
            //                         brand: brand
            //                     };
            //                 }
            //             }).then((result) => {
            //                 if (result.isConfirmed) {
            //                     let baseItem = {
            //                         // 1-based index
            //                         type: result.value.type,
            //                         model: result.value.model,
            //                         brand: result.value.brand,
            //                         symbol: $row.find('td:nth-child(3) input').val(),
            //                         ord_code: $row.find('td:nth-child(4) textarea.newRowOrdCode').val(),
            //                         description: $row.find('td:nth-child(5) input.newRowDescription').val(),
            //                         ampacity: $row.find('td:nth-child(6) input.newRowAmpacity').val(),
            //                         wire_size: $row.find('td:nth-child(7) input.newRowWireSize').val(),
            //                         lugs: $row.find('td:nth-child(9) input.newRowLugs').val(),
            //                         ordering_unit: $row.find('td:nth-child(11) input').val()
            //                     };

            //                     const totalColumns = $row.find('td').length;

            //                     $row.find('td:nth-child(n+8) input.quantity-input').each(function (index) {
            //                         const $cell = $(this);
            //                         const qty = parseInt($cell.val()) || 0;

            //                         if (qty > 0) {
            //                             const headerText = $('#bom-itemss-table thead tr:first-child th:nth-child(' + (index + 8) + ')').text().trim();

            //                             addedItems.push({
            //                                 ...baseItem,
            //                                 item_no: headerText,
            //                                 item_qty: qty
            //                             });
            //                         }
            //                     });

            //                     alert("Added");

            //                     return; // Skip rest of the loop for this row
            //                 }
            //             });
            //         }

            //         // Existing row logic for edits
            //         var newDescription = $row.find('td:nth-child(5) textarea.original-description').val().trim();
            //         var originalDescription = $row.data('orig-description');
                    
            //         var symbol = $row.find('td:nth-child(3) input').val().trim();
            //         var ord_code = $row.find('td:nth-child(4) textarea.finalOrdCode').val().trim();
            //         var ordering_unit = $row.find('td:nth-child(11) input').val();
            //         var description = newDescription;

            //         // alert($row.data('orig-description') + " + " + " = " + fullDescription);

            //         var isEdited = false;
            //         var edit = [];
            //         var changes = [];

            //         // Check each field for changes
            //         if (symbol != $row.attr('data-bom-symbol')) {
            //             isEdited = true;
            //             changes.push("Symbol changed");
            //         }

            //         if (ord_code != $row.attr('data-orig-ord-code')) {
            //             isEdited = true;
            //             changes.push("Ordering code changed");
            //         }

            //         if (ordering_unit != $row.attr('data-orig-unit-of-pcs')) {
            //             isEdited = true;
            //             changes.push("Ordering unit changed");
            //         }

            //         if (description != originalDescription) {
            //             isEdited = true;
            //             changes.push("Description changed");
            //         }

            //         // If any changes detected
            //         // if (isEdited) {
            //         //     edit.push($row.find('td:nth-child(2) input').val());
            //         //     alert("Changes detected in row no. " + edit + ".\n\nChanges: " + changes.join("\n"));
            //         //     alert(symbol + " === " + $row.attr('data-bom-symbol') + "\n\n" +
            //         //         ord_code + " === " + $row.attr('data-orig-ord-code') + "\n\n" +
            //         //         ordering_unit + " === " + $row.attr('data-orig-unit-of-pcs') + "\n\n" +
            //         //         originalDescription + " === " + description + "\n\n" +
            //         //         "Is Edited: " + isEdited);
            //         // }

            //         // If any change, add to editedItems
            //         if (isEdited) {
            //             // alert($row.data('orig-description') + " + " + " = " + fullDescription);
            //             editedItems.push({
            //                 so_number: $('#so_number').val(),
            //                 orig_type: $row.attr('data-orig-type').trim(),
            //                 orig_model: $row.attr('data-orig-model'),
            //                 orig_brand: $row.attr('data-orig-brand'),
            //                 orig_amp_id: $row.attr('data-orig-amp-id'),
            //                 orig_symbol: $row.attr('data-bom-symbol'),
            //                 orig_ord_code: $row.attr('data-orig-ord-code'),
            //                 orig_description: $row.attr('data-orig-description'),
            //                 orig_ordering_unit: $row.attr('data-orig-unit-of-pcs'),
            //                 rowNumber: $row.find('td:nth-child(2) input').val(),
            //                 symbol: symbol,
            //                 ord_code: ord_code,
            //                 description: newDescription,
            //                 ordering_unit: ordering_unit
            //                 // partial: partial
            //             });
            //         }

            //         // For QuantityAddition and QuantityUpdates
            //         $row.find('td:nth-child(n+8) input.quantity-input').each(function (index) {
            //             var $input = $(this);
            //             var newValue = parseInt($input.val()) || 0;
            //             var originalValue = parseInt($input.data('original')) || 0;
                        
            //             const headerText = $('#bom-itemss-table thead tr:first-child th:nth-child(' + (index + 8) + ')').text().trim();
            //             const qtyText = $('#bom-itemss-table thead tr:nth-child(2) th.dynamic-header').eq(index).text().trim();

            //             if (newValue !== originalValue) {
            //                 if (originalValue === 0) {

            //                     let baseItem = {
            //                         item_id: $row.data('id'),
            //                         orig_type: $row.data('orig-type'),
            //                         orig_model: $row.data('orig-model'),
            //                         orig_ord_code: $row.data('orig-ord-code'),
            //                         orig_description: $row.data('orig-description'),
            //                         orig_brand: $row.data('orig-brand'),
            //                         orig_amp_id: $row.attr('data-orig-amp-id'),
            //                         orig_lugs: $row.attr('data-orig-lugs'),
            //                         orig_lugs_type: $row.attr('data-orig-lugs-type'),
            //                         orig_pole_multi: $row.attr('data-orig-pole_multiplier'),
            //                         orig_ground_multi: $row.attr('data-orig-ground_multiplier'),
            //                         orig_symbol: $row.attr('data-bom-symbol'),
            //                         orig_ordering_unit: $row.attr('data-orig-unit-of-pcs'),
            //                         rowNumber: $row.find('td:nth-child(2) input').val(),
            //                     };

            //                     quantityAddition.push({
            //                         ...baseItem,
            //                         item_no: headerText,
            //                         item_qty: newValue
            //                     });
            //                 } else {
            //                     quantityUpdates.push({
            //                         item_id: $row.data('id'),
            //                         column_index: index + 13,
            //                         original_value: originalValue,
            //                         new_value: newValue,
            //                         rowNumber: $row.find('td:nth-child(2) input').val(),
            //                         item_no: $('#bom-itemss-table thead tr:first-child th:nth-child(' + (index + 8) + ')').text(),
            //                         orig_type: $row.data('orig-type'),
            //                         orig_model: $row.data('orig-model'),
            //                         orig_ord_code: $row.data('orig-ord-code'),
            //                         orig_description: $row.data('orig-description'),
            //                         orig_brand: $row.data('orig-brand'),
            //                         orig_amp_id: $row.attr('data-orig-amp-id'),
            //                         orig_symbol: $row.attr('data-bom-symbol'),
            //                         orig_ordering_unit: $row.attr('data-orig-unit-of-pcs')
            //                     });
            //                 }

            //             }
            //         });
            //     });

            //     // // for partial items
            //     // $('#p-items-table tbody tr').each(function(rowIndex) {
            //     //     var $row = $(this);
            //     //     var rowNumber = $row.find('td:nth-child(2)').text().trim();
                    
            //     //     // Check if the checkbox is checked
            //     //     var isChecked = $row.find('.item-checkbox-partial').is(':checked');
                    
            //     //     if (isChecked) {
            //     //         // First, check if remarks are filled
            //     //         var orig_remarks = $row.find('td:nth-child(10)').find('textarea.remarks').data('orig-remarks');
            //     //         var remarks = $row.find('td:nth-child(10)').find('textarea.remarks').val();
            //     //         var ordCode = $row.find('td:nth-child(5)').text().trim();

            //     //         // alert("remarks: " + remarks + ", ordCode: " + ordCode);
                        
            //     //         // var hasValidRemarks = remarks && remarks.trim() !== ''; // && remarks !== orig_remarks
            //     //         var hasValidOrdCode = ordCode && ordCode.trim() !== '';
                        
            //     //         // Then, check if at least one partial-qty has been modified
            //     //         var hasModifiedPartialQty = false;
            //     //         var validPartialItems = [];
                        
            //     //         $row.find('input.partial-qty').each(function(inputIndex) {
            //     //             var $input = $(this);
            //     //             var newValue = parseInt($input.val()) || 0;
            //     //             var originalValue = parseInt($input.data('original')) || 0;
            //     //             var initialQty = parseInt($input.data('initial-qty')) || 0 ;

            //     //             // alert("newValue: " + newValue + ", originalValue: " + originalValue + ", initialQty: " + initialQty);
                            
            //     //             // Check if this partial-qty has been modified
            //     //             // if (newValue !== originalValue && newValue > 0 && initialQty === 2 && newValue === 1) {
            //     //             if (newValue !== originalValue && newValue > 0) {
            //     //                 hasModifiedPartialQty = true;
                                
            //     //                 // Calculate the actual column index (accounting for the first 9 columns)
            //     //                 var actualColumnIndex = 12 + inputIndex;
            //     //                 var itemNo = $input.data('item-no');
                                
            //     //                 // Get header text and qty text
            //     //                 const headerText = $('#p-items-table thead tr:first-child th:nth-child(' + actualColumnIndex + ')').text().trim();
            //     //                 const qtyText = $('#p-items-table thead tr:nth-child(2) th.dynamic-header-partial').eq(inputIndex).text().trim();
                                
            //     //                 var productValue = newValue * parseInt(qtyText);
            //     //                 var originalProductValue = originalValue * parseInt(qtyText);
                                
            //     //                 // Validate if the product value is divisible by qty
            //     //                 if (productValue % parseInt(qtyText) !== 0) {
            //     //                     alert("Invalid Quantity! Added value (" + productValue + ") not saved.\n\nValue must be divisible by " + qtyText + ".");
            //     //                     validationFailed = true;
            //     //                     return false; // Break out of the loop
            //     //                 } else {
            //     //                     // Store valid partial item
            //     //                     validPartialItems.push({
            //     //                         item_id: $row.attr('data-id'),
            //     //                         item_no: headerText,
            //     //                         qty: qtyText,
            //     //                         column_index: actualColumnIndex,
            //     //                         original_value: originalValue,
            //     //                         new_value: newValue,
            //     //                         remarks: remarks,
            //     //                         rowNumber: rowNumber,
            //     //                         boc_item_no: itemNo,
            //     //                         orig_type: $row.attr('data-orig-type'),
            //     //                         orig_model: $row.attr('data-orig-model'),
            //     //                         orig_ord_code: $row.attr('data-orig-ord-code'),
            //     //                         orig_description: $row.attr('data-orig-description'),
            //     //                         orig_brand: $row.attr('data-orig-brand'),
            //     //                         orig_partial: $row.attr('data-orig-partial')
            //     //                     });
            //     //                 }
            //     //             } else if (newValue === originalValue) {
            //     //                 if (initialQty === 2 && newValue === 1) {
            //     //                     hasModifiedPartialQty = true;

            //     //                     // Calculate the actual column index (accounting for the first 9 columns)
            //     //                     var actualColumnIndex = 12 + inputIndex;
            //     //                     var itemNo = $input.data('item-no');
                                    
            //     //                     // Get header text and qty text
            //     //                     const headerText = $('#p-items-table thead tr:first-child th:nth-child(' + actualColumnIndex + ')').text().trim();
            //     //                     const qtyText = $('#p-items-table thead tr:nth-child(2) th.dynamic-header-partial').eq(inputIndex).text().trim();
                                    
            //     //                     var productValue = newValue * parseInt(qtyText);
            //     //                     var originalProductValue = originalValue * parseInt(qtyText);
                                    
            //     //                     // Validate if the product value is divisible by qty
            //     //                     if (productValue % parseInt(qtyText) !== 0) {
            //     //                         alert("Invalid Quantity! Added value (" + productValue + ") not saved.\n\nValue must be divisible by " + qtyText + ".");
            //     //                         validationFailed = true;
            //     //                         return false; // Break out of the loop
            //     //                     } else {
            //     //                         // Store valid partial item
            //     //                         validPartialItems.push({
            //     //                             item_id: $row.attr('data-id'),
            //     //                             item_no: headerText,
            //     //                             qty: qtyText,
            //     //                             column_index: actualColumnIndex,
            //     //                             original_value: originalValue,
            //     //                             new_value: newValue,
            //     //                             remarks: remarks,
            //     //                             rowNumber: rowNumber,
            //     //                             boc_item_no: itemNo,
            //     //                             orig_type: $row.attr('data-orig-type'),
            //     //                             orig_model: $row.attr('data-orig-model'),
            //     //                             orig_ord_code: $row.attr('data-orig-ord-code'),
            //     //                             orig_description: $row.attr('data-orig-description'),
            //     //                             orig_brand: $row.attr('data-orig-brand'),
            //     //                             orig_partial: $row.attr('data-orig-partial')
            //     //                         });
            //     //                     }
            //     //                 }
            //     //             }
            //     //         });

            //     //         if (hasModifiedPartialQty && !hasValidOrdCode) { // Row has modified quantities but no valid ord code
            //     //             rowNums.push(rowNumber);
            //     //         } else if (!hasModifiedPartialQty) { // Row has no modified quantities
            //     //             if (!hasValidOrdCode) { // No ord code AND no modified quantities
            //     //                 alert('Row #' + rowNumber + ' doesn\'t have any ordering code and partial quantity values. Please add ordering code and modify at least one partial quantity, or uncheck the checkbox to proceed.');
            //     //             } else { // Has remarks but no modified quantities  
            //     //                 alert('Row #' + rowNumber + ' doesn\'t have any modified partial quantity values. Please modify at least one partial quantity or uncheck the checkbox to proceed.');
            //     //             }
            //     //             validationFailed = true;
            //     //             return false;
            //     //         } else if (hasValidOrdCode && hasModifiedPartialQty) { // All validations passed, add the valid items to the main array
            //     //             partialItems.push(...validPartialItems);
            //     //         }
            //     //     }
            //     // });

            //     // // After checking all rows, show alert for rows missing remarks
            //     // if (rowNums.length > 0) {
            //     //     alert('Row # ' + rowNums.join(', ') + ' doesn\'t have any ordering code. Please add an ordering code first or uncheck the checkbox to proceed.');
            //     //     validationFailed = true;
            //     // }

            //     console.log("addedItems:", addedItems);
            //     console.log("editedItems:", editedItems);
            //     console.log("quantityAddition:", quantityAddition);
            //     console.log("quantityUpdates:", quantityUpdates);
            //     // console.log("partialItems:", partialItems);
            //     // console.log("rowNums:", rowNums);
                

            //     // // Check if any actual changes were made
            //     // var hasChanges = addedItems.length > 0 || editedItems.length > 0 || quantityUpdates.length > 0 || quantityAddition.length > 0 || partialItems.length > 0;
            //     var hasChanges = addedItems.length > 0 || editedItems.length > 0 || quantityUpdates.length > 0 || quantityAddition.length > 0;

            //     // alert("addedItems:" + addedItems.length + " " + "editedItems:" + editedItems.length + " " + "quantityUpdates:" + quantityUpdates.length + " " + "quantityAddition:" + quantityAddition.length + " " + "partialItems:" + partialItems.length);
            //     alert("addedItems:" + addedItems.length + " " + "editedItems:" + editedItems.length + " " + "quantityUpdates:" + quantityUpdates.length + " " + "quantityAddition:" + quantityAddition.length);

            //     if (!hasChanges || validationFailed) {
            //         Swal.fire({
            //             icon: 'info',
            //             title: 'No Changes',
            //             text: 'No changes have been saved.',
            //             confirmButtonText: 'OK'
            //         }).then(() => {
            //             // $('#text_so_number').trigger('change');
            //         });
            //         return;
            //     }

            //     // Send both edited items and quantity updates to server
            //     $.ajax({
            //         url: handler,
            //         type: 'POST',
            //         data: {
            //             save_bom_edited_items: true,
            //             so_number: $('#so_number').val(),
            //             edited_items: JSON.stringify(editedItems),
            //             quantity_updates: JSON.stringify(quantityUpdates),
            //             quantity_addition: JSON.stringify(quantityAddition),
            //             added_items: JSON.stringify(addedItems)
            //             // partial_items: JSON.stringify(partialItems)
            //         },
            //         dataType: 'json',
            //         success: function (response) {
            //             if (response.status === 'success') {
            //                 Swal.fire({
            //                     icon: 'success',
            //                     title: 'Saved Successfully',
            //                     text: 'Items and quantities have been updated.',
            //                     confirmButtonText: 'Okay'
            //                 });

            //                 $('#so_number').trigger('change');
            //             } else {
            //                 Swal.fire({
            //                     icon: 'error',
            //                     title: 'Error',
            //                     text: response.message || 'Failed to save changes'
            //                 });
            //             }
            //         },
            //         error: function (xhr, status, error) {
            //             Swal.fire({
            //                 icon: 'error',
            //                 title: 'Error',
            //                 text: 'Error ' + xhr.status + ': ' + error
            //             });
            //         }
            //     });
            // });

            $('#save').click(function (e) {
                e.preventDefault();

                // Collect edited items and quantity changes
                var editedItems = [];
                var quantityUpdates = [];
                var quantityAddition = [];
                var addedItems = [];
                // var partialItems = [];
                var validationFailed = false;
                var rowNums = [];

                // Collect all newly-added rows first
                var newlyAddedRows = [];
                $('#bom-itemss-table tbody tr').each(function () {
                    if ($(this).hasClass('newly-added')) {
                        newlyAddedRows.push($(this));
                    }
                });

                // Function to process newly-added rows sequentially
                function processNewlyAddedRows(index) {
                    if (index >= newlyAddedRows.length) {
                        // All newly-added rows processed, continue with existing rows
                        processExistingRows();
                        return;
                    }

                    var $row = newlyAddedRows[index];
                    var rowNo = $row.find('td:nth-child(2)').text().trim() || (index + 1);
                    var symbolVal = $row.find('td:nth-child(3) input').val();

                    if ($row.find('td:nth-child(11) input').val() == '') {
                        alert("Please enter an ordering unit for the new row #" + rowNo);
                        return;
                    }

                    // Fixed condition: use && instead of ||
                    if (symbolVal != 'CL' && symbolVal != 'ML') {
                        // Show type input WITH symbolVal value (for non-CL/ML items)
                        Swal.fire({
                            title: 'Enter Item Details for the new row #' + rowNo,
                            html:
                                '<input id="swal-type" list="boc-types-list" class="swal2-input" placeholder="Type" value="' + $row.find('td:nth-child(3) input').val() + '">' +
                                '<input id="swal-model" list="boc-models-list" class="swal2-input" placeholder="Model">' +
                                '<input id="swal-brand" list="boc-brands-list" class="swal2-input" placeholder="Brand">',
                            confirmButtonText: 'Add Item',
                            showCancelButton: true,
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            preConfirm: () => {
                                var type = $('#swal-type').val().trim();
                                var model = $('#swal-model').val().trim();
                                var brand = $('#swal-brand').val().trim();

                                if (type === '' || model === '' || brand === '') {
                                    Swal.showValidationMessage('Please fill in all fields');
                                    return null;
                                }

                                return {
                                    type: type,
                                    model: model,
                                    brand: brand
                                };
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                let baseItem = {
                                    rowNumber: rowNo,
                                    type: result.value.type,
                                    model: result.value.model,
                                    brand: result.value.brand,
                                    symbol: $row.find('td:nth-child(3) input').val(),
                                    ord_code: $row.find('td:nth-child(4) textarea.newRowOrdCode').val(),
                                    description: $row.find('td:nth-child(5) input.newRowDescription').val(),
                                    ampacity: $row.find('td:nth-child(6) input.newRowAmpacity').val(),
                                    wire_size: $row.find('td:nth-child(7) input.newRowWireSize').val(),
                                    lugs: $row.find('td:nth-child(9) input.newRowLugs').val(),
                                    ordering_unit: $row.find('td:nth-child(11) input').val()
                                };

                                // Process quantity inputs for this row
                                $row.find('td:nth-child(n+8) input.quantity-input').each(function (qtyIndex) {
                                    const $cell = $(this);
                                    const qty = parseInt($cell.val()) || 0;

                                    if (qty > 0) {
                                        const headerText = $('#bom-itemss-table thead tr:first-child th:nth-child(' + (qtyIndex + 8) + ')').text().trim();

                                        addedItems.push({
                                            ...baseItem,
                                            item_no: headerText,
                                            item_qty: qty
                                        });
                                    }
                                });

                                // Process next newly-added row
                                processNewlyAddedRows(index + 1);
                            } else if (result.isDismissed) {
                                // User cancelled, ask if they want to continue without this row
                                Swal.fire({
                                    title: 'Skip this row?',
                                    text: 'Row #' + rowNo + ' will not be saved.',
                                    icon: 'warning',
                                    showCancelButton: true,
                                    confirmButtonText: 'Skip',
                                    cancelButtonText: 'Go Back'
                                }).then((skipResult) => {
                                    if (skipResult.isConfirmed) {
                                        // Skip this row and continue
                                        processNewlyAddedRows(index + 1);
                                    } else {
                                        // Go back to the same row
                                        processNewlyAddedRows(index);
                                    }
                                });
                            }
                        });
                    } else {
                        // Show type input WITHOUT symbolVal value (for CL/ML items)
                        Swal.fire({
                            title: 'Enter Item Details for the new row #' + rowNo,
                            html:
                                '<input id="swal-type" list="boc-types-list" class="swal2-input" placeholder="Type">' +
                                '<input id="swal-model" list="boc-models-list" class="swal2-input" placeholder="Model">' +
                                '<input id="swal-brand" list="boc-brands-list" class="swal2-input" placeholder="Brand">',
                            confirmButtonText: 'Add Item',
                            showCancelButton: true,
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            preConfirm: () => {
                                var type = $('#swal-type').val().trim();
                                var model = $('#swal-model').val().trim();
                                var brand = $('#swal-brand').val().trim();

                                if (type === '' || model === '' || brand === '') {
                                    Swal.showValidationMessage('Please fill in all fields');
                                    return null;
                                }

                                return {
                                    type: type,
                                    model: model,
                                    brand: brand
                                };
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                let baseItem = {
                                    rowNumber: rowNo,
                                    type: result.value.type,
                                    model: result.value.model,
                                    brand: result.value.brand,
                                    symbol: $row.find('td:nth-child(3) input').val(),
                                    ord_code: $row.find('td:nth-child(4) textarea.newRowOrdCode').val(),
                                    description: $row.find('td:nth-child(5) input.newRowDescription').val(),
                                    ampacity: $row.find('td:nth-child(6) input.newRowAmpacity').val(),
                                    wire_size: $row.find('td:nth-child(7) input.newRowWireSize').val(),
                                    lugs: $row.find('td:nth-child(9) input.newRowLugs').val(),
                                    ordering_unit: $row.find('td:nth-child(11) input').val()
                                };

                                // Process quantity inputs for this row
                                $row.find('td:nth-child(n+8) input.quantity-input').each(function (qtyIndex) {
                                    const $cell = $(this);
                                    const qty = parseInt($cell.val()) || 0;

                                    if (qty > 0) {
                                        const headerText = $('#bom-itemss-table thead tr:first-child th:nth-child(' + (qtyIndex + 8) + ')').text().trim();

                                        addedItems.push({
                                            ...baseItem,
                                            item_no: headerText,
                                            item_qty: qty
                                        });
                                    }
                                });

                                // Process next newly-added row
                                processNewlyAddedRows(index + 1);
                            } else if (result.isDismissed) {
                                // User cancelled, ask if they want to continue without this row
                                Swal.fire({
                                    title: 'Skip this row?',
                                    text: 'Row #' + rowNo + ' will not be saved.',
                                    icon: 'warning',
                                    showCancelButton: true,
                                    confirmButtonText: 'Skip',
                                    cancelButtonText: 'Go Back'
                                }).then((skipResult) => {
                                    if (skipResult.isConfirmed) {
                                        // Skip this row and continue
                                        processNewlyAddedRows(index + 1);
                                    } else {
                                        // Go back to the same row
                                        processNewlyAddedRows(index);
                                    }
                                });
                            }
                        });
                    }
                }

                // Function to process existing rows (non newly-added)
                function processExistingRows() {
                    $('#bom-itemss-table tbody tr').each(function () {
                        var $row = $(this);

                        // Skip newly-added rows (already processed)
                        if ($row.hasClass('newly-added')) {
                            return;
                        }

                        // Existing row logic for edits
                        var newDescription = $row.find('td:nth-child(5) textarea.original-description').val().trim();
                        var originalDescription = $row.data('orig-description');
                        
                        var symbol = $row.find('td:nth-child(3) input').val().trim();
                        var ord_code = $row.find('td:nth-child(4) textarea.finalOrdCode').val().trim();
                        var lugs = $row.find('td:nth-child(9) input').val();
                        var ordering_unit = $row.find('td:nth-child(11) input').val();
                        var description = newDescription;

                        var isEdited = false;
                        var changes = [];

                        // Check each field for changes
                        if (symbol != $row.attr('data-bom-symbol')) {
                            isEdited = true;
                            changes.push("Symbol changed");
                        }

                        if (lugs != $row.attr('data-orig-lugs')) {
                            isEdited = true;
                            changes.push("Lugs changed");
                        }

                        if (ord_code != $row.attr('data-orig-ord-code')) {
                            isEdited = true;
                            changes.push("Ordering code changed");
                        }

                        if (ordering_unit != $row.attr('data-orig-unit-of-pcs')) {
                            isEdited = true;
                            changes.push("Ordering unit changed");
                        }

                        if (description != originalDescription) {
                            isEdited = true;
                            changes.push("Description changed");
                        }

                        // if (isEdited) {
                        //     rowNums.push($row.find('td:nth-child(2) input').val());
                        //     alert("Changes detected in row no. " + rowNums + ".\n\nChanges: " + changes.join("\n"));
                        //     alert(symbol + " === " + $row.attr('data-bom-symbol') + "\n\n" +
                        //         lugs + " === " + $row.attr('data-orig-lugs') + "\n\n" +
                        //         ord_code + " === " + $row.attr('data-orig-ord-code') + "\n\n" +
                        //         ordering_unit + " === " + $row.attr('data-orig-unit-of-pcs') + "\n\n" +
                        //         originalDescription + " === " + description + "\n\n" +
                        //         "Is Edited: " + isEdited);
                        // }

                        // If any change, add to editedItems
                        if (isEdited) {

                            // alert(changes.join("\n"));

                            editedItems.push({
                                so_number: $('#so_number').val(),
                                orig_type: $row.attr('data-orig-type').trim(),
                                orig_model: $row.attr('data-orig-model'),
                                orig_brand: $row.attr('data-orig-brand'),
                                orig_amp_id: $row.attr('data-orig-amp-id'),
                                orig_symbol: $row.attr('data-bom-symbol'),
                                orig_lugs: $row.attr('data-orig-lugs'),
                                orig_lugs_type: $row.attr('data-orig-lugs-type'),
                                orig_ord_code: $row.attr('data-orig-ord-code'),
                                orig_description: $row.attr('data-orig-description'),
                                orig_ordering_unit: $row.attr('data-orig-unit-of-pcs'),
                                rowNumber: $row.find('td:nth-child(2) input').val(),
                                symbol: symbol,
                                ord_code: ord_code,
                                lugs: lugs,
                                description: newDescription,
                                ordering_unit: ordering_unit
                            });
                        }

                        // For QuantityAddition and QuantityUpdates
                        $row.find('td:nth-child(n+8) input.quantity-input').each(function (index) {
                            var $input = $(this);
                            var newValue = parseInt($input.val()) || 0;
                            var originalValue = parseInt($input.data('original')) || 0;
                            
                            const headerText = $('#bom-itemss-table thead tr:first-child th:nth-child(' + (index + 8) + ')').text().trim();

                            if (newValue !== originalValue) {
                                if (originalValue === 0) {
                                    let baseItem = {
                                        item_id: $row.data('id'),
                                        orig_type: $row.attr('data-orig-type'),
                                        orig_model: $row.attr('data-orig-model'),
                                        orig_ord_code: $row.attr('data-orig-ord-code'),
                                        orig_description: $row.attr('data-orig-description'),
                                        orig_brand: $row.attr('data-orig-brand'),
                                        orig_amp_id: $row.attr('data-orig-amp-id'),
                                        orig_lugs: $row.attr('data-orig-lugs'),
                                        orig_lugs_type: $row.attr('data-orig-lugs-type'),
                                        orig_pole_multi: $row.attr('data-orig-pole_multiplier'),
                                        orig_ground_multi: $row.attr('data-orig-ground_multiplier'),
                                        orig_wire_size_multi: $row.attr('data-orig-wire_size_multiplier'),
                                        orig_symbol: $row.attr('data-bom-symbol'),
                                        orig_ordering_unit: $row.attr('data-orig-unit-of-pcs'),
                                        rowNumber: $row.find('td:nth-child(2) input').val(),
                                    };

                                    quantityAddition.push({
                                        ...baseItem,
                                        item_no: headerText,
                                        item_qty: newValue
                                    });
                                } else {
                                    quantityUpdates.push({
                                        item_id: $row.data('id'),
                                        column_index: index + 13,
                                        original_value: originalValue,
                                        new_value: newValue,
                                        rowNumber: $row.find('td:nth-child(2) input').val(),
                                        item_no: headerText,

                                        orig_type: $row.attr('data-orig-type'),
                                        orig_model: $row.attr('data-orig-model'),
                                        orig_ord_code: $row.attr('data-orig-ord-code'),
                                        orig_description: $row.attr('data-orig-description'),
                                        orig_brand: $row.attr('data-orig-brand'),
                                        orig_amp_id: $row.attr('data-orig-amp-id'),
                                        orig_lugs: $row.attr('data-orig-lugs'),
                                        orig_lugs_type: $row.attr('data-orig-lugs-type'),
                                        orig_symbol: $row.attr('data-bom-symbol'),
                                        orig_ordering_unit: $row.attr('data-orig-unit-of-pcs')
                                    });
                                }
                            }
                        });
                    });

                    // After all processing, save the data
                    saveAllData();
                }

                // Function to save all collected data
                function saveAllData() {
                    console.log("addedItems:", addedItems);
                    console.log("editedItems:", editedItems);
                    console.log("quantityAddition:", quantityAddition);
                    console.log("quantityUpdates:", quantityUpdates);

                    // Check if any actual changes were made
                    var hasChanges = addedItems.length > 0 || editedItems.length > 0 || 
                                    quantityUpdates.length > 0 || quantityAddition.length > 0;

                    // var hasChanges = editedItems.length > 0 || addedItems.length > 0;

                    if (!hasChanges || validationFailed) {
                        Swal.fire({
                            icon: 'info',
                            title: 'No Changes',
                            text: 'No changes have been saved.',
                            confirmButtonText: 'OK'
                        });
                        return;
                    }

                    // Send both edited items and quantity updates to server
                    $.ajax({
                        url: handler,
                        type: 'POST',
                        data: {
                            save_bom_edited_items: true,
                            so_number: $('#so_number').val(),
                            edited_items: JSON.stringify(editedItems),
                            quantity_updates: JSON.stringify(quantityUpdates),
                            quantity_addition: JSON.stringify(quantityAddition),
                            added_items: JSON.stringify(addedItems)
                        },
                        dataType: 'json',
                        success: function (response) {
                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Saved Successfully',
                                    text: 'Items and quantities have been updated.',
                                    confirmButtonText: 'Okay'
                                }).then(() => {
                                    $('#so_number').trigger('change');
                                });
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
                }

                // Start processing newly-added rows first
                if (newlyAddedRows.length > 0) {
                    processNewlyAddedRows(0);
                } else {
                    // No newly-added rows, directly process existing rows
                    processExistingRows();
                }
            });

            // ==================================================================================================================================================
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
</html>
