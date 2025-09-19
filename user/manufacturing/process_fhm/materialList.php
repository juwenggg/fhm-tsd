<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $so_number = $_POST['so_number'];
    $item_number = $_POST['item_number'];
    $response = [];
    
    // First, get the item_id (unchanged)
    $item_query = "SELECT item_id, qty FROM item WHERE so_number = ? AND item_number = ?";
    $stmt = $con->prepare($item_query);
    $stmt->bind_param("ss", $so_number, $item_number);
    $stmt->execute();
    $item_result = $stmt->get_result();
    $item_data = $item_result->fetch_assoc();
    $item_id = $item_data['item_id'];
    
    // Enclosure calculation (unchanged)
    $encl_query = "
        SELECT 
            iph.id,
            iph.enc_type,
            iph.qty_completed,
            (SELECT COUNT(*) 
             FROM fpft_header 
             WHERE item_id = iph.item_id 
             AND id = iph.id 
             AND enc_type IS NOT NULL 
             AND enc_type != '') as header_encl_count
        FROM fpft_header iph
        WHERE iph.item_id = ?
        AND iph.enc_type IS NOT NULL 
        AND iph.enc_type != ''
    ";
    
    $stmt_encl = $con->prepare($encl_query);
    $stmt_encl->bind_param("i", $item_id);
    $stmt_encl->execute();
    $encl_result = $stmt_encl->get_result();
    
    $total_encl = 0;
    $encl_details = [];
    
    while ($encl_row = $encl_result->fetch_assoc()) {
        $current_encl = 0;
        if ($encl_row['qty_completed'] > 0) {
            $current_encl = $encl_row['qty_completed'] * $encl_row['header_encl_count'];
        } else {
            $current_encl = $encl_row['header_encl_count'];
        }
        $total_encl += $current_encl;
        
        $encl_details[] = [
            'enc_type' => $encl_row['enc_type'],
            'qty_completed' => $encl_row['qty_completed'],
            'encl_count' => $encl_row['header_encl_count'],
            'total' => $current_encl
        ];
    }
    
    // Modified main query - Changed the join to LEFT JOIN for item_category and added handling for NULL categories
    $query = "
        WITH CombinedRequirements AS (
            SELECT 
                ibb.boc_section AS category,
                ibb.boc_description AS description,
                SUM(ibb.boc_item_qty) AS combined_qty_requirements
            FROM 
                item_boc_header ibh
                JOIN item_boc_body ibb ON ibh.id = ibb.header_id
            WHERE 
                ibh.so_number = ? 
                AND ibh.boc_item_no = ?
                AND ibb.boc_type != 'ENCL'
                AND ibb.boc_brand NOT LIKE 'NEMA%'
            GROUP BY 
                ibb.boc_section,
                ibb.boc_description
        ),
        CompletedQuantities AS (
            SELECT 
                COALESCE(c.category, 'Null') AS category,
                ipb.description,
                SUM(ipb.qty) as total_completed_qty,
                iph.qty_completed as set_qty
            FROM 
                fpft_body ipb
                JOIN fpft_header iph ON ipb.fpft_header_id = iph.id
                JOIN item i ON iph.item_id = i.item_id
                LEFT JOIN item_category c ON ipb.category_id = c.id
            WHERE 
                i.so_number = ?
                AND i.item_number = ?
            GROUP BY 
                COALESCE(c.category, 'Null'),
                ipb.description
        )
        SELECT 
            cr.category,
            cr.description,
            cr.combined_qty_requirements AS qty_requirements,
            i.qty AS item_qty,
            COALESCE(cq.total_completed_qty, 0) AS comp_qty,
            (SELECT SUM(CASE WHEN iph.isEnclOnly != 0 THEN iph.qty_completed ELSE 0 END) 
             FROM fpft_header iph 
             WHERE iph.item_id = i.item_id) AS total_qty_completed,
            i.qty - (SELECT SUM(CASE WHEN iph.isEnclOnly != 0 THEN iph.qty_completed ELSE 0 END) 
                     FROM fpft_header iph 
                     WHERE iph.item_id = i.item_id) AS remaining_qty
        FROM 
            CombinedRequirements cr
            JOIN item i ON i.so_number = ? AND i.item_number = ?
            LEFT JOIN CompletedQuantities cq ON cr.category = cq.category AND cr.description = cq.description
        GROUP BY 
            cr.category,
            cr.description
        ORDER BY 
            cr.category,
            cr.description
    ";
    
    $stmt = $con->prepare($query);
    $stmt->bind_param("ssssss", $so_number, $item_number, $so_number, $item_number, $so_number, $item_number);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $total_requirements = $row['qty_requirements'] * $row['item_qty'];
            $total_completed = $row['comp_qty'];
            $remaining = $total_requirements - $total_completed;
            $rem_encl = $row['item_qty'] - $total_encl;
            
            $response[] = [
                'category' => $row['category'],
                'description' => $row['description'],
                'qty_requirements' => $row['qty_requirements'],
                'total_requirements' => $total_requirements,
                'fpft_qty_completed' => $total_completed,
                'remaining' => $remaining,
                'total_qty_completed' => $row['total_qty_completed'],
                'remaining_qty' => $row['remaining_qty'],
                'total_encl' => $total_encl,
                'encl_details' => $encl_details,
                'max_allowed_encl' => $item_data['qty'],
                'rem_encl' => $rem_encl
            ];
        }
    } else {
        $response[] = [
            'category' => '',
            'description' => 'No data found',
            'qty_requirements' => '',
            'total_requirements' => '',
            'fpft_qty_completed' => '',
            'remaining' => '',
            'total_qty_completed' => '',
            'remaining_qty' => '',
            'total_encl' => 0,
            'encl_details' => [],
            'max_allowed_encl' => 0,
            'rem_encl' => 0
        ];
    }
    
    echo json_encode($response);
}
?>