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
    $control_number = json_decode($_POST['control_num'], true);
    $partial = json_decode($_POST['partial_quantity'], true);

    try {
        // Increase execution time and memory limit
        ini_set('max_execution_time', 300); // 300 seconds = 5 minutes
        ini_set('memory_limit', '512M'); // 512 MB

        // Start transaction
        $con->begin_transaction();

        // Find item_id
        $stmt_find = $con->prepare("SELECT item_id FROM item WHERE so_number = ? AND item_number = ?");
        $stmt_find->bind_param("ss", $so, $itm);
        $stmt_find->execute();
        $result_find = $stmt_find->get_result();
        $itm_id = $result_find->num_rows > 0 ? $result_find->fetch_assoc()['item_id'] : null;

        if (!$itm_id) {
            throw new Exception("Item not found.");
        }

        // Check or insert item_part_header
        $stmt_header = $con->prepare("SELECT id FROM item_part_header WHERE item_id = ? AND fpft_number = ?");
        $stmt_header->bind_param("is", $itm_id, $control_number);
        $stmt_header->execute();
        $result_header = $stmt_header->get_result();

        if ($result_header->num_rows == 0) {
            $stmt_insert_header = $con->prepare(
                "INSERT INTO item_part_header(prepared_by, date_prepared, fpft_number, item_id, remarks, enc_type, qty_completed) 
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt_insert_header->bind_param("ississs", $user_id, $datetime, $control_number, $itm_id, $gen_data, $encl_data, $partial);
            $stmt_insert_header->execute();
            $header_id = $stmt_insert_header->insert_id;
        } else {
            $header_id = $result_header->fetch_assoc()['id'];
        }

        // Helper function for batch inserting data
        function insertData($data, $itm_id, $header_id, $category_id = '0')
        {
            global $con;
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

                $stmt_insert_body->bind_param("iissssii", $itm_id, $category_id, $description, $qty, $uom, $remarks, $row_number, $header_id);
                $stmt_insert_body->execute();

                // Insert into item_material
                $stmt_insert_material = $con->prepare("INSERT INTO item_material(description, category_id) VALUES (?, ?)");
                $stmt_insert_material->bind_param("si", $description, $category_id);
                $stmt_insert_material->execute();
            }
        }

        // Process finalData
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
                        $stmt_insert_category->execute();
                        $category_id = $stmt_insert_category->insert_id;
                    } else {
                        $category_id = $result_category->fetch_assoc()['id'];
                    }
                }

                // Insert rows
                insertData($data['data'], $itm_id, $header_id, $category_id);
            }
        }

        // Mark item as FPFT created
        $stmt_update_item = $con->prepare("UPDATE item SET is_fpft_created = 'yes' WHERE so_number = ? AND item_number = ?");
        $stmt_update_item->bind_param("ss", $so, $itm);
        $stmt_update_item->execute();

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