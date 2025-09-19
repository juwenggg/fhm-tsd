<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

if (isset($_SESSION['username']) && $_SESSION['department'] == "mfg" || $_SESSION['department'] == "spro" || $_SESSION['department'] == "gpro") {
    $user_id = $_SESSION['id'];
    $datetime = date('Y-m-d H:i:s');

    // Retrieve all input data
    $finalData = json_decode($_POST['finalData'], true);
    $so = json_decode($_POST['sonum'], true);
    $itm = json_decode($_POST['itm'], true);
    $gen_data = json_decode($_POST['gen_move'], true);
    $control_number = json_decode($_POST['control_num'], true);
    $enclosure_qty = json_decode($_POST['partial_quantity'], true);
    $hed_id = json_decode($_POST['header_id'], true);
    $set_qty = json_decode($_POST['set_qty'], true);

    try {
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');

        $con->begin_transaction();

        // Process enclosure data from finalData
        $encl_data = "";
        $encl_id_by_item = null;

        if ($finalData) {
            foreach ($finalData as $dataIndex => $data) {
                if (isset($data['data']) && is_array($data['data'])) {
                    $itemsToRemove = [];
                    foreach ($data['data'] as $rowIndex => $row) {
                        // Get the description from the data row
                        $description = $row[1];
                        $qty = $row[2];

                        // Check if this description exists in item_bom_body as ENCL type
                        $stmt_check_encl = $con->prepare("
                            SELECT DISTINCT ibb.id AS bom_id, ibb.description 
                            FROM item_bom_body ibb
                            JOIN item_bom_header ibh ON ibb.bom_header_id = ibh.id
                            WHERE ibh.so_number = ? 
                            AND ibh.item_number = ?
                            AND ibb.type = 'ENCL'
                            AND ibb.description = ?
                        ");
                        $stmt_check_encl->bind_param("sss", $so, $itm, $description);
                        $stmt_check_encl->execute();
                        $result_encl = $stmt_check_encl->get_result();

                        if ($result_encl->num_rows > 0) {
                            $row_data = $result_encl->fetch_assoc();

                            $encl_id_by_item = $row_data['bom_id'];

                            $encl_data = $description;
                            $enclosure_qty = $qty;

                            $itemsToRemove[] = $rowIndex;
                        }
                    }

                    if (!empty($itemsToRemove)) {
                        rsort($itemsToRemove);
                        foreach ($itemsToRemove as $rowIndex) {
                            array_splice($finalData[$dataIndex]['data'], $rowIndex, 1);
                        }

                        if (empty($finalData[$dataIndex]['data'])) {
                            unset($finalData[$dataIndex]);
                        }
                    }
                }
            }

            // Re-index the array if needed
            $finalData = array_values($finalData);
        }

        // Find item_id and remaining quantity
        $stmt_find = $con->prepare("SELECT item_id, qty FROM item WHERE so_number = ? AND item_number = ?");
        $stmt_find->bind_param("ss", $so, $itm);
        $stmt_find->execute();
        $result_find = $stmt_find->get_result();
        $item = $result_find->fetch_assoc();

        if (!$item) {
            throw new Exception("Item not found.");
        }

        $itm_id = $item['item_id'];
        $rem_qty = $item['qty'];

        // Calculate total requirements for each description, including boc_section as category
        $total_requirements = [];
        $material_ids = []; // To store material IDs keyed by description and category
        $query = "
        SELECT DISTINCT
            s.so_number,
            i.item_number,
            ibb.boc_section as category,
            ibb.boc_description AS description,
            SUM(ibb.boc_item_qty) AS ref_qty,
            i.qty AS panelQty,
            ibh.boc_unit_of_pcs AS ium,
            ibh.id AS material_id,
            ibb.boc_type,
            ibb.boc_brand,
            ibh.boc_item_no as item_number
        FROM 
            so_number s
        LEFT JOIN item i ON s.so_number = i.so_number
        LEFT JOIN item_boc_header ibh ON i.item_number = ibh.boc_item_no
        LEFT JOIN item_boc_body ibb ON ibh.id = ibb.header_id
        WHERE ibh.so_number = ? 
        AND ibh.boc_item_no = ?
        AND (ibb.boc_type != 'ENCL')
        AND (ibb.boc_brand NOT LIKE 'NEMA%')
        GROUP BY s.so_number, i.item_number, ibb.boc_section, ibb.boc_description, ibb.boc_type, ibb.boc_brand
        ORDER BY CAST(i.item_number AS UNSIGNED) ASC
        ";
        $stmt_reference = $con->prepare($query);
        $stmt_reference->bind_param("ss", $so, $itm);
        $stmt_reference->execute();
        $result_reference = $stmt_reference->get_result();

        while ($row = $result_reference->fetch_assoc()) {
            // Use both category and description as the key
            $category = empty($row['category']) ? 'Null' : $row['category'];
            $key = $category . '|' . $row['description'];

            $total_requirements[$key] = [
                'ref_qty' => $row['ref_qty'] * $rem_qty,
                'category' => $category,
                'description' => $row['description'],
                'material_id' => $row['material_id'] // Store material_id
            ];
        }

        // Check cumulative quantities and validate against requirements
        $exceeded_items = [];
        
        // First get the existing quantities excluding current header
        $existing_quantities = [];
        
        $stmt_all_existing = $con->prepare("
            SELECT 
                ic.category,
                ipb.description,
                SUM(ipb.qty) as total_qty
            FROM 
                fpft_body ipb
            LEFT JOIN 
                item_category ic ON ipb.category_id = ic.id
            JOIN 
                fpft_header iph ON ipb.fpft_header_id = iph.id
            WHERE 
                ipb.item_id = ?
                AND iph.id != ?
            GROUP BY 
                ic.category, ipb.description
        ");
        $stmt_all_existing->bind_param("ii", $itm_id, $hed_id);
        $stmt_all_existing->execute();
        $result_all_existing = $stmt_all_existing->get_result();
        
        while ($row = $result_all_existing->fetch_assoc()) {
            $category = $row['category'] ?: 'Null';
            $key = $category . '|' . $row['description'];
            $existing_quantities[$key] = $row['total_qty'];
        }
        
        // Now check if new quantities plus existing quantities exceed requirements
        foreach ($finalData as $data) {
            $category_input = empty($data['category']) ? 'Null' : $data['category'];
            $data_type = $data['type'];

            foreach ($data['data'] as $row) {
                $description = $row[1];
                $new_qty = $row[2] * $set_qty;

                // Create key using both category and description
                $key = $category_input . '|' . $description;
                
                // For OUT type, also check Null category
                $null_key = ($data_type == "OUT") ? 'Null|' . $description : '';
                
                // Determine which key to use based on what's in requirements
                $req_key = isset($total_requirements[$key]) ? $key : 
                           (isset($total_requirements[$null_key]) ? $null_key : '');
                
                // Skip if no requirement found
                if (empty($req_key)) {
                    continue;
                }
                
                // Get existing quantity
                $existing_qty = isset($existing_quantities[$key]) ? $existing_quantities[$key] : 0;
                
                // For OUT type, also check Null category existing quantities
                if ($data_type == "OUT" && isset($existing_quantities[$null_key])) {
                    $existing_qty += $existing_quantities[$null_key];
                }
                
                $total_qty = $existing_qty + $new_qty;
                $req_qty = $total_requirements[$req_key]['ref_qty'];

                // Check if total quantity exceeds requirement
                if ($total_qty > $req_qty) {
                    $exceeded_items[] = [
                        'description' => $description,
                        'category' => $total_requirements[$req_key]['category'],
                        'required' => $req_qty,
                        'current' => $total_qty,
                        'excess' => $total_qty - $req_qty
                    ];
                }
            }
        }

        // If any items exceeded their quantity, throw exception with details
        if (!empty($exceeded_items)) {
            throw new Exception(json_encode([
                'type' => 'quantity_exceeded',
                'items' => $exceeded_items
            ]));
        }

        // Delete from fpft_header
        $stmt_delete_header = $con->prepare("DELETE FROM fpft_header WHERE id = ?");
        $stmt_delete_header->bind_param("i", $hed_id);
        if (!$stmt_delete_header->execute()) {
            throw new Exception("Error deleting from fpft_header: " . $con->error);
        }

        // Delete from fpft_body
        $stmt_delete_body = $con->prepare("DELETE FROM fpft_body WHERE fpft_header_id = ?");
        $stmt_delete_body->bind_param("i", $hed_id);
        if (!$stmt_delete_body->execute()) {
            throw new Exception("Error deleting from fpft_body: " . $con->error);
        }

        // Sum qty_completed for this item_id from fpft_header
        $stmt_sum_qty = $con->prepare("SELECT SUM(CASE WHEN isEnclOnly != 0 THEN qty_completed ELSE 0 END) AS total_completed FROM fpft_header WHERE item_id = ?");
        $stmt_sum_qty->bind_param("i", $itm_id);
        $stmt_sum_qty->execute();
        $result_sum_qty = $stmt_sum_qty->get_result();
        $total_completed = $result_sum_qty->fetch_assoc()['total_completed'] ?? 0;

        $remaining_qty = $rem_qty - $total_completed;

        // Calculate cumulative quantities
        $cumulative_quantities = [];
        foreach ($total_requirements as $key => $req_data) {
            list($category, $description) = explode('|', $key);

            // Get existing quantity from our pre-calculated array
            $existing_qty = isset($existing_quantities[$key]) ? $existing_quantities[$key] : 0;

            // Add new quantities if any
            $new_qty = 0;
            if ($finalData) {
                foreach ($finalData as $data) {
                    $data_category = empty($data['category']) ? 'Null' : $data['category'];
                    $data_type = $data['type'];

                    // Match conditions for both regular categories and OUT type (which maps to Null category)
                    $category_matches = ($data_category == $category) ||
                        ($category == 'Null' && ($data_category == 'Null' || $data_type == "OUT"));

                    // Only add quantities if category matches
                    if ($category_matches) {
                        foreach ($data['data'] as $row) {
                            if ($row[1] == $description) {
                                $new_qty += $row[2] * $set_qty;
                            }
                        }
                    }
                }
            }

            $cumulative_quantities[$key] = $existing_qty + $new_qty;
        }

        // Calculate maximum possible sets
        $total_possible_sets = PHP_INT_MAX;
        foreach ($total_requirements as $key => $req_data) {
            if ($req_data['ref_qty'] > 0) { // Avoid division by zero
                $sets_possible = floor($cumulative_quantities[$key] / $req_data['ref_qty'] * $rem_qty);
                $total_possible_sets = min($total_possible_sets, $sets_possible);
            }
        }

        // If no complete sets possible, set to 0
        if ($total_possible_sets == PHP_INT_MAX) {
            $total_possible_sets = 0;
        }

        // Calculate new sets
        $new_completed_sets = max(0, $total_possible_sets - $total_completed);
        $item_done = $new_completed_sets;

        // Update partial with new completed sets if finalData is provided, otherwise use enclosure_qty
        if ($finalData) {
            $partial = $item_done;
        } else {
            // Use the enclosure_qty value when no fpft_body input is provided
            $partial = $enclosure_qty * $set_qty;
        }

        if (!empty($encl_data)) {
            // Get item details
            $stmt_item = $con->prepare("SELECT item_id, qty FROM item WHERE so_number = ? AND item_number = ?");
            $stmt_item->bind_param("ss", $so, $itm);
            $stmt_item->execute();
            $item_result = $stmt_item->get_result();
            $item_data = $item_result->fetch_assoc();

            if (!$item_data) {
                throw new Exception("Item not found: $itm");
            }

            $item_id = $item_data['item_id'];
            $item_qty = $item_data['qty'];

            // Get existing enclosures count
            $stmt_encl_count = $con->prepare("
                    SELECT 
                        SUM(CASE WHEN qty_completed > 0 THEN qty_completed ELSE 1 END) as total_encl
                    FROM fpft_header 
                    WHERE item_id = ? 
                    AND enc_type IS NOT NULL 
                    AND enc_type != ''
                ");
            $stmt_encl_count->bind_param("i", $item_id);
            $stmt_encl_count->execute();
            $total_encl = $stmt_encl_count->get_result()->fetch_assoc()['total_encl'] ?: 0;

            // Check if adding new enclosure would exceed item quantity
            if (($enclosure_qty * $set_qty + $total_encl) > $item_qty || $enclosure_qty * $set_qty > $item_qty) {
                throw new Exception("Enclosure quantity exceeded for item $itm. Maximum allowed: $item_qty, Current Total: $total_encl");
            }
        }

        // Insert new record into fpft_header
        $stmt_insert_header = $con->prepare("
            INSERT INTO fpft_header 
            (id, item_id, enc_type, fpft_number, qty_completed, remarks, prepared_by, date_prepared, encl_id_by_item) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt_insert_header->bind_param(
            "iissisisi",
            $hed_id,
            $itm_id,
            $encl_data,
            $control_number,
            $partial,
            $gen_data,
            $user_id,
            $datetime,
            $encl_id_by_item
        );
        if (!$stmt_insert_header->execute()) {
            throw new Exception("Error inserting into fpft_header: " . $con->error);
        }

        function insertData($data, $itm_id, $header_id, $category_id = '0')
        {
            global $con, $set_qty, $total_requirements;
            $stmt_insert_body = $con->prepare(
                "INSERT INTO fpft_body(item_id, category_id, description, qty, uom, remarks, row_number, fpft_header_id, material_id) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $category = empty($data['category']) ? 'Null' : $data['category'];
            $data_type = $data['type'];

            foreach ($data['data'] as $row) {
                $description = $row[1];
                $uom = $row[3];
                $remarks = $row[4];
                $row_number = 0;

                // Create key using category and description
                $key = $category . '|' . $description;

                // Also create a key for Null category if this is OUT type
                $null_key = ($data_type == "OUT") ? 'Null|' . $description : '';

                // Check if the description+category matches reference requirements
                $match_found = isset($total_requirements[$key]) ||
                    ($data_type == "OUT" && isset($total_requirements[$null_key]));

                // Use correct key for reference quantity
                $ref_key = isset($total_requirements[$key]) ? $key : $null_key;
                $ref_qty = $match_found ? $total_requirements[$ref_key]['ref_qty'] : 0;
                $material_id = $match_found ? $total_requirements[$ref_key]['material_id'] : null;

                // Calculate quantity for item part body based on set quantity if match is found
                if ($match_found) {
                    $qty = $row[2] * $set_qty;
                } else {
                    $qty = $row[2];
                }

                $stmt_insert_body->bind_param("iissssiii", $itm_id, $category_id, $description, $qty, $uom, $remarks, $row_number, $header_id, $material_id);
                if (!$stmt_insert_body->execute()) {
                    throw new Exception("Error inserting into fpft_body: " . $con->error);
                }

                // Check and insert into item_material if needed
                $stmt_check_material = $con->prepare("SELECT id FROM item_material WHERE description = ?");
                $stmt_check_material->bind_param("s", $description);
                $stmt_check_material->execute();
                $result_check_material = $stmt_check_material->get_result();

                if ($result_check_material->num_rows == 0) {
                    $stmt_insert_material = $con->prepare("INSERT INTO item_material(description, category_id) VALUES (?, ?)");
                    $stmt_insert_material->bind_param("si", $description, $category_id);
                    if (!$stmt_insert_material->execute()) {
                        throw new Exception("Error inserting into item_material: " . $con->error);
                    }
                }
            }
        }

        if ($finalData) {
            foreach ($finalData as $data) {
                $type = $data['type'];
                $category_name = $data['category'];
                $category_id = 0;

                if ($type === "CATEGORY") {
                    $stmt_category = $con->prepare("SELECT id FROM item_category WHERE category = ?");
                    $stmt_category->bind_param("s", $category_name);
                    $stmt_category->execute();
                    $result_category = $stmt_category->get_result();

                    if ($result_category->num_rows == 0) {
                        $stmt_insert_category = $con->prepare("INSERT INTO item_category(category) VALUES (?)");
                        $stmt_insert_category->bind_param("s", $category_name);
                        if (!$stmt_insert_category->execute()) {
                            throw new Exception("Error inserting into item_category: " . $con->error);
                        }
                        $category_id = $stmt_insert_category->insert_id;
                    } else {
                        $category_id = $result_category->fetch_assoc()['id'];
                    }
                }

                insertData($data, $itm_id, $hed_id, $category_id);
            }
        }

        $stmt_update_mfg = $con->prepare(
            "UPDATE mfg_qty_made SET item_done = ?, item_remaining = ?, date_fabricated = ?, date_input = ? 
            WHERE ctrl_num = ?"
        );
        $stmt_update_mfg->bind_param("iisss", $item_done, $remaining_qty, $datetime, $datetime, $control_number);
        if (!$stmt_update_mfg->execute()) {
            throw new Exception("Error updating mfg_qty_made: " . $con->error);
        }

        // Update item FPFT status
        $stmt_update_item = $con->prepare("UPDATE item SET is_fpft_created = 'yes' WHERE so_number = ? AND item_number = ?");
        $stmt_update_item->bind_param("ss", $so, $itm);
        if (!$stmt_update_item->execute()) {
            throw new Exception("Error updating item FPFT status: " . $con->error);
        }

        $isEnclOnly = 0; // default value

        if (!empty($encl_data) && (empty($finalData) || count($finalData) == 0)) {
            $isEnclOnly = 0; // enclosure only
        }
        else if (!empty($encl_data) && !empty($finalData)) {
            $isEnclOnly = 2; // enclosure and elements
        }
        else if (empty($encl_data) && !empty($finalData)) {
            $isEnclOnly = 1; // elements only
        }

        // Update isEnclOnly field in item table
        $stmt_update_isEnclOnly = $con->prepare("UPDATE fpft_header SET isEnclOnly = ? WHERE item_id = ? AND id = ?");
        $stmt_update_isEnclOnly->bind_param("iii", $isEnclOnly, $itm_id, $hed_id);
        $stmt_update_isEnclOnly->execute();

        $con->commit();
        echo json_encode(["status" => "success"]);
    } catch (Exception $e) {
        $con->rollback();

        $error_message = $e->getMessage();
        $error_data = json_decode($error_message, true);
        if (json_last_error() === JSON_ERROR_NONE && isset($error_data['type']) && $error_data['type'] === 'quantity_exceeded') {
            echo json_encode([
                "status" => "error",
                "type" => "quantity_exceeded",
                "items" => $error_data['items']
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => $error_message
            ]);
        }
    }
}
?>