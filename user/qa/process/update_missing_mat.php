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
    $qh_id = json_decode($_POST['qh_id'], true);

    try {
        // Increase execution time and memory limit
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');

        // Start transaction
        $con->begin_transaction();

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
        $rem_qty = $item['qty'];

        // Find the latest qa_header_id
        $stmt_qa_header = $con->prepare("SELECT id FROM qa_header WHERE item_id = ? ORDER BY id DESC LIMIT 1");
        $stmt_qa_header->bind_param("i", $itm_id);
        $stmt_qa_header->execute();
        $result_qa_header = $stmt_qa_header->get_result();
        $qa_header = $result_qa_header->fetch_assoc();

        if (!$qa_header) {
            throw new Exception("No QA header found for this item.");
        }

        $qa_header_id = $qa_header['id'];

        // With this:
        $stmt_delete_missing = $con->prepare("DELETE FROM missing_materials WHERE qa_header_id = ?");
        $stmt_delete_missing->bind_param("i", $qh_id);
        $stmt_delete_missing->execute();

        // Prepare statement for inserting into missing_materials
        $stmt_insert_missing = $con->prepare(
            "INSERT INTO missing_materials(qa_header_id, item_id, category_id, description, qty, remarks) 
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        // Process finalData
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

                // Insert only into missing_materials when there are lacking items
                foreach ($data['data'] as $row) {
                    $description = $row[1];
                    $qty_required = $row[2];

                    // If there are lacking items, insert into missing_materials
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
        $stmt_update_qa_header = $con->prepare("UPDATE qa_header SET status = ?, tested_by = ?, date_tested = ?, gen_remarks = ? WHERE id = ?");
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