<?php
// update_bom.php
require '../connection/connection.php';
header('Content-Type: application/json');


session_start();
if($_SESSION['department']=="tsd"){
    $userId = $_SESSION['id'];

    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $so_number = $_POST['so_number'] ?? '';
        if (empty($so_number)) throw new Exception('SO number is required');

        $editedItems = json_decode($_POST['edited_items'], true);
        $quantityUpdates = json_decode($_POST['quantity_updates'], true);
        
        $pdo->beginTransaction();
/*************  ✨ Codeium Command 🌟  *************/
        $updatedItems = 0;
        
        // Update prepared_by for all items in the selected SO number if any original values have changed
        $stmt = $pdo->prepare("
            UPDATE item_bom_header h
            SET prepared_by = :user_id
            WHERE so_number = :so_number
            AND EXISTS (
                SELECT 1
                FROM item_bom_body ib
                WHERE ib.bom_header_id = h.id
                AND (
                    ib.type != ib.original_type
                    OR ib.ord_code != ib.original_ord_code
                    OR ib.description != ib.original_description
                    OR ib.brand != ib.original_brand
                )
            )
        ");
        $stmt->execute(['user_id' => $userId, 'so_number' => $so_number]);
/******  b6f35d68-af24-4f58-8b8b-8d8f9aae5ea0  *******/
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
                AND h.so_number = :so_number
            ");

            $stmt->execute([
                ':orig_type' => $item['orig_type'],
                ':orig_ord_code' => $item['orig_ord_code'],
                ':orig_description' => $item['orig_description'],
                ':orig_brand' => $item['orig_brand'],
                ':so_number' => $so_number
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
            if (isset($qty['item_id']) && isset($qty['item_no']) && isset($qty['new_value']) && 
                $qty['new_value'] != $qty['original_value']) {
                
                // First, find the header ID for this item number
                $stmt = $pdo->prepare("
                    SELECT id 
                    FROM item_bom_header 
                    WHERE so_number = ? 
                    AND item_number = ?
                ");
                $stmt->execute([$so_number, $qty['item_no']]);
                $headerRow = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($headerRow) {
                    $header_id = $headerRow['id'];
                    
                    // Get the component details from the item_id
                    $stmtComponent = $pdo->prepare("
                        SELECT type, ord_code, description, brand 
                        FROM item_bom_body 
                        WHERE id = ?
                    ");
                    $stmtComponent->execute([$qty['item_id']]);
                    $component = $stmtComponent->fetch(PDO::FETCH_ASSOC);
                    
                    if ($component) {
                        // Find the body record that matches this header and component
                        $stmtBody = $pdo->prepare("
                            SELECT id 
                            FROM item_bom_body 
                            WHERE bom_header_id = ? 
                            AND type = ? 
                            AND ord_code = ? 
                            AND description = ? 
                            AND brand = ?
                        ");
                        $stmtBody->execute([
                            $header_id, 
                            $component['type'], 
                            $component['ord_code'], 
                            $component['description'], 
                            $component['brand']
                        ]);
                        $bodyRow = $stmtBody->fetch(PDO::FETCH_ASSOC);
                        
                        if ($bodyRow) {
                            // Update the quantity
                            $updateQtyStmt = $pdo->prepare("
                                UPDATE item_bom_body 
                                SET qty = ? 
                                WHERE id = ?
                            ");
                            $updateQtyStmt->execute([$qty['new_value'], $bodyRow['id']]);
                            $updatedQuantities++;
                        } else {
                            // If the record doesn't exist, create it
                            $insertStmt = $pdo->prepare("
                                INSERT INTO item_bom_body 
                                (bom_header_id, qty, type, ord_code, description, brand) 
                                VALUES (?, ?, ?, ?, ?, ?)
                            ");
                            $insertStmt->execute([
                                $header_id, 
                                $qty['new_value'], 
                                $component['type'], 
                                $component['ord_code'], 
                                $component['description'], 
                                $component['brand']
                            ]);
                            $updatedQuantities++;
                        }
                    }
                }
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
}
?>