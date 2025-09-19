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

        // First, get the enclosure information (dedicated query for enclosures)
        $enclosure_query = "
            SELECT DISTINCT
                s.so_number, 
                i.item_number,
                i.qty AS panelQty,
                i.ium AS ium,
                ibomb.type AS bom_type,
                ibomb.description AS bom_description,
                CAST(ibomb.qty AS UNSIGNED) AS bom_qty,
                ibomb.brand AS bom_brand
            FROM 
                so_number s
            LEFT JOIN item i ON s.so_number = i.so_number
            LEFT JOIN item_bom_header ibomh ON i.item_number = ibomh.item_number
            LEFT JOIN item_bom_body ibomb ON ibomh.id = ibomb.bom_header_id
            WHERE 
                s.so_number = '$so_number' 
                AND i.item_number IN ($item_numbers_str)
                AND ibomb.type = 'ENCL'
                AND ibomb.bom_header_id IN (
                    SELECT id 
                    FROM item_bom_header 
                    WHERE so_number = '$so_number' AND item_number IN ($item_numbers_str)
                )
            ORDER BY CAST(i.item_number AS UNSIGNED) ASC
        ";

        // Query for BOC data
        $boc_query = "
            SELECT DISTINCT
                s.so_number, 
                i.item_number, 
                ibb.boc_section, 
                ibb.boc_description AS ibb_description, 
                SUM(ibb.boc_item_qty) AS desc_qty,
                i.qty AS panelQty, 
                i.ium AS ium,
                ibb.id,
                ibb.boc_type,
                ibb.boc_brand
            FROM 
                so_number s
            LEFT JOIN item i ON s.so_number = i.so_number
            LEFT JOIN item_boc_header ibh ON i.item_number = ibh.boc_item_no
            LEFT JOIN item_boc_body ibb ON ibh.id = ibb.header_id
            WHERE 
                s.so_number = '$so_number' 
                AND i.item_number IN ($item_numbers_str)
                AND ibb.header_id IN (
                    SELECT id 
                    FROM item_boc_header 
                    WHERE so_number = '$so_number' AND boc_item_no IN ($item_numbers_str)
                )
            GROUP BY 
                s.so_number, i.item_number, ibb.boc_section, ibb.boc_description, ibb.boc_type, ibb.boc_brand
            ORDER BY 
                CAST(i.item_number AS UNSIGNED) ASC, 
                ibb.id ASC
        ";

        // Execute the enclosure query
        $enclosureResult = mysqli_query($con, $enclosure_query);
        // Execute the BOC query
        $bocResult = mysqli_query($con, $boc_query);

        if ($enclosureResult && $bocResult) {
            $data = [];
            $enclosures = [];
            $descriptions = [];
            $ium = '';
            $panelQty = '';

            // Process enclosures first
            while ($row = mysqli_fetch_assoc($enclosureResult)) {
                $enclosureData = [
                    'item_number' => $row['item_number'],
                    'bom_description' => $row['bom_description'],
                    'bom_qty' => $row['bom_qty'],
                    'bom_brand' => $row['bom_brand'],
                    'bom_type' => $row['bom_type'] // Should be 'ENCL'
                ];
                
                $enclosures[] = $enclosureData;
                
                // Set these values only once
                if (empty($ium)) {
                    $ium = $row['ium'];
                    $panelQty = $row['panelQty'];
                }
            }

            // Process BOC data
            while ($row = mysqli_fetch_assoc($bocResult)) {
                $descriptionData = [
                    'boc_description' => $row['ibb_description'],
                    'desc_qty' => $row['desc_qty'],
                    'boc_section' => $row['boc_section'],
                    'item_number' => $row['item_number'],
                    'boc_type' => $row['boc_type'],
                    'boc_brand' => $row['boc_brand']
                ];
                
                $descriptions[] = $descriptionData;
                
                // Set these values only once if not already set
                if (empty($ium)) {
                    $ium = $row['ium'];
                    $panelQty = $row['panelQty'];
                }
            }

            // Build the data array
            $data = [
                'panelQty' => $panelQty,
                'ium' => $ium,
                'enclosures' => $enclosures,
                'descriptions' => $descriptions
            ];

            // Return the data as a JSON response
            echo json_encode($data);
        } else {
            // Query execution failed
            echo json_encode(['success' => false, 'error' => mysqli_error($con)]);
        }
    }
}
?>