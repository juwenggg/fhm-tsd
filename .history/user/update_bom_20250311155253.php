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
                        // error handling....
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

        // Collect data for bom_add_deduc
        $trackData = [];

/*************  ✨ Codeium Command 🌟  *************/
        // Process quantity updates
        foreach ($quantityUpdates as $qty) {
            if (isset($qty['item_id'], $qty['item_no'], $qty['new_value']) && 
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

                        // Fetch header details
                        $stmtHeader = $pdo->prepare("
                            SELECT id, bom_qty, bom_file_name, so_number 
                            FROM item_bom_header 
                            WHERE id = ?
                        ");
                        $stmtHeader->execute([$header_id]);
                        $header = $stmtHeader->fetch();
                        $bom_qty = $header['bom_qty'];
                        $bom_file_name = $header['bom_file_name'];
                        $so_track = $header['so_number'];

                        if ($bodyRow) {
                            // Existing body record
                            $stmtBodyQty = $pdo->prepare("
                                SELECT qty 
                                FROM item_bom_body 
                            // Update the quantity
                            $updateQtyStmt = $pdo->prepare("
                                UPDATE item_bom_body 
                                SET qty = ? 
                                WHERE id = ?
                            ");
                            $stmtBodyQty->execute([$bodyRow['id']]);
                            $original_qty = $stmtBodyQty->fetchColumn();

                            $original_total = $original_qty * $bom_qty;
                            $new_total = $qty['new_value'] * $bom_qty;
                            $updateQtyStmt->execute([$qty['new_value'], $bodyRow['id']]);
                            $updatedQuantities++;
                        } else {
                            // New body record
                            $original_total = 0;
                            $new_total = $qty['new_value'] * $bom_qty;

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
                            $bodyRow['id'] = $pdo->lastInsertId();
                            $updatedQuantities++;
                        }

                        $difference = $new_total - $original_total;
                        $trackData[] = [
                            'header_id' => $header_id,
                            'body_id' => $bodyRow['id'],
                            'so_number' => $so_track,
                            'bom_file_name' => $bom_file_name,
                            'original_total' => $original_total,
                            'new_total' => $new_total,
                            'difference' => $difference
                        ];
                    }
                }
            }
        }

        // Insert into bom_add_deduc
        if (!empty($trackData)) {
            $groupedBySO = [];
            foreach ($trackData as $data) {
                $so = $data['so_number'];
                $groupedBySO[$so][] = $data;
            }

            foreach ($groupedBySO as $so => $entries) {
                // Determine suffix
                $stmt = $pdo->prepare("
                    SELECT MAX(addendum_file_name) AS last_file 
                    FROM bom_add_deduc 
                    WHERE addendum_file_name LIKE ?
                ");
                $stmt->execute(["%_$so\_%"]);
                $lastFile = $stmt->fetchColumn();
                $suffix = 'A';

                if ($lastFile) {
                    preg_match('/_([A-Z0-9]+)\.xlsx$/', $lastFile, $matches);
                    $lastSuffix = $matches[1] ?? '';
                    // Logic to increment suffix (similar to BOC code)
                    // ... (omitted for brevity)
                }

                foreach ($entries as $entry) {
                    $baseName = pathinfo($entry['bom_file_name'], PATHINFO_FILENAME);
                    $addendumFileName = "{$baseName}_{$so}_{$suffix}.xlsx";
                    $additive = $entry['difference'] > 0 ? 1 : 0;
                    $deductive = $entry['difference'] < 0 ? 1 : 0;

                    $stmt = $pdo->prepare("
                        INSERT INTO bom_add_deduc (
                            bom_header_id, bom_body_id, bom_orig_qty, bom_new_qty, bom_dif_qty,
                            additive, deductive, addendum_file_name, user_id, created_at
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
                    ");
                    $stmt->execute([
                        $entry['header_id'],
                        $entry['body_id'],
                        $entry['original_total'],
                        $entry['new_total'],
                        $entry['difference'],
                        $additive,
                        $deductive,
                        $addendumFileName,
                        $userId
                    ]);
                }
            }
        }
/******  8095b943-1994-4222-9320-e58b00ed34b0  *******/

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

