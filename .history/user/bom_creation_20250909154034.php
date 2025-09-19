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


    // Fetch the user's role ID
    $stmt = $pdo->prepare("SELECT r_id FROM role 
                           JOIN user_role ON role.r_id = user_role.role_id 
                           WHERE user_role.user_id = :user_id");
    $stmt->execute(['user_id' => $userId]);
    $userRole = $stmt->fetch(PDO::FETCH_ASSOC);

    $isApprovedVisible = ($userRole && $userRole['r_id'] == 1) ? true : false;
    $isCheckedVisible = ($userRole && $userRole['r_id'] == 2) ? true : false;

try {
    // Create a PDO connection
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}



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


// Handle the "Checked" form submission
if (isset($_POST['submit_checked']) && isset($_POST['checked'])) {
    $checked = $_POST['checked'];
    $so_number = $_POST['so_number'];
    $userId = $_SESSION['id'];
    
    try {
        // Begin transaction
        $pdo->beginTransaction();
        
        // Only update if 'yes' was selected and SO number is not empty
        if ($checked == 'yes' && !empty($so_number)) {
            // Update all items with the selected SO number
            $stmt = $pdo->prepare("UPDATE item_bom_header 
                            SET checked_by = :checked_by
                            WHERE so_number = :so_number");
            
            $params = [
                'checked_by' => $userId,
                'so_number' => $so_number
            ];
            
            $result = $stmt->execute($params);
            $rowsAffected = $stmt->rowCount();
            
            // Check if all required fields are filled and update status if needed
            $statusUpdated = updateStatusIfComplete($pdo, $so_number);
            
            // Commit transaction
            $pdo->commit();
            
            // Store success message in session
            $_SESSION['alert_type'] = 'success';
            $_SESSION['alert_message'] = "Success! $rowsAffected items have been updated.";
            if ($statusUpdated > 0) {
                $_SESSION['alert_message'] .= " $statusUpdated items marked as Done.";
            }
        } else {
            // If 'no' was selected or SO number is empty
            $pdo->rollBack();
            
            if (empty($so_number)) {
                $_SESSION['alert_type'] = 'error';
                $_SESSION['alert_message'] = 'SO Number is required.';
            } else {
                $_SESSION['alert_type'] = 'info';
                $_SESSION['alert_message'] = 'No changes were made to the database.';
            }
        }
    } catch (PDOException $e) {
        // Rollback transaction on error
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = 'Database error: ' . $e->getMessage();
    }
    
    // Redirect to the same page to prevent form resubmission
    header("Location: " . $_SERVER['PHP_SELF'] . (isset($_GET['tab']) ? "?tab=" . $_GET['tab'] : ""));
    exit;
}

// Display alert messages at the top of your page if they exist
if (isset($_SESSION['alert_type']) && isset($_SESSION['alert_message'])) {
    echo "<script>
        alert('" . addslashes($_SESSION['alert_message']) . "');
    </script>";
    
    // Clear the alert messages
    unset($_SESSION['alert_type']);
    unset($_SESSION['alert_message']);
}






// Handle the "Approved" form submission
if (isset($_POST['submit_approved']) && isset($_POST['approved'])) {
    $approved = $_POST['approved'];
    $so_number = $_POST['so_number'];
    $userId = $_SESSION['id'];
    
    try {
        // Begin transaction
        $pdo->beginTransaction();
        
        // Only update if 'yes' was selected and SO number is not empty
        if ($approved == 'yes' && !empty($so_number)) {
            // Update all items with the selected SO number
            $stmt = $pdo->prepare("UPDATE item_bom_header 
                            SET approved_by = :approved_by
                            WHERE so_number = :so_number");
            
            $params = [
                'approved_by' => $userId,
                'so_number' => $so_number
            ];
            
            $result = $stmt->execute($params);
            $rowsAffected = $stmt->rowCount();
            
            // Check if all required fields are filled and update status if needed
            $statusUpdated = updateStatusIfComplete($pdo, $so_number);
            
            // Commit transaction
            $pdo->commit();
            
            // Store success message in session
            $_SESSION['alert_type'] = 'success';
            $_SESSION['alert_message'] = "Success! $rowsAffected items have been updated.";
            if ($statusUpdated > 0) {
                $_SESSION['alert_message'] .= " $statusUpdated items marked as Done.";
            }
        } else {
            // If 'no' was selected or SO number is empty
            $pdo->rollBack();
            
            if (empty($so_number)) {
                $_SESSION['alert_type'] = 'error';
                $_SESSION['alert_message'] = 'SO Number is required.';
            } else {
                $_SESSION['alert_type'] = 'info';
                $_SESSION['alert_message'] = 'No changes were made to the database.';
            }
        }
    } catch (PDOException $e) {
        // Rollback transaction on error
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = 'Database error: ' . $e->getMessage();
    }
    
    // Redirect to the same page to prevent form resubmission
    header("Location: " . $_SERVER['PHP_SELF'] . (isset($_GET['tab']) ? "?tab=" . $_GET['tab'] : ""));
    exit;
}

// Display alert messages at the top of your page if they exist
if (isset($_SESSION['alert_type']) && isset($_SESSION['alert_message'])) {
    echo "<script>
        alert('" . addslashes($_SESSION['alert_message']) . "');
    </script>";
    
    // Clear the alert messages
    unset($_SESSION['alert_type']);
    unset($_SESSION['alert_message']);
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
                                            <button type="submit" name="save" style="display: none;" class="btn btn-success btn-save" id="save-as-draft"><i class="icon-file-alt"></i> Save as Draft</button>
                                            <button type="button" name="reported" class="btn btn-danger" id="reported"><i class="icon-warning-sign"></i> Reported Missing Components <span id="reported-count" style="font-weight: bold; color: black;"></span></button>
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
                                <li><a href="#tab5" data-toggle="tab"><i class="icon-plus" style="margin-right: .5rem;"></i>BOM Creation</a></li>
                                <li><a href="#tab4" data-toggle="tab"><i class="icon-list-alt" style="margin-right: .5rem;"></i>BOM Batch</a></li>
                                <li><a href="#tab7" data-toggle="tab"><i class="icon-ban-circle" style="margin-right: .5rem;"></i>Rejections / Disapprovals</a></li>
                                <li><a href="#tab3" data-toggle="tab"><i class="icon-plus-sign"></i> / <i class="icon-minus-sign" style="margin-right: .5rem;"></i>Addendum Items</a></li>
                                <li><a href="#tab6" data-toggle="tab"><i class="icon-edit" style="margin-right: .5rem;"></i>Drafts</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab1">
                                    <div class="table-container">
                                        <div id="bom-items-table">
                                            <table class="table table-bordered table-striped" style="width: 100%;">
                                                <thead style="position: sticky; top: 0;">
                                                    <tr>
                                                        <!-- <th rowspan="3" style="width: 30px; border-bottom: 5px solid #8c8c8c !important;">
                                                            <input type="checkbox" id="select-all-addendum-items">
                                                        </th> -->
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">NO.</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">SYMBOL</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">ORDERING CODE</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">DESCRIPTION</th>
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">BRAND</th>
                                                        <!-- Modified column header -->
                                                        <th rowspan="3" style="font-size: .75rem; font-weight: bold; border-bottom: 5px solid #8c8c8c !important;">ORDERING UNIT</th>
                                                        <th style="font-size: .75rem; font-weight: bold;">ITEM #</th>
                                                    </tr>
                                                    <tr>
                                                        <th style="font-size: .75rem; font-weight: bold;">QTY</th>
                                                    </tr>
                                                    <tr>
                                                        <th style="font-size: .75rem; font-weight: bold; background-color: #daeef3; border-bottom: 5px solid #8c8c8c !important;">TOTAL</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Rows will be added via AJAX -->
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
                                                        <th style="font-size: .75rem; font-weight: bold;">QTY</th>
                                                    </tr>
                                                    <tr>
                                                        <th style="font-size: .75rem; font-weight: bold; background-color: #daeef3; border-bottom: 5px solid #8c8c8c !important;">TOTAL (OLD)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Rows will be added via AJAX -->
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


    </div>


    <script>
        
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
                            }

                            var tbody = $('#bom-items-table tbody');
                            tbody.empty(); 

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
                                            item.brand;
                                    
                                    // Initialize matrix entry if not exists
                                    if (!matrix[key]) {
                                        matrix[key] = {
                                            id: item.id,
                                            type: item.type,
                                            model: item.model,
                                            ord_code: item.ord_code,
                                            description: item.description,
                                            brand: item.brand,
                                            unit_of_pcs: item.unit_of_pcs,
                                            items: {},
                                            panels: {}
                                        };
                                    }

                                    // Track unique item numbers and panel names
                                    if (!itemNumbers.includes(item.item_number)) {
                                        itemNumbers.push(item.item_number);
                                        itemPanelMap[item.item_number] = item.panel_name;
                                    }
                                    if (!panelNames.includes(item.panel_name)) {
                                        panelNames.push(item.panel_name);
                                    }

                                    // Create a unique key for this item and panel combination
                                    var itemPanelKey = item.item_number + '|' + item.panel_name;
                                    
                                    // Sum up initial quantities for same items in same panel before multiplication
                                    if (!matrix[key].items[itemPanelKey]) {
                                        matrix[key].items[itemPanelKey] = {
                                            item_no: item.item_number,
                                            qty: item.bom_qty,
                                            panel: item.panel_name,
                                            initial_qty: item.qty,
                                            grouped_items: [item]
                                        };
                                        
                                        // Store the original quantity from latest addendum if available
                                        if (addendumData[item.id]) {
                                            matrix[key].items[itemPanelKey].orig_qty = addendumData[item.id].bom_orig_qty;
                                            matrix[key].items[itemPanelKey].diff_qty = addendumData[item.id].bom_dif_qty;
                                        } else {
                                            // If no addendum exists, current quantity is the original
                                            matrix[key].items[itemPanelKey].orig_qty = item.qty;
                                            matrix[key].items[itemPanelKey].diff_qty = 0;
                                        }
                                    } else {
                                        // Add to existing initial quantity
                                        matrix[key].items[itemPanelKey].initial_qty += item.qty;
                                        matrix[key].items[itemPanelKey].grouped_items.push(item);
                                        
                                        // Update with addendum data if available
                                        if (addendumData[item.id]) {
                                            matrix[key].items[itemPanelKey].orig_qty = 
                                                (matrix[key].items[itemPanelKey].orig_qty || 0) + addendumData[item.id].bom_orig_qty;
                                            matrix[key].items[itemPanelKey].diff_qty = 
                                                (matrix[key].items[itemPanelKey].diff_qty || 0) + addendumData[item.id].bom_dif_qty;
                                        } else {
                                            matrix[key].items[itemPanelKey].orig_qty = 
                                                (matrix[key].items[itemPanelKey].orig_qty || 0) + item.qty;
                                        }
                                    }
                                    
                                    // Calculate final quantity after grouping
                                    matrix[key].items[itemPanelKey].calculated_qty = 
                                        matrix[key].items[itemPanelKey].initial_qty * 
                                        matrix[key].items[itemPanelKey].qty;

                                    // Update panel totals with new calculated quantity
                                    matrix[key].panels[item.panel_name] = 
                                        matrix[key].items[itemPanelKey].calculated_qty;
                                });

                                // Sort item numbers numerically
                                itemNumbers.sort(function(a, b) {
                                    return parseInt(a) - parseInt(b);
                                });

                                // Sort matrix items by type
                                var sortedMatrix = Object.values(matrix).sort(function(a, b) {
                                    const typeOrder = ['VCB', 'ACB', 'MCCB', 'MCB'];
                                    const aIndex = typeOrder.indexOf(a.type);
                                    const bIndex = typeOrder.indexOf(b.type);
                                    if (aIndex !== -1 && bIndex !== -1) return aIndex - bIndex;
                                    if (aIndex !== -1) return -1;
                                    if (bIndex !== -1) return 1;
                                    return a.type.localeCompare(b.type);
                                });

                                // Sort panel names based on the sorted item numbers
                                panelNames = itemNumbers.map(function(itemNo) {
                                    return itemPanelMap[itemNo];
                                });

                                // Remove duplicates while preserving order
                                panelNames = [...new Set(panelNames)];

                                // Render the table
                                var rowNum = 1;
                                sortedMatrix.forEach(function(item) {
                                    // Calculate row total
                                    var rowTotal = Object.values(item.items).reduce((sum, itemData) => 
                                        sum + (itemData.calculated_qty || 0), 0);

                                    // Create row HTML
                                    var rowHtml = `<tr 
                                        data-id="${item.id}"
                                        data-orig-type="${item.type}"
                                        data-orig-ord-code="${item.ord_code}"
                                        data-orig-description="${item.description}"
                                        data-orig-brand="${item.brand}">
                                        <td style="text-align: center;">${rowNum++}</td>
                                        <td style="text-align: center;">${item.type || ''}</td>
                                        <td style="text-align: center;">${item.ord_code || ''}</td>  
                                        <td style="text-align: center;">${formatDescription(item.description)}</td>
                                        <td style="text-align: center;">${item.brand || ''}</td>
                                        <td style="text-align: center;">${item.unit_of_pcs || ''}</td>
                                        <td style="font-size: .75rem; font-weight: bold; background-color: #daeef3; text-align: center;">${rowTotal.toFixed(1)}</td>`;

                                    // Add columns for each item number
                                    itemNumbers.forEach(function(itemNo) {
                                        // Find the calculated qty for this item number
                                        var columnValue = '';
                                        Object.values(item.items).forEach(function(itemData) {
                                            if (itemData.item_no === itemNo) {
                                                columnValue = itemData.calculated_qty || '';
                                            }
                                        });
                                        rowHtml += `<td style="text-align: center;">${columnValue}</td>`;
                                    });

                                    rowHtml += '</tr>';
                                    tbody.append(rowHtml);
                                });

                                $.ajax({
                                    url: handler,
                                    type: 'POST',
                                    data: { action: 'bom_get_recomm' },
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

                                        // // Create a datalist with model
                                        // var modelListHtml = '<datalist id="model-list">';
                                        // response.models.forEach(function (model) {
                                        //     modelListHtml += `<option value="${model.model_name}">`;
                                        // });
                                        // modelListHtml += '</datalist>';

                                        // // Create a datalist with description
                                        // var descriptionListHtml = '<datalist id="description-list">';
                                        // response.descriptions.forEach(function (description) {
                                        //     descriptionListHtml += `<option value="${description.desc_name}">`;
                                        // });
                                        // descriptionListHtml += '</datalist>';

                                        // Append the datalists to the body if they don't exist
                                        if ($('#brand-list').length === 0) {
                                            $('body').append(brandListHtml);
                                        }
                                        if ($('#type-list').length === 0) {
                                            $('body').append(typeListHtml);
                                        }
                                        // if ($('#model-list').length === 0) {
                                        //     $('body').append(modelListHtml);
                                        // }
                                        // if ($('#description-list').length === 0) {
                                        //     $('body').append(descriptionListHtml);
                                        // }

                                        // Make specific columns editable for final-items-table
                                        $('#bom-items-table tbody tr').each(function () {
                                            var $row = $(this);
                                            // var currentStatus = $row.data('current-status'); // Get the current_status from data attribute
                                            // var remaining = $row.data('orig-remaining');
                                            // var remainingStatus = (remaining === 0);
                                            // var withRemaining = (currentStatus === 3 && remaining > 0);
                                            
                                            // Select only Type, Model, Description, and Brand columns
                                            var editableColumns = [1, 2, 3, 4, 5]; // Column indices (0-based)

                                            // var isEditable = (currentStatus === 0 || currentStatus === 5 || currentStatus === 6 || withRemaining);

                                            $(this).find('td').each(function (index) {
                                                // Check if this is an editable column AND current_status is 0 and 3
                                                if (editableColumns.includes(index)) {
                                                    // if (isEditable) {
                                                        var currentText = $(this).text().trim();

                                                        // Handle Type column (index 3)
                                                        if (index === 1) { // Type/Symbol column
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
                                                        } else if (index === 4) { // Brand column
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
                                                        } else if (index === 2) { // Order Code column
                                                            $(this).html(`
                                                            <textarea
                                                                class="form-control"
                                                                id=""
                                                                style=" width: 100%; background: transparent; border: none; box-shadow: none; text-align: center;"
                                                                rows="3"
                                                            >${currentText}</textarea>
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
                                                    // }
                                                }
                                                // If current_status is not 0 or 3, keep cells as non-editable (just text)
                                                else if (editableColumns.includes(index)) {
                                                    // if (!isEditable) {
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
                                                        } else if (index === 5) { // Order Code column
                                                            $(this).html(`
                                                            <textarea
                                                                class="form-control"
                                                                id=""
                                                                style=" width: 100%; background: transparent; border: none; box-shadow: none; text-align: center;"
                                                                rows="5"
                                                                readonly
                                                                disabled
                                                            >${currentText}</textarea>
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
                                                    // }
                                                }

                                                // Make cells from column 11 onwards editable (quantity columns) ONLY if current_status is 0
                                                if (index >= 11) {
                                                    // if (isEditable) {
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
                                                    // }
                                                }
                                                // If current_status is not 0, make quantity columns read-only
                                                else if (index >= 11) {
                                                    // if (!isEditable) {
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
                                                    // }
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

                                        // // // Make specific columns editable for partial-items-table
                                        // $('#p-items-table tbody tr').each(function () {
                                        //     // Select only Remarks columns
                                        //     var editableColumns = [9]; // Column indices (0-based)

                                        //     var row = $(this);
                                        //     var checkbox = row.find('.item-checkbox-partial');
                                        //     var inputs = row.find('input, select, textarea');
                                        //     var partialQtyInputs = row.find('td.partial-qty input.partial-qty');

                                        //     checkbox.change(function () {
                                        //         if (checkbox.is(':checked')) {
                                        //             // Enable editing when checkbox is checked
                                        //             row.find('td').each(function (index) {
                                        //                 if (editableColumns.includes(index)) {
                                        //                     var currentText = $(this).text().trim();

                                        //                     // Handle Remarks column (index 9)
                                        //                     if (index === 9) { // Remarks column
                                        //                         $(this).html(`
                                        //                             <textarea
                                        //                                 class="form-control remarks"
                                        //                                 id="remarks"
                                        //                                 style=" width: 80%; background: transparent; border: none; box-shadow: none; text-align: center;"
                                        //                                 title="Add Remarks"
                                        //                                 rows="3"
                                        //                             >${(currentText === "null") ? '' : currentText}</textarea>
                                        //                         `);
                                        //                     }
                                        //                 }
                                        //             });
                                                    
                                        //             // Enable partial-qty inputs ONLY if they're not complete
                                        //             row.find('td.partial-qty').each(function() {
                                        //                 var input = $(this).find('input.partial-qty');
                                        //                 var currentValue = input.val();
                                        //                 var itemQty = $(this).prev().text().trim();
                                                        
                                        //                 // Only enable if not complete
                                        //                 var isComplete = (itemQty == currentValue || itemQty === '');
                                        //                 if (!isComplete) {
                                        //                     input.prop('readonly', false);
                                        //                 }
                                        //             });
                                                    
                                        //             inputs.not('.partial-qty').prop('readonly', false);
                                                    
                                        //         } else {
                                        //             // Disable editing when checkbox is unchecked
                                        //             row.find('td').each(function (index) {
                                        //                 if (editableColumns.includes(index)) {
                                        //                     var input = $(this).find('textarea, input, select');
                                        //                     if (input.length > 0) {
                                        //                         var currentValue = input.val() || input.text();
                                        //                         $(this).html(currentValue);
                                        //                     }
                                        //                 }
                                        //             });
                                                    
                                        //             // Disable ALL partial-qty inputs when unchecked
                                        //             row.find('td.partial-qty input.partial-qty').prop('readonly', true);
                                        //             inputs.prop('readonly', true);
                                        //         }
                                        //     });

                                        //     // Initialize each row based on checkbox state
                                        //     row.find('td').each(function (index) {
                                        //         if ($(this).hasClass('partial-qty')) {
                                        //             var itemNo = $(this).prev('.item-qty').data('original'); // hindi naka-times sa qty
                                        //             var currentText = $(this).text().trim();
                                        //             var itemQty = $(this).prev().text().trim(); // nakatimes na sa qty value

                                        //             var partialColor = (itemQty == currentText) ? 'color: green;' : 'color: red;';
                                        //             var value = (itemQty === '') ? '' : currentText;

                                        //             // console.log("itemQty:", itemQty);
                                        //             // console.log("currentText:", currentText);

                                        //             // Create the input but set readonly based on checkbox state and completion status
                                        //             // If itemQty equals currentText or itemQty is empty, always readonly
                                        //             // Otherwise, readonly only if checkbox is not checked
                                        //             var isComplete = (itemQty == currentText || itemQty === '');
                                        //             var isReadonly = isComplete || !checkbox.is(':checked');
                                        //             var readonlyAttr = isReadonly ? 'readonly' : '';

                                        //             // console.log("isComplete:", isComplete);
                                        //             // console.log("isReadonly:", isReadonly);

                                        //             var disabledCheckbox = row.find('.item-checkbox-disabled');
        
                                        //             // Prevent any interaction with disabled checkboxes
                                        //             disabledCheckbox.on('change click', function(e) {
                                        //                 e.preventDefault();
                                        //                 e.stopPropagation();
                                        //                 $(this).prop('checked', false); // Always keep unchecked
                                        //                 return false;
                                        //             });

                                        //             $(this).html(`
                                        //                 <input class="form-control partial-qty" 
                                        //                     style="${partialColor} width: 100%; background: transparent; border: none; -webkit-box-shadow: none; -moz-box-shadow: none; text-decoration: underline; font-size: .75rem; text-align: center;" 
                                        //                     value="${value}" 
                                        //                     type="number" 
                                        //                     min="0" 
                                        //                     max="${itemQty}" 
                                        //                     data-original="${value}" 
                                        //                     data-item-no="${$(this).data('item-no')}" 
                                        //                     data-initial-qty="${itemNo}"
                                        //                     ${readonlyAttr}>
                                        //             `);

                                        //             // Add keypress event for special character prevention
                                        //             $(this).find('input.partial-qty').on('keypress', function (e) {
                                        //                 var char = String.fromCharCode(e.which);
                                        //                 if (char === '+' || char === '-') {
                                        //                     e.preventDefault(); // Prevent the character from being entered
                                        //                     Swal.fire({
                                        //                         title: 'Invalid Quantity!',
                                        //                         text: 'Value cannot contain special characters like - or +',
                                        //                         icon: 'info',
                                        //                         confirmButtonText: 'OK'
                                        //                     });
                                        //                     return false;
                                        //                 }
                                        //             });

                                        //             // Add keydown event to trigger validation on Enter key
                                        //             $(this).find('input.partial-qty').on('keydown', function (e) {
                                        //                 if (e.which === 13 || e.keyCode === 13) { // Enter key
                                        //                     e.preventDefault(); // Prevent default Enter behavior
                                                            
                                        //                     var $input = $(this);
                                        //                     var initialValue = parseInt($input.data('original')) || 0;
                                        //                     var currentValue = $input.val();
                                                            
                                        //                     // Only validate if there's a value entered
                                        //                     if (currentValue.trim() !== '') {
                                        //                         var numericValue = parseInt(currentValue) || 0;
                                                                
                                        //                         // Check for special characters (backup check)
                                        //                         if (/[+-]/.test(currentValue)) {
                                        //                             Swal.fire({
                                        //                                 title: 'Invalid Quantity!',
                                        //                                 text: 'Value cannot contain special characters like - or +',
                                        //                                 icon: 'info',
                                        //                                 confirmButtonText: 'OK'
                                        //                             });
                                        //                             $input.val($input.data('original'));
                                        //                             return;
                                        //                         }

                                        //                         // Calculate how much can be added
                                        //                         var remainingQty = itemQty - initialValue;
                                                                
                                        //                         // Check if input exceeds remaining quantity
                                        //                         if (!isNaN(numericValue) && numericValue > remainingQty) {
                                        //                             Swal.fire({
                                        //                                 title: 'Invalid Input!',
                                        //                                 text: 'You can only add ' + remainingQty + ' more for this component',
                                        //                                 icon: 'info',
                                        //                                 confirmButtonText: 'OK'
                                        //                             });
                                        //                             $input.val($input.data('original'));
                                        //                             return;
                                        //                         }

                                        //                         // Check if total would exceed itemQty
                                        //                         var totalAfterInput = initialValue + numericValue;
                                        //                         if (!isNaN(numericValue) && totalAfterInput > itemQty) {
                                        //                             Swal.fire({
                                        //                                 title: 'Invalid Input!',
                                        //                                 text: 'Value must not exceed ' + itemQty,
                                        //                                 icon: 'info',
                                        //                                 confirmButtonText: 'OK'
                                        //                             });
                                        //                             $input.val($input.data('original'));
                                        //                         }
                                        //                     }
                                        //                 }
                                        //             });

                                        //             $(this).find('input.partial-qty').on('blur', function () {
                                        //                 var $input = $(this);
                                        //                 var initialValue = parseInt($input.data('original')) || 0;
                                        //                 var currentValue = $input.val();

                                        //                 // Only validate if there's a value entered
                                        //                 if (currentValue.trim() !== '') {
                                        //                     var numericValue = parseInt(currentValue) || 0;
                                                            
                                        //                     // Check for special characters (backup check)
                                        //                     if (/[+-]/.test(currentValue)) {
                                        //                         Swal.fire({
                                        //                             title: 'Invalid Quantity!',
                                        //                             text: 'Value cannot contain special characters like - or +',
                                        //                             icon: 'info',
                                        //                             confirmButtonText: 'OK'
                                        //                         });
                                        //                         $input.val($input.data('original'));
                                        //                         return;
                                        //                     }

                                        //                     // Calculate how much can be added
                                        //                     var remainingQty = itemQty - initialValue;
                                                            
                                        //                     // Check if input exceeds remaining quantity
                                        //                     if (!isNaN(numericValue) && numericValue > remainingQty) {
                                        //                         Swal.fire({
                                        //                             title: 'Invalid Input!',
                                        //                             text: 'You can only add ' + remainingQty + ' more for this component',
                                        //                             icon: 'info',
                                        //                             confirmButtonText: 'OK'
                                        //                         });
                                        //                         $input.val($input.data('original'));
                                        //                         return;
                                        //                     }

                                        //                     // Check if total would exceed itemQty
                                        //                     var totalAfterInput = initialValue + numericValue;
                                        //                     if (!isNaN(numericValue) && totalAfterInput > itemQty) {
                                        //                         Swal.fire({
                                        //                             title: 'Invalid Input!',
                                        //                             text: 'Value must not exceed ' + itemQty,
                                        //                             icon: 'info',
                                        //                             confirmButtonText: 'OK'
                                        //                         });
                                        //                         $input.val($input.data('original'));
                                        //                     }
                                        //                 }
                                        //             });

                                        //             // Add paste event handling
                                        //             $(this).find('input.partial-qty').on('paste', function () {
                                        //                 var $input = $(this);
                                        //                 var initialValue = $input.data('original');

                                        //                 setTimeout(function() {
                                        //                     var currentValue = $input.val();
                                                            
                                        //                     // Check for special characters in pasted content
                                        //                     if (/[+-]/.test(currentValue)) {
                                        //                         Swal.fire({
                                        //                             title: 'Invalid Quantity!',
                                        //                             text: 'Value cannot contain special characters like - or +',
                                        //                             icon: 'info',
                                        //                             confirmButtonText: 'OK'
                                        //                         });
                                        //                         $input.val(initialValue);
                                        //                     }
                                        //                 }, 10);
                                        //             });
                                        //         }
                                        //     });

                                        //     // Initialize remarks column based on checkbox state
                                        //     if (!checkbox.is(':checked')) {
                                        //         row.find('td').each(function (index) {
                                        //             if (editableColumns.includes(index)) {
                                        //                 var currentText = $(this).text().trim();
                                        //                 $(this).html(currentText);
                                        //             }
                                        //         });
                                        //     }
                                        // });
                                        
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

                                // Update header rows dynamically
                                var $thead = $('#bom-items-table thead');
                                var $itemNoRow = $thead.find('tr:nth-child(1)');
                                var $qtyRow = $thead.find('tr:nth-child(2)');
                                var $totalRow = $thead.find('tr:nth-child(3)');


                                // Update headers for Addendum Items (tab3)
                                var $tab3Thead = $('#tab3 thead');
                                var $tab3ItemNoRow = $tab3Thead.find('tr:nth-child(1)');
                                var $tab3QtyRow = $tab3Thead.find('tr:nth-child(2)');
                                var $tab3TotalRow = $tab3Thead.find('tr:nth-child(3)');



                                // Clear existing dynamic columns by class
                                $itemNoRow.find('.dynamic-header').remove();
                                $qtyRow.find('.dynamic-header').remove();
                                $totalRow.find('.dynamic-header').remove();


                                // Clear existing dynamic headers
                                $tab3ItemNoRow.find('.dynamic-header').remove();
                                $tab3QtyRow.find('.dynamic-header').remove();
                                $tab3TotalRow.find('.dynamic-header').remove();
                                

                                // Add item numbers to the first row with a class
                                itemNumbers.forEach(function(itemNo) {
                                    $itemNoRow.append($('<th>', {
                                        class: 'dynamic-header',
                                        style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                        text: itemNo
                                    }));
                                });


                                // Populate headers for tab3 Addendum
                                itemNumbers.forEach(function(itemNo) {
                                    $tab3ItemNoRow.append($('<th>', {
                                        class: 'dynamic-header',
                                        style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                        text: itemNo
                                    }));
                                });

                                // Add qty values to the second row with a class
                                itemNumbers.forEach(function(itemNo) {
                                    var qtyValue = '-';
                                    sortedMatrix.forEach(function(item) {
                                        Object.values(item.items).forEach(function(itemData) {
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


                                // Populate headers for tab3 Addendum
                                itemNumbers.forEach(function(itemNo) {
                                    var qtyValue = '-';
                                    sortedMatrix.forEach(function(item) {
                                        Object.values(item.items).forEach(function(itemData) {
                                            if (itemData.item_no === itemNo) {
                                                qtyValue = itemData.qty;
                                                return;
                                            }
                                        });
                                    });
                                    $tab3QtyRow.append($('<th>', {
                                        class: 'dynamic-header',
                                        style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                        text: qtyValue
                                    }));
                                });

                                // Add panel names to the third row with a class
                                panelNames.forEach(function(panel) {
                                    $totalRow.append($('<th>', {
                                        class: 'dynamic-header',
                                        style: 'font-size: .75rem; font-weight: bold; min-width: 150px; max-width: 220px;',
                                        text: panel
                                    }));
                                });


                                // Add panel names for tab2 Addendum
                                panelNames.forEach(function(panel) {
                                    $tab3TotalRow.append($('<th>', {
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
                    // Fetch item numbers for the selected SO
                    // fetchItemNumbers(soNumber);
                } else {
                    // Clear fields if no SO number selected
                    $('#prject_name').val('');
                    $('#cust_name').val('');
                    $('#bom-items-table tbody').empty();
                    // Clear item number dropdown
                    $('.item-number-select').empty().append('<option value="">Select Item #</option>');
                }
            });

            // for "Add Row" button
            $('#add-row').click(function() {
                const $lastRow = $('#itemsTable tbody tr:last');
                const $newRow = $lastRow.clone();
                
                // Reset input values but keep item number options
                $newRow.find('input').val('');
                $newRow.find('select').val(''); // Reset selection
                
                $('#itemsTable tbody').append($newRow);
            });

            // Remove row button handler
            $(document).on('click', '.remove-row', function() {
                // Don't remove if it's the only row
                if ($('#itemsTable tbody tr').length > 1) {
                    $(this).closest('tr').remove();
                } else {
                    Swal.fire('Info', 'Cannot remove the last row', 'info');
                }
            });

            // for "Save All" button in tab1
            $('#save-all').click(function() {
                const so_number = $('#so_number').val();
                if (!so_number || so_number === 'Select Sales Order') {
                    Swal.fire('Error', 'Please select a valid Sales Order number.', 'error');
                    return;
                }

                const rows = $('#itemsTable tbody tr');
                const data = {
                    so_number: so_number,
                    item_numbers: [],
                    item_qty: [],
                    unit_of_pcs: [],
                    panel_name: [],
                    components_qty: [],
                    types: [],
                    models: [],
                    brands: [],
                    descriptions: []
                };
                
                let isValid = true;
                let emptyFields = [];

                rows.each(function(index) {
                    const $row = $(this);
                    const item_number = $row.find('.item-number-select').val();
                    
                    // Validate required fields
                    if (!item_number) {
                        isValid = false;
                        emptyFields.push(`Item # in row ${index + 1}`);
                    }
                    
                    const $inputs = $row.find('input, select');
                    
                    // Add required field validation for fillable fields
                    ['components_qty', 'type', 'model', 'brand', 'description'].forEach((field, idx) => {
                        const fieldIdx = field === 'components_qty' ? 4 : 5 + (idx - 1);
                        const value = $inputs.eq(fieldIdx).val();
                        if (!value) {
                            isValid = false;
                            emptyFields.push(`${field} in row ${index + 1}`);
                        }
                    });
                    
                    // Only add to data object if item number is selected
                    if (item_number) {
                        data.item_numbers.push(item_number);
                        data.item_qty.push($row.find('.item-qty').val());
                        data.unit_of_pcs.push($row.find('.unit-of-pcs').val());
                        data.panel_name.push($row.find('.panel-name').val());
                        data.components_qty.push($row.find('input[name="components_qty[]"]').val());
                        data.types.push($row.find('input[name="type[]"]').val());
                        data.models.push($row.find('input[name="model[]"]').val());
                        data.brands.push($row.find('input[name="brand[]"]').val());
                        data.descriptions.push($row.find('input[name="description[]"]').val());
                    }
                });
                
                if (!isValid) {
                    Swal.fire('Error', 'Please fill in all required fields: ' + emptyFields.join(', '), 'error');
                    return;
                }
                
                if (data.item_numbers.length === 0) {
                    Swal.fire('Error', 'No valid items to save', 'error');
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: 'save_bom.php',
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Success', response.message, 'success').then(() => {
                                location.reload(); // Reload the page
                            });
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error', 'An error occurred while saving data.', 'error');
                        console.error(xhr.responseText);
                    }
                });
            });

            // for "Edit" button
            // let isEditMode = false;

            // Edit/Cancel Edit Button Handler
            // $('#edit-bom').click(function() {
            //     const $button = $(this);
            //     isEditMode = !isEditMode;

            //     if (isEditMode) {
                    // Change button text/state
                    // $button.html('<span class="icon icon-ban-circle"></span> Cancel Edit');
                    // $button.removeClass('btn-warning').addClass('btn-danger');
                    
                    // // Make cells editable
                    // $('#bom-items-table tbody tr').each(function() {
                    //     const $row = $(this);
                    //     const itemId = $row.data('id');
            
                    //     // Add delete button before the row number (NO. column)
                    //     const $numberCell = $row.find('td:nth-child(2)');
                    //     $numberCell.prepend(`<button type="button" class="delete-item-btn btn btn-danger btn-mini" data-item-id="${itemId}" style="margin-right: 5px;"><i class="fas fa-trash"></i></button>`);
                        
                    //     // Make cells editable (existing code)
                    //     const $typeCell = $row.find('td:nth-child(3)');
                    //     const typeText = $typeCell.text().trim();
                    //     $typeCell.html(`<input type="text" class="editable-input" value="${typeText}" data-original="${typeText}">`);
                        
                        
                    //     // Make the ordering code cell editable
                    //     const $codeCell = $row.find('td:nth-child(4)');
                    //     const codeText = $codeCell.text().trim();
                    //     $codeCell.html(`<input type="text" class="editable-input" value="${codeText}" data-original="${codeText}">`);
                        
                    //     // Make the description cell editable
                    //     const $descCell = $row.find('td:nth-child(5)');
                    //     const descText = $descCell.text().trim();
                    //     $descCell.html(`<input type="text" class="editable-input" value="${descText}" data-original="${descText}">`);
                        
                    //     // Make the brand cell editable
                    //     const $brandCell = $row.find('td:nth-child(6)');
                    //     const brandText = $brandCell.text().trim();
                    //     $brandCell.html(`<input type="text" class="editable-input" value="${brandText}" data-original="${brandText}">`);
                        
                    //     // Make the ordering unit cell editable
                    //     const $unitCell = $row.find('td:nth-child(7)');
                    //     const unitText = $unitCell.text().trim();
                    //     $unitCell.html(`<input type="text" class="editable-input" value="${unitText}" data-original="${unitText}">`);
                        
                    //     // Make all quantity cells editable (columns 9 and beyond)
                    //     $row.find('td:nth-child(n+9)').each(function() {
                    //         const $cell = $(this);
                    //         const qtyText = $cell.text().trim();
                    //         if (qtyText) {
                    //             $cell.html(`<input type="number" step="0.1" min="0" class="editable-input quantity-input" value="${qtyText}" data-original="${qtyText}">`);
                    //         } else {
                    //             $cell.html(`<input type="number" step="0.1" min="0" class="editable-input quantity-input" value="" data-original="">`);
                    //         }
                    //     });
                    // });
                    
                    // Enable the update button
                    // $('#update-all').prop('disabled', false);
            //     } else {
            //         // Revert button text/state
            //         $button.html('<span class="icon icon-edit"></span> Edit');
            //         $button.removeClass('btn-danger').addClass('btn-warning');
                    
            //         // Remove delete buttons
            //         $('.delete-item-btn').remove();
                    
            //         // Convert inputs back to text (existing code)
            //         $('#bom-items-table tbody td:not(:first-child):not(:nth-child(2)):not(:nth-child(8))').each(function() {
            //             const $cell = $(this);
            //             const $input = $cell.find('.editable-input');
            //             if ($input.length) {
            //                 $cell.text($input.val() || '');
            //             }
            //         });
                    
            //         // Disable the update button
            //         $('#update-all').prop('disabled', true);
            //     }
            // });


            // tab2 update all
            // $('#update-all').click(function() {
            //     var editedItems = [];
            //     var quantityUpdates = [];
            //     var so_number = $('#so_number').val();

            //     if (!so_number || so_number === 'Select Sales Order') {
            //         Swal.fire('Error', 'Please select a valid Sales Order number.', 'error');
            //         return;
            //     }

            //     $('#bom-items-table tbody tr').each(function() {
            //         var $row = $(this);
            //         var itemId = $row.data('id');

            //         // Get current values from inputs
            //         var typeInput = $row.find('td:nth-child(3) input.editable-input');
            //         var ordCodeInput = $row.find('td:nth-child(4) input.editable-input');
            //         var descInput = $row.find('td:nth-child(5) input.editable-input');
            //         var brandInput = $row.find('td:nth-child(6) input.editable-input');
            //         var unitInput = $row.find('td:nth-child(7) input.editable-input');

            //         // Get current and original values
            //         var type = typeInput.val();
            //         var origType = typeInput.data('original');
            //         var ordCode = ordCodeInput.val();
            //         var origOrdCode = ordCodeInput.data('original');
            //         var description = descInput.val();
            //         var origDescription = descInput.data('original');
            //         var brand = brandInput.val();
            //         var origBrand = brandInput.data('original');
            //         var unitOfPcs = unitInput.val();
            //         var origUnitOfPcs = unitInput.data('original');

            //         // Check if any of the main fields changed
            //         if (type !== origType || 
            //             ordCode !== origOrdCode || 
            //             description !== origDescription || 
            //             brand !== origBrand || 
            //             unitOfPcs !== origUnitOfPcs) {
                        
            //             editedItems.push({
            //                 id: itemId,
            //                 orig_type: origType,
            //                 orig_ord_code: origOrdCode,
            //                 orig_description: origDescription,
            //                 orig_brand: origBrand,
            //                 orig_unit_of_pcs: origUnitOfPcs,
            //                 type: type,
            //                 ord_code: ordCode,
            //                 description: description,
            //                 brand: brand,
            //                 unit_of_pcs: unitOfPcs
            //             });
            //         }

            //         // Check quantity changes
            //         $row.find('td:nth-child(n+9) input.quantity-input').each(function() {
            //             var $input = $(this);
            //             var newValue = parseFloat($input.val()) || 0;
            //             var originalValue = parseFloat($input.data('original')) || 0;
                        
            //             // Only record changes (requirement e)
            //             if (newValue !== originalValue) {
            //                 var colIndex = $input.closest('td').index();
                            
            //                 // Get the item_no from the header (top row)
            //                 var headerIndex = colIndex;
            //                 var itemNo = $('#bom-items-table thead tr:first-child th').eq(headerIndex).text().trim();
                            
            //                 quantityUpdates.push({
            //                     item_id: itemId,
            //                     item_no: itemNo,
            //                     original_value: originalValue,
            //                     new_value: newValue
            //                 });
            //             }
            //         });
            //     });

            //     // Only proceed if there are changes
            //     if (editedItems.length === 0 && quantityUpdates.length === 0) {
            //         Swal.fire('Info', 'No changes detected.', 'info');
            //         return;
            //     }

            //     // Confirm before updating
            //     Swal.fire({
            //         title: 'Confirm Update',
            //         text: `Update ${editedItems.length} items and ${quantityUpdates.length} quantities?`,
            //         icon: 'question',
            //         showCancelButton: true,
            //         confirmButtonText: 'Yes, update them!',
            //         cancelButtonText: 'Cancel'
            //     }).then((result) => {
            //         if (result.isConfirmed) {
            //             // AJAX request
            //             $.ajax({
            //                 url: 'update_bom.php',
            //                 type: 'POST',
            //                 data: {
            //                     so_number: so_number,
            //                     edited_items: JSON.stringify(editedItems),
            //                     quantity_updates: JSON.stringify(quantityUpdates)
            //                 },
            //                 dataType: 'json',
            //                 success: function(response) {
            //                     if (response.success) {
            //                         Swal.fire({
            //                             icon: 'success',
            //                             title: 'Success',
            //                             text: response.message
            //                         }).then(() => {
            //                             // Reload data
            //                             $('#so_number').trigger('change');
            //                         });
            //                     } else {
            //                         Swal.fire({
            //                             icon: 'error',
            //                             title: 'Error',
            //                             text: response.message || 'Failed to update items'
            //                         });
            //                     }
            //                 },
            //                 error: function(xhr, status, error) {
            //                     console.error('AJAX Error:', xhr.responseText);
            //                     Swal.fire({
            //                         icon: 'error',
            //                         title: 'Error',
            //                         text: 'An error occurred while updating data: ' + error
            //                     });
            //                 }
            //             });
            //         }
            //     });
            // });




            // // Handle delete button clicks
            // $(document).on('click', '.delete-item-btn', function(e) {
            //     e.stopPropagation();
                
            //     const itemId = $(this).data('item-id');
            //     const so_number = $('#so_number').val();
            //     const $row = $(this).closest('tr');
                
            //     // Get item details for confirmation message
            //     const type = $row.find('td:nth-child(3)').text().trim() || $row.find('td:nth-child(3) input').val();
            //     const ordCode = $row.find('td:nth-child(4)').text().trim() || $row.find('td:nth-child(4) input').val();
            //     const brand = $row.find('td:nth-child(6)').text().trim() || $row.find('td:nth-child(6) input').val();
                
            //     Swal.fire({
            //         title: 'Confirm Deletion',
            //         html: `Are you sure you want to delete this item?<br><br>
            //             <strong>Type:</strong> ${type}<br>
            //             <strong>Ordering Code:</strong> ${ordCode}<br>
            //             <strong>Brand:</strong> ${brand}<br><br>
            //             This will delete all related records for this item.`,
            //         icon: 'warning',
            //         showCancelButton: true,
            //         confirmButtonColor: '#d33',
            //         cancelButtonColor: '#3085d6',
            //         confirmButtonText: 'Yes, delete it!'
            //     }).then((result) => {
            //         if (result.isConfirmed) {
            //             // AJAX request to delete the item
            //             $.ajax({
            //                 url: 'delete_bom_item.php',
            //                 type: 'POST',
            //                 data: {
            //                     item_id: itemId,
            //                     so_number: so_number
            //                 },
            //                 dataType: 'json',
            //                 success: function(response) {
            //                     if (response.success) {
            //                         Swal.fire({
            //                             icon: 'success',
            //                             title: 'Deleted!',
            //                             text: response.message
            //                         }).then(() => {
            //                             // Refresh the data
            //                             $('#so_number').trigger('change');
            //                         });
            //                     } else {
            //                         Swal.fire({
            //                             icon: 'error',
            //                             title: 'Error',
            //                             text: response.message || 'Failed to delete the item'
            //                         });
            //                     }
            //                 },
            //                 error: function(xhr, status, error) {
            //                     console.error('AJAX Error:', xhr.responseText);
            //                     Swal.fire({
            //                         icon: 'error',
            //                         title: 'Error',
            //                         text: 'An error occurred while deleting the item: ' + error
            //                     });
            //                 }
            //             });
            //         }
            //     });
            // });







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



            // Select/Deselect all checkboxes
            $(document).on('change', '#select-all-addendum-items', function() {
                $('.item-checkbox').prop('checked', $(this).prop('checked'));
            });

            // Prevent select-all checkbox from being checked when manually unchecking items
            $(document).on('change', '.item-checkbox', function() {
                var allChecked = $('.item-checkbox').length === $('.item-checkbox:checked').length;
                $('#select-all-addendum-items').prop('checked', allChecked);
            });


            $(document).on('change', '#select-all-bom-addendum-items', function() {
                $('.addendum-checkbox').prop('checked', $(this).prop('checked'));
            });

            // Prevent select-all checkbox from being checked when manually unchecking items
            $(document).on('change', '.addendum-checkbox', function() {
                var allChecked = $('.addendum-checkbox').length === $('.addendum-checkbox:checked').length;
                $('#select-all-bom-addendum-items').prop('checked', allChecked);
            });





            // Update select-all checkbox functionality
            $('#select-all-addendum-items').change(function() {
                const isChecked = $(this).prop('checked');
                $('.item-checkbox').prop('checked', isChecked);
            });
            $('#select-all-bom-addendum-items').change(function() {
                const isChecked = $(this).prop('checked');
                $('.addendum-checkbox').prop('checked', isChecked);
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
</html>
