<?php
session_start();
include("../../../connection/connection.php");

// Get data from POST request
$reportTo = $_POST['reportTo'];
$missingItems = json_decode($_POST['missingItems'], true);
$lackingItems = json_decode($_POST['lackingItems'], true);

$response = array(
    'status' => 'success',
    'message' => 'All items updated successfully'
);

// Begin transaction to ensure data integrity
mysqli_begin_transaction($con);

try {
    // Process missing items
    foreach ($missingItems as $item) {
        $ctrlNum = mysqli_real_escape_string($con, $item['ctrlNum']);
        
        // Update the report_to field in the item_part_header table
        $query = "UPDATE item_part_header SET report_to = '$reportTo' 
                  WHERE fpft_number = '$ctrlNum'";
        
        if (!mysqli_query($con, $query)) {
            throw new Exception("Error updating missing item: " . mysqli_error($con));
        }
    }
    
    // Process lacking items
    foreach ($lackingItems as $item) {
        $ctrlNum = mysqli_real_escape_string($con, $item['ctrlNum']);
        
        // Update the report_to field in the item_part_header table
        $query = "UPDATE item_part_header SET report_to = '$reportTo' 
                  WHERE fpft_number = '$ctrlNum'";
        
        if (!mysqli_query($con, $query)) {
            throw new Exception("Error updating lacking item: " . mysqli_error($con));
        }
    }
    
    // Commit the transaction
    mysqli_commit($con);
    
} catch (Exception $e) {
    // Roll back the transaction if any query fails
    mysqli_rollback($con);
    $response['status'] = 'error';
    $response['message'] = $e->getMessage();
}

// Return the response as JSON
echo json_encode($response);
?>