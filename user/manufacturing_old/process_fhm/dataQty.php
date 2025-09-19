<?php

session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

// Check if POST variables are set
if (isset($_POST['so_number']) && isset($_POST['item_number'])) {
    $so_number = $_POST['so_number'];
    $item_number = $_POST['item_number'];
    
    // Prepare the SQL query using mysqli
    $query = "
        SELECT 
            i.qty AS item_qty, 
            iph.qty_completed 
        FROM 
            item i
        LEFT JOIN 
            item_part_header iph ON i.item_id = iph.item_id
        WHERE 
            i.item_number = ?
    ";
    
    // Prepare the statement
    if ($stmt = mysqli_prepare($con, $query)) {
        // Bind the parameters
        mysqli_stmt_bind_param($stmt, "s", $item_number);  // 's' is for string type
        
        // Execute the statement
        mysqli_stmt_execute($stmt);
        
        // Bind the result variables
        mysqli_stmt_bind_result($stmt, $item_qty, $qty_completed);
        
        // Fetch the result
        if (mysqli_stmt_fetch($stmt)) {
            // Calculate the remaining quantity
            $qty_remaining = $item_qty - $qty_completed;
    
            // Return the data as JSON
            echo json_encode([
                'success' => true,
                'so_number' => $so_number,
                'project_name' => 'Project Name Example',  // Replace with actual data from DB if needed
                'cust_name' => 'Customer Name Example',  // Replace with actual data from DB if needed
                'fpft_number' => 'FPFT Number Example',  // Replace with actual data from DB if needed
                'enc_type' => 'Enc Type Example',  // Replace with actual data from DB if needed
                'remarks' => 'Remarks Example',  // Replace with actual data from DB if needed
                'qty_completed' => $qty_completed,
                'partial_qty' => $qty_remaining,  // Send the remaining quantity
            ]);
        } else {
            // If no data found
            echo json_encode(['success' => false, 'message' => 'No data found']);
        }
        
        // Close the prepared statement
        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(['success' => false, 'message' => 'Query preparation failed']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
}

// Close the database connection
mysqli_close($con);
?>
