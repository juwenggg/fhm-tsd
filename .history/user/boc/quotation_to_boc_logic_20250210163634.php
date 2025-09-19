<?php
	// session_start();
	include("../connection/connection.php");

    // Check if an AJAX request is made
    if (isset($_POST['so_number'])) {   
        $so_number = $_POST['so_number']; 

        // Check if request is for getting sales order details
        if (isset($_POST['get_details'])) {
            // Prepare and execute the query to fetch sales order details
            $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM so_number WHERE so_number = :so_number");
            $stmt->execute(['so_number' => $so_number]);
            $salesOrderDetails = $stmt->fetch(PDO::FETCH_ASSOC);

            // Modify the query to exclude types from boc_exclude_type
            $stmt = $pdo->prepare("
                SELECT h.*, b.* 
                FROM item_boc_header h
                JOIN item_boc_body b ON h.id = b.header_id
                WHERE h.so_number = :so_number
                AND b.boc_type NOT IN (
                    SELECT UPPER(TRIM(exclude_type)) 
                    FROM boc_exclude_type
                )
                AND b.boc_brand NOT IN (
                    SELECT UPPER(TRIM(exclude_brand)) 
                    FROM boc_exclude_brand
                )
                ORDER BY b.boc_type, b.boc_description
            ");
            $stmt->execute(['so_number' => $so_number]);
            $itemData = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Return combined data as JSON
            echo json_encode([
                'so_number' => $salesOrderDetails,
                'items' => $itemData
            ]);
            exit;
        }
    }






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
    
            $pdo->commit();
            echo json_encode(['status' => 'success', 'message' => 'Items saved successfully']);
        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }


?>