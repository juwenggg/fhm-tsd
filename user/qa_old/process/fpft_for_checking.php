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

        // First, delete existing records for this qa_header_id to prevent duplicates
        $stmt_delete_existing = $con->prepare("DELETE FROM qa_body WHERE qa_header_id = ?");
        $stmt_delete_existing->bind_param("i", $qa_header_id);
        $stmt_delete_existing->execute();

        // DELETE ALL FROM ITEM_PART_BODY where iph_id = header_id
        $stmt_delete_item_part_body = $con->prepare("DELETE FROM item_part_body WHERE iph_id = ?");
        $stmt_delete_item_part_body->bind_param("i", $hed_id);
        $stmt_delete_item_part_body->execute();

        // Get latest material_id
        $stmt_latest_material = $con->prepare("SELECT MAX(material_id) as max_material_id FROM item_part_body");
        $stmt_latest_material->execute();
        $result_latest_material = $stmt_latest_material->get_result();
        $latest_material = $result_latest_material->fetch_assoc();
        $next_material_id = ($latest_material['max_material_id'] ?? 0) + 1;

        // Helper function for batch inserting data into item_part_body
        function insertItemPartBody($data, $itm_id, $header_id, $category_id, $material_id, $con)
        {
            $stmt_insert_body = $con->prepare(
                "INSERT INTO item_part_body(item_id, category_id, description, qty, uom, remarks, row_number, iph_id, material_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            foreach ($data as $row) {
                $description = $row[1];
                $qty = $row[2];
                $uom = $row[3];
                $remarks = $row[4];
                $row_number = 0;

                $stmt_insert_body->bind_param("iissssiii", $itm_id, $category_id, $description, $qty, $uom, $remarks, $row_number, $header_id, $material_id);
                $stmt_insert_body->execute();

                // Increment material_id for next row
                $material_id++;
            }

            return $material_id;
        }

        // Prepare statement for inserting into qa_body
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

        // Get the reference data from item_boc tables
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

        // Store reference data
        $reference_data = [];
        $lacking_components = [];

        if ($result_reference->num_rows > 0) {
            while ($row = $result_reference->fetch_assoc()) {
                $reference_data[$row['description']] = [
                    'ref_qty' => $row['ref_qty'],
                    'category' => $row['category']
                ];
            }
        } else {
            throw new Exception("No reference data found for this item.");
        }

        // Process finalData
        $current_material_id = $next_material_id;
        $qty_per_set = [];  // Track qty per set for each component
        $qty_received_map = []; // Track received quantities
        $has_lacking = false; // Flag to track if any component is lacking

        if ($finalData) {
            foreach ($finalData as $data) {
                $type = $data['type'] ?? "CATEGORY";
                $category_name = $data['category'] ?? "";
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
                        $stmt_insert_category->execute();
                        $category_id = $stmt_insert_category->insert_id;
                    } else {
                        $category_id = $result_category->fetch_assoc()['id'];
                    }
                }

                // Insert rows into item_part_body and get the next material_id
                $current_material_id = insertItemPartBody($data['data'], $itm_id, $hed_id, $category_id, $current_material_id, $con);

                // Process each row for QA and track quantities for completed sets calculation
                foreach ($data['data'] as $row) {
                    $description = $row[1];
                    $qty_required = $row[2];

                    // Check if the row is checked (row[6])
                    $is_checked = $row[6] ?? 0;

                    // Get qty_received, default to qty_required if not provided
                    $qty_received = isset($row[7]) ? $row[7] : $qty_required;

                    // Store values for completed sets calculation
                    if (isset($reference_data[$description])) {
                        $qty_per_set[$description] = $reference_data[$description]['ref_qty'];
                        $qty_received_map[$description] = $qty_received;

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

                    // Get material_id from item_part_body for this description
                    $stmt_get_material = $con->prepare("SELECT material_id FROM item_part_body WHERE iph_id = ? AND description = ? ORDER BY id DESC LIMIT 1");
                    $stmt_get_material->bind_param("is", $hed_id, $description);
                    $stmt_get_material->execute();
                    $result_get_material = $stmt_get_material->get_result();
                    $material_data = $result_get_material->fetch_assoc();

                    if ($material_data) {
                        $material_id = $material_data['material_id'];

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
            }
        }

        // Calculate completed sets based on available components
        $new_completed_sets = PHP_INT_MAX;

        // If there are components with qty per set
        if (!empty($qty_per_set)) {
            foreach ($qty_per_set as $description => $qty_per_set_value) {
                if ($qty_per_set_value > 0 && isset($qty_received_map[$description])) {
                    $possible_sets = floor($qty_received_map[$description] / $qty_per_set_value);
                    $new_completed_sets = min($new_completed_sets, $possible_sets);
                }
            }
        }

        // If no complete sets calculated or no components, set to 0
        if ($new_completed_sets == PHP_INT_MAX) {
            $new_completed_sets = 0;
        }

        // Get previous completed sets
        $stmt_get_completed = $con->prepare("SELECT qty_completed FROM item_part_header WHERE id = ?");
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

        // Get control number and qty_completed from item_part_header
        $stmt_get_iph_data = $con->prepare("SELECT fpft_number, qty_completed FROM item_part_header WHERE id = ?");
        $stmt_get_iph_data->bind_param("i", $hed_id);
        $stmt_get_iph_data->execute();
        $result_iph_data = $stmt_get_iph_data->get_result();
        $iph_row = $result_iph_data->fetch_assoc();

        if (!$iph_row) {
            throw new Exception("Control number and quantity completed not found.");
        }

        $ctrl_num = $iph_row['fpft_number'];
        $qty_completed = $iph_row['qty_completed']; // Get qty_completed to use as fpft_actual

        // Check if entry already exists in fpft table for this qa_header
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
                $new_completed_sets,  // Using qty_completed from item_part_header instead of $total_qty_received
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
                $new_completed_sets,  // Using qty_completed from item_part_header instead of $total_qty_received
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

        // Since we're not inserting into item_part_body anymore, we shouldn't check its comp_status
        // Instead, let's set a default qa_status
        $qa_status = 'completed';

        // Update qa_status in item_part_header
        $stmt_update_qa_status = $con->prepare("UPDATE item_part_header SET qa_status = ? WHERE id = ?");
        $stmt_update_qa_status->bind_param("si", $qa_status, $hed_id);
        $stmt_update_qa_status->execute();

        // Commit transaction
        $con->commit();

        // Return success with completed sets info
        echo json_encode([
            "status" => "success",
            "old_completed_sets" => $old_completed_sets,
            "new_completed_sets" => $new_completed_sets,
            "lacking_components" => $lacking_components,
            "qa_status" => $qa_status
        ]);
    } catch (Exception $e) {
        // Rollback transaction in case of error
        $con->rollback();
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
}
?>