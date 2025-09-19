<?php
require '../connection/connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    if (empty($so_number)) throw new Exception('SO number is required');

    $editedItems = json_decode($_POST['edited_items'] ?? '[]', true);
    $quantityUpdates = json_decode($_POST['quantity_updates'] ?? '[]', true);

    $affectedSoNumbers = [];

    // Process edited items (SYMBOL, ORDERING CODE, etc.)
    foreach ($editedItems as $item) {
        // Update header's unit_of_pcs
        $stmt = $pdo->prepare("
            SELECT DISTINCT h.id 
            FROM item_bom_header h
            JOIN item_bom_body b ON h.id = b.bom_header_id
            WHERE b.type = :orig_type 
            AND h.unit_of_pcs = :orig_unit_of_pcs
            AND b.ord_code = :orig_ord_code
            AND b.description = :orig_description
            AND b.brand = :orig_brand
        ");
        $stmt->execute([
            ':orig_type' => $item['orig_type'],
            ':orig_unit_of_pcs' => $item['orig_unit_of_pcs'],
            ':orig_ord_code' => $item['orig_ord_code'],
            ':orig_description' => $item['orig_description'],
            ':orig_brand' => $item['orig_brand']
        ]);
        $headerIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if (!empty($headerIds)) {
            $stmt = $pdo->prepare("
                UPDATE item_bom_header
                SET unit_of_pcs = ?
                WHERE id IN (" . implode(',', array_fill(0, count($headerIds), '?')) . ")
            ");
            $params = array_merge([$item['unit_of_pcs']], $headerIds);
            $stmt->execute($params);
        }

        // Update body items (type, ord_code, description, brand)
        $stmt = $pdo->prepare("
            SELECT b.id
            FROM item_bom_body b
            JOIN item_bom_header h ON b.bom_header_id = h.id
            WHERE b.type = :orig_type 
            AND h.unit_of_pcs = :orig_unit_of_pcs
            AND b.ord_code = :orig_ord_code
            AND b.description = :orig_description
            AND b.brand = :orig_brand
        ");
        $stmt->execute([
            ':orig_type' => $item['orig_type'],
            ':orig_unit_of_pcs' => $item['orig_unit_of_pcs'],
            ':orig_ord_code' => $item['orig_ord_code'],
            ':orig_description' => $item['orig_description'],
            ':orig_brand' => $item['orig_brand']
        ]);
        $groupItems = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if (!empty($groupItems)) {
            $stmt = $pdo->prepare("
                UPDATE item_bom_body 
                SET type = ?, ord_code = ?, description = ?, brand = ?
                WHERE id IN (" . implode(',', array_fill(0, count($groupItems), '?')) . ")
            ");
            $params = array_merge(
                [$item['type'], $item['ord_code'], $item['description'], $item['brand']],
                $groupItems
            );
            $stmt->execute($params);
        }

        // Track affected SO numbers
        $affectedSoNumbers = array_unique(array_merge($affectedSoNumbers, $headerIds));
    }

    // Process quantity updates
    foreach ($quantityUpdates as $update) {
        $stmt = $pdo->prepare("
            UPDATE item_bom_body b
            JOIN item_bom_header h ON b.bom_header_id = h.id
            SET b.bom_qty = :new_value
            WHERE b.type = :orig_type
            AND b.ord_code = :orig_ord_code
            AND b.description = :orig_description
            AND b.brand = :orig_brand
            AND h.unit_of_pcs = :orig_unit_of_pcs
            AND b.item_number = :boc_item_no
        ");
        $stmt->execute([
            ':new_value' => $update['new_value'],
            ':orig_type' => $update['orig_type'],
            ':orig_ord_code' => $update['orig_ord_code'],
            ':orig_description' => $update['orig_description'],
            ':orig_brand' => $update['orig_brand'],
            ':orig_unit_of_pcs' => $update['orig_unit_of_pcs'],
            ':boc_item_no' => $update['boc_item_no']
        ]);

        // Track affected SO numbers
        $stmt = $pdo->prepare("
            SELECT DISTINCT h.so_number 
            FROM item_bom_header h
            JOIN item_bom_body b ON h.id = b.bom_header_id
            WHERE b.type = :orig_type
            AND b.ord_code = :orig_ord_code
            AND b.description = :orig_description
            AND b.brand = :orig_brand
            AND h.unit_of_pcs = :orig_unit_of_pcs
            AND b.item_number = :boc_item_no
        ");
        $stmt->execute([
            ':orig_type' => $update['orig_type'],
            ':orig_ord_code' => $update['orig_ord_code'],
            ':orig_description' => $update['orig_description'],
            ':orig_brand' => $update['orig_brand'],
            ':orig_unit_of_pcs' => $update['orig_unit_of_pcs'],
            ':boc_item_no' => $update['boc_item_no']
        ]);
        $soNumbers = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $affectedSoNumbers = array_unique(array_merge($affectedSoNumbers, $soNumbers));
    }

    echo json_encode(['success' => true, 'message' => 'Updated successfully']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>