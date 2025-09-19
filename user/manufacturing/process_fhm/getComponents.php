<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['so_number']) && isset($_POST['item_number']) && isset($_POST['iph_id'])) {
        $so_number = mysqli_real_escape_string($con, $_POST['so_number']);
        $item_number = mysqli_real_escape_string($con, $_POST['item_number']);
        $iph_id = mysqli_real_escape_string($con, $_POST['iph_id']);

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
            iph.qty_completed AS qty_completed,
            (SELECT ibb.boc_item_qty 
             FROM item_boc_body ibb 
             JOIN item_boc_header ibh ON ibb.header_id = ibh.id
             WHERE ibh.so_number = s.so_number 
             AND ibh.boc_item_no = i.item_number 
             AND ibb.boc_description = ipb.description
             AND ibb.boc_section = c.category
             LIMIT 1) AS boc_item_qty,
            (SELECT ibb.boc_item_qty 
             FROM item_boc_body ibb 
             JOIN item_boc_header ibh ON ibb.header_id = ibh.id
             WHERE ibh.so_number = s.so_number 
             AND ibh.boc_item_no = i.item_number 
             AND ibb.boc_description = ipb.description
             AND ibb.boc_section = 'Null'
             LIMIT 1) AS null_section_qty,
            (SELECT COUNT(id) FROM fpft_header WHERE id = '$iph_id') AS enc_type_count
        FROM 
            so_number s
        LEFT JOIN item i ON s.so_number = i.so_number
        LEFT JOIN fpft_header iph ON i.item_id = iph.item_id
        LEFT JOIN fpft_body ipb ON iph.id = ipb.fpft_header_id
        LEFT JOIN item_category c ON ipb.category_id = c.id 
        LEFT JOIN USER u ON s.created_by = u.user_id 
        WHERE s.so_number = '$so_number' 
        AND i.item_number = '$item_number' 
        AND (ipb.fpft_header_id = '$iph_id' OR iph.id = '$iph_id')
        ";

        $result = mysqli_query($con, $query);
        
        if ($result) {
            $data = [];
            $descriptions = [];
            $seen = [];

            while ($row = mysqli_fetch_assoc($result)) {
                $desc_key = $row['id'];

                if (!isset($seen[$desc_key])) {
                    $qty_to_use = $row['desc_qty']; 
                    
                    if (!empty($row['boc_item_qty'])) {
                        $qty_to_use = $row['boc_item_qty'];
                    } elseif (!empty($row['null_section_qty'])) {
                        $qty_to_use = $row['null_section_qty'];
                    }
                    
                    $descriptionData = [
                        'description' => $row['ipb_description'],
                        'desc_qty' => $qty_to_use,
                        'uom' => $row['uom'],
                        'remarks' => $row['remarks'],
                        'id' => $row['id'],
                        'category' => $row['category'],
                        'row_number' => $row['row_number'],
                        'category_id' => $row['category_id'],
                        'item_number' => $row['item_number'],
                        'qty_source' => !empty($row['boc_item_qty']) ? 'category' : 
                                       (!empty($row['null_section_qty']) ? 'null_section' : 'fpft_body')
                    ];

                    $descriptions[] = $descriptionData;
                    $seen[$desc_key] = true;
                }

                if (empty($data)) {
                    $data = [
                        'prod_line' => $row['prod_line'],
                        'panel_desc' => $row['panel_desc'],
                        'enc_type' => $row['enc_type'],
                        'panelQty' => $row['panelQty'],
                        'ium' => $row['ium'],
                        'uom' => $row['uom'],
                        'qty_completed' => $row['qty_completed'],
                        'enc_type_count' => $row['enc_type_count'],
                    ];
                }
            }

            $data['descriptions'] = $descriptions;
        
            echo json_encode($data);
        } else {
            echo json_encode(['success' => false, 'error' => mysqli_error($con)]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Missing required parameters']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
?>