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
            SELECT h.*, b.*, bh.boc_remarks
            FROM item_boc_header h
            JOIN item_boc_body b ON h.id = b.header_id
            LEFT JOIN (
                SELECT bh1.*
                FROM boc_batch_history bh1
                WHERE bh1.batch = (
                    SELECT MAX(bh2.batch) 
                    FROM boc_batch_history bh2 
                    WHERE bh2.boc_header_id = bh1.boc_header_id 
                    AND bh2.boc_body_id = bh1.boc_body_id
                )
            ) bh ON bh.boc_header_id = h.id AND bh.boc_body_id = b.id
            WHERE h.so_number = :so_number
        ";

        // Apply assigned_to filter only if not Checker (2) or Approver (1)
        if (!in_array($role_id, [1, 2])) {
            $sql .= " AND h.assigned_to = :user_id";
        }

        //  exclusion clauses
        $sql .= "
            AND b.boc_type NOT IN (
                SELECT UPPER(TRIM(exclude_type)) 
                FROM boc_exclude_type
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
    
    // Get unique data for partial-batches-table
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_partial_batches') {
        try {

            $so_number = $_POST['so_num'];

            $headerIds = array();
            $so_numbers = array();

            // Fetch data from database
            $stmt = $pdo->prepare("
                WITH ranked_records AS (
                    SELECT DISTINCT ibb.id AS ibb_id,
                                    ibb.header_id,
                                    ibb.boc_type,
                                    ibb.boc_model,
                                    ibb.boc_ord_code,
                                    ibb.boc_description,
                                    ibb.boc_brand,
                                    ibb.boc_item_qty,
                                    ibb.comp_partial_qty,
                                    ibb.current_status,
                                    bbh.id AS bbh_id,
                                    bbh.boc_body_id,
                                    bbh.boc_remarks AS Remarks,
                                    bbh.prepared_by AS batch_Prepared,
                                    bbh.date_prepared,
                                    bbh.checked_by AS batch_Checked,
                                    bbh.date_checked,
                                    bbh.approved_by AS batch_Approved,
                                    bbh.date_approved,
                                    bbh.boc_qty AS body_qty,
                                    bbh.status,
                                    ibh.id AS ibh_id,
                                    ibh.so_number AS header_SO,
                                    ibh.boc_item_no,
                                    ibh.boc_qty,
                                    ibh.boc_panel_name,
                                    ibh.prepared_by,
                                    ibh.checked_by,
                                    ibh.approved_by,
                                    s.so_number,
                                    s.prject_name,
                                    s.cust_name,
                                    bbh.batch as final_batch,
                                    u1.fullname AS prepared_by_name,
                                    u2.fullname AS checked_by_name,
                                    u3.fullname AS approved_by_name,
                                    -- Prioritize records with non-NULL approval fields, then by bbh.id DESC
                                    ROW_NUMBER() OVER (
                                        PARTITION BY bbh.batch, s.so_number
                                        ORDER BY 
                                            CASE WHEN ibh.prepared_by IS NOT NULL 
                                                AND ibh.checked_by IS NOT NULL 
                                                AND ibh.approved_by IS NOT NULL 
                                                THEN 0
                                            WHEN ibh.prepared_by IS NOT NULL 
                                                AND ibh.checked_by IS NOT NULL 
                                                THEN 1
                                            ELSE 2 END,
                                            bbh.id DESC
                                    ) as rn
                    FROM boc_batch_history bbh
                    JOIN item_boc_header ibh ON bbh.boc_header_id = ibh.id
                    JOIN item_boc_body ibb ON ibb.header_id = ibh.id
                    JOIN so_number s ON ibh.so_number = s.so_number
                    LEFT JOIN user u1 ON bbh.prepared_by = u1.user_id  -- Changed from ibh.prepared_by
                    LEFT JOIN user u2 ON bbh.checked_by = u2.user_id   -- Changed from ibh.checked_by
                    LEFT JOIN user u3 ON bbh.approved_by = u3.user_id  -- Changed from ibh.approved_by
                    WHERE s.so_number = :so_number
                    AND bbh.status IN (0, 1, 2, 3)
                )
                SELECT *
                FROM ranked_records
                WHERE rn = 1;
            ");

            $stmt->execute([
                ':so_number' => $so_number
            ]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    
    // Get unique data for partial-batches-table
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_disapproved_partial_batches') {
        try {

            $so_number = $_POST['so_num'];

            $headerIds = array();
            $so_numbers = array();

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT ibb.id AS ibb_id,
                    ibb.header_id,
                    ibb.boc_type,
                    ibb.boc_model,
                    ibb.boc_ord_code,
                    ibb.boc_description,
                    ibb.boc_brand,
                    ibb.boc_item_qty,
                    ibb.comp_partial_qty,
                    ibb.current_status,

                    bbh.id AS bbh_id,
                    bbh.boc_body_id,
                    bbh.boc_remarks AS Remarks,
                    bbh.prepared_by,
                    bbh.date_prepared,
                    bbh.checked_by,
                    bbh.date_checked,
                    bbh.checker_remarks,
                    bbh.approved_by,
                    bbh.date_approved,
                    bbh.approver_remarks,
                    bbh.boc_qty AS body_qty,

                    ibh.id AS ibh_id,
                    ibh.so_number AS header_SO,
                    ibh.boc_item_no,
                    ibh.boc_qty,
                    ibh.boc_panel_name,s.so_number,
                    s.prject_name,
                    s.cust_name,
                    bbh.batch as final_batch,
                    u1.fullname AS prepared_by_name, 
                    u2.fullname AS checked_by_name, 
                    u3.fullname AS approved_by_name
                FROM boc_batch_history bbh
                LEFT JOIN item_boc_body ibb ON ibb.id = bbh.boc_body_id
                LEFT JOIN item_boc_header ibh ON ibh.id = ibb.header_id
                LEFT JOIN so_number s ON ibh.so_number = s.so_number
                LEFT JOIN user u1 ON bbh.prepared_by = u1.user_id
                LEFT JOIN user u2 ON bbh.checked_by = u2.user_id
                LEFT JOIN user u3 ON bbh.approved_by = u3.user_id
                WHERE ibh.so_number = :so_number
                AND bbh.status IN (4, 5)
                AND bbh.checked_by IS NOT NULL
                AND bbh.approved_by IS NOT NULL
                GROUP BY bbh.batch
            ");

            $stmt->execute([
                ':so_number' => $so_number
            ]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    
    // Get all data for partial-batches-table
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_partial_batches_info') {
        try {

            $so_number = $_POST['so_num'];
            $batch = $_POST['batch'];

            $headerIds = array();
            $so_numbers = array();

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT DISTINCT 
                    ibb.id AS ibb_id,
                    ibb.header_id,
                    ibb.boc_type,
                    ibb.boc_model,
                    ibb.boc_ord_code,
                    ibb.boc_description,
                    ibb.boc_brand,
                    ibb.boc_item_qty,
                    ibb.comp_partial_qty,

                    bbh.id AS bbh_id,
                    bbh.boc_body_id,
                    bbh.batch,
                    bbh.boc_remarks AS Remarks,
                    bbh.prepared_by,
                    bbh.date_prepared,
                    bbh.checked_by,
                    bbh.date_checked,
                    bbh.approved_by,
                    bbh.date_approved,
                    bbh.boc_qty AS body_qty,

                    ibh.id AS ibh_id,
                    ibh.so_number,
                    ibh.boc_item_no,
                    ibh.boc_qty,
                    ibh.boc_panel_name,

                    s.so_number,
                    s.prject_name,
                    s.cust_name,

                    u1.fullname AS prepared_by_name, 
                    u2.fullname AS checked_by_name, 
                    u3.fullname AS approved_by_name

                FROM boc_batch_history bbh
                JOIN item_boc_body ibb ON ibb.id = bbh.boc_body_id
                JOIN item_boc_header ibh ON ibb.header_id = ibh.id
                JOIN so_number s ON ibh.so_number = s.so_number

                LEFT JOIN user u1 ON bbh.prepared_by = u1.user_id
                LEFT JOIN user u2 ON bbh.checked_by = u2.user_id
                LEFT JOIN user u3 ON bbh.approved_by = u3.user_id

                WHERE s.so_number = :so_number
                AND bbh.batch = :batch
                AND bbh.status IN (0, 1, 2)
                GROUP BY bbh.id
            ");
            $stmt->execute([
                ':so_number' => $so_number,
                ':batch' => $batch
            ]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    
    // Get all data for partial-batches-table
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_disapproved_partial_batches_info') {
        try {

            $so_number = $_POST['so_num'];
            $batch = $_POST['batch'];

            $headerIds = array();
            $so_numbers = array();

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT DISTINCT 
                    ibb.id AS ibb_id,
                    ibb.header_id,
                    ibb.boc_type,
                    ibb.boc_model,
                    ibb.boc_ord_code,
                    ibb.boc_description,
                    ibb.boc_brand,
                    ibb.boc_item_qty,
                    ibb.comp_partial_qty,

                    bbh.id AS bbh_id,
                    bbh.boc_body_id,
                    bbh.batch,
                    bbh.boc_remarks AS Remarks,
                    bbh.prepared_by,
                    bbh.date_prepared,
                    bbh.checked_by,
                    bbh.date_checked,
                    bbh.approved_by,
                    bbh.date_approved,
                    bbh.boc_qty AS body_qty,

                    ibh.id AS ibh_id,
                    ibh.so_number,
                    ibh.boc_item_no,
                    ibh.boc_qty,
                    ibh.boc_panel_name,

                    s.so_number,
                    s.prject_name,
                    s.cust_name,

                    u1.fullname AS prepared_by_name, 
                    u2.fullname AS checked_by_name, 
                    u3.fullname AS approved_by_name

                FROM boc_batch_history bbh
                JOIN item_boc_body ibb ON ibb.id = bbh.boc_body_id
                JOIN item_boc_header ibh ON ibb.header_id = ibh.id
                JOIN so_number s ON ibh.so_number = s.so_number

                LEFT JOIN user u1 ON bbh.prepared_by = u1.user_id
                LEFT JOIN user u2 ON bbh.checked_by = u2.user_id
                LEFT JOIN user u3 ON bbh.approved_by = u3.user_id

                WHERE s.so_number = :so_number
                AND bbh.batch = :batch
                AND bbh.status IN (4, 5)
                GROUP BY bbh.id
            ");
            $stmt->execute([
                ':so_number' => $so_number,
                ':batch' => $batch
            ]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    
    // Get all data for drafts-table
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_drafts') {
        try {

            $so_number = $_POST['so_num'];

            $headerIds = array();
            $so_numbers = array();

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT 
                    ibb.id AS ibb_id, 
                    ibh.id AS ibh_id, 
                    ibh.so_number,
                    bbh.id AS bbh_id,
                    bbh.boc_body_id,
                    bbh.boc_header_id,
                    ibb.batch,
                    bbh.boc_remarks,
                    bbh.boc_qty,
                    bbh.general_remarks,
                    bbh.date_time_drafted
                FROM item_boc_body ibb 
                JOIN item_boc_header ibh ON ibb.header_id = ibh.id
                LEFT JOIN boc_batch_history bbh ON bbh.boc_header_id = ibh.id
                AND bbh.boc_body_id = ibb.id
                WHERE ibh.so_number = :so_number
                    AND bbh.status = 3
                GROUP BY 
                    bbh.general_remarks, 
                    bbh.date_time_drafted, 
                    ibh.so_number,
                    ibb.batch;
            ");
            $stmt->execute([
                ':so_number' => $so_number
            ]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    
    // Get all data for drafts-info-table
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_drafts_info') {
        $so_number = $_POST['so_num'];
        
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
            SELECT h.*, b.*, bh.boc_remarks
            FROM item_boc_header h
            JOIN item_boc_body b ON h.id = b.header_id
            LEFT JOIN (
                SELECT bh1.*
                FROM boc_batch_history bh1
                WHERE bh1.batch = (
                    SELECT MAX(bh2.batch) 
                    FROM boc_batch_history bh2 
                    WHERE bh2.boc_header_id = bh1.boc_header_id 
                    AND bh2.boc_body_id = bh1.boc_body_id
                )
            ) bh ON bh.boc_header_id = h.id AND bh.boc_body_id = b.id
            WHERE h.so_number = :so_number
        ";

        // Apply assigned_to filter only if not Checker (2) or Approver (1)
        if (!in_array($role_id, [1, 2])) {
            $sql .= " AND h.assigned_to = :user_id";
        }

        //  exclusion clauses
        $sql .= "
            AND b.boc_type NOT IN (
                SELECT UPPER(TRIM(exclude_type)) 
                FROM boc_exclude_type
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

    // SAVE CHANGES ON TABLE
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_edited_items'])) {
        $editedItems = json_decode($_POST['edited_items'], true);
        $quantityUpdates = json_decode($_POST['quantity_updates'], true);
        $quantityAddition = json_decode($_POST['quantity_addition'], true);
        $addedItems = json_decode($_POST['added_items'], true);
        $partialItems = json_decode($_POST['partial_items'], true);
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

                // naglalabas ng boc_body id, boc_header id AS header and boc_header so number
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

            // For partial items
            foreach ($partialItems as $partialItem) {
                $originalFields = [
                    ':qty' => $partialItem['qty'],
                    ':orig_type' => $partialItem['orig_type'],
                    ':orig_model' => $partialItem['orig_model'],
                    ':orig_ord_code' => $partialItem['orig_ord_code'],
                    ':orig_description' => $partialItem['orig_description'],
                    ':orig_brand' => $partialItem['orig_brand']
                ];

                $stmt = $pdo->prepare("
                    SELECT 
                        b.id as body_id, 
                        b.header_id,
                        h.so_number
                    FROM item_boc_body b
                    JOIN item_boc_header h ON b.header_id = h.id
                    WHERE b.boc_type = :orig_type 
                    AND b.boc_model = :orig_model 
                    AND b.boc_ord_code = :orig_ord_code 
                    AND b.boc_description = :orig_description 
                    AND b.boc_brand = :orig_brand
                    AND h.boc_qty = :qty
                    AND h.assigned_to = :userId
                ");

                $stmt->execute(array_merge($originalFields, [
                    ':userId' => $userId
                ]));

                $partials = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($partials as $partial) {
                    $affectedBodyIds[] = $partial['body_id'];
                    $affectedHeaderIds[] = $partial['header_id'];

                    if (!in_array($partial['so_number'], $affectedSoNumbers)) {
                        $affectedSoNumbers[] = $partial['so_number'];
                    }
                }
            }

            // Make sure we have unique IDs
            $affectedBodyIds = array_unique($affectedBodyIds);
            $affectedHeaderIds = array_unique($affectedHeaderIds);

            // STEP 1: SAVE ORIGINAL DATA TO HISTORY BEFORE ANY UPDATES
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

            if (!empty($quantityUpdates)) {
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

                    // echo json_encode($allItems);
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
                            SET boc_item_qty = :new_value
                                
                            WHERE id = :body_id
                        ");

                        // current_status = 1

                        $updateStmt->execute([
                            ':new_value' => $newQty / $item['boc_qty'],
                            ':body_id' => $item['body_id']
                        ]);
                    }
                }
            }

            if (!empty($quantityAddition)) {
                foreach ($quantityAddition as $addition) {
                    $originalFields = [
                        ':boc_type' => $addition['orig_type'],
                        ':boc_model' => $addition['orig_model'],
                        ':boc_ord_code' => $addition['orig_ord_code'],
                        ':boc_description' => $addition['orig_description'],
                        ':boc_brand' => $addition['orig_brand']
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
                        ':boc_item_no' => $addition['boc_item_no'],
                        ':userId' => $userId
                    ]));

                    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    if (!empty($items)) {
                        foreach ($items as $item) {
                            $newQty = $addition['boc_item_qty'];
                            $updateStmt = $pdo->prepare("
                                UPDATE item_boc_body 
                                SET boc_item_qty = :new_value
                                    
                                WHERE id = :body_id
                            ");
                            $updateStmt->execute([
                                ':new_value' => $newQty / $item['boc_qty'], // Convert back to per-unit quantity
                                ':body_id' => $addition['item_id']
                            ]);

                            // current_status = 1
                        }
                    } else {
                        $soNumber = $_POST['so_number'];
                        $item_no = $addition['boc_item_no'];

                        // Check if header already exists
                        $stmt = $pdo->prepare("
                            SELECT h.id, h.boc_qty, b.boc_section
                            FROM item_boc_header h
                            JOIN item_boc_body b ON h.id = b.header_id
                            WHERE so_number = :so_number AND boc_item_no = :item_no
                        ");
                        $stmt->execute([
                            ':so_number' => $soNumber,
                            ':item_no' => $item_no
                        ]);

                        $result = $stmt->fetch(PDO::FETCH_ASSOC);

                        if ($result) {
                            $headerId = $result['id'];
                            $boc_qty = $result['boc_qty'];
                            $bocSection = $result['boc_section'];
                        }

                        // validation for header id
                        if (!$headerId) {
                            echo("Header ID not found for item number: " . $item_no);
                            continue;
                        }

                        $stmt = $pdo->prepare("
                            SELECT batch
                            FROM item_boc_body 
                            WHERE header_id = :header_id
                        ");
                        $stmt->execute([
                            ':header_id' => $headerId
                        ]);

                        $batch = $stmt->fetch(PDO::FETCH_COLUMN);
                        // $newBatch = $batch + 1;

                        // Insert into body table
                        $stmt = $pdo->prepare("
                            INSERT INTO item_boc_body 
                            (header_id, boc_item_qty, boc_type, boc_model, boc_ord_code, boc_description, 
                            boc_brand, comp_partial_qty, boc_section, boc_remarks, batch) 
                            VALUES 
                            (:header_id, :item_qty, :type, :model, :ord_code, :description, 
                            :brand, :partial_item_qty, :bocSection, :remarks, :new_batch)
                        ");

                        // current_status = 1

                        $stmt->execute([
                            ':header_id' => $headerId,
                            ':item_qty' => $addition['boc_item_qty'] / $boc_qty, // Convert to per-unit quantity
                            ':type' => $addition['orig_type'],
                            ':model' => $addition['orig_model'],
                            ':ord_code' => $addition['orig_ord_code'],
                            ':description' => $addition['orig_description'],
                            ':brand' => $addition['orig_brand'],
                            ':partial_item_qty' => $addition['orig_partial'],
                            ':bocSection' => $bocSection,
                            ':remarks' => '', // or set based on other input
                            ':new_batch' => $batch
                        ]);
                    }
                }
            }

            // STEP 2: NOW PROCEED WITH REGULAR UPDATES

            if (!empty($editedItems)) {
                foreach ($editedItems as $editedItem) {
                    $stmt = $pdo->prepare("
                        SELECT ib.id, ib.boc_item_qty, ib.comp_partial_qty, h.id as header_id, h.boc_item_no
                        FROM item_boc_body ib
                        JOIN item_boc_header h ON ib.header_id = h.id
                        WHERE h.so_number = :so_number
                        AND ib.boc_type = :orig_type 
                        AND ib.boc_model = :orig_model 
                        AND ib.boc_ord_code = :orig_ord_code 
                        AND ib.boc_description = :orig_description 
                        AND ib.boc_brand = :orig_brand
                        AND h.assigned_to = :userId 
                    ");

                    $stmt->execute([
                        ':so_number' => $editedItem['so_number'],
                        ':orig_type' => $editedItem['orig_type'],
                        ':orig_model' => $editedItem['orig_model'],
                        ':orig_ord_code' => $editedItem['orig_ord_code'],
                        ':orig_description' => $editedItem['orig_description'],
                        ':orig_brand' => $editedItem['orig_brand'],
                        ':userId' => $userId
                    ]);

                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    $groupItems = array_column($results, 'id');

                    if (!empty($groupItems)) {
                        $updateStmt = $pdo->prepare("
                            UPDATE item_boc_body
                            SET boc_type = :type,
                                boc_model = :model, 
                                boc_ord_code = :ord_code,
                                boc_description = :description, 
                                boc_brand = :brand
                                
                            WHERE id IN (" . implode(',', $groupItems) . ")
                        ");

                        // current_status = 1

                        $updateStmt->execute([
                            ':type' => $editedItem['type'],
                            ':model' => $editedItem['model'],
                            ':ord_code' => $editedItem['ord_code'],
                            ':description' => $editedItem['description'],
                            ':brand' => $editedItem['brand']
                        ]);
                    }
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

            // Handle newly added row
            if(!empty($addedItems)){
                foreach ($addedItems as $addedItem) {
                    $soNumber = $_POST['so_number'];
                    $item_no = $addedItem['boc_item_no'];

                    // Check if header already exists
                    $stmt = $pdo->prepare("
                        SELECT h.id, h.boc_qty, b.boc_section
                        FROM item_boc_header h
                        JOIN item_boc_body b ON h.id = b.header_id
                        WHERE so_number = :so_number AND boc_item_no = :item_no
                    ");
                    $stmt->execute([
                        ':so_number' => $soNumber,
                        ':item_no' => $item_no
                    ]);

                    // $headerId = $stmt->fetch(PDO::FETCH_COLUMN);

                    $result = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($result) {
                        $headerId = $result['id'];
                        $boc_qty = $result['boc_qty'];
                        $bocSection = $result['boc_section'];
                    }

                    // validation for header id
                    if (!$headerId) {
                        echo("Header ID not found for item number: " . $item_no);
                        continue;
                    }

                    $stmt = $pdo->prepare("
                        SELECT batch
                        FROM item_boc_body 
                        WHERE header_id = :header_id
                    ");
                    $stmt->execute([
                        ':header_id' => $headerId
                    ]);

                    $batch = $stmt->fetch(PDO::FETCH_COLUMN);
                    // $newBatch = $batch + 1;

                    // Insert into body table
                    $stmt = $pdo->prepare("
                        INSERT INTO item_boc_body 
                        (header_id, boc_item_qty, boc_type, boc_model, boc_ord_code, boc_description, 
                        boc_brand, boc_section, boc_remarks, batch) 
                        VALUES 
                        (:header_id, :item_qty, :type, :model, :ord_code, :description, 
                        :brand, :section, :remarks, :new_batch)
                    ");

                    // current_status = 1

                    $stmt->execute([
                        ':header_id' => $headerId,
                        ':item_qty' => $addedItem['boc_item_qty'] / $boc_qty, // Convert to per-unit quantity
                        ':section' => $bocSection,
                        ':type' => $addedItem['boc_type'],
                        ':model' => $addedItem['boc_model'],
                        ':ord_code' => $addedItem['boc_ord_code'],
                        ':description' => $addedItem['boc_description'],
                        ':brand' => $addedItem['boc_brand'],
                        ':remarks' => '', // or set based on other input
                        ':new_batch' => $batch
                    ]);
                }
            }

            // Handle partial items
            // if (!empty($partialItems)) {
            //     // Get the latest batch ONCE before processing any items
            //     $soNumber = $_POST['so_number'];
                
            //     $batchStmt = $pdo->prepare("
            //         SELECT 
            //             COALESCE(MAX(ibb.batch), 0) as latest_batch
            //         FROM boc_batch_history bbh
            //         JOIN item_boc_body ibb ON bbh.boc_body_id = ibb.id
            //         JOIN item_boc_header ibh ON bbh.boc_header_id = ibh.id
            //         WHERE ibh.so_number = :so_number
            //     ");

            //     $batchStmt->execute([':so_number' => $soNumber]);
            //     $latestBatchResult = $batchStmt->fetch(PDO::FETCH_ASSOC);
            //     $newBatch = $latestBatchResult['latest_batch'] + 1;

            //     foreach ($partialItems as $partialItem) {
            //         $stmt = $pdo->prepare("
            //             SELECT ib.id, ib.boc_item_qty, ib.comp_partial_qty, h.id as header_id, h.boc_item_no
            //             FROM item_boc_body ib
            //             JOIN item_boc_header h ON ib.header_id = h.id
            //             WHERE h.so_number = :so_number
            //             AND h.boc_item_no = :itemNo
            //             AND h.boc_qty = :qty
            //             AND ib.boc_type = :orig_type 
            //             AND ib.boc_model = :orig_model 
            //             AND ib.boc_ord_code = :orig_ord_code
            //             AND ib.boc_description = :orig_description 
            //             AND ib.boc_brand = :orig_brand
            //             AND h.assigned_to = :userId
            //         ");

            //         $stmt->execute([
            //             ':so_number' => $soNumber,
            //             ':itemNo' => $partialItem['item_no'],
            //             ':qty' => $partialItem['qty'],
            //             ':orig_type' => $partialItem['orig_type'],
            //             ':orig_model' => $partialItem['orig_model'],
            //             ':orig_ord_code' => $partialItem['orig_ord_code'],
            //             ':orig_description' => $partialItem['orig_description'],
            //             ':orig_brand' => $partialItem['orig_brand'],
            //             ':userId' => $userId
            //         ]);

            //         $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            //         $groupItems = array_column($results, 'id');

            //         // Skip if no items found
            //         if (empty($groupItems)) {
            //             continue;
            //         }

            //         $placeholders = implode(',', array_fill(0, count($groupItems), '?'));
            //         $firstItem = current($results);

            //         // Determine partial quantity
            //         if ($firstItem['comp_partial_qty'] != 0) {
            //             $partialQty = $firstItem['comp_partial_qty'] + $partialItem['new_value'];
            //         } else {
            //             $partialQty = $partialItem['new_value'];
            //         }

            //         // Update both comp_partial_qty AND batch in one query
            //         // All IDs in this group get the SAME batch number
            //         $updateStmt = $pdo->prepare("
            //             UPDATE item_boc_body
            //             SET comp_partial_qty = ?,
            //                 batch = ?,
            //                 current_status = 1
            //             WHERE id IN ($placeholders)
            //         ");

            //         $params = [$partialQty, $newBatch];
            //         $params = array_merge($params, $groupItems);
            //         $updateStmt->execute($params);

            //         // Get the updated data for batch history (using the SAME $placeholders and $groupItems)
            //         $stmt = $pdo->prepare("
            //             SELECT 
            //                 b.id AS boc_body_id,
            //                 b.header_id AS boc_header_id,
            //                 b.batch,
            //                 h.prepared_by,
            //                 b.comp_partial_qty AS boc_qty,
            //                 b.general_remarks_draft_title
            //             FROM item_boc_body b
            //             JOIN item_boc_header h ON b.header_id = h.id
            //             WHERE b.id IN ($placeholders)
            //         ");
                    
            //         $stmt->execute($groupItems);
            //         $currentBatchData = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
            //         // Insert the current data into batch history
            //         foreach ($currentBatchData as $data) {
            //             $insertStmt = $pdo->prepare("
            //                 INSERT INTO boc_batch_history (
            //                     boc_body_id,
            //                     boc_header_id,
            //                     batch,
            //                     boc_remarks,
            //                     prepared_by,
            //                     date_prepared,
            //                     boc_qty,
            //                     general_remarks
            //                 ) VALUES (
            //                     :boc_body_id,
            //                     :boc_header_id,
            //                     :batch,
            //                     :boc_remarks,
            //                     :prepared_by,
            //                     NOW(),
            //                     :boc_qty,
            //                     :general_remarks
            //                 )
            //             ");

            //             $insertStmt->execute([
            //                 ':boc_body_id' => $data['boc_body_id'],
            //                 ':boc_header_id' => $data['boc_header_id'], 
            //                 ':batch' => $data['batch'],
            //                 ':boc_remarks' => $partialItem['remarks'],
            //                 ':prepared_by' => $data['prepared_by'],
            //                 ':boc_qty' => $data['boc_qty'],
            //                 ':general_remarks' => $data['general_remarks_draft_title']
            //             ]);
            //         }
            //     }
            // }

            // EQUALS NA YUNG BOC_ITEM_QTY AND COMP_PARTIAL_QTY, PERO MAY REMAINING PA DIN
            // if (!empty($partialItems)) {
            //     // Get the latest batch ONCE before processing any items
            //     $soNumber = $_POST['so_number'];
                
            //     $batchStmt = $pdo->prepare("
            //         SELECT 
            //             COALESCE(MAX(ibb.batch), 0) as latest_batch
            //         FROM boc_batch_history bbh
            //         JOIN item_boc_body ibb ON bbh.boc_body_id = ibb.id
            //         JOIN item_boc_header ibh ON bbh.boc_header_id = ibh.id
            //         WHERE ibh.so_number = :so_number
            //     ");

            //     $batchStmt->execute([':so_number' => $soNumber]);
            //     $latestBatchResult = $batchStmt->fetch(PDO::FETCH_ASSOC);
            //     $newBatch = $latestBatchResult['latest_batch'] + 1;

            //     foreach ($partialItems as $partialItem) {
            //         $stmt = $pdo->prepare("
            //             SELECT ib.id, ib.boc_item_qty, ib.comp_partial_qty, h.id as header_id, h.boc_item_no, h.boc_qty
            //             FROM item_boc_body ib
            //             JOIN item_boc_header h ON ib.header_id = h.id
            //             WHERE h.so_number = :so_number
            //             AND h.boc_item_no = :itemNo
            //             AND h.boc_qty = :qty
            //             AND ib.boc_type = :orig_type 
            //             AND ib.boc_model = :orig_model 
            //             AND ib.boc_ord_code = :orig_ord_code
            //             AND ib.boc_description = :orig_description 
            //             AND ib.boc_brand = :orig_brand
            //             AND h.assigned_to = :userId
            //         ");

            //         $stmt->execute([
            //             ':so_number' => $soNumber,
            //             ':itemNo' => $partialItem['item_no'],
            //             ':qty' => $partialItem['qty'],
            //             ':orig_type' => $partialItem['orig_type'],
            //             ':orig_model' => $partialItem['orig_model'],
            //             ':orig_ord_code' => $partialItem['orig_ord_code'],
            //             ':orig_description' => $partialItem['orig_description'],
            //             ':orig_brand' => $partialItem['orig_brand'],
            //             ':userId' => $userId
            //         ]);

            //         $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            //         // Skip if no items found
            //         if (empty($results)) {
            //             continue;
            //         }

            //         // Calculate total boc_item_qty for this group
            //         $totalBocItemQty = array_sum(array_column($results, 'boc_item_qty'));
                    
            //         // Get existing partial qty (from first item since they should all be the same)
            //         $existingPartialQty = $results[0]['comp_partial_qty'];
                    
            //         // Calculate new total partial qty
            //         $newTotalPartialQty = $existingPartialQty + $partialItem['new_value'];
                    
            //         // Ensure we don't exceed the total boc_item_qty
            //         if ($newTotalPartialQty > $totalBocItemQty) {
            //             $newTotalPartialQty = $totalBocItemQty;
            //         }

            //         // Distribute the partial quantity proportionally
            //         $remainingPartialQty = $newTotalPartialQty;
            //         $processedItems = [];
                    
            //         // Sort results by boc_item_qty in descending order to handle rounding better
            //         usort($results, function($a, $b) {
            //             return $b['boc_item_qty'] - $a['boc_item_qty'];
            //         });
                    
            //         foreach ($results as $index => $item) {
            //             if ($index === count($results) - 1) {
            //                 // Last item gets whatever is remaining to handle rounding
            //                 $distributedQty = $remainingPartialQty;
            //             } else {
            //                 // Calculate proportional amount
            //                 $proportion = $item['boc_item_qty'] / $totalBocItemQty;
            //                 $distributedQty = floor($newTotalPartialQty * $proportion);
                            
            //                 // Ensure we don't exceed the item's boc_item_qty
            //                 if ($distributedQty > $item['boc_item_qty']) {
            //                     $distributedQty = $item['boc_item_qty'];
            //                 }
            //             }
                        
            //             $remainingPartialQty -= $distributedQty;
            //             $processedItems[] = [
            //                 'id' => $item['id'],
            //                 'distributed_qty' => $distributedQty,
            //                 'boc_item_qty' => $item['boc_item_qty']
            //             ];
            //         }

            //         // Update each item with its distributed quantity
            //         foreach ($processedItems as $processedItem) {
            //             $updateStmt = $pdo->prepare("
            //                 UPDATE item_boc_body
            //                 SET comp_partial_qty = ?,
            //                     batch = ?,
            //                     current_status = 1
            //                 WHERE id = ?
            //             ");

            //             $updateStmt->execute([
            //                 $processedItem['distributed_qty'],
            //                 $newBatch,
            //                 $processedItem['id']
            //             ]);
            //         }

            //         // Get the updated data for batch history
            //         $groupItems = array_column($processedItems, 'id');
            //         $placeholders = implode(',', array_fill(0, count($groupItems), '?'));
                    
            //         $stmt = $pdo->prepare("
            //             SELECT 
            //                 b.id AS boc_body_id,
            //                 b.header_id AS boc_header_id,
            //                 b.batch,
            //                 h.prepared_by,
            //                 b.comp_partial_qty AS boc_qty,
            //                 b.general_remarks_draft_title
            //             FROM item_boc_body b
            //             JOIN item_boc_header h ON b.header_id = h.id
            //             WHERE b.id IN ($placeholders)
            //         ");
                    
            //         $stmt->execute($groupItems);
            //         $currentBatchData = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
            //         // Insert the current data into batch history
            //         foreach ($currentBatchData as $data) {
            //             $insertStmt = $pdo->prepare("
            //                 INSERT INTO boc_batch_history (
            //                     boc_body_id,
            //                     boc_header_id,
            //                     batch,
            //                     boc_remarks,
            //                     prepared_by,
            //                     date_prepared,
            //                     boc_qty,
            //                     general_remarks
            //                 ) VALUES (
            //                     :boc_body_id,
            //                     :boc_header_id,
            //                     :batch,
            //                     :boc_remarks,
            //                     :prepared_by,
            //                     NOW(),
            //                     :boc_qty,
            //                     :general_remarks
            //                 )
            //             ");

            //             $insertStmt->execute([
            //                 ':boc_body_id' => $data['boc_body_id'],
            //                 ':boc_header_id' => $data['boc_header_id'], 
            //                 ':batch' => $data['batch'],
            //                 ':boc_remarks' => $partialItem['remarks'],
            //                 ':prepared_by' => $data['prepared_by'],
            //                 ':boc_qty' => $data['boc_qty'],
            //                 ':general_remarks' => $data['general_remarks_draft_title']
            //             ]);
            //         }
            //     }
            // }

            // OKAY NA PO (WALA PALA YUNG COMPUTATION NG SUM)
            // if (!empty($partialItems)) {
            //     // Get the latest batch ONCE before processing any items
            //     $soNumber = $_POST['so_number'];
                
            //     $batchStmt = $pdo->prepare("
            //         SELECT 
            //             COALESCE(MAX(ibb.batch), 0) as latest_batch
            //         FROM boc_batch_history bbh
            //         JOIN item_boc_body ibb ON bbh.boc_body_id = ibb.id
            //         JOIN item_boc_header ibh ON bbh.boc_header_id = ibh.id
            //         WHERE ibh.so_number = :so_number
            //     ");

            //     $batchStmt->execute([':so_number' => $soNumber]);
            //     $latestBatchResult = $batchStmt->fetch(PDO::FETCH_ASSOC);
            //     $newBatch = $latestBatchResult['latest_batch'] + 1;

            //     foreach ($partialItems as $partialItem) {
            //         $stmt = $pdo->prepare("
            //             SELECT ib.id, ib.boc_item_qty, ib.comp_partial_qty, h.id as header_id, h.boc_item_no, h.boc_qty
            //             FROM item_boc_body ib
            //             JOIN item_boc_header h ON ib.header_id = h.id
            //             WHERE h.so_number = :so_number
            //             AND h.boc_item_no = :itemNo
            //             AND h.boc_qty = :qty
            //             AND ib.boc_type = :orig_type 
            //             AND ib.boc_model = :orig_model 
            //             AND ib.boc_ord_code = :orig_ord_code
            //             AND ib.boc_description = :orig_description 
            //             AND ib.boc_brand = :orig_brand
            //             AND h.assigned_to = :userId
            //         ");

            //         $stmt->execute([
            //             ':so_number' => $soNumber,
            //             ':itemNo' => $partialItem['item_no'],
            //             ':qty' => $partialItem['qty'],
            //             ':orig_type' => $partialItem['orig_type'],
            //             ':orig_model' => $partialItem['orig_model'],
            //             ':orig_ord_code' => $partialItem['orig_ord_code'],
            //             ':orig_description' => $partialItem['orig_description'],
            //             ':orig_brand' => $partialItem['orig_brand'],
            //             ':userId' => $userId
            //         ]);

            //         $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            //         // Skip if no items found
            //         if (empty($results)) {
            //             continue;
            //         }

            //         // Calculate the actual total quantity (boc_qty × boc_item_qty for each item)
            //         $totalActualQty = 0;
            //         foreach ($results as $item) {
            //             $totalActualQty += ($item['boc_item_qty'] * $partialItem['qty']); // Using qty from partialItem which is h.boc_qty
            //         }
                    
            //         // Get existing partial qty (from first item since they should all be the same)
            //         $existingPartialQty = $results[0]['comp_partial_qty'];
                    
            //         // Calculate new total partial qty
            //         $newTotalPartialQty = $existingPartialQty + $partialItem['new_value'];
                    
            //         // Ensure we don't exceed the total actual quantity (boc_qty × boc_item_qty)
            //         if ($newTotalPartialQty > $totalActualQty) {
            //             $newTotalPartialQty = $totalActualQty;
            //         }

            //         // Distribute the partial quantity proportionally
            //         $remainingPartialQty = $newTotalPartialQty;
            //         $processedItems = [];
                    
            //         // Sort results by (boc_item_qty × boc_qty) in descending order to handle rounding better
            //         usort($results, function($a, $b) use ($partialItem) {
            //             $actualQtyA = $a['boc_item_qty'] * $partialItem['qty'];
            //             $actualQtyB = $b['boc_item_qty'] * $partialItem['qty'];
            //             return $actualQtyB - $actualQtyA;
            //         });
                    
            //         foreach ($results as $index => $item) {
            //             // Calculate the actual quantity for this item (boc_qty × boc_item_qty)
            //             $itemActualQty = $item['boc_item_qty'] * $partialItem['qty'];
                        
            //             if ($index === count($results) - 1) {
            //                 // Last item gets whatever is remaining to handle rounding
            //                 $distributedQty = $remainingPartialQty;
            //             } else {
            //                 // Calculate proportional amount based on actual quantity
            //                 $proportion = $itemActualQty / $totalActualQty;
            //                 $distributedQty = floor($newTotalPartialQty * $proportion);
                            
            //                 // Ensure we don't exceed the item's actual quantity (boc_qty × boc_item_qty)
            //                 if ($distributedQty > $itemActualQty) {
            //                     $distributedQty = $itemActualQty;
            //                 }
            //             }
                        
            //             $remainingPartialQty -= $distributedQty;
            //             $processedItems[] = [
            //                 'id' => $item['id'],
            //                 'distributed_qty' => $distributedQty,
            //                 'boc_item_qty' => $item['boc_item_qty'],
            //                 'actual_qty' => $itemActualQty // Store for reference
            //             ];
            //         }

            //         // Update each item with its distributed quantity
            //         foreach ($processedItems as $processedItem) {
            //             $updateStmt = $pdo->prepare("
            //                 UPDATE item_boc_body
            //                 SET comp_partial_qty = ?,
            //                     batch = ?,
            //                     current_status = 1
            //                 WHERE id = ?
            //             ");

            //             $updateStmt->execute([
            //                 $processedItem['distributed_qty'],
            //                 $newBatch,
            //                 $processedItem['id']
            //             ]);
            //         }

            //         // Get the updated data for batch history
            //         $groupItems = array_column($processedItems, 'id');
            //         $placeholders = implode(',', array_fill(0, count($groupItems), '?'));
                    
            //         $stmt = $pdo->prepare("
            //             SELECT 
            //                 b.id AS boc_body_id,
            //                 b.header_id AS boc_header_id,
            //                 b.batch,
            //                 h.prepared_by,
            //                 b.comp_partial_qty AS boc_qty,
            //                 b.general_remarks_draft_title
            //             FROM item_boc_body b
            //             JOIN item_boc_header h ON b.header_id = h.id
            //             WHERE b.id IN ($placeholders)
            //         ");
                    
            //         $stmt->execute($groupItems);
            //         $currentBatchData = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
            //         // Insert the current data into batch history
            //         foreach ($currentBatchData as $data) {
            //             $insertStmt = $pdo->prepare("
            //                 INSERT INTO boc_batch_history (
            //                     boc_body_id,
            //                     boc_header_id,
            //                     batch,
            //                     boc_remarks,
            //                     prepared_by,
            //                     date_prepared,
            //                     boc_qty,
            //                     general_remarks
            //                 ) VALUES (
            //                     :boc_body_id,
            //                     :boc_header_id,
            //                     :batch,
            //                     :boc_remarks,
            //                     :prepared_by,
            //                     NOW(),
            //                     :boc_qty,
            //                     :general_remarks
            //                 )
            //             ");

            //             $insertStmt->execute([
            //                 ':boc_body_id' => $data['boc_body_id'],
            //                 ':boc_header_id' => $data['boc_header_id'], 
            //                 ':batch' => $data['batch'],
            //                 ':boc_remarks' => $partialItem['remarks'],
            //                 ':prepared_by' => $data['prepared_by'],
            //                 ':boc_qty' => $data['boc_qty'],
            //                 ':general_remarks' => $data['general_remarks_draft_title']
            //             ]);
            //         }
            //     }
            // }

            if (!empty($partialItems)) {
                // Get the latest batch ONCE before processing any items
                $soNumber = $_POST['so_number'];
                
                $batchStmt = $pdo->prepare("
                    SELECT 
                        COALESCE(MAX(ibb.batch), 0) as latest_batch
                    FROM boc_batch_history bbh
                    JOIN item_boc_body ibb ON bbh.boc_body_id = ibb.id
                    JOIN item_boc_header ibh ON bbh.boc_header_id = ibh.id
                    WHERE ibh.so_number = :so_number
                ");

                $batchStmt->execute([':so_number' => $soNumber]);
                $latestBatchResult = $batchStmt->fetch(PDO::FETCH_ASSOC);
                $newBatch = $latestBatchResult['latest_batch'] + 1;

                foreach ($partialItems as $partialItem) {
                    $stmt = $pdo->prepare("
                        SELECT ib.id, ib.boc_item_qty, ib.comp_partial_qty, h.id as header_id, h.boc_item_no, h.boc_qty
                        FROM item_boc_body ib
                        JOIN item_boc_header h ON ib.header_id = h.id
                        WHERE h.so_number = :so_number
                        AND h.boc_item_no = :itemNo
                        AND h.boc_qty = :qty
                        AND ib.boc_type = :orig_type 
                        AND ib.boc_model = :orig_model 
                        AND ib.boc_ord_code = :orig_ord_code
                        AND ib.boc_description = :orig_description 
                        AND ib.boc_brand = :orig_brand
                        AND h.assigned_to = :userId
                        ORDER BY ib.id ASC
                    ");

                    $stmt->execute([
                        ':so_number' => $soNumber,
                        ':itemNo' => $partialItem['item_no'],
                        ':qty' => $partialItem['qty'],
                        ':orig_type' => $partialItem['orig_type'],
                        ':orig_model' => $partialItem['orig_model'],
                        ':orig_ord_code' => $partialItem['orig_ord_code'],
                        ':orig_description' => $partialItem['orig_description'],
                        ':orig_brand' => $partialItem['orig_brand'],
                        ':userId' => $userId
                    ]);

                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    // Skip if no items found
                    if (empty($results)) {
                        continue;
                    }

                    // Distribute the new_value sequentially, filling first row completely before moving to next
                    $remainingQty = $partialItem['new_value'];
                    $processedItems = [];
                    
                    foreach ($results as $item) {
                        // Calculate the actual quantity for this item (boc_qty × boc_item_qty)
                        $itemActualQty = $item['boc_item_qty'] * $partialItem['qty'];
                        
                        // Check comp_partial_qty - if not 0, sum it with new value; if 0, use new value directly
                        $currentPartialQty = $item['comp_partial_qty'];
                        
                        if ($remainingQty <= 0) {
                            // No more quantity to distribute, keep existing value
                            $distributedQty = $currentPartialQty;
                        } else {
                            // Calculate how much this row can still accept
                            $availableSpace = $itemActualQty - $currentPartialQty;
                            
                            // Determine how much to add to this row
                            $qtyToAdd = min($remainingQty, $availableSpace);
                            
                            // If comp_partial_qty is not 0, sum it with the new value
                            // If comp_partial_qty is 0, just use the new value being added
                            if ($currentPartialQty != 0) {
                                $distributedQty = $currentPartialQty + $qtyToAdd;
                            } else {
                                $distributedQty = $qtyToAdd;
                            }
                            
                            $remainingQty -= $qtyToAdd;
                        }
                        
                        $processedItems[] = [
                            'id' => $item['id'],
                            'distributed_qty' => $distributedQty,
                            'boc_item_qty' => $item['boc_item_qty'],
                            'actual_qty' => $itemActualQty
                        ];
                    }

                    // Update each item with its distributed quantity
                    foreach ($processedItems as $processedItem) {
                        $updateStmt = $pdo->prepare("
                            UPDATE item_boc_body
                            SET comp_partial_qty = ?,
                                batch = ?,
                                current_status = 1
                            WHERE id = ?
                        ");

                        $updateStmt->execute([
                            $processedItem['distributed_qty'],
                            $newBatch,
                            $processedItem['id']
                        ]);
                    }

                    // Get the updated data for batch history
                    $groupItems = array_column($processedItems, 'id');
                    $placeholders = implode(',', array_fill(0, count($groupItems), '?'));
                    
                    $stmt = $pdo->prepare("
                        SELECT 
                            b.id AS boc_body_id,
                            b.header_id AS boc_header_id,
                            b.batch,
                            h.prepared_by,
                            b.comp_partial_qty AS boc_qty,
                            b.general_remarks_draft_title
                        FROM item_boc_body b
                        JOIN item_boc_header h ON b.header_id = h.id
                        WHERE b.id IN ($placeholders)
                    ");
                    
                    $stmt->execute($groupItems);
                    $currentBatchData = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    // Insert the current data into batch history
                    foreach ($currentBatchData as $data) {
                        $insertStmt = $pdo->prepare("
                            INSERT INTO boc_batch_history (
                                boc_body_id,
                                boc_header_id,
                                batch,
                                boc_remarks,
                                prepared_by,
                                date_prepared,
                                boc_qty,
                                general_remarks
                            ) VALUES (
                                :boc_body_id,
                                :boc_header_id,
                                :batch,
                                :boc_remarks,
                                :prepared_by,
                                NOW(),
                                :boc_qty,
                                :general_remarks
                            )
                        ");

                        $insertStmt->execute([
                            ':boc_body_id' => $data['boc_body_id'],
                            ':boc_header_id' => $data['boc_header_id'], 
                            ':batch' => $data['batch'],
                            ':boc_remarks' => $partialItem['remarks'],
                            ':prepared_by' => $data['prepared_by'],
                            ':boc_qty' => $data['boc_qty'],
                            ':general_remarks' => $data['general_remarks_draft_title']
                        ]);
                    }
                }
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

    // ****************************************************************************************************************************************************************************************

    // SAVE CHANGES ON TABLE
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_as_draft_edited_items'])) {
        $partialItems = json_decode($_POST['partial_items'], true);
        $userId = $_SESSION['id'];
        $draftTitle = $_POST['draft_title'];

        try {
            $pdo->beginTransaction();

            // Track affected headers and bodies
            $affectedHeaderIds = array();
            $affectedSoNumbers = array();

            // Track affected item_boc_body IDs for batch update
            $affectedBodyIds = array();

            // For partial items
            foreach ($partialItems as $partialItem) {
                $originalFields = [
                    ':qty' => $partialItem['qty'],
                    ':orig_type' => $partialItem['orig_type'],
                    ':orig_model' => $partialItem['orig_model'],
                    ':orig_ord_code' => $partialItem['orig_ord_code'],
                    ':orig_description' => $partialItem['orig_description'],
                    ':orig_brand' => $partialItem['orig_brand']
                ];

                $stmt = $pdo->prepare("
                    SELECT 
                        b.id as body_id, 
                        b.header_id,
                        h.so_number
                    FROM item_boc_body b
                    JOIN item_boc_header h ON b.header_id = h.id
                    WHERE b.boc_type = :orig_type 
                    AND b.boc_model = :orig_model 
                    AND b.boc_ord_code = :orig_ord_code 
                    AND b.boc_description = :orig_description 
                    AND b.boc_brand = :orig_brand
                    AND h.boc_qty = :qty
                    AND h.assigned_to = :userId
                ");

                $stmt->execute(array_merge($originalFields, [
                    ':userId' => $userId
                ]));

                $partials = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($partials as $partial) {
                    $affectedBodyIds[] = $partial['body_id'];
                    $affectedHeaderIds[] = $partial['header_id'];

                    if (!in_array($partial['so_number'], $affectedSoNumbers)) {
                        $affectedSoNumbers[] = $partial['so_number'];
                    }
                }
            }

            // Make sure we have unique IDs
            $affectedBodyIds = array_unique($affectedBodyIds);
            $affectedHeaderIds = array_unique($affectedHeaderIds);

            // if (!empty($partialItems)) {
            //     // Get the latest batch ONCE before processing any items
            //     $soNumber = $_POST['so_number'];
                
            //     $batchStmt = $pdo->prepare("
            //         SELECT 
            //             COALESCE(MAX(ibb.batch), 0) as latest_batch
            //         FROM boc_batch_history bbh
            //         JOIN item_boc_body ibb ON bbh.boc_body_id = ibb.id
            //         JOIN item_boc_header ibh ON bbh.boc_header_id = ibh.id
            //         WHERE ibh.so_number = :so_number
            //     ");

            //     $batchStmt->execute([':so_number' => $soNumber]);
            //     $latestBatchResult = $batchStmt->fetch(PDO::FETCH_ASSOC);
            //     $newBatch = $latestBatchResult['latest_batch'] + 1;

            //     foreach ($partialItems as $partialItem) {
            //         $stmt = $pdo->prepare("
            //             SELECT ib.id, ib.boc_item_qty, ib.comp_partial_qty, h.id as header_id, h.boc_item_no
            //             FROM item_boc_body ib
            //             JOIN item_boc_header h ON ib.header_id = h.id
            //             WHERE h.so_number = :so_number
            //             AND h.boc_item_no = :itemNo
            //             AND h.boc_qty = :qty
            //             AND ib.boc_type = :orig_type 
            //             AND ib.boc_model = :orig_model 
            //             AND ib.boc_ord_code = :orig_ord_code
            //             AND ib.boc_description = :orig_description 
            //             AND ib.boc_brand = :orig_brand
            //             AND h.assigned_to = :userId
            //         ");

            //         $stmt->execute([
            //             ':so_number' => $soNumber,
            //             ':itemNo' => $partialItem['item_no'],
            //             ':qty' => $partialItem['qty'],
            //             ':orig_type' => $partialItem['orig_type'],
            //             ':orig_model' => $partialItem['orig_model'],
            //             ':orig_ord_code' => $partialItem['orig_ord_code'],
            //             ':orig_description' => $partialItem['orig_description'],
            //             ':orig_brand' => $partialItem['orig_brand'],
            //             ':userId' => $userId
            //         ]);

            //         $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            //         $groupItems = array_column($results, 'id');

            //         // Skip if no items found
            //         if (empty($groupItems)) {
            //             continue;
            //         }

            //         $placeholders = implode(',', array_fill(0, count($groupItems), '?'));
            //         $firstItem = current($results);

            //         // Determine partial quantity
            //         if ($firstItem['comp_partial_qty'] != 0) {
            //             $partialQty = $firstItem['comp_partial_qty'] + $partialItem['new_value'];
            //         } else {
            //             $partialQty = $partialItem['new_value'];
            //         }

            //         // Update both comp_partial_qty AND batch in one query
            //         // All IDs in this group get the SAME batch number
            //         $updateStmt = $pdo->prepare("
            //             UPDATE item_boc_body
            //             SET comp_partial_qty = ?,
            //                 batch = ?,
            //                 current_status = 4,
            //                 general_remarks_draft_title = ?,
            //                 date_time_drafted = DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i:%s')
            //             WHERE id IN ($placeholders)
            //         ");

            //         $params = [$partialQty, $newBatch, $draftTitle];
            //         $params = array_merge($params, $groupItems);
            //         $updateStmt->execute($params);

            //         // Get the updated data for batch history (using the SAME $placeholders and $groupItems)
            //         $stmt = $pdo->prepare("
            //             SELECT 
            //                 b.id AS boc_body_id,
            //                 b.header_id AS boc_header_id,
            //                 b.batch,
            //                 h.prepared_by,
            //                 b.comp_partial_qty AS boc_qty,
            //                 b.general_remarks_draft_title
            //             FROM item_boc_body b
            //             JOIN item_boc_header h ON b.header_id = h.id
            //             WHERE b.id IN ($placeholders)
            //         ");
                    
            //         $stmt->execute($groupItems);
            //         $currentBatchData = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
            //         // Insert the current data into batch history
            //         foreach ($currentBatchData as $data) {
            //             $insertStmt = $pdo->prepare("
            //                 INSERT INTO boc_batch_history (
            //                     boc_body_id,
            //                     boc_header_id,
            //                     batch,
            //                     boc_remarks,
            //                     prepared_by,
            //                     date_prepared,
            //                     boc_qty,
            //                     general_remarks,
            //                     date_time_drafted,
            //                     status
            //                 ) VALUES (
            //                     :boc_body_id,
            //                     :boc_header_id,
            //                     :batch,
            //                     :boc_remarks,
            //                     :prepared_by,
            //                     NOW(),
            //                     :boc_qty,
            //                     :general_remarks,
            //                     DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i:%s'),
            //                     3
            //                 )
            //             ");

            //             $insertStmt->execute([
            //                 ':boc_body_id' => $data['boc_body_id'],
            //                 ':boc_header_id' => $data['boc_header_id'], 
            //                 ':batch' => $data['batch'],
            //                 ':boc_remarks' => $partialItem['remarks'],
            //                 ':prepared_by' => $data['prepared_by'],
            //                 ':boc_qty' => $data['boc_qty'],
            //                 ':general_remarks' => $data['general_remarks_draft_title']
            //             ]);
            //         }
            //     }
            // }

            if (!empty($partialItems)) {
                // Get the latest batch ONCE before processing any items
                $soNumber = $_POST['so_number'];
                
                $batchStmt = $pdo->prepare("
                    SELECT 
                        COALESCE(MAX(ibb.batch), 0) as latest_batch
                    FROM boc_batch_history bbh
                    JOIN item_boc_body ibb ON bbh.boc_body_id = ibb.id
                    JOIN item_boc_header ibh ON bbh.boc_header_id = ibh.id
                    WHERE ibh.so_number = :so_number
                ");

                $batchStmt->execute([':so_number' => $soNumber]);
                $latestBatchResult = $batchStmt->fetch(PDO::FETCH_ASSOC);
                $newBatch = $latestBatchResult['latest_batch'] + 1;

                foreach ($partialItems as $partialItem) {
                    $stmt = $pdo->prepare("
                        SELECT ib.id, ib.boc_item_qty, ib.comp_partial_qty, h.id as header_id, h.boc_item_no, h.boc_qty
                        FROM item_boc_body ib
                        JOIN item_boc_header h ON ib.header_id = h.id
                        WHERE h.so_number = :so_number
                        AND h.boc_item_no = :itemNo
                        AND h.boc_qty = :qty
                        AND ib.boc_type = :orig_type 
                        AND ib.boc_model = :orig_model 
                        AND ib.boc_ord_code = :orig_ord_code
                        AND ib.boc_description = :orig_description 
                        AND ib.boc_brand = :orig_brand
                        AND h.assigned_to = :userId
                    ");

                    $stmt->execute([
                        ':so_number' => $soNumber,
                        ':itemNo' => $partialItem['item_no'],
                        ':qty' => $partialItem['qty'],
                        ':orig_type' => $partialItem['orig_type'],
                        ':orig_model' => $partialItem['orig_model'],
                        ':orig_ord_code' => $partialItem['orig_ord_code'],
                        ':orig_description' => $partialItem['orig_description'],
                        ':orig_brand' => $partialItem['orig_brand'],
                        ':userId' => $userId
                    ]);

                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    // Skip if no items found
                    if (empty($results)) {
                        continue;
                    }

                    // Calculate the actual total quantity (boc_qty × boc_item_qty for each item)
                    $totalActualQty = 0;
                    foreach ($results as $item) {
                        $totalActualQty += ($item['boc_item_qty'] * $partialItem['qty']); // Using qty from partialItem which is h.boc_qty
                    }
                    
                    // Get existing partial qty (from first item since they should all be the same)
                    $existingPartialQty = $results[0]['comp_partial_qty'];
                    
                    // Calculate new total partial qty
                    $newTotalPartialQty = $existingPartialQty + $partialItem['new_value'];
                    
                    // Ensure we don't exceed the total actual quantity (boc_qty × boc_item_qty)
                    if ($newTotalPartialQty > $totalActualQty) {
                        $newTotalPartialQty = $totalActualQty;
                    }

                    // Distribute the partial quantity proportionally
                    $remainingPartialQty = $newTotalPartialQty;
                    $processedItems = [];
                    
                    // Sort results by (boc_item_qty × boc_qty) in descending order to handle rounding better
                    usort($results, function($a, $b) use ($partialItem) {
                        $actualQtyA = $a['boc_item_qty'] * $partialItem['qty'];
                        $actualQtyB = $b['boc_item_qty'] * $partialItem['qty'];
                        return $actualQtyB - $actualQtyA;
                    });
                    
                    foreach ($results as $index => $item) {
                        // Calculate the actual quantity for this item (boc_qty × boc_item_qty)
                        $itemActualQty = $item['boc_item_qty'] * $partialItem['qty'];
                        
                        if ($index === count($results) - 1) {
                            // Last item gets whatever is remaining to handle rounding
                            $distributedQty = $remainingPartialQty;
                        } else {
                            // Calculate proportional amount based on actual quantity
                            $proportion = $itemActualQty / $totalActualQty;
                            $distributedQty = floor($newTotalPartialQty * $proportion);
                            
                            // Ensure we don't exceed the item's actual quantity (boc_qty × boc_item_qty)
                            if ($distributedQty > $itemActualQty) {
                                $distributedQty = $itemActualQty;
                            }
                        }
                        
                        $remainingPartialQty -= $distributedQty;
                        $processedItems[] = [
                            'id' => $item['id'],
                            'distributed_qty' => $distributedQty,
                            'boc_item_qty' => $item['boc_item_qty'],
                            'actual_qty' => $itemActualQty // Store for reference
                        ];
                    }

                    // Update each item with its distributed quantity
                    foreach ($processedItems as $processedItem) {
                        $updateStmt = $pdo->prepare("
                            UPDATE item_boc_body
                            SET comp_partial_qty = ?,
                                batch = ?,
                                current_status = 4,
                                general_remarks_draft_title = ?,
                                date_time_drafted = DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i:%s')
                            WHERE id = ?
                        ");

                        $updateStmt->execute([
                            $processedItem['distributed_qty'],
                            $newBatch,
                            $draftTitle,
                            $processedItem['id']
                        ]);
                    }

                    // Get the updated data for batch history
                    $groupItems = array_column($processedItems, 'id');
                    $placeholders = implode(',', array_fill(0, count($groupItems), '?'));
                    
                    $stmt = $pdo->prepare("
                        SELECT 
                            b.id AS boc_body_id,
                            b.header_id AS boc_header_id,
                            b.batch,
                            h.prepared_by,
                            b.comp_partial_qty AS boc_qty,
                            b.general_remarks_draft_title
                        FROM item_boc_body b
                        JOIN item_boc_header h ON b.header_id = h.id
                        WHERE b.id IN ($placeholders)
                    ");
                    
                    $stmt->execute($groupItems);
                    $currentBatchData = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    // Insert the current data into batch history
                    foreach ($currentBatchData as $data) {
                        $insertStmt = $pdo->prepare("
                            INSERT INTO boc_batch_history (
                                boc_body_id,
                                boc_header_id,
                                batch,
                                boc_remarks,
                                prepared_by,
                                date_prepared,
                                boc_qty,
                                general_remarks,
                                date_time_drafted,
                                status
                            ) VALUES (
                                :boc_body_id,
                                :boc_header_id,
                                :batch,
                                :boc_remarks,
                                :prepared_by,
                                NOW(),
                                :boc_qty,
                                :general_remarks,
                                DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i:%s'),
                                3
                            )
                        ");

                        $insertStmt->execute([
                            ':boc_body_id' => $data['boc_body_id'],
                            ':boc_header_id' => $data['boc_header_id'], 
                            ':batch' => $data['batch'],
                            ':boc_remarks' => $partialItem['remarks'],
                            ':prepared_by' => $data['prepared_by'],
                            ':boc_qty' => $data['boc_qty'],
                            ':general_remarks' => $data['general_remarks_draft_title']
                        ]);
                    }
                }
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

    // ****************************************************************************************************************************************************************************************

    // SAVE CHANGES ON TABLE
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_draft_records'])) {
        $editedItems = json_decode($_POST['edited_items'], true);
        $quantityUpdates = json_decode($_POST['quantity_updates'], true);
        $quantityAddition = json_decode($_POST['quantity_addition'], true);
        $addedItems = json_decode($_POST['added_items'], true);
        $partialItems = json_decode($_POST['partial_items'], true);
        $saveItems = json_decode($_POST['all_items'], true);
        $deleteDrafts = json_decode($_POST['deleteDrafts'], true);
        $userId = $_SESSION['id'];

        // echo "To Delete Data: " . print_r($deleteDrafts, true) . "\n";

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

                // naglalabas ng boc_body id, boc_header id AS header and boc_header so number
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

            // For partial items
            foreach ($partialItems as $partialItem) {
                $originalFields = [
                    ':qty' => $partialItem['qty'],
                    ':orig_type' => $partialItem['orig_type'],
                    ':orig_model' => $partialItem['orig_model'],
                    ':orig_ord_code' => $partialItem['orig_ord_code'],
                    ':orig_description' => $partialItem['orig_description'],
                    ':orig_brand' => $partialItem['orig_brand']
                ];

                $stmt = $pdo->prepare("
                    SELECT 
                        b.id as body_id, 
                        b.header_id,
                        h.so_number
                    FROM item_boc_body b
                    JOIN item_boc_header h ON b.header_id = h.id
                    WHERE b.boc_type = :orig_type 
                    AND b.boc_model = :orig_model 
                    AND b.boc_ord_code = :orig_ord_code 
                    AND b.boc_description = :orig_description 
                    AND b.boc_brand = :orig_brand
                    AND h.boc_qty = :qty
                    AND h.assigned_to = :userId
                ");

                $stmt->execute(array_merge($originalFields, [
                    ':userId' => $userId
                ]));

                $partials = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($partials as $partial) {
                    $affectedBodyIds[] = $partial['body_id'];
                    $affectedHeaderIds[] = $partial['header_id'];

                    if (!in_array($partial['so_number'], $affectedSoNumbers)) {
                        $affectedSoNumbers[] = $partial['so_number'];
                    }
                }
            }

            // Make sure we have unique IDs
            $affectedBodyIds = array_unique($affectedBodyIds);
            $affectedHeaderIds = array_unique($affectedHeaderIds);

            // STEP 1: SAVE ORIGINAL DATA TO HISTORY BEFORE ANY UPDATES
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

            if (!empty($quantityUpdates)) {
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

                    // echo json_encode($allItems);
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
                            SET boc_item_qty = :new_value
                                
                            WHERE id = :body_id
                        ");

                        // current_status = 1

                        $updateStmt->execute([
                            ':new_value' => $newQty / $item['boc_qty'],
                            ':body_id' => $item['body_id']
                        ]);
                    }
                }
            }

            if (!empty($quantityAddition)) {
                foreach ($quantityAddition as $addition) {
                    $originalFields = [
                        ':boc_type' => $addition['orig_type'],
                        ':boc_model' => $addition['orig_model'],
                        ':boc_ord_code' => $addition['orig_ord_code'],
                        ':boc_description' => $addition['orig_description'],
                        ':boc_brand' => $addition['orig_brand']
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
                        ':boc_item_no' => $addition['boc_item_no'],
                        ':userId' => $userId
                    ]));

                    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    if (!empty($items)) {
                        foreach ($items as $item) {
                            $newQty = $addition['boc_item_qty'];
                            $updateStmt = $pdo->prepare("
                                UPDATE item_boc_body 
                                SET boc_item_qty = :new_value
                                    
                                WHERE id = :body_id
                            ");
                            $updateStmt->execute([
                                ':new_value' => $newQty / $item['boc_qty'], // Convert back to per-unit quantity
                                ':body_id' => $addition['item_id']
                            ]);

                            // current_status = 1
                        }
                    } else {
                        $soNumber = $_POST['so_number'];
                        $item_no = $addition['boc_item_no'];

                        // Check if header already exists
                        $stmt = $pdo->prepare("
                            SELECT h.id, h.boc_qty, b.boc_section
                            FROM item_boc_header h
                            JOIN item_boc_body b ON h.id = b.header_id
                            WHERE so_number = :so_number AND boc_item_no = :item_no
                        ");
                        $stmt->execute([
                            ':so_number' => $soNumber,
                            ':item_no' => $item_no
                        ]);

                        $result = $stmt->fetch(PDO::FETCH_ASSOC);

                        if ($result) {
                            $headerId = $result['id'];
                            $boc_qty = $result['boc_qty'];
                            $bocSection = $result['boc_section'];
                        }

                        // validation for header id
                        if (!$headerId) {
                            echo("Header ID not found for item number: " . $item_no);
                            continue;
                        }

                        $stmt = $pdo->prepare("
                            SELECT batch
                            FROM item_boc_body 
                            WHERE header_id = :header_id
                        ");
                        $stmt->execute([
                            ':header_id' => $headerId
                        ]);

                        $batch = $stmt->fetch(PDO::FETCH_COLUMN);
                        // $newBatch = $batch + 1;

                        // Insert into body table
                        $stmt = $pdo->prepare("
                            INSERT INTO item_boc_body 
                            (header_id, boc_item_qty, boc_type, boc_model, boc_ord_code, boc_description, 
                            boc_brand, comp_partial_qty, boc_section, boc_remarks, batch) 
                            VALUES 
                            (:header_id, :item_qty, :type, :model, :ord_code, :description, 
                            :brand, :partial_item_qty, :bocSection, :remarks, :new_batch)
                        ");

                        // current_status = 1

                        $stmt->execute([
                            ':header_id' => $headerId,
                            ':item_qty' => $addition['boc_item_qty'] / $boc_qty, // Convert to per-unit quantity
                            ':type' => $addition['orig_type'],
                            ':model' => $addition['orig_model'],
                            ':ord_code' => $addition['orig_ord_code'],
                            ':description' => $addition['orig_description'],
                            ':brand' => $addition['orig_brand'],
                            ':partial_item_qty' => $addition['orig_partial'],
                            ':bocSection' => $bocSection,
                            ':remarks' => '', // or set based on other input
                            ':new_batch' => $batch
                        ]);
                    }
                }
            }

            // STEP 2: NOW PROCEED WITH REGULAR UPDATES

            if (!empty($editedItems)) {
                foreach ($editedItems as $editedItem) {
                    $stmt = $pdo->prepare("
                        SELECT ib.id, ib.boc_item_qty, ib.comp_partial_qty, h.id as header_id, h.boc_item_no
                        FROM item_boc_body ib
                        JOIN item_boc_header h ON ib.header_id = h.id
                        WHERE h.so_number = :so_number
                        AND ib.boc_type = :orig_type 
                        AND ib.boc_model = :orig_model 
                        AND ib.boc_ord_code = :orig_ord_code 
                        AND ib.boc_description = :orig_description 
                        AND ib.boc_brand = :orig_brand
                        AND h.assigned_to = :userId 
                    ");

                    $stmt->execute([
                        ':so_number' => $editedItem['so_number'],
                        ':orig_type' => $editedItem['orig_type'],
                        ':orig_model' => $editedItem['orig_model'],
                        ':orig_ord_code' => $editedItem['orig_ord_code'],
                        ':orig_description' => $editedItem['orig_description'],
                        ':orig_brand' => $editedItem['orig_brand'],
                        ':userId' => $userId
                    ]);

                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    $groupItems = array_column($results, 'id');

                    if (!empty($groupItems)) {
                        $updateStmt = $pdo->prepare("
                            UPDATE item_boc_body
                            SET boc_type = :type,
                                boc_model = :model, 
                                boc_ord_code = :ord_code,
                                boc_description = :description, 
                                boc_brand = :brand
                                
                            WHERE id IN (" . implode(',', $groupItems) . ")
                        ");

                        // current_status = 1

                        $updateStmt->execute([
                            ':type' => $editedItem['type'],
                            ':model' => $editedItem['model'],
                            ':ord_code' => $editedItem['ord_code'],
                            ':description' => $editedItem['description'],
                            ':brand' => $editedItem['brand']
                        ]);
                    }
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

            // Handle newly added row
            if(!empty($addedItems)){
                    $soNumber = $_POST['so_number'];
                
                    $batchStmt = $pdo->prepare("
                        SELECT 
                            COALESCE(MAX(ibb.batch), 0) as latest_batch
                        FROM boc_batch_history bbh
                        JOIN item_boc_body ibb ON bbh.boc_body_id = ibb.id
                        JOIN item_boc_header ibh ON bbh.boc_header_id = ibh.id
                        WHERE ibh.so_number = :so_number
                    ");

                    $batchStmt->execute([':so_number' => $soNumber]);
                    $latestBatchResult = $batchStmt->fetch(PDO::FETCH_ASSOC);
                    $newBatch = $latestBatchResult['latest_batch'] + 1;

                    foreach ($addedItems as $addedItem) {
                        $item_no = $addedItem['boc_item_no'];

                        // Check if header already exists
                        $stmt = $pdo->prepare("
                            SELECT h.id, h.boc_qty, b.boc_section
                            FROM item_boc_header h
                            JOIN item_boc_body b ON h.id = b.header_id
                            WHERE so_number = :so_number AND boc_item_no = :item_no
                        ");
                        $stmt->execute([
                            ':so_number' => $soNumber,
                            ':item_no' => $item_no
                        ]);

                        // $headerId = $stmt->fetch(PDO::FETCH_COLUMN);

                        $result = $stmt->fetch(PDO::FETCH_ASSOC);

                        if ($result) {
                            $headerId = $result['id'];
                            $boc_qty = $result['boc_qty'];
                            $bocSection = $result['boc_section'];
                        }

                        // validation for header id
                        if (!$headerId) {
                            echo("Header ID not found for item number: " . $item_no);
                            continue;
                        }

                        $stmt = $pdo->prepare("
                            SELECT batch
                            FROM item_boc_body 
                            WHERE header_id = :header_id
                        ");
                        $stmt->execute([
                            ':header_id' => $headerId
                        ]);

                        $batch = $stmt->fetch(PDO::FETCH_COLUMN);
                        // $newBatch = $batch + 1;

                        if ($addedItem['boc_partial_qty'] == 0) {
                            // Insert into body table
                            $stmt = $pdo->prepare("
                                INSERT INTO item_boc_body 
                                (header_id, boc_item_qty, boc_type, boc_model, boc_ord_code, boc_description, 
                                boc_brand, comp_partial_qty, boc_section, boc_remarks, batch) 
                                VALUES 
                                (:header_id, :item_qty, :type, :model, :ord_code, :description, 
                                :brand, :partial_item_qty, :section, :remarks, :new_batch)
                            ");

                            // current_status = 1

                            $stmt->execute([
                                ':header_id' => $headerId,
                                ':item_qty' => $addedItem['qtyInput'] / $boc_qty, // Convert to per-unit quantity
                                ':section' => $bocSection,
                                ':type' => $addedItem['boc_type'],
                                ':model' => $addedItem['boc_model'],
                                ':ord_code' => $addedItem['boc_ord_code'],
                                ':description' => $addedItem['boc_description'],
                                ':brand' => $addedItem['boc_brand'],
                                ':partial_item_qty' => $addedItem['boc_partial_qty'],
                                ':remarks' => '', // or set based on other input
                                ':new_batch' => $batch
                            ]);

                        } else {
                            // Insert into body table
                            $stmt = $pdo->prepare("
                                INSERT INTO item_boc_body 
                                (header_id, boc_item_qty, boc_type, boc_model, boc_ord_code, boc_description, 
                                boc_brand, comp_partial_qty, boc_section, boc_remarks, batch, current_status) 
                                VALUES 
                                (:header_id, :item_qty, :type, :model, :ord_code, :description, 
                                :brand, :partial_item_qty, :section, :remarks, :new_batch, 1)
                            ");

                            // current_status = 1

                            $stmt->execute([
                                ':header_id' => $headerId,
                                ':item_qty' => $addedItem['qtyInput'] / $boc_qty, // Convert to per-unit quantity
                                ':section' => $bocSection,
                                ':type' => $addedItem['boc_type'],
                                ':model' => $addedItem['boc_model'],
                                ':ord_code' => $addedItem['boc_ord_code'],
                                ':description' => $addedItem['boc_description'],
                                ':brand' => $addedItem['boc_brand'],
                                ':partial_item_qty' => $addedItem['boc_partial_qty'],
                                ':remarks' => '', // or set based on other input
                                ':new_batch' => $newBatch
                            ]);

                            // GET THE VALUES OF THE INSERTED ROW
                            $GetStmt = $pdo->prepare("
                                SELECT 
                                    ib.id AS boc_body_id,
                                    ib.header_id AS boc_header_id,
                                    ib.batch,
                                    h.prepared_by,
                                    ib.comp_partial_qty AS boc_qty,
                                    ib.general_remarks_draft_title
                                FROM item_boc_body ib
                                JOIN item_boc_header h ON ib.header_id = h.id
                                WHERE h.so_number = :so_number
                                AND h.boc_item_no = :itemNo
                                AND h.boc_qty = :qty
                                AND ib.boc_type = :orig_type 
                                AND ib.boc_model = :orig_model 
                                AND ib.boc_ord_code = :orig_ord_code
                                AND ib.boc_description = :orig_description 
                                AND ib.boc_brand = :orig_brand
                                AND h.assigned_to = :userId
                            ");

                            $GetStmt->execute([
                                ':so_number' => $soNumber,
                                ':itemNo' => $addedItem['boc_item_no'],
                                ':qty' => $addedItem['boc_item_qty'],
                                ':orig_type' => $addedItem['boc_type'],
                                ':orig_model' => $addedItem['boc_model'],
                                ':orig_ord_code' => $addedItem['boc_ord_code'],
                                ':orig_description' => $addedItem['boc_description'],
                                ':orig_brand' => $addedItem['boc_brand'],
                                ':userId' => $userId
                            ]);

                            $currentBatchData = $GetStmt->fetchAll(PDO::FETCH_ASSOC);

                            // Insert the current data into batch history
                            foreach ($currentBatchData as $data) {
                                $insertStmt = $pdo->prepare("
                                    INSERT INTO boc_batch_history (
                                        boc_body_id,
                                        boc_header_id,
                                        batch,
                                        boc_remarks,
                                        prepared_by,
                                        date_prepared,
                                        boc_qty,
                                        general_remarks
                                    ) VALUES (
                                        :boc_body_id,
                                        :boc_header_id,
                                        :batch,
                                        :boc_remarks,
                                        :prepared_by,
                                        NOW(),
                                        :boc_qty,
                                        :general_remarks
                                    )
                                ");

                                $insertStmt->execute([
                                    ':boc_body_id' => $data['boc_body_id'],
                                    ':boc_header_id' => $data['boc_header_id'], 
                                    ':batch' => $data['batch'],
                                    ':boc_remarks' => $addedItem['remarks'],
                                    ':prepared_by' => $data['prepared_by'],
                                    ':boc_qty' => $data['boc_qty'],
                                    ':general_remarks' => $data['general_remarks_draft_title']
                                ]);
                            }
                        }

                    }
            }

            // Handle partial items
            if (!empty($partialItems)) {
                // Get the latest batch ONCE before processing any items
                $soNumber = $_POST['so_number'];
                
                $batchStmt = $pdo->prepare("
                    SELECT 
                        COALESCE(MAX(ibb.batch), 0) as latest_batch
                    FROM boc_batch_history bbh
                    JOIN item_boc_body ibb ON bbh.boc_body_id = ibb.id
                    JOIN item_boc_header ibh ON bbh.boc_header_id = ibh.id
                    WHERE ibh.so_number = :so_number
                ");

                $batchStmt->execute([':so_number' => $soNumber]);
                $latestBatchResult = $batchStmt->fetch(PDO::FETCH_ASSOC);
                $newBatch = $latestBatchResult['latest_batch'] + 1;

                foreach ($partialItems as $partialItem) {
                    $stmt = $pdo->prepare("
                        SELECT ib.id, ib.boc_item_qty, ib.comp_partial_qty, h.id as header_id, h.boc_item_no
                        FROM item_boc_body ib
                        JOIN item_boc_header h ON ib.header_id = h.id
                        WHERE h.so_number = :so_number
                        AND h.boc_item_no = :itemNo
                        AND h.boc_qty = :qty
                        AND ib.boc_type = :orig_type 
                        AND ib.boc_model = :orig_model 
                        AND ib.boc_ord_code = :orig_ord_code
                        AND ib.boc_description = :orig_description 
                        AND ib.boc_brand = :orig_brand
                        AND h.assigned_to = :userId
                    ");

                    $stmt->execute([
                        ':so_number' => $soNumber,
                        ':itemNo' => $partialItem['item_no'],
                        ':qty' => $partialItem['qty'],
                        ':orig_type' => $partialItem['orig_type'],
                        ':orig_model' => $partialItem['orig_model'],
                        ':orig_ord_code' => $partialItem['orig_ord_code'],
                        ':orig_description' => $partialItem['orig_description'],
                        ':orig_brand' => $partialItem['orig_brand'],
                        ':userId' => $userId
                    ]);

                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    $groupItems = array_column($results, 'id');

                    // Skip if no items found
                    if (empty($groupItems)) {
                        continue;
                    }

                    $placeholders = implode(',', array_fill(0, count($groupItems), '?'));
                    $firstItem = current($results);

                    $partialQty = $partialItem['new_value'];

                    // Update both comp_partial_qty AND batch in one query
                    // All IDs in this group get the SAME batch number
                    $updateStmt = $pdo->prepare("
                        UPDATE item_boc_body
                        SET comp_partial_qty = ?,
                            batch = ?,
                            current_status = 1
                        WHERE id IN ($placeholders)
                    ");

                    $params = [$partialQty, $newBatch];
                    $params = array_merge($params, $groupItems);
                    $updateStmt->execute($params);

                    // Get the updated data for batch history (using the SAME $placeholders and $groupItems)
                    $stmt = $pdo->prepare("
                        SELECT 
                            b.id AS boc_body_id,
                            b.header_id AS boc_header_id,
                            b.batch,
                            h.prepared_by,
                            b.comp_partial_qty AS boc_qty,
                            b.general_remarks_draft_title,
                            b.date_time_drafted
                        FROM item_boc_body b
                        JOIN item_boc_header h ON b.header_id = h.id
                        WHERE b.id IN ($placeholders)
                    ");
                    
                    $stmt->execute($groupItems);
                    $currentBatchData = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    // Insert the current data into batch history
                    foreach ($currentBatchData as $data) {
                        $insertStmt = $pdo->prepare("
                            INSERT INTO boc_batch_history (
                                boc_body_id,
                                boc_header_id,
                                batch,
                                boc_remarks,
                                prepared_by,
                                date_prepared,
                                boc_qty,
                                general_remarks,
                                date_time_drafted
                            ) VALUES (
                                :boc_body_id,
                                :boc_header_id,
                                :batch,
                                :boc_remarks,
                                :prepared_by,
                                NOW(),
                                :boc_qty,
                                :general_remarks,
                                :date_time_drafted
                            )
                        ");

                        $insertStmt->execute([
                            ':boc_body_id' => $data['boc_body_id'],
                            ':boc_header_id' => $data['boc_header_id'], 
                            ':batch' => $data['batch'],
                            ':boc_remarks' => $partialItem['remarks'],
                            ':prepared_by' => $data['prepared_by'],
                            ':boc_qty' => $data['boc_qty'],
                            ':general_remarks' => $data['general_remarks_draft_title'],
                            ':date_time_drafted' => $data['date_time_drafted']
                        ]);
                    }
                }
            }

            // save the drafted Items
            if (!empty($saveItems)) {
                // Get the latest batch ONCE before processing any items
                $soNumber = $_POST['so_number'];

                foreach ($saveItems as $saveItem) {
                    $stmt = $pdo->prepare("
                        SELECT ib.id, ib.boc_item_qty, ib.comp_partial_qty, h.id as header_id, h.boc_item_no
                        FROM item_boc_body ib
                        JOIN item_boc_header h ON ib.header_id = h.id
                        WHERE h.so_number = :so_number
                        AND h.boc_item_no = :itemNo
                        AND h.boc_qty = :qty
                        AND ib.boc_type = :orig_type 
                        AND ib.boc_model = :orig_model 
                        AND ib.boc_ord_code = :orig_ord_code
                        AND ib.boc_description = :orig_description 
                        AND ib.boc_brand = :orig_brand
                        AND h.assigned_to = :userId
                        AND ib.current_status = 4
                    ");

                    $stmt->execute([
                        ':so_number' => $soNumber,
                        ':itemNo' => $saveItem['item_no'],
                        ':qty' => $saveItem['qty'],
                        ':orig_type' => $saveItem['orig_type'],
                        ':orig_model' => $saveItem['orig_model'],
                        ':orig_ord_code' => $saveItem['orig_ord_code'],
                        ':orig_description' => $saveItem['orig_description'],
                        ':orig_brand' => $saveItem['orig_brand'],
                        ':userId' => $userId
                    ]);

                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    $groupItems = array_column($results, 'id');

                    // Skip if no items found
                    if (empty($groupItems)) {
                        continue;
                    }

                    $placeholders = implode(',', array_fill(0, count($groupItems), '?'));
                    $firstItem = current($results);

                    $partialQty = $saveItem['new_value'];

                    // Update both comp_partial_qty AND batch in one query
                    // All IDs in this group get the SAME batch number
                    $updateStmt = $pdo->prepare("
                        UPDATE item_boc_body
                        SET comp_partial_qty = ?,
                            current_status = 1
                        WHERE id IN ($placeholders)
                        AND current_status = 4
                    ");

                    $params = [$partialQty];
                    $params = array_merge($params, $groupItems);
                    $updateStmt->execute($params);

                    // Get the updated data for batch history (using the SAME $placeholders and $groupItems)
                    $stmt = $pdo->prepare("
                        SELECT 
                            b.id AS boc_body_id,
                            b.header_id AS boc_header_id,
                            b.batch,
                            h.prepared_by,
                            b.comp_partial_qty AS boc_qty,
                            b.general_remarks_draft_title
                        FROM item_boc_body b
                        JOIN item_boc_header h ON b.header_id = h.id
                        WHERE b.id IN ($placeholders)
                    ");
                    
                    $stmt->execute($groupItems);
                    $currentBatchData = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    // Insert the current data into batch history
                    foreach ($currentBatchData as $data) {
                        // $batch = $data['batch'];
                        $updateStmt = $pdo->prepare("
                            UPDATE boc_batch_history
                            SET status = 0,
                                boc_remarks = :boc_remarks,
                                boc_qty = :boc_qty
                            WHERE boc_body_id = :boc_body_id
                            AND batch = :batch
                            AND status = 3
                        ");

                        $updateStmt->execute([
                            ':boc_body_id' => $data['boc_body_id'],
                            ':batch' => $data['batch'],
                            ':boc_remarks' => $saveItem['remarks'],
                            ':boc_qty' => $data['boc_qty']
                        ]);
                    }
                }
            }

            // Handle deletions
            if (!empty($deleteDrafts)) {

                $stmt = $pdo->prepare("
                    SELECT h.so_number, b.boc_type, b.boc_model, b.boc_ord_code, b.boc_description, b.boc_brand, b.header_id
                    FROM item_boc_body b
                    JOIN item_boc_header h ON b.header_id = h.id
                    WHERE b.id IN (" . implode(',', array_fill(0, count($deleteDrafts), '?')) . ")
                ");

                $stmt->execute($deleteDrafts);
                $itemDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (!empty($itemDetails)) {
                    foreach ($itemDetails as $itemDetail) {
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

                        // Create the parameters array
                        $params = [
                            'so_number' => $itemDetail['so_number'],
                            'type' => $itemDetail['boc_type'],
                            'model' => $itemDetail['boc_model'],
                            'ord_code' => $itemDetail['boc_ord_code'],
                            'description' => $itemDetail['boc_description'],
                            'brand' => $itemDetail['boc_brand']
                        ];

                        $deleteGroupStmt->execute($params);

                        // Check remaining items for this header_id
                        $remainingItemsStmt = $pdo->prepare("
                            SELECT COUNT(*) as remaining_items
                            FROM item_boc_body
                            WHERE header_id = :header_id
                        ");
                        $remainingItemsStmt->execute(['header_id' => $itemDetail['header_id']]);
                        $remainingItemsCount = $remainingItemsStmt->fetch(PDO::FETCH_ASSOC)['remaining_items'];

                        // If no items remain, delete the header and set is_bocUpload to 'no'
                        if ($remainingItemsCount == 0) {
                            // Delete the header
                            $deleteHeaderStmt = $pdo->prepare("DELETE FROM item_boc_header WHERE id = :header_id");
                            $deleteHeaderStmt->execute(['header_id' => $itemDetail['header_id']]);

                            // Update is_bocUpload status in item table for the specific SO number
                            $updateItemStmt = $pdo->prepare("UPDATE item SET is_bocUpload = 'no' WHERE so_number = :so_number");
                            $updateItemStmt->execute(['so_number' => $itemDetail['so_number']]);
                        }
                    }
                }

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

            // print_r($itemDetails);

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

    // ****************************************************************************************************************************************************************************************

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_batch'])) {
            
        $so_number = $_POST['so_number'];
        $batchNumber = $_POST['batch_number'];

        try {
            $pdo->beginTransaction();

            // Track affected headers and bodies
            $affectedHeaderIds = array();
            $affectedBodyIds = array();
            $affectedBatchHistoryIds = array();

            $stmt = $pdo->prepare("
                SELECT ib.id, h.id as header_id, bbh.id AS batch_history_id
                    FROM item_boc_body ib
                    JOIN item_boc_header h ON ib.header_id = h.id
                    LEFT JOIN boc_batch_history bbh ON ib.id = bbh.boc_body_id AND h.id = bbh.boc_header_id
                    WHERE h.so_number = :so_number 
                    AND ib.batch = :batch_number
                    AND bbh.batch = :batch_number
                    AND ib.current_status = 1 
                    AND bbh.status = 0 
            ");

            $stmt->execute([
                ':so_number' => $so_number,
                ':batch_number' => $batchNumber
            ]);

            // naglalabas ng boc_body id, boc_header id AS header and boc_header so number
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($results as $result) {
                $affectedBodyIds[] = $result['id'];
                $affectedHeaderIds[] = $result['header_id'];
                $affectedBatchHistoryIds[] = $result['batch_history_id'];
            }

            // Make sure we have unique IDs
            $affectedBodyIds = array_unique($affectedBodyIds);
            $affectedHeaderIds = array_unique($affectedHeaderIds);
            $affectedBatchHistoryIds = array_unique($affectedBatchHistoryIds);

            if (!empty($affectedBodyIds)) {
                $updateStmt = $pdo->prepare("
                    UPDATE item_boc_body
                    SET current_status = 0,
                        batch = 0,
                        comp_partial_qty = 0
                        
                    WHERE id IN (" . implode(',', $affectedBodyIds) . ")
                ");

                $updateStmt->execute();
            }

            if (!empty($affectedBatchHistoryIds)) {
                $updateStmt = $pdo->prepare("
                    DELETE FROM boc_batch_history
                    WHERE id IN (" . implode(',', $affectedBatchHistoryIds) . ")
                ");

                $updateStmt->execute();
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

    // ****************************************************************************************************************************************************************************************

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_drafts'])) {
            
        $so_number = $_POST['so_number'];
        $batchNumber = $_POST['batch_number'];

        try {
            $pdo->beginTransaction();

            // Track affected headers and bodies
            $affectedHeaderIds = array();
            $affectedBodyIds = array();
            $affectedBatchHistoryIds = array();

            $stmt = $pdo->prepare("
                SELECT ib.id, h.id as header_id, bbh.id AS batch_history_id
                    FROM item_boc_body ib
                    JOIN item_boc_header h ON ib.header_id = h.id
                    LEFT JOIN boc_batch_history bbh ON ib.id = bbh.boc_body_id AND h.id = bbh.boc_header_id
                    WHERE h.so_number = :so_number 
                    AND ib.batch = :batch_number
                    AND bbh.batch = :batch_number
                    AND ib.current_status = 4
                    AND bbh.status = 3
            ");

            $stmt->execute([
                ':so_number' => $so_number,
                ':batch_number' => $batchNumber
            ]);

            // naglalabas ng boc_body id, boc_header id AS header and boc_header so number
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($results as $result) {
                $affectedBodyIds[] = $result['id'];
                $affectedHeaderIds[] = $result['header_id'];
                $affectedBatchHistoryIds[] = $result['batch_history_id'];
            }

            // Make sure we have unique IDs
            $affectedBodyIds = array_unique($affectedBodyIds);
            $affectedHeaderIds = array_unique($affectedHeaderIds);
            $affectedBatchHistoryIds = array_unique($affectedBatchHistoryIds);

            if (!empty($affectedBodyIds)) {
                $updateStmt = $pdo->prepare("
                    UPDATE item_boc_body
                    SET current_status = 0,
                        batch = 0,
                        comp_partial_qty = 0,
                        general_remarks_draft_title = NULL,
                        date_time_drafted = NULL
                        
                    WHERE id IN (" . implode(',', $affectedBodyIds) . ")
                ");

                $updateStmt->execute();
            }

            if (!empty($affectedBatchHistoryIds)) {
                $updateStmt = $pdo->prepare("
                    DELETE FROM boc_batch_history
                    WHERE id IN (" . implode(',', $affectedBatchHistoryIds) . ")
                ");

                $updateStmt->execute();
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

    // ****************************************************************************************************************************************************************************************
    // =============================================================================================================check_partial_items.php==================================================================================================================================================
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_partial_batches_for_checker') {
        try {

            $so_number = $_POST['so_num'];

            $headerIds = array();
            $so_numbers = array();

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT DISTINCT s.so_number, s.prject_name, s.cust_name, bbh.id, bbh.boc_body_id, bbh.boc_header_id, bbh.prepared_by, bbh.date_prepared, bbh.status, ibb.id, ibb.header_id, ibb.batch, ibb.current_status, ibh.id, ibh.so_number,
                    ibb.batch as final_batch,
                    u1.fullname AS prepared_by_name
                FROM boc_batch_history bbh
                JOIN item_boc_header ibh ON bbh.boc_header_id = ibh.id
                JOIN item_boc_body ibb ON bbh.boc_body_id = ibb.id
                JOIN so_number s ON ibh.so_number = s.so_number
                LEFT JOIN user u1 ON bbh.prepared_by = u1.user_id
                WHERE s.so_number = :so_number
                AND ibb.current_status = 1
                GROUP BY ibb.batch;
            ");
            $stmt->execute([
                ':so_number' => $so_number
            ]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    // Get all data for partial-batches-table
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_partial_batches_info_for_checker') {
        try {

            $so_number = $_POST['so_num'];
            $batch = $_POST['batch'];
            $status = $_POST['status'];

            $headerIds = array();
            $so_numbers = array();

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT DISTINCT 
                    ibb.id AS ibb_id,
                    ibb.header_id,
                    ibb.boc_type,
                    ibb.boc_model,
                    ibb.boc_ord_code,
                    ibb.boc_description,
                    ibb.boc_brand,
                    ibb.boc_item_qty,
                    ibb.comp_partial_qty,

                    bbh.id AS bbh_id,
                    bbh.boc_body_id,
                    bbh.batch,
                    bbh.boc_remarks AS Remarks,
                    bbh.prepared_by,
                    bbh.date_prepared,
                    bbh.checked_by,
                    bbh.date_checked,
                    bbh.approved_by,
                    bbh.date_approved,
                    bbh.boc_qty AS body_qty,

                    ibh.id AS ibh_id,
                    ibh.so_number,
                    ibh.boc_item_no,
                    ibh.boc_qty,
                    ibh.boc_panel_name,

                    s.so_number,
                    s.prject_name,
                    s.cust_name,

                    u1.fullname AS prepared_by_name, 
                    u2.fullname AS checked_by_name, 
                    u3.fullname AS approved_by_name

                FROM boc_batch_history bbh
                JOIN item_boc_body ibb ON ibb.id = bbh.boc_body_id
                JOIN item_boc_header ibh ON ibb.header_id = ibh.id
                JOIN so_number s ON ibh.so_number = s.so_number

                LEFT JOIN user u1 ON bbh.prepared_by = u1.user_id
                LEFT JOIN user u2 ON bbh.checked_by = u2.user_id
                LEFT JOIN user u3 ON bbh.approved_by = u3.user_id

                WHERE s.so_number = :so_number
                AND bbh.batch = :batch
                AND ibb.current_status = :status
                GROUP BY bbh.id
            ");
            $stmt->execute([
                ':so_number' => $so_number,
                ':batch' => $batch,
                ':status' => $status
            ]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    // Get all data for partial-batches-table
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_checked_rejected_info_for_checker') {
        try {

            $so_number = $_POST['so_num'];
            $batch = $_POST['batch'];
            $status = $_POST['status'];

            // Handle both array and string cases
            if (is_array($status)) {
                // If it's already an array, just format it
                $status = implode(',', array_map(function($item) {
                    return "'".$item."'";
                }, $status));
            } elseif (is_string($status) && strpos($status, ',') !== false) {
                // If it's a string with commas, explode and format
                $status = explode(',', $status);
                $status = implode(',', array_map(function($item) {
                    return "'".$item."'";
                }, $status));
            } else {
                // If it's a single string value, just wrap in quotes
                $status = "'".$status."'";
            }

            $headerIds = array();
            $so_numbers = array();

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT DISTINCT 
                    ibb.id AS ibb_id,
                    ibb.header_id,
                    ibb.boc_type,
                    ibb.boc_model,
                    ibb.boc_ord_code,
                    ibb.boc_description,
                    ibb.boc_brand,
                    ibb.boc_item_qty,
                    ibb.comp_partial_qty,

                    bbh.id AS bbh_id,
                    bbh.boc_body_id,
                    bbh.batch,
                    bbh.boc_remarks AS Remarks,
                    bbh.prepared_by,
                    bbh.date_prepared,
                    bbh.checked_by,
                    bbh.date_checked,
                    bbh.approved_by,
                    bbh.date_approved,
                    bbh.boc_qty AS body_qty,

                    ibh.id AS ibh_id,
                    ibh.so_number,
                    ibh.boc_item_no,
                    ibh.boc_qty,
                    ibh.boc_panel_name,

                    s.so_number,
                    s.prject_name,
                    s.cust_name,

                    u1.fullname AS prepared_by_name, 
                    u2.fullname AS checked_by_name, 
                    u3.fullname AS approved_by_name

                FROM boc_batch_history bbh
                JOIN item_boc_body ibb ON ibb.id = bbh.boc_body_id
                JOIN item_boc_header ibh ON ibb.header_id = ibh.id
                JOIN so_number s ON ibh.so_number = s.so_number

                LEFT JOIN user u1 ON bbh.prepared_by = u1.user_id
                LEFT JOIN user u2 ON bbh.checked_by = u2.user_id
                LEFT JOIN user u3 ON bbh.approved_by = u3.user_id

                WHERE s.so_number = :so_number
                AND bbh.batch = :batch
                AND ibb.current_status IN ($status)
                GROUP BY bbh.id
            ");
            $stmt->execute([
                ':so_number' => $so_number,
                ':batch' => $batch
            ]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_checked_batches_for_checker') {
        try {

            $so_number = $_POST['so_num'];

            $headerIds = array();
            $so_numbers = array();

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT DISTINCT s.so_number, s.prject_name, s.cust_name, bbh.id, bbh.prepared_by, bbh.date_prepared, bbh.checked_by, bbh.date_checked, bbh.status, ibb.id, ibb.current_status, ibh.id,
                    bbh.batch AS final_batch,
                    u1.fullname AS prepared_by_name,
                    u2.fullname AS checked_by_name
                FROM boc_batch_history bbh
                JOIN item_boc_header ibh ON bbh.boc_header_id = ibh.id
                JOIN item_boc_body ibb ON bbh.boc_body_id = ibb.id
                JOIN so_number s ON ibh.so_number = s.so_number
                LEFT JOIN USER u1 ON bbh.prepared_by = u1.user_id
                LEFT JOIN USER u2 ON bbh.checked_by = u2.user_id
                WHERE s.so_number = :so_number
                AND ibb.current_status IN (2, 3)
                GROUP BY bbh.batch;
            ");
            $stmt->execute([
                ':so_number' => $so_number
            ]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_rejected_batches_for_checker') {
        try {

            $so_number = $_POST['so_num'];

            $headerIds = array();
            $so_numbers = array();

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT DISTINCT s.so_number, s.prject_name, s.cust_name, bbh.id, bbh.boc_body_id, bbh.boc_header_id, bbh.prepared_by, bbh.date_prepared, bbh.checked_by, bbh.date_checked, bbh.checker_remarks, bbh.status, ibb.id, ibb.header_id, ibb.batch, ibb.current_status, ibh.id, ibh.so_number,
                    ibb.batch as final_batch,
                    u1.fullname AS prepared_by_name,
                    u2.fullname AS checked_by_name
                FROM boc_batch_history bbh
                JOIN item_boc_header ibh ON bbh.boc_header_id = ibh.id
                JOIN item_boc_body ibb ON bbh.boc_body_id = ibb.id
                JOIN so_number s ON ibh.so_number = s.so_number
                LEFT JOIN user u1 ON bbh.prepared_by = u1.user_id
                LEFT JOIN user u2 ON bbh.checked_by = u2.user_id
                WHERE s.so_number = :so_number
                AND ibb.current_status = 5
                GROUP BY ibb.batch;
            ");
            $stmt->execute([
                ':so_number' => $so_number
            ]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_checked_batches'])) {

        $so_number = $_POST['so_number'];
        // $is_checked = $_POST['if_checked'];
        $remarks = $_POST['remarks'];
        $bodyStatus = $_POST['body_status'];
        $batchStatus = $_POST['batch_status'];
        $batches = json_decode($_POST['batches'], true);
        $userId = $_SESSION['id'];

        try {
            // Start a transaction
            $pdo->beginTransaction();

            $headerIds = array();
            $batchIds = array();

            // Fetch data from database
            foreach ($batches as $batch) {
                $stmt = $pdo->prepare("
                    SELECT DISTINCT 
                        ibb.id AS ibb_id,
                        ibb.header_id,
                        ibb.boc_type,
                        ibb.boc_model,
                        ibb.boc_ord_code,
                        ibb.boc_description,
                        ibb.boc_brand,
                        ibb.boc_remarks AS Remarks,
                        ibb.boc_item_qty,
                        ibb.comp_partial_qty,

                        bbh.id AS bbh_id,
                        bbh.boc_body_id,
                        bbh.batch,
                        bbh.prepared_by,
                        bbh.date_prepared,
                        bbh.checked_by,
                        bbh.date_checked,
                        bbh.approved_by,
                        bbh.date_approved,
                        bbh.boc_qty AS body_qty,

                        ibh.id AS ibh_id,
                        ibh.so_number,
                        ibh.boc_item_no,
                        ibh.boc_qty,
                        ibh.boc_panel_name,

                        s.so_number,
                        s.prject_name,
                        s.cust_name,

                        u1.fullname AS prepared_by_name, 
                        u2.fullname AS checked_by_name, 
                        u3.fullname AS approved_by_name

                    FROM boc_batch_history bbh
                    JOIN item_boc_body ibb ON ibb.id = bbh.boc_body_id
                    JOIN item_boc_header ibh ON ibb.header_id = ibh.id
                    JOIN so_number s ON ibh.so_number = s.so_number

                    LEFT JOIN user u1 ON bbh.prepared_by = u1.user_id
                    LEFT JOIN user u2 ON bbh.checked_by = u2.user_id
                    LEFT JOIN user u3 ON bbh.approved_by = u3.user_id

                    WHERE s.so_number = :so_number
                    AND bbh.batch = :batch
                    AND bbh.status = 0
                    GROUP BY bbh.id
                ");
                $stmt->execute([
                    ':so_number' => $batch['SoNum'],
                    ':batch' => $batch['batchNo']
                ]);

                $response = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($response as $responses) {
                    $headerIds[] = $responses['ibh_id'];
                    $batchIds[] = $responses['bbh_id'];
                    $bodyIds[] = $responses['ibb_id'];
                }
            }

            $headerIds = array_unique($headerIds);
            $batchIds = array_unique($batchIds);

            if (!empty($headerIds)) {
                // Update checked_by value in item_boc_header table for the specific headerIds
                $placeholders = implode(',', array_fill(0, count($headerIds), '?'));
                $updateItemStmt = $pdo->prepare("
                    UPDATE
                        item_boc_header
                    SET
                        checked_by = ?
                    WHERE id IN ($placeholders)
                ");
                
                // Create parameters array with userId first, followed by headerIds
                $params = array_merge([$userId], $headerIds);
                $updateItemStmt->execute($params);
            }

            if (!empty($batchIds)) {
                // Update checked_by, date_checked, and remarks value in boc_batch_history table for the specific batchIds
                $placeholders = implode(',', array_fill(0, count($batchIds), '?'));
                $stmt = $pdo->prepare("
                    UPDATE
                        boc_batch_history
                    SET
                        checked_by = ?,
                        date_checked = NOW(),
                        checker_remarks = ?,
                        status = ?
                    WHERE id IN ($placeholders)
                ");
                
                // Create parameters array with userId and remarks first, followed by batchIds
                $params = array_merge([$userId, $remarks, $batchStatus], $batchIds);
                $stmt->execute($params);
            }

            if (!empty($bodyIds)) {
                // Update current_status value in item_boc_body table for the specific bodyIds
                $placeholders = implode(',', array_fill(0, count($bodyIds), '?'));
                $stmt = $pdo->prepare("
                    UPDATE
                        item_boc_body
                    SET
                        current_status = ?
                    WHERE id IN ($placeholders)
                ");
                
                $params = array_merge([$bodyStatus], $bodyIds);
                $stmt->execute($params);
            }

            $pdo->commit();

            echo json_encode(['status' => 'success', 'message' => 'Partial Items checked successfully']);
            
        } catch (Exception $e) {
            // Rollback the transaction
            $pdo->rollBack();

            // Return error response
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to check item: ' . $e->getMessage()
            ]);
        }
        exit;
    }

    // ****************************************************************************************************************************************************************************************

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_checked_batches_items'])) {

        $so_number = $_POST['so_number'];
        $remarks = $_POST['remarks'];
        $bodyStatus = $_POST['body_status'];
        $batchStatus = $_POST['batch_status'];
        $batches = json_decode($_POST['batches'], true);
        $userId = $_SESSION['id'];

        try {
            // Start a transaction
            $pdo->beginTransaction();

            $headerIds = array();
            $batchIds = array();
            $bodyIds = array();

            // Fetch data from database
            foreach ($batches as $batch) {
                $stmt = $pdo->prepare("
                    SELECT ib.id AS ibb_id, h.id AS ibh_id, bbh.id AS bbh_id
                    FROM item_boc_body ib
                    JOIN item_boc_header h ON ib.header_id = h.id
                    LEFT JOIN boc_batch_history bbh ON bbh.boc_header_id = h.id
                    AND bbh.boc_body_id = ib.id
                    WHERE h.so_number = :so_number
                    AND ib.boc_type = :orig_type 
                    AND ib.boc_model = :orig_model 
                    AND ib.boc_ord_code = :orig_ord_code 
                    AND ib.boc_description = :orig_description 
                    AND ib.boc_brand = :orig_brand
                    AND bbh.batch = :batch
                    AND bbh.status = 0
                ");
                $stmt->execute([
                    ':so_number' => $batch['SoNum'],
                    ':batch' => $batch['batchNo'],
                    ':orig_type' => $batch['orig_type'],
                    ':orig_model' => $batch['orig_model'],
                    ':orig_ord_code' => $batch['orig_ord_code'],
                    ':orig_description' => $batch['orig_description'],
                    ':orig_brand' => $batch['orig_brand']
                ]);

                $response = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($response as $responses) {
                    $headerIds[] = $responses['ibh_id'];
                    $batchIds[] = $responses['bbh_id'];
                    $bodyIds[] = $responses['ibb_id'];
                }
            }

            $headerIds = array_unique($headerIds);
            $batchIds = array_unique($batchIds);
            $bodyIds = array_unique($bodyIds);

            if (!empty($headerIds)) {
                // Update checked_by value in item_boc_header table for the specific headerIds
                $placeholders = implode(',', array_fill(0, count($headerIds), '?'));
                $updateItemStmt = $pdo->prepare("
                    UPDATE
                        item_boc_header
                    SET
                        checked_by = ?
                    WHERE id IN ($placeholders)
                ");
                
                // Create parameters array with userId first, followed by headerIds
                $params = array_merge([$userId], $headerIds);
                $updateItemStmt->execute($params);
            }

            if (!empty($batchIds)) {
                // Update checked_by, date_checked, and remarks value in boc_batch_history table for the specific batchIds
                $placeholders = implode(',', array_fill(0, count($batchIds), '?'));
                $stmt = $pdo->prepare("
                    UPDATE
                        boc_batch_history
                    SET
                        checked_by = ?,
                        date_checked = NOW(),
                        checker_remarks = ?,
                        status = ?
                    WHERE id IN ($placeholders)
                ");
                
                // Create parameters array with userId and remarks first, followed by batchIds
                $params = array_merge([$userId, $remarks, $batchStatus], $batchIds);
                $stmt->execute($params);
            }

            if (!empty($bodyIds)) {
                // Update current_status value in item_boc_body table for the specific bodyIds
                $placeholders = implode(',', array_fill(0, count($bodyIds), '?'));
                $stmt = $pdo->prepare("
                    UPDATE
                        item_boc_body
                    SET
                        current_status = ?
                    WHERE id IN ($placeholders)
                ");
                
                $params = array_merge([$bodyStatus], $bodyIds);
                $stmt->execute($params);
            }

            $pdo->commit();

            echo json_encode(['status' => 'success', 'message' => 'Partial Items checked successfully']);
            
        } catch (Exception $e) {
            // Rollback the transaction
            $pdo->rollBack();

            // Return error response
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to check item: ' . $e->getMessage()
            ]);
        }
        exit;
    }

    // ****************************************************************************************************************************************************************************************
    // =============================================================================================================approve_partial_items.php==================================================================================================================================================

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_partial_batches_for_approver') {
        try {

            $so_number = $_POST['so_num'];

            $headerIds = array();
            $so_numbers = array();

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT DISTINCT s.so_number, s.prject_name, s.cust_name, bbh.id, bbh.boc_body_id, bbh.boc_header_id, bbh.prepared_by, bbh.date_prepared, bbh.checked_by, bbh.date_checked, bbh.status, ibb.id, ibb.header_id, ibb.batch, ibb.current_status, ibh.id, ibh.so_number,
                    ibb.batch as final_batch,
                    u1.fullname AS prepared_by_name,
                    u2.fullname AS checked_by_name
                FROM boc_batch_history bbh
                JOIN item_boc_header ibh ON bbh.boc_header_id = ibh.id
                JOIN item_boc_body ibb ON bbh.boc_body_id = ibb.id
                JOIN so_number s ON ibh.so_number = s.so_number
                LEFT JOIN user u1 ON bbh.prepared_by = u1.user_id
                LEFT JOIN user u2 ON bbh.checked_by = u2.user_id
                WHERE s.so_number = :so_number
                AND ibb.current_status = 2
                GROUP BY ibb.batch;
            ");
            $stmt->execute([
                ':so_number' => $so_number
            ]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    // Get all data for partial-batches-table
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_partial_batches_info_for_approver') {
        try {

            $so_number = $_POST['so_num'];
            $batch = $_POST['batch'];
            $status = $_POST['status'];

            $headerIds = array();
            $so_numbers = array();

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT DISTINCT 
                    ibb.id AS ibb_id,
                    ibb.header_id,
                    ibb.boc_type,
                    ibb.boc_model,
                    ibb.boc_ord_code,
                    ibb.boc_description,
                    ibb.boc_brand,
                    ibb.boc_item_qty,
                    ibb.comp_partial_qty,

                    bbh.id AS bbh_id,
                    bbh.boc_body_id,
                    bbh.batch,
                    bbh.boc_remarks AS Remarks,
                    bbh.prepared_by,
                    bbh.date_prepared,
                    bbh.checked_by,
                    bbh.date_checked,
                    bbh.approved_by,
                    bbh.date_approved,
                    bbh.boc_qty AS body_qty,

                    ibh.id AS ibh_id,
                    ibh.so_number,
                    ibh.boc_item_no,
                    ibh.boc_qty,
                    ibh.boc_panel_name,

                    s.so_number,
                    s.prject_name,
                    s.cust_name,

                    u1.fullname AS prepared_by_name, 
                    u2.fullname AS checked_by_name, 
                    u3.fullname AS approved_by_name

                FROM boc_batch_history bbh
                JOIN item_boc_body ibb ON ibb.id = bbh.boc_body_id
                JOIN item_boc_header ibh ON ibb.header_id = ibh.id
                JOIN so_number s ON ibh.so_number = s.so_number

                LEFT JOIN user u1 ON bbh.prepared_by = u1.user_id
                LEFT JOIN user u2 ON bbh.checked_by = u2.user_id
                LEFT JOIN user u3 ON bbh.approved_by = u3.user_id

                WHERE s.so_number = :so_number
                AND bbh.batch = :batch
                AND ibb.current_status = :status
                GROUP BY bbh.id
            ");
            $stmt->execute([
                ':so_number' => $so_number,
                ':batch' => $batch,
                ':status' => $status
            ]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_approved_batches_for_approver') {
        try {

            $so_number = $_POST['so_num'];

            $headerIds = array();
            $so_numbers = array();

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT DISTINCT s.so_number, s.prject_name, s.cust_name, bbh.id, bbh.prepared_by, bbh.date_prepared, bbh.checked_by, bbh.date_checked, bbh.approved_by, bbh.date_approved, bbh.status, ibb.id, ibb.current_status, ibh.id,
                    bbh.batch AS final_batch,
                    u1.fullname AS prepared_by_name,
                    u2.fullname AS checked_by_name,
                    u3.fullname AS approved_by_name
                FROM boc_batch_history bbh
                JOIN item_boc_header ibh ON bbh.boc_header_id = ibh.id
                JOIN item_boc_body ibb ON bbh.boc_body_id = ibb.id
                JOIN so_number s ON ibh.so_number = s.so_number
                LEFT JOIN USER u1 ON bbh.prepared_by = u1.user_id
                LEFT JOIN USER u2 ON bbh.checked_by = u2.user_id
                LEFT JOIN USER u3 ON bbh.approved_by = u3.user_id
                WHERE s.so_number = :so_number
                AND bbh.status = 2
                GROUP BY bbh.batch;
            ");
            $stmt->execute([
                ':so_number' => $so_number
            ]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_disapproved_batches_for_approver') {
        try {

            $so_number = $_POST['so_num'];

            $headerIds = array();
            $so_numbers = array();

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT DISTINCT s.so_number, s.prject_name, s.cust_name, bbh.id, bbh.boc_body_id, bbh.boc_header_id, bbh.prepared_by, bbh.date_prepared, bbh.checked_by, bbh.date_checked, bbh.approved_by, bbh.date_approved, bbh.approver_remarks, bbh.status, ibb.id, ibb.header_id, ibb.batch, ibb.current_status, ibh.id, ibh.so_number,
                    ibb.batch as final_batch,
                    u1.fullname AS prepared_by_name,
                    u2.fullname AS checked_by_name,
                    u3.fullname AS approved_by_name
                FROM boc_batch_history bbh
                JOIN item_boc_header ibh ON bbh.boc_header_id = ibh.id
                JOIN item_boc_body ibb ON bbh.boc_body_id = ibb.id
                JOIN so_number s ON ibh.so_number = s.so_number
                LEFT JOIN user u1 ON bbh.prepared_by = u1.user_id
                LEFT JOIN user u2 ON bbh.checked_by = u2.user_id
                LEFT JOIN user u3 ON bbh.approved_by = u3.user_id
                WHERE s.so_number = :so_number
                AND ibb.current_status = 6
                GROUP BY ibb.batch;
            ");
            $stmt->execute([
                ':so_number' => $so_number
            ]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_approved_batches_items'])) {

        $so_number = $_POST['so_number'];
        $remarks = $_POST['remarks'];
        $bodyStatus = $_POST['body_status'];
        $batchStatus = $_POST['batch_status'];
        $batches = json_decode($_POST['batches'], true);
        $userId = $_SESSION['id'];

        try {
            // Start a transaction
            $pdo->beginTransaction();

            $headerIds = array();
            $batchIds = array();
            $bodyIds = array();

            // Fetch data from database
            foreach ($batches as $batch) {
                $stmt = $pdo->prepare("
                    SELECT ib.id AS ibb_id, h.id AS ibh_id, bbh.id AS bbh_id
                    FROM item_boc_body ib
                    JOIN item_boc_header h ON ib.header_id = h.id
                    LEFT JOIN boc_batch_history bbh ON bbh.boc_header_id = h.id
                    AND bbh.boc_body_id = ib.id
                    WHERE h.so_number = :so_number
                    AND ib.boc_type = :orig_type 
                    AND ib.boc_model = :orig_model 
                    AND ib.boc_ord_code = :orig_ord_code 
                    AND ib.boc_description = :orig_description 
                    AND ib.boc_brand = :orig_brand
                    AND bbh.batch = :batch
                    AND bbh.status = 1
                ");
                $stmt->execute([
                    ':so_number' => $batch['SoNum'],
                    ':batch' => $batch['batchNo'],
                    ':orig_type' => $batch['orig_type'],
                    ':orig_model' => $batch['orig_model'],
                    ':orig_ord_code' => $batch['orig_ord_code'],
                    ':orig_description' => $batch['orig_description'],
                    ':orig_brand' => $batch['orig_brand']
                ]);

                $response = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($response as $responses) {
                    $headerIds[] = $responses['ibh_id'];
                    $batchIds[] = $responses['bbh_id'];
                    $bodyIds[] = $responses['ibb_id'];
                }
            }

            $headerIds = array_unique($headerIds);
            $batchIds = array_unique($batchIds);
            $bodyIds = array_unique($bodyIds);

            if (!empty($headerIds)) {
                // Update checked_by value in item_boc_header table for the specific headerIds
                $placeholders = implode(',', array_fill(0, count($headerIds), '?'));
                $updateItemStmt = $pdo->prepare("
                    UPDATE
                        item_boc_header
                    SET
                        approved_by = ?
                    WHERE id IN ($placeholders)
                ");
                
                // Create parameters array with userId first, followed by headerIds
                $params = array_merge([$userId], $headerIds);
                $updateItemStmt->execute($params);
            }

            if (!empty($batchIds)) {
                // Update checked_by, date_checked, and remarks value in boc_batch_history table for the specific batchIds
                $placeholders = implode(',', array_fill(0, count($batchIds), '?'));
                $stmt = $pdo->prepare("
                    UPDATE
                        boc_batch_history
                    SET
                        approved_by = ?,
                        date_approved = NOW(),
                        approver_remarks = ?,
                        status = ?
                    WHERE id IN ($placeholders)
                ");
                
                // Create parameters array with userId and remarks first, followed by batchIds
                $params = array_merge([$userId, $remarks, $batchStatus], $batchIds);
                $stmt->execute($params);
            }

            if (!empty($bodyIds)) {
                // Update current_status value in item_boc_body table for the specific bodyIds
                $placeholders = implode(',', array_fill(0, count($bodyIds), '?'));
                $stmt = $pdo->prepare("
                    UPDATE
                        item_boc_body
                    SET
                        current_status = ?
                    WHERE id IN ($placeholders)
                ");
                
                $params = array_merge([$bodyStatus], $bodyIds);
                $stmt->execute($params);
            }

            $pdo->commit();

            echo json_encode(['status' => 'success', 'message' => 'Partial Items checked successfully']);
            
        } catch (Exception $e) {
            // Rollback the transaction
            $pdo->rollBack();

            // Return error response
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to check item: ' . $e->getMessage()
            ]);
        }
        exit;
    }

    // ****************************************************************************************************************************************************************************************

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_approved_batches'])) {

        $so_number = $_POST['so_number'];
        // $is_approved = $_POST['if_approved'];
        $remarks = $_POST['remarks'];
        $bodyStatus = $_POST['body_status'];
        $batchStatus = $_POST['batch_status'];
        $batches = json_decode($_POST['batches'], true);
        $userId = $_SESSION['id'];

        try {
            // Start a transaction
            $pdo->beginTransaction();

            $headerIds = array();
            $batchIds = array();

            // Fetch data from database
            foreach ($batches as $batch) {
                $stmt = $pdo->prepare("
                    SELECT DISTINCT 
                        ibb.id AS ibb_id,
                        ibb.header_id,
                        ibb.boc_type,
                        ibb.boc_model,
                        ibb.boc_ord_code,
                        ibb.boc_description,
                        ibb.boc_brand,
                        ibb.boc_remarks AS Remarks,
                        ibb.boc_item_qty,
                        ibb.comp_partial_qty,

                        bbh.id AS bbh_id,
                        bbh.boc_body_id,
                        bbh.batch,
                        bbh.prepared_by,
                        bbh.date_prepared,
                        bbh.checked_by,
                        bbh.date_checked,
                        bbh.approved_by,
                        bbh.date_approved,
                        bbh.boc_qty AS body_qty,

                        ibh.id AS ibh_id,
                        ibh.so_number,
                        ibh.boc_item_no,
                        ibh.boc_qty,
                        ibh.boc_panel_name,

                        s.so_number,
                        s.prject_name,
                        s.cust_name,

                        u1.fullname AS prepared_by_name, 
                        u2.fullname AS checked_by_name, 
                        u3.fullname AS approved_by_name

                    FROM boc_batch_history bbh
                    JOIN item_boc_body ibb ON ibb.id = bbh.boc_body_id
                    JOIN item_boc_header ibh ON ibb.header_id = ibh.id
                    JOIN so_number s ON ibh.so_number = s.so_number

                    LEFT JOIN user u1 ON bbh.prepared_by = u1.user_id
                    LEFT JOIN user u2 ON bbh.checked_by = u2.user_id
                    LEFT JOIN user u3 ON bbh.approved_by = u3.user_id

                    WHERE s.so_number = :so_number
                    AND bbh.batch = :batch
                    AND bbh.status = 1
                    GROUP BY bbh.id
                ");
                $stmt->execute([
                    ':so_number' => $batch['SoNum'],
                    ':batch' => $batch['batchNo']
                ]);

                $response = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($response as $responses) {
                    $headerIds[] = $responses['ibh_id'];
                    $batchIds[] = $responses['bbh_id'];
                    $bodyIds[] = $responses['ibb_id'];
                }
            }

            $headerIds = array_unique($headerIds);
            $batchIds = array_unique($batchIds);

            if (!empty($headerIds)) {
                // Update checked_by value in item_boc_header table for the specific headerIds
                $placeholders = implode(',', array_fill(0, count($headerIds), '?'));
                $updateItemStmt = $pdo->prepare("
                    UPDATE
                        item_boc_header
                    SET
                        approved_by = ?
                    WHERE id IN ($placeholders)
                ");
                
                // Create parameters array with userId first, followed by headerIds
                $params = array_merge([$userId], $headerIds);
                $updateItemStmt->execute($params);
            }

            if (!empty($batchIds)) {
                // Update approved_by, date_approved, and remarks value in boc_batch_history table for the specific batchIds
                $placeholders = implode(',', array_fill(0, count($batchIds), '?'));
                $stmt = $pdo->prepare("
                    UPDATE
                        boc_batch_history
                    SET
                        approved_by = ?,
                        date_approved = NOW(),
                        approver_remarks = ?,
                        status = ?
                    WHERE id IN ($placeholders)
                ");
                
                // Create parameters array with userId and remarks first, followed by batchIds
                $params = array_merge([$userId, $remarks, $batchStatus], $batchIds);
                $stmt->execute($params);
            }

            if (!empty($bodyIds)) {
                // Update current_status value in item_boc_body table for the specific bodyIds
                $placeholders = implode(',', array_fill(0, count($bodyIds), '?'));
                $stmt = $pdo->prepare("
                    UPDATE
                        item_boc_body
                    SET
                        current_status = ?
                    WHERE id IN ($placeholders)
                ");
                
                $params = array_merge([$bodyStatus], $bodyIds);
                $stmt->execute($params);
            }

            $pdo->commit();

            echo json_encode(['status' => 'success', 'message' => 'Partial Items approved successfully']);
            
        } catch (Exception $e) {
            // Rollback the transaction
            $pdo->rollBack();

            // Return error response
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to check item: ' . $e->getMessage()
            ]);
        }
        exit;
    }

    // ****************************************************************************************************************************************************************************************
    // =============================================================================================================bom_creation.php==================================================================================================================================================

    if (isset($_POST['bom_get_details']) && (isset($_POST['so_number']))) {
        $so_number = $_POST['so_number'];
        // $projType = $_POST['projType'];
        
        // // Fetch BOM header details
        // $stmt = $pdo->prepare("SELECT prject_name, cust_name, project_type FROM so_number WHERE so_number = :so_number");
        // $stmt->execute(['so_number' => $so_number]);
        // $salesOrderDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        // // Fetch BOM body details
        // $stmt = $pdo->prepare("SELECT * FROM item_bom_body WHERE temp_id <> 0");
        // $stmt->execute();
        // $bomBody = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // if (!empty($bomBody)) {
        //     foreach ($bomBody as $bom) {
        //         // Fetch BOM header details
        //         $stmt = $pdo->prepare("SELECT id FROM item_bom_header
        //             WHERE so_number = :so_number
        //             AND item_number = :item_number
        //             AND bom_qty = :bom_qty
        //         ");
        //         $stmt->execute([
        //             'so_number' => $so_number,
        //             'item_number' => $bom['temp_id'],
        //             'bom_qty' => $bom['comp_partial_qty'] 
        //         ]);
        //         $bomHeader = $stmt->fetch(PDO::FETCH_ASSOC);

        //         // get the id from item_boc_body
        //         $stmt = $pdo->prepare("SELECT b.id FROM item_boc_body b
        //             LEFT JOIN item_boc_header h ON b.header_id = h.id
        //             WHERE so_number = :so_number
        //             AND h.boc_item_no = :item_number
        //             AND b.boc_item_qty = :item_qty
        //             AND b.boc_type = :item_type
        //             AND b.boc_model = :item_model
        //             AND b.boc_brand = :item_brand
        //             AND b.boc_description = :item_description
        //         ");
        //         $stmt->execute([
        //             'so_number' => $so_number,
        //             'item_number' => $bom['temp_id'],
        //             'item_qty' => $bom['qty'],
        //             'item_type' => $bom['type'],
        //             'item_model' => $bom['model'],
        //             'item_brand' => $bom['brand'],
        //             'item_description' => $bom['description']
        //         ]);
        //         $bomDescId = $stmt->fetch(PDO::FETCH_COLUMN);

        //         $stmt = $pdo->prepare("UPDATE item_bom_body
        //             SET bom_header_id = :bom_header_id,
        //                 boc_desc_id = :bom_desc_id,
        //                 temp_id = 0,
        //                 comp_partial_qty = 0
        //             WHERE temp_id = :item_number
        //             AND comp_partial_qty = :comp_partial_qty
        //         ");
        //         $stmt->execute([
        //             'bom_header_id' => $bomHeader['id'],
        //             'bom_desc_id' => $bomDescId,
        //             'item_number' => $bom['temp_id'],
        //             'comp_partial_qty' => $bom['comp_partial_qty']
        //         ]);
        //     }
        // }

        // if (!empty($bomBody)) {
        //     foreach ($bomBody as $bom) {
        //         // First, get the so_number from item_boc_header using the temp_id
        //         $stmt = $pdo->prepare("SELECT h.so_number FROM item_boc_header h
        //             LEFT JOIN item_boc_body b ON b.header_id = h.id
        //             WHERE b.id = (
        //                 SELECT b2.id FROM item_boc_body b2
        //                 LEFT JOIN item_boc_header h2 ON b2.header_id = h2.id
        //                 WHERE h2.boc_item_no = :item_number
        //                 AND b2.boc_item_qty = :item_qty
        //                 AND b2.boc_type = :item_type
        //                 AND b2.boc_model = :item_model
        //                 AND b2.boc_brand = :item_brand
        //                 AND b2.boc_description = :item_description
        //                 LIMIT 1
        //             )
        //         ");
        //         $stmt->execute([
        //             'item_number' => $bom['temp_id'],
        //             'item_qty' => $bom['qty'],
        //             'item_type' => $bom['type'],
        //             'item_model' => $bom['model'],
        //             'item_brand' => $bom['brand'],
        //             'item_description' => $bom['description']
        //         ]);
        //         $so_number = $stmt->fetch(PDO::FETCH_COLUMN);
                
        //         // Skip if no matching so_number found
        //         if (!$so_number) {
        //             continue;
        //         }

        //         // Fetch BOM header details using the correct so_number
        //         $stmt = $pdo->prepare("SELECT id FROM item_bom_header
        //             WHERE so_number = :so_number
        //             AND item_number = :item_number
        //             AND bom_qty = :bom_qty
        //         ");
        //         $stmt->execute([
        //             'so_number' => $so_number,
        //             'item_number' => $bom['temp_id'],
        //             'bom_qty' => $bom['comp_partial_qty'] 
        //         ]);
        //         $bomHeader = $stmt->fetch(PDO::FETCH_ASSOC);
                
        //         // Skip if no matching header found
        //         if (!$bomHeader) {
        //             continue;
        //         }

        //         // Get the id from item_boc_body
        //         $stmt = $pdo->prepare("SELECT b.id FROM item_boc_body b
        //             LEFT JOIN item_boc_header h ON b.header_id = h.id
        //             WHERE h.so_number = :so_number
        //             AND h.boc_item_no = :item_number
        //             AND b.boc_item_qty = :item_qty
        //             AND b.boc_type = :item_type
        //             AND b.boc_model = :item_model
        //             AND b.boc_brand = :item_brand
        //             AND b.boc_description = :item_description
        //         ");
        //         $stmt->execute([
        //             'so_number' => $so_number,
        //             'item_number' => $bom['temp_id'],
        //             'item_qty' => $bom['qty'],
        //             'item_type' => $bom['type'],
        //             'item_model' => $bom['model'],
        //             'item_brand' => $bom['brand'],
        //             'item_description' => $bom['description']
        //         ]);
        //         $bomDescId = $stmt->fetch(PDO::FETCH_COLUMN);

        //         // Update with the specific record's ID to avoid updating all matching temp_id records
        //         $stmt = $pdo->prepare("UPDATE item_bom_body
        //             SET bom_header_id = :bom_header_id,
        //                 boc_desc_id = :bom_desc_id,
        //                 temp_id = 0,
        //                 comp_partial_qty = 0
        //             WHERE id = :bom_body_id
        //         ");
        //         $stmt->execute([
        //             'bom_header_id' => $bomHeader['id'],
        //             'bom_desc_id' => $bomDescId,
        //             'bom_body_id' => $bom['id']  // Use the specific record ID
        //         ]);
        //     }
        // }

        // Fetch BOM items
        // $stmt = $pdo->prepare("
        //     SELECT 
        //         h.id as header_id,
        //         h.so_number,
        //         h.prod_line,
        //         h.item_number,
        //         h.unit_of_pcs,
        //         h.panel_name,
        //         h.bom_qty,

        //         b.id AS body_id,
        //         b.bom_header_id,
        //         b.qty,
        //         b.comp_partial_qty,
        //         b.type,
        //         b.model,
        //         b.brand,
        //         b.description,
        //         b.bom_symbol,
        //         b.lugs,
        //         b.lugs_type,
        //         b.pole_multiplier,
        //         b.ground_multiplier,
        //         b.remarks,
        //         b.ord_code,
        //         b.batch,
        //         b.current_status,

        //         a.id as amp_id,
        //         a.ampacity,
        //         a.wire_size,
        //         a.wire_size_multiplier,
        //         a.crimmping_lugs_commercial,
        //         a.crimping_lugs_commercial_LVSG,
        //         a.crimmping_lugs_japanese,
        //         a.mechanical_lugs,
        //         a.mechanical_lugs_multiplier,
        //         a.ground

        //     FROM item_bom_header h
        //     JOIN item_bom_body b ON h.id = b.bom_header_id
        //     LEFT JOIN bom_ampacity a ON a.id = b.ampacity_id
        //     WHERE h.so_number = :so_number
        // ");
        $stmt = $pdo->prepare("
            SELECT 
                h.*, b.*,

                a.id as amp_id,
                a.ampacity,
                a.wire_size,
                a.wire_size_multiplier,
                a.crimmping_lugs_commercial,
                a.crimping_lugs_commercial_LVSG,
                a.crimmping_lugs_japanese,
                a.mechanical_lugs,
                a.mechanical_lugs_multiplier,
                a.ground

            FROM item_bom_header h
            JOIN item_bom_body b ON h.id = b.bom_header_id
            LEFT JOIN bom_ampacity a ON a.id = b.ampacity_id
            WHERE h.so_number = :so_number
        ");
        $stmt->execute(['so_number' => $so_number]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch latest addendum records
        $stmt = $pdo->prepare("
            SELECT bad.* 
            FROM bom_add_deduc bad
            INNER JOIN (
                SELECT bom_body_id, MAX(id) as max_id 
                FROM bom_add_deduc 
                GROUP BY bom_body_id
            ) latest ON bad.id = latest.max_id
            WHERE bad.bom_header_id IN (
                SELECT id FROM item_bom_header WHERE so_number = :so_number
            )
        ");
        $stmt->execute(['so_number' => $so_number]);
        $latestAddendums = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $addendumMap = [];
        foreach ($latestAddendums as $addendum) {
            $addendumMap[$addendum['bom_body_id']] = $addendum;
        }

        if ($salesOrderDetails) {
            echo json_encode([
                'success' => true,
                'so_number' => $salesOrderDetails,
                'items' => $items,
                'addendums' => $addendumMap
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
    
    // Get unique data for partial-batches-table
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_crimping_lugs_comm') {
        try {

            $ampId = $_POST['amp_id'];
            $prodLine = $_POST['prod_line'];

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT 
                    CASE 
                        WHEN :prod_line IN ('DP', 'LP', 'ECB', 'METER CENTER') 
                            OR :prod_line LIKE '%DP%' 
                            OR :prod_line LIKE '%LP%' 
                            OR :prod_line LIKE '%ECB%' 
                            OR :prod_line LIKE '%METER CENTER%' 
                        THEN a.crimmping_lugs_commercial
                        WHEN :prod_line IN ('LVSG') 
                            OR :prod_line LIKE '%LVSG%' 
                        THEN a.crimping_lugs_commercial_LVSG
                        ELSE NULL
                    END AS crimping_lugs_commercial
                FROM bom_ampacity a
                WHERE a.id = :amp_id
            ");

            $stmt->execute([
                'prod_line' => $prodLine, 
                'amp_id' => $ampId
            ]);
            $response = $stmt->fetch(PDO::FETCH_ASSOC);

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
    
    // Get unique data for partial-batches-table
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_crimping_lugs_jap') {
        try {

            $ampId = $_POST['amp_id'];
            $prodLine = $_POST['prod_line'];

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT 
                    crimmping_lugs_japanese AS crimping_lugs_jap
                FROM bom_ampacity a
                WHERE a.id = :amp_id
            ");

            $stmt->execute([
                'amp_id' => $ampId
            ]);
            $response = $stmt->fetch(PDO::FETCH_ASSOC);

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
    
    // Get unique data for partial-batches-table
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_amp_data') {
        try {
            $amp = $_POST['ampacity'];

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT 
                    *
                FROM bom_ampacity
                WHERE ampacity = :amp
                LIMIT 1
            ");

            $stmt->execute([
                'amp' => $amp
            ]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            // Send JSON response
            header('Content-Type: application/json');
            if ($data) {
                echo json_encode([
                    'success' => true,
                    'data' => $data
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'No data found for the selected ampacity'
                ]);
            }
            exit;
        } catch (Exception $e) {
            // Send error response
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
            exit;
        }
    }
    
    // ****************************************************************************************************************************************************************************************
    
    // Get unique data for partial-batches-table
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_prod_line') {
        try {

            $itemNo = $_POST['item_no'];

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT 
                    prod_line
                FROM item_bom_header
                WHERE item_number = :ItemNo
            ");

            $stmt->execute([
                'ItemNo' => $itemNo
            ]);
            $response = $stmt->fetch(PDO::FETCH_ASSOC);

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

    // original code / not working kasi di nakatanggal constraints
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_bom_item'])) {
        try {
            // Start a transaction
            $pdo->beginTransaction();

            // Get the item ID to delete
            $itemId = $_POST['item_id'];

            // First, find the details of the item to be deleted
            $stmt = $pdo->prepare("
                SELECT h.so_number, b.id, b.type, b.model, b.ord_code, b.description, b.brand, b.bom_header_id
                FROM item_bom_body b
                JOIN item_bom_header h ON b.bom_header_id = h.id
                WHERE b.id = :id
            ");
            $stmt->execute(['id' => $itemId]);
            $itemDetails = $stmt->fetch(PDO::FETCH_ASSOC);  // CHANGED: fetch() instead of fetchAll()

            if ($itemDetails) {
                // Find and delete all items in the same group
                $deleteGroupStmt = $pdo->prepare("
                    DELETE b FROM item_bom_body b
                    JOIN item_bom_header h ON b.bom_header_id = h.id
                    WHERE h.so_number = :so_number
                    AND b.id = :id
                ");
                $deleteGroupStmt->execute([
                    'so_number' => $itemDetails['so_number'],
                    'id' => $itemDetails['id'],
                ]);

                // Check how many rows were deleted
                $deletedCount = $deleteGroupStmt->rowCount();

                if ($deletedCount === 0) {
                    // No rows were deleted
                    throw new Exception("Selected Item not Deleted");
                }

                // Check remaining items for this header_id
                $remainingItemsStmt = $pdo->prepare("
                    SELECT COUNT(*) as remaining_items
                    FROM item_bom_body
                    WHERE bom_header_id = :header_id
                ");
                $remainingItemsStmt->execute(['header_id' => $itemDetails['bom_header_id']]);
                $remainingItemsCount = $remainingItemsStmt->fetch(PDO::FETCH_ASSOC)['remaining_items'];

                // If no items remain, delete the header and set is_bocUpload to 'no'
                if ($remainingItemsCount == 0) {
                    // Delete the header
                    $deleteHeaderStmt = $pdo->prepare("DELETE FROM item_bom_header WHERE id = :header_id");
                    $deleteHeaderStmt->execute(['header_id' => $itemDetails['bom_header_id']]);

                    // Update is_bocUpload status in item table for the specific SO number
                    $updateItemStmt = $pdo->prepare("UPDATE item SET is_bocUpload = 'no' WHERE so_number = :so_number");
                    $updateItemStmt->execute(['so_number' => $itemDetails['so_number']]);
                }

                // Commit the transaction
                $pdo->commit();

                // Return success response
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Item deleted successfully',
                    'deleted_count' => $deletedCount
                ]);
            } else {
                // Item not found
                throw new Exception("Selected Item not Deleted");
            }
        } catch (Exception $e) {
            // Rollback the transaction
            $pdo->rollBack();

            // Return error response
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }

    // ****************************************************************************************************************************************************************************************

    // Get unique data for recommendation
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'bom_get_recomm') {
        try {
            $so_number = $_POST['so_number'];
            // Fetch data from database
            $boc_brands = $pdo->query("SELECT brand_name FROM boc_brand ORDER BY brand_name")->fetchAll(PDO::FETCH_ASSOC);
            $boc_types = $pdo->query("SELECT type_name FROM boc_type ORDER BY type_name")->fetchAll(PDO::FETCH_ASSOC);
            $boc_models = $pdo->query("SELECT model_name FROM boc_model ORDER BY model_name")->fetchAll(PDO::FETCH_ASSOC);

            $brands = $pdo->query("SELECT exclude_brand FROM boc_exclude_brand ORDER BY exclude_brand")->fetchAll(PDO::FETCH_ASSOC);
            $types = $pdo->query("SELECT exclude_type FROM boc_exclude_type ORDER BY exclude_type")->fetchAll(PDO::FETCH_ASSOC);
            $descriptions = $pdo->query("SELECT desc_name FROM boc_description ORDER BY desc_name")->fetchAll(PDO::FETCH_ASSOC);
            $stmt = $pdo->prepare("SELECT project_type FROM so_number WHERE so_number = :so_number");
            $stmt->execute(['so_number' => $so_number]);
            $projectType = $stmt->fetch(PDO::FETCH_ASSOC);
            $ampacity = $pdo->query("SELECT ampacity FROM bom_ampacity ORDER BY ampacity")->fetchAll(PDO::FETCH_ASSOC);

            // Combine data into a response
            $response = [
                'boc_brands' => $boc_brands,
                'boc_types' => $boc_types,
                'boc_models' => $boc_models,
                'brands' => $brands,
                'types' => $types,
                'descriptions' => $descriptions,
                'ampacity' => $ampacity,
                'projectType' => $projectType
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
    
    // Get unique data for partial-batches-table
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'bom_get_partial_batches') {
        try {

            $so_number = $_POST['so_num'];

            $headerIds = array();
            $so_numbers = array();

            // Fetch data from database
            $stmt = $pdo->prepare("
                WITH ranked_records AS (
                    SELECT DISTINCT ibb.id AS ibb_id,
                                    ibb.bom_header_id,
                                    ibb.type,
                                    ibb.model,
                                    ibb.ord_code,
                                    ibb.description,
                                    ibb.brand,
                                    ibb.qty AS bom_item_qty,
                                    ibb.comp_partial_qty,
                                    ibb.current_status,
                                    bbh.id AS bbh_id,
                                    bbh.bom_body_id,
                                    bbh.bom_remarks AS Remarks,
                                    bbh.prepared_by AS batch_Prepared,
                                    bbh.date_prepared,
                                    bbh.checked_by AS batch_Checked,
                                    bbh.date_checked,
                                    bbh.approved_by AS batch_Approved,
                                    bbh.date_approved,
                                    bbh.bom_qty AS body_qty,
                                    bbh.status,
                                    ibh.id AS ibh_id,
                                    ibh.so_number AS header_SO,
                                    ibh.item_number,
                                    ibh.bom_qty,
                                    ibh.panel_name,
                                    ibh.prepared_by,
                                    ibh.checked_by,
                                    ibh.approved_by,
                                    s.so_number,
                                    s.prject_name,
                                    s.cust_name,
                                    bbh.batch as final_batch,
                                    u1.fullname AS prepared_by_name,
                                    u2.fullname AS checked_by_name,
                                    u3.fullname AS approved_by_name,
                                    -- Prioritize records with non-NULL approval fields, then by bbh.id DESC
                                    ROW_NUMBER() OVER (
                                        PARTITION BY bbh.batch, s.so_number
                                        ORDER BY 
                                            CASE WHEN ibh.prepared_by IS NOT NULL 
                                                AND ibh.checked_by IS NOT NULL 
                                                AND ibh.approved_by IS NOT NULL 
                                                THEN 0
                                            WHEN ibh.prepared_by IS NOT NULL 
                                                AND ibh.checked_by IS NOT NULL 
                                                THEN 1
                                            ELSE 2 END,
                                            bbh.id DESC
                                    ) as rn
                    FROM bom_batch_history bbh
                    JOIN item_bom_header ibh ON bbh.bom_header_id = ibh.id
                    JOIN item_bom_body ibb ON ibb.bom_header_id = ibh.id
                    JOIN so_number s ON ibh.so_number = s.so_number
                    LEFT JOIN user u1 ON ibh.prepared_by = u1.user_id
                    LEFT JOIN user u2 ON ibh.checked_by = u2.user_id
                    LEFT JOIN user u3 ON ibh.approved_by = u3.user_id
                    WHERE s.so_number = :so_number
                    AND bbh.status IN (0, 1, 2)
                )
                SELECT *
                FROM ranked_records
                WHERE rn = 1;
            ");

            $stmt->execute([
                ':so_number' => $so_number
            ]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    
    // Get unique data for partial-batches-table
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'bom_get_disapproved_partial_batches') {
        try {

            $so_number = $_POST['so_num'];

            $headerIds = array();
            $so_numbers = array();

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT ibb.id AS ibb_id,
                    ibb.bom_header_id,
                    ibb.type,
                    ibb.model,
                    ibb.ord_code,
                    ibb.description,
                    ibb.brand,
                    ibb.qty AS bom_item_qty,
                    ibb.comp_partial_qty,
                    ibb.current_status,

                    bbh.id AS bbh_id,
                    bbh.bom_body_id,
                    bbh.bom_remarks AS Remarks,
                    bbh.prepared_by,
                    bbh.date_prepared,
                    bbh.checked_by,
                    bbh.date_checked,
                    bbh.checker_remarks,
                    bbh.approved_by,
                    bbh.date_approved,
                    bbh.approver_remarks,
                    bbh.bom_qty AS body_qty,

                    ibh.id AS ibh_id,
                    ibh.so_number AS header_SO,
                    ibh.item_number,
                    ibh.bom_qty,
                    ibh.panel_name,
                    s.so_number,
                    s.prject_name,
                    s.cust_name,
                    bbh.batch as final_batch,
                    u1.fullname AS prepared_by_name, 
                    u2.fullname AS checked_by_name, 
                    u3.fullname AS approved_by_name
                FROM bom_batch_history bbh
                LEFT JOIN item_bom_body ibb ON ibb.id = bbh.bom_body_id
                LEFT JOIN item_bom_header ibh ON ibh.id = ibb.bom_header_id
                LEFT JOIN so_number s ON ibh.so_number = s.so_number
                LEFT JOIN user u1 ON bbh.prepared_by = u1.user_id
                LEFT JOIN user u2 ON bbh.checked_by = u2.user_id
                LEFT JOIN user u3 ON bbh.approved_by = u3.user_id
                WHERE ibh.so_number = :so_number
                AND bbh.status IN (4, 5)
                AND bbh.checked_by IS NOT NULL
                OR bbh.approved_by IS NOT NULL
                GROUP BY bbh.batch
            ");

            $stmt->execute([
                ':so_number' => $so_number
            ]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    
    // Get all data for drafts-table
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'bom_get_drafts') {
        try {

            $so_number = $_POST['so_num'];

            $headerIds = array();
            $so_numbers = array();

            // Fetch data from database
            $stmt = $pdo->prepare("
                SELECT 
                    ibb.id AS ibb_id, 
                    ibh.id AS ibh_id, 
                    ibh.so_number,
                    bbh.id AS bbh_id,
                    bbh.bom_body_id,
                    bbh.bom_header_id,
                    ibb.batch,
                    bbh.bom_remarks,
                    bbh.bom_qty,
                    bbh.general_remarks,
                    bbh.date_time_drafted
                FROM item_bom_body ibb 
                JOIN item_bom_header ibh ON ibb.bom_header_id = ibh.id
                LEFT JOIN bom_batch_history bbh ON bbh.bom_header_id = ibh.id
                AND bbh.bom_body_id = ibb.id
                WHERE ibh.so_number = :so_number
                    AND bbh.status = 3
                GROUP BY 
                    bbh.general_remarks, 
                    bbh.date_time_drafted, 
                    ibh.so_number,
                    ibb.batch;
            ");
            $stmt->execute([
                ':so_number' => $so_number
            ]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
        
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_bom_edited_items'])) {
        $editedItems = json_decode($_POST['edited_items'], true);
        $quantityUpdates = json_decode($_POST['quantity_updates'], true);
        $quantityAddition = json_decode($_POST['quantity_addition'], true);
        $addedItems = json_decode($_POST['added_items'], true);
        // $partialItems = json_decode($_POST['partial_items'], true);
        $userId = $_SESSION['id'];

        try {
            $pdo->beginTransaction();

            // Track affected headers and bodies
            $affectedHeaderIds = array();
            $affectedSoNumbers = array();

            // Track affected item_bom_body IDs for batch update
            $affectedBodyIds = array();

            // First, collect all affected body IDs from both edits and quantity updates
            // For edited items
            foreach ($editedItems as $editedItem) {
                $stmt = $pdo->prepare("
                    SELECT ib.id, h.id as header_id, h.so_number
                    FROM item_bom_body ib
                    JOIN item_bom_header h ON ib.bom_header_id = h.id
                    WHERE ib.type = :orig_type 
                    AND ib.model = :orig_model 
                    AND ib.ord_code = :orig_ord_code 
                    AND ib.description = :orig_description 
                    AND ib.brand = :orig_brand
                    AND ib.ampacity_id = :orig_amp_id
                    AND ib.bom_symbol = :orig_bom_symbol
                    AND h.prepared_by = :userId 
                ");

                $stmt->execute([
                    ':orig_type' => $editedItem['orig_type'],
                    ':orig_model' => $editedItem['orig_model'],
                    ':orig_ord_code' => $editedItem['orig_ord_code'],
                    ':orig_description' => $editedItem['orig_description'],
                    ':orig_brand' => $editedItem['orig_brand'],
                    ':orig_amp_id' => $editedItem['orig_amp_id'],
                    ':orig_bom_symbol' => $editedItem['orig_symbol'],
                    ':userId' => $userId
                ]);

                // naglalabas ng boc_body id, boc_header id AS header and boc_header so number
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
                    ':type' => $update['orig_type'],
                    ':model' => $update['orig_model'],
                    ':ord_code' => $update['orig_ord_code'],
                    ':description' => $update['orig_description'],
                    ':brand' => $update['orig_brand'],
                    ':amp_id' => $update['orig_amp_id'],
                    ':bom_symbol' => $update['orig_symbol']
                ];

                $stmt = $pdo->prepare("
                    SELECT 
                        b.id as body_id, 
                        b.bom_header_id,
                        h.so_number
                    FROM item_bom_body b
                    JOIN item_bom_header h ON b.bom_header_id = h.id
                    WHERE b.type = :type 
                    AND b.model = :model 
                    AND b.ord_code = :ord_code 
                    AND b.description = :description 
                    AND b.brand = :brand
                    AND b.ampacity_id = :amp_id
                    AND b.bom_symbol = :bom_symbol
                    AND h.item_number = :item_no
                    AND h.prepared_by = :userId
                ");

                $stmt->execute(array_merge($originalFields, [
                    ':item_no' => $update['item_no'],
                    ':userId' => $userId
                ]));

                $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($items as $item) {
                    $affectedBodyIds[] = $item['body_id'];
                    $affectedHeaderIds[] = $item['bom_header_id'];

                    if (!in_array($item['so_number'], $affectedSoNumbers)) {
                        $affectedSoNumbers[] = $item['so_number'];
                    }
                }
            }

            // For partial items
            // foreach ($partialItems as $partialItem) {
            //     $originalFields = [
            //         ':qty' => $partialItem['qty'],
            //         ':orig_type' => $partialItem['orig_type'],
            //         ':orig_model' => $partialItem['orig_model'],
            //         ':orig_ord_code' => $partialItem['orig_ord_code'],
            //         ':orig_description' => $partialItem['orig_description'],
            //         ':orig_brand' => $partialItem['orig_brand']
            //     ];

            //     $stmt = $pdo->prepare("
            //         SELECT 
            //             b.id as body_id, 
            //             b.bom_header_id,
            //             h.so_number
            //         FROM item_boc_body b
            //         JOIN item_boc_header h ON b.bom_header_id = h.id
            //         WHERE b.boc_type = :orig_type 
            //         AND b.boc_model = :orig_model 
            //         AND b.boc_ord_code = :orig_ord_code 
            //         AND b.boc_description = :orig_description 
            //         AND b.boc_brand = :orig_brand
            //         AND h.boc_qty = :qty
            //         AND h.assigned_to = :userId
            //     ");

            //     $stmt->execute(array_merge($originalFields, [
            //         ':userId' => $userId
            //     ]));

            //     $partials = $stmt->fetchAll(PDO::FETCH_ASSOC);

            //     foreach ($partials as $partial) {
            //         $affectedBodyIds[] = $partial['body_id'];
            //         $affectedHeaderIds[] = $partial['header_id'];

            //         if (!in_array($partial['so_number'], $affectedSoNumbers)) {
            //             $affectedSoNumbers[] = $partial['so_number'];
            //         }
            //     }
            // }

            // Make sure we have unique IDs
            $affectedBodyIds = array_unique($affectedBodyIds);
            $affectedHeaderIds = array_unique($affectedHeaderIds);

            // STEP 1: SAVE ORIGINAL DATA TO HISTORY BEFORE ANY UPDATES
            // Get the current suffix letters for each SO number
            $soSuffixes = [];
            foreach ($affectedSoNumbers as $soNumber) {
                $stmt = $pdo->prepare("
                    SELECT MAX(addendum_file_name) as last_file
                    FROM bom_add_deduc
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

            if (!empty($quantityUpdates)) {
                foreach ($quantityUpdates as $update) {
                    $originalFields = [
                        ':type' => $update['orig_type'],
                        ':model' => $update['orig_model'],
                        ':ord_code' => $update['orig_ord_code'],
                        ':description' => $update['orig_description'],
                        ':brand' => $update['orig_brand'],
                        ':amp_id' => $update['orig_amp_id'],
                        ':bom_symbol' => $update['orig_symbol'],
                        ':lugs' => $update['orig_lugs'],
                        ':lugs_type' => $update['orig_lugs_type']
                    ];

                    // Find all items in the group assigned to current user
                    $stmt = $pdo->prepare("
                        SELECT 
                            b.id as body_id, 
                            b.bom_header_id, 
                            (b.qty * h.bom_qty * b.w_multiplier *
                                CASE 
                                    WHEN b.lugs_type = 'CL' THEN b.pole_multiplier
                                    WHEN b.lugs_type = 'GL' THEN b.ground_multiplier
                                    ELSE 1
                                END
                            ) as orig_qty,
                            CASE 
                                WHEN b.lugs_type = 'CL' THEN b.pole_multiplier
                                WHEN b.lugs_type = 'GL' THEN b.ground_multiplier
                                ELSE 1
                            END as multiplier,
                            b.w_multiplier,
                            h.bom_qty,
                            h.bom_file_name, 
                            h.so_number
                        FROM item_bom_body b
                        JOIN item_bom_header h ON b.bom_header_id = h.id
                        WHERE b.type = :type 
                        AND b.model = :model 
                        AND b.ord_code = :ord_code 
                        AND b.description = :description 
                        AND b.brand = :brand
                        AND b.ampacity_id = :amp_id
                        AND b.bom_symbol = :bom_symbol
                        AND h.item_number = :item_no
                        AND b.lugs = :lugs
                        AND b.lugs_type = :lugs_type
                        AND h.prepared_by = :userId
                    ");

                    $stmt->execute(array_merge($originalFields, [
                        ':item_no' => $update['item_no'],
                        ':userId' => $userId
                    ]));

                    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($items as $item) {
                        $item['new_qty'] = $update['new_value'];
                        $allItems[] = $item;
                    }

                    // echo json_encode($allItems);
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
                        $newQty = $item['new_qty'] / $item['bom_qty'] / $item['multiplier'] / $item['w_multiplier'] / count($items);
                        $origQty = $item['orig_qty'];
                        $difference = $newQty - $origQty;

                        // Determine if it's additive or deductive
                        $isAdditive = $difference > 0 ? 1 : 0;
                        $isDeductive = $difference < 0 ? 1 : 0;

                        // Generate addendum_file_name
                        $bocFileName = $item['bom_file_name'];
                        $baseName = pathinfo($bocFileName, PATHINFO_FILENAME);
                        $addendumFileName = "{$baseName}_{$soNumber}_{$suffix}.xlsx";

                        // Insert into boc_add_deduc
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
                            ':header_id' => $item['bom_header_id'],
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
                            UPDATE item_bom_body 
                            SET qty = :new_value
                            WHERE id = :body_id
                        ");

                        // current_status = 1

                        $updateStmt->execute([
                            ':new_value' => $newQty, // Convert back to per-unit quantity
                            ':body_id' => $item['body_id']
                        ]);
                    }
                }
            }

            if (!empty($quantityAddition)) {
                foreach ($quantityAddition as $addition) {
                    $originalFields = [
                        ':type' => $addition['orig_type'],
                        ':model' => $addition['orig_model'],
                        ':ord_code' => $addition['orig_ord_code'],
                        ':description' => $addition['orig_description'],
                        ':brand' => $addition['orig_brand'],
                        ':lugs' => $addition['orig_lugs'],
                        ':lugs_type' => $addition['orig_lugs_type']
                    ];

                    // Find all items in the group assigned to current user
                    $stmt = $pdo->prepare("
                        SELECT 
                            b.id as body_id, 
                            b.bom_header_id, 
                            (b.qty * h.bom_qty) as orig_qty,
                            b.w_multiplier,
                            b.ordering_unit,
                            h.bom_qty,
                            h.bom_file_name, 
                            h.so_number
                        FROM item_bom_body b
                        JOIN item_bom_header h ON b.bom_header_id = h.id
                        WHERE b.type = :type 
                        AND b.model = :model 
                        AND b.ord_code = :ord_code 
                        AND b.description = :description 
                        AND b.brand = :brand
                        AND h.item_number = :item_no
                        AND b.lugs = :lugs
                        AND b.lugs_type = :lugs_type
                        AND h.prepared_by = :userId
                    ");

                    $stmt->execute(array_merge($originalFields, [
                        ':item_no' => $addition['item_no'],
                        ':userId' => $userId
                    ]));

                    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    if (!empty($items)) {
                        foreach ($items as $item) {
                            $newQty = $addition['qty'];
                            $updateStmt = $pdo->prepare("
                                UPDATE item_bom_body 
                                SET qty = :new_value
                                WHERE id = :body_id
                            ");
                            $updateStmt->execute([
                                ':new_value' => $newQty / $item['bom_qty'], // Convert back to per-unit quantity
                                ':body_id' => $addition['item_id']
                            ]);

                            // current_status = 1
                        }
                    } else {
                        $soNumber = $_POST['so_number'];
                        $item_no = $addition['item_no'];

                        // Check if header already exists
                        $stmt = $pdo->prepare("
                            SELECT h.id, h.bom_qty, b.category_id
                            FROM item_bom_header h
                            JOIN item_bom_body b ON h.id = b.bom_header_id
                            WHERE so_number = :so_number AND item_number = :item_no
                        ");
                        $stmt->execute([
                            ':so_number' => $soNumber,
                            ':item_no' => $item_no
                        ]);

                        $result = $stmt->fetch(PDO::FETCH_ASSOC);

                        if ($result) {
                            $headerId = $result['id'];
                            $boc_qty = $result['bom_qty'];
                            $bocSection = $result['category_id'];
                        }

                        // validation for header id
                        if (!$headerId) {
                            echo("Header ID not found for item number: " . $item_no);
                            continue;
                        }

                        $stmt = $pdo->prepare("
                            SELECT batch
                            FROM item_bom_body 
                            WHERE bom_header_id = :header_id
                        ");
                        $stmt->execute([
                            ':header_id' => $headerId
                        ]);

                        $batch = $stmt->fetch(PDO::FETCH_COLUMN);
                        // $newBatch = $batch + 1;

                        // Insert into body table
                        $stmt = $pdo->prepare("
                            INSERT INTO item_bom_body 
                            (bom_header_id, qty, ordering_unit, type, model, ord_code, description, 
                            brand, category_id, ampacity_id, lugs, lugs_type, w_multiplier, pole_multiplier, ground_multiplier, bom_symbol, remarks, batch) 
                            VALUES 
                            (:header_id, :item_qty, :ordering_unit, :type, :model, :ord_code, :description, 
                            :brand, :bocSection, :amp_id, :lugs, :lugs_type, :w_multiplier, :pole, :ground, :bom_symbol, :remarks, :new_batch)
                        ");

                        // current_status = 1

                        $stmt->execute([
                            ':header_id' => $headerId,
                            ':item_qty' => $addition['item_qty'] / $boc_qty, // Convert to per-unit quantity
                            ':type' => $addition['orig_type'],
                            ':ordering_unit' => $addition['orig_ordering_unit'],
                            ':model' => $addition['orig_model'],
                            ':ord_code' => $addition['orig_ord_code'],
                            ':description' => $addition['orig_description'],
                            ':brand' => $addition['orig_brand'],
                            ':bocSection' => $bocSection,
                            ':amp_id' => $addition['orig_amp_id'],
                            ':lugs' => $addition['orig_lugs'],
                            ':lugs_type' => $addition['orig_lugs_type'],
                            ':w_multiplier' => $addition['orig_wire_size_multi'],
                            ':pole' => $addition['orig_pole_multi'],
                            ':ground' => $addition['orig_ground_multi'],
                            ':bom_symbol' => $addition['orig_symbol'],
                            ':remarks' => '', // or set based on other input
                            ':new_batch' => $batch
                        ]);
                    }
                }
            }

            // STEP 2: NOW PROCEED WITH REGULAR UPDATES

            if (!empty($editedItems)) {
                foreach ($editedItems as $editedItem) {
                    $stmt = $pdo->prepare("
                        SELECT ib.id, ib.qty, ib.comp_partial_qty, h.id as header_id, h.item_number
                        FROM item_bom_body ib
                        JOIN item_bom_header h ON ib.bom_header_id = h.id
                        WHERE h.so_number = :so_number
                        AND ib.type = :orig_type 
                        AND ib.model = :orig_model 
                        AND ib.ord_code = :orig_ord_code 
                        AND ib.description = :orig_description 
                        AND ib.brand = :orig_brand
                        AND ib.ampacity_id = :orig_amp_id
                        AND ib.bom_symbol = :orig_bom_symbol
                        AND ib.lugs = :orig_lugs
                        AND ib.lugs_type = :orig_lugs_type
                        AND h.prepared_by = :userId 
                    ");

                    $stmt->execute([
                        ':so_number' => $editedItem['so_number'],
                        ':orig_type' => $editedItem['orig_type'],
                        ':orig_model' => $editedItem['orig_model'],
                        ':orig_ord_code' => $editedItem['orig_ord_code'],
                        ':orig_description' => $editedItem['orig_description'],
                        ':orig_brand' => $editedItem['orig_brand'],
                        ':orig_amp_id' => $editedItem['orig_amp_id'],
                        ':orig_bom_symbol' => $editedItem['orig_symbol'],
                        ':orig_lugs' => $editedItem['orig_lugs'],
                        ':orig_lugs_type' => $editedItem['orig_lugs_type'],
                        ':userId' => $userId
                    ]);

                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    $groupItems = array_column($results, 'id');

                    if (!empty($groupItems)) {
                        $updateStmt = $pdo->prepare("
                            UPDATE item_bom_body
                            SET bom_symbol = :symbol,
                                ord_code = :ord_code,
                                lugs = :lugs,
                                description = :description
                                
                            WHERE id IN (" . implode(',', $groupItems) . ")
                        ");

                        // current_status = 1

                        $updateStmt->execute([
                            ':symbol' => $editedItem['symbol'],
                            ':ord_code' => $editedItem['ord_code'],
                            ':lugs' => $editedItem['lugs'],
                            // ':lugs_type' => $editedItem['lugs_type'],
                            ':description' => $editedItem['description']
                        ]);
                    }
                }
            }

            // STEP 4: Update prepared_by using header IDs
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

            // Handle newly added row
            if(!empty($addedItems)){
                foreach ($addedItems as $addedItem) {
                    $soNumber = $_POST['so_number'];
                    $item_no = $addedItem['item_no'];

                    if ($addedItem['symbol'] !== "CL" && $addedItem['symbol'] !== "ML") {
                        // Check if header already exists
                        $stmt = $pdo->prepare("
                            SELECT h.id, h.bom_qty, h.prod_line, b.category_id
                            FROM item_bom_header h
                            JOIN item_bom_body b ON h.id = b.bom_header_id
                            WHERE so_number = :so_number AND item_number = :item_no
                        ");
                        $stmt->execute([
                            ':so_number' => $soNumber,
                            ':item_no' => $item_no
                        ]);

                        // $headerId = $stmt->fetch(PDO::FETCH_COLUMN);

                        $result = $stmt->fetch(PDO::FETCH_ASSOC);

                        if ($result) {
                            $headerId = $result['id'];
                            $bom_qty = $result['bom_qty'];
                            $bocSection = $result['category_id'];
                            $prodLine = $result['prod_line'];
                        }

                        // validation for header id
                        if (!$headerId) {
                            echo("Header ID not found for item number: " . $item_no);
                            continue;
                        }

                        // =============================================================

                        $stmt = $pdo->prepare("
                            SELECT batch
                            FROM item_bom_body 
                            WHERE bom_header_id = :header_id
                        ");
                        $stmt->execute([
                            ':header_id' => $headerId
                        ]);

                        $batch = $stmt->fetch(PDO::FETCH_COLUMN);
                        // $newBatch = $batch + 1;

                        // =============================================================

                        $calculated_qty = $addedItem['item_qty'] / $bom_qty;

                        // =============================================================

                        // Insert into body table
                        $stmt = $pdo->prepare("
                            INSERT INTO item_bom_body 
                            (bom_header_id, qty, ordering_unit, type, model, ord_code, description, 
                            brand, category_id, bom_symbol, ampacity_id, lugs, lugs_type, remarks, batch) 
                            VALUES 
                            (:header_id, :item_qty, :ordering_unit, :type, :model, :ord_code, :description, 
                            :brand, :section, :symbol, :ampacity_id, :lugs, :lugs_type, :remarks, :new_batch)
                        ");

                        // current_status = 1

                        $stmt->execute([
                            ':header_id' => $headerId,
                            ':item_qty' => $calculated_qty, // Convert to per-unit quantity
                            ':section' => $bocSection,
                            ':ordering_unit' => $addedItem['ordering_unit'],
                            ':type' => $addedItem['type'],
                            ':model' => $addedItem['model'],
                            ':ord_code' => $addedItem['ord_code'],
                            ':description' => $addedItem['description'],
                            ':brand' => $addedItem['brand'],
                            ':symbol' => "N/A",
                            ':ampacity_id' => 32,
                            ':lugs' => "",
                            ':lugs_type' => "",
                            ':remarks' => '', // or set based on other input
                            ':new_batch' => $batch
                        ]);
                    } else {
                        // Check if header already exists
                        $stmt = $pdo->prepare("
                            SELECT h.id, h.bom_qty, h.prod_line, b.category_id
                            FROM item_bom_header h
                            JOIN item_bom_body b ON h.id = b.bom_header_id
                            WHERE so_number = :so_number AND item_number = :item_no
                        ");
                        $stmt->execute([
                            ':so_number' => $soNumber,
                            ':item_no' => $item_no
                        ]);

                        // $headerId = $stmt->fetch(PDO::FETCH_COLUMN);

                        $result = $stmt->fetch(PDO::FETCH_ASSOC);

                        if ($result) {
                            $headerId = $result['id'];
                            $bom_qty = $result['bom_qty'];
                            $bocSection = $result['category_id'];
                            $prodLine = $result['prod_line'];
                        }

                        // validation for header id
                        if (!$headerId) {
                            echo("Header ID not found for item number: " . $item_no);
                            continue;
                        }

                        // =============================================================

                        $stmt = $pdo->prepare("
                            SELECT batch
                            FROM item_bom_body 
                            WHERE bom_header_id = :header_id
                        ");
                        $stmt->execute([
                            ':header_id' => $headerId
                        ]);

                        $batch = $stmt->fetch(PDO::FETCH_COLUMN);
                        // $newBatch = $batch + 1;

                        // =============================================================
                        
                        $stmt = $pdo->prepare("
                            SELECT id, wire_size_multiplier
                            FROM bom_ampacity 
                            WHERE ampacity = :ampacity AND wire_size = :wire_size
                        ");
                        $stmt->execute([
                            ':ampacity' => $addedItem['ampacity'],
                            ':wire_size' => $addedItem['wire_size']
                        ]);

                        $amp_details = $stmt->fetch(PDO::FETCH_ASSOC);

                        // =============================================================
                        
                        // $stmt = $pdo->prepare("
                        //     SELECT b.description,
                        //     CASE 
                        //         WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('3', '4') 
                        //         THEN m.4p_3p_multiplier
                        //         WHEN TRIM(TRAILING 'P' FROM SUBSTRING_INDEX(SUBSTRING_INDEX(b.description, ', ', 2), ', ', -1)) IN ('1', '2') 
                        //         THEN m.2p_1p_multiplier
                        //         ELSE NULL
                        //     END AS pole_multiplier,
                        //     m.ground_multiplier AS grounds_multiplier
                        //     FROM item_bom_body b
                        //     JOIN item_bom_header h ON b.bom_header_id = h.id
                        //     JOIN bom_lugs_multiplier m ON h.prod_line = m.product_line
                        //     WHERE h.so_number = :so_number
                        //     AND h.item_number = :item_no
                        //     AND b.description = :description
                        // ");
                        // $stmt->execute([
                        //     ':so_number' => $soNumber,
                        //     ':item_no' => $addedItem['item_no'],
                        //     ':description' => $addedItem['description']
                        // ]);

                        // $lugs_multiplier = $stmt->fetch(PDO::FETCH_ASSOC);

                        // if ($lugs_multiplier) {
                        //     $pole_multiplier = $lugs_multiplier['pole_multiplier'];
                        //     $grounds_multiplier = $lugs_multiplier['grounds_multiplier'];
                        // }

                        // // validation for multipliers
                        // if (!$pole_multiplier || !$grounds_multiplier) {
                        //     echo("multipliers not found for item number: " . $addedItem['item_no']);
                        //     continue;
                        // }

                        $description = $addedItem['description'];
                        $pole_multiplier = null;
                        $ground_multiplier = null;
                        
                        // Extract pole value from description (assumes format like "4P" or "3P")
                        if (preg_match('/(\d)P/i', $description, $matches)) {
                            $pole_value = $matches[1]; // Gets the number before 'P'
                            
                            // Get multipliers from bom_lugs_multiplier based on product line
                            $stmt = $pdo->prepare("
                                SELECT 
                                    CASE 
                                        WHEN :pole_value IN ('3', '4') THEN m.4p_3p_multiplier
                                        WHEN :pole_value IN ('1', '2') THEN m.2p_1p_multiplier
                                        ELSE NULL
                                    END AS pole_multiplier,
                                    m.ground_multiplier AS grounds_multiplier
                                FROM bom_lugs_multiplier m
                                WHERE m.product_line = :prod_line
                                LIMIT 1
                            ");
                            $stmt->execute([
                                ':pole_value' => $pole_value,
                                ':prod_line' => $prodLine
                            ]);
                            
                            $lugs_multiplier = $stmt->fetch(PDO::FETCH_ASSOC);
                            
                            if ($lugs_multiplier !== false) {
                                $pole_multiplier = $lugs_multiplier['pole_multiplier'];
                                $ground_multiplier = $lugs_multiplier['grounds_multiplier'];
                            } else {
                                error_log("Multipliers not found for product line: " . $prodLine);
                            }
                        } else {
                            error_log("Could not extract pole value from description: " . $description);
                        }

                        // =============================================================

                        $calculated_qty = $addedItem['item_qty'] / $pole_multiplier;
                        $calculated_qty = $calculated_qty / $amp_details['wire_size_multiplier'];

                        // =============================================================

                        // Insert into body table
                        $stmt = $pdo->prepare("
                            INSERT INTO item_bom_body 
                            (bom_header_id, qty, ordering_unit, type, model, ord_code, description, 
                            brand, category_id, bom_symbol, ampacity_id, lugs, lugs_type, w_multiplier, pole_multiplier, ground_multiplier, remarks, batch) 
                            VALUES 
                            (:header_id, :item_qty, :ordering_unit, :type, :model, :ord_code, :description, 
                            :brand, :section, :symbol, :ampacity_id, :lugs, :lugs_type, :w_multiplier, :pole_multiplier, :ground_multiplier, :remarks, :new_batch)
                        ");

                        // current_status = 1

                        $stmt->execute([
                            ':header_id' => $headerId,
                            ':item_qty' => $calculated_qty / $bom_qty, // Convert to per-unit quantity
                            ':section' => $bocSection,
                            ':ordering_unit' => $addedItem['ordering_unit'],
                            ':type' => $addedItem['type'],
                            ':model' => $addedItem['model'],
                            ':ord_code' => $addedItem['ord_code'],
                            ':description' => $addedItem['description'],
                            ':brand' => $addedItem['brand'],
                            ':symbol' => $addedItem['symbol'],
                            ':ampacity_id' => $amp_details['id'],
                            ':lugs' => $addedItem['lugs'],
                            ':lugs_type' => "CL",
                            ':w_multiplier' => $amp_details['wire_size_multiplier'],
                            ':pole_multiplier' => $pole_multiplier,
                            ':ground_multiplier' => $ground_multiplier,
                            ':remarks' => '', // or set based on other input
                            ':new_batch' => $batch
                        ]);
                    }
                }
            }

            // Handle partial items
            // if (!empty($partialItems)) {
            //     // Get the latest batch ONCE before processing any items
            //     $soNumber = $_POST['so_number'];
                
            //     $batchStmt = $pdo->prepare("
            //         SELECT 
            //             COALESCE(MAX(ibb.batch), 0) as latest_batch
            //         FROM boc_batch_history bbh
            //         JOIN item_boc_body ibb ON bbh.boc_body_id = ibb.id
            //         JOIN item_boc_header ibh ON bbh.boc_header_id = ibh.id
            //         WHERE ibh.so_number = :so_number
            //     ");

            //     $batchStmt->execute([':so_number' => $soNumber]);
            //     $latestBatchResult = $batchStmt->fetch(PDO::FETCH_ASSOC);
            //     $newBatch = $latestBatchResult['latest_batch'] + 1;

            //     foreach ($partialItems as $partialItem) {
            //         $stmt = $pdo->prepare("
            //             SELECT ib.id, ib.boc_item_qty, ib.comp_partial_qty, h.id as header_id, h.boc_item_no, h.boc_qty
            //             FROM item_boc_body ib
            //             JOIN item_boc_header h ON ib.header_id = h.id
            //             WHERE h.so_number = :so_number
            //             AND h.boc_item_no = :itemNo
            //             AND h.boc_qty = :qty
            //             AND ib.boc_type = :orig_type 
            //             AND ib.boc_model = :orig_model 
            //             AND ib.boc_ord_code = :orig_ord_code
            //             AND ib.boc_description = :orig_description 
            //             AND ib.boc_brand = :orig_brand
            //             AND h.prepared_by = :userId
            //             ORDER BY ib.id ASC
            //         ");

            //         $stmt->execute([
            //             ':so_number' => $soNumber,
            //             ':itemNo' => $partialItem['item_no'],
            //             ':qty' => $partialItem['qty'],
            //             ':orig_type' => $partialItem['orig_type'],
            //             ':orig_model' => $partialItem['orig_model'],
            //             ':orig_ord_code' => $partialItem['orig_ord_code'],
            //             ':orig_description' => $partialItem['orig_description'],
            //             ':orig_brand' => $partialItem['orig_brand'],
            //             ':userId' => $userId
            //         ]);

            //         $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            //         // Skip if no items found
            //         if (empty($results)) {
            //             continue;
            //         }

            //         // Distribute the new_value sequentially, filling first row completely before moving to next
            //         $remainingQty = $partialItem['new_value'];
            //         $processedItems = [];
                    
            //         foreach ($results as $item) {
            //             // Calculate the actual quantity for this item (boc_qty × boc_item_qty)
            //             $itemActualQty = $item['boc_item_qty'] * $partialItem['qty'];
                        
            //             // Check comp_partial_qty - if not 0, sum it with new value; if 0, use new value directly
            //             $currentPartialQty = $item['comp_partial_qty'];
                        
            //             if ($remainingQty <= 0) {
            //                 // No more quantity to distribute, keep existing value
            //                 $distributedQty = $currentPartialQty;
            //             } else {
            //                 // Calculate how much this row can still accept
            //                 $availableSpace = $itemActualQty - $currentPartialQty;
                            
            //                 // Determine how much to add to this row
            //                 $qtyToAdd = min($remainingQty, $availableSpace);
                            
            //                 // If comp_partial_qty is not 0, sum it with the new value
            //                 // If comp_partial_qty is 0, just use the new value being added
            //                 if ($currentPartialQty != 0) {
            //                     $distributedQty = $currentPartialQty + $qtyToAdd;
            //                 } else {
            //                     $distributedQty = $qtyToAdd;
            //                 }
                            
            //                 $remainingQty -= $qtyToAdd;
            //             }
                        
            //             $processedItems[] = [
            //                 'id' => $item['id'],
            //                 'distributed_qty' => $distributedQty,
            //                 'boc_item_qty' => $item['boc_item_qty'],
            //                 'actual_qty' => $itemActualQty
            //             ];
            //         }

            //         // Update each item with its distributed quantity
            //         foreach ($processedItems as $processedItem) {
            //             $updateStmt = $pdo->prepare("
            //                 UPDATE item_boc_body
            //                 SET comp_partial_qty = ?,
            //                     batch = ?,
            //                     current_status = 1
            //                 WHERE id = ?
            //             ");

            //             $updateStmt->execute([
            //                 $processedItem['distributed_qty'],
            //                 $newBatch,
            //                 $processedItem['id']
            //             ]);
            //         }

            //         // Get the updated data for batch history
            //         $groupItems = array_column($processedItems, 'id');
            //         $placeholders = implode(',', array_fill(0, count($groupItems), '?'));
                    
            //         $stmt = $pdo->prepare("
            //             SELECT 
            //                 b.id AS boc_body_id,
            //                 b.bom_header_id AS boc_header_id,
            //                 b.batch,
            //                 h.prepared_by,
            //                 b.comp_partial_qty AS boc_qty,
            //                 b.general_remarks_draft_title
            //             FROM item_boc_body b
            //             JOIN item_boc_header h ON b.bom_header_id = h.id
            //             WHERE b.id IN ($placeholders)
            //         ");
                    
            //         $stmt->execute($groupItems);
            //         $currentBatchData = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
            //         // Insert the current data into batch history
            //         foreach ($currentBatchData as $data) {
            //             $insertStmt = $pdo->prepare("
            //                 INSERT INTO boc_batch_history (
            //                     boc_body_id,
            //                     boc_header_id,
            //                     batch,
            //                     boc_remarks,
            //                     prepared_by,
            //                     date_prepared,
            //                     boc_qty,
            //                     general_remarks
            //                 ) VALUES (
            //                     :boc_body_id,
            //                     :boc_header_id,
            //                     :batch,
            //                     :boc_remarks,
            //                     :prepared_by,
            //                     NOW(),
            //                     :boc_qty,
            //                     :general_remarks
            //                 )
            //             ");

            //             $insertStmt->execute([
            //                 ':boc_body_id' => $data['boc_body_id'],
            //                 ':boc_header_id' => $data['boc_header_id'], 
            //                 ':batch' => $data['batch'],
            //                 ':boc_remarks' => $partialItem['remarks'],
            //                 ':prepared_by' => $data['prepared_by'],
            //                 ':boc_qty' => $data['boc_qty'],
            //                 ':general_remarks' => $data['general_remarks_draft_title']
            //             ]);
            //         }
            //     }
            // }

            // Commit transaction
            $pdo->commit();

            echo json_encode(['status' => 'success', 'message' => 'Items and quantities updated successfully']);
        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }

?>