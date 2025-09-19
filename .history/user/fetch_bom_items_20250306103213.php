<?php
// user/fetch_bom_items.php

require '../connection/connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    if (empty($so_number) || $so_number === 'Select Sales Order') {
        throw new Exception('Please select a valid Sales Order number.');
    }

    // Query BOM items grouped by type, ord_code, description, brand, unit_of_pcs
/*************  ✨ Codeium Command 🌟  *************/
    $stmt = $pdo->prepare("
            SELECT h.id, h.so_number, h.item_number, h.unit_of_pcs, h.status, h.reference_number, 
                   h.bom_qty, h.bom_file_name, h.prepared_by, h.approved_by, h.created_by, h.created_at,
                   b.id AS body_id, b.bom_header_id, b.qty, b.type, b.model, b.brand, b.description, 
                   b.remarks, b.ord_code
            SELECT h.*, b.* 
            FROM item_bom_header h
            JOIN item_bom_body b ON h.id = b.bom_header_id
            WHERE h.so_number = :so_number
            ORDER BY b.type, b.description
        ");
/******  eda5f3ee-1c35-4dc4-b113-5cf9b491ca82  *******/
    $stmt->execute([$so_number]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // checklist property for each item (default unchecked)
    foreach ($items as &$item) {
        $item['checked'] = false;
    }

    echo json_encode(['success' => true, 'items' => $items]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>