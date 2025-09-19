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
    if (isset($_POST['quantity_updates'])) {
        $quantityUpdates = json_decode($_POST['quantity_updates'], true);
        
        if (!empty($quantityUpdates)) {
            foreach ($quantityUpdates as $componentKey => $itemQtys) {
                list($type, $ordCode, $description, $brand) = explode('|', $componentKey);
                
                foreach ($itemQtys as $itemNumber => $qty) {
                    // Get all matching records
                    $stmt = $pdo->prepare("
                        SELECT ib.id
                        FROM item_bom_body ib
                        JOIN item_bom_header h ON ib.bom_header_id = h.id
                        WHERE h.so_number = :so_number
                        AND ib.type = :type
                        AND ib.ord_code = :ord_code
                        AND ib.description = :description
                        AND ib.brand = :brand
                        AND h.item_number = :item_number
                    ");
                    
                    $stmt->execute([
                        ':so_number' => $so_number,
                        ':type' => $type,
                        ':ord_code' => $ordCode,
                        ':description' => $description,
                        ':brand' => $brand,
                        ':item_number' => $itemNumber
                    ]);
                    
                    $itemIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
                    
                    if (!empty($itemIds)) {
                        // Update existing records
                        $stmt = $pdo->prepare("
                            UPDATE item_bom_body 
                            SET qty = :qty
                            WHERE id IN ($placeholders)
                        ");
                        
                        $params = [
                            ':qty' => $qty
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