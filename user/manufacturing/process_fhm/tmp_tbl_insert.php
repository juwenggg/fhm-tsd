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
    $control_number = json_decode($_POST['control_num'], true);
    $enclosure_qty = json_decode($_POST['partial_quantity'], true);
    $gen_data = json_decode($_POST['gen_move'], true);
    $set_qty = json_decode($_POST['set_qty'], true);

    // New structure to track enclosure data by item number
    $encl_data_by_item = [];
    $partial_qty_by_item = [];
    $encl_id_by_item = null;

    try {
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');

        $con->begin_transaction();

        // Process enclosure data from finalData
        if ($finalData) {
            foreach ($finalData as $dataIndex => $data) {
                if (isset($data['data']) && is_array($data['data'])) {
                    $itemsToRemove = [];

                    foreach ($data['data'] as $rowIndex => $row) {
                        // Get the description and item_no from the data row
                        $description = $row[1];
                        $item_no = $row[6];
                        $qty = $row[2];

                        $stmt_check_encl = $con->prepare("
                            SELECT DISTINCT ibb.id AS bom_id, ibb.description 
                            FROM item_bom_body ibb
                            JOIN item_bom_header ibh ON ibb.bom_header_id = ibh.id
                            WHERE ibh.so_number = ? 
                            AND ibh.item_number = ?
                            AND ibb.type = 'ENCL'
                            AND ibb.description = ?
                        ");
                        $stmt_check_encl->bind_param("sss", $so, $item_no, $description);
                        $stmt_check_encl->execute();
                        $result_encl = $stmt_check_encl->get_result();

                        if ($result_encl->num_rows > 0) {
                            $row_data = $result_encl->fetch_assoc();

                            $encl_id_by_item = $row_data['bom_id'];

                            $encl_data_by_item[$item_no] = $description;
                            $partial_qty_by_item[$item_no] = $qty;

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
            $finalData = array_values($finalData);
        }

        // Check if control_number already exists 
        $stmt_check_control = $con->prepare("SELECT id FROM fpft_header WHERE fpft_number = ?");
        $stmt_check_control->bind_param("s", $control_number);
        $stmt_check_control->execute();
        $result_check_control = $stmt_check_control->get_result();
        // increment control number if it already exists
        if ($result_check_control->num_rows > 0) {
            $control_number = (int) $control_number + 1;
        }

        // Validate enclosure data for each item
        foreach ($itm as $item_number) {
            // Only validate if this item has an enclosure
            if (isset($encl_data_by_item[$item_number])) {
                $encl_data = $encl_data_by_item[$item_number];

                // Get item details
                $stmt_item = $con->prepare("SELECT item_id, qty FROM item WHERE so_number = ? AND item_number = ?");
                $stmt_item->bind_param("ss", $so, $item_number);
                $stmt_item->execute();
                $item_result = $stmt_item->get_result();
                $item_data = $item_result->fetch_assoc();

                if (!$item_data) {
                    throw new Exception("Item not found: $item_number");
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

                // MODIFIED: Validate enclosure type against item_bom_body
                $stmt_check_encl = $con->prepare("
                    SELECT DISTINCT ibb.description 
                    FROM item_bom_body ibb
                    JOIN item_bom_header ibh ON ibb.bom_header_id = ibh.id
                    WHERE ibh.so_number = ? 
                    AND ibh.item_number = ?
                    AND ibb.type = 'ENCL'
                ");
                $stmt_check_encl->bind_param("ss", $so, $item_number);
                $stmt_check_encl->execute();
                $result_encl = $stmt_check_encl->get_result();

                $valid_enclosure = false;
                while ($row = $result_encl->fetch_assoc()) {
                    if ($row['description'] == $encl_data) {
                        $valid_enclosure = true;
                        break;
                    }
                }

                if (!$valid_enclosure) {
                    throw new Exception("Invalid enclosure type for item $item_number: " . $encl_data);
                }

                // Check if adding new enclosure would exceed item quantity
                $current_encl_qty = isset($partial_qty_by_item[$item_number]) ? $partial_qty_by_item[$item_number] * $set_qty : $set_qty;
                if (($current_encl_qty + $total_encl) > $item_qty) {
                    throw new Exception("Enclosure quantity exceeded for item $item_number. Maximum allowed: $item_qty, Current Total: $total_encl Remaining: " . ($item_qty - $total_encl));
                }
            }
        }

        // Pre-check which items have body data if multiple items
        $items_with_body = array();
        if (!empty($itm) && is_array($itm) && count($itm) > 1 && $finalData) {
            foreach ($finalData as $data) {
                if (isset($data['data']) && is_array($data['data'])) {
                    foreach ($data['data'] as $row) {
                        if (isset($row[6])) {
                            $items_with_body[$row[6]] = true;
                        }
                    }
                }
            }
        }

        // Loop through each selected item number in the $itm array
        foreach ($itm as $item_number) {
            // Get current item's enclosure data if available
            $current_encl_data = isset($encl_data_by_item[$item_number]) ? $encl_data_by_item[$item_number] : null;
            $current_partial_qty = isset($partial_qty_by_item[$item_number]) ? $partial_qty_by_item[$item_number] : $enclosure_qty;

            // Check if we should process this item's body data
            // Modified: Always allow processing with just enclosures
            $should_process_body = (count($itm) === 1 || isset($items_with_body[$item_number])) && $finalData && !empty($finalData);

            // Find item_id and qty for each item_number
            $stmt_find = $con->prepare("SELECT item_id, qty FROM item WHERE so_number = ? AND item_number = ?");
            $stmt_find->bind_param("ss", $so, $item_number);
            $stmt_find->execute();
            $result_find = $stmt_find->get_result();
            $item_data = $result_find->fetch_assoc();
            $itm_id = $item_data['item_id'];
            $item_qty = $item_data['qty'];

            if (!$itm_id) {
                throw new Exception("Data not found for item number: $item_number.");
            }

            // Get all enclosure types for this item_id where enc_type is not null/empty
            $stmt_get_enclosures = $con->prepare("
                SELECT id, enc_type, qty_completed 
                FROM fpft_header 
                WHERE item_id = ? 
                AND enc_type IS NOT NULL 
                AND enc_type != ''
            ");
            $stmt_get_enclosures->bind_param("i", $itm_id);
            $stmt_get_enclosures->execute();
            $result_enclosures = $stmt_get_enclosures->get_result();

            $total_encl = 0;

            // Calculate total enclosures considering both completed and non-completed entries
            while ($row = $result_enclosures->fetch_assoc()) {
                // Count number of enclosures for this specific header
                $stmt_count_header_encl = $con->prepare("
                    SELECT COUNT(*) as header_encl_count 
                    FROM fpft_header 
                    WHERE item_id = ? 
                    AND id = ? 
                    AND enc_type IS NOT NULL 
                    AND enc_type != ''
                ");
                $stmt_count_header_encl->bind_param("ii", $itm_id, $row['id']);
                $stmt_count_header_encl->execute();
                $header_encl_count = $stmt_count_header_encl->get_result()->fetch_assoc()['header_encl_count'];

                // If qty_completed > 0, multiply by enclosure count
                if ($row['qty_completed'] > 0) {
                    $total_encl += ($row['qty_completed'] * $header_encl_count);
                } else {
                    // If qty_completed = 0, just add the enclosure count
                    $total_encl += $header_encl_count;
                }
            }

            // Check if adding new enclosure would exceed item_qty
            if (!empty($current_encl_data)) {
                if ($total_encl >= $item_qty) {
                    throw new Exception("You have exceeded the Enclosure quantity. Maximum allowed: " . $item_qty .
                        ". Current total enclosures: " . $total_encl);
                }
            }

            $new_completed_sets = 0;
            $reference_data = [];
            $partial = $current_partial_qty;

            // Only process body data if this item should be processed
            if ($should_process_body) {
                $query = "
                    SELECT DISTINCT
                        s.so_number,
                        i.item_number,
                        COALESCE(ibb.boc_section, 'Null') as category,
                        ibb.boc_description AS description,
                        SUM(ibb.boc_item_qty) AS ref_qty,
                        i.qty AS panelQty,
                        ibh.boc_unit_of_pcs AS ium,
                        ibb.id,
                        ibb.boc_type,
                        ibb.boc_brand,
                        ibh.boc_item_no as item_number,
                        ibh.id as material_id
                    FROM 
                        so_number s
                    LEFT JOIN item i ON s.so_number = i.so_number
                    LEFT JOIN item_boc_header ibh ON i.item_number = ibh.boc_item_no
                    LEFT JOIN item_boc_body ibb ON ibh.id = ibb.header_id
                    WHERE ibh.so_number = ? 
                    AND ibh.boc_item_no = ?
                    AND (ibb.boc_type != 'ENCL')
                    AND (ibb.boc_brand NOT LIKE 'NEMA%')
                    GROUP BY s.so_number, i.item_number, COALESCE(ibb.boc_section, 'Null'), ibb.boc_description, ibb.boc_type, ibb.boc_brand
                    ORDER BY CAST(i.item_number AS UNSIGNED) ASC
                ";

                $stmt_reference = $con->prepare($query);
                $stmt_reference->bind_param("ss", $so, $item_number);
                $stmt_reference->execute();
                $result_reference = $stmt_reference->get_result();

                // Modified: Don't throw exception if no reference data found - allow enclosure-only saving
                if ($result_reference->num_rows > 0) {
                    // Store reference data with item_number and category included
                    $reference_data = [];
                    while ($row = $result_reference->fetch_assoc()) {
                        // Create composite key with item_number, category, and description
                        $key = $row['item_number'] . '|' . $row['category'] . '|' . $row['description'];
                        $reference_data[$key] = [
                            'ref_qty' => $row['ref_qty'],
                            'category' => $row['category'],
                            'description' => $row['description'],
                            'item_number' => $row['item_number'],
                            'material_id' => $row['material_id']
                        ];
                    }

                    // Calculate total_requirements for each description, considering item_number and category
                    $total_requirements = [];
                    foreach ($reference_data as $key => $ref_data) {
                        $total_requirements[$key] = $ref_data['ref_qty'] * $item_qty;
                    }

                    // Get previously completed sets
                    $stmt_previous_sets = $con->prepare("
                        SELECT COALESCE(SUM(CASE WHEN isEnclOnly != 0 THEN qty_completed ELSE 0 END), 0) as total_sets
                        FROM fpft_header 
                        WHERE item_id = ?
                    ");
                    $stmt_previous_sets->bind_param("i", $itm_id);
                    $stmt_previous_sets->execute();
                    $previous_sets = $stmt_previous_sets->get_result()->fetch_assoc()['total_sets'];

                    // Get cumulative quantities (existing + new input)
                    $cumulative_quantities = [];
                    $exceeded_items = [];

                    foreach ($reference_data as $key => $ref_data) {
                        $item_no = $ref_data['item_number'];
                        $category = $ref_data['category'];
                        $description = $ref_data['description'];

                        // Get existing quantities from database - now handling Null category properly
                        $stmt_existing = $con->prepare("
                            SELECT COALESCE(SUM(ipb.qty), 0) as total_qty 
                            FROM fpft_body ipb
                            JOIN fpft_header iph ON ipb.fpft_header_id = iph.id
                            LEFT JOIN item_category ic ON ipb.category_id = ic.id
                            WHERE ipb.item_id = ? 
                            AND ipb.description = ?
                            AND (
                                (ic.category = ? OR ipb.category_id = 0)
                                OR (? = 'Null' AND (ic.category IS NULL OR ic.category = '' OR ipb.category_id = 0))
                            )
                        ");
                        $stmt_existing->bind_param("isss", $itm_id, $description, $category, $category);
                        $stmt_existing->execute();
                        $existing_qty = $stmt_existing->get_result()->fetch_assoc()['total_qty'];

                        // Add new input quantities if any
                        $new_qty = 0;
                        if ($finalData) {
                            foreach ($finalData as $data) {
                                $data_category = $data['category'];
                                $data_type = $data['type'];

                                // Match conditions for both regular categories and OUT type (which maps to Null category)
                                $category_matches = ($data_category == $category) ||
                                    ($category == 'Null' && ($data_category == "" || $data_type == "OUT"));

                                if ($category_matches) {
                                    foreach ($data['data'] as $row) {
                                        if ($row[1] == $description && $row[6] == $item_no) {
                                            $new_qty += $row[2] * $set_qty;
                                            break;
                                        }
                                    }
                                }
                            }
                        }

                        $cumulative_quantities[$key] = $existing_qty + $new_qty;

                        // Check if exceeding total requirements
                        if (
                            isset($total_requirements[$key]) &&
                            $cumulative_quantities[$key] > $total_requirements[$key]
                        ) {
                            $exceeded_items[] = [
                                'item_number' => $item_no,
                                'category' => $category,
                                'description' => $description,
                                'required' => $total_requirements[$key],
                                'current' => $cumulative_quantities[$key],
                                'excess' => $cumulative_quantities[$key] - $total_requirements[$key]
                            ];
                        }
                    }

                    // If any items exceeded their quantity, throw exception with details
                    if (!empty($exceeded_items)) {
                        throw new Exception(json_encode([
                            'type' => 'quantity_exceeded',
                            'items' => $exceeded_items
                        ]));
                    }

                    // Calculate maximum possible sets from cumulative quantities
                    $total_possible_sets = PHP_INT_MAX;
                    foreach ($reference_data as $key => $ref_data) {
                        if ($ref_data['ref_qty'] > 0) {
                            $sets_possible = floor($cumulative_quantities[$key] / $ref_data['ref_qty']);
                            $total_possible_sets = min($total_possible_sets, $sets_possible);
                        }
                    }

                    // If no complete sets possible, set to 0
                    if ($total_possible_sets == PHP_INT_MAX) {
                        $total_possible_sets = 0;
                    }

                    $new_completed_sets = max(0, $total_possible_sets - $previous_sets);

                    if ($finalData && $should_process_body) {
                        $partial = $new_completed_sets;
                    } else {
                        // Use the item-specific enclosure_qty value
                        $partial = $current_partial_qty * $set_qty;
                    }
                } else {
                    // For items without reference data but with body data input, just use the enclosure quantity
                    $partial = $current_partial_qty * $set_qty;
                }
            } else {
                // For items without body data, use the enclosure quantity directly
                $partial = $current_partial_qty * $set_qty;
            }

            $stmt_insert_header = $con->prepare(
                "INSERT INTO fpft_header(prepared_by, date_prepared, fpft_number, item_id, remarks, enc_type, qty_completed, encl_id_by_item) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt_insert_header->bind_param("ississii", $user_id, $datetime, $control_number, $itm_id, $gen_data, $current_encl_data, $partial, $encl_id_by_item);
            $stmt_insert_header->execute();
            $header_id = $stmt_insert_header->insert_id;

            // Only process body data if this item should be processed
            if ($should_process_body && $finalData) {
                // Helper function for batch inserting data
                if (!function_exists('insertData')) {
                    function insertData($data, $itm_id, $header_id, $category_id = '0', $reference_data, $category_name, $data_type)
                    {
                        global $con, $set_qty;

                        $stmt_insert_body = $con->prepare(
                            "INSERT INTO fpft_body(item_id, category_id, description, qty, uom, remarks, row_number, fpft_header_id, material_id) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
                        );

                        foreach ($data as $row) {
                            $description = $row[1];
                            $qty = $row[2] * $set_qty;
                            $uom = $row[3];
                            $remarks = $row[4];
                            $row_number = 0;
                            $item_no = $row[6];

                            // Create composite key to check against reference data
                            $key = $item_no . '|' . $category_name . '|' . $description;

                            // Also check with "Null" category if current category is empty or type is OUT
                            $null_key = $item_no . '|Null|' . $description;

                            $key_to_use = null;
                            $material_id = null;
                            
                            if (isset($reference_data[$key])) {
                                $key_to_use = $key;
                                $material_id = $reference_data[$key]['material_id'];
                            } elseif (($category_name == "" || $data_type == "OUT") && isset($reference_data[$null_key])) {
                                $key_to_use = $null_key;
                                $material_id = $reference_data[$null_key]['material_id'];
                            }

                            if ($key_to_use !== null) {
                                $stmt_insert_body->bind_param("iissssiii", $itm_id, $category_id, $description, $qty, $uom, $remarks, $row_number, $header_id, $material_id);
                                $stmt_insert_body->execute();

                                $stmt_check_material = $con->prepare("SELECT id FROM item_material WHERE description = ?");
                                $stmt_check_material->bind_param("s", $description);
                                $stmt_check_material->execute();
                                $result_check_material = $stmt_check_material->get_result();

                                if ($result_check_material->num_rows == 0) {
                                    $stmt_insert_material = $con->prepare("INSERT INTO item_material(description, category_id) VALUES (?, ?)");
                                    $stmt_insert_material->bind_param("si", $description, $category_id);
                                    $stmt_insert_material->execute();
                                }
                            }
                        }
                    }
                }

                // Process finalData for current item only
                foreach ($finalData as $data) {
                    // Filter out rows for other items
                    $itemData = [];
                    foreach ($data['data'] as $row) {
                        if ($row[6] == $item_number) {
                            $itemData[] = $row;
                        }
                    }

                    if (!empty($itemData)) {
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
                                $stmt_insert_category->execute();
                                $category_id = $stmt_insert_category->insert_id;
                            } else {
                                $category_id = $result_category->fetch_assoc()['id'];
                            }
                        }

                        // Create a data structure with filtered rows for current item
                        insertData($itemData, $itm_id, $header_id, $category_id, $reference_data, $category_name, $type);
                    }
                }
            }

            // Insert into mfg_qty_made
            $stmt_insert_mfg = $con->prepare(
                "INSERT INTO mfg_qty_made(item_done, item_remaining, item_number, so_number, ctrl_num, date_fabricated, date_input) 
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            // Calculate remaining_qty correctly
            $remaining_qty = $item_qty - $partial;
            if ($should_process_body && !empty($reference_data)) {
                $previous_sets = 0;
                $stmt_previous_sets = $con->prepare("
                    SELECT COALESCE(SUM(CASE WHEN isEnclOnly != 0 THEN qty_completed ELSE 0 END), 0) as total_sets
                    FROM fpft_header 
                    WHERE item_id = ?
                ");
                $stmt_previous_sets->bind_param("i", $itm_id);
                $stmt_previous_sets->execute();
                $previous_sets = $stmt_previous_sets->get_result()->fetch_assoc()['total_sets'];
                $remaining_qty = $item_qty - ($new_completed_sets + $previous_sets);
            }

            $stmt_insert_mfg->bind_param("iississ", $partial, $remaining_qty, $item_number, $so, $control_number, $datetime, $datetime);
            $stmt_insert_mfg->execute();

            // Mark item as FPFT created
            $stmt_update_item = $con->prepare("UPDATE item SET is_fpft_created = 'yes' WHERE so_number = ? AND item_number = ?");
            $stmt_update_item->bind_param("ss", $so, $item_number);
            $stmt_update_item->execute();

            $isEnclOnly = 0;

            // Modified logic to properly set isEnclOnly flag
            if ($current_encl_data && $should_process_body && !empty($finalData)) {
                $isEnclOnly = 2; // encl and elements
            } elseif ($current_encl_data && (!$should_process_body || empty($finalData))) {
                $isEnclOnly = 0; // enclosure only
            } elseif (!$current_encl_data && $should_process_body && !empty($finalData)) {
                $isEnclOnly = 1; // elements only
            }

            // Update isEnclOnly field for this specific item
            $stmt_update_isEnclOnly = $con->prepare("
                UPDATE fpft_header 
                SET isEnclOnly = ? 
                WHERE item_id = ? 
                AND fpft_number = ?
            ");
            $stmt_update_isEnclOnly->bind_param("iis", $isEnclOnly, $itm_id, $control_number);
            $stmt_update_isEnclOnly->execute();
        }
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