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

        foreach ($editedItems as $editedItem) {
/*************  ✨ Windsurf Command 🌟  *************/
            $sql = "SELECT ib.id, h.id as header_id, h.so_number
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
                echo "id: " . $row["id"]. " - SO#: " . $row["so_number"]. " - Header ID: " . $row["header_id"];
                if (array_key_exists("boc_type", $row)) {
                    echo " - boc_type: " . $row["boc_type"];
                }
                if (array_key_exists("boc_model", $row)) {
                    echo " - boc_model: " . $row["boc_model"];
                }
                if (array_key_exists("boc_ord_code", $row)) {
                    echo " - boc_ord_code: " . $row["boc_ord_code"];
                }
                if (array_key_exists("boc_description", $row)) {
                    echo " - boc_description: " . $row["boc_description"];
                }
                if (array_key_exists("boc_brand", $row)) {
                    echo " - boc_brand: " . $row["boc_brand"];
                }
                if (array_key_exists("assigned_to", $row)) {
                    echo " - Assigned to: " . $row["assigned_to"];
                }
                echo "<br>";
                echo "id: " . $row["id"]. " - SO#: " . $row["so_number"]. " - Header ID: " . $row["header_id"]. " - boc_type: " . $row["boc_type"]. " - boc_model: " . $row["boc_model"]. " - boc_ord_code: " . $row["boc_ord_code"]. " - boc_description: " . $row["boc_description"]. " - boc_brand: " . $row["boc_brand"]. " - Assigned to: " . $row["assigned_to"]. "<br>";
            }
            } else {
            echo "0 results";
            }
/*******  efc56cbe-1b5a-4730-bc19-5e653d3085dc  *******/

        // try {
        //     $pdo->beginTransaction();

        //     // Track affected headers and bodies
        //     $affectedHeaderIds = array();
        //     $affectedSoNumbers = array();

        //     // Track affected item_boc_body IDs for batch update
        //     $affectedBodyIds = array();

        //     // First, collect all affected body IDs from both edits and quantity updates
        //     // For edited items
        //     foreach ($editedItems as $editedItem) {
        //         $stmt = $pdo->prepare("
        //         SELECT ib.id, h.id as header_id, h.so_number
        //         FROM item_boc_body ib
        //         JOIN item_boc_header h ON ib.header_id = h.id
        //         WHERE ib.boc_type = :orig_type 
        //         AND ib.boc_model = :orig_model 
        //         AND ib.boc_ord_code = :orig_ord_code 
        //         AND ib.boc_description = :orig_description 
        //         AND ib.boc_brand = :orig_brand
        //         AND h.assigned_to = :userId 
        //     ");

        //         $stmt->execute([
        //             ':orig_type' => $editedItem['orig_type'],
        //             ':orig_model' => $editedItem['orig_model'],
        //             ':orig_ord_code' => $editedItem['orig_ord_code'],
        //             ':orig_description' => $editedItem['orig_description'],
        //             ':orig_brand' => $editedItem['orig_brand'],
        //             ':userId' => $userId
        //         ]);

        //         // naglalabas ng boc_body id, boc_header id AS header and boc_header so number
        //         $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        //         foreach ($results as $result) {
        //             $affectedBodyIds[] = $result['id'];
        //             $affectedHeaderIds[] = $result['header_id'];

        //             if (!in_array($result['so_number'], $affectedSoNumbers)) {
        //                 $affectedSoNumbers[] = $result['so_number'];
        //             }
        //         }
        //     }

        //     // For quantity updates
        //     foreach ($quantityUpdates as $update) {
        //         $originalFields = [
        //             ':boc_type' => $update['orig_type'],
        //             ':boc_model' => $update['orig_model'],
        //             ':boc_ord_code' => $update['orig_ord_code'],
        //             ':boc_description' => $update['orig_description'],
        //             ':boc_brand' => $update['orig_brand']
        //         ];

        //         $stmt = $pdo->prepare("
        //         SELECT 
        //             b.id as body_id, 
        //             b.header_id,
        //             h.so_number
        //         FROM item_boc_body b
        //         JOIN item_boc_header h ON b.header_id = h.id
        //         WHERE b.boc_type = :boc_type 
        //         AND b.boc_model = :boc_model 
        //         AND b.boc_ord_code = :boc_ord_code 
        //         AND b.boc_description = :boc_description 
        //         AND b.boc_brand = :boc_brand
        //         AND h.boc_item_no = :boc_item_no
        //         AND h.assigned_to = :userId
        //     ");

        //         $stmt->execute(array_merge($originalFields, [
        //             ':boc_item_no' => $update['boc_item_no'],
        //             ':userId' => $userId
        //         ]));

        //         $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        //         foreach ($items as $item) {
        //             $affectedBodyIds[] = $item['body_id'];
        //             $affectedHeaderIds[] = $item['header_id'];

        //             if (!in_array($item['so_number'], $affectedSoNumbers)) {
        //                 $affectedSoNumbers[] = $item['so_number'];
        //             }
        //         }
        //     }

        //     // Make sure we have unique IDs
        //     $affectedBodyIds = array_unique($affectedBodyIds);
        //     $affectedHeaderIds = array_unique($affectedHeaderIds);

        //     // STEP 1: SAVE ORIGINAL DATA TO HISTORY BEFORE ANY UPDATES
        //     if (!empty($affectedBodyIds)) {
        //         $placeholders = implode(',', array_fill(0, count($affectedBodyIds), '?'));

        //         // Retrieve current data BEFORE updating anything
        //         $stmt = $pdo->prepare("
        //         SELECT 
        //             b.id AS boc_body_id,
        //             b.header_id AS boc_header_id,
        //             h.boc_qty,                  
        //             h.boc_unit_of_pcs,         
        //             h.boc_panel_name,          
        //             b.batch,
        //             b.boc_item_qty,
        //             b.boc_section,
        //             b.boc_type,
        //             b.boc_model,
        //             b.boc_description,
        //             b.boc_brand,
        //             b.boc_ord_code,
        //             b.general_remarks,
        //             h.prepared_by
        //         FROM item_boc_body b
        //         JOIN item_boc_header h ON b.header_id = h.id
        //         WHERE b.id IN ($placeholders)
        //     ");
        //         $stmt->execute(array_values($affectedBodyIds));
        //         $currentBatchData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        //         // Insert the current data into batch history
        //         foreach ($currentBatchData as $data) {
        //             $insertStmt = $pdo->prepare("
        //             INSERT INTO boc_batch_history (
        //                 boc_body_id,
        //                 boc_header_id,
        //                 boc_qty,              
        //                 boc_unit_of_pcs,        
        //                 boc_panel_name,      
        //                 batch,
        //                 boc_item_qty,
        //                 boc_section,
        //                 boc_type,
        //                 boc_model,
        //                 boc_description,
        //                 boc_brand,
        //                 boc_ord_code,
        //                 general_remarks,
        //                 prepared_by,
        //                 date_archieved
        //             ) VALUES (
        //                 :boc_body_id,
        //                 :boc_header_id,
        //                 :boc_qty,
        //                 :boc_unit_of_pcs,
        //                 :boc_panel_name,
        //                 :batch,
        //                 :boc_item_qty,
        //                 :boc_section,
        //                 :boc_type,
        //                 :boc_model,
        //                 :boc_description,
        //                 :boc_brand,
        //                 :boc_ord_code,
        //                 :general_remarks,
        //                 :prepared_by,
        //                 NOW()
        //             )
        //         ");
        //             $insertStmt->execute($data);
        //         }
        //     }

        //     // STEP 2: NOW PROCEED WITH REGULAR UPDATES

        //     foreach ($editedItems as $editedItem) {
        //         $stmt = $pdo->prepare("
        //             SELECT ib.id, ib.boc_item_qty, ib.comp_partial_qty, h.id as header_id, h.boc_item_no
        //             FROM item_boc_body ib
        //             JOIN item_boc_header h ON ib.header_id = h.id
        //             WHERE h.so_number = :so_number
        //             AND ib.boc_type = :orig_type 
        //             AND ib.boc_model = :orig_model 
        //             AND ib.boc_ord_code = :orig_ord_code 
        //             AND ib.boc_description = :orig_description 
        //             AND ib.boc_brand = :orig_brand
        //             AND h.assigned_to = :userId 
        //         ");

        //         $stmt->execute([
        //             ':so_number' => $editedItem['so_number'],
        //             ':orig_type' => $editedItem['orig_type'],
        //             ':orig_model' => $editedItem['orig_model'],
        //             ':orig_ord_code' => $editedItem['orig_ord_code'],
        //             ':orig_description' => $editedItem['orig_description'],
        //             ':orig_brand' => $editedItem['orig_brand'],
        //             ':userId' => $userId
        //         ]);

        //         $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        //         $groupItems = array();

        //         foreach ($results as $result) {
        //             $rowno = (int) $editedItem['rowNumber'];
        //             $boc_item_no = $result['boc_item_no'];
        //             $currentQty = (int) $result['comp_partial_qty'];
        //             $maxQty = (int) $result['boc_item_qty'];
        //             $newPartial = (int) $editedItem['partial'];
        //             $newTotal = $currentQty + $newPartial;

        //             if ($newTotal > $maxQty) {
        //                 $remaining = $maxQty - $currentQty;
        //                 echo json_encode([
        //                     'status' => 'error',
        //                     'message' => "Partial quantity ($newPartial) exceeds maximum quantity of ($maxQty) for row #$rowno. You only have $remaining remaining."
        //                 ]);
        //                 exit;
        //             }

        //             $groupItems[] = $result['id'];
        //         }

        //         if (!empty($groupItems)) {
        //             $updateStmt = $pdo->prepare("
        //                 UPDATE item_boc_body
        //                 SET comp_partial_qty = :partial_qty,
        //                     boc_type = :type,
        //                     boc_model = :model, 
        //                     boc_ord_code = :ord_code,
        //                     boc_description = :description, 
        //                     boc_brand = :brand,
        //                     current_status = 1
        //                 WHERE id IN (" . implode(',', $groupItems) . ")
        //             ");

        //             $updateStmt->execute([
        //                 ':partial_qty' => $newTotal,
        //                 ':type' => $editedItem['type'],
        //                 ':model' => $editedItem['model'],
        //                 ':ord_code' => $editedItem['ord_code'],
        //                 ':description' => $editedItem['description'],
        //                 ':brand' => $editedItem['brand']
        //             ]);
        //         }
        //     }

        //     // STEP 3: Handle quantity updates with addendum tracking

        //     // Get the current suffix letters for each SO number
        //     $soSuffixes = [];
        //     foreach ($affectedSoNumbers as $soNumber) {
        //         $stmt = $pdo->prepare("
        //         SELECT MAX(addendum_file_name) as last_file
        //         FROM boc_add_deduc
        //         WHERE addendum_file_name LIKE CONCAT('%_', ?, '_%')
        //     ");
        //         $stmt->execute([$soNumber]);
        //         $result = $stmt->fetch(PDO::FETCH_ASSOC);

        //         if ($result && $result['last_file']) {
        //             // Extract the suffix from the last file name
        //             $lastFile = $result['last_file'];
        //             // Pattern to extract suffix - looks for the last underscore and gets what follows
        //             if (preg_match('/_([A-Z]\d*|\d+)\.xlsx$/', $lastFile, $matches)) {
        //                 $lastSuffix = $matches[1];

        //                 // Determine the next suffix
        //                 if ($lastSuffix === 'R') {
        //                     $nextSuffix = 'R1';
        //                 } elseif (preg_match('/^R(\d+)$/', $lastSuffix, $numMatches)) {
        //                     $num = (int) $numMatches[1];
        //                     $nextSuffix = 'R' . ($num + 1);
        //                 } else {
        //                     // Handle A-Q suffixes
        //                     $nextChar = chr(ord($lastSuffix) + 1);
        //                     $nextSuffix = $nextChar;
        //                 }
        //             } else {
        //                 $nextSuffix = 'A'; // Default if pattern doesn't match
        //             }
        //         } else {
        //             $nextSuffix = 'A'; // First file for this SO
        //         }

        //         $soSuffixes[$soNumber] = $nextSuffix;
        //     }

        //     // Collect all items for quantity updates
        //     $allItems = [];

        //     foreach ($quantityUpdates as $update) {
        //         $originalFields = [
        //             ':boc_type' => $update['orig_type'],
        //             ':boc_model' => $update['orig_model'],
        //             ':boc_ord_code' => $update['orig_ord_code'],
        //             ':boc_description' => $update['orig_description'],
        //             ':boc_brand' => $update['orig_brand']
        //         ];

        //         // Find all items in the group assigned to current user
        //         $stmt = $pdo->prepare("
        //         SELECT 
        //             b.id as body_id, 
        //             b.header_id, 
        //             (b.boc_item_qty * h.boc_qty) as orig_qty,
        //             h.boc_qty,
        //             h.boc_file_name, 
        //             h.so_number
        //         FROM item_boc_body b
        //         JOIN item_boc_header h ON b.header_id = h.id
        //         WHERE b.boc_type = :boc_type 
        //         AND b.boc_model = :boc_model 
        //         AND b.boc_ord_code = :boc_ord_code 
        //         AND b.boc_description = :boc_description 
        //         AND b.boc_brand = :boc_brand
        //         AND h.boc_item_no = :boc_item_no
        //         AND h.assigned_to = :userId
        //     ");

        //         $stmt->execute(array_merge($originalFields, [
        //             ':boc_item_no' => $update['boc_item_no'],
        //             ':userId' => $userId
        //         ]));

        //         $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        //         foreach ($items as $item) {
        //             $item['new_qty'] = $update['new_value'];
        //             $allItems[] = $item;
        //         }

        //         // echo json_encode($allItems);
        //     }

        //     // Group items by SO number for processing
        //     $itemsBySO = [];
        //     foreach ($allItems as $item) {
        //         $soNumber = $item['so_number'];
        //         if (!isset($itemsBySO[$soNumber])) {
        //             $itemsBySO[$soNumber] = [];
        //         }
        //         $itemsBySO[$soNumber][] = $item;
        //     }

        //     // Process items by SO group for add/deduc tracking
        //     foreach ($itemsBySO as $soNumber => $items) {
        //         $suffix = $soSuffixes[$soNumber];

        //         foreach ($items as $item) {
        //             // Calculate the difference
        //             $newQty = $item['new_qty'];
        //             $origQty = $item['orig_qty'];
        //             $difference = $newQty - $origQty;

        //             // Determine if it's additive or deductive
        //             $isAdditive = $difference > 0 ? 1 : 0;
        //             $isDeductive = $difference < 0 ? 1 : 0;

        //             // Generate addendum_file_name
        //             $bocFileName = $item['boc_file_name'];
        //             $baseName = pathinfo($bocFileName, PATHINFO_FILENAME);
        //             $addendumFileName = "{$baseName}_{$soNumber}_{$suffix}.xlsx";

        //             // Insert into boc_add_deduc
        //             $trackStmt = $pdo->prepare("
        //             INSERT INTO boc_add_deduc (
        //                 boc_header_id,
        //                 boc_body_id,
        //                 boc_orig_qty,
        //                 boc_new_qty,
        //                 boc_dif_qty,
        //                 additive,
        //                 deductive,
        //                 user_id,
        //                 addendum_file_name
        //             ) VALUES (
        //                 :header_id,
        //                 :body_id,
        //                 :orig_qty,
        //                 :new_qty,
        //                 :dif_qty,
        //                 :additive,
        //                 :deductive,
        //                 :user_id,
        //                 :addendum_file_name
        //             )
        //         ");

        //             // echo "Inserting into boc_add_deduc: " . json_encode($item['header_id'], $item['body_id'], $origQty, $newQty, $difference, $isAdditive, $isDeductive, $userId, $addendumFileName);

        //             $trackStmt->execute([
        //                 ':header_id' => $item['header_id'],
        //                 ':body_id' => $item['body_id'],
        //                 ':orig_qty' => $origQty,
        //                 ':new_qty' => $newQty,
        //                 ':dif_qty' => $difference,
        //                 ':additive' => $isAdditive,
        //                 ':deductive' => $isDeductive,
        //                 ':user_id' => $userId,
        //                 ':addendum_file_name' => $addendumFileName
        //             ]);

        //             // Update the quantity in item_boc_body
        //             $updateStmt = $pdo->prepare("
        //                 UPDATE item_boc_body 
        //                 SET boc_item_qty = :new_value,
        //                     current_status = 1
        //                 WHERE id = :body_id
        //             ");

        //             // echo "UPDATE item_boc_body
        //             //     SET boc_item_qty = " . ($newQty / $item['boc_qty']) . ",
        //             //         current_status = 1
        //             //     WHERE id = " . $update['item_id'] . "
        //             //     AND header_id = " . $update['boc_item_no'];

        //             // echo "Updating item_boc_body: " . json_encode([
        //             //     'newQty' => $newQty,
        //             //     'bocQty' => $item['boc_qty'],
        //             //     'bodyId' => $item['body_id'],
        //             //     'headerId' => $item['header_id'],
        //             //     'rowNumber' => $update['rowNumber']
        //             // ]);

        //             $updateStmt->execute([
        //                 ':new_value' => $newQty / $item['boc_qty'], // Convert back to per-unit quantity
        //                 ':body_id' => $update['item_id']
        //             ]);
        //         }
        //     }

        //     // STEP 4: Update prepared_by using header IDs
        //     if (!empty($affectedHeaderIds)) {
        //         $placeholders = implode(',', array_fill(0, count($affectedHeaderIds), '?'));
        //         $updatePreparedByStmt = $pdo->prepare("
        //         UPDATE item_boc_header 
        //         SET prepared_by = ? 
        //         WHERE id IN ({$placeholders})
        //     ");
        //         $params = array_merge([$userId], $affectedHeaderIds);
        //         $updatePreparedByStmt->execute($params);
        //     }

        //     // Handle newly added row
        //     if(!empty($addedItems)){
        //         foreach ($addedItems as $addedItem) {
        //             $soNumber = $_POST['so_number'];
        //             $item_no = $addedItem['boc_item_no'];

        //             // Check if header already exists
        //             $stmt = $pdo->prepare("
        //                 SELECT id
        //                 FROM item_boc_header 
        //                 WHERE so_number = :so_number AND boc_item_no = :item_no
        //             ");
        //             $stmt->execute([
        //                 ':so_number' => $soNumber,
        //                 ':item_no' => $item_no
        //             ]);

        //             $headerId = $stmt->fetch(PDO::FETCH_COLUMN);

        //             // $result = $stmt->fetch(PDO::FETCH_ASSOC);

        //             // if ($result) {
        //             //     $headerId = $result['id'];
        //             //     $bocSection = $result['boc_section'];
        //             // }

        //             // validation for header id
        //             if (!$headerId) {
        //                 echo("Header ID not found for item number: " . $item_no);
        //                 continue;
        //             }

        //             $stmt = $pdo->prepare("
        //                 SELECT batch
        //                 FROM item_boc_body 
        //                 WHERE header_id = :header_id
        //             ");
        //             $stmt->execute([
        //                 ':header_id' => $headerId
        //             ]);

        //             $batch = $stmt->fetch(PDO::FETCH_COLUMN);
        //             $newBatch = $batch + 1;

        //             $stmt = $pdo->prepare("
        //                 SELECT batch
        //                 FROM item_boc_body 
        //                 WHERE header_id = :header_id
        //             ");
        //             $stmt->execute([
        //                 ':header_id' => $headerId
        //             ]);

        //             $batch = $stmt->fetch(PDO::FETCH_COLUMN);

        //             // Insert into body table
        //             $stmt = $pdo->prepare("
        //                 INSERT INTO item_boc_body 
        //                 (header_id, boc_item_qty, boc_type, boc_model, boc_ord_code, boc_description, 
        //                 boc_brand, comp_partial_qty, boc_remarks, batch, current_status) 
        //                 VALUES 
        //                 (:header_id, :item_qty, :type, :model, :ord_code, :description, 
        //                 :brand, :partial_item_qty, :remarks, :new_batch, 1)
        //             ");
        //             $stmt->execute([
        //                 ':header_id' => $headerId,
        //                 ':item_qty' => $addedItem['boc_item_qty'],
        //                 // ':section' => $bocSection,
        //                 ':type' => $addedItem['boc_type'],
        //                 ':model' => $addedItem['boc_model'],
        //                 ':ord_code' => $addedItem['boc_ord_code'],
        //                 ':description' => $addedItem['boc_description'],
        //                 ':brand' => $addedItem['boc_brand'],
        //                 ':partial_item_qty' => $addedItem['boc_partial_qty'],
        //                 ':remarks' => '', // or set based on other input
        //                 ':new_batch' => $newBatch
        //             ]);

        //             // // to edit
        //             // $insertStmt = $pdo->prepare("
        //             //     INSERT INTO boc_batch_history (
        //             //         boc_body_id,
        //             //         boc_header_id,
        //             //         boc_qty,
        //             //         boc_unit_of_pcs,
        //             //         boc_panel_name,
        //             //         batch,
        //             //         boc_item_qty,
        //             //         boc_section,
        //             //         boc_type,
        //             //         boc_model,
        //             //         boc_description,
        //             //         boc_brand,
        //             //         boc_ord_code,
        //             //         general_remarks,
        //             //         prepared_by,
        //             //         date_archieved
        //             //     ) VALUES (
        //             //         :boc_body_id,
        //             //         :boc_header_id,
        //             //         :boc_qty,
        //             //         :boc_unit_of_pcs,
        //             //         :boc_panel_name,
        //             //         :batch,
        //             //         :boc_item_qty,
        //             //         :boc_section,
        //             //         :boc_type,
        //             //         :boc_model,
        //             //         :boc_description,
        //             //         :boc_brand,
        //             //         :boc_ord_code,
        //             //         :general_remarks,
        //             //         :prepared_by,
        //             //         NOW()
        //             //     )
        //             // ");
        //         }
        //     }

        //     // STEP 5: Update batch numbers AFTER everything else
        //     if (!empty($affectedBodyIds)) {
        //         $placeholders = implode(',', array_fill(0, count($affectedBodyIds), '?'));

        //         $batchStmt = $pdo->prepare("
        //             UPDATE item_boc_body 
        //             SET batch = COALESCE(batch, 0) + 1 
        //             WHERE id IN ($placeholders)
        //         ");

        //         // echo "SQL QUERY: UPDATE item_boc_body 
        //         // SET UPDATE item_boc_body 
        //         //     SET batch = COALESCE(batch, 0) + 1 
        //         //     WHERE id IN ($placeholders) \n";

        //         $batchStmt->execute(array_values($affectedBodyIds));
        //     }

        //     // Commit transaction
        //     $pdo->commit();

        //     echo json_encode(['status' => 'success', 'message' => 'Items and quantities updated successfully']);
        // } catch (Exception $e) {
        //     $pdo->rollBack();
        //     echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        // }
        // exit;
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