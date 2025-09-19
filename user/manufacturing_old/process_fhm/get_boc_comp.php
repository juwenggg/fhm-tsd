<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['so_number']) && isset($_POST['item_number'])) {
        $so_number = $_POST['so_number'];
        $item_numbers = $_POST['item_number']; // This is an array of selected item numbers

        // Ensure item_number is an array, and sanitize input
        $item_numbers = array_map('intval', $item_numbers); // Sanitize item numbers to integers
        $item_numbers_str = implode(",", $item_numbers); // Create a comma-separated string

        // Updated SQL query to sum boc_item_qty for the same boc_section and boc_description
        $query = "
            SELECT DISTINCT
                s.so_number, 
                i.item_number, 
                ibb.boc_section, 
                ibb.boc_description AS ibb_description, 
                SUM(ibb.boc_item_qty) AS desc_qty,   -- Sum boc_item_qty for each description
                i.qty AS panelQty, 
                ibh.boc_unit_of_pcs AS ium,
                ibb.id,
                i.item_number,
                ibb.boc_type,
                ibb.boc_brand
            FROM 
                so_number s
            LEFT JOIN item i ON s.so_number = i.so_number
            LEFT JOIN item_boc_header ibh ON i.item_number = ibh.boc_item_no
            LEFT JOIN item_boc_body ibb ON ibh.id = ibb.header_id
            WHERE s.so_number = '$so_number' AND i.item_number IN ($item_numbers_str) AND
            ibb.header_id IN (
                SELECT id 
                FROM item_boc_header 
                WHERE so_number = '$so_number' AND boc_item_no IN ($item_numbers_str)
            ) 
            GROUP BY s.so_number, i.item_number, ibb.boc_section, ibb.boc_description, ibb.boc_type, ibb.boc_brand
            ORDER BY 
                CASE 
                    WHEN ibb.boc_type = 'ENCL' THEN 1 
                    ELSE 0 
                END ASC, 
                CAST(i.item_number AS UNSIGNED) ASC, 
                ibb.id ASC
        ";

        // Execute the query
        $result = mysqli_query($con, $query);
        if ($result) {
            $data = [];
            $descriptions = [];

            // Loop through all the rows and store categories and descriptions with their qty, uom, and remarks
            while ($row = mysqli_fetch_assoc($result)) {
                // Create an array for each description with qty, uom, and remarks
                $descriptionData = [
                    'boc_description' => $row['ibb_description'],
                    'desc_qty' => $row['desc_qty'],
                    'boc_section' => $row['boc_section'], // BOC section for this description
                    'item_number' => $row['item_number'], // Item number for this description
                    'boc_type' => $row['boc_type'],
                    'boc_brand' => $row['boc_brand'],
                ];

                // Append the description data to the descriptions array
                $descriptions[] = $descriptionData;

                // Populate the other fields only once (for the first record)
                if (empty($data)) {
                    $data = [
                        'panelQty' => $row['panelQty'],
                        'ium' => $row['ium'],
                    ];
                }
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
