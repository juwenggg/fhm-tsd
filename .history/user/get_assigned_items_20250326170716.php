<?php
// get_assigned_items.php
require '../connection/connection.php';
header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    $staff_id = $_POST['staff_id'] ?? '';
    $batch = $_POST['batch'] ?? '';

    $stmt = $pdo->prepare("
        SELECT 
                    b.id,  -- Add this line to include item_boc_body.id

            h.so_number,
            h.boc_item_no,
            h.boc_qty,
            h.boc_unit_of_pcs,
            h.boc_panel_name,
            b.boc_section,
            b.boc_ord_code,
            b.boc_item_qty,
            b.boc_type,
            b.boc_model,
            b.boc_description,
            b.boc_brand
        FROM item_boc_header h
        JOIN item_boc_body b ON h.id = b.header_id
        WHERE h.so_number = :so_number
        AND h.assigned_to = :staff_id
        AND b.batch = :batch
        ORDER BY h.boc_item_no
    ");
    
    $stmt->execute([
        ':so_number' => $so_number,
        ':staff_id' => $staff_id,
        ':batch' => $batch
    ]);
    
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'items' => $items]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>