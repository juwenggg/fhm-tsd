<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

if (isset($_SESSION['username']) && $_SESSION['department'] == "qa") {
    $user_id = $_SESSION['id'];
    $datetime = date('Y-m-d H:i:s');

    // Retrieve all input data
    $finalData = json_decode($_POST['finalData'], true);
    $so = json_decode($_POST['sonum'], true);
    $itm = json_decode($_POST['itm'], true);
    $encl_data = json_decode($_POST['encl_move'], true);
    $gen_data = json_decode($_POST['gen_move'], true);
    $partial = json_decode($_POST['partial_quantity'], true);

    try {
        // Increase execution time and memory limit
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');

        // Start transaction
        $con->begin_transaction();

        $hed_id = json_decode($_POST['header_id'], true); // string

        // Find item details
        $stmt_find = $con->prepare("SELECT item_id, qty FROM item WHERE so_number = ? AND item_number = ?");
        $stmt_find->bind_param("ss", $so, $itm);
        $stmt_find->execute();
        $result_find = $stmt_find->get_result();
        $item = $result_find->fetch_assoc();

        if (!$item) {
            throw new Exception("Item not found.");
        }

        $itm_id = $item['item_id'];
        $item_qty = $item['qty'];

        // Fetch item_done from mfg_qty_made table
        $stmt_item_done = $con->prepare("SELECT item_done FROM mfg_qty_made WHERE ctrl_num = (SELECT fpft_number FROM fpft_header WHERE id = ?)");
        $stmt_item_done->bind_param("i", $hed_id);
        $stmt_item_done->execute();
        $result_item_done = $stmt_item_done->get_result();
        $mfg_qty = $result_item_done->fetch_assoc();

        if (!$mfg_qty) {
            throw new Exception("Manufacturing quantity not found.");
        }

        $max_allowed_completed_sets = $mfg_qty['item_done'];

        // Find the latest qa_header_id
        $stmt_qa_header = $con->prepare("SELECT id FROM qa_header WHERE fpft_id = ? ORDER BY id DESC LIMIT 1");
        $stmt_qa_header->bind_param("i", $hed_id);
        $stmt_qa_header->execute();
        $result_qa_header = $stmt_qa_header->get_result();
        $qa_header = $result_qa_header->fetch_assoc();

        if (!$qa_header) {
            throw new Exception("No QA header found for this item.");
        }

        $qa_header_id = $qa_header['id'];

        // Only process finalData if it exists and is not empty
        if ($finalData && !empty($finalData)) {
            // First, delete existing records for this qa_header_id to prevent duplicates
            $stmt_delete_existing = $con->prepare("DELETE FROM qa_body WHERE qa_header_id = ?");
            $stmt_delete_existing->bind_param("i", $qa_header_id);
            $stmt_delete_existing->execute();

            // DELETE ALL FROM fpft_body where fpft_header_id = header_id
            $stmt_delete_fpft_body = $con->prepare("DELETE FROM fpft_body WHERE fpft_header_id = ?");
            $stmt_delete_fpft_body->bind_param("i", $hed_id);
            $stmt_delete_fpft_body->execute();

            // Get the reference data from item_boc tables with material_id (id from item_boc_header)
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
                    ibh.id as header_id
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

            // Store reference data with category and header_id
            $reference_data = [];
            $lacking_components = [];

            if ($result_reference->num_rows > 0) {
                while ($row = $result_reference->fetch_assoc()) {
                    // Use both category and description as the key
                    $key = $row['category'] . '|' . $row['description'];
                    $reference_data[$key] = [
                        'ref_qty' => $row['ref_qty'],
                        'category' => $row['category'],
                        'description' => $row['description'],
                        'header_id' => $row['header_id'] // Store the header_id from item_boc_header
                    ];
                }
            } else {
                throw new Exception("No reference data found for this item.");
            }
            
            // Check if item_bom_header exists for this SO and item number
            $stmt_check_bom_header = $con->prepare("SELECT id FROM item_bom_header WHERE so_number = ? AND item_number = ?");
            $stmt_check_bom_header->bind_param("ss", $so, $itm);
            $stmt_check_bom_header->execute();
            $result_check_bom_header = $stmt_check_bom_header->get_result();
            
            if ($result_check_bom_header->num_rows > 0) {
                // Get the bom_header_id
                $bom_header = $result_check_bom_header->fetch_assoc();
                $item_bom_header_id = $bom_header['id'];
                
                // Delete existing item_bom_body records except where category_id is NULL
                $stmt_delete_bom_body = $con->prepare("DELETE FROM item_bom_body WHERE bom_header_id = ? AND category_id IS NOT NULL");
                $stmt_delete_bom_body->bind_param("i", $item_bom_header_id);
                $stmt_delete_bom_body->execute();
            } else {
                // Insert new item_bom_header
                $stmt_insert_bom_header = $con->prepare("INSERT INTO item_bom_header (so_number, item_number, status, prepared_by, created_at) VALUES (?, ?, '0', ?, ?)");
                $stmt_insert_bom_header->bind_param("ssss", $so, $itm, $user_id, $datetime);
                $stmt_insert_bom_header->execute();
                $item_bom_header_id = $stmt_insert_bom_header->insert_id;
            }

            // Process finalData
            $qty_per_set = [];  // Track qty per set for each component
            $qty_received_map = []; // Track received quantities
            $sets_by_category_description = []; // Track sets by category and description
            $has_lacking = false; // Flag to track if any component is lacking

            foreach ($finalData as $data) {
                $type = $data['type'] ?? "CATEGORY";
                // If no category is provided, use 'Null' as the category
                $category_name = isset($data['category']) && !empty($data['category']) ? $data['category'] : "Null";
                $category_id = 0;

                if ($type === "CATEGORY") {
                    // Check or insert category (skip for 'Null' category)
                    if ($category_name !== "Null") {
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
                }

                // Process each row for fpft_body and qa_body
                foreach ($data['data'] as $row) {
                    $description = $row[1];
                    
                    // Modified: Check if item exists in reference data with both category and null category
                    $key_with_category = $category_name . '|' . $description;
                    $key_with_null = 'Null|' . $description;
                    
                    // Determine which key to use
                    $actual_key = null;
                    $material_id = 0; // Default material_id
                    $in_reference = false;
                    
                    if (isset($reference_data[$key_with_category])) {
                        $actual_key = $key_with_category;
                        $material_id = $reference_data[$key_with_category]['header_id']; // Use header_id as material_id
                        $in_reference = true;
                    } elseif (isset($reference_data[$key_with_null])) {
                        $actual_key = $key_with_null;
                        $material_id = $reference_data[$key_with_null]['header_id']; // Use header_id as material_id
                        $in_reference = true;
                    }
                    
                    // If key exists in reference_data (with either category or Null), use row[3], otherwise use row[2]
                    if ($actual_key !== null) {
                        $qty_required = $row[3]; // Use qty from reference data
                    } else {
                        $qty_required = $row[2]; // Use qty added by user
                    }
                    
                    $uom = $row[4];
                    $remarks = $row[5];
                    $row_number = 0;
                    $is_checked = $row[7] ?? 0;
                    $qty_received = isset($row[8]) ? $row[8] : $qty_required;

                    // If not in reference data, add to item_bom_body
                    if (!$in_reference) {
                        $stmt_insert_bom_body = $con->prepare("INSERT INTO item_bom_body (bom_header_id, qty, description, remarks, category_id) VALUES (?, ?, ?, ?, ?)");
                        $stmt_insert_bom_body->bind_param("isssi", $item_bom_header_id, $qty_required, $description, $remarks, $category_id);
                        $stmt_insert_bom_body->execute();
                    }

                    // Insert into fpft_body
                    $stmt_insert_fpft_body = $con->prepare(
                        "INSERT INTO fpft_body(item_id, category_id, description, qty, uom, remarks, row_number, fpft_header_id, material_id) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
                    );
                    $stmt_insert_fpft_body->bind_param("iissssiii", $itm_id, $category_id, $description, $qty_required, $uom, $remarks, $row_number, $hed_id, $material_id);
                    $stmt_insert_fpft_body->execute();

                    // Store values for completed sets calculation
                    if ($actual_key !== null && isset($reference_data[$actual_key])) {
                        $ref_qty = $reference_data[$actual_key]['ref_qty'];
                        $qty_per_set[$actual_key] = $ref_qty;
                        $qty_received_map[$actual_key] = $qty_received;

                        // Calculate possible sets for this component
                        if ($ref_qty > 0) {
                            $possible_sets = floor($qty_received / $ref_qty);
                            $sets_by_category_description[$actual_key] = $possible_sets;
                        }

                        // Check if component is lacking
                        if ($qty_received < $qty_required) {
                            $has_lacking = true; // Set the lacking flag
                            $lacking_components[] = [
                                'category' => $category_name,
                                'description' => $description,
                                'qty_required' => $qty_required,
                                'qty_received' => $qty_received,
                                'qty_lacking' => $qty_required - $qty_received
                            ];
                        }
                    }

                    // Insert into qa_body
                    $stmt_insert_qa_body = $con->prepare(
                        "INSERT INTO qa_body (qa_header_id, item_id, qty_required, qty_received, testing_status, material_id) 
                        VALUES (?, ?, ?, ?, 
                            CASE 
                                WHEN ? = 1 THEN 'PASSED'
                                WHEN ? >= 0 THEN 'PASSED WITH LACKING'
                                ELSE 'FAILED'
                            END,
                            ?)"
                    );
                    $stmt_insert_qa_body->bind_param(
                        "iiiiiii",
                        $qa_header_id,
                        $itm_id,
                        $qty_required,
                        $qty_received,
                        $is_checked,
                        $qty_received,
                        $material_id
                    );

                    if (!$stmt_insert_qa_body->execute()) {
                        throw new Exception("Error inserting into qa_body: " . $con->error);
                    }
                }
            }

            // Calculate completed sets based on available components
            $new_completed_sets = PHP_INT_MAX;

            // If there are components with qty per set
            if (!empty($sets_by_category_description)) {
                $new_completed_sets = min($sets_by_category_description);
            } else {
                $new_completed_sets = 0;
            }

            // Validate new_completed_sets against max_allowed_completed_sets
            if ($new_completed_sets > $max_allowed_completed_sets) {
                throw new Exception("Input exceeds FPFT Quantity. Maximum allowed completed sets is {$max_allowed_completed_sets}.");
            }

            // Additional validation for qty_received
            foreach ($finalData as $data) {
                // Handle cases where category is not provided
                $category_name = isset($data['category']) && !empty($data['category']) ? $data['category'] : "Null";

                foreach ($data['data'] as $row) {
                    $description = $row[1];
                    
                    // Check both with provided category and with 'Null' category
                    $key_with_category = $category_name . '|' . $description;
                    $key_with_null = 'Null|' . $description;
                    
                    // Determine which key to use
                    $actual_key = null;
                    if (isset($reference_data[$key_with_category])) {
                        $actual_key = $key_with_category;
                    } elseif (isset($reference_data[$key_with_null])) {
                        $actual_key = $key_with_null;
                    }
                    
                    if ($actual_key !== null) {
                        $qty_required = $row[3]; // Use qty from reference data
                    } else {
                        $qty_required = $row[2]; // Use qty added by user
                    }
                    
                    // Get qty_received from row[8]
                    $qty_received = isset($row[8]) ? $row[8] : $qty_required;

                    // Check if qty_received exceeds possible sets based on item_done
                    if ($actual_key !== null && isset($reference_data[$actual_key]) && $reference_data[$actual_key]['ref_qty'] > 0) {
                        $max_possible_qty = $max_allowed_completed_sets * $reference_data[$actual_key]['ref_qty'];

                        if ($qty_received > $max_possible_qty) {
                            throw new Exception("Quantity received for {$description} exceeds the possible quantity for {$max_allowed_completed_sets} completed sets.");
                        }
                    }
                }
            }
        } else {
            // If no finalData, maintain current completed sets
            $stmt_get_completed = $con->prepare("SELECT qty_completed FROM fpft_header WHERE id = ?");
            $stmt_get_completed->bind_param("i", $hed_id);
            $stmt_get_completed->execute();
            $result_get_completed = $stmt_get_completed->get_result();
            $new_completed_sets = $result_get_completed->fetch_assoc()['qty_completed'];
            $lacking_components = [];
            $sets_by_category_description = [];
            $has_lacking = false;
        }

        // Get previous completed sets
        $stmt_get_completed = $con->prepare("SELECT qty_completed FROM fpft_header WHERE id = ?");
        $stmt_get_completed->bind_param("i", $hed_id);
        $stmt_get_completed->execute();
        $result_get_completed = $stmt_get_completed->get_result();
        $old_completed_sets = $result_get_completed->fetch_assoc()['qty_completed'];

        // Set qa_header status based on the lacking flag
        $qa_header_status = $has_lacking ? 'PASSED_WITH_LACKING' : 'PASSED';

        // Update qa_header with status, tested_by, and date_tested
        $stmt_update_qa_header = $con->prepare("UPDATE qa_header SET status = ?, checked_by = ?, date_checked = ?, gen_remarks = ?, qty_completed = ? WHERE id = ?");
        $stmt_update_qa_header->bind_param(
            "sissii",
            $qa_header_status,
            $user_id,
            $datetime,
            $gen_data,
            $new_completed_sets,
            $qa_header_id
        );
        $stmt_update_qa_header->execute();

        // Get control number and qty_completed from fpft_header
        $stmt_get_iph_data = $con->prepare("SELECT fpft_number, qty_completed FROM fpft_header WHERE id = ?");
        $stmt_get_iph_data->bind_param("i", $hed_id);
        $stmt_get_iph_data->execute();
        $result_iph_data = $stmt_get_iph_data->get_result();
        $iph_row = $result_iph_data->fetch_assoc();

        if (!$iph_row) {
            throw new Exception("Control number and quantity completed not found.");
        }

        $ctrl_num = $iph_row['fpft_number'];
        $qty_completed = $iph_row['qty_completed'];

        // Check if entry already exists in fpft table
        $stmt_check_fpft = $con->prepare("SELECT COUNT(*) as count FROM fpft WHERE ctrl_num = ?");
        $stmt_check_fpft->bind_param("s", $ctrl_num);
        $stmt_check_fpft->execute();
        $result_check_fpft = $stmt_check_fpft->get_result();
        $fpft_count = $result_check_fpft->fetch_assoc()['count'];

        if ($fpft_count > 0) {
            // Update existing record
            $stmt_update_fpft = $con->prepare(
                "UPDATE fpft SET 
                 fpft_actual = ?, 
                 pic = ?, 
                 item_number = ?, 
                 so_number = ?, 
                 date = ?, 
                 date_received = ?, 
                 date_input = ? 
                 WHERE ctrl_num = ?"
            );

            $stmt_update_fpft->bind_param(
                "isisssss",
                $new_completed_sets,
                $user_id,
                $itm,
                $so,
                $datetime,
                $datetime,
                $datetime,
                $ctrl_num
            );

            if (!$stmt_update_fpft->execute()) {
                throw new Exception("Error updating fpft table: " . $con->error);
            }
        } else {
            // Insert new record
            $stmt_insert_fpft = $con->prepare(
                "INSERT INTO fpft (fpft_actual, ctrl_num, pic, item_number, so_number, date, date_received, date_input) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt_insert_fpft->bind_param(
                "isisssss",
                $new_completed_sets,
                $ctrl_num,
                $user_id,
                $itm,
                $so,
                $datetime,
                $datetime,
                $datetime
            );

            if (!$stmt_insert_fpft->execute()) {
                throw new Exception("Error inserting into fpft table: " . $con->error);
            }
        }

        // Update qa_status in fpft_header
        $qa_status = 'completed';
        $stmt_update_qa_status = $con->prepare("UPDATE fpft_header SET qa_status = ? WHERE id = ?");
        $stmt_update_qa_status->bind_param("si", $qa_status, $hed_id);
        $stmt_update_qa_status->execute();

        // Commit transaction
        $con->commit();

        echo json_encode([
            "status" => "success",
            "old_completed_sets" => $old_completed_sets,
            "new_completed_sets" => $new_completed_sets,
            "lacking_components" => $lacking_components,
            "qa_status" => $qa_status,
            "sets_by_category_description" => $sets_by_category_description
        ]);
    } catch (Exception $e) {
        $con->rollback();
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
}
?>