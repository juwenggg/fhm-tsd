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
        
        // Track affected header IDs to update prepared_by field later
        $affectedHeaderIds = [];

        // Process edited items
        foreach ($editedItems as $item) {
            // Find all items with the same original values for grouping
            $stmt = $pdo->prepare("
                SELECT ib.id, ib.bom_header_id, h.bom_file_name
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

            $groupedItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $groupedItemIds = [];

            foreach ($groupedItems as $groupItem) {
                $groupedItemIds[] = $groupItem['id'];
                if (!in_array($groupItem['bom_header_id'], $affectedHeaderIds)) {
                    $affectedHeaderIds[] = $groupItem['bom_header_id'];
                }
                
                // Track the change in bom_add_deduc table
                $trackStmt = $pdo->prepare("
                    INSERT INTO bom_add_deduc (
                        bom_header_id,
                        bom_body_id,
                        addendum_file_name,
                        user_id,
                        created_at
                    ) VALUES (
                        :header_id,
                        :body_id,
                        :addendum_file_name,
                        :user_id,
                        NOW()
                    )
                ");

                $trackStmt->execute([
                    ':header_id' => $groupItem['bom_header_id'],
                    ':body_id' => $groupItem['id'],
                    ':addendum_file_name' => $groupItem['bom_file_name'],
                    ':user_id' => $userId
                ]);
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

                // First, find the header ID for this item number
                $stmt = $pdo->prepare("
                    SELECT id, bom_file_name 
                    FROM item_bom_header 
                    WHERE so_number = ? 
                    AND item_number = ?
                ");
                $stmt->execute([$so_number, $qty['item_no']]);
                $headerRow = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($headerRow) {
                    $header_id = $headerRow['id'];
                    $bom_file_name = $headerRow['bom_file_name'];
                    
                    if (!in_array($header_id, $affectedHeaderIds)) {
                        $affectedHeaderIds[] = $header_id;
                    }

                    // Get the component details from the item_id
                    $stmtComponent = $pdo->prepare("
                        SELECT id, type, ord_code, description, brand, qty as original_qty
                        FROM item_bom_body 
                        WHERE id = ?
                    ");
                    $stmtComponent->execute([$qty['item_id']]);
                    $component = $stmtComponent->fetch(PDO::FETCH_ASSOC);

                    if ($component) {
                        $body_id = $component['id'];
                        $original_qty = $component['original_qty'];
                        $new_qty = $qty['new_value'];
                        $diff_qty = $new_qty - $original_qty;
                        $is_additive = $diff_qty > 0 ? 1 : 0;
                        $is_deductive = $diff_qty < 0 ? 1 : 0;
                        
                        // Insert into bom_add_deduc to track the quantity change
                        $trackStmt = $pdo->prepare("
                            INSERT INTO bom_add_deduc (
                                bom_header_id,
                                bom_body_id,
                                bom_orig_qty,
                                bom_new_qty,
                                bom_dif_qty,
                                additive,
                                deductive,
                                addendum_file_name,
                                user_id,
                                created_at
                            ) VALUES (
                                :header_id,
                                :body_id,
                                :orig_qty,
                                :new_qty,
                                :dif_qty,
                                :additive,
                                :deductive,
                                :addendum_file_name,
                                :user_id,
                                NOW()
                            )
                        ");

                        $trackStmt->execute([
                            ':header_id' => $header_id,
                            ':body_id' => $body_id,
                            ':orig_qty' => $original_qty,
                            ':new_qty' => $new_qty,
                            ':dif_qty' => $diff_qty,
                            ':additive' => $is_additive,
                            ':deductive' => $is_deductive,
                            ':addendum_file_name' => $bom_file_name,
                            ':user_id' => $userId
                        ]);

                        // Update the quantity in item_bom_body
                        $updateQtyStmt = $pdo->prepare("
                            UPDATE item_bom_body 
                            SET qty = ? 
                            WHERE id = ?
                        ");
                        $updateQtyStmt->execute([$new_qty, $body_id]);
                        $updatedQuantities++;
                    }
                }
            }
        }

        // Update prepared_by for all affected header IDs
        if (!empty($affectedHeaderIds)) {
            $placeholders = implode(',', array_fill(0, count($affectedHeaderIds), '?'));
            $updatePreparedByStmt = $pdo->prepare("
                UPDATE item_bom_header 
                SET prepared_by = ? 
                WHERE id IN ({$placeholders})
            ");
            
            $params = array_merge([$userId], $affectedHeaderIds);
            $updatePreparedByStmt->execute($params);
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