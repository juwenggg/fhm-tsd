<?php
// update_bom.php
require '../connection/connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $so_number = $_POST['so_number'] ?? '';
    if (empty($so_number) || $so_number === 'Select Sales Order') {
        throw new Exception('Please select a valid Sales Order number.');
    }


/*************  ✨ Codeium Command 🌟  *************/
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_edited_items_ag_grid'])) {
        $editedItems = json_decode($_POST['edited_items'], true);
        $so_number = $_POST['so_number'];
    
        try {
            $pdo->beginTransaction();
    
            // Retrieve or create header records for each item number
            $stmt = $pdo->prepare("SELECT id, boc_item_no FROM item_boc_header WHERE so_number = :so_number");
            $stmt->execute([':so_number' => $so_number]);
            $existingHeaders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Create a map of item numbers to header IDs
            $headerMap = [];
            foreach ($existingHeaders as $header) {
                $headerMap[$header['boc_item_no']] = $header['id'];
            }
    
            foreach ($editedItems as $editedItem) {
                $origData = $editedItem['orig_data'];
                $editedData = $editedItem['edited_data'];
    
                // Determine if this is a new row
                $isNewRow = empty($origData['orig_type']) && empty($origData['orig_model']) && 
                           empty($origData['orig_ord_code']) && empty($origData['orig_description']) && 
                           empty($origData['orig_brand']);
    
                // Process each item quantity separately
                foreach ($editedData as $key => $value) {
                    if (strpos($key, 'item_') === 0 && strpos($key, '_qty') !== false) {
                        $item_no = substr($key, 5, strpos($key, '_qty') - 5);
                        
                        // Get or create header ID for this item number
                        if (!isset($headerMap[$item_no])) {
                            // Get panel details for this item number from the first occurrence
                            $stmt = $pdo->prepare("
                                SELECT boc_qty, boc_panel_name 
                                FROM item_boc_header 
                                WHERE so_number = :so_number AND boc_item_no = :item_no 
                                LIMIT 1
                            ");
                            $stmt->execute([
                                ':so_number' => $so_number,
                                ':item_no' => $item_no
                            ]);
                            $panelInfo = $stmt->fetch(PDO::FETCH_ASSOC);
    
                            // Create new header if it doesn't exist
                            $stmt = $pdo->prepare("
                                INSERT INTO item_boc_header 
                                (so_number, boc_item_no, boc_qty, boc_panel_name) 
                                VALUES 
                                (:so_number, :item_no, :qty, :panel_name)
                            ");
                            $stmt->execute([
                                ':so_number' => $so_number,
                                ':item_no' => $item_no,
                                ':qty' => $panelInfo['boc_qty'] ?? 0,
                                ':panel_name' => $panelInfo['boc_panel_name'] ?? ''
                            ]);
                            $headerMap[$item_no] = $pdo->lastInsertId();
                        }
    
                        if ($isNewRow) {
                            // Insert new row for each non-null quantity
                            if ($value !== null) {
                                $stmt = $pdo->prepare("
                                    UPDATE item_bom_body 
                                    SET qty = :item_qty,
                                        type = :type,
                                        model = :model,
                                        brand = :brand,
                                        description = :description,
                                        remarks = :remarks,
                                        ord_code = :ord_code
                                    WHERE bom_header_id = :header_id
                                    AND type = :orig_type 
                                    AND model = :orig_model 
                                    AND ord_code = :orig_ord_code 
                                    AND description = :orig_description 
                                    AND brand = :orig_brand
                                    INSERT INTO item_boc_body 
                                    (header_id, boc_type, boc_model, boc_ord_code, boc_description, 
                                    boc_brand, boc_item_qty, boc_section, boc_remarks) 
                                    VALUES 
                                    (:header_id, :type, :model, :ord_code, :description, 
                                    :brand, :item_qty, :section, :remarks)
                                ");
                                $stmt->execute([
                                    ':header_id' => $headerMap[$item_no],
                                    ':type' => $editedData['type'],
                                    ':model' => $editedData['model'],
                                    ':ord_code' => $editedData['ord_code'],
                                    ':description' => $editedData['description'],
                                    ':brand' => $editedData['brand'],
                                    ':item_qty' => $value,
                                    ':section' => $editedData['section'],
                                    ':remarks' => $editedData['remarks']
                                ]);
                            }
                        } else {
                            if ($value !== null) {
                                // Modified UPDATE query to handle NULL remarks properly
                                $stmt = $pdo->prepare("
                                    UPDATE item_boc_body 
                                    SET boc_type = :type,
                                        boc_model = :model,
                                        boc_ord_code = :ord_code,
                                        boc_description = :description,
                                        boc_brand = :brand,
                                        boc_remarks = :remarks
                                    WHERE header_id = :header_id
                                    AND boc_type = :orig_type 
                                    AND boc_model = :orig_model 
                                    AND boc_ord_code = :orig_ord_code 
                                    AND boc_description = :orig_description 
                                    AND boc_brand = :orig_brand
                                    AND (
                                        (remarks IS NULL AND :orig_remarks IS NULL)
                                        OR remarks = :orig_remarks
                                        OR (:orig_remarks IS NULL AND remarks IS NULL)
                                        (boc_remarks IS NULL AND :orig_remarks IS NULL)
                                        OR boc_remarks = :orig_remarks
                                        OR (:orig_remarks IS NULL AND boc_remarks IS NULL)
                                    )
                                ");
    
                                $stmt->execute([
                                    ':type' => $editedData['type'],
                                    ':model' => $editedData['model'],
                                    ':ord_code' => $editedData['ord_code'],
                                    ':description' => $editedData['description'],
                                    ':brand' => $editedData['brand'],
                                    ':remarks' => $editedData['remarks'],
                                    ':header_id' => $headerMap[$item_no],
                                    ':orig_type' => $origData['orig_type'],
                                    ':orig_model' => $origData['orig_model'],
                                    ':orig_ord_code' => $origData['orig_ord_code'],
                                    ':orig_description' => $origData['orig_description'],
                                    ':orig_brand' => $origData['orig_brand'],
                                    ':orig_remarks' => $origData['orig_remarks']
                                ]);
    
                                // Modified SELECT query for quantity check
                                $stmt = $pdo->prepare("
                                    SELECT boc_item_qty 
                                    FROM item_boc_body 
                                    WHERE header_id = :header_id
                                    AND boc_type = :orig_type 
                                    AND boc_model = :orig_model 
                                    AND boc_ord_code = :orig_ord_code 
                                    AND boc_description = :orig_description 
                                    AND boc_brand = :orig_brand
                                    AND (
                                        (boc_remarks IS NULL AND :orig_remarks IS NULL)
                                        OR boc_remarks = :orig_remarks
                                        OR (:orig_remarks IS NULL AND boc_remarks IS NULL)
                                    )
                                ");
    
                                $stmt->execute([
                                    ':header_id' => $headerMap[$item_no],
                                    ':orig_type' => $origData['orig_type'],
                                    ':orig_model' => $origData['orig_model'],
                                    ':orig_ord_code' => $origData['orig_ord_code'],
                                    ':orig_description' => $origData['orig_description'],
                                    ':orig_brand' => $origData['orig_brand'],
                                    ':orig_remarks' => $origData['orig_remarks']
                                ]);
                                
                                $origQty = $stmt->fetchColumn();
    
                                // Only update quantity if it has actually changed
                                if ($value !== $origQty) {
                                    $stmt = $pdo->prepare("
                                        UPDATE item_boc_body 
                                        SET boc_item_qty = :item_qty
                                        WHERE header_id = :header_id
                                        AND boc_type = :orig_type 
                                        AND boc_model = :orig_model 
                                        AND boc_ord_code = :orig_ord_code 
                                        AND boc_description = :orig_description 
                                        AND boc_brand = :orig_brand
                                        AND (
                                            (boc_remarks IS NULL AND :orig_remarks IS NULL)
                                            OR boc_remarks = :orig_remarks
                                            OR (:orig_remarks IS NULL AND boc_remarks IS NULL)
                                        )
                                    ");
    
                                    $stmt->execute([
                                        ':item_qty' => $value,
                                        ':header_id' => $headerMap[$item_no],
                                        ':orig_type' => $origData['orig_type'],
                                        ':orig_model' => $origData['orig_model'],
                                        ':orig_ord_code' => $origData['orig_ord_code'],
                                        ':orig_description' => $origData['orig_description'],
                                        ':orig_brand' => $origData['orig_brand'],
                                        ':orig_remarks' => $origData['orig_remarks']
                                    ]);
                                }
                            }
                        }
                    }
                }
            }
/******  dc70c990-efe7-42aa-9d51-dd1adf803867  *******/
    
            $pdo->commit();
            echo json_encode(['status' => 'success', 'message' => 'Items saved successfully']);
        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }

    

    $pdo->commit();

    echo json_encode(['success' => true, 'message' => 'Items updated successfully.']);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>