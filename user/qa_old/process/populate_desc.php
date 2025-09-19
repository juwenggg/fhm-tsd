<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['so_number']) && isset($_POST['item_number'])) {
        $so_number = $_POST['so_number'];
        $item_number = $_POST['item_number'];  // Get the item_number sent from the client

        $query = "
            SELECT 
                ic.category, 
                ipb.description, 
                ipb.qty, 
                ipb.uom, 
                ipb.remarks
            FROM 
                so_number AS so
            LEFT JOIN 
                item AS i ON so.so_number = i.so_number
            LEFT JOIN 
                item_part_body AS ipb ON i.item_id = ipb.item_id
            LEFT JOIN 
                item_category AS ic ON ipb.category_id = ic.id
            WHERE 
                so.so_number = '$so_number' AND i.item_number = '$item_number'
        ";

        // Execute the query
        $result = mysqli_query($con, $query);
        if ($result) {
            $data = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = [
                    'category' => $row['category'],
                    'description' => $row['description'],
                    'qty' => $row['qty'],
                    'uom' => $row['uom'],
                    'remarks' => $row['remarks'],
                ];
            }
            if (!empty($data)) {
                // Send back the data as JSON
                echo json_encode([
                    'success' => true,
                    'data' => $data,
                ]);
            } else {
                // No records found for the given so_number and item_number
                echo json_encode(['success' => false]);
            }
        } else {
            // Query execution failed
            echo json_encode(['success' => false, 'error' => mysqli_error($con)]);
        }
    }
}
?>
