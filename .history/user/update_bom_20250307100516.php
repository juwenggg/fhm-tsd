<?php
require '../connection/connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    if (empty($so_number)) throw new Exception('SO number is required');

    $editedItems = json_decode($_POST['edited_items'], true);
    $quantityUpdates = json_decode($_POST['quantity_updates'], true);

    $affectedSoNumbers = [];

    // **UPDATE GROUPED ITEMS**
    foreach ($editedItems as $item) {
        // Find all items that belong to the same group
        $stmt = $pdo->prepare("
            SELECT ib.id, h.so_number, h.unit_of_pcs
            FROM item_bom_body ib
            JOIN item_bom_header h ON ib.bom_header_id = h.id
            WHERE ib.type = :orig_type 
            AND h.unit_of_pcs = :orig_unit_of_pcs
            AND ib.ord_code = :orig_ord_code
            AND ib.description = :orig_description
            AND ib.brand = :orig_brand
        ");
        
        $stmt->execute([
            ':orig_type' => $item['orig_type'],
            ':orig_unit_of_pcs' => $item['orig_unit_of_pcs'],
            ':orig_ord_code' => $item['orig_ord_code'],
            ':orig_description' => $item['orig_description'],
            ':orig_brand' => $item['orig_brand']
        ]);

        $groupItems = [];
        while ($row = $stmt->fetch()) {
            $groupItems[] = $row['id'];
            if (!in_array($row['so_number'], $affectedSoNumbers)) {
                $affectedSoNumbers[] = $row['so_number'];
            }
        }

        if (!empty($groupItems)) {
            // **UPDATE all grouped items**
            $updateStmt = $pdo->prepare("
                UPDATE item_bom_body 
                SET type = ?, ord_code = ?, description = ?, brand = ?, unit_of_pcs = ?
                WHERE id IN (" . implode(',', array_fill(0, count($groupItems), '?')) . ")
            ");
            
            $updateParams = [
                $item['type'], $item['ord_code'], $item['description'], 
                $item['brand'], $item['unit_of_pcs']
            ];
            
            $updateStmt->execute(array_merge($updateParams, $groupItems));
        }
    }

    // **UPDATE QTY VALUES**
    foreach ($quantityUpdates as $update) {
        $stmt = $pdo->prepare("
            UPDATE item_bom_body 
            SET qty = ? 
            WHERE id = ? AND qty != ?
        ");
        $stmt->execute([$update['new_value'], $update['item_id'], $update['original_value']]);
    }

    echo json_encode(['success' => true, 'message' => 'Updated successfully']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
