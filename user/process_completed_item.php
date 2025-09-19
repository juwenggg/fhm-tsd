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
$userId = $_SESSION['id'];

// Start transaction
mysqli_autocommit($con, false);
$success = true;

try {
    // 1. Get the item_id for the given SO number and item number
    $itemIdQuery = "SELECT item_id FROM item WHERE so_number = '$soNumber' AND item_number = '$itemNumber' LIMIT 1";
    $itemIdResult = mysqli_query($con, $itemIdQuery);
    
    if (!$itemIdResult || mysqli_num_rows($itemIdResult) == 0) {
        throw new Exception("Item not found");
    }
    
    $itemRow = mysqli_fetch_assoc($itemIdResult);
    $itemId = $itemRow['item_id'];
    
    // 2. Get the missing material record to find the qa_header_id
    $missingQuery = "SELECT mm.id, mm.qa_header_id 
                     FROM missing_materials mm 
                     WHERE mm.item_id = '$itemId'
                     AND mm.report_to = '2'
                     LIMIT 1";
    $missingResult = mysqli_query($con, $missingQuery);
    
    if (!$missingResult || mysqli_num_rows($missingResult) == 0) {
        throw new Exception("Missing material record not found");
    }
    
    $missingRow = mysqli_fetch_assoc($missingResult);
    $missingId = $missingRow['id'];
    $qaHeaderId = $missingRow['qa_header_id'];
    
    // 3. Get the fpft_id from qa_header
    $qaQuery = "SELECT fpft_id FROM qa_header WHERE id = '$qaHeaderId' LIMIT 1";
    $qaResult = mysqli_query($con, $qaQuery);
    
    if (!$qaResult || mysqli_num_rows($qaResult) == 0) {
        throw new Exception("QA header record not found");
    }
    
    $qaRow = mysqli_fetch_assoc($qaResult);
    $fpftId = $qaRow['fpft_id'];
    
    // 4. Update the qa_status in fpft_header to "from tsd"
    $updateFpftQuery = "UPDATE fpft_header SET qa_status = 'from tsd' WHERE item_id = '$itemId'";
    $updateFpftResult = mysqli_query($con, $updateFpftQuery);
    
    if (!$updateFpftResult) {
        throw new Exception("Failed to update fpft_header: " . mysqli_error($con));
    }
    
    // 5. Delete the record from missing_materials
    $deleteQuery = "DELETE FROM missing_materials WHERE id = '$missingId'";
    $deleteResult = mysqli_query($con, $deleteQuery);
    
    if (!$deleteResult) {
        throw new Exception("Failed to delete from missing_materials: " . mysqli_error($con));
    }
    
    // Commit the transaction
    mysqli_commit($con);
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Item marked as completed successfully'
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