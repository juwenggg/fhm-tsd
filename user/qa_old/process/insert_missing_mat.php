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
    $control_number = json_decode($_POST['control_num'], true);

    try {
        // Increase execution time and memory limit
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');

        // Start transaction
        $con->begin_transaction();

        // Retrieve item details
        $stmt_find = $con->prepare("SELECT item_id, qty FROM item WHERE so_number = ? AND item_number = ?");
        $stmt_find->bind_param("ss", $so, $itm);
        $stmt_find->execute();
        $result_find = $stmt_find->get_result();
        $item = $result_find->fetch_assoc();

        if (!$item) {
            throw new Exception("Item not found.");
        }

        $itm_id = $item['item_id'];

        // Find fpft_id from item_part_header
        $stmt_part_header = $con->prepare("SELECT id FROM item_part_header WHERE fpft_number = ?");
        $stmt_part_header->bind_param("s", $control_number);
        $stmt_part_header->execute();
        $result_part_header = $stmt_part_header->get_result();
        $part_header = $result_part_header->fetch_assoc();

        if (!$part_header) {
            throw new Exception("FPFT record not found.");
        }

        $fpft_id = $part_header['id'];

        // Find qa_header_id for the specific fpft_id
        $stmt_qa_header = $con->prepare("SELECT id FROM qa_header WHERE fpft_id = ?");
        $stmt_qa_header->bind_param("i", $fpft_id);
        $stmt_qa_header->execute();
        $result_qa_header = $stmt_qa_header->get_result();
        $qa_header = $result_qa_header->fetch_assoc();

        if (!$qa_header) {
            throw new Exception("QA header not found for this FPFT ID.");
        }

        $qa_header_id = $qa_header['id'];

        // Check if there are already missing materials for this qa_header_id
        $stmt_check_missing = $con->prepare("SELECT id FROM missing_materials WHERE qa_header_id = ?");
        $stmt_check_missing->bind_param("i", $qa_header_id);
        $stmt_check_missing->execute();
        $result_check_missing = $stmt_check_missing->get_result();

        // Insert only if no existing records found
        if ($result_check_missing->num_rows == 0 && $finalData) {
            $stmt_insert_missing = $con->prepare(
                "INSERT INTO missing_materials(qa_header_id, item_id, category_id, description, qty, remarks) 
                VALUES (?, ?, ?, ?, ?, ?)"
            );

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

                foreach ($data['data'] as $row) {
                    $description = $row[1];
                    $qty_required = $row[2];
                    $remarks = $row[4] ?? '';

                    $stmt_insert_missing->bind_param(
                        "iiisis",
                        $qa_header_id,
                        $itm_id,
                        $category_id,
                        $description,
                        $qty_required,
                        $remarks
                    );

                    if (!$stmt_insert_missing->execute()) {
                        throw new Exception("Error inserting into missing_materials: " . $con->error);
                    }
                }
            }
        }

        // Update qa_header with status, tested_by, and date_tested
        $qa_header_status = 'FOR_CHECKING';
        $stmt_update_qa_header = $con->prepare(
            "UPDATE qa_header SET status = ?, tested_by = ?, date_tested = ?, gen_remarks = ? WHERE id = ?"
        );
        $stmt_update_qa_header->bind_param(
            "sissi",
            $qa_header_status,
            $user_id,
            $datetime,
            $gen_data,
            $qa_header_id
        );
        $stmt_update_qa_header->execute();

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
