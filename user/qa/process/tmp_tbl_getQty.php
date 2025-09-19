<?php
// Establish database connection
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

// Check if the request is POST and contains necessary data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check for all required parameters
    if (isset($_POST['so_number'], $_POST['item_number'], $_POST['iph_id'])) {
        $so_number = mysqli_real_escape_string($con, $_POST['so_number']);
        $item_number = mysqli_real_escape_string($con, $_POST['item_number']);
        $iph_id = mysqli_real_escape_string($con, $_POST['iph_id']); // Expecting iph_id, not id

        // SQL query
        $query = "
                SELECT 
                    iph.qty_completed, iph.remarks, iph.fpft_number,
                    SUM(iph.qty_completed) AS total_created,
                    i.qty - SUM(iph.qty_completed) AS rem_qty, 
                    qh.gen_remarks
                FROM 
                    fpft_header iph
                LEFT JOIN 
                    item i ON iph.item_id = i.item_id
                LEFT JOIN 
                    so_number so ON i.so_number = so.so_number
                LEFT JOIN
                    qa_header qh ON iph.id = qh.fpft_id
                WHERE 
                    so.so_number = '$so_number' 
                    AND i.item_number = '$item_number' 
                    AND qh.fpft_id = $iph_id
            ";

        $result = mysqli_query($con, $query);

        // Check if the query was successful
        if ($result && $row = mysqli_fetch_assoc($result)) {
            // Return the data as JSON
            echo json_encode([
                'success' => true,
                'qty_completed' => $row['qty_completed'],
                'remarks' => $row['remarks'],
                'fpft_number' => $row['fpft_number'],
                'total_created' => $row['total_created'],
                'rem_qty' => $row['rem_qty'],
                'gen_remarks' => $row['gen_remarks']
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'No matching data found']);
        }
    } else {
        // Missing required parameters
        echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    }
}

// iph.id=$iph_id
?>