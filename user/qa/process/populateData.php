<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['so_number']) && isset($_POST['item_number'])) {
        $so_number = $_POST['so_number'];
        $item_number = $_POST['item_number'];
        $iph_id = $_POST['iph_id'];

        // First query to get FPFT data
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
                IFNULL(qb.testing_status, '') AS testing_status,
                IFNULL(qb.qty_received, '') AS qty_received,
                CASE
                    WHEN iph.qty_completed > 0 THEN FLOOR(ipb.qty / iph.qty_completed)
                    ELSE ipb.qty
                END AS boc_qty,
                iph.qty_completed
            FROM 
                so_number s
            LEFT JOIN item i ON s.so_number = i.so_number
            LEFT JOIN fpft_header iph ON i.item_id = iph.item_id
            LEFT JOIN fpft_body ipb ON iph.item_id = ipb.item_id AND ipb.fpft_header_id = iph.id
            LEFT JOIN item_category c ON ipb.category_id = c.id 
            LEFT JOIN USER u ON s.created_by = u.user_id
            LEFT JOIN qa_header qh ON iph.id = qh.fpft_id
            LEFT JOIN qa_body qb ON qh.id = qb.qa_header_id AND qb.material_id = ipb.material_id
            LEFT JOIN (
                SELECT ibh.boc_item_no, ibb.boc_description, ibb.boc_section, ibb.boc_item_qty, ibb.header_id
                FROM item_boc_header ibh
                JOIN item_boc_body ibb ON ibh.id = ibb.header_id
            ) ibb ON i.item_number = ibb.boc_item_no 
                AND (ibb.boc_description = ipb.description OR ibb.boc_description IS NULL)
                AND (ibb.boc_section = c.category OR ibb.boc_section = 'Null' OR ibb.boc_section IS NULL)
            WHERE s.so_number = '$so_number' AND i.item_number = '$item_number' AND ipb.fpft_header_id = '$iph_id'
            GROUP BY ipb.id
        ";

        // Second query to get BOM data
        $bom_query = "
            SELECT 
                bomb.description AS bom_description,
                CAST(bomb.qty AS UNSIGNED) AS bom_qty,
                CAST(bomb.qty AS UNSIGNED) * i.qty AS total_bom_qty,
                bomb.category_id AS bom_category_id,
                ic.category AS bom_category_name
            FROM 
                item_bom_header bomh
            LEFT JOIN item_bom_body bomb ON bomh.id = bomb.bom_header_id
            LEFT JOIN item_category ic ON bomb.category_id = ic.id
            LEFT JOIN item i ON bomh.item_number = i.item_number
            WHERE 
                bomh.so_number = '$so_number' 
                AND bomh.item_number = '$item_number'
                AND bomb.description IS NOT NULL
                AND bomb.category_id IS NOT NULL
                AND bomh.bom_qty IS NOT NULL
            GROUP BY bomb.id
        ";

        // Execute the first query
        $result = mysqli_query($con, $query);
        $bom_result = mysqli_query($con, $bom_query);
        
        if ($result) {
            $data = [];
            $descriptions = [];
            $bom_items = [];
            $existing_combinations = []; // To track existing category_id + description combinations

            // Process FPFT data first
            while ($row = mysqli_fetch_assoc($result)) {
                $descriptionData = [
                    'description' => $row['ipb_description'],
                    'desc_qty' => $row['desc_qty'],
                    'uom' => $row['uom'],
                    'remarks' => $row['remarks'],
                    'id' => $row['id'],
                    'category' => $row['category'],
                    'row_number' => $row['row_number'],
                    'category_id' => $row['category_id'],
                    'testing_status' => $row['testing_status'],
                    'qty_received' => $row['qty_received'],
                    'comp_status' => $row['comp_status'],
                    'boc_qty' => $row['boc_qty'],
                    'qty_completed' => $row['qty_completed']
                ];

                $descriptions[] = $descriptionData;
                // Store the combination to check against BOM items
                $existing_combinations[$row['category_id'] . '|' . $row['ipb_description']] = true;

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

            // Process BOM data if available, skipping duplicates
            if ($bom_result) {
                while ($bom_row = mysqli_fetch_assoc($bom_result)) {
                    $combo_key = $bom_row['bom_category_id'] . '|' . $bom_row['bom_description'];
                    
                    // Only add if this combination doesn't exist in FPFT data
                    if (!isset($existing_combinations[$combo_key])) {
                        $bom_items[] = [
                            'bom_description' => $bom_row['bom_description'],
                            'bom_qty' => $bom_row['bom_qty'],
                            'total_bom_qty' => $bom_row['total_bom_qty'],
                            'bom_category_id' => $bom_row['bom_category_id'],
                            'bom_category_name' => $bom_row['bom_category_name']
                        ];
                    }
                }
            }

            $data['descriptions'] = $descriptions;
            $data['bom_items'] = $bom_items;

            echo json_encode($data);
        } else {
            echo json_encode(['success' => false, 'error' => mysqli_error($con)]);
        }
    }
}
?>