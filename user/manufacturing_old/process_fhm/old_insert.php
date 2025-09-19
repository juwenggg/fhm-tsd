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
    $itm = json_decode($_POST['itm'], true); // This will now be an array of item numbers
    $encl_data = json_decode($_POST['encl_move'], true);
    $gen_data = json_decode($_POST['gen_move'], true);
    $control_number = json_decode($_POST['control_num'], true);
    $enclosure_qty = json_decode($_POST['partial_quantity'], true);

    try {
        // Increase execution time and memory limit
        ini_set('max_execution_time', 300); // 300 seconds = 5 minutes
        ini_set('memory_limit', '512M'); // 512 MB

        // Start transaction
        $con->begin_transaction();

        // Check if control_number already exists in item_part_header
        $stmt_check_control = $con->prepare("SELECT id FROM item_part_header WHERE fpft_number = ?");
        $stmt_check_control->bind_param("s", $control_number);
        $stmt_check_control->execute();
        $result_check_control = $stmt_check_control->get_result();

        if ($result_check_control->num_rows > 0) {
            // Control number already exists, return error message
            throw new Exception("CONTROL NUMBER is already taken.");
        }

        // Loop through each selected item number in the $itm array
        foreach ($itm as $item_number) {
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

            // Compute qty_completed based on reference data
            $query = "
                    SELECT DISTINCT
                        ibb.boc_description AS description,
                        ibb.boc_item_qty AS ref_qty,
                        ibb.boc_section AS category
                    FROM 
                        so_number s
                    LEFT JOIN item i ON s.so_number = i.so_number
                    LEFT JOIN item_boc_header ibh ON i.item_number = ibh.boc_item_no
                    LEFT JOIN item_boc_body ibb ON ibh.id = ibb.header_id
                    WHERE s.so_number = ? AND i.item_number = ?
                    ";

            $stmt_reference = $con->prepare($query);
            $stmt_reference->bind_param("ss", $so, $item_number);
            $stmt_reference->execute();
            $result_reference = $stmt_reference->get_result();

            if ($result_reference->num_rows == 0) {
                throw new Exception("No reference data found for the given SO and item number: $item_number.");
            }

            // Store reference data
            $reference_data = [];
            while ($row = $result_reference->fetch_assoc()) {
                $reference_data[$row['description']] = [
                    'ref_qty' => $row['ref_qty'],
                    'category' => $row['category']
                ];
            }

            // Calculate total_requirements for each description
            $total_requirements = [];
            foreach ($reference_data as $description => $ref_data) {
                $total_requirements[$description] = $ref_data['ref_qty'] * $item_qty;
            }

            // Get previously completed sets
            $stmt_previous_sets = $con->prepare("
                SELECT COALESCE(SUM(qty_completed), 0) as total_sets
                FROM item_part_header 
                WHERE item_id = ? AND (isEnclOnly = 'no' OR isEnclOnly IS NULL)
            ");
            $stmt_previous_sets->bind_param("i", $itm_id);
            $stmt_previous_sets->execute();
            $previous_sets = $stmt_previous_sets->get_result()->fetch_assoc()['total_sets'];

            // Get cumulative quantities (existing + new input)
            $cumulative_quantities = [];
            foreach ($reference_data as $description => $ref_data) {
                // Get existing quantities from database
                $stmt_existing = $con->prepare("
                    SELECT COALESCE(SUM(qty), 0) as total_qty 
                    FROM item_part_body ipb
                    JOIN item_part_header iph ON ipb.iph_id = iph.id
                    WHERE ipb.item_id = ? AND ipb.description = ? AND iph.isEnclOnly = 'no'
                ");
                $stmt_existing->bind_param("is", $itm_id, $description);
                $stmt_existing->execute();
                $existing_qty = $stmt_existing->get_result()->fetch_assoc()['total_qty'];

                // Add new input quantities if any
                $new_qty = 0;
                if ($finalData) {
                    foreach ($finalData as $data) {
                        foreach ($data['data'] as $row) {
                            if ($row[1] == $description && $data['category'] == $ref_data['category']) {
                                $new_qty += $row[2];
                                break;
                            }
                        }
                    }
                }

                $cumulative_quantities[$description] = $existing_qty + $new_qty;

                // Check if exceeding total requirements
                if ($cumulative_quantities[$description] > $total_requirements[$description]) {
                    throw new Exception("You have exceeded $description's quantity requirement.");
                }
            }

            // Calculate maximum possible sets from cumulative quantities
            $total_possible_sets = PHP_INT_MAX;
            foreach ($reference_data as $description => $ref_data) {
                $sets_possible = floor($cumulative_quantities[$description] / $ref_data['ref_qty']);
                $total_possible_sets = min($total_possible_sets, $sets_possible);
            }

            // If no complete sets possible, set to 0
            if ($total_possible_sets == PHP_INT_MAX) {
                $total_possible_sets = 0;
            }

            // Calculate new sets (difference between total possible and previous sets)
            $new_completed_sets = max(0, $total_possible_sets - $previous_sets);

            // Calculate the remaining quantity
            $remaining_qty = $item_qty - $previous_sets;

            // Check if the new sets exceed the remaining quantity
            if ($new_completed_sets > $remaining_qty) {
                throw new Exception("You have exceeded the remaining quantity for ITEM NUMBER: $item_number.");
            }

            // Update partial with new completed sets
            $partial = $new_completed_sets;

            // Process header and details only if there are new completed sets or if it's enclosure-only
            if ($partial > 0 || $finalData || true) {
                // Insert header
                $stmt_insert_header = $con->prepare(
                    "INSERT INTO item_part_header(prepared_by, date_prepared, fpft_number, item_id, remarks, enc_type, qty_completed, isEnclOnly) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'no')"
                );
                $stmt_insert_header->bind_param("ississi", $user_id, $datetime, $control_number, $itm_id, $gen_data, $encl_data, $partial);
                $stmt_insert_header->execute();
                $header_id = $stmt_insert_header->insert_id;

                // Helper function for batch inserting data
                if (!function_exists('insertData')) {
                    function insertData($data, $itm_id, $header_id, $category_id = '0', $reference_data) {
                        global $con;

                        // Loop through the provided data and insert only matching descriptions from reference data
                        $stmt_insert_body = $con->prepare(
                            "INSERT INTO item_part_body(item_id, category_id, description, qty, uom, remarks, row_number, iph_id) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
                        );

                        foreach ($data as $row) {
                            $description = $row[1];
                            $qty = $row[2];
                            $uom = $row[3];
                            $remarks = $row[4];
                            $row_number = 0;

                            // Check if the description matches the reference data and insert only if it does
                            if (isset($reference_data[$description])) {
                                // Insert the body data
                                $stmt_insert_body->bind_param("iissssii", $itm_id, $category_id, $description, $qty, $uom, $remarks, $row_number, $header_id);
                                $stmt_insert_body->execute();

                                // Check if the description exists in item_material
                                $stmt_check_material = $con->prepare("SELECT id FROM item_material WHERE description = ?");
                                $stmt_check_material->bind_param("s", $description);
                                $stmt_check_material->execute();
                                $result_check_material = $stmt_check_material->get_result();

                                if ($result_check_material->num_rows == 0) {
                                    // Insert into item_material
                                    $stmt_insert_material = $con->prepare("INSERT INTO item_material(description, category_id) VALUES (?, ?)");
                                    $stmt_insert_material->bind_param("si", $description, $category_id);
                                    $stmt_insert_material->execute();
                                }
                            }
                        }
                    }
                }

                // Process finalData for each item
                if ($finalData) {
                    foreach ($finalData as $data) {
                        $type = $data['type'];
                        $category_name = $data['category'];
                        $category_id = 0;

                        // Check or insert category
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

                        // Insert rows, passing the reference_data
                        insertData($data['data'], $itm_id, $header_id, $category_id, $reference_data);
                    }
                }

                // Insert into mfg_qty_made
                $stmt_insert_mfg = $con->prepare(
                    "INSERT INTO mfg_qty_made(item_done, item_remaining, item_number, so_number, ctrl_num, date_fabricated, date_input) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt_insert_mfg->bind_param("iisssss", $partial, $remaining_qty, $item_number, $so, $control_number, $datetime, $datetime);
                $stmt_insert_mfg->execute();

                // Mark item as FPFT created
                $stmt_update_item = $con->prepare("UPDATE item SET is_fpft_created = 'yes' WHERE so_number = ? AND item_number = ?");
                $stmt_update_item->bind_param("ss", $so, $item_number);
                $stmt_update_item->execute();
            }
        }

        // Commit transaction
        $con->commit();

        echo json_encode(["status" => "success"]);
    } catch (Exception $e) {
        // Rollback transaction in case of error
        $con->rollback();
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
}
?>  