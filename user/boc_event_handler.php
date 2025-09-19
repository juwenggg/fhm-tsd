<?php


if ($_SESSION['department'] == "tsd") {
    $userId = $_SESSION['id'];

    $stmt = $pdo->query("SELECT a.*, u.fullname 
                        FROM boc_archived_files a
                        JOIN user u ON a.archived_by = u.user_id
                        ORDER BY a.date_archived DESC");
    $archivedFiles = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch the user's role ID
    $stmt = $pdo->prepare("SELECT r_id FROM role 
                           JOIN user_role ON role.r_id = user_role.role_id 
                           WHERE user_role.user_id = :user_id");
    $stmt->execute(['user_id' => $userId]);
    $userRole = $stmt->fetch(PDO::FETCH_ASSOC);

    $isApprovedVisible = ($userRole && $userRole['r_id'] == 1) ? true : false; // role ID 1 is for the approver role
    $isCheckedVisible = ($userRole && $userRole['r_id'] == 2) ? true : false; // role ID 2 is for the checker role

    $showTab3AndStaff = ($userRole && in_array($userRole['r_id'], [1, 2])) ? true : false;



    // Check if an AJAX request is made
    if (isset($_POST['so_number'])) {
        $so_number = $_POST['so_number'];

        // Check if request is for getting sales order details
        if (isset($_POST['get_details'])) {
            // Prepare and execute the query to fetch sales order details
            $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM so_number WHERE so_number = :so_number");
            $stmt->execute(['so_number' => $so_number]);
            $salesOrderDetails = $stmt->fetch(PDO::FETCH_ASSOC);

            // Get user's role from the database
            $userId = $_SESSION['id'];
            $stmt = $pdo->prepare("SELECT role_id FROM user WHERE user_id = ?");
            $stmt->execute([$userId]);
            $userRole = $stmt->fetch(PDO::FETCH_ASSOC);
            $role_id = $userRole['role_id'] ?? 0; // Default to 0 if not found

            // query to exclude types from boc_exclude_type
            // Build base query
            $sql = "
            SELECT 
                h.*, b.* 
            FROM 
                item_boc_header h
            JOIN 
                item_boc_body b ON h.id = b.header_id
            WHERE 
                h.so_number = :so_number
            ";

            // Apply assigned_to filter only if not Checker (2) or Approver (1)
            if (!in_array($role_id, [1, 2])) {
                $sql .= " AND h.assigned_to = :user_id";
            }

            // After exclusion clauses in the get_details query
            if ($role_id == 2) { // Checker role
                $sql .= " AND b.current_status = 1";
            } elseif ($role_id == 1) { // Approver role
                $sql .= " AND b.current_status = 2";
            }

            //  exclusion clauses
            $sql .= "
            AND b.boc_type NOT IN (
                SELECT UPPER(TRIM(exclude_type)) 
                FROM boc_exclude_type
            )
            AND b.boc_brand NOT IN (
                SELECT UPPER(TRIM(exclude_brand)) 
                FROM boc_exclude_brand
            )
            ORDER BY b.boc_type, b.boc_description
        ";

            // Prepare and execute
            $stmt = $pdo->prepare($sql);
            $params = ['so_number' => $so_number];

            // Bind user_id only if not Checker/Approver
            if (!in_array($role_id, [1, 2])) {
                $params['user_id'] = $userId;
            }

            $stmt->execute($params);
            $itemData = $stmt->fetchAll(PDO::FETCH_ASSOC);



            // query to get assigned staff
            $stmt = $pdo->prepare("
            SELECT DISTINCT u.user_id, u.fullname 
            FROM item_boc_header h
            JOIN user u ON h.assigned_to = u.user_id
            WHERE h.so_number = :so_number
        ");
            $stmt->execute(['so_number' => $so_number]);
            $assignedStaff = $stmt->fetchAll(PDO::FETCH_ASSOC);


            // query to get the latest addendum records
            $stmt = $pdo->prepare("
                                        SELECT bad.*
                                        FROM boc_add_deduc bad
                                        INNER JOIN (
                                            SELECT boc_body_id, MAX(id) as max_id
                                            FROM boc_add_deduc
                                            GROUP BY boc_body_id
                                        ) latest ON bad.id = latest.max_id
                                        WHERE bad.boc_header_id IN (
                                            SELECT id FROM item_boc_header WHERE so_number = :so_number
                                        )
                                    ");
            $stmt->execute(['so_number' => $so_number]);
            $latestAddendums = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Map the addendum data by body_id for easy access
            $addendumMap = [];
            foreach ($latestAddendums as $addendum) {
                $addendumMap[$addendum['boc_body_id']] = $addendum;
            }

            // Check for notification condition
            $stmt = $pdo->prepare("
                                    SELECT COUNT(*) AS count
                                    FROM item_boc_header h
                                    JOIN item_boc_body b ON h.id = b.header_id
                                    WHERE h.so_number = :so_number
                                    AND h.assigned_to = :user_id
                                    AND b.current_status BETWEEN 1 AND 2
                                ");
            $stmt->execute([
                'so_number' => $so_number,
                'user_id' => $userId
            ]);
            $notificationResult = $stmt->fetch(PDO::FETCH_ASSOC);
            $showNotification = $notificationResult['count'] > 0;



            // Fetch boc_item_no for the selected SO based on user role
            $sqlComponents = "SELECT boc_item_no FROM item_boc_header WHERE so_number = :so_number";
            if (!in_array($role_id, [1, 2])) {
                $sqlComponents .= " AND assigned_to = :user_id";
            }
            $stmt = $pdo->prepare($sqlComponents);
            $paramsComponents = ['so_number' => $so_number];
            if (!in_array($role_id, [1, 2])) {
                $paramsComponents['user_id'] = $userId;
            }
            $stmt->execute($paramsComponents);
            $componentsItems = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);



            // Return combined data as JSON
            echo json_encode([
                'so_number' => $salesOrderDetails,
                'items' => $itemData,
                'addendums' => $addendumMap,
                'assigned_staff' => $assignedStaff,
                'show_notification' => $showNotification,
                'components_items' => $componentsItems
            ]);
            exit;
        }
    }

    // 
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_edited_items'])) {
        $editedItems = json_decode($_POST['edited_items'], true);
        $quantityUpdates = json_decode($_POST['quantity_updates'], true);
        // to decode the partial components data
        $partialComponents = json_decode($_POST['partial_components'], true);
        $userId = $_SESSION['id'];

        try {
            $pdo->beginTransaction();

            // Track affected headers and bodies
            $affectedHeaderIds = array();
            $affectedSoNumbers = array();

            // Track affected item_boc_body IDs for batch update
            $affectedBodyIds = array();

            // First, collect all affected body IDs from both edits and quantity updates
            // For edited items
            foreach ($editedItems as $editedItem) {
                $stmt = $pdo->prepare("
                SELECT ib.id, h.id as header_id, h.so_number
                FROM item_boc_body ib
                JOIN item_boc_header h ON ib.header_id = h.id
                WHERE ib.boc_type = :orig_type 
                AND ib.boc_model = :orig_model 
                AND ib.boc_ord_code = :orig_ord_code 
                AND ib.boc_description = :orig_description 
                AND ib.boc_brand = :orig_brand
                AND h.assigned_to = :userId 
            ");

                $stmt->execute([
                    ':orig_type' => $editedItem['orig_type'],
                    ':orig_model' => $editedItem['orig_model'],
                    ':orig_ord_code' => $editedItem['orig_ord_code'],
                    ':orig_description' => $editedItem['orig_description'],
                    ':orig_brand' => $editedItem['orig_brand'],
                    ':userId' => $userId
                ]);

                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($results as $result) {
                    $affectedBodyIds[] = $result['id'];
                    $affectedHeaderIds[] = $result['header_id'];

                    if (!in_array($result['so_number'], $affectedSoNumbers)) {
                        $affectedSoNumbers[] = $result['so_number'];
                    }
                }
            }

            // For quantity updates
            foreach ($quantityUpdates as $update) {
                $originalFields = [
                    ':boc_type' => $update['orig_type'],
                    ':boc_model' => $update['orig_model'],
                    ':boc_ord_code' => $update['orig_ord_code'],
                    ':boc_description' => $update['orig_description'],
                    ':boc_brand' => $update['orig_brand']
                ];

                $stmt = $pdo->prepare("
                SELECT 
                    b.id as body_id, 
                    b.header_id,
                    h.so_number
                FROM item_boc_body b
                JOIN item_boc_header h ON b.header_id = h.id
                WHERE b.boc_type = :boc_type 
                AND b.boc_model = :boc_model 
                AND b.boc_ord_code = :boc_ord_code 
                AND b.boc_description = :boc_description 
                AND b.boc_brand = :boc_brand
                AND h.boc_item_no = :boc_item_no
                AND h.assigned_to = :userId
            ");

                $stmt->execute(array_merge($originalFields, [
                    ':boc_item_no' => $update['boc_item_no'],
                    ':userId' => $userId
                ]));

                $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($items as $item) {
                    $affectedBodyIds[] = $item['body_id'];
                    $affectedHeaderIds[] = $item['header_id'];

                    if (!in_array($item['so_number'], $affectedSoNumbers)) {
                        $affectedSoNumbers[] = $item['so_number'];
                    }
                }
            }

            // Make sure we have unique IDs
            $affectedBodyIds = array_unique($affectedBodyIds);
            $affectedHeaderIds = array_unique($affectedHeaderIds);

            // STEP 1: SAVE ORIGINAL DATA TO HISTORY BEFORE ANY UPDATES
            if (!empty($affectedBodyIds)) {
                $placeholders = implode(',', array_fill(0, count($affectedBodyIds), '?'));

                // Retrieve current data BEFORE updating anything
                $stmt = $pdo->prepare("
                SELECT 
                    b.id AS boc_body_id,
                    b.header_id AS boc_header_id,
                    h.boc_qty,                  
                    h.boc_unit_of_pcs,         
                    h.boc_panel_name,          
                    b.batch,
                    b.boc_item_qty,
                    b.boc_section,
                    b.boc_type,
                    b.boc_model,
                    b.boc_description,
                    b.boc_brand,
                    b.boc_ord_code,
                    b.general_remarks,
                    h.prepared_by
                FROM item_boc_body b
                JOIN item_boc_header h ON b.header_id = h.id
                WHERE b.id IN ($placeholders)
            ");
                $stmt->execute(array_values($affectedBodyIds));
                $currentBatchData = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // Insert the current data into batch history
                foreach ($currentBatchData as $data) {
                    $insertStmt = $pdo->prepare("
                    INSERT INTO boc_batch_history (
                        boc_body_id,
                        boc_header_id,
                        boc_qty,              
                        boc_unit_of_pcs,        
                        boc_panel_name,      
                        batch,
                        boc_item_qty,
                        boc_section,
                        boc_type,
                        boc_model,
                        boc_description,
                        boc_brand,
                        boc_ord_code,
                        general_remarks,
                        prepared_by,
                        date_archieved
                    ) VALUES (
                        :boc_body_id,
                        :boc_header_id,
                        :boc_qty,
                        :boc_unit_of_pcs,
                        :boc_panel_name,
                        :batch,
                        :boc_item_qty,
                        :boc_section,
                        :boc_type,
                        :boc_model,
                        :boc_description,
                        :boc_brand,
                        :boc_ord_code,
                        :general_remarks,
                        :prepared_by,
                        NOW()
                    )
                ");
                    $insertStmt->execute($data);
                }
            }

            // STEP 2: NOW PROCEED WITH REGULAR UPDATES

            // Handle edited items
            foreach ($editedItems as $editedItem) {
                $stmt = $pdo->prepare("
                SELECT ib.id, h.id as header_id
                FROM item_boc_body ib
                JOIN item_boc_header h ON ib.header_id = h.id
                WHERE ib.boc_type = :orig_type 
                AND ib.boc_model = :orig_model 
                AND ib.boc_ord_code = :orig_ord_code 
                AND ib.boc_description = :orig_description 
                AND ib.boc_brand = :orig_brand
                AND h.assigned_to = :userId 
            ");

                $stmt->execute([
                    ':orig_type' => $editedItem['orig_type'],
                    ':orig_model' => $editedItem['orig_model'],
                    ':orig_ord_code' => $editedItem['orig_ord_code'],
                    ':orig_description' => $editedItem['orig_description'],
                    ':orig_brand' => $editedItem['orig_brand'],
                    ':userId' => $userId
                ]);

                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $groupItems = array();

                foreach ($results as $result) {
                    $groupItems[] = $result['id'];
                }

                if (!empty($groupItems)) {
                    $updateStmt = $pdo->prepare("
                    UPDATE item_boc_body 
                    SET boc_type = :type, 
                        boc_model = :model, 
                        boc_ord_code = :ord_code,
                        boc_description = :description, 
                        boc_brand = :brand,
                        current_status = 1
                    WHERE id IN (" . implode(',', $groupItems) . ")
                ");

                    $updateStmt->execute([
                        ':type' => $editedItem['type'],
                        ':model' => $editedItem['model'],
                        ':ord_code' => $editedItem['ord_code'],
                        ':description' => $editedItem['description'],
                        ':brand' => $editedItem['brand']
                    ]);
                }
            }

            // STEP 3: Handle quantity updates with addendum tracking

            // Get the current suffix letters for each SO number
            $soSuffixes = [];
            foreach ($affectedSoNumbers as $soNumber) {
                $stmt = $pdo->prepare("
                SELECT MAX(addendum_file_name) as last_file
                FROM boc_add_deduc
                WHERE addendum_file_name LIKE CONCAT('%_', ?, '_%')
            ");
                $stmt->execute([$soNumber]);
                $result = $stmt->fetch(PDO::FETCH_ASSOC);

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
                            $num = (int) $numMatches[1];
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

                $soSuffixes[$soNumber] = $nextSuffix;
            }

            // Collect all items for quantity updates
            $allItems = [];

            foreach ($quantityUpdates as $update) {
                $originalFields = [
                    ':boc_type' => $update['orig_type'],
                    ':boc_model' => $update['orig_model'],
                    ':boc_ord_code' => $update['orig_ord_code'],
                    ':boc_description' => $update['orig_description'],
                    ':boc_brand' => $update['orig_brand']
                ];

                // Find all items in the group assigned to current user
                $stmt = $pdo->prepare("
                SELECT 
                    b.id as body_id, 
                    b.header_id, 
                    (b.boc_item_qty * h.boc_qty) as orig_qty,
                    h.boc_qty,
                    h.boc_file_name, 
                    h.so_number
                FROM item_boc_body b
                JOIN item_boc_header h ON b.header_id = h.id
                WHERE b.boc_type = :boc_type 
                AND b.boc_model = :boc_model 
                AND b.boc_ord_code = :boc_ord_code 
                AND b.boc_description = :boc_description 
                AND b.boc_brand = :boc_brand
                AND h.boc_item_no = :boc_item_no
                AND h.assigned_to = :userId
            ");

                $stmt->execute(array_merge($originalFields, [
                    ':boc_item_no' => $update['boc_item_no'],
                    ':userId' => $userId
                ]));

                $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($items as $item) {
                    $item['new_qty'] = $update['new_value'];
                    $allItems[] = $item;
                }
            }

            // Group items by SO number for processing
            $itemsBySO = [];
            foreach ($allItems as $item) {
                $soNumber = $item['so_number'];
                if (!isset($itemsBySO[$soNumber])) {
                    $itemsBySO[$soNumber] = [];
                }
                $itemsBySO[$soNumber][] = $item;
            }

            // Process items by SO group for add/deduc tracking
            foreach ($itemsBySO as $soNumber => $items) {
                $suffix = $soSuffixes[$soNumber];

                foreach ($items as $item) {
                    // Calculate the difference
                    $newQty = $item['new_qty'];
                    $origQty = $item['orig_qty'];
                    $difference = $newQty - $origQty;

                    // Determine if it's additive or deductive
                    $isAdditive = $difference > 0 ? 1 : 0;
                    $isDeductive = $difference < 0 ? 1 : 0;

                    // Generate addendum_file_name
                    $bocFileName = $item['boc_file_name'];
                    $baseName = pathinfo($bocFileName, PATHINFO_FILENAME);
                    $addendumFileName = "{$baseName}_{$soNumber}_{$suffix}.xlsx";

                    // Insert into boc_add_deduc
                    $trackStmt = $pdo->prepare("
                    INSERT INTO boc_add_deduc (
                        boc_header_id,
                        boc_body_id,
                        boc_orig_qty,
                        boc_new_qty,
                        boc_dif_qty,
                        additive,
                        deductive,
                        user_id,
                        addendum_file_name
                    ) VALUES (
                        :header_id,
                        :body_id,
                        :orig_qty,
                        :new_qty,
                        :dif_qty,
                        :additive,
                        :deductive,
                        :user_id,
                        :addendum_file_name
                    )
                ");

                    $trackStmt->execute([
                        ':header_id' => $item['header_id'],
                        ':body_id' => $item['body_id'],
                        ':orig_qty' => $origQty,
                        ':new_qty' => $newQty,
                        ':dif_qty' => $difference,
                        ':additive' => $isAdditive,
                        ':deductive' => $isDeductive,
                        ':user_id' => $userId,
                        ':addendum_file_name' => $addendumFileName
                    ]);

                    // Update the quantity in item_boc_body
                    $updateStmt = $pdo->prepare("
                    UPDATE item_boc_body 
                    SET boc_item_qty = :new_value,
                        current_status = 1
                    WHERE id = :body_id
                ");

                    $updateStmt->execute([
                        ':new_value' => $newQty / $item['boc_qty'], // Convert back to per-unit quantity
                        ':body_id' => $item['body_id']
                    ]);
                }
            }

            // STEP 4: Update prepared_by using header IDs
            if (!empty($affectedHeaderIds)) {
                $placeholders = implode(',', array_fill(0, count($affectedHeaderIds), '?'));
                $updatePreparedByStmt = $pdo->prepare("
                UPDATE item_boc_header 
                SET prepared_by = ? 
                WHERE id IN ({$placeholders})
            ");
                $params = array_merge([$userId], $affectedHeaderIds);
                $updatePreparedByStmt->execute($params);
            }





            // Handle partial components updates
            if (!empty($partialComponents)) {
                $soNumber = $_POST['so_number'];

                foreach ($partialComponents as $component) {
                    // Find the matching item_boc_body record
                    $stmt = $pdo->prepare("
                    SELECT b.id, b.comp_partial_qty, b.boc_item_qty 
                    FROM item_boc_body b
                    JOIN item_boc_header h ON b.header_id = h.id
                    WHERE h.so_number = :so_number
                    AND h.boc_item_no = :boc_item_no
                    AND b.boc_ord_code = :boc_ord_code
                ");

                    $stmt->execute([
                        ':so_number' => $soNumber,
                        ':boc_item_no' => $component['boc_item_no'],
                        ':boc_ord_code' => $component['boc_ord_code']
                    ]);

                    $result = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($result) {
                        $bodyId = $result['id'];
                        $currentCompPartial = (int) $result['comp_partial_qty'];
                        $bocItemQty = (int) $result['boc_item_qty'];
                        $newInput = (int) $component['comp_partial_qty'];
                        $newTotal = $currentCompPartial + $newInput;

                        // Validate if new total exceeds boc_item_qty
                        if ($newTotal > $bocItemQty) {
                            $remaining = $bocItemQty - $currentCompPartial;
                            $pdo->rollBack();
                            echo json_encode([
                                'status' => 'error',
                                'message' => "You only have $remaining remaining to make for the Item # {$component['boc_item_no']}."
                            ]);
                            exit;
                        }

                        // Update the comp_partial_qty column with the combined value
                        $updateStmt = $pdo->prepare("
                        UPDATE item_boc_body 
                        SET comp_partial_qty = :comp_partial_qty,
                            current_status = 1
                        WHERE id = :body_id
                    ");

                        $updateStmt->execute([
                            ':comp_partial_qty' => $newTotal,
                            ':body_id' => $bodyId
                        ]);

                        // Add to affected body IDs for batch updating
                        if (!in_array($bodyId, $affectedBodyIds)) {
                            $affectedBodyIds[] = $bodyId;

                            // Get header information
                            $headerStmt = $pdo->prepare("
                            SELECT header_id, (SELECT so_number FROM item_boc_header WHERE id = header_id) as so_number 
                            FROM item_boc_body WHERE id = :body_id
                        ");
                            $headerStmt->execute([':body_id' => $bodyId]);
                            $headerInfo = $headerStmt->fetch(PDO::FETCH_ASSOC);

                            if ($headerInfo) {
                                $affectedHeaderIds[] = $headerInfo['header_id'];
                                if (!in_array($headerInfo['so_number'], $affectedSoNumbers)) {
                                    $affectedSoNumbers[] = $headerInfo['so_number'];
                                }
                            }
                        }
                    }
                }
            }




            // STEP 5: Update batch numbers AFTER everything else
            if (!empty($affectedBodyIds)) {
                $placeholders = implode(',', array_fill(0, count($affectedBodyIds), '?'));

                $batchStmt = $pdo->prepare("
                UPDATE item_boc_body 
                SET batch = COALESCE(batch, 0) + 1 
                WHERE id IN ($placeholders)
            ");
                $batchStmt->execute(array_values($affectedBodyIds));
            }



            // Commit transaction
            $pdo->commit();

            echo json_encode(['status' => 'success', 'message' => 'Items and quantities updated successfully']);
        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }



    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_item'])) {
        try {
            // Start a transaction
            $pdo->beginTransaction();

            // Get the item ID to delete
            $itemId = $_POST['item_id'];

            // First, find the details of the item to be deleted
            $stmt = $pdo->prepare("
            SELECT h.so_number, b.boc_type, b.boc_model, b.boc_ord_code, b.boc_description, b.boc_brand, b.header_id
            FROM item_boc_body b
            JOIN item_boc_header h ON b.header_id = h.id
            WHERE b.id = :id
        ");
            $stmt->execute(['id' => $itemId]);
            $itemDetails = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($itemDetails) {
                // Find and delete all items in the same group
                $deleteGroupStmt = $pdo->prepare("
                DELETE b FROM item_boc_body b
                JOIN item_boc_header h ON b.header_id = h.id
                WHERE h.so_number = :so_number
                AND b.boc_type = :type
                AND b.boc_model = :model
                AND b.boc_ord_code = :ord_code
                AND b.boc_description = :description
                AND b.boc_brand = :brand
            ");
                $deleteGroupStmt->execute([
                    'so_number' => $itemDetails['so_number'],
                    'type' => $itemDetails['boc_type'],
                    'model' => $itemDetails['boc_model'],
                    'ord_code' => $itemDetails['boc_ord_code'],
                    'description' => $itemDetails['boc_description'],
                    'brand' => $itemDetails['boc_brand']
                ]);

                // Check remaining items for this header_id
                $remainingItemsStmt = $pdo->prepare("
                SELECT COUNT(*) as remaining_items
                FROM item_boc_body
                WHERE header_id = :header_id
            ");
                $remainingItemsStmt->execute(['header_id' => $itemDetails['header_id']]);
                $remainingItemsCount = $remainingItemsStmt->fetch(PDO::FETCH_ASSOC)['remaining_items'];

                // If no items remain, delete the header and set is_bocUpload to 'no'
                if ($remainingItemsCount == 0) {
                    // Delete the header
                    $deleteHeaderStmt = $pdo->prepare("DELETE FROM item_boc_header WHERE id = :header_id");
                    $deleteHeaderStmt->execute(['header_id' => $itemDetails['header_id']]);

                    // Update is_bocUpload status in item table for the specific SO number
                    $updateItemStmt = $pdo->prepare("UPDATE item SET is_bocUpload = 'no' WHERE so_number = :so_number");
                    $updateItemStmt->execute(['so_number' => $itemDetails['so_number']]);
                }

                // Commit the transaction
                $pdo->commit();

                // Return success response
                echo json_encode(['status' => 'success']);
            } else {
                // Item not found
                throw new Exception("Item not found");
            }
        } catch (Exception $e) {
            // Rollback the transaction
            $pdo->rollBack();

            // Return error response
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to delete item: ' . $e->getMessage()
            ]);
        }
        exit;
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



    // Get unique data for recommendation
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_recomm') {
        try {
            // Fetch data from database
            $brands = $pdo->query("SELECT brand_name FROM boc_brand ORDER BY brand_name")->fetchAll(PDO::FETCH_ASSOC);
            $types = $pdo->query("SELECT type_name FROM boc_type ORDER BY type_name")->fetchAll(PDO::FETCH_ASSOC);
            $models = $pdo->query("SELECT model_name FROM boc_model ORDER BY model_name")->fetchAll(PDO::FETCH_ASSOC);
            $descriptions = $pdo->query("SELECT desc_name FROM boc_description ORDER BY desc_name")->fetchAll(PDO::FETCH_ASSOC);
            $sections = $pdo->query("SELECT section_name FROM boc_sections ORDER BY section_name")->fetchAll(PDO::FETCH_ASSOC);

            // Combine data into a response
            $response = [
                'brands' => $brands,
                'types' => $types,
                'models' => $models,
                'descriptions' => $descriptions,
                'sections' => $sections
            ];

            // Send JSON response
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        } catch (Exception $e) {
            // Send error response
            header('Content-Type: application/json');
            echo json_encode([
                'error' => $e->getMessage()
            ]);
            exit;
        }
    }





    // Handler for saving first stage item details
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_first_stage_item'])) {
        try {
            // Start a transaction
            $pdo->beginTransaction();

            // Get data from POST
            $so_number = $_POST['so_number'];
            $item_number = $_POST['item_number'];
            $item_quantity = $_POST['item_quantity'];
            $panel_name = $_POST['panel_name'];
            $boc_unit_of_pcs = $_POST['boc_unit_of_pcs'] ?? null;
            $boc_panel_name_desc = $_POST['boc_panel_name_desc'] ?? null;

            // First, check if the Item # already exists for this SO Number
            $stmt = $pdo->prepare("
            SELECT id FROM item_boc_header 
            WHERE so_number = :so_number 
            AND boc_item_no = :item_number
        ");
            $stmt->execute([
                ':so_number' => $so_number,
                ':item_number' => $item_number
            ]);
            $existingHeader = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($existingHeader) {
                // Update existing header
                $stmt = $pdo->prepare("
                UPDATE item_boc_header 
                SET boc_qty = :item_quantity, 
                    boc_panel_name = :panel_name,
                    boc_unit_of_pcs = :boc_unit_of_pcs,
                    boc_panel_name_desc = :boc_panel_name_desc
                WHERE so_number = :so_number 
                AND boc_item_no = :item_number
            ");
                $result = $stmt->execute([
                    ':item_quantity' => $item_quantity,
                    ':panel_name' => $panel_name,
                    ':boc_unit_of_pcs' => $boc_unit_of_pcs,
                    ':boc_panel_name_desc' => $boc_panel_name_desc,
                    ':so_number' => $so_number,
                    ':item_number' => $item_number
                ]);
            } else {
                // Insert new header if not exists
                $stmt = $pdo->prepare("
                INSERT INTO item_boc_header 
                (so_number, boc_item_no, boc_qty, boc_panel_name, boc_unit_of_pcs, boc_panel_name_desc) 
                VALUES (:so_number, :item_number, :item_quantity, :panel_name, :boc_unit_of_pcs, :boc_panel_name_desc)
            ");
                $result = $stmt->execute([
                    ':so_number' => $so_number,
                    ':item_number' => $item_number,
                    ':item_quantity' => $item_quantity,
                    ':panel_name' => $panel_name,
                    ':boc_unit_of_pcs' => $boc_unit_of_pcs,
                    ':boc_panel_name_desc' => $boc_panel_name_desc
                ]);
            }

            // Commit the transaction
            $pdo->commit();

            // Return success response
            echo json_encode([
                'status' => 'success',
                'message' => $existingHeader ? 'Header item details updated successfully.' : 'Header item details saved successfully.'
            ]);
        } catch (Exception $e) {
            // Rollback the transaction
            $pdo->rollBack();

            // Return error response
            echo json_encode([
                'status' => 'error',
                'message' => 'Error saving header item: ' . $e->getMessage()
            ]);
        }
        exit;
    }

    // Handler for saving complete item details
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_complete_item'])) {
        try {
            // Start a transaction
            $pdo->beginTransaction();

            // Get data from POST
            $so_number = $_POST['so_number'];
            $item_number = $_POST['item_number'];
            $item_quantity = $_POST['item_quantity'];
            $panel_name = $_POST['panel_name'];
            $type = $_POST['type'];
            $model = $_POST['model'];
            $ordering_code = $_POST['ordering_code'];
            $description = $_POST['description'];
            $brand = $_POST['brand'];

            // New fields
            $boc_unit_of_pcs = $_POST['boc_unit_of_pcs'] ?? null;
            $boc_panel_name_desc = $_POST['boc_panel_name_desc'] ?? null;
            $boc_section = $_POST['boc_section'] ?? null;
            $boc_remarks = $_POST['boc_remarks'] ?? null;
            $boc_item_qty = $_POST['boc_item_qty'] ?? null; // Direct user input for item qty

            // First, find or create the header
            $stmt = $pdo->prepare("
            SELECT id, boc_qty FROM item_boc_header 
            WHERE so_number = :so_number 
            AND boc_item_no = :item_number 
            AND boc_panel_name = :panel_name
        ");
            $stmt->execute([
                ':so_number' => $so_number,
                ':item_number' => $item_number,
                ':panel_name' => $panel_name
            ]);
            $header = $stmt->fetch(PDO::FETCH_ASSOC);

            // If no header exists, create one
            if (!$header) {
                $stmt = $pdo->prepare("
                INSERT INTO item_boc_header 
                (so_number, boc_item_no, boc_qty, boc_panel_name, boc_unit_of_pcs, boc_panel_name_desc) 
                VALUES (:so_number, :item_number, :item_quantity, :panel_name, :boc_unit_of_pcs, :boc_panel_name_desc)
            ");
                $stmt->execute([
                    ':so_number' => $so_number,
                    ':item_number' => $item_number,
                    ':item_quantity' => $item_quantity,
                    ':panel_name' => $panel_name,
                    ':boc_unit_of_pcs' => $boc_unit_of_pcs,
                    ':boc_panel_name_desc' => $boc_panel_name_desc
                ]);
                $header_id = $pdo->lastInsertId();
                $header_qty = $item_quantity;
            } else {
                $header_id = $header['id'];
                $header_qty = $header['boc_qty'];
            }

            // Insert or update body details
            $stmt = $pdo->prepare("
            INSERT INTO item_boc_body 
            (header_id, boc_type, boc_model, boc_ord_code, 
             boc_description, boc_brand, boc_item_qty, 
             boc_section, boc_remarks) 
            VALUES (:header_id, :type, :model, :ordering_code, 
                    :description, :brand, :boc_item_qty, 
                    :boc_section, :boc_remarks)
        ");
            $stmt->execute([
                ':header_id' => $header_id,
                ':type' => $type,
                ':model' => $model,
                ':ordering_code' => $ordering_code,
                ':description' => $description,
                ':brand' => $brand,
                ':boc_item_qty' => $boc_item_qty, // Direct user input
                ':boc_section' => $boc_section,
                ':boc_remarks' => $boc_remarks
            ]);

            // Update is_bocUpload status in item table
            $stmt = $pdo->prepare("
            UPDATE item 
            SET is_bocUpload = 'yes' 
            WHERE so_number = :so_number
        ");
            $stmt->execute([':so_number' => $so_number]);

            // Commit the transaction
            $pdo->commit();

            // Return success response
            echo json_encode([
                'status' => 'success',
                'message' => 'Item details saved successfully'
            ]);
        } catch (Exception $e) {
            // Rollback the transaction
            $pdo->rollBack();

            // Return error response
            echo json_encode([
                'status' => 'error',
                'message' => 'Error saving complete item: ' . $e->getMessage()
            ]);
        }
        exit;
    }




    // Handler to get existing Item # for a specific SO Number
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['get_existing_item_numbers'])) {
        try {
            $so_number = $_POST['so_number'];

            // Fetch existing Item # for the SO Number
            $stmt = $pdo->prepare("
            SELECT DISTINCT boc_item_no, boc_qty, boc_panel_name, boc_unit_of_pcs, boc_panel_name_desc
            FROM item_boc_header
            WHERE so_number = :so_number
        ");
            $stmt->execute([':so_number' => $so_number]);
            $existingItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Return the existing items
            echo json_encode([
                'status' => 'success',
                'items' => $existingItems
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }

    // Handler to get specific Item # details
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['get_item_details'])) {
        try {
            $so_number = $_POST['so_number'];
            $item_number = $_POST['item_number'];

            // Fetch specific Item # details
            $stmt = $pdo->prepare("
            SELECT boc_qty, boc_panel_name, boc_unit_of_pcs, boc_panel_name_desc
            FROM item_boc_header
            WHERE so_number = :so_number AND boc_item_no = :item_number
        ");
            $stmt->execute([
                ':so_number' => $so_number,
                ':item_number' => $item_number
            ]);
            $itemDetails = $stmt->fetch(PDO::FETCH_ASSOC);

            // Return the item details
            echo json_encode([
                'status' => 'success',
                'details' => $itemDetails
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }




    // Handler for saving new body items
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_new_body_items'])) {
        try {
            // Start a database transaction
            $pdo->beginTransaction();

            // Get the SO number and items from POST data
            $so_number = $_POST['so_number'];
            $newItems = json_decode($_POST['items'], true);

            // First, find or create the header
            $stmt = $pdo->prepare("
            SELECT id FROM item_boc_header 
            WHERE so_number = :so_number 
            AND boc_item_no = :item_number
        ");

            // Prepare insert statement for body
            $insertBodyStmt = $pdo->prepare("
            INSERT INTO item_boc_body 
            (header_id, boc_type, boc_model, boc_ord_code, 
             boc_description, boc_brand, boc_item_qty, 
             boc_section, boc_remarks) 
            VALUES (:header_id, :type, :model, :ord_code, 
                    :description, :brand, :boc_item_qty, 
                    :section, :remarks)
        ");

            // Process each new item
            foreach ($newItems as $item) {
                // Check if header exists for this item number
                $stmt->execute([
                    ':so_number' => $so_number,
                    ':item_number' => $item['boc_item_no']
                ]);
                $header = $stmt->fetch(PDO::FETCH_ASSOC);

                // If no header exists, create one
                if (!$header) {
                    $createHeaderStmt = $pdo->prepare("
                    INSERT INTO item_boc_header 
                    (so_number, boc_item_no, boc_qty, boc_panel_name) 
                    VALUES (:so_number, :item_number, :qty, :panel_name)
                ");
                    $createHeaderStmt->execute([
                        ':so_number' => $so_number,
                        ':item_number' => $item['boc_item_no'],
                        ':qty' => $item['boc_qty'],
                        ':panel_name' => $item['boc_panel_name']
                    ]);
                    $header_id = $pdo->lastInsertId();
                } else {
                    $header_id = $header['id'];
                }

                // Insert body item
                $insertBodyStmt->execute([
                    ':header_id' => $header_id,
                    ':type' => $item['boc_type'] ?? null,
                    ':model' => $item['boc_model'] ?? null,
                    ':ord_code' => $item['boc_ord_code'] ?? null,
                    ':description' => $item['boc_description'] ?? null,
                    ':brand' => $item['boc_brand'] ?? null,
                    ':boc_item_qty' => $item['boc_item_qty'] ?? null,
                    ':section' => $item['boc_section'] ?? null,
                    ':remarks' => $item['boc_remarks'] ?? null
                ]);
            }

            // Update is_bocUpload status
            $updateStatusStmt = $pdo->prepare("
            UPDATE item 
            SET is_bocUpload = 'yes' 
            WHERE so_number = :so_number
        ");
            $updateStatusStmt->execute([':so_number' => $so_number]);

            // Commit the transaction
            $pdo->commit();

            // Return success response
            echo json_encode([
                'status' => 'success',
                'message' => 'Items saved successfully'
            ]);
        } catch (Exception $e) {
            // Rollback the transaction
            $pdo->rollBack();

            // Return error response
            echo json_encode([
                'status' => 'error',
                'message' => 'Error saving items: ' . $e->getMessage()
            ]);
        }
        exit;
    }



    // Deleting items in AG Grid
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_items'])) {
        $itemsToDelete = json_decode($_POST['items'], true);
        $so_number = $_POST['so_number'];

        try {
            $pdo->beginTransaction();

            foreach ($itemsToDelete as $item) {
                // Get all header IDs for the SO number
                $stmt = $pdo->prepare("
                SELECT h.id 
                FROM item_boc_header h
                WHERE h.so_number = :so_number
            ");
                $stmt->execute([':so_number' => $so_number]);
                $headerIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

                // Delete matching records from item_boc_body
                foreach ($headerIds as $headerId) {
                    $stmt = $pdo->prepare("
                    DELETE FROM item_boc_body 
                    WHERE header_id = :header_id
                    AND boc_type = :type 
                    AND boc_model = :model 
                    AND boc_ord_code = :ord_code 
                    AND boc_description = :description 
                    AND boc_brand = :brand
                ");

                    $stmt->execute([
                        ':header_id' => $headerId,
                        ':type' => $item['type'],
                        ':model' => $item['model'],
                        ':ord_code' => $item['ord_code'],
                        ':description' => $item['description'],
                        ':brand' => $item['brand']
                    ]);
                }
            }

            $pdo->commit();
            echo json_encode(['status' => 'success', 'message' => 'Items deleted successfully']);
        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }





    // Function to update status to "Done" if all required fields are populated
    function updateStatusIfComplete($pdo, $so_number)
    {
        $stmt = $pdo->prepare("UPDATE item_boc_header 
                          SET status = 1 
                          WHERE so_number = :so_number 
                          AND prepared_by IS NOT NULL 
                          AND checked_by IS NOT NULL 
                          AND approved_by IS NOT NULL");

        $params = [
            'so_number' => $so_number
        ];

        $stmt->execute($params);
        $rowsAffected = $stmt->rowCount();

        if ($rowsAffected) {
            $stmt = $pdo->prepare("INSERT INTO material_master (so_number, material_id, source_type) 
                              SELECT :so_number, id, 'BOC' 
                              FROM item_boc_header 
                              WHERE so_number = :so_number");
            $stmt->execute($params);
        }

        return $rowsAffected;
    }






    // Handle the "Checked" form submission
    if (isset($_POST['submit_checked']) && isset($_POST['checked'])) {
        $checked = $_POST['checked'];
        $so_number = $_POST['so_number'];
        $userId = $_SESSION['id'];
        $staff = $_POST['staff'] ?? '';
        $batch = $_POST['batch'] ?? '';

        // Validate required fields
        if (
            empty($so_number) || $so_number === 'Select Sales Order' ||
            empty($staff) || $staff === 'Select Staff' ||
            empty($batch) || $batch === 'Select Batch'
        ) {
            $_SESSION['alert_type'] = 'error';
            $_SESSION['alert_message'] = 'Please select SO Number, Staff, and Batch.';
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }

        try {
            $pdo->beginTransaction();

            if ($checked == 'yes') {
                // Update headers for the selected staff and batch
                $stmt = $pdo->prepare("
                UPDATE item_boc_header h
                JOIN item_boc_body b ON h.id = b.header_id
                SET h.checked_by = :checked_by
                WHERE h.so_number = :so_number
                AND h.assigned_to = :staff_id
                AND b.batch = :batch
            ");
                $stmt->execute([
                    'checked_by' => $userId,
                    'so_number' => $so_number,
                    'staff_id' => $staff,
                    'batch' => $batch
                ]);

                // Update body items to 'Checked'
                $stmt = $pdo->prepare("
                UPDATE item_boc_body b
                JOIN item_boc_header h ON b.header_id = h.id
                SET b.general_remarks = '',
                    b.current_status = 2
                WHERE h.so_number = :so_number
                AND h.assigned_to = :staff_id
                AND b.batch = :batch
                AND b.current_status = 1
            ");
                $stmt->execute([
                    'so_number' => $so_number,
                    'staff_id' => $staff,
                    'batch' => $batch
                ]);

                // Check status completion
                $statusUpdated = updateStatusIfComplete($pdo, $so_number);
                $pdo->commit();

                $_SESSION['alert_message'] = "Items checked successfully." . ($statusUpdated ? " $statusUpdated items marked as Done." : "");

                $_SESSION['alert_type'] = 'success';
                $_SESSION['alert_message'] = "✅ Success! Items checked successfully.";
            } elseif ($checked == 'no') {
                $reason = $_POST['checked_reason'] ?? '';

                // Update general_remarks if reason provided
                if (!empty($reason)) {
                    $stmt = $pdo->prepare("
                    UPDATE item_boc_body b
                    JOIN item_boc_header h ON b.header_id = h.id
                    SET b.general_remarks = :reason
                    WHERE h.so_number = :so_number
                    AND h.assigned_to = :staff_id
                    AND b.batch = :batch
                    AND b.current_status = 1
                ");
                    $stmt->execute([
                        'reason' => $reason,
                        'so_number' => $so_number,
                        'staff_id' => $staff,
                        'batch' => $batch
                    ]);
                }

                // Revert status to 'Not Checked'
                $stmt = $pdo->prepare("
                UPDATE item_boc_body b
                JOIN item_boc_header h ON b.header_id = h.id
                SET b.current_status = 0
                WHERE h.so_number = :so_number
                AND h.assigned_to = :staff_id
                AND b.batch = :batch
                AND b.current_status = 1
            ");
                $stmt->execute([
                    'so_number' => $so_number,
                    'staff_id' => $staff,
                    'batch' => $batch
                ]);

                $pdo->commit();
                $_SESSION['alert_message'] = 'Items reverted to "Not Checked".';

                $_SESSION['alert_type'] = 'warning';
                $_SESSION['alert_message'] = "⚠️ Items are back to the Staff.";
            }
        } catch (PDOException $e) {
            $pdo->rollBack();
            $_SESSION['alert_type'] = 'error';
            $_SESSION['alert_message'] = 'Error: ' . $e->getMessage();
        }

        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    // Display alert messages at the top of your page if they exist
    if (isset($_SESSION['alert_type']) && isset($_SESSION['alert_message'])) {
        echo "<script>
        alert('" . addslashes($_SESSION['alert_message']) . "');
    </script>";

        // Clear the alert messages
        unset($_SESSION['alert_type']);
        unset($_SESSION['alert_message']);
    }





    // Handle the "Approved" form submission
    if (isset($_POST['submit_approved']) && isset($_POST['approved'])) {
        $approved = $_POST['approved'];
        $so_number = $_POST['so_number'];
        $userId = $_SESSION['id'];
        $staff = $_POST['staff'] ?? '';
        $batch = $_POST['batch'] ?? '';
        $reason = $_POST['approved_reason'] ?? '';

        // Validate required fields
        if (
            empty($so_number) || $so_number === 'Select Sales Order' ||
            empty($staff) || $staff === 'Select Staff' ||
            empty($batch) || $batch === 'Select Batch'
        ) {
            $_SESSION['alert_type'] = 'error';
            $_SESSION['alert_message'] = 'Please select SO Number, Staff, and Batch.';
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }

        try {
            $pdo->beginTransaction();

            if ($approved == 'yes') {
                // Update headers for the selected staff and batch
                $stmt = $pdo->prepare("
                UPDATE item_boc_header h
                JOIN item_boc_body b ON h.id = b.header_id
                SET h.approved_by = :approved_by,
                    b.current_status = 3  # Assuming 3 is approved status
                WHERE h.so_number = :so_number
                AND h.assigned_to = :staff_id
                AND b.batch = :batch
                AND b.current_status = 2  # Only approve checked items
            ");
                $stmt->execute([
                    'approved_by' => $userId,
                    'so_number' => $so_number,
                    'staff_id' => $staff,
                    'batch' => $batch
                ]);

                // Get affected rows count
                $rowsAffected = $stmt->rowCount();

                // Check status completion
                $statusUpdated = updateStatusIfComplete($pdo, $so_number);
                $pdo->commit();

                $_SESSION['alert_type'] = 'success';
                $_SESSION['alert_message'] = "✅ Approval successful";
            } elseif ($approved == 'no') {
                // Add reason if provided
                if (!empty($reason)) {
                    $stmt = $pdo->prepare("
                    UPDATE item_boc_body b
                    JOIN item_boc_header h ON b.header_id = h.id
                    SET b.general_remarks = CONCAT('Rejected: ', :reason)
                    WHERE h.so_number = :so_number
                    AND h.assigned_to = :staff_id
                    AND b.batch = :batch
                    AND b.current_status = 2
                ");
                    $stmt->execute([
                        'reason' => $reason,
                        'so_number' => $so_number,
                        'staff_id' => $staff,
                        'batch' => $batch
                    ]);
                }

                // Revert to checker status
                $stmt = $pdo->prepare("
                UPDATE item_boc_body b
                JOIN item_boc_header h ON b.header_id = h.id
                SET b.current_status = 1  # Revert to checked status
                WHERE h.so_number = :so_number
                AND h.assigned_to = :staff_id
                AND b.batch = :batch
                AND b.current_status = 2
            ");
                $stmt->execute([
                    'so_number' => $so_number,
                    'staff_id' => $staff,
                    'batch' => $batch
                ]);

                $rowsAffected = $stmt->rowCount();
                $pdo->commit();

                $_SESSION['alert_type'] = 'warning';
                $_SESSION['alert_message'] = "⚠️ Approval rejected. Back to Checker.";
            }
        } catch (PDOException $e) {
            $pdo->rollBack();
            $_SESSION['alert_type'] = 'error';
            $_SESSION['alert_message'] = "❌ Approval Error: " . $e->getMessage();
        }

        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    // Display alert messages at the top of your page if they exist
    if (isset($_SESSION['alert_type']) && isset($_SESSION['alert_message'])) {
        echo "<script>
        alert('" . addslashes($_SESSION['alert_message']) . "');
    </script>";

        // Clear the alert messages
        unset($_SESSION['alert_type']);
        unset($_SESSION['alert_message']);
    }





    // Create a new spreadsheet 
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['generate_excel'])) {

        // Get selected item IDs from POST
        $selectedItemIds = $_POST['selected_item_ids'] ?? [];

        // Function to convert column number to letter
        function columnLetter($n)
        {
            $result = '';
            while ($n > 0) {
                $remainder = ($n - 1) % 26;
                $result = chr(65 + $remainder) . $result;
                $n = floor(($n - 1) / 26);
            }
            return $result;
        }

        // Get the selected SO number
        $so_number = $_POST['so_number'];

        // Create a new spreadsheet object
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Remove gridlines
        $spreadsheet->getActiveSheet()->setShowGridLines(false);

        // Set the values in specific cells
        $sheet->getStyle('E1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('E1', 'FUJI-HAYA ELECTRIC CORP. PHIL.');
        $sheet->getStyle('E1')->getFont()->setSize(18);
        $sheet->getStyle('E1')->getFont()->setBold(true);

        $sheet->getStyle('E2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('E2', 'Canlubang, Laguna');
        $sheet->getStyle('E2')->getFont()->setItalic(true);
        $sheet->getStyle('E2')->getFont()->setSize(12);

        $sheet->getStyle('E3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('E3', 'Bill of Components');
        $sheet->getStyle('E3')->getFont()->setBold(true);
        $sheet->getStyle('E3')->getFont()->setSize(14);

        // Fetch SO details
        $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM so_number WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $soDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        // Populate SO details
        $sheet->setCellValue('B5', $soDetails['cust_name']);
        $sheet->setCellValue('B6', $soDetails['prject_name']);
        $sheet->setCellValue('B7', $so_number);

        $sheet->setCellValue('A5', 'Customer:');
        $sheet->getStyle('A5')->getFont()->setBold(true);
        $sheet->setCellValue('A6', 'Project:');
        $sheet->getStyle('A6')->getFont()->setBold(true);
        $sheet->setCellValue('A7', 'S.O.:');
        $sheet->getStyle('A7')->getFont()->setBold(true);
        $sheet->setCellValue('A8', 'Landed Cost:');
        $sheet->getStyle('A8')->getFont()->setBold(true);
        $sheet->setCellValue('A9', 'Ref Boc:');
        $sheet->getStyle('A9')->getFont()->setBold(true);
        $sheet->setCellValue('M5', 'Prepared by:');
        $sheet->getStyle('M5')->getFont()->setBold(true)->setName('Arial');
        $stmt = $pdo->prepare("SELECT prepared_by FROM item_boc_header WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $preparedBy = $stmt->fetch(PDO::FETCH_COLUMN);
        $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $preparedBy]);
        $checker = $stmt->fetch(PDO::FETCH_ASSOC);
        $sheet->setCellValue('N5', $checker['fullname']);
        $sheet->getStyle('N5')->getFont()->setName('Arial');
        $sheet->setCellValue('M6', 'Checked by:');
        $sheet->getStyle('M6')->getFont()->setBold(true)->setName('Arial');
        $stmt = $pdo->prepare("SELECT checked_by FROM item_boc_header WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $checkedBy = $stmt->fetch(PDO::FETCH_COLUMN);
        $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $checkedBy]);
        $checker = $stmt->fetch(PDO::FETCH_ASSOC);
        $sheet->setCellValue('N6', $checker['fullname']);
        $sheet->getStyle('N6')->getFont()->setName('Arial');
        $sheet->setCellValue('M7', 'Approved by:');
        $sheet->getStyle('M7')->getFont()->setBold(true)->setName('Arial');
        $stmt = $pdo->prepare("SELECT approved_by FROM item_boc_header WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $approvedBy = $stmt->fetch(PDO::FETCH_COLUMN);
        $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $approvedBy]);
        $checker = $stmt->fetch(PDO::FETCH_ASSOC);
        $sheet->setCellValue('N7', $checker['fullname']);
        $sheet->getStyle('N7')->getFont()->setName('Arial');

        // Prepare table headers
        $sheet->mergeCells('A10:A12');
        $sheet->setCellValue('A10', 'NO.');
        $sheet->getStyle('A10')->getFont()->setBold(true);
        $sheet->getStyle('A10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('B10:B12');
        $sheet->setCellValue('B10', 'TYPE');
        $sheet->getStyle('B10')->getFont()->setBold(true);
        $sheet->getStyle('B10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('C10:C12');
        $sheet->setCellValue('C10', 'MODEL');
        $sheet->getStyle('C10')->getFont()->setBold(true);
        $sheet->getStyle('C10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('D10:D12');
        $sheet->setCellValue('D10', 'DESCRIPTION');
        $sheet->getStyle('D10')->getFont()->setBold(true);
        $sheet->getStyle('D10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('D10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('E10:E12');
        $sheet->setCellValue('E10', 'BRAND');
        $sheet->getStyle('E10')->getFont()->setBold(true);
        $sheet->getStyle('E10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('F10', 'ITEM #');
        $sheet->getStyle('F10')->getFont()->setBold(true);
        $sheet->getStyle('F10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('F11', 'QTY');
        $sheet->getStyle('F11')->getFont()->setBold(true);
        $sheet->getStyle('F11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('F12', 'TOTAL');
        $sheet->getStyle('F12')->getFont()->setBold(true);
        $sheet->getStyle('F12')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F12')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F12')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('daeef3');




        // First, find the unique groups of items based on the selected IDs
        $stmt = $pdo->prepare("
        SELECT DISTINCT 
            h.so_number,
            b.boc_type, 
            b.boc_model, 
            b.boc_ord_code, 
            b.boc_description, 
            b.boc_brand
        FROM item_boc_body b
        JOIN item_boc_header h ON h.id = b.header_id
        WHERE b.id IN (" . implode(',', array_map('intval', $selectedItemIds)) . ")
    ");
        $stmt->execute();
        $uniqueGroups = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Prepare to collect all item IDs for these groups
        $groupItemIds = [];

        // Find all item IDs that belong to these groups
        foreach ($uniqueGroups as $group) {
            $stmt = $pdo->prepare("
            SELECT b.id
            FROM item_boc_body b
            JOIN item_boc_header h ON h.id = b.header_id
            WHERE h.so_number = :so_number
            AND b.boc_type = :type
            AND b.boc_model = :model
            AND b.boc_ord_code = :ord_code
            AND b.boc_description = :description
            AND b.boc_brand = :brand
        ");
            $stmt->execute([
                ':so_number' => $group['so_number'],
                ':type' => $group['boc_type'],
                ':model' => $group['boc_model'],
                ':ord_code' => $group['boc_ord_code'],
                ':description' => $group['boc_description'],
                ':brand' => $group['boc_brand']
            ]);
            $groupItemIds = array_merge($groupItemIds, $stmt->fetchAll(PDO::FETCH_COLUMN));
        }

        // Remove duplicates and convert to integers
        $groupItemIds = array_map('intval', array_unique($groupItemIds));


        // Get user's role from the database
        $userId = $_SESSION['id'];
        $stmt = $pdo->prepare("SELECT role_id FROM user WHERE user_id = ?");
        $stmt->execute([$userId]);
        $userRole = $stmt->fetch(PDO::FETCH_ASSOC);
        $role_id = $userRole['role_id'] ?? 0; // Default to 0 if not found

        // fetch all items for these groups
        $sql = "
            SELECT h.*, b.* 
            FROM item_boc_header h
            JOIN item_boc_body b ON h.id = b.header_id
            WHERE b.id IN (" . implode(',', $groupItemIds) . ")
        ";

        // assignment filter only if NOT role 3
        if ($role_id != 3) {
            $sql .= " AND h.assigned_to = :user_id";
        }

        // exclusion clauses
        $sql .= "
        AND b.boc_type NOT IN (
            SELECT UPPER(TRIM(exclude_type)) 
            FROM boc_exclude_type
        )
        AND b.boc_brand NOT IN (
            SELECT UPPER(TRIM(exclude_brand)) 
            FROM boc_exclude_brand
        )
        ORDER BY b.boc_type, b.boc_description
    ";

        // Prepare and execute
        $stmt = $pdo->prepare($sql);
        $params = [];

        if ($role_id != 3) {
            $params['user_id'] = $userId;
        }

        $stmt->execute($params);
        $bocData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$bocData) {
            $bocData = [];
        }

        // Remove text within parentheses that contains "in lieu"
        function cleanDescription($description)
        {
            $description = preg_replace('/\s*\(.*in\s+lieu.*\)/i', '', $description);
            return trim($description);
        }

        // Organize data with corrected field references
        $matrix = [];
        $itemNumbers = [];
        $panelNames = [];
        $itemQtyMap = [];
        $panelNameMap = [];

        foreach ($bocData as $row) {
            // Create a unique key for grouping
            $key = $row['boc_type'] . '|' .
                $row['boc_model'] . '|' .
                $row['boc_ord_code'] . '|' .
                cleanDescription($row['boc_description']) . '|' .
                $row['boc_brand'];

            // Track unique item numbers
            if (!in_array($row['boc_item_no'], $itemNumbers)) {
                $itemNumbers[] = $row['boc_item_no'];
                $itemQtyMap[$row['boc_item_no']] = $row['boc_qty'];
                $panelNameMap[$row['boc_item_no']] = $row['boc_panel_name'];
            }

            // Initialize matrix entry if not exists
            if (!isset($matrix[$key])) {
                $matrix[$key] = [
                    'type' => $row['boc_type'],
                    'model' => $row['boc_model'],
                    'ord_code' => $row['boc_ord_code'],
                    'description' => cleanDescription($row['boc_description']),
                    'brand' => $row['boc_brand'],
                    'items' => [],
                    'panels' => []
                ];
            }

            // Create a unique key for this item and panel combination
            $itemPanelKey = $row['boc_item_no'] . '|' . $row['boc_panel_name'];

            // Group items with same attributes and sum their quantities
            if (!isset($matrix[$key]['items'][$itemPanelKey])) {
                $matrix[$key]['items'][$itemPanelKey] = [
                    'item_no' => $row['boc_item_no'],
                    'qty' => $row['boc_qty'],
                    'panel' => $row['boc_panel_name'],
                    'initial_qty' => $row['boc_item_qty']
                ];
            } else {
                // Add to existing initial quantity
                $matrix[$key]['items'][$itemPanelKey]['initial_qty'] += $row['boc_item_qty'];
            }

            // Calculate final quantity after grouping
            $calculatedQty = $matrix[$key]['items'][$itemPanelKey]['initial_qty'] *
                $matrix[$key]['items'][$itemPanelKey]['qty'];

            // Update calculated quantity
            $matrix[$key]['items'][$itemPanelKey]['calculated_qty'] = $calculatedQty;

            // Update panel totals
            $matrix[$key]['panels'][$row['boc_panel_name']] = $calculatedQty;
        }

        // Sort item numbers numerically
        usort($itemNumbers, function ($a, $b) {
            return intval($a) - intval($b);
        });

        // Get panel names in the correct order based on item numbers
        // $finalPanelNames = [];
        // foreach ($itemNumbers as $itemNo) {
        //     if (!in_array($panelNameMap[$itemNo], $finalPanelNames)) {
        //         $finalPanelNames[] = $panelNameMap[$itemNo];
        //     }
        // }

        // Sort item numbers based on their numeric value
        usort($itemNumbers, function ($a, $b) {
            return intval($a) - intval($b);
        });

        // Define the custom type order
        $typeOrder = ['VCB', 'ACB', 'MCCB', 'MCB'];

        // Sort matrix by type in ascending order
        usort($matrix, function ($a, $b) use ($typeOrder) {
            // Check if both types are in the custom order
            $aIndex = array_search($a['type'], $typeOrder);
            $bIndex = array_search($b['type'], $typeOrder);

            // If both types are in the custom order
            if ($aIndex !== false && $bIndex !== false) {
                return $aIndex - $bIndex;
            }

            // If only one type is in the custom order
            if ($aIndex !== false)
                return -1;
            if ($bIndex !== false)
                return 1;

            // If neither type is in the custom order, sort alphabetically
            return strcmp($a['type'], $b['type']);
        });

        // When populating item numbers and panel names, use the sorted maps
        // $finalItemNumbers = [];
        // $finalPanelNames = [];

        foreach ($itemNumbers as $itemNo) {
            $finalItemNumbers[] = $itemNo;
            $finalPanelNames[] = $panelNameMap[$itemNo];
        }

        // Replace original arrays with sorted versions
        $itemNumbers = $finalItemNumbers;
        $panelNames = $finalPanelNames;

        // Table Headers
        $sheet->setCellValue('A10', 'NO.')->mergeCells('A10:A12');
        $sheet->setCellValue('B10', 'TYPE')->mergeCells('B10:B12');
        $sheet->setCellValue('C10', 'MODEL')->mergeCells('C10:C12');
        $sheet->setCellValue('D10', 'ORDERING CODE')->mergeCells('D10:D12');
        $sheet->setCellValue('E10', 'DESCRIPTION')->mergeCells('E10:E12');
        $sheet->setCellValue('F10', 'BRAND')->mergeCells('F10:F12');
        $sheet->getStyle('F10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->setCellValue('G10', 'ITEM #');
        $sheet->setCellValue('G11', 'QTY');
        $sheet->setCellValue('G12', 'TOTAL')->getStyle('G12')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('daeef3');


        // Panel Name
        $colIndex3 = 8; // Start from column G12
        foreach ($panelNames as $panel) {
            $col = columnLetter($colIndex3);
            $sheet->setCellValue($col . '12', $panel);
            $sheet->getStyle($col . '12')->getAlignment()->setTextRotation(90);
            $sheet->getStyle($col . '12')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($col . '12')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $colIndex3++;
        }

        // Prepare Item # Horizontally
        $colIndex = 8; // Start from column G
        foreach ($itemNumbers as $itemNumber) {
            $col = columnLetter($colIndex);
            $sheet->setCellValue($col . '10', $itemNumber);
            $sheet->getStyle($col . '10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $colIndex++;
        }

        // Qty. Horizontally
        // Reset column index for Qty
        $colIndex = 8; // Start from column G again
        foreach ($itemNumbers as $itemNumber) {
            $col = columnLetter($colIndex);
            $qty = $itemQtyMap[$itemNumber] ?? '-';
            $sheet->setCellValue($col . '11', $qty);
            $sheet->getStyle($col . '11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $colIndex++;
        }

        // foreach ($qtyData as $qtyRow) {
        //     $col = chr(64 + $colIndex);
        //     $sheet->setCellValue($col . '11', $qtyRow['boc_qty']);
        //     $sheet->getStyle($col . '11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        //     $colIndex++;
        // }

        // Remarks
        $remarksCol = columnLetter($colIndex3);
        $sheet->mergeCells($remarksCol . '10:' . $remarksCol . '12');
        $sheet->setCellValue($remarksCol . '10', 'REMARKS');
        $sheet->getStyle($remarksCol . '10')->getFont()->setBold(true);
        $sheet->getStyle($remarksCol . '10')->getAlignment()->setTextRotation(90);
        $sheet->getStyle($remarksCol . '10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($remarksCol . '10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);



        // Fill Data value into Table
        $rowIndex = 13; // Start from row 13
        $no = 1;
        foreach ($matrix as $item) {
            // Set the values in the main table
            $sheet->setCellValue('A' . $rowIndex, $no++);
            $sheet->getStyle('A' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->setCellValue('B' . $rowIndex, $item['type']);
            $sheet->getStyle('B' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->setCellValue('C' . $rowIndex, $item['model']);
            $sheet->getStyle('C' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('C' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getColumnDimension('C')->setAutoSize(true);
            $sheet->setCellValue('D' . $rowIndex, $item['ord_code']);
            $sheet->getStyle('D' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('D' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            // $sheet->getColumnDimension('D')->setAutoSize(true);
            $sheet->setCellValue('E' . $rowIndex, $item['description']);
            $sheet->getStyle('E' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('E' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            // $sheet->getColumnDimension('E')->setAutoSize(true);
            $sheet->getStyle('E' . $rowIndex)->getAlignment()->setWrapText(true);
            $sheet->setCellValue('F' . $rowIndex, $item['brand']);
            $sheet->getStyle('F' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('F' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getColumnDimension('F')->setAutoSize(true);


          
            // hold the row sum for Total calculation
            $rowSum = 0;

            $colIndex = 8; // Start from column 8 (H)
            foreach ($panelNames as $panel) {
                $col = columnLetter($colIndex); // Convert column number to letter (H, I J,...)

                $value = $item['panels'][$panel] ?? '';

                // Ensure $value is numeric before summing it
                $numericValue = is_numeric($value) ? floatval($value) : 0;

                $sheet->setCellValue($col . $rowIndex, $value);
                $sheet->getStyle($col . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($col . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $rowSum += $numericValue;  // Add the numeric value to rowSum

                $colIndex++;
            }


            // Sum of the matrix per row
            $sheet->setCellValue('G' . $rowIndex, $rowSum); // Total column is in G
            $sheet->getStyle('G' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('G' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('G' . $rowIndex)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('daeef3');

            // Add empty Remarks column
            $sheet->setCellValue($remarksCol . $rowIndex, ''); // Empty remarks cell

            $rowIndex++;
        }


        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(50);
        $sheet->getColumnDimension('F')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(15);

        $sheet->getColumnDimension('M')->setWidth(15);

        // Apply borders to the entire range
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'], // Black color
                ],
            ],
        ];

        // Apply the border style to the entire range from A10 to the last column used
        $lastColumn = $remarksCol;
        $sheet->getStyle('A10:' . $lastColumn . ($rowIndex - 1))->applyFromArray($styleArray);


        // Freeze panes for the first 12 rows
        $sheet->freezePane('G13');
        // $sheet->freezePane('G2');

        // Set the header to force download of the Excel file with dynamic filename
        $filename = $so_number . '_bill_of_components.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');

        ob_clean();
        flush();

        // Write the Excel file to the output stream
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }






    // Addendum Spreadsheet
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['generate_addendum'])) {

        // Get selected item IDs from POST
        $selectedItemIds = $_POST['selected_item_ids'] ?? [];

        // Function to convert column number to letter
        function columnLetter($n)
        {
            $result = '';
            while ($n > 0) {
                $remainder = ($n - 1) % 26;
                $result = chr(65 + $remainder) . $result;
                $n = floor(($n - 1) / 26);
            }
            return $result;
        }

        // Get the selected SO number
        $so_number = $_POST['so_number'];

        // Find the unique groups of selected items
        $stmt = $pdo->prepare("
        SELECT DISTINCT 
            h.so_number,
            b.boc_type, 
            b.boc_model, 
            b.boc_ord_code, 
            b.boc_description, 
            b.boc_brand
        FROM item_boc_body b
        JOIN item_boc_header h ON h.id = b.header_id
        WHERE b.id IN (" . implode(',', array_map('intval', $selectedItemIds)) . ")
    ");
        $stmt->execute();
        $uniqueGroups = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Collect all item IDs in these groups
        $groupItemIds = [];
        foreach ($uniqueGroups as $group) {
            $stmt = $pdo->prepare("
            SELECT b.id
            FROM item_boc_body b
            JOIN item_boc_header h ON h.id = b.header_id
            WHERE h.so_number = :so_number
            AND b.boc_type = :type
            AND b.boc_model = :model
            AND b.boc_ord_code = :ord_code
            AND b.boc_description = :description
            AND b.boc_brand = :brand
        ");
            $stmt->execute([
                ':so_number' => $group['so_number'],
                ':type' => $group['boc_type'],
                ':model' => $group['boc_model'],
                ':ord_code' => $group['boc_ord_code'],
                ':description' => $group['boc_description'],
                ':brand' => $group['boc_brand']
            ]);
            $groupItemIds = array_merge($groupItemIds, $stmt->fetchAll(PDO::FETCH_COLUMN));
        }

        $groupItemIds = array_map('intval', array_unique($groupItemIds));

        if (empty($groupItemIds)) {
            exit('No items selected or found in the groups.');
        }

        // Create a new spreadsheet object
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Remove gridlines
        $spreadsheet->getActiveSheet()->setShowGridLines(false);

        // Set the values in specific cells
        $sheet->getStyle('E1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('E1', 'FUJI-HAYA ELECTRIC CORP. PHILS.');
        $sheet->getStyle('E1')->getFont()->setSize(18);
        $sheet->getStyle('E1')->getFont()->setBold(true);

        $sheet->getStyle('E2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('E2', 'Canlubang, Laguna');
        $sheet->getStyle('E2')->getFont()->setItalic(true);
        $sheet->getStyle('E2')->getFont()->setSize(12);

        $sheet->getStyle('E3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('E3', 'Bill of Components');
        $sheet->getStyle('E3')->getFont()->setBold(true);
        $sheet->getStyle('E3')->getFont()->setSize(14);

        // Fetch SO details
        $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM so_number WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $soDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        // Populate SO details
        $sheet->setCellValue('B4', $soDetails['cust_name']);
        $sheet->setCellValue('B5', $soDetails['prject_name']);
        $sheet->setCellValue('B6', $so_number);
        $sheet->setCellValue('B7', date('F j, Y'));

        $sheet->setCellValue('A4', 'Customer:');
        $sheet->getStyle('A4')->getFont()->setBold(true)->setName('Arial');
        $sheet->setCellValue('A5', 'Project:');
        $sheet->getStyle('A5')->getFont()->setBold(true)->setName('Arial');
        $sheet->setCellValue('A6', 'S.O.:');
        $sheet->getStyle('A6')->getFont()->setBold(true)->setName('Arial');
        $sheet->setCellValue('A7', 'Date:');
        $sheet->getStyle('A7')->getFont()->setBold(true)->setName('Arial');
        $sheet->setCellValue('A8', 'Landed Cost:');
        $sheet->getStyle('A8')->getFont()->setBold(true)->setName('Arial');
        $sheet->setCellValue('A9', 'Reference #:');
        $sheet->getStyle('A9')->getFont()->setBold(true)->setName('Arial');
        $sheet->setCellValue('M5', 'Prepared by:');
        $sheet->getStyle('M5')->getFont()->setBold(true)->setName('Arial');
        $stmt = $pdo->prepare("SELECT prepared_by FROM item_boc_header WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $preparedBy = $stmt->fetch(PDO::FETCH_COLUMN);
        $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $preparedBy]);
        $checker = $stmt->fetch(PDO::FETCH_ASSOC);
        $sheet->setCellValue('N5', $checker['fullname']);
        $sheet->getStyle('N5')->getFont()->setName('Arial');
        $sheet->setCellValue('M6', 'Checked by:');
        $sheet->getStyle('M6')->getFont()->setBold(true)->setName('Arial');
        $stmt = $pdo->prepare("SELECT checked_by FROM item_boc_header WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $checkedBy = $stmt->fetch(PDO::FETCH_COLUMN);
        $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $checkedBy]);
        $checker = $stmt->fetch(PDO::FETCH_ASSOC);
        $sheet->setCellValue('N6', $checker['fullname']);
        $sheet->getStyle('N6')->getFont()->setName('Arial');
        $sheet->setCellValue('M7', 'Approved by:');
        $sheet->getStyle('M7')->getFont()->setBold(true)->setName('Arial');
        $stmt = $pdo->prepare("SELECT approved_by FROM item_boc_header WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $approvedBy = $stmt->fetch(PDO::FETCH_COLUMN);
        $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $approvedBy]);
        $checker = $stmt->fetch(PDO::FETCH_ASSOC);
        $sheet->setCellValue('N7', $checker['fullname']);
        $sheet->getStyle('N7')->getFont()->setName('Arial');

        // Prepare table headers
        $sheet->mergeCells('A10:A12');
        $sheet->setCellValue('A10', 'NO.');
        $sheet->getStyle('A10')->getFont()->setBold(true);
        $sheet->getStyle('A10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('B10:B12');
        $sheet->setCellValue('B10', 'SYMBOL');
        $sheet->getStyle('B10')->getFont()->setBold(true);
        $sheet->getStyle('B10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('C10:C12');
        $sheet->setCellValue('C10', 'ORDERING CODE');
        $sheet->getStyle('C10')->getFont()->setBold(true);
        $sheet->getStyle('C10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('D10:D12');
        $sheet->setCellValue('D10', 'DESCRIPTION');
        $sheet->getStyle('D10')->getFont()->setBold(true);
        $sheet->getStyle('D10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('D10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('E10:E12');
        $sheet->setCellValue('E10', 'BRAND');
        $sheet->getStyle('E10')->getFont()->setBold(true);
        $sheet->getStyle('E10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('F10:F12');
        $sheet->setCellValue('F10', 'ADDITIVE/DEDUCTIVE');
        $sheet->getStyle('F10')->getFont()->setBold(true);
        $sheet->getStyle('F10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('G10:G12');
        $sheet->setCellValue('G10', 'TOTAL (NEW)');
        $sheet->getStyle('G10')->getFont()->setBold(true);
        $sheet->getStyle('G10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('H10');
        $sheet->setCellValue('H10', 'ITEM #');
        $sheet->getStyle('H10')->getFont()->setBold(true);
        $sheet->getStyle('H10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('H10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('H11');
        $sheet->setCellValue('H11', 'QTY');
        $sheet->getStyle('H11')->getFont()->setBold(true);
        $sheet->getStyle('H11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('H11')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('H12');
        $sheet->setCellValue('H12', 'TOTAL (OLD)');
        $sheet->getStyle('H12')->getFont()->setBold(true);
        $sheet->getStyle('H12')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('H12')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('H12')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('daeef3');



        // Get user's role from the database
        $userId = $_SESSION['id'];
        $stmt = $pdo->prepare("SELECT role_id FROM user WHERE user_id = ?");
        $stmt->execute([$userId]);
        $userRole = $stmt->fetch(PDO::FETCH_ASSOC);
        $role_id = $userRole['role_id'] ?? 0; // Default to 0 if not found


        // Get data for the addendum items
        $sql = "
            SELECT h.*, b.*,
            (b.boc_item_qty * h.boc_qty) as calculated_qty
            FROM item_boc_header h
            JOIN item_boc_body b ON h.id = b.header_id
            WHERE b.id IN (" . implode(',', $groupItemIds) . ")
        ";

        // assignment filter only if NOT role 3
        if ($role_id != 3) {
            $sql .= " AND h.assigned_to = :user_id";
        }

        // exclusion clauses
        $sql .= "
        AND b.boc_type NOT IN (
            SELECT UPPER(TRIM(exclude_type)) 
            FROM boc_exclude_type
        )
        AND b.boc_brand NOT IN (
            SELECT UPPER(TRIM(exclude_brand)) 
            FROM boc_exclude_brand
        )
        ORDER BY b.boc_type, b.boc_description
    ";

        // Prepare and execute
        $stmt = $pdo->prepare($sql);
        $params = [];

        if ($role_id != 3) {
            $params['user_id'] = $userId;
        }

        $stmt->execute($params);
        $allItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$allItems) {
            $allItems = [];
        }

        // Get the latest addendum records
        $addendumQuery = "
        SELECT bad.*
        FROM boc_add_deduc bad
        INNER JOIN (
            SELECT boc_body_id, MAX(id) as max_id
            FROM boc_add_deduc
            GROUP BY boc_body_id
        ) latest ON bad.id = latest.max_id
        WHERE bad.boc_header_id IN (
            SELECT id FROM item_boc_header WHERE so_number = :so_number
        )
        AND bad.boc_body_id IN (" . implode(',', $groupItemIds) . ")
    ";
        $stmt = $pdo->prepare($addendumQuery);
        $stmt->execute(['so_number' => $so_number]);
        $latestAddendums = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Map the addendum data by body_id for easy access
        $addendumMap = [];
        foreach ($latestAddendums as $addendum) {
            $addendumMap[$addendum['boc_body_id']] = $addendum;
        }

        // Organize data similar to the client-side rendering
        $matrix = [];
        $itemsWithValues = []; // Track items that have values

        foreach ($allItems as $item) {
            if ($item['calculated_qty'] > 0) {
                $itemsWithValues[] = $item['boc_item_no'];
            }
        }
        $itemsWithValues = array_unique($itemsWithValues);

        // Sort item numbers and generate columns
        usort($itemsWithValues, function ($a, $b) {
            return intval($a) - intval($b);
        });

        foreach ($allItems as $item) {
            $key = $item['boc_type'] . '|' .
                $item['boc_model'] . '|' .
                $item['boc_ord_code'] . '|' .
                $item['boc_description'] . '|' .
                $item['boc_brand'];

            if (!isset($matrix[$key])) {
                $matrix[$key] = [
                    'id' => $item['id'],
                    'type' => $item['boc_type'],
                    'model' => $item['boc_model'],
                    'ord_code' => $item['boc_ord_code'],
                    'description' => $item['boc_description'],
                    'brand' => $item['boc_brand'],
                    'items' => [],
                    'panels' => []
                ];
            }

            $itemPanelKey = $item['boc_item_no'] . '|' . $item['boc_panel_name'];

            if (!isset($matrix[$key]['items'][$itemPanelKey])) {
                $matrix[$key]['items'][$itemPanelKey] = [
                    'item_no' => $item['boc_item_no'],
                    'qty' => $item['boc_qty'],
                    'panel' => $item['boc_panel_name'],
                    'initial_qty' => $item['calculated_qty'] / $item['boc_qty'],
                    'calculated_qty' => $item['calculated_qty'],
                    'grouped_items' => [$item]
                ];

                // Store the original quantity from latest addendum if available
                if (isset($addendumMap[$item['id']])) {
                    $matrix[$key]['items'][$itemPanelKey]['orig_qty'] = $addendumMap[$item['id']]['boc_orig_qty'];
                    $matrix[$key]['items'][$itemPanelKey]['diff_qty'] = $addendumMap[$item['id']]['boc_dif_qty'];
                } else {
                    $matrix[$key]['items'][$itemPanelKey]['orig_qty'] = $item['calculated_qty'] / $item['boc_qty'];
                    $matrix[$key]['items'][$itemPanelKey]['diff_qty'] = 0;
                }

                // If this item has a calculated quantity, add it to our tracking array
                if ($item['calculated_qty'] > 0) {
                    if (!in_array($item['boc_item_no'], $itemsWithValues)) {
                        $itemsWithValues[] = $item['boc_item_no'];
                    }
                }
            } else {
                $matrix[$key]['items'][$itemPanelKey]['initial_qty'] += $item['calculated_qty'] / $item['boc_qty'];
                $matrix[$key]['items'][$itemPanelKey]['calculated_qty'] += $item['calculated_qty'];
                $matrix[$key]['items'][$itemPanelKey]['grouped_items'][] = $item;

                if (isset($addendumMap[$item['id']])) {
                    $matrix[$key]['items'][$itemPanelKey]['orig_qty'] =
                        ($matrix[$key]['items'][$itemPanelKey]['orig_qty'] ?? 0) + $addendumMap[$item['id']]['boc_orig_qty'];
                    $matrix[$key]['items'][$itemPanelKey]['diff_qty'] =
                        ($matrix[$key]['items'][$itemPanelKey]['diff_qty'] ?? 0) + $addendumMap[$item['id']]['boc_dif_qty'];
                } else {
                    $matrix[$key]['items'][$itemPanelKey]['orig_qty'] =
                        ($matrix[$key]['items'][$itemPanelKey]['orig_qty'] ?? 0) + $item['calculated_qty'] / $item['boc_qty'];
                }

                // If this item has a calculated quantity, add it to our tracking array
                if ($item['calculated_qty'] > 0) {
                    if (!in_array($item['boc_item_no'], $itemsWithValues)) {
                        $itemsWithValues[] = $item['boc_item_no'];
                    }
                }
            }

            $matrix[$key]['panels'][$item['boc_panel_name']] =
                $matrix[$key]['items'][$itemPanelKey]['calculated_qty'];
        }

        // Sort the items with values to maintain original order
        $itemNumbersWithQty = [];
        $panelNames = [];

        // Get all item numbers and panel names for those with values
        foreach ($allItems as $item) {
            if (in_array($item['boc_item_no'], $itemsWithValues)) {
                if (!in_array($item['boc_item_no'], $itemNumbersWithQty)) {
                    $itemNumbersWithQty[] = $item['boc_item_no'];
                }
                if (!in_array($item['boc_panel_name'], $panelNames) && !empty($item['boc_panel_name'])) {
                    $panelNames[] = $item['boc_panel_name'];
                }
            }
        }

        // Sort item numbers numerically
        usort($itemNumbersWithQty, function ($a, $b) {
            // Extract numeric parts from item numbers
            preg_match('/(\d+)/', $a, $aMatches);
            preg_match('/(\d+)/', $b, $bMatches);

            // If both have numeric parts, compare them as integers
            if (!empty($aMatches) && !empty($bMatches)) {
                return intval($aMatches[0]) - intval($bMatches[0]);
            }

            // If only one has a numeric part or no numeric parts found, use string comparison
            return strcmp($a, $b);
        });

        // Add item number headers (dynamic columns) - only for items with values
        $colIndex = 9; // Start from column I (after the fixed columns)
        $itemColMap = []; // Map item numbers to column letters

        foreach ($itemNumbersWithQty as $itemNo) {
            $colLetter = columnLetter($colIndex);
            $itemColMap[$itemNo] = $colLetter;

            // Set item number
            $sheet->setCellValue($colLetter . '10', $itemNo);
            $sheet->getStyle($colLetter . '10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($colLetter . '10')->getFont()->setBold(true);

            // Get item quantity
            $stmt = $pdo->prepare("
            SELECT DISTINCT boc_qty 
            FROM item_boc_header 
            WHERE so_number = :so_number AND boc_item_no = :item_no
        ");
            $stmt->execute(['so_number' => $so_number, 'item_no' => $itemNo]);
            $qtyResult = $stmt->fetch(PDO::FETCH_ASSOC);
            $qty = $qtyResult ? $qtyResult['boc_qty'] : '-';

            // Set quantity
            $sheet->setCellValue($colLetter . '11', $qty);
            $sheet->getStyle($colLetter . '11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($colLetter . '11')->getFont()->setBold(true);

            // Find panel name for this item
            $stmt = $pdo->prepare("
            SELECT DISTINCT boc_panel_name 
            FROM item_boc_body b
            JOIN item_boc_header h ON b.header_id = h.id
            WHERE h.so_number = :so_number AND h.boc_item_no = :item_no
        ");
            $stmt->execute(['so_number' => $so_number, 'item_no' => $itemNo]);
            $panelResult = $stmt->fetch(PDO::FETCH_ASSOC);
            $panelName = $panelResult ? $panelResult['boc_panel_name'] : '';

            // Set panel name
            $sheet->setCellValue($colLetter . '12', $panelName);
            $sheet->getStyle($colLetter . '12')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($colLetter . '12')->getFont()->setBold(true);
            $sheet->getStyle($colLetter . '12')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet->getStyle($colLetter . '12')->getAlignment()->setTextRotation(90);

            $colIndex++;
        }

        // Sort rows by type (like in the table)
        $sortedMatrix = $matrix;
        uasort($sortedMatrix, function ($a, $b) {
            $typeOrder = ['VCB', 'ACB', 'MCCB', 'MCB'];
            $aIndex = array_search($a['type'], $typeOrder);
            $bIndex = array_search($b['type'], $typeOrder);

            if ($aIndex !== false && $bIndex !== false)
                return $aIndex - $bIndex;
            if ($aIndex !== false)
                return -1;
            if ($bIndex !== false)
                return 1;
            return strcmp($a['type'], $b['type']);
        });

        // Populate the spreadsheet with data
        $rowNum = 13; // Start row for data
        $rowCount = 1; // Counter for NO. column

        foreach ($sortedMatrix as $item) {
            // Calculate row totals
            $rowTotal = array_reduce(array_values($item['items']), function ($sum, $itemData) {
                return $sum + $itemData['calculated_qty'];
            }, 0);

            // Calculate OLD TOTAL from orig_qty multiplied by item quantity in header
            $oldTotal = array_reduce(array_values($item['items']), function ($sum, $itemData) use ($itemColMap) {
                // Find the corresponding header item quantity for this item
                $itemNo = $itemData['item_no'];
                $headerQty = $itemData['qty'];

                // Calculate the old total by multiplying the original quantity by header quantity
                return $sum + ($itemData['orig_qty'] * $headerQty);
            }, 0);

            // Calculate total difference for ADDITIVE/DEDUCTIVE column
            $totalDiff = array_reduce(array_values($item['items']), function ($sum, $itemData) {
                return $sum + ($itemData['diff_qty'] ?? 0);
            }, 0);

            // Cells A-H are fixed columns
            $sheet->setCellValue('A' . $rowNum, $rowCount);
            $sheet->getStyle('A' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->setCellValue('B' . $rowNum, $item['type']); // SYMBOL
            $sheet->getStyle('B' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->setCellValue('C' . $rowNum, $item['ord_code']); // ORDERING CODE
            $sheet->getStyle('C' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            // DESCRIPTION - Combine model and description
            $description = $item['type'] . "\n" . "TYPE " . $item['model'] . ', ' . $item['description'];
            $sheet->setCellValue('D' . $rowNum, $description);
            $sheet->getStyle('D' . $rowNum)->getAlignment()->setWrapText(true);

            $sheet->setCellValue('E' . $rowNum, $item['brand']); // BRAND
            $sheet->getStyle('E' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            // ADDITIVE/DEDUCTIVE
            if ($totalDiff > 0) {
                $sheet->setCellValue('F' . $rowNum, '+' . $totalDiff);
                $sheet->getStyle('F' . $rowNum)->getFont()->getColor()->setRGB('008000'); // Green for positive
                $sheet->getStyle('F' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            } elseif ($totalDiff < 0) {
                $sheet->setCellValue('F' . $rowNum, $totalDiff);
                $sheet->getStyle('F' . $rowNum)->getFont()->getColor()->setRGB('FF0000'); // Red for negative
                $sheet->getStyle('F' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            } else {
                $sheet->setCellValue('F' . $rowNum, '0');
            }

            // TOTAL (NEW)
            $sheet->setCellValue('G' . $rowNum, $rowTotal);
            $sheet->getStyle('G' . $rowNum)->getFont()->setBold(true);
            $sheet->getStyle('G' . $rowNum)->getFont()->getColor()->setRGB('014206'); // Dark green
            $sheet->getStyle('G' . $rowNum)->getFont()->setUnderline(true);
            $sheet->getStyle('G' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            // TOTAL (OLD)
            $sheet->setCellValue('H' . $rowNum, $oldTotal);
            $sheet->getStyle('H' . $rowNum)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('daeef3');
            $sheet->getStyle('H' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            // Add data for each item number (dynamic columns) - only for items with values
            foreach ($itemNumbersWithQty as $itemNo) {
                $colLetter = $itemColMap[$itemNo];
                $columnValue = '';

                // Find the calculated quantity for this item number
                foreach ($item['items'] as $itemData) {
                    if ($itemData['item_no'] === $itemNo) {
                        $columnValue = $itemData['calculated_qty'];
                        break;
                    }
                }

                $sheet->setCellValue($colLetter . $rowNum, $columnValue);
                $sheet->getStyle($colLetter . $rowNum)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($colLetter . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            }

            $rowNum++;
            $rowCount++;
        }

        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(35);
        $sheet->getColumnDimension('D')->setWidth(50);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(20);
        $sheet->getColumnDimension('G')->setWidth(15);
        $sheet->getColumnDimension('H')->setWidth(15);
        $sheet->getColumnDimension('M')->setWidth(20);

        // Set dynamic column widths
        foreach ($itemColMap as $itemNo => $colLetter) {
            $sheet->getColumnDimension($colLetter)->setWidth(10);
        }

        // Apply borders to the table
        $borderStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ];

        $lastCol = columnLetter(8 + count($itemNumbersWithQty));
        $lastRow = $rowNum - 1;

        $sheet->getStyle('A10:' . $lastCol . $lastRow)->applyFromArray($borderStyle);

        // Apply center alignment to specific columns
        for ($row = 13; $row < $rowNum; $row++) {
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // NO.
            $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // SYMBOL
            $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // ORDERING CODE
            $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // BRAND
            $sheet->getStyle('F' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // ADDITIVE/DEDUCTIVE
            $sheet->getStyle('G' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // TOTAL (NEW)
            $sheet->getStyle('H' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // TOTAL (OLD)
        }   

        // Generate a suffix for the filename based on the existing pattern
        $stmt = $pdo->prepare("
        SELECT MAX(addendum_file_name) as last_file
        FROM boc_add_deduc
        WHERE addendum_file_name LIKE CONCAT('%_', ?, '_%')
    ");
        $stmt->execute([$so_number]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        $suffix = 'A';
        if ($result && $result['last_file']) {
            // Extract the suffix from the last file name
            $lastFile = $result['last_file'];
            // Pattern to extract suffix - looks for the last underscore and gets what follows
            if (preg_match('/_([A-Z]\d*|\d+)\.xlsx$/', $lastFile, $matches)) {
                $lastSuffix = $matches[1];

                // Determine the next suffix
                if ($lastSuffix === 'R') {
                    $suffix = 'R1';
                } elseif (preg_match('/^R(\d+)$/', $lastSuffix, $numMatches)) {
                    $num = (int) $numMatches[1];
                    $suffix = 'R' . ($num + 1);
                } else {
                    // Handle A-Q suffixes
                    $suffix = chr(ord($lastSuffix) + 1);
                }
            }
        }

        // Set the header to force download of the Excel file with dynamic filename
        $bocFileName = '';
        $stmt = $pdo->prepare("SELECT boc_file_name FROM item_boc_header WHERE so_number = :so_number LIMIT 1");
        $stmt->execute(['so_number' => $so_number]);
        $fileNameResult = $stmt->fetch(PDO::FETCH_ASSOC);

        // Freeze panes for the first 12 rows and column upto H
        $sheet->freezePane('I13');

        if ($fileNameResult && $fileNameResult['boc_file_name']) {
            $bocFileName = pathinfo($fileNameResult['boc_file_name'], PATHINFO_FILENAME);
        }

        $filename = $bocFileName ? "{$bocFileName}_{$so_number}_{$suffix}.xlsx" : "{$so_number}_addendum_{$suffix}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');

        ob_clean();
        flush();

        // Write the Excel file to the output stream
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }






    // BOC for Checker and Approver
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_boc'])) {
        // Get selected staff, batch, and SO number from POST
        $staff_id = $_POST['staff_id'] ?? null;
        $batch = $_POST['batch'] ?? null;
        $so_number = $_POST['so_number'] ?? '';

        if (!$staff_id || !$batch || !$so_number) {
            exit('Missing parameters');
        }

        // Function to convert column number to letter
        function columnLetter($n)
        {
            $result = '';
            while ($n > 0) {
                $remainder = ($n - 1) % 26;
                $result = chr(65 + $remainder) . $result;
                $n = floor(($n - 1) / 26);
            }
            return $result;
        }

        // Get the selected SO number
        $so_number = $_POST['so_number'];

        // Create a new spreadsheet object
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Remove gridlines
        $spreadsheet->getActiveSheet()->setShowGridLines(false);

        // Set the values in specific cells
        $sheet->getStyle('E1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('E1', 'FUJI-HAYA ELECTRIC CORP. PHIL.');
        $sheet->getStyle('E1')->getFont()->setSize(18);
        $sheet->getStyle('E1')->getFont()->setBold(true);

        $sheet->getStyle('E2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('E2', 'Canlubang, Laguna');
        $sheet->getStyle('E2')->getFont()->setItalic(true);
        $sheet->getStyle('E2')->getFont()->setSize(12);

        $sheet->getStyle('E3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('E3', 'Bill of Components');
        $sheet->getStyle('E3')->getFont()->setBold(true);
        $sheet->getStyle('E3')->getFont()->setSize(14);

        // Fetch SO details
        $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM so_number WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $soDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        // Populate SO details
        $sheet->setCellValue('B5', $soDetails['cust_name']);
        $sheet->setCellValue('B6', $soDetails['prject_name']);
        $sheet->setCellValue('B7', $so_number);

        $sheet->setCellValue('A5', 'Customer:');
        $sheet->getStyle('A5')->getFont()->setBold(true);
        $sheet->setCellValue('A6', 'Project:');
        $sheet->getStyle('A6')->getFont()->setBold(true);
        $sheet->setCellValue('A7', 'S.O.:');
        $sheet->getStyle('A7')->getFont()->setBold(true);
        $sheet->setCellValue('A8', 'Landed Cost:');
        $sheet->getStyle('A8')->getFont()->setBold(true);
        $sheet->setCellValue('A9', 'Ref Boc:');
        $sheet->getStyle('A9')->getFont()->setBold(true);
        $sheet->setCellValue('M5', 'Prepared by:');
        $sheet->getStyle('M5')->getFont()->setBold(true)->setName('Arial');
        $stmt = $pdo->prepare("SELECT prepared_by FROM item_boc_header WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $preparedBy = $stmt->fetch(PDO::FETCH_COLUMN);
        $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $preparedBy]);
        $checker = $stmt->fetch(PDO::FETCH_ASSOC);
        $sheet->setCellValue('N5', $checker['fullname']);
        $sheet->getStyle('N5')->getFont()->setName('Arial');
        $sheet->setCellValue('M6', 'Checked by:');
        $sheet->getStyle('M6')->getFont()->setBold(true)->setName('Arial');
        $stmt = $pdo->prepare("SELECT checked_by FROM item_boc_header WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $checkedBy = $stmt->fetch(PDO::FETCH_COLUMN);
        $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $checkedBy]);
        $checker = $stmt->fetch(PDO::FETCH_ASSOC);
        $sheet->setCellValue('N6', $checker['fullname']);
        $sheet->getStyle('N6')->getFont()->setName('Arial');
        $sheet->setCellValue('M7', 'Approved by:');
        $sheet->getStyle('M7')->getFont()->setBold(true)->setName('Arial');
        $stmt = $pdo->prepare("SELECT approved_by FROM item_boc_header WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $approvedBy = $stmt->fetch(PDO::FETCH_COLUMN);
        $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $approvedBy]);
        $checker = $stmt->fetch(PDO::FETCH_ASSOC);
        $sheet->setCellValue('N7', $checker['fullname']);
        $sheet->getStyle('N7')->getFont()->setName('Arial');

        // Prepare table headers
        $sheet->mergeCells('A10:A12');
        $sheet->setCellValue('A10', 'NO.');
        $sheet->getStyle('A10')->getFont()->setBold(true);
        $sheet->getStyle('A10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('B10:B12');
        $sheet->setCellValue('B10', 'TYPE');
        $sheet->getStyle('B10')->getFont()->setBold(true);
        $sheet->getStyle('B10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('C10:C12');
        $sheet->setCellValue('C10', 'MODEL');
        $sheet->getStyle('C10')->getFont()->setBold(true);
        $sheet->getStyle('C10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('D10:D12');
        $sheet->setCellValue('D10', 'DESCRIPTION');
        $sheet->getStyle('D10')->getFont()->setBold(true);
        $sheet->getStyle('D10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('D10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('E10:E12');
        $sheet->setCellValue('E10', 'BRAND');
        $sheet->getStyle('E10')->getFont()->setBold(true);
        $sheet->getStyle('E10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('F10', 'ITEM #');
        $sheet->getStyle('F10')->getFont()->setBold(true);
        $sheet->getStyle('F10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('F11', 'QTY');
        $sheet->getStyle('F11')->getFont()->setBold(true);
        $sheet->getStyle('F11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('F12', 'TOTAL');
        $sheet->getStyle('F12')->getFont()->setBold(true);
        $sheet->getStyle('F12')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F12')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F12')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('daeef3');




        // First, find the unique groups of items based on the selected IDs
        $stmt = $pdo->prepare("
        SELECT DISTINCT 
            h.so_number,
            b.boc_type, 
            b.boc_model, 
            b.boc_ord_code, 
            b.boc_description, 
            b.boc_brand
        FROM item_boc_body b
        JOIN item_boc_header h ON h.id = b.header_id
    ");
        $stmt->execute();
        $uniqueGroups = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Prepare to collect all item IDs for these groups
        $groupItemIds = [];

        // Find all item IDs that belong to these groups
        foreach ($uniqueGroups as $group) {
            $stmt = $pdo->prepare("
            SELECT b.id
            FROM item_boc_body b
            JOIN item_boc_header h ON h.id = b.header_id
            WHERE h.so_number = :so_number
            AND b.boc_type = :type
            AND b.boc_model = :model
            AND b.boc_ord_code = :ord_code
            AND b.boc_description = :description
            AND b.boc_brand = :brand
        ");
            $stmt->execute([
                ':so_number' => $group['so_number'],
                ':type' => $group['boc_type'],
                ':model' => $group['boc_model'],
                ':ord_code' => $group['boc_ord_code'],
                ':description' => $group['boc_description'],
                ':brand' => $group['boc_brand']
            ]);
            $groupItemIds = array_merge($groupItemIds, $stmt->fetchAll(PDO::FETCH_COLUMN));
        }

        // Remove duplicates and convert to integers
        $groupItemIds = array_map('intval', array_unique($groupItemIds));


        // Get user's role from the database
        $userId = $_SESSION['id'];
        $stmt = $pdo->prepare("SELECT role_id FROM user WHERE user_id = ?");
        $stmt->execute([$userId]);
        $userRole = $stmt->fetch(PDO::FETCH_ASSOC);
        $role_id = $userRole['role_id'] ?? 0; // Default to 0 if not found

        // Query to fetch all items for the selected staff, SO, and batch
        $sql = "
        SELECT h.*, b.* 
        FROM item_boc_header h
        JOIN item_boc_body b ON h.id = b.header_id
        WHERE h.so_number = :so_number
        AND h.assigned_to = :staff_id
        AND b.batch = :batch
        AND b.boc_type NOT IN (
            SELECT UPPER(TRIM(exclude_type)) 
            FROM boc_exclude_type
        )
        AND b.boc_brand NOT IN (
            SELECT UPPER(TRIM(exclude_brand)) 
            FROM boc_exclude_brand
        )
        ORDER BY b.boc_type, b.boc_description
    ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':so_number' => $so_number,
            ':staff_id' => $staff_id,
            ':batch' => $batch
        ]);
        $bocData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$bocData) {
            $bocData = [];
        }

        // Remove text within parentheses that contains "in lieu"
        function cleanDescription($description)
        {
            $description = preg_replace('/\s*\(.*in\s+lieu.*\)/i', '', $description);
            return trim($description);
        }

        // Organize data with corrected field references
        $matrix = [];
        $itemNumbers = [];
        $panelNames = [];
        $itemQtyMap = [];
        $panelNameMap = [];

        foreach ($bocData as $row) {
            // Create a unique key for grouping
            $key = $row['boc_type'] . '|' .
                $row['boc_model'] . '|' .
                $row['boc_ord_code'] . '|' .
                cleanDescription($row['boc_description']) . '|' .
                $row['boc_brand'];

            // Track unique item numbers
            if (!in_array($row['boc_item_no'], $itemNumbers)) {
                $itemNumbers[] = $row['boc_item_no'];
                $itemQtyMap[$row['boc_item_no']] = $row['boc_qty'];
                $panelNameMap[$row['boc_item_no']] = $row['boc_panel_name'];
            }

            // Initialize matrix entry if not exists
            if (!isset($matrix[$key])) {
                $matrix[$key] = [
                    'type' => $row['boc_type'],
                    'model' => $row['boc_model'],
                    'ord_code' => $row['boc_ord_code'],
                    'description' => cleanDescription($row['boc_description']),
                    'brand' => $row['boc_brand'],
                    'items' => [],
                    'panels' => []
                ];
            }

            // Create a unique key for this item and panel combination
            $itemPanelKey = $row['boc_item_no'] . '|' . $row['boc_panel_name'];

            // Group items with same attributes and sum their quantities
            if (!isset($matrix[$key]['items'][$itemPanelKey])) {
                $matrix[$key]['items'][$itemPanelKey] = [
                    'item_no' => $row['boc_item_no'],
                    'qty' => $row['boc_qty'],
                    'panel' => $row['boc_panel_name'],
                    'initial_qty' => $row['boc_item_qty']
                ];
            } else {
                // Add to existing initial quantity
                $matrix[$key]['items'][$itemPanelKey]['initial_qty'] += $row['boc_item_qty'];
            }

            // Calculate final quantity after grouping
            $calculatedQty = $matrix[$key]['items'][$itemPanelKey]['initial_qty'] *
                $matrix[$key]['items'][$itemPanelKey]['qty'];

            // Update calculated quantity
            $matrix[$key]['items'][$itemPanelKey]['calculated_qty'] = $calculatedQty;

            // Update panel totals
            $matrix[$key]['panels'][$row['boc_panel_name']] = $calculatedQty;
        }

        // Sort item numbers numerically
        usort($itemNumbers, function ($a, $b) {
            return intval($a) - intval($b);
        });

        // Get panel names in the correct order based on item numbers
        // $finalPanelNames = [];
        // foreach ($itemNumbers as $itemNo) {
        //     if (!in_array($panelNameMap[$itemNo], $finalPanelNames)) {
        //         $finalPanelNames[] = $panelNameMap[$itemNo];
        //     }
        // }

        // Sort item numbers based on their numeric value
        usort($itemNumbers, function ($a, $b) {
            return intval($a) - intval($b);
        });

        // Define the custom type order
        $typeOrder = ['VCB', 'ACB', 'MCCB', 'MCB'];

        // Sort matrix by type in ascending order
        usort($matrix, function ($a, $b) use ($typeOrder) {
            // Check if both types are in the custom order
            $aIndex = array_search($a['type'], $typeOrder);
            $bIndex = array_search($b['type'], $typeOrder);

            // If both types are in the custom order
            if ($aIndex !== false && $bIndex !== false) {
                return $aIndex - $bIndex;
            }

            // If only one type is in the custom order
            if ($aIndex !== false)
                return -1;
            if ($bIndex !== false)
                return 1;

            // If neither type is in the custom order, sort alphabetically
            return strcmp($a['type'], $b['type']);
        });

        // When populating item numbers and panel names, use the sorted maps
        // $finalItemNumbers = [];
        // $finalPanelNames = [];

        foreach ($itemNumbers as $itemNo) {
            $finalItemNumbers[] = $itemNo;
            $finalPanelNames[] = $panelNameMap[$itemNo];
        }

        // Replace original arrays with sorted versions
        $itemNumbers = $finalItemNumbers;
        $panelNames = $finalPanelNames;

        // Table Headers
        $sheet->setCellValue('A10', 'NO.')->mergeCells('A10:A12');
        $sheet->setCellValue('B10', 'TYPE')->mergeCells('B10:B12');
        $sheet->setCellValue('C10', 'MODEL')->mergeCells('C10:C12');
        $sheet->setCellValue('D10', 'ORDERING CODE')->mergeCells('D10:D12');
        $sheet->setCellValue('E10', 'DESCRIPTION')->mergeCells('E10:E12');
        $sheet->setCellValue('F10', 'BRAND')->mergeCells('F10:F12');
        $sheet->getStyle('F10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->setCellValue('G10', 'ITEM #');
        $sheet->setCellValue('G11', 'QTY');
        $sheet->setCellValue('G12', 'TOTAL')->getStyle('G12')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('daeef3');


        // Panel Name
        $colIndex3 = 8; // Start from column G12
        foreach ($panelNames as $panel) {
            $col = columnLetter($colIndex3);
            $sheet->setCellValue($col . '12', $panel);
            $sheet->getStyle($col . '12')->getAlignment()->setTextRotation(90);
            $sheet->getStyle($col . '12')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($col . '12')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $colIndex3++;
        }

        // Prepare Item # Horizontally
        $colIndex = 8; // Start from column G
        foreach ($itemNumbers as $itemNumber) {
            $col = columnLetter($colIndex);
            $sheet->setCellValue($col . '10', $itemNumber);
            $sheet->getStyle($col . '10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $colIndex++;
        }

        // Qty. Horizontally
        // Reset column index for Qty
        $colIndex = 8; // Start from column G again
        foreach ($itemNumbers as $itemNumber) {
            $col = columnLetter($colIndex);
            $qty = $itemQtyMap[$itemNumber] ?? '-';
            $sheet->setCellValue($col . '11', $qty);
            $sheet->getStyle($col . '11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $colIndex++;
        }

        // foreach ($qtyData as $qtyRow) {
        //     $col = chr(64 + $colIndex);
        //     $sheet->setCellValue($col . '11', $qtyRow['boc_qty']);
        //     $sheet->getStyle($col . '11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        //     $colIndex++;
        // }

        // Remarks
        $remarksCol = columnLetter($colIndex3);
        $sheet->mergeCells($remarksCol . '10:' . $remarksCol . '12');
        $sheet->setCellValue($remarksCol . '10', 'REMARKS');
        $sheet->getStyle($remarksCol . '10')->getFont()->setBold(true);
        $sheet->getStyle($remarksCol . '10')->getAlignment()->setTextRotation(90);
        $sheet->getStyle($remarksCol . '10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($remarksCol . '10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);



        // Fill Data value into Table
        $rowIndex = 13; // Start from row 13
        $no = 1;
        foreach ($matrix as $item) {
            // Set the values in the main table
            $sheet->setCellValue('A' . $rowIndex, $no++);
            $sheet->getStyle('A' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->setCellValue('B' . $rowIndex, $item['type']);
            $sheet->getStyle('B' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->setCellValue('C' . $rowIndex, $item['model']);
            $sheet->getStyle('C' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('C' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getColumnDimension('C')->setAutoSize(true);
            $sheet->setCellValue('D' . $rowIndex, $item['ord_code']);
            $sheet->getStyle('D' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('D' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            // $sheet->getColumnDimension('D')->setAutoSize(true);
            $sheet->setCellValue('E' . $rowIndex, $item['description']);
            $sheet->getStyle('E' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('E' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            // $sheet->getColumnDimension('E')->setAutoSize(true);
            $sheet->getStyle('E' . $rowIndex)->getAlignment()->setWrapText(true);
            $sheet->setCellValue('F' . $rowIndex, $item['brand']);
            $sheet->getStyle('F' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('F' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getColumnDimension('F')->setAutoSize(true);

            // hold the row sum for Total calculation
            $rowSum = 0;

            $colIndex = 8; // Start from column 8 (H)
            foreach ($panelNames as $panel) {
                $col = columnLetter($colIndex); // Convert column number to letter (H, I J,...)

                $value = $item['panels'][$panel] ?? '';

                // Ensure $value is numeric before summing it
                $numericValue = is_numeric($value) ? floatval($value) : 0;

                $sheet->setCellValue($col . $rowIndex, $value);
                $sheet->getStyle($col . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($col . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $rowSum += $numericValue;  // Add the numeric value to rowSum

                $colIndex++;
            }


            // Sum of the matrix per row
            $sheet->setCellValue('G' . $rowIndex, $rowSum); // Total column is in G
            $sheet->getStyle('G' . $rowIndex)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('G' . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('G' . $rowIndex)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('daeef3');

            // Add empty Remarks column
            $sheet->setCellValue($remarksCol . $rowIndex, ''); // Empty remarks cell

            $rowIndex++;
        }


        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(50);
        $sheet->getColumnDimension('F')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(15);

        $sheet->getColumnDimension('M')->setWidth(15);

        // Apply borders to the entire range
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'], // Black color
                ],
            ],
        ];

        // Apply the border style to the entire range from A10 to the last column used
        $lastColumn = $remarksCol;
        $sheet->getStyle('A10:' . $lastColumn . ($rowIndex - 1))->applyFromArray($styleArray);


        // Freeze panes for the first 12 rows
        $sheet->freezePane('G13');
        // $sheet->freezePane('G2');

        // Set the header to force download of the Excel file with dynamic filename
        $filename = $so_number . '_bill_of_components.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');

        ob_clean();
        flush();

        // Write the Excel file to the output stream
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }













    // Addendum for Checker and Approver
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_addendum'])) {
        // Get selected staff, batch, and SO number from POST
        $staff_id = $_POST['staff_id'] ?? null;
        $batch = $_POST['batch'] ?? null;
        $so_number = $_POST['so_number'] ?? '';

        if (!$staff_id || !$batch || !$so_number) {
            exit('Missing parameters');
        }

        // Function to convert column number to letter
        function columnLetter($n)
        {
            $result = '';
            while ($n > 0) {
                $remainder = ($n - 1) % 26;
                $result = chr(65 + $remainder) . $result;
                $n = floor(($n - 1) / 26);
            }
            return $result;
        }

        // Get the selected SO number
        $so_number = $_POST['so_number'];

        // Find the unique groups of selected items
        $stmt = $pdo->prepare("
        SELECT DISTINCT 
            h.so_number,
            b.boc_type, 
            b.boc_model, 
            b.boc_ord_code, 
            b.boc_description, 
            b.boc_brand
        FROM item_boc_body b
        JOIN item_boc_header h ON h.id = b.header_id
    ");
        $stmt->execute();
        $uniqueGroups = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Collect all item IDs in these groups
        $groupItemIds = [];
        foreach ($uniqueGroups as $group) {
            $stmt = $pdo->prepare("
            SELECT b.id
            FROM item_boc_body b
            JOIN item_boc_header h ON h.id = b.header_id
            WHERE h.so_number = :so_number
            AND b.boc_type = :type
            AND b.boc_model = :model
            AND b.boc_ord_code = :ord_code
            AND b.boc_description = :description
            AND b.boc_brand = :brand
        ");
            $stmt->execute([
                ':so_number' => $group['so_number'],
                ':type' => $group['boc_type'],
                ':model' => $group['boc_model'],
                ':ord_code' => $group['boc_ord_code'],
                ':description' => $group['boc_description'],
                ':brand' => $group['boc_brand']
            ]);
            $groupItemIds = array_merge($groupItemIds, $stmt->fetchAll(PDO::FETCH_COLUMN));
        }

        $groupItemIds = array_map('intval', array_unique($groupItemIds));

        if (empty($groupItemIds)) {
            exit('No items selected or found in the groups.');
        }

        // Create a new spreadsheet object
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Remove gridlines
        $spreadsheet->getActiveSheet()->setShowGridLines(false);

        // Set the values in specific cells
        $sheet->getStyle('E1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('E1', 'FUJI-HAYA ELECTRIC CORP. PHILS.');
        $sheet->getStyle('E1')->getFont()->setSize(18);
        $sheet->getStyle('E1')->getFont()->setBold(true);

        $sheet->getStyle('E2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('E2', 'Canlubang, Laguna');
        $sheet->getStyle('E2')->getFont()->setItalic(true);
        $sheet->getStyle('E2')->getFont()->setSize(12);

        $sheet->getStyle('E3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('E3', 'Bill of Components');
        $sheet->getStyle('E3')->getFont()->setBold(true);
        $sheet->getStyle('E3')->getFont()->setSize(14);

        // Fetch SO details
        $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM so_number WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $soDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        // Populate SO details
        $sheet->setCellValue('B4', $soDetails['cust_name']);
        $sheet->setCellValue('B5', $soDetails['prject_name']);
        $sheet->setCellValue('B6', $so_number);
        $sheet->setCellValue('B7', date('F j, Y'));

        $sheet->setCellValue('A4', 'Customer:');
        $sheet->getStyle('A4')->getFont()->setBold(true)->setName('Arial');
        $sheet->setCellValue('A5', 'Project:');
        $sheet->getStyle('A5')->getFont()->setBold(true)->setName('Arial');
        $sheet->setCellValue('A6', 'S.O.:');
        $sheet->getStyle('A6')->getFont()->setBold(true)->setName('Arial');
        $sheet->setCellValue('A7', 'Date:');
        $sheet->getStyle('A7')->getFont()->setBold(true)->setName('Arial');
        $sheet->setCellValue('A8', 'Landed Cost:');
        $sheet->getStyle('A8')->getFont()->setBold(true)->setName('Arial');
        $sheet->setCellValue('A9', 'Reference #:');
        $sheet->getStyle('A9')->getFont()->setBold(true)->setName('Arial');
        $sheet->setCellValue('M5', 'Prepared by:');
        $sheet->getStyle('M5')->getFont()->setBold(true)->setName('Arial');
        $stmt = $pdo->prepare("SELECT prepared_by FROM item_boc_header WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $preparedBy = $stmt->fetch(PDO::FETCH_COLUMN);
        $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $preparedBy]);
        $checker = $stmt->fetch(PDO::FETCH_ASSOC);
        $sheet->setCellValue('N5', $checker['fullname']);
        $sheet->getStyle('N5')->getFont()->setName('Arial');
        $sheet->setCellValue('M6', 'Checked by:');
        $sheet->getStyle('M6')->getFont()->setBold(true)->setName('Arial');
        $stmt = $pdo->prepare("SELECT checked_by FROM item_boc_header WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $checkedBy = $stmt->fetch(PDO::FETCH_COLUMN);
        $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $checkedBy]);
        $checker = $stmt->fetch(PDO::FETCH_ASSOC);
        $sheet->setCellValue('N6', $checker['fullname']);
        $sheet->getStyle('N6')->getFont()->setName('Arial');
        $sheet->setCellValue('M7', 'Approved by:');
        $sheet->getStyle('M7')->getFont()->setBold(true)->setName('Arial');
        $stmt = $pdo->prepare("SELECT approved_by FROM item_boc_header WHERE so_number = :so_number");
        $stmt->execute(['so_number' => $so_number]);
        $approvedBy = $stmt->fetch(PDO::FETCH_COLUMN);
        $stmt = $pdo->prepare("SELECT fullname FROM user WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $approvedBy]);
        $checker = $stmt->fetch(PDO::FETCH_ASSOC);
        $sheet->setCellValue('N7', $checker['fullname']);
        $sheet->getStyle('N7')->getFont()->setName('Arial');

        // Prepare table headers
        $sheet->mergeCells('A10:A12');
        $sheet->setCellValue('A10', 'NO.');
        $sheet->getStyle('A10')->getFont()->setBold(true);
        $sheet->getStyle('A10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('B10:B12');
        $sheet->setCellValue('B10', 'SYMBOL');
        $sheet->getStyle('B10')->getFont()->setBold(true);
        $sheet->getStyle('B10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('C10:C12');
        $sheet->setCellValue('C10', 'ORDERING CODE');
        $sheet->getStyle('C10')->getFont()->setBold(true);
        $sheet->getStyle('C10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('D10:D12');
        $sheet->setCellValue('D10', 'DESCRIPTION');
        $sheet->getStyle('D10')->getFont()->setBold(true);
        $sheet->getStyle('D10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('D10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('E10:E12');
        $sheet->setCellValue('E10', 'BRAND');
        $sheet->getStyle('E10')->getFont()->setBold(true);
        $sheet->getStyle('E10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('F10:F12');
        $sheet->setCellValue('F10', 'ADDITIVE/DEDUCTIVE');
        $sheet->getStyle('F10')->getFont()->setBold(true);
        $sheet->getStyle('F10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('G10:G12');
        $sheet->setCellValue('G10', 'TOTAL (NEW)');
        $sheet->getStyle('G10')->getFont()->setBold(true);
        $sheet->getStyle('G10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('H10');
        $sheet->setCellValue('H10', 'ITEM #');
        $sheet->getStyle('H10')->getFont()->setBold(true);
        $sheet->getStyle('H10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('H10')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('H11');
        $sheet->setCellValue('H11', 'QTY');
        $sheet->getStyle('H11')->getFont()->setBold(true);
        $sheet->getStyle('H11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('H11')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->mergeCells('H12');
        $sheet->setCellValue('H12', 'TOTAL (OLD)');
        $sheet->getStyle('H12')->getFont()->setBold(true);
        $sheet->getStyle('H12')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('H12')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('H12')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('daeef3');



        // Get user's role from the database
        $userId = $_SESSION['id'];
        $stmt = $pdo->prepare("SELECT role_id FROM user WHERE user_id = ?");
        $stmt->execute([$userId]);
        $userRole = $stmt->fetch(PDO::FETCH_ASSOC);
        $role_id = $userRole['role_id'] ?? 0; // Default to 0 if not found


        // Get data for the addendum items
        $sql = "
        SELECT h.*, b.*,
        (b.boc_item_qty * h.boc_qty) as calculated_qty
        FROM item_boc_header h
        JOIN item_boc_body b ON h.id = b.header_id
        WHERE h.so_number = :so_number
        AND h.assigned_to = :staff_id
        AND b.batch = :batch
        AND b.boc_type NOT IN (
            SELECT UPPER(TRIM(exclude_type)) 
            FROM boc_exclude_type
        )
        AND b.boc_brand NOT IN (
            SELECT UPPER(TRIM(exclude_brand)) 
            FROM boc_exclude_brand
        )
        ORDER BY b.boc_type, b.boc_description
    ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':so_number' => $so_number,
            ':staff_id' => $staff_id,
            ':batch' => $batch
        ]);
        $allItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$allItems) {
            $allItems = [];
        }

        // Get the latest addendum records
        $addendumQuery = "
        SELECT bad.*
        FROM boc_add_deduc bad
        INNER JOIN (
            SELECT boc_body_id, MAX(id) as max_id
            FROM boc_add_deduc
            GROUP BY boc_body_id
        ) latest ON bad.id = latest.max_id
        WHERE bad.boc_header_id IN (
            SELECT id FROM item_boc_header WHERE so_number = :so_number
        )
        AND bad.boc_body_id IN (" . implode(',', $groupItemIds) . ")
    ";
        $stmt = $pdo->prepare($addendumQuery);
        $stmt->execute(['so_number' => $so_number]);
        $latestAddendums = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Map the addendum data by body_id for easy access
        $addendumMap = [];
        foreach ($latestAddendums as $addendum) {
            $addendumMap[$addendum['boc_body_id']] = $addendum;
        }

        // Organize data similar to the client-side rendering
        $matrix = [];
        $itemsWithValues = []; // Track items that have values

        foreach ($allItems as $item) {
            if ($item['calculated_qty'] > 0) {
                $itemsWithValues[] = $item['boc_item_no'];
            }
        }
        $itemsWithValues = array_unique($itemsWithValues);

        // Sort item numbers and generate columns
        usort($itemsWithValues, function ($a, $b) {
            return intval($a) - intval($b);
        });

        foreach ($allItems as $item) {
            $key = $item['boc_type'] . '|' .
                $item['boc_model'] . '|' .
                $item['boc_ord_code'] . '|' .
                $item['boc_description'] . '|' .
                $item['boc_brand'];

            if (!isset($matrix[$key])) {
                $matrix[$key] = [
                    'id' => $item['id'],
                    'type' => $item['boc_type'],
                    'model' => $item['boc_model'],
                    'ord_code' => $item['boc_ord_code'],
                    'description' => $item['boc_description'],
                    'brand' => $item['boc_brand'],
                    'items' => [],
                    'panels' => []
                ];
            }

            $itemPanelKey = $item['boc_item_no'] . '|' . $item['boc_panel_name'];

            if (!isset($matrix[$key]['items'][$itemPanelKey])) {
                $matrix[$key]['items'][$itemPanelKey] = [
                    'item_no' => $item['boc_item_no'],
                    'qty' => $item['boc_qty'],
                    'panel' => $item['boc_panel_name'],
                    'initial_qty' => $item['calculated_qty'] / $item['boc_qty'],
                    'calculated_qty' => $item['calculated_qty'],
                    'grouped_items' => [$item]
                ];

                // Store the original quantity from latest addendum if available
                if (isset($addendumMap[$item['id']])) {
                    $matrix[$key]['items'][$itemPanelKey]['orig_qty'] = $addendumMap[$item['id']]['boc_orig_qty'];
                    $matrix[$key]['items'][$itemPanelKey]['diff_qty'] = $addendumMap[$item['id']]['boc_dif_qty'];
                } else {
                    $matrix[$key]['items'][$itemPanelKey]['orig_qty'] = $item['calculated_qty'] / $item['boc_qty'];
                    $matrix[$key]['items'][$itemPanelKey]['diff_qty'] = 0;
                }

                // If this item has a calculated quantity, add it to our tracking array
                if ($item['calculated_qty'] > 0) {
                    if (!in_array($item['boc_item_no'], $itemsWithValues)) {
                        $itemsWithValues[] = $item['boc_item_no'];
                    }
                }
            } else {
                $matrix[$key]['items'][$itemPanelKey]['initial_qty'] += $item['calculated_qty'] / $item['boc_qty'];
                $matrix[$key]['items'][$itemPanelKey]['calculated_qty'] += $item['calculated_qty'];
                $matrix[$key]['items'][$itemPanelKey]['grouped_items'][] = $item;

                if (isset($addendumMap[$item['id']])) {
                    $matrix[$key]['items'][$itemPanelKey]['orig_qty'] =
                        ($matrix[$key]['items'][$itemPanelKey]['orig_qty'] ?? 0) + $addendumMap[$item['id']]['boc_orig_qty'];
                    $matrix[$key]['items'][$itemPanelKey]['diff_qty'] =
                        ($matrix[$key]['items'][$itemPanelKey]['diff_qty'] ?? 0) + $addendumMap[$item['id']]['boc_dif_qty'];
                } else {
                    $matrix[$key]['items'][$itemPanelKey]['orig_qty'] =
                        ($matrix[$key]['items'][$itemPanelKey]['orig_qty'] ?? 0) + $item['calculated_qty'] / $item['boc_qty'];
                }

                // If this item has a calculated quantity, add it to our tracking array
                if ($item['calculated_qty'] > 0) {
                    if (!in_array($item['boc_item_no'], $itemsWithValues)) {
                        $itemsWithValues[] = $item['boc_item_no'];
                    }
                }
            }

            $matrix[$key]['panels'][$item['boc_panel_name']] =
                $matrix[$key]['items'][$itemPanelKey]['calculated_qty'];
        }

        // Sort the items with values to maintain original order
        $itemNumbersWithQty = [];
        $panelNames = [];

        // Get all item numbers and panel names for those with values
        foreach ($allItems as $item) {
            if (in_array($item['boc_item_no'], $itemsWithValues)) {
                if (!in_array($item['boc_item_no'], $itemNumbersWithQty)) {
                    $itemNumbersWithQty[] = $item['boc_item_no'];
                }
                if (!in_array($item['boc_panel_name'], $panelNames) && !empty($item['boc_panel_name'])) {
                    $panelNames[] = $item['boc_panel_name'];
                }
            }
        }

        // Sort item numbers numerically
        usort($itemNumbersWithQty, function ($a, $b) {
            // Extract numeric parts from item numbers
            preg_match('/(\d+)/', $a, $aMatches);
            preg_match('/(\d+)/', $b, $bMatches);

            // If both have numeric parts, compare them as integers
            if (!empty($aMatches) && !empty($bMatches)) {
                return intval($aMatches[0]) - intval($bMatches[0]);
            }

            // If only one has a numeric part or no numeric parts found, use string comparison
            return strcmp($a, $b);
        });

        // Add item number headers (dynamic columns) - only for items with values
        $colIndex = 9; // Start from column I (after the fixed columns)
        $itemColMap = []; // Map item numbers to column letters

        foreach ($itemNumbersWithQty as $itemNo) {
            $colLetter = columnLetter($colIndex);
            $itemColMap[$itemNo] = $colLetter;

            // Set item number
            $sheet->setCellValue($colLetter . '10', $itemNo);
            $sheet->getStyle($colLetter . '10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($colLetter . '10')->getFont()->setBold(true);

            // Get item quantity
            $stmt = $pdo->prepare("
            SELECT DISTINCT boc_qty 
            FROM item_boc_header 
            WHERE so_number = :so_number AND boc_item_no = :item_no
        ");
            $stmt->execute(['so_number' => $so_number, 'item_no' => $itemNo]);
            $qtyResult = $stmt->fetch(PDO::FETCH_ASSOC);
            $qty = $qtyResult ? $qtyResult['boc_qty'] : '-';

            // Set quantity
            $sheet->setCellValue($colLetter . '11', $qty);
            $sheet->getStyle($colLetter . '11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($colLetter . '11')->getFont()->setBold(true);

            // Find panel name for this item
            $stmt = $pdo->prepare("
            SELECT DISTINCT boc_panel_name 
            FROM item_boc_body b
            JOIN item_boc_header h ON b.header_id = h.id
            WHERE h.so_number = :so_number AND h.boc_item_no = :item_no
        ");
            $stmt->execute(['so_number' => $so_number, 'item_no' => $itemNo]);
            $panelResult = $stmt->fetch(PDO::FETCH_ASSOC);
            $panelName = $panelResult ? $panelResult['boc_panel_name'] : '';

            // Set panel name
            $sheet->setCellValue($colLetter . '12', $panelName);
            $sheet->getStyle($colLetter . '12')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($colLetter . '12')->getFont()->setBold(true);
            $sheet->getStyle($colLetter . '12')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet->getStyle($colLetter . '12')->getAlignment()->setTextRotation(90);

            $colIndex++;
        }

        // Sort rows by type (like in the table)
        $sortedMatrix = $matrix;
        uasort($sortedMatrix, function ($a, $b) {
            $typeOrder = ['VCB', 'ACB', 'MCCB', 'MCB'];
            $aIndex = array_search($a['type'], $typeOrder);
            $bIndex = array_search($b['type'], $typeOrder);

            if ($aIndex !== false && $bIndex !== false)
                return $aIndex - $bIndex;
            if ($aIndex !== false)
                return -1;
            if ($bIndex !== false)
                return 1;
            return strcmp($a['type'], $b['type']);
        });

        // Populate the spreadsheet with data
        $rowNum = 13; // Start row for data
        $rowCount = 1; // Counter for NO. column

        foreach ($sortedMatrix as $item) {
            // Calculate row totals
            $rowTotal = array_reduce(array_values($item['items']), function ($sum, $itemData) {
                return $sum + $itemData['calculated_qty'];
            }, 0);

            // Calculate OLD TOTAL from orig_qty multiplied by item quantity in header
            $oldTotal = array_reduce(array_values($item['items']), function ($sum, $itemData) use ($itemColMap) {
                // Find the corresponding header item quantity for this item
                $itemNo = $itemData['item_no'];
                $headerQty = $itemData['qty'];

                // Calculate the old total by multiplying the original quantity by header quantity
                return $sum + ($itemData['orig_qty'] * $headerQty);
            }, 0);

            // Calculate total difference for ADDITIVE/DEDUCTIVE column
            $totalDiff = array_reduce(array_values($item['items']), function ($sum, $itemData) {
                return $sum + ($itemData['diff_qty'] ?? 0);
            }, 0);

            // Cells A-H are fixed columns
            $sheet->setCellValue('A' . $rowNum, $rowCount);
            $sheet->getStyle('A' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->setCellValue('B' . $rowNum, $item['type']); // SYMBOL
            $sheet->getStyle('B' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->setCellValue('C' . $rowNum, $item['ord_code']); // ORDERING CODE
            $sheet->getStyle('C' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            // DESCRIPTION - Combine model and description
            $description = $item['type'] . "\n" . "TYPE " . $item['model'] . ', ' . $item['description'];
            $sheet->setCellValue('D' . $rowNum, $description);
            $sheet->getStyle('D' . $rowNum)->getAlignment()->setWrapText(true);

            $sheet->setCellValue('E' . $rowNum, $item['brand']); // BRAND
            $sheet->getStyle('E' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            // ADDITIVE/DEDUCTIVE
            if ($totalDiff > 0) {
                $sheet->setCellValue('F' . $rowNum, '+' . $totalDiff);
                $sheet->getStyle('F' . $rowNum)->getFont()->getColor()->setRGB('008000'); // Green for positive
                $sheet->getStyle('F' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            } elseif ($totalDiff < 0) {
                $sheet->setCellValue('F' . $rowNum, $totalDiff);
                $sheet->getStyle('F' . $rowNum)->getFont()->getColor()->setRGB('FF0000'); // Red for negative
                $sheet->getStyle('F' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            } else {
                $sheet->setCellValue('F' . $rowNum, '0');
            }

            // TOTAL (NEW)
            $sheet->setCellValue('G' . $rowNum, $rowTotal);
            $sheet->getStyle('G' . $rowNum)->getFont()->setBold(true);
            $sheet->getStyle('G' . $rowNum)->getFont()->getColor()->setRGB('014206'); // Dark green
            $sheet->getStyle('G' . $rowNum)->getFont()->setUnderline(true);
            $sheet->getStyle('G' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            // TOTAL (OLD)
            $sheet->setCellValue('H' . $rowNum, $oldTotal);
            $sheet->getStyle('H' . $rowNum)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('daeef3');
            $sheet->getStyle('H' . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            // Add data for each item number (dynamic columns) - only for items with values
            foreach ($itemNumbersWithQty as $itemNo) {
                $colLetter = $itemColMap[$itemNo];
                $columnValue = '';

                // Find the calculated quantity for this item number
                foreach ($item['items'] as $itemData) {
                    if ($itemData['item_no'] === $itemNo) {
                        $columnValue = $itemData['calculated_qty'];
                        break;
                    }
                }

                $sheet->setCellValue($colLetter . $rowNum, $columnValue);
                $sheet->getStyle($colLetter . $rowNum)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($colLetter . $rowNum)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            }

            $rowNum++;
            $rowCount++;
        }

        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(35);
        $sheet->getColumnDimension('D')->setWidth(50);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(20);
        $sheet->getColumnDimension('G')->setWidth(15);
        $sheet->getColumnDimension('H')->setWidth(15);
        $sheet->getColumnDimension('M')->setWidth(20);

        // Set dynamic column widths
        foreach ($itemColMap as $itemNo => $colLetter) {
            $sheet->getColumnDimension($colLetter)->setWidth(10);
        }

        // Apply borders to the table
        $borderStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ];

        $lastCol = columnLetter(8 + count($itemNumbersWithQty));
        $lastRow = $rowNum - 1;

        $sheet->getStyle('A10:' . $lastCol . $lastRow)->applyFromArray($borderStyle);

        // Apply center alignment to specific columns
        for ($row = 13; $row < $rowNum; $row++) {
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // NO.
            $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // SYMBOL
            $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // ORDERING CODE
            $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // BRAND
            $sheet->getStyle('F' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // ADDITIVE/DEDUCTIVE
            $sheet->getStyle('G' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // TOTAL (NEW)
            $sheet->getStyle('H' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // TOTAL (OLD)
        }

        // Generate a suffix for the filename based on the existing pattern
        $stmt = $pdo->prepare("
        SELECT MAX(addendum_file_name) as last_file
        FROM boc_add_deduc
        WHERE addendum_file_name LIKE CONCAT('%_', ?, '_%')
    ");
        $stmt->execute([$so_number]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        $suffix = 'A';
        if ($result && $result['last_file']) {
            // Extract the suffix from the last file name
            $lastFile = $result['last_file'];
            // Pattern to extract suffix - looks for the last underscore and gets what follows
            if (preg_match('/_([A-Z]\d*|\d+)\.xlsx$/', $lastFile, $matches)) {
                $lastSuffix = $matches[1];

                // Determine the next suffix
                if ($lastSuffix === 'R') {
                    $suffix = 'R1';
                } elseif (preg_match('/^R(\d+)$/', $lastSuffix, $numMatches)) {
                    $num = (int) $numMatches[1];
                    $suffix = 'R' . ($num + 1);
                } else {
                    // Handle A-Q suffixes
                    $suffix = chr(ord($lastSuffix) + 1);
                }
            }
        }

        // Set the header to force download of the Excel file with dynamic filename
        $bocFileName = '';
        $stmt = $pdo->prepare("SELECT boc_file_name FROM item_boc_header WHERE so_number = :so_number LIMIT 1");
        $stmt->execute(['so_number' => $so_number]);
        $fileNameResult = $stmt->fetch(PDO::FETCH_ASSOC);

        // Freeze panes for the first 12 rows and column upto H
        $sheet->freezePane('I13');

        if ($fileNameResult && $fileNameResult['boc_file_name']) {
            $bocFileName = pathinfo($fileNameResult['boc_file_name'], PATHINFO_FILENAME);
        }

        $filename = $bocFileName ? "{$bocFileName}_{$so_number}_{$suffix}.xlsx" : "{$so_number}_addendum_{$suffix}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');

        ob_clean();
        flush();

        // Write the Excel file to the output stream
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }
}
