<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['so_number']) && isset($_POST['item_number'])) {
        $so_number = $_POST['so_number'];
        $item_number = $_POST['item_number'];

        // SQL query to fetch prod_line, panel_desc, and ium based on so_number and item_number
        $query = "
            SELECT 
                prod_line, 
                panel_desc, 
                ium,
                qty
            FROM 
                item 
            WHERE 
                so_number = '$so_number' AND item_number = '$item_number'
        ";

        // Execute the query
        $result = mysqli_query($con, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            // Fetch the result as an associative array
            $row = mysqli_fetch_assoc($result);

            // Prepare the response data
            $data = [
                'prod_line' => $row['prod_line'],
                'panel_desc' => $row['panel_desc'],
                'ium' => $row['ium'],
                'qty'=> $row['qty'],
            ];

            // Return the data as a JSON response
            echo json_encode($data);
        } else {
            // No records found
            echo json_encode(['success' => false, 'message' => 'No data found for the provided SO number and item number.']);
        }
    } else {
        // Missing so_number or item_number in the request
        echo json_encode(['success' => false, 'message' => 'Sales Order number and Item number are required.']);
    }
} else {
    // Invalid request method
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
