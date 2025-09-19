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

        $hed_id = json_decode($_POST['header_id'], true); // string

        // Find item_id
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

        // Sum qty_completed for this item_id from item_part_header
        $stmt_sum_qty = $con->prepare("SELECT SUM(qty_completed) AS total_completed FROM item_part_header WHERE item_id = ?");
        $stmt_sum_qty->bind_param("i", $itm_id);
        $stmt_sum_qty->execute();
        $result_sum_qty = $stmt_sum_qty->get_result();
        $total_completed = $result_sum_qty->fetch_assoc()['total_completed'] ?? 0;

        $remaining_qty = $rem_qty - $total_completed;

        // Check if partial quantity exceeds remaining quantity
        if ($partial === 0 && $partial > $remaining_qty) {
            throw new Exception("You have exceeded the quantity of $remaining_qty.");
        }

        // DELETE all existing records under this iph_id before inserting new data
        $sql_del1 = "DELETE FROM item_part_body WHERE iph_id = '$hed_id'";
        if (!$con->query($sql_del1)) {
            throw new Exception("Error deleting old records from item_part_body: " . $con->error);
        }

        // Update item_part_header for all fields except qty_completed
        $sql_upd3 = "UPDATE item_part_header 
                      SET enc_type = '$encl_data'
                      WHERE item_id = '$itm_id'"; // Removed the fpft_number condition
        if (!$con->query($sql_upd3)) {
            throw new Exception("Error updating item_part_header: " . $con->error);
        }

        // Update qty_completed based on both itm_id and hed_id
        $sql_upd_qty = "UPDATE item_part_header 
                        SET fpft_number = '$control_number', qty_completed = '$partial', remarks = '$gen_data', prepared_by = '$user_id', 
                          date_prepared = '$datetime'
                        WHERE item_id = '$itm_id' AND id = '$hed_id'";
        if (!$con->query($sql_upd_qty)) {
            throw new Exception("Error updating qty_completed: " . $con->error);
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
                insertData($data['data'], $itm_id, $hed_id, $category_id);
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
