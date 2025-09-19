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
        SELECT b.id, b.item_number, b.item_qty, b.ref_no, b.unit_of_pcs, 
               b.panel_name, b.components_qty AS bom_qty, b.type, b.model, 
               b.brand, b.description AS ord_code, b.description
        FROM item_boc_header h
        JOIN item_boc_body b ON h.id = b.boc_header_id
        WHERE h.so_number = ?
        ORDER BY b.type, b.description
    ");
    $stmt->execute([$so_number]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'so_number' => $salesOrderDetails,
        'items' => $items
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>