<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['so_number']) && isset($_POST['item_number'])) {
        $so_number = $_POST['so_number'];
        $item_number = $_POST['item_number'];
        $iph_id = $_POST['iph_id'];

        // Updated SQL query to fetch all categories, descriptions, quantities, uom, and remarks
        $query = "
            SELECT
                s.so_number, 
                i.item_number, 
                c.category, 
                ipb.description AS ipb_description, 
                ipb.qty AS desc_qty, 
                ipb.uom, 
                ipb.remarks, 
                u.fullname, 
                iph.enc_type, 
                i.prod_line,
                i.panel_desc, 
                i.qty AS panelQty, 
                i.ium,
                ipb.id,
                ipb.row_number,
                ipb.category_id,
                ipb.comp_status,
                qb.testing_status,
                qb.qty_received
            FROM 
                so_number s
            LEFT JOIN item i ON s.so_number = i.so_number
            LEFT JOIN item_part_header iph ON i.item_id = iph.item_id
            LEFT JOIN item_part_body ipb ON iph.item_id = ipb.item_id AND ipb.iph_id = iph.id
            LEFT JOIN item_category c ON ipb.category_id = c.id 
            LEFT JOIN USER u ON s.created_by = u.user_id
            LEFT JOIN qa_header qh ON iph.id = qh.fpft_id
            LEFT JOIN qa_body qb ON qh.id = qb.qa_header_id AND qb.material_id = ipb.material_id
            WHERE s.so_number = '$so_number' AND i.item_number = '$item_number' AND ipb.iph_id = '$iph_id'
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
                    'description' => $row['ipb_description'],
                    'desc_qty' => $row['desc_qty'],
                    'uom' => $row['uom'],
                    'remarks' => $row['remarks'],
                    'id' => $row['id'],
                    'category' => $row['category'],  // Category for this description
                    'row_number' => $row['row_number'],
                    'category_id' => $row['category_id'],
                    // 'comp_status' => $row['comp_status'],
                    'testing_status' => $row['testing_status'],
                    'qty_received' => $row['qty_received'],
                ];

                // Append the description data to the descriptions array
                $descriptions[] = $descriptionData;

                // Populate the other fields only once (for the first record)
                if (empty($data)) {
                    $data = [
                        'prod_line' => $row['prod_line'],
                        'panel_desc' => $row['panel_desc'],
                        'enc_type' => $row['enc_type'],
                        'panelQty' => $row['panelQty'],
                        'ium' => $row['ium'],
                        'uom' => $row['uom'],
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