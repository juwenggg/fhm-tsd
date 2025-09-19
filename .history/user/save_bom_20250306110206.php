<?php
// save_bom.php

require '../connection/connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Start transaction
    $pdo->beginTransaction();
    
    $so_number = $_POST['so_number'] ?? '';
    if (empty($so_number) || $so_number === 'Select Sales Order') {
        throw new Exception('Please select a valid Sales Order number.');
    }
    
    // Get header ID or create new one if not exists
    $stmt = $pdo->prepare("SELECT id FROM item_boc_header WHERE so_number = ?");
    $stmt->execute([$so_number]);
    $header = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$header) {
        // Get project and customer names
        $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM so_number WHERE so_number = ?");
        $stmt->execute([$so_number]);
        $so_details = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$so_details) {
            throw new Exception("Sales order details not found.");
        }
        
        // Create new header
        $stmt = $pdo->prepare("INSERT INTO item_boc_header (so_number, prject_name, cust_name, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$so_number, $so_details['prject_name'], $so_details['cust_name']]);
        $header_id = $pdo->lastInsertId();
    } else {
        $header_id = $header['id'];
    }
    
    // Process each item
    $item_numbers = $_POST['item_numbers'] ?? [];
    $item_qty = $_POST['item_qty'] ?? [];
    $ref_no = $_POST['ref_no'] ?? [];
    $unit_of_pcs = $_POST['unit_of_pcs'] ?? [];
    $panel_name = $_POST['panel_name'] ?? [];
    $components_qty = $_POST['components_qty'] ?? [];
    $types = $_POST['types'] ?? [];
    $models = $_POST['models'] ?? [];
    $brands = $_POST['brands'] ?? [];
    $descriptions = $_POST['descriptions'] ?? [];
    
    $count = count($item_numbers);
    $stmt = $pdo->prepare("
        INSERT INTO item_boc_body 
        (boc_header_id, item_number, item_qty, ref_no, unit_of_pcs, panel_name, components_qty, type, model, brand, description, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    
    for ($i = 0; $i < $count; $i++) {
        // Skip empty rows
        if (empty($item_numbers[$i]) && empty($panel_name[$i]) && empty($types[$i]) && empty($descriptions[$i])) {
            continue;
        }
        
        $stmt->execute([
            $header_id,
            $item_numbers[$i] ?? '',
            $item_qty[$i] ?? 0,
            $ref_no[$i] ?? '',
            $unit_of_pcs[$i] ?? '',
            $panel_name[$i] ?? '',
            $components_qty[$i] ?? 0,
            $types[$i] ?? '',
            $models[$i] ?? '',
            $brands[$i] ?? '',
            $descriptions[$i] ?? '',
        ]);
    }
    
    // Commit transaction
    $pdo->commit();
    
    echo json_encode(['success' => true, 'message' => 'BOM items saved successfully.']);
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>