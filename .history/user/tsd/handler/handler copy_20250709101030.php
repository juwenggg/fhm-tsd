<?php
session_start();
include("../../../connection/connection.php");
require 'vendor/autoload.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

    // Check if an AJAX request is made
    if (isset($_POST['get_so_details']) && (isset($_POST['so_number']))) {
        $so_number = $_POST['so_number'];
        
        // Prepare and execute the query to fetch sales order details
        $stmt = $pdo->prepare("SELECT so_number, prject_name, cust_name FROM so_number WHERE so_number = :so_number");

        $stmt->execute(['so_number' => $so_number]);
        $salesOrderDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        // Get user's role from the database
        $userId = $_SESSION['id'];
        // echo $userId;
        $stmt = $pdo->prepare("SELECT role_id FROM user WHERE user_id = ?");
        $stmt->execute([$userId]);
        $userRole = $stmt->fetch(PDO::FETCH_ASSOC);
        $role_id = $userRole['role_id'] ?? 0; // Default to 0 if not found

        // query to exclude types from boc_exclude_type
        // Build base query
        $sql = "
            SELECT h.*, b.* 
            FROM item_boc_header h
            JOIN item_boc_body b ON h.id = b.header_id
            WHERE h.so_number = :so_number
        ";

        // Apply assigned_to filter only if not Checker (2) or Approver (1)
        if (!in_array($role_id, [1, 2])) {
            $sql .= " AND h.assigned_to = :user_id";
        }

        // $sql = "
        //     SELECT h.*, b.*, i.*
        //     FROM item_boc_header h
        //     JOIN item_boc_body b ON h.id = b.header_id
        //     JOIN item i ON b.item_number = i.item_id
        //     WHERE h.so_number = :so_number
        // ";

        // // Apply assigned_to filter only if not Checker (2) or Approver (1)
        // if (!in_array($role_id, [1, 2])) {
        //     $sql .= " AND i.engineer_id = :user_id";
        // }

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
        ORDER BY b.boc_type, b.boc_description
    ";

        // removed query before ORDER BY
        // AND b.boc_brand NOT IN (
        //     SELECT UPPER(TRIM(exclude_brand)) 
        //     FROM boc_exclude_brand
        // )

        // Prepare and execute
        $stmt = $pdo->prepare($sql);
        $params = ['so_number' => $so_number];

        // Bind user_id only if not Checker/Approver
        if (!in_array($role_id, [1, 2])) {
            $params['user_id'] = $userId;
        }

        $stmt->execute($params);
        $itemData = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

        if ($salesOrderDetails) {
            echo json_encode([
                'success' => true,
                'so_number' => $salesOrderDetails['so_number'],
                'project_name' => $salesOrderDetails['prject_name'],
                'cust_name' => $salesOrderDetails['cust_name'],

                'items' => $itemData,
                'addendums' => $addendumMap,
                // 'assigned_staff' => $assignedStaff,
                // 'show_notification' => $showNotification,
                'components_items' => $componentsItems
            ]);
        } else {
            // No results found for this so_number
            echo json_encode([
                'success' => false,
                'message' => 'Sales order not found'
            ]);
        }
    }

    // ****************************************************************************************************************************************************************************************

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

    // ****************************************************************************************************************************************************************************************

    // SAVE CHANGES ON TABLE
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_edited_items'])) {
        $editedItems = json_decode($_POST['edited_items'], true);
        $quantityUpdates = json_decode($_POST['quantity_updates'], true);
        $addedItems = json_decode($_POST['added_items'], true);
        $userId = $_SESSION['id'];

        $affectedHeaderIds = array();
        $affectedSoNumbers = array();

        $affectedBodyIds = array();

        // Get boc_body_id, header_id and so_number to place on the affected arrays
        foreach ($editedItems as $editedItem) {
            $sql = "SELECT ib.id, h.id as header_id, h.so_number
                FROM item_boc_body ib
                JOIN item_boc_header h ON ib.header_id = h.id
                WHERE ib.boc_type = '{$editedItem['orig_type']}' 
                AND ib.boc_model = '{$editedItem['orig_model']}'
                AND ib.boc_ord_code = '{$editedItem['orig_ord_code']}'
                AND ib.boc_description = '{$editedItem['orig_description']}'
                AND ib.boc_brand = '{$editedItem['orig_brand']}'
                AND h.assigned_to = '{$userId}'";

            // echo $sql . "<br>";
                
            $result = $con->query($sql);

            if ($result->num_rows > 0) {
                // output data of each row
                while($row = $result->fetch_assoc()) {
                    $affectedBodyIds[] = $row['id'];
                    $affectedHeaderIds[] = $row['header_id'];

                    if (!in_array($row['so_number'], $affectedSoNumbers)) {
                        $affectedSoNumbers[] = $row['so_number'];
                    }
                }
            }
        }

        foreach ($quantityUpdates as $update) {
            $sql = "SELECT ib.id, h.id as header_id, h.so_number
                FROM item_boc_body ib
                JOIN item_boc_header h ON ib.header_id = h.id
                WHERE ib.boc_type = '{$update['orig_type']}' 
                AND ib.boc_model = '{$update['orig_model']}'
                AND ib.boc_ord_code = '{$update['orig_ord_code']}'
                AND ib.boc_description = '{$update['orig_description']}'
                AND ib.boc_brand = '{$update['orig_brand']}'
                AND h.boc_item_no = '{$update['boc_item_no']}'
                AND h.assigned_to = '{$userId}'";

            $result = $con->query($sql);

            if ($result->num_rows > 0) {
                // output data of each row
                while($row = $result->fetch_assoc()) {
                    $affectedBodyIds[] = $row['id'];
                    $affectedHeaderIds[] = $row['header_id'];

                    if (!in_array($row['so_number'], $affectedSoNumbers)) {
                        $affectedSoNumbers[] = $row['so_number'];
                    }
                }
            }
        }

        // Check and make sure there are no duplicate IDs in the affected arrays
        $affectedBodyIds = array_unique($affectedBodyIds);
        $affectedHeaderIds = array_unique($affectedHeaderIds);

        // Save original data to boc_batch_history before any updates
        // if (!empty($affectedBodyIds)) {
        //     $placeholders = implode(',', array_fill(0, count($affectedBodyIds), '?'));

        //     $sql = "SELECT
        //                 b.id AS boc_body_id,
        //                 b.header_id AS boc_header_id,
        //                 h.boc_qty,
        //                 h.boc_unit_of_pcs,
        //                 h.boc_panel_name,          
        //                 b.batch,
        //                 b.boc_item_qty,
        //                 b.boc_section,
        //                 b.boc_type,
        //                 b.boc_model,
        //                 b.boc_description,
        //                 b.boc_brand,
        //                 b.boc_ord_code,
        //                 b.general_remarks,
        //                 h.prepared_by
        //             FROM item_boc_body b
        //             JOIN item_boc_header h ON b.header_id = h.id
        //             WHERE b.id IN ($placeholders)";

        //     $result = $con->query($sql);

        //     if ($result->num_rows > 0) {
        //         // output data of each row
        //         while($row = $result->fetch_assoc()) {
        //             $boc_body_id = $row['boc_body_id'];
        //             $boc_header_id = $row['boc_header_id'];
        //             $boc_qty = $row['boc_qty'];
        //             $boc_unit_of_pcs = $row['boc_unit_of_pcs'];
        //             $boc_panel_name = $row['boc_panel_name'];
        //             $batch = $row['batch'];
        //             $boc_item_qty = $row['boc_item_qty'];
        //             $boc_section = $row['boc_section'];
        //             $boc_type = $row['boc_type'];
        //             $boc_model = $row['boc_model'];
        //             $boc_description = $row['boc_description'];
        //             $boc_brand = $row['boc_brand'];
        //             $boc_ord_code = $row['boc_ord_code'];
        //             $general_remarks = $row['general_remarks'];
        //             $prepared_by = $row['prepared_by'];

        //             $boc_batch_history[] = [
        //                 'boc_body_id' => $boc_body_id,
        //                 'boc_header_id' => $boc_header_id,
        //                 'boc_qty' => $boc_qty,
        //                 'boc_unit_of_pcs' => $boc_unit_of_pcs,
        //                 'boc_panel_name' => $boc_panel_name,
        //                 'batch' => $batch,
        //                 'boc_item_qty' => $boc_item_qty,
        //                 'boc_section' => $boc_section,
        //                 'boc_type' => $boc_type,
        //                 'boc_model' => $boc_model,
        //                 'boc_description' => $boc_description,
        //                 'boc_brand' => $boc_brand,
        //                 'boc_ord_code' => $boc_ord_code,
        //                 'general_remarks' => $general_remarks,
        //                 'prepared_by' => $prepared_by
        //             ];
        //         }

        //         // Insert into boc_batch_history
        //         $insertSql = "INSERT INTO boc_batch_history (
        //                         boc_body_id,
        //                         boc_header_id,
        //                         boc_qty,              
        //                         boc_unit_of_pcs,        
        //                         boc_panel_name,      
        //                         batch,
        //                         boc_item_qty,
        //                         boc_section,
        //                         boc_type,
        //                         boc_model,
        //                         boc_description,
        //                         boc_brand,
        //                         boc_ord_code,
        //                         general_remarks,
        //                         prepared_by,
        //                         date_archieved
        //                     ) VALUES (
        //                         $boc_batch_history[boc_body_id],
        //                         $boc_batch_history[boc_header_id],
        //                         $boc_batch_history[boc_qty],
        //                         $boc_batch_history[boc_unit_of_pcs],
        //                         $boc_batch_history[boc_panel_name],
        //                         $boc_batch_history[batch],
        //                         $boc_batch_history[boc_item_qty],
        //                         $boc_batch_history[boc_section],
        //                         $boc_batch_history[boc_type],
        //                         $boc_batch_history[boc_model],
        //                         $boc_batch_history[boc_description],
        //                         $boc_batch_history[boc_brand],
        //                         $boc_batch_history[boc_ord_code],
        //                         $boc_batch_history[general_remarks],
        //                         $boc_batch_history[prepared_by],
        //                         NOW()
        //                     )";

        //         $con->query($insertSql);
        //     }
        // }

        if (!empty($affectedBodyIds)) {
            $placeholders = implode(',', array_fill(0, count($affectedBodyIds), '?'));

            $sql = "SELECT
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
                    WHERE b.id IN ($placeholders)";

            // Prepare and execute the query using object-oriented style
            if ($stmt = $con->prepare($sql)) {
                // Bind the affectedBodyIds as parameters to the query
                $types = str_repeat('i', count($affectedBodyIds)); // Assuming it's an integer array
                $stmt->bind_param($types, ...$affectedBodyIds); // Unpack the array values into the query

                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    // output data of each row
                    while($row = $result->fetch_assoc()) {
                        $boc_batch_history[] = [
                            'boc_body_id' => $row['boc_body_id'],
                            'boc_header_id' => $row['boc_header_id'],
                            'boc_qty' => $row['boc_qty'],
                            'boc_unit_of_pcs' => $row['boc_unit_of_pcs'],
                            'boc_panel_name' => $row['boc_panel_name'],
                            'batch' => $row['batch'],
                            'boc_item_qty' => $row['boc_item_qty'],
                            'boc_section' => $row['boc_section'],
                            'boc_type' => $row['boc_type'],
                            'boc_model' => $row['boc_model'],
                            'boc_description' => $row['boc_description'],
                            'boc_brand' => $row['boc_brand'],
                            'boc_ord_code' => $row['boc_ord_code'],
                            'general_remarks' => $row['general_remarks'],
                            'prepared_by' => $row['prepared_by']
                        ];
                    }

                    // Insert into boc_batch_history using object-oriented style
                    $insertSql = "INSERT INTO boc_batch_history (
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
                                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

                    // Prepare the insert statement using object-oriented style
                    if ($insertStmt = $con->prepare($insertSql)) {
                        // Bind parameters dynamically for each record in the array
                        foreach ($boc_batch_history as $history) {
                            $insertStmt->bind_param(
                                'iissssssssssssss',  // Assuming all are strings except boc_body_id and boc_header_id (integers)
                                $history['boc_body_id'],
                                $history['boc_header_id'],
                                $history['boc_qty'],
                                $history['boc_unit_of_pcs'],
                                $history['boc_panel_name'],
                                $history['batch'],
                                $history['boc_item_qty'],
                                $history['boc_section'],
                                $history['boc_type'],
                                $history['boc_model'],
                                $history['boc_description'],
                                $history['boc_brand'],
                                $history['boc_ord_code'],
                                $history['general_remarks'],
                                $history['prepared_by']
                            );
                            $insertStmt->execute();
                        }
                    } else {
                        echo "Error preparing insert statement: " . $con->error;
                    }
                }
            } else {
                echo "Error preparing select statement: " . $con->error;
            }
        }

        // Update boc_body and boc_header tables with edited items
        foreach ($editedItems as $editedItem) {
            $sql = "SELECT 
                        ib.id,
                        ib.boc_item_qty,
                        ib.comp_partial_qty,
                        h.id AS header_id,
                        h.boc_item_no,
                    FROM item_boc_body ib 
                    JOIN item_boc_header h ON ib.header_id = h.id
                    WHERE ib.boc_type = '{$editedItem['orig_type']}'
                    AND ib.boc_model = '{$editedItem['orig_model']}'
                    AND ib.boc_ord_code = '{$editedItem['orig_ord_code']}'
                    AND ib.boc_description = '{$editedItem['orig_description']}'
                    AND ib.boc_brand = '{$editedItem['orig_brand']}'
                    AND h.assigned_to = '{$userId}'";

            $result = $con->query($sql);

            if ($result->num_rows > 0) {
                // output data of each row
                while($row = $result->fetch_assoc()) {
                    $boc_body_id = $row['id'];
                    $boc_item_qty = $row['boc_item_qty'];
                    $comp_partial_qty = $row['comp_partial_qty'];
                    $header_id = $row['header_id'];
                    $boc_item_no = $row['boc_item_no'];

                    $rowno = (int) $editedItem['rowNumber'];
                    $boc_item_no = $results['boc_item_no'];
                    $currentQty = (int) $results['comp_partial_qty'];
                    $maxQty = (int) $results['boc_item_qty'];
                    $newPartial = (int) $editedItem['partial'];
                    $newTotal = $currentQty + $newPartial;

                    if ($newTotal > $maxQty) {
                        $remaining = $maxQty - $currentQty;
                        echo json_encode([
                            'status' => 'error',
                            'message' => "Partial quantity ($newPartial) exceeds maximum quantity of ($maxQty) for row #$rowno. You only have $remaining remaining."
                        ]);
                        exit;
                    }

                    // $groupItems = array();

                    $groupItems[] = $results['id'];
                }
            }

            if (!empty($groupItems)) {
                $updateStmt = "UPDATE item_boc_body
                                SET comp_partial_qty = '{$newTotal}',
                                    boc_type = '{$editedItem['orig_type']}',
                                    boc_model = '{$editedItem['orig_model']}', 
                                    boc_ord_code = '{$editedItem['orig_ord_code']}',
                                    boc_description = '{$editedItem['orig_description']}', 
                                    boc_brand = '{$editedItem['orig_brand']}',
                                    current_status = 1
                                WHERE id IN (" . implode(',', $groupItems) . ")";

                $updateStmtResult = $con->query($updateStmt);
            }
        }


    }

    // ****************************************************************************************************************************************************************************************

    // original code / not working kasi di nakatanggal constraints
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

            print_r($itemDetails);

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

    // deletes child row and parent row
    // if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_item'])) {
    //     try {
    //         // Start a transaction
    //         $pdo->beginTransaction();

    //         // Get the item ID to delete
    //         $itemId = $_POST['item_id'];

    //         // Step 1: First, find the item details
    //         $stmt = $pdo->prepare("
    //             SELECT h.so_number, b.boc_type, b.boc_model, b.boc_ord_code, b.boc_description, b.boc_brand, b.header_id
    //             FROM item_boc_body b
    //             JOIN item_boc_header h ON b.header_id = h.id
    //             WHERE b.id = :id
    //         ");
    //         $stmt->execute(['id' => $itemId]);
    //         $itemDetails = $stmt->fetch(PDO::FETCH_ASSOC);

    //         if (!$itemDetails) {
    //             throw new Exception("Item not found");
    //         }

    //         // Step 2: Find all matching item_boc_body IDs (the group you're deleting)
    //         $groupIdsStmt = $pdo->prepare("
    //             SELECT b.id
    //             FROM item_boc_body b
    //             JOIN item_boc_header h ON b.header_id = h.id
    //             WHERE h.so_number = :so_number
    //             AND b.boc_type = :type
    //             AND b.boc_model = :model
    //             AND b.boc_ord_code = :ord_code
    //             AND b.boc_description = :description
    //             AND b.boc_brand = :brand
    //         ");
    //         $groupIdsStmt->execute([
    //             'so_number' => $itemDetails['so_number'],
    //             'type' => $itemDetails['boc_type'],
    //             'model' => $itemDetails['boc_model'],
    //             'ord_code' => $itemDetails['boc_ord_code'],
    //             'description' => $itemDetails['boc_description'],
    //             'brand' => $itemDetails['boc_brand']
    //         ]);

    //         $groupIds = $groupIdsStmt->fetchAll(PDO::FETCH_COLUMN);

    //         if (empty($groupIds)) {
    //             throw new Exception("No matching items found to delete.");
    //         }

    //         // Step 3: Delete related rows in boc_batch_history
    //         $inClause = implode(',', array_fill(0, count($groupIds), '?'));
    //         $deleteBatchStmt = $pdo->prepare("DELETE FROM boc_batch_history WHERE boc_body_id IN ($inClause)");
    //         $deleteBatchStmt->execute($groupIds);

    //         // Step 4: Delete the item_boc_body records
    //         $deleteGroupStmt = $pdo->prepare("DELETE FROM item_boc_body WHERE id IN ($inClause)");
    //         $deleteGroupStmt->execute($groupIds);

    //         // Step 5: Check if header has any items left
    //         $remainingItemsStmt = $pdo->prepare("
    //             SELECT COUNT(*) as remaining_items
    //             FROM item_boc_body
    //             WHERE header_id = :header_id
    //         ");
    //         $remainingItemsStmt->execute(['header_id' => $itemDetails['header_id']]);
    //         $remainingItemsCount = $remainingItemsStmt->fetch(PDO::FETCH_ASSOC)['remaining_items'];

    //         // Step 6: Delete header if no items remain
    //         if ($remainingItemsCount == 0) {
    //             $deleteHeaderStmt = $pdo->prepare("DELETE FROM item_boc_header WHERE id = :header_id");
    //             $deleteHeaderStmt->execute(['header_id' => $itemDetails['header_id']]);

    //             $updateItemStmt = $pdo->prepare("UPDATE item SET is_bocUpload = 'no' WHERE so_number = :so_number");
    //             $updateItemStmt->execute(['so_number' => $itemDetails['so_number']]);
    //         }

    //         // Commit transaction
    //         $pdo->commit();

    //         echo json_encode(['status' => 'success']);

    //     } catch (Exception $e) {
    //         $pdo->rollBack();
    //         echo json_encode([
    //             'status' => 'error',
    //             'message' => 'Failed to delete item: ' . $e->getMessage()
    //         ]);
    //     }
    //     exit;
    // }

?>