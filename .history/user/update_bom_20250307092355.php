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

    // Begin transaction for data integrity
    $pdo->beginTransaction();

    // 1. Process items that have their properties edited (SYMBOL, ORDERING CODE, etc.)
    foreach ($editedItems as $item) {
        // Find all items with the original values that need to be updated
        $stmt = $pdo->prepare("
            SELECT ib.id 
            FROM item_bom_body ib
            JOIN item_bom_header h ON ib.bom_header_id = h.id
            WHERE h.so_number = :so_number
            AND ib.type = :orig_type
            AND ib.ord_code = :orig_ord_code
            AND ib.description = :orig_description
            AND ib.brand = :orig_brand
        ");
        
        $stmt->execute([
            ':so_number' => $so_number,
            ':orig_type' => $item['orig_type'],
            ':orig_ord_code' => $item['orig_ord_code'],
            ':orig_description' => $item['orig_description'],
            ':orig_brand' => $item['orig_brand']
        ]);
        
        $itemIds = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
        
        if (!empty($itemIds)) {
            // Update all items in the group with new values
            $placeholders = implode(',', array_fill(0, count($itemIds), '?'));
            $updateStmt = $pdo->prepare("
                UPDATE item_bom_body 
                SET type = ?, 
                    ord_code = ?, 
                    description = ?,
                    brand = ?
                WHERE id IN ($placeholders)
            ");
            
            $params = [
                $item['type'], 
                $item['ord_code'], 
                $item['description'],
                $item['brand']
            ];
            
            // Add item IDs to params array
            foreach ($itemIds as $id) {
                $params[] = $id;
            }
            
            $updateStmt->execute($params);
            
            // Update unit_of_pcs in the header table
            // First, get all unique bom_header_ids for these items
            $headerStmt = $pdo->prepare("
                SELECT DISTINCT bom_header_id 
                FROM item_bom_body 
                WHERE id IN ($placeholders)
            ");
            
            // Reuse the same placeholders and IDs
            $headerStmt->execute($itemIds);
            $headerIds = $headerStmt->fetchAll(PDO::FETCH_COLUMN, 0);
            
            if (!empty($headerIds)) {
                $headerPlaceholders = implode(',', array_fill(0, count($headerIds), '?'));
                $updateHeaderStmt = $pdo->prepare("
                    UPDATE item_bom_header 
                    SET unit_of_pcs = ? 
                    WHERE id IN ($headerPlaceholders)
                ");
                
                $headerParams = [$item['unit_of_pcs']];
                foreach ($headerIds as $id) {
                    $headerParams[] = $id;
                }
                
                $updateHeaderStmt->execute($headerParams);
            }
        }
    }

    // 2. Process quantity updates - only when the value has changed
    if (!empty($quantityUpdates)) {
        foreach ($quantityUpdates as $update) {
            // Get the item number and panel name from the column
            $itemNoIndex = $update['column_index'] - 9; // Adjust based on your column layout
            
            // Get the header info from the table header
            $itemHeaderQuery = $pdo->prepare("
                SELECT item_number, panel_name
                FROM item_bom_header 
                WHERE so_number = :so_number
                ORDER BY id ASC
                LIMIT :offset, 1
            ");
            
            $itemHeaderQuery->bindValue(':so_number', $so_number, PDO::PARAM_STR);
            $itemHeaderQuery->bindValue(':offset', $itemNoIndex, PDO::PARAM_INT);
            $itemHeaderQuery->execute();
            
            $headerInfo = $itemHeaderQuery->fetch(PDO::FETCH_ASSOC);
            
            if ($headerInfo) {
                $itemNumber = $headerInfo['item_number'];
                $panelName = $headerInfo['panel_name'];
                
                // Find all matching items for this group and this item number/panel
                $itemQuery = $pdo->prepare("
                    SELECT ib.id 
                    FROM item_bom_body ib
                    JOIN item_bom_header h ON ib.bom_header_id = h.id
                    WHERE h.so_number = :so_number
                    AND h.item_number = :item_number
                    AND h.panel_name = :panel_name
                    AND ib.type = :type
                    AND ib.ord_code = :ord_code
                    AND ib.description = :description
                    AND ib.brand = :brand
                ");
                
                $itemQuery->execute([
                    ':so_number' => $so_number,
                    ':item_number' => $itemNumber,
                    ':panel_name' => $panelName,
                    ':type' => $update['orig_type'],
                    ':ord_code' => $update['orig_ord_code'],
                    ':description' => $update['orig_description'],
                    ':brand' => $update['orig_brand']
                ]);
                
                $itemIds = $itemQuery->fetchAll(PDO::FETCH_COLUMN, 0);
                
                if (!empty($itemIds)) {
                    // Update the qty for all these items - only if the value has actually changed
                    if (isset($update['original_value']) && $update['new_value'] !== $update['original_value']) {
                        $placeholders = implode(',', array_fill(0, count($itemIds), '?'));
                        $updateQtyStmt = $pdo->prepare("
                            UPDATE item_bom_body 
                            SET qty = ?
                            WHERE id IN ($placeholders)
                        ");
                        
                        $params = [$update['new_value']];
                        foreach ($itemIds as $id) {
                            $params[] = $id;
                        }
                        
                        $updateQtyStmt->execute($params);
                    }
                }
            }
        }
    }

    // Commit the transaction
    $pdo->commit();

    echo json_encode([
        'success' => true, 
        'message' => 'Items updated successfully'
    ]);
    
} catch (Exception $e) {
    // Roll back transaction on error
    if (isset($pdo)) {
        $pdo->rollBack();
    }
    
    echo json_encode([
        'success' => false, 
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>