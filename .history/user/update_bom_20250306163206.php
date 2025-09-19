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

                    // Update item_bom_body and item_bom_header
                    
                    $stmt = $pdo->prepare("
                        UPDATE item_bom_body AS ib
                        JOIN item_bom_header AS ih ON ib.bom_header_id = ih.id
                        SET ib.type = ?, 
                            ib.ord_code = ?, 
                            ib.description = ?, 
                            ib.brand = ?, 
                            ih.unit_of_pcs = ?
                        WHERE ib.id IN ($placeholders)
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
                        $item['brand'],
                        $item['unit_of_pcs'],
                        $item['brand']
                    ];

                    
                    // Add all IDs to the parameters array
                    foreach ($itemIds as $id) {
                        $params[] = $id;
                    }

                    
                    $stmt->execute($params);
                }
            }
        }
    }
    
    // Process quantity updates
    // Process edited items
    $affectedSoNumbers = array();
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

                    // Update item_bom_body and item_bom_header
                    
                    $stmt = $pdo->prepare("
                        UPDATE item_bom_body AS ib
                        JOIN item_bom_header AS ih ON ib.bom_header_id = ih.id
                        SET ib.type = ?, 
                            ib.ord_code = ?, 
                            ib.description = ?, 
                            ib.brand = ?, 
                            ih.unit_of_pcs = ?
                        WHERE ib.id IN ($placeholders)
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
                        $item['brand'],
                        $item['unit_of_pcs'],
                        $item['brand']
                    ];

                    
                    // Add all IDs to the parameters array
                    foreach ($itemIds as $id) {
                        $params[] = $id;
                    }

                    
                    $stmt->execute($params);
                    
                    // Track the affected SO number
                    $stmt = $pdo->prepare("
                        SELECT so_number 
                        FROM item_bom_header 
                        WHERE id = :header_id
                    ");
                    
                    $stmt->execute([':header_id' => $item['header_id']]);
                    
                    $affectedSoNumbers[] = $stmt->fetchColumn();
                }
            }
        }
    }
    
/*************  ✨ Codeium Command 🌟  *************/
    // Process quantity updates
    if (isset($_POST['quantity_updates'])) {
        $quantityUpdates = json_decode($_POST['quantity_updates'], true);
        
        if (!empty($quantityUpdates)) {
            $uniqueSoNumbers = array();
            $affectedSoNumbers = array();
            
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
                            // Update existing records
                            // Check if any record exists with the original values
                            $stmt = $pdo->prepare("
                                UPDATE item_bom_body 
                                SET qty = :qty
                                SELECT COUNT(*) FROM item_bom_body 
                                WHERE bom_header_id = :header_id
                                AND type = :orig_type
                                AND ord_code = :orig_ord_code
                                AND description = :orig_description
                                AND brand = :orig_brand
                            ");
                            
                            // Use the original values to find existing records
                            $stmt->execute([
                                ':qty' => $qty,
                                ':header_id' => $headerId,
                                ':orig_type' => $type,
                                ':orig_ord_code' => $ordCode,
                                ':orig_description' => $description,
                                ':orig_brand' => $brand
                            ]);
                            
                            $exists = $stmt->fetchColumn() > 0;
                            
                            if ($exists) {
                                // Update existing records
                                $stmt = $pdo->prepare("
                                    UPDATE item_bom_body 
                                    SET qty = :qty, 
                                        type = :type,
                                        ord_code = :ord_code,
                                        description = :description,
                                        brand = :brand
                                    WHERE bom_header_id = :header_id
                                    AND type = :orig_type
                                    AND ord_code = :orig_ord_code
                                    AND description = :orig_description
                                    AND brand = :orig_brand
                                ");
                                
                                $stmt->execute([
                                    ':qty' => $qty,
                                    ':type' => $type,
                                    ':ord_code' => $ordCode,
                                    ':description' => $description,
                                    ':brand' => $brand,
                                    ':header_id' => $headerId,
                                    ':orig_type' => $type,
                                    ':orig_ord_code' => $ordCode,
                                    ':orig_description' => $description,
                                    ':orig_brand' => $brand
                                ]);
                            } else {
                                // Only insert if there's truly no matching record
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
                            
                            // Track the unique SO number
                            $stmt = $pdo->prepare("
                                SELECT so_number 
                                FROM item_bom_header 
                                WHERE id = :header_id
                            ");
                            
                            $stmt->execute([':header_id' => $headerId]);
                            
                            $uniqueSoNumbers[] = $stmt->fetchColumn();
                        }
                    }
                }
            }
        }
    }
/******  0fc170c1-3005-4eaa-939e-15b3684d9c92  *******/
    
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