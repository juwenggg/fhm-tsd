<?php
require '../connection/connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    if (empty($so_number) || $so_number === 'Select Sales Order') {
        throw new Exception('Please select a valid Sales Order number.');
    }

    // Fetch items with a join to get both header and body details
    $stmt = $pdo->prepare("
        SELECT 
            h.id as bom_header_id, 
            h.so_number, 
            h.item_number, 
            h.bom_qty, 
            h.reference_number, 
            h.unit_of_pcs,
            b.qty as body_qty, 
            b.type, 
            b.model, 
            b.brand, 
            b.description, 
            b.remarks
        FROM 
            item_bom_header h
        LEFT JOIN 
            item_bom_body b ON h.id = b.bom_header_id
        WHERE 
            h.so_number = ?
    ");
    $stmt->execute([$so_number]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'items' => $items]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>