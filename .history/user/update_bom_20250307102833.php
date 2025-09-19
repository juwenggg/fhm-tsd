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
        // Get grouped items based on original values
        $stmt = $pdo->prepare("
            SELECT ib.id, h.so_number, h.unit_of_pcs
            FROM item_bom_body ib
            JOIN item_bom_header h ON ib.bom_header_id = h.id
            WHERE ib.type = :orig_type
            AND ib.ord_code = :orig_ord_code
            AND ib.description = :orig_description
            AND ib.brand = :orig_brand
            AND h.unit_of_pcs = :orig_unit_of_pcs
        ");

        $stmt->execute([
            ':orig_type' => $item['orig_type'],
            ':orig_ord_code' => $item['orig_ord_code'],
            ':orig_description' => $item['orig_description'],
            ':orig_brand' => $item['orig_brand'],
            ':orig_unit_of_pcs' => $item['orig_unit_of_pcs']
        ]);

        $groupItems = [];
        while ($row = $stmt->fetch()) {
            $groupItems[] = $row['id'];
            if (!in_array($row['so_number'], $affectedSoNumbers)) {
                $affectedSoNumbers[] = $row['so_number'];
            }
        }

        if (!empty($groupItems)) {
            $placeholders = implode(',', array_fill(0, count($groupItems), '?'));
            $updateStmt = $pdo->prepare("
                UPDATE item_bom_body 
                SET type = ?, ord_code = ?, description = ?, brand = ?
                WHERE id IN ($placeholders)
            ");
            
            $updateStmt->execute(array_merge(
                [$item['type'], $item['ord_code'], $item['description'], $item['brand']],
                $groupItems
            ));

            // Update ordering unit in item_bom_header
            $updateUnitStmt = $pdo->prepare("
                UPDATE item_bom_header 
                SET unit_of_pcs = ? 
                WHERE id IN (
                    SELECT DISTINCT bom_header_id FROM item_bom_body 
                    WHERE id IN ($placeholders)
                )
            ");
            $updateUnitStmt->execute(array_merge([$item['unit_of_pcs']], $groupItems));
        }
    }

    // Update quantities only if changed
    foreach ($quantityUpdates as $qty) {
        $stmt = $pdo->prepare("
            UPDATE item_bom_body 
            SET qty = ? 
            WHERE id = ? AND qty <> ?
        ");
        $stmt->execute([$qty['new_value'], $qty['item_id'], $qty['original_value']]);
    }

    echo json_encode(['success' => true, 'message' => 'Updated successfully']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
