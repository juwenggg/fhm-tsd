/*************  ✨ Codeium Command 🌟  *************/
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

    // Fetch sales order details
    $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM so_number WHERE so_number = :so_number");
    $stmt->execute(['so_number' => $so_number]);
    $salesOrderDetails = $stmt->fetch(PDO::FETCH_ASSOC);

    // Fetch BOM items
    $stmt = $pdo->prepare("
        SELECT h.*, b.* 
        FROM item_bom_header h
        JOIN item_bom_body b ON h.id = b.bom_header_id
        WHERE h.so_number = ?
        ORDER BY b.type, b.description
    ");
            SELECT h.*, b.* 
            FROM item_bom_header h
            JOIN item_bom_body b ON h.id = b.bom_header_id
            WHERE h.so_number = ?
            ORDER BY b.type, b.description
        ");
    $stmt->execute([$so_number]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Add checklist property for each item (default unchecked)
    // checklist property for each item (default unchecked)
    foreach ($items as &$item) {
        $item['checked'] = false;
    }

    echo json_encode([
        'success' => true,
        'so_number' => $salesOrderDetails,
        'items' => $items
    ]);
    echo json_encode(['success' => true, 'items' => $items]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
/******  72d34204-8ccd-4fe0-8b07-7c701bad5ffe  *******/