<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['so_number']) && isset($_POST['item_number'])) {
        $so_number = $_POST['so_number'];
        $item_number = $_POST['item_number'];
        $qh_id = $_POST['qh_id'];

        // Updated SQL query to fetch data from missing_materials and item_category tables
        $query = "
            SELECT
                ic.category, 
                mm.description, 
                mm.qty AS desc_qty, 
                mm.remarks, 
                mm.id,
                mm.category_id
            FROM 
                missing_materials mm
            LEFT JOIN item_category ic ON mm.category_id = ic.id
            WHERE 
                mm.qa_header_id = '$qh_id'
                AND mm.item_id IN (SELECT item_id FROM item WHERE item_number = '$item_number')
            ORDER BY 
                mm.category_id, mm.id
        ";

        // Execute the query
        $result = mysqli_query($con, $query);
        if ($result) {
            $data = [];
            $descriptions = [];

            // Loop through all the rows and store categories and descriptions with their qty and remarks
            while ($row = mysqli_fetch_assoc($result)) {
                // Create an array for each description with qty and remarks
                $descriptionData = [
                    'description' => $row['description'],
                    'desc_qty' => $row['desc_qty'],
                    'remarks' => $row['remarks'],
                    'id' => $row['id'],
                    'category' => $row['category'],  // Category from item_category table
                    'category_id' => $row['category_id'],
                    'uom' => '', // Empty as not needed
                    'testing_status' => '', // Empty as not needed
                    'qty_received' => '' // Empty as not needed
                ];

                // Append the description data to the descriptions array
                $descriptions[] = $descriptionData;
            }

            // Now add the descriptions array to the data array
            $data['descriptions'] = $descriptions;

            // Return the data as a JSON response
            echo json_encode($data);
        } else {
            // Query execution failed
            echo json_encode(['success' => false, 'error' => mysqli_error($con)]);
        }
    }
}
?>