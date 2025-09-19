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













?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Items</title>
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
            <?php include("include/home.php")?>
        </div>



        <div class="text-center" style="padding-top: 1rem;">
            <h1>Create BOM</h1>
        </div>


        


        


    </div>


    <script>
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
