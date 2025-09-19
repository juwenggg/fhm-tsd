<?php
session_start();
include("../connection/connection.php");

// Check if user is logged in and has proper authorization
if (!isset($_SESSION['id']) || $_SESSION['department'] != "tsd") {
    echo json_encode([
        'status' => 'error',
        'message' => 'Unauthorized access'
    ]);
    exit;
}

// Check if the required parameters are provided
if (!isset($_POST['so_number']) || !isset($_POST['item_number'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Missing required parameters'
    ]);
    exit;
}

$soNumber = mysqli_real_escape_string($con, $_POST['so_number']);
$itemNumber = mysqli_real_escape_string($con, $_POST['item_number']);
$fpftNumber = mysqli_real_escape_string($con, $_POST['fpft_number']);
$userId = $_SESSION['id'];

// Start transaction
mysqli_autocommit($con, false);
$success = true;

try {
    // Get the item_id for the given SO number and item number
    $itemIdQuery = "SELECT item_id FROM item WHERE so_number = '$soNumber' AND item_number = '$itemNumber' LIMIT 1";
    $itemIdResult = mysqli_query($con, $itemIdQuery);
    
    if (!$itemIdResult || mysqli_num_rows($itemIdResult) == 0) {
        throw new Exception("Item not found");
    }
    
    $itemRow = mysqli_fetch_assoc($itemIdResult);
    $itemId = $itemRow['item_id'];
    
    // Get the missing material record to find the qa_header_id
    $missingQuery = "SELECT mm.id, mm.qa_header_id 
                     FROM missing_materials mm 
                     WHERE mm.item_id = '$itemId'
                     AND mm.report_to = '1'
                     LIMIT 1";
    $missingResult = mysqli_query($con, $missingQuery);
    
    if (!$missingResult || mysqli_num_rows($missingResult) == 0) {
        throw new Exception("Missing material record not found");
    }
    
    $missingRow = mysqli_fetch_assoc($missingResult);
    $missingId = $missingRow['id'];
    $qaHeaderId = $missingRow['qa_header_id'];
    
    // Get the fpft_id from qa_header
    $qaQuery = "SELECT fpft_id FROM qa_header WHERE id = '$qaHeaderId' LIMIT 1";
    $qaResult = mysqli_query($con, $qaQuery);
    
    if (!$qaResult || mysqli_num_rows($qaResult) == 0) {
        throw new Exception("QA header record not found");
    }
    
    $qaRow = mysqli_fetch_assoc($qaResult);
    $fpftId = $qaRow['fpft_id'];
    
    // Fixed: Use comma instead of AND, and check if qa_status should be string or integer
    // Option 1: If qa_status is a string field (VARCHAR/TEXT)
    $updateFpftQuery = "UPDATE fpft_header SET qa_status = 'from tsd', report_to = '8' WHERE item_id = '$itemId'";
    
    // Option 2: If qa_status is an integer field, you might need to use a status code instead
    // $updateFpftQuery = "UPDATE fpft_header SET qa_status = 3, report_to = 8 WHERE item_id = '$itemId'";
    
    $updateFpftResult = mysqli_query($con, $updateFpftQuery);
    
    if (!$updateFpftResult) {
        throw new Exception("Failed to update fpft_header: " . mysqli_error($con));
    }
    
    // Check if any rows were actually updated
    if (mysqli_affected_rows($con) == 0) {
        throw new Exception("No fpft_header record found with the specified item_id: $itemId");
    }
    
    // Update material_master to set current_dept to '8'
    $updateMaterialQuery = "UPDATE material_master SET current_dept = '8' WHERE so_number = '$soNumber'";
    $updateMaterialResult = mysqli_query($con, $updateMaterialQuery);
    
    if (!$updateMaterialResult) {
        throw new Exception("Failed to update material_master: " . mysqli_error($con));
    }
    
    // Delete the record from missing_materials
    $deleteQuery = "DELETE FROM missing_materials WHERE id = '$missingId'";
    $deleteResult = mysqli_query($con, $deleteQuery);
    
    if (!$deleteResult) {
        throw new Exception("Failed to delete from missing_materials: " . mysqli_error($con));
    }
    
    // Commit the transaction
    mysqli_commit($con);
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Item marked as completed successfully',
        'debug' => [
            'item_id' => $itemId,
            'rows_affected' => mysqli_affected_rows($con)
        ]
    ]);
    
} catch (Exception $e) {
    // Rollback the transaction on error
    mysqli_rollback($con);
    
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
    
} finally {
    // Restore autocommit mode
    mysqli_autocommit($con, true);
}
?>