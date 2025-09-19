<?php
// update_bom.php
require '../connection/connection.php';
header('Content-Type: application/json');

session_start();
if ($_SESSION['department'] == "tsd") {
    $userId = $_SESSION['id'];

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
        
        // Track affected item numbers for addendum creation
        $affectedItemNumbers = [];

        // Get the current suffix letters for this SO number
        $stmt = $pdo->prepare("
            SELECT MAX(addendum_file_name) as last_file
            FROM bom_add_deduc
            WHERE addendum_file_name LIKE CONCAT('%_', ?, '_%')
        ");
        $stmt->execute([$so_number]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Determine the next suffix
        if ($result && $result['last_file']) {
            // Extract the suffix from the last file name
            $lastFile = $result['last_file'];
            // Pattern to extract suffix - looks for the last underscore and gets what follows
            if (preg_match('/_([A-Z]\d*|\d+)\.xlsx$/', $lastFile, $matches)) {
                $lastSuffix = $matches[1];
                
                // Determine the next suffix
                if ($lastSuffix === 'R') {
                    $nextSuffix = 'R1';
                } elseif (preg_match('/^R(\d+)$/', $lastSuffix, $numMatches)) {
                    $num = (int)$numMatches[1];
                    $nextSuffix = 'R' . ($num + 1);
                } else {
                    // Handle A-Q suffixes
                    $nextChar = chr(ord($lastSuffix) + 1);
                    $nextSuffix = $nextChar;
                }
            } else {
                $nextSuffix = 'A'; // Default if pattern doesn't match
            }
        } else {
            $nextSuffix = 'A'; // First file for this SO
        }

        // Process edited items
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
        
            // Deduplicate header IDs to avoid redundant updates
            $headerIds = array_unique($headerIds);
        
            // Check if unit_of_pcs has changed and update headers
            if ($item['unit_of_pcs'] !== $item['orig_unit_of_pcs']) {
                if (!empty($headerIds)) {
                    $updateHeaderStmt = $pdo->prepare("
                        UPDATE item_bom_header 
                        SET unit_of_pcs = ? 
                        WHERE id = ?
                    ");
                    foreach ($headerIds as $headerId) {
                        $updateHeaderStmt->execute([$item['unit_of_pcs'], $headerId]);
                    }
                }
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
        }

        // Process quantity updates
        foreach ($quantityUpdates as $qty) {
            if (isset($qty['item_id']) && isset($qty['item_no']) && isset($qty['new_value']) && 
                $qty['new_value'] != $qty['original_value']) {
                
                // Track affected item numbers for display
                if (!in_array($qty['item_no'], $affectedItemNumbers)) {
                    $affectedItemNumbers[] = $qty['item_no'];
                }

                // First, find the header ID and unit_of_pcs for this item number
                $stmt = $pdo->prepare("
                    SELECT h.id, h.bom_file_name, h.unit_of_pcs
                    FROM item_bom_header h
                    WHERE h.so_number = ? 
                    AND h.item_number = ?
                ");
                $stmt->execute([$so_number, $qty['item_no']]);
                $headerRow = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($headerRow) {
                    $header_id = $headerRow['id'];
                    $bom_file_name = $headerRow['bom_file_name'];
                    $unit_of_pcs = floatval($headerRow['unit_of_pcs'] ?: 1); // Default to 1 if not set

                    // Get the component details from the item_id
                    $stmtComponent = $pdo->prepare("
                        SELECT type, ord_code, description, brand, qty
                        FROM item_bom_body 
                        WHERE id = ?
                    ");
                    $stmtComponent->execute([$qty['item_id']]);
                    $component = $stmtComponent->fetch(PDO::FETCH_ASSOC);

                    if ($component) {
                        // Find the body record that matches this header and component
                        $stmtBody = $pdo->prepare("
                            SELECT id, qty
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
                            $body_id = $bodyRow['id'];
                            $original_qty = floatval($bodyRow['qty']);
                            $new_qty = floatval($qty['new_value']);
                            $difference = $new_qty - $original_qty;
                            
                            // Calculate the multiplied values
                            $multiplied_orig_qty = $original_qty * $unit_of_pcs;
                            $multiplied_new_qty = $new_qty * $unit_of_pcs;
                            $multiplied_difference = $difference * $unit_of_pcs;
                            
                            // Determine if it's additive or deductive
                            $isAdditive = $difference > 0 ? 1 : 0;
                            $isDeductive = $difference < 0 ? 1 : 0;
                            
                            // Generate addendum file name
                            $baseName = pathinfo($bom_file_name, PATHINFO_FILENAME);
                            $addendumFileName = "{$baseName}_{$so_number}_{$nextSuffix}.xlsx";
                            
                            // Insert into bom_add_deduc
                            $trackStmt = $pdo->prepare("
                                INSERT INTO bom_add_deduc (
                                    bom_header_id,
                                    bom_body_id,
                                    bom_orig_qty,
                                    bom_new_qty,
                                    bom_dif_qty,
                                    additive,
                                    deductive,
                                    user_id,
                                    addendum_file_name,
                                    created_at
                                ) VALUES (
                                    :header_id,
                                    :body_id,
                                    :orig_qty,
                                    :new_qty,
                                    :dif_qty,
                                    :additive,
                                    :deductive,
                                    :user_id,
                                    :addendum_file_name,
                                    NOW()
                                )
                            ");
                            
                            $trackStmt->execute([
                                ':header_id' => $header_id,
                                ':body_id' => $body_id,
                                ':orig_qty' => $multiplied_orig_qty, // Use multiplied value
                                ':new_qty' => $multiplied_new_qty,   // Use multiplied value
                                ':dif_qty' => $multiplied_difference, // Use multiplied value
                                ':additive' => $isAdditive,
                                ':deductive' => $isDeductive,
                                ':user_id' => $userId,
                                ':addendum_file_name' => $addendumFileName
                            ]);

                            // Update the quantity in item_bom_body
                            $updateQtyStmt = $pdo->prepare("
                                UPDATE item_bom_body 
                                SET qty = ? 
                                WHERE id = ?
                            ");
                            $updateQtyStmt->execute([$new_qty, $body_id]);
                            $updatedQuantities++;
                        } else {
                            // If the record doesn't exist, create it
                            $insertStmt = $pdo->prepare("
                                INSERT INTO item_bom_body 
                                (bom_header_id, qty, type, ord_code, description, brand, prepared_by) 
                                VALUES (?, ?, ?, ?, ?, ?, ?)
                            ");
                            $insertStmt->execute([
                                $header_id, 
                                $qty['new_value'], 
                                $component['type'], 
                                $component['ord_code'], 
                                $component['description'], 
                                $component['brand'],
                                $userId
                            ]);
                            
                            // Get the newly inserted ID
                            $new_body_id = $pdo->lastInsertId();
                            
                            // Generate addendum file name
                            $baseName = pathinfo($bom_file_name, PATHINFO_FILENAME);
                            $addendumFileName = "{$baseName}_{$so_number}_{$nextSuffix}.xlsx";
                            
                            // Calculate the multiplied value for new item
                            $new_qty_value = floatval($qty['new_value']);
                            $multiplied_new_qty = $new_qty_value * $unit_of_pcs;
                            
                            // Insert into bom_add_deduc for the new record
                            $trackStmt = $pdo->prepare("
                                INSERT INTO bom_add_deduc (
                                    bom_header_id,
                                    bom_body_id,
                                    bom_orig_qty,
                                    bom_new_qty,
                                    bom_dif_qty,
                                    additive,
                                    deductive,
                                    user_id,
                                    addendum_file_name,
                                    created_at
                                ) VALUES (
                                    :header_id,
                                    :body_id,
                                    :orig_qty,
                                    :new_qty,
                                    :dif_qty,
                                    :additive,
                                    :deductive,
                                    :user_id,
                                    :addendum_file_name,
                                    NOW()
                                )
                            ");
                            
                            $trackStmt->execute([
                                ':header_id' => $header_id,
                                ':body_id' => $new_body_id,
                                ':orig_qty' => 0, // Original quantity is 0 for new records
                                ':new_qty' => $multiplied_new_qty, // Use multiplied value
                                ':dif_qty' => $multiplied_new_qty, // Difference is the same as new quantity
                                ':additive' => 1, // New records are always additive
                                ':deductive' => 0,
                                ':user_id' => $userId,
                                ':addendum_file_name' => $addendumFileName
                            ]);
                            
                            $updatedQuantities++;
                        }
                    }
                }
            }
        }

        // Update prepared_by for all items in the given SO number
        $updatePreparedByStmt = $pdo->prepare("
            UPDATE item_bom_header 
            SET prepared_by = ? 
            WHERE so_number = ?
        ");
        $updatePreparedByStmt->execute([$userId, $so_number]);

        $pdo->commit();

        echo json_encode([
            'success' => true, 
            'message' => "Updated successfully! ($updatedItems items and $updatedQuantities quantities modified)",
            'affected_items' => $affectedItemNumbers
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