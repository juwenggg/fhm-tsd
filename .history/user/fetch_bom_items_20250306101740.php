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
    $stmt = $pdo->prepare("SELECT `type`, `ord_code`, `description`, `brand`, `unit_of_pcs`, COUNT(*) AS item_count 
                           FROM bom_items 
                           WHERE so_number = ? 
                           GROUP BY `type`, `ord_code`, `description`, `brand`, `unit_of_pcs`");
    $stmt->execute([$so_number]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Optional: add a checklist property for each item (default unchecked)
    foreach ($items as &$item) {
        $item['checked'] = false;
    }

    echo json_encode(['success' => true, 'items' => $items]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
