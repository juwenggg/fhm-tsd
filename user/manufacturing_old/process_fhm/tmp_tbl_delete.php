<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

// Check if the row_id is provided via POST
if (isset($_POST['row_id'])) {
    $rowId = $_POST['row_id'];
    
    // Prepare the DELETE query
    $query = "DELETE FROM item_part_body WHERE id = ?";
    
    // Prepare statement
    if ($stmt = $con->prepare($query)) {
        // Bind the parameter to the query
        $stmt->bind_param("i", $rowId); // "i" denotes an integer type
        
        // Execute the query
        if ($stmt->execute()) {
            // Send success response
            echo json_encode(['success' => true]);
        } else {
            // Send error response
            echo json_encode(['success' => false, 'message' => 'Failed to delete the row.']);
        }
        
        // Close the statement
        $stmt->close();
    } else {
        // If query preparation fails
        echo json_encode(['success' => false, 'message' => 'Failed to prepare the query.']);
    }
} else {
    // If no row_id is provided
    echo json_encode(['success' => false, 'message' => 'No row ID provided.']);
}

// Close the database connection
$con->close();
?>
