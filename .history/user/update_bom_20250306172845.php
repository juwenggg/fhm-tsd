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

    // Update main items
    foreach ($editedItems as $item) {
        $stmt = $pdo->prepare("
            SELECT ib.id, h.so_number 
            FROM item_bom_body ib
            JOIN item_bom_header h ON ib.bom_header_id = h.id
            WHERE ib.type = :orig_type 
            AND ib.unit_of_pcs = :orig_unit_of_pcs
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
            $pdo->prepare("
                UPDATE item_bom_body 
                SET type = ?, ord_code = ?, description = ?,
                    brand = ?, unit_of_pcs = ?
                WHERE id IN (" . implode(',', array_fill(0, count($groupItems), '?')) . "
            ")->execute(array_merge(
                [$item['type'], $item['ord_code'], $item['description'],
                 $item['brand'], $item['unit_of_pcs']],
                $groupItems
            ));
        }
    }

    // Update quantities
    foreach ($quantityUpdates as $update) {
        $column = 'week' . (int)str_replace('Week ', '', $update['boc_item_no']);
        $stmt = $pdo->prepare("
            UPDATE item_bom_body 
            SET $column = ?
            WHERE id = ?
            AND bom_header_id IN (
                SELECT id FROM item_bom_header 
                WHERE so_number = ?
            )
        ");
        $stmt->execute([$update['new_value'], $update['item_id'], $so_number]);
    }

    echo json_encode(['success' => true, 'message' => 'Updated successfully']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>