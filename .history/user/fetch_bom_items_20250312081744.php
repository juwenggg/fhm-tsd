<?php
// fetch_bom_items.php

require '../connection/connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    $get_details = isset($_POST['get_details']) ? true : false;
    
    if (empty($so_number) || $so_number === 'Select Sales Order') {
        throw new Exception('Please select a valid Sales Order number.');
    }

    // Fetch sales order details
    $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM so_number WHERE so_number = :so_number");
    $stmt->execute(['so_number' => $so_number]);
    $salesOrderDetails = $stmt->fetch(PDO::FETCH_ASSOC);

    // Fetch BOM items
    $stmt = $pdo->prepare("
        SELECT b.id, b.qty, b.type, b.model, b.brand, b.description, 
               b.remarks, b.ord_code, h.so_number, h.item_number, 
               h.unit_of_pcs, h.panel_name, h.status, h.bom_qty, 
               h.bom_file_name, h.prepared_by, 
               h.approved_by, h.created_by, h.created_at
        FROM item_bom_header h
        JOIN item_bom_body b ON h.id = b.bom_header_id
        WHERE h.so_number = ?
        ORDER BY b.type, b.description
    ");
    $stmt->execute([$so_number]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);


    // query to get the latest addendum records
    $stmt = $pdo->prepare("
            SELECT bad.*
            FROM bom_add_deduc bad
            INNER JOIN (
                SELECT bom_body_id, MAX(id) as max_id
                FROM bom_add_deduc
                GROUP BY bom_body_id
            ) latest ON bad.id = latest.max_id
            WHERE bad.bom_header_id IN (
                SELECT id FROM item_bom_header WHERE so_number = :so_number
            )
        ");
        $stmt->execute(['so_number' => $so_number]);
        $latestAddendums = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'so_number' => $salesOrderDetails,
        'items' => $items
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
