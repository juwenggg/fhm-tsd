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
    $stmt = $pdo->prepare("
            SELECT h.*, b.* 
            FROM item_bom_header h
            JOIN item_bom_body b ON h.id = b.bom_header_id
            WHERE h.so_number = :so_number
            AND b.boc_type NOT IN (
                SELECT UPPER(TRIM(exclude_type)) 
                FROM boc_exclude_type
            )
            AND b.boc_brand NOT IN (
                SELECT UPPER(TRIM(exclude_brand)) 
                FROM boc_exclude_brand
            )
            ORDER BY b.boc_type, b.boc_description
        ");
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