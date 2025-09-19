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
        
/*************  ✨ Codeium Command 🌟  *************/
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
                    AND ib.model = :orig_model
                    AND ib.description = :orig_description
                    AND ib.brand = :orig_brand
                    AND ib.description = :orig_description
                ");
                
                $stmt->execute([
                    ':so_number' => $so_number,
                    ':orig_type' => $item['orig_type'],
                    ':orig_ord_code' => $item['orig_ord_code'],
                    ':orig_model' => $item['orig_model'],
                    ':orig_brand' => $item['orig_brand'],
                    ':orig_description' => $item['orig_description']
                    ':orig_description' => $item['orig_description'],
                    ':orig_brand' => $item['orig_brand']
                ]);
                
                $itemIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                // Update all matching records with new values
                if (!empty($itemIds)) {
                    $placeholders = implode(',', array_fill(0, count($itemIds), '?'));
                    
                    // Update type, ord_code, model, brand, description in item_bom_body
                    // Update unit_of_pcs in item_bom_header
                    $stmt = $pdo->prepare("
                        UPDATE item_bom_header AS ih
                        JOIN item_bom_body AS ib ON ih.id = ib.bom_header_id
                        SET ih.unit_of_pcs = ?
                        WHERE ib.id IN ($placeholders)
                    ");
                    $stmt->execute([$item['unit_of_pcs']]);

                    // Update type, ord_code, description, brand in item_bom_body
                    $stmt = $pdo->prepare("
                        UPDATE item_bom_body 
                        SET type = ?, 
                            ord_code = ?, 
                            model = ?, 
                            brand = ?, 
                            description = ?
                            description = ?, 
                            brand = ?
                        WHERE id IN ($placeholders)
                    ");
                    $stmt->execute([
                        $item['type'],
                        $item['ord_code'],
                        $item['model'],
                        $item['brand'],
                        $item['description']
                        $item['description'],
                        $item['brand']
                    ]);

                    
                    // Add all IDs to the parameters array
                    foreach ($itemIds as $id) {
                        $params[] = $id;
                    }

                    
                    $stmt->execute($params);
                }
            }
        }
/******  53df14f9-87d9-4915-adc4-af6e5fb6ebdc  *******/
    }
    
    // Process quantity updates
    if (isset($_POST['quantity_updates'])) {
        $quantityUpdates = json_decode($_POST['quantity_updates'], true);
        
        if (!empty($quantityUpdates)) {
            foreach ($quantityUpdates as $componentKey => $itemQtys) {
                list($type, $ordCode, $description, $brand) = explode('|', $componentKey);
                
                // Inside the loop processing $quantityUpdates
                foreach ($itemQtys as $itemNumber => $enteredQty) {
                    // Fetch the header's bom_qty for this itemNumber
                    $stmt = $pdo->prepare("
                        SELECT id, bom_qty 
                        FROM item_bom_header 
                        WHERE so_number = :so_number 
                        AND item_number = :item_number
                    ");
                    $stmt->execute([
                        ':so_number' => $so_number,
                        ':item_number' => $itemNumber
                    ]);
                    $headers = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($headers as $header) {
                        $bomQty = $header['bom_qty'];
                        $headerId = $header['id'];
                        $newBodyQty = $bomQty != 0 ? $enteredQty / $bomQty : 0;

                        // Check if the component exists
                        $stmt = $pdo->prepare("
                            SELECT COUNT(*) 
                            FROM item_bom_body 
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
                        $exists = $stmt->fetchColumn();

                        if ($exists) {
                            // Update existing record
                            $stmt = $pdo->prepare("
                                UPDATE item_bom_body 
                                SET qty = :qty 
                                WHERE bom_header_id = :header_id
                                AND type = :type
                                AND ord_code = :ord_code
                                AND description = :description
                                AND brand = :brand
                            ");
                            $stmt->execute([
                                ':qty' => $newBodyQty,
                                ':header_id' => $headerId,
                                ':type' => $type,
                                ':ord_code' => $ordCode,
                                ':description' => $description,
                                ':brand' => $brand
                            ]);
                        } else {
                            // Insert new record
                            $stmt = $pdo->prepare("
                                INSERT INTO item_bom_body 
                                (bom_header_id, qty, type, ord_code, description, brand)
                                VALUES 
                                (:header_id, :qty, :type, :ord_code, :description, :brand)
                            ");
                            $stmt->execute([
                                ':header_id' => $headerId,
                                ':qty' => $newBodyQty,
                                ':type' => $type,
                                ':ord_code' => $ordCode,
                                ':description' => $description,
                                ':brand' => $brand
                            ]);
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