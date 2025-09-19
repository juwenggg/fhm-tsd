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
        // Increase execution time and memory limit
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');

        // Start transaction
        $con->begin_transaction();

        // Process enclosure data from finalData
        $encl_data = "";
        $encl_id_by_item = null; // Initialize this variable

        if ($finalData) {
            foreach ($finalData as $dataIndex => $data) {
                if (isset($data['data']) && is_array($data['data'])) {
                    $itemsToRemove = []; // Track rows to remove

                    foreach ($data['data'] as $rowIndex => $row) {
                        // Get the description from the data row
                        $description = $row[1];
                        $qty = $row[2];

                        // Check if this description exists in the reference data as ENCL type with NEMA% brand
                        $stmt_check_encl = $con->prepare("
                            SELECT DISTINCT ibb.id AS boc_id, ibb.boc_description 
                            FROM item_boc_body ibb
                            JOIN item_boc_header ibh ON ibb.header_id = ibh.id
                            WHERE ibh.so_number = ? 
                            AND ibh.boc_item_no = ?
                            AND ibb.boc_type = 'ENCL'
                            AND ibb.boc_brand LIKE 'NEMA%'
                            AND ibb.boc_description = ?
                        ");
                        $stmt_check_encl->bind_param("sss", $so, $itm, $description);
                        $stmt_check_encl->execute();
                        $result_encl = $stmt_check_encl->get_result();

                        if ($result_encl->num_rows > 0) {
                            // Store the result row
                            $row_data = $result_encl->fetch_assoc();

                            $encl_id_by_item = $row_data['boc_id'];

                            // Set encl_data and enclosure_qty from the matched row
                            $encl_data = $description;
                            $enclosure_qty = $qty;

                            // Mark this row for removal
                            $itemsToRemove[] = $rowIndex;
                        }
                    }

                    // Remove enclosure rows from finalData
                    if (!empty($itemsToRemove)) {
                        rsort($itemsToRemove); // Sort in descending order to avoid index issues
                        foreach ($itemsToRemove as $rowIndex) {
                            array_splice($finalData[$dataIndex]['data'], $rowIndex, 1);
                        }

                        // If this data group is now empty, mark it for removal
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
        $query = "
        SELECT DISTINCT
            s.so_number,
            i.item_number,
            ibb.boc_section as category,
            ibb.boc_description AS description,
            SUM(ibb.boc_item_qty) AS ref_qty,
            i.qty AS panelQty,
            ibh.boc_unit_of_pcs AS ium,
            ibb.id,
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
                'description' => $row['description']
            ];
        }

        // Check cumulative quantities and validate against requirements
        $exceeded_items = [];
        foreach ($finalData as $data) {
            $category_input = empty($data['category']) ? 'Null' : $data['category'];
            
            foreach ($data['data'] as $row) {
                $description = $row[1];
                $new_qty = $row[2] * $set_qty;
                
                // Create key using both category and description
                $key = $category_input . '|' . $description;

                // Check if we have a matching requirement with this exact key
                if (!isset($total_requirements[$key])) {
                    continue; // Skip if no match found for this category + description combination
                }

                // Get existing quantity for this description and category
                $stmt_existing = $con->prepare("
                    SELECT COALESCE(SUM(ipb.qty), 0) as total_qty 
                    FROM item_part_body ipb
                    JOIN item_part_header iph ON ipb.iph_id = iph.id
                    WHERE ipb.item_id = ? 
                    AND ipb.description = ?
                    AND ipb.category_id = (SELECT id FROM item_category WHERE category = ? LIMIT 1)
                    AND iph.id != ?  -- Exclude current header
                ");
                $stmt_existing->bind_param("issi", $itm_id, $description, $category_input, $hed_id);
                $stmt_existing->execute();
                $existing_qty = $stmt_existing->get_result()->fetch_assoc()['total_qty'];

                $total_qty = $existing_qty + $new_qty;

                // Check if total quantity exceeds requirement
                if ($total_qty > $total_requirements[$key]['ref_qty']) {
                    $exceeded_items[] = [
                        'description' => $description,
                        'category' => $category_input,
                        'required' => $total_requirements[$key]['ref_qty'],
                        'current' => $total_qty,
                        'excess' => $total_qty - $total_requirements[$key]['ref_qty']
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

        // Delete from item_part_header
        $stmt_delete_header = $con->prepare("DELETE FROM item_part_header WHERE id = ?");
        $stmt_delete_header->bind_param("i", $hed_id);
        if (!$stmt_delete_header->execute()) {
            throw new Exception("Error deleting from item_part_header: " . $con->error);
        }

        // Delete from item_part_body
        $stmt_delete_body = $con->prepare("DELETE FROM item_part_body WHERE iph_id = ?");
        $stmt_delete_body->bind_param("i", $hed_id);
        if (!$stmt_delete_body->execute()) {
            throw new Exception("Error deleting from item_part_body: " . $con->error);
        }

        // Sum qty_completed for this item_id from item_part_header
        $stmt_sum_qty = $con->prepare("SELECT SUM(CASE WHEN isEnclOnly != 0 THEN qty_completed ELSE 0 END) AS total_completed FROM item_part_header WHERE item_id = ?");
        $stmt_sum_qty->bind_param("i", $itm_id);
        $stmt_sum_qty->execute();
        $result_sum_qty = $stmt_sum_qty->get_result();
        $total_completed = $result_sum_qty->fetch_assoc()['total_completed'] ?? 0;

        $remaining_qty = $rem_qty - $total_completed;

        // Check cumulative quantities
        $cumulative_quantities = [];
        foreach ($total_requirements as $key => $req_data) {
            list($category, $description) = explode('|', $key);
            
            // Get existing quantity for this category + description
            $cat_id_param = ($category === 'Null') ? '0' : "(SELECT id FROM item_category WHERE category = '$category' LIMIT 1)";
            
            $stmt_existing = $con->prepare("
                SELECT COALESCE(SUM(ipb.qty), 0) as total_qty 
                FROM item_part_body ipb
                JOIN item_part_header iph ON ipb.iph_id = iph.id
                WHERE ipb.item_id = ? 
                AND ipb.description = ?
                AND ipb.category_id = $cat_id_param
            ");
            $stmt_existing->bind_param("is", $itm_id, $description);
            $stmt_existing->execute();
            $existing_qty = $stmt_existing->get_result()->fetch_assoc()['total_qty'];

            // Add new quantities if any
            $new_qty = 0;
            if ($finalData) {
                foreach ($finalData as $data) {
                    $data_category = empty($data['category']) ? 'Null' : $data['category'];
                    
                    // Only add quantities if category matches
                    if ($data_category == $category) {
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
            // Use the enclosure_qty value when no item_part_body input is provided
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
                    FROM item_part_header 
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

        // Insert new record into item_part_header
        $stmt_insert_header = $con->prepare("
            INSERT INTO item_part_header 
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
            throw new Exception("Error inserting into item_part_header: " . $con->error);
        }

        // Helper function for batch inserting data
        function insertData($data, $itm_id, $header_id, $category_id = '0')
        {
            global $con, $set_qty, $total_requirements;
            $stmt_insert_body = $con->prepare(
                "INSERT INTO item_part_body(item_id, category_id, description, qty, uom, remarks, row_number, iph_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            
            $category = empty($data['category']) ? 'Null' : $data['category'];
            
            foreach ($data['data'] as $row) {
                $description = $row[1];
                $uom = $row[3];
                $remarks = $row[4];
                $row_number = 0;

                // Create key using category and description
                $key = $category . '|' . $description;

                // Check if the description+category matches reference requirements
                $match_found = isset($total_requirements[$key]);
                $ref_qty = $match_found ? $total_requirements[$key]['ref_qty'] : 0;

                // Modify quantity insertion logic
                if ($match_found) {
                    // For matching entries, multiply by $set_qty
                    $qty = $row[2] * $set_qty;
                } else {
                    // For non-matching entries, use the original quantity without multiplication
                    $qty = $row[2];
                }

                $stmt_insert_body->bind_param("iissssii", $itm_id, $category_id, $description, $qty, $uom, $remarks, $row_number, $header_id);
                if (!$stmt_insert_body->execute()) {
                    throw new Exception("Error inserting into item_part_body: " . $con->error);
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

        // Process finalData and insert new records
        if ($finalData) {
            foreach ($finalData as $data) {
                $type = $data['type'];
                $category_name = $data['category'];
                $category_id = 0;

                if ($type === "CATEGORY") {
                    // Check or insert category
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

                // Insert rows
                insertData($data, $itm_id, $hed_id, $category_id);
            }
        }

        // Update mfg_qty_made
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

        // Determine isEnclOnly value
        $isEnclOnly = 0; // default value

        // Check if we have an enclosure but no other elements (empty finalData or finalData with no items)
        if (!empty($encl_data) && (empty($finalData) || count($finalData) == 0)) {
            $isEnclOnly = 0; // enclosure only
        }
        // Check if we have both enclosure and elements
        else if (!empty($encl_data) && !empty($finalData)) {
            $isEnclOnly = 2; // enclosure and elements
        }
        // Check if we have elements only
        else if (empty($encl_data) && !empty($finalData)) {
            $isEnclOnly = 1; // elements only
        }

        // Update isEnclOnly field in item table
        $stmt_update_isEnclOnly = $con->prepare("UPDATE item_part_header SET isEnclOnly = ? WHERE item_id = ? AND id = ?");
        $stmt_update_isEnclOnly->bind_param("iii", $isEnclOnly, $itm_id, $hed_id);
        $stmt_update_isEnclOnly->execute();

        // Commit transaction
        $con->commit();
        echo json_encode(["status" => "success"]);
    } catch (Exception $e) {
        // Rollback transaction in case of error
        $con->rollback();

        $error_message = $e->getMessage();

        // Check if the error is a JSON string containing exceeded items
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