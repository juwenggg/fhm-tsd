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
    
    $pdo->beginTransaction();
    $updatedItems = 0;
    $updatedQuantities = 0;

    // Process edited items (SYMBOL, ORDERING CODE, DESCRIPTION, BRAND, ORDERING UNIT)
    foreach ($editedItems as $item) {
        // Find all items with the same original values for grouping
        $stmt = $pdo->prepare("
            SELECT ib.id, ib.bom_header_id
            FROM item_bom_body ib
            JOIN item_bom_header h ON ib.bom_header_id = h.id
            WHERE ib.type = :orig_type
            AND ib.ord_code = :orig_ord_code
            AND ib.description = :orig_description
            AND ib.brand = :orig_brand
        ");

        $stmt->execute([
            ':orig_type' => $item['orig_type'],
            ':orig_ord_code' => $item['orig_ord_code'],
            ':orig_description' => $item['orig_description'],
            ':orig_brand' => $item['orig_brand']
        ]);

        $groupedItemIds = [];
        $headerIds = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $groupedItemIds[] = $row['id'];
            $headerIds[] = $row['bom_header_id'];
        }

        // Update all items in item_bom_body with the same characteristics
        if (!empty($groupedItemIds)) {
            $placeholders = implode(',', array_fill(0, count($groupedItemIds), '?'));
            $updateBodyStmt = $pdo->prepare("
                UPDATE item_bom_body 
                SET type = ?, ord_code = ?, description = ?, brand = ?
                WHERE id IN ($placeholders)
            ");
            
            $params = array_merge(
                [$item['type'], $item['ord_code'], $item['description'], $item['brand']],
                $groupedItemIds
            );
            
            $updateBodyStmt->execute($params);
            $updatedItems += count($groupedItemIds);
        }

        // Update unit_of_pcs in item_bom_header for all affected headers
        if (!empty($headerIds)) {
            $headerPlaceholders = implode(',', array_fill(0, count($headerIds), '?'));
            $updateHeaderStmt = $pdo->prepare("
                UPDATE item_bom_header 
                SET unit_of_pcs = ? 
                WHERE id IN ($headerPlaceholders)
            ");
            
            $headerParams = array_merge([$item['unit_of_pcs']], $headerIds);
            $updateHeaderStmt->execute($headerParams);
        }
    }

    // Process quantity updates
    foreach ($quantityUpdates as $qty) {
        $stmt = $pdo->prepare("
            SELECT ib.id 
            FROM item_bom_body ib
            JOIN item_bom_header ih ON ib.bom_header_id = ih.id
            WHERE ib.type = :orig_type
            AND ib.ord_code = :orig_ord_code
            AND ib.description = :orig_description
            AND ib.brand = :orig_brand
            AND ih.item_number = :item_no
            AND ih.panel_name = :panel
        ");
        
        $stmt->execute([
            ':orig_type' => $qty['orig_type'],
            ':orig_ord_code' => $qty['orig_ord_code'],
            ':orig_description' => $qty['orig_description'],
            ':orig_brand' => $qty['orig_brand'],
            ':item_no' => $qty['item_no'],
            ':panel' => $qty['panel']
        ]);
        
        $bodyIds = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
        
        if (!empty($bodyIds)) {
            $placeholders = implode(',', array_fill(0, count($bodyIds), '?'));
            $updateStmt = $pdo->prepare("
                UPDATE item_bom_body 
                SET qty = ? 
                WHERE id IN ($placeholders)
            ");
            $params = array_merge([$qty['new_value']], $bodyIds);
            $updateStmt->execute($params);
            $updatedQuantities += count($bodyIds);
        }
    }

    $pdo->commit();
    
    echo json_encode([
        'success' => true, 
        'message' => "Updated successfully! ($updatedItems items and $updatedQuantities quantities modified)"
    ]);
    
} catch (Exception $e) {
    if ($pdo && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode([
        'success' => false, 
        'message' => $e->getMessage()
    ]);
}
?>
