<?php
// update_bom.php
require '../connection/connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $so_number = isset($_POST['so_number']) ? $_POST['so_number'] : '';
    
    if (empty($so_number) || $so_number === 'Select Sales Order') {
        throw new Exception('Please select a valid Sales Order number.');
    }
    
    $pdo->beginTransaction();
    
    // Process edited items (update type, ordering code, description, brand, etc.)
    if (isset($_POST['edited_items'])) {
        $editedItems = json_decode($_POST['edited_items'], true);
        
        if (!empty($editedItems)) {
            foreach ($editedItems as $item) {
                // Get all records that match the original values
                $stmt = $pdo->prepare("
                    SELECT ib.id 
                    FROM item_bom_body ib
                    JOIN item_bom_header ih ON ib.bom_header_id = ih.id
                    WHERE ih.so_number = :so_number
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
                
                $itemIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                // Update all matching records with new values
                if (!empty($itemIds)) {
                    $placeholders = implode(',', array_fill(0, count($itemIds), '?'));
                    
                    // Update item_bom_body
                    $stmt = $pdo->prepare("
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
                    
                    // Add all IDs to the parameters array
                    foreach ($itemIds as $id) {
                        $params[] = $id;
                    }
                    
                    $stmt->execute($params);
                    
                    // Update unit_of_pcs in the header if it's provided
                    if (!empty($item['unit_of_pcs'])) {
                        // Get unique header IDs for these body items
                        $stmt = $pdo->prepare("
                            SELECT DISTINCT bom_header_id 
                            FROM item_bom_body 
                            WHERE id IN ($placeholders)
                        ");
                        
                        $headerParams = [];
                        foreach ($itemIds as $id) {
                            $headerParams[] = $id;
                        }
                        
                        $stmt->execute($headerParams);
                        $headerIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
                        
                        if (!empty($headerIds)) {
                            $headerPlaceholders = implode(',', array_fill(0, count($headerIds), '?'));
                            
                            $stmt = $pdo->prepare("
                                UPDATE item_bom_header 
                                SET unit_of_pcs = ?
                                WHERE id IN ($headerPlaceholders)
                            ");
                            
                            $headerUpdateParams = [$item['unit_of_pcs']];
                            foreach ($headerIds as $headerId) {
                                $headerUpdateParams[] = $headerId;
                            }
                            
                            $stmt->execute($headerUpdateParams);
                        }
                    }
                }
            }
        }
    }
    
    // Process quantity updates
    if (isset($_POST['quantity_updates'])) {
        $quantityUpdates = json_decode($_POST['quantity_updates'], true);
        
        if (!empty($quantityUpdates)) {
            foreach ($quantityUpdates as $componentKey => $itemQtys) {
                list($type, $ordCode, $description, $brand) = explode('|', $componentKey);
                
                foreach ($itemQtys as $itemNumber => $qty) {
                    // Get all header IDs for this item number
                    $stmt = $pdo->prepare("
                        SELECT id FROM item_bom_header 
                        WHERE so_number = :so_number 
                        AND item_number = :item_number
                    ");
                    
                    $stmt->execute([
                        ':so_number' => $so_number,
                        ':item_number' => $itemNumber
                    ]);
                    
                    $headerIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
                    
                    if (!empty($headerIds)) {
                        foreach ($headerIds as $headerId) {
                            // Check if the record exists with the specified component values
                            $stmt = $pdo->prepare("
                                SELECT id, qty FROM item_bom_body 
                                WHERE bom_header_id = :header_id
                                AND type = :type
                                AND ord_code = :ord_code
                                AND description = :description
                                AND brand = :brand
                            ");
                            
                            $stmt->execute([
                                ':header_id' => $headerId,
                                ':type' => $type,
                                ':ord_code' => $ordCode,
                                ':description' => $description,
                                ':brand' => $brand
                            ]);
                            
                            $existingItem = $stmt->fetch(PDO::FETCH_ASSOC);
                            
                            if ($existingItem) {
                                // Only update if quantity has changed
                                if ((string)$existingItem['qty'] !== (string)$qty) {
                                    $stmt = $pdo->prepare("
                                        UPDATE item_bom_body 
                                        SET qty = :qty
                                        WHERE id = :id
                                    ");
                                    
                                    $stmt->execute([
                                        ':qty' => $qty,
                                        ':id' => $existingItem['id']
                                    ]);
                                }
                            } else {
                                // Insert new record if it doesn't exist
                                $stmt = $pdo->prepare("
                                    INSERT INTO item_bom_body 
                                    (bom_header_id, qty, type, model, brand, description, ord_code)
                                    VALUES
                                    (:header_id, :qty, :type, '', :brand, :description, :ord_code)
                                ");
                                
                                $stmt->execute([
                                    ':header_id' => $headerId,
                                    ':qty' => $qty,
                                    ':type' => $type,
                                    ':brand' => $brand,
                                    ':description' => $description,
                                    ':ord_code' => $ordCode
                                ]);
                            }
                        }
                    }
                }
            }
        }
    }
    
    $pdo->commit();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Items updated successfully.'
    ]);
    
} catch (Exception $e) {
    if (isset($pdo)) {
        $pdo->rollBack();
    }
    echo json_encode([
        'success' => false, 
        'message' => $e->getMessage()
    ]);
}
?>