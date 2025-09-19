<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

if (isset($_SESSION['username']) && $_SESSION['department'] == "mfg" || $_SESSION['department'] == "spro" || $_SESSION['department'] == "gpro") {

    $user_id = $_SESSION['id']; // the id of the user
    $datetime = date('Y-m-d H:i:s');
    $so = $_POST['sonum'];  // SO number
    $itm = $_POST['itm'];   // Item number
    $control_number = $_POST['control_num'];  // Control number
    $encl_data = $_POST['encl_move'];  // Enclosure move
    $gen_data = $_POST['gen_move'];   // General move
    $partial = json_decode($_POST['partial_quantity'], true);  // Partial quantity
    $header = $_POST['header_id'];
    $add_components = $_POST['add_components']; // Whether to copy components

    // Check if the control number is already taken
    $sql_check_control = "SELECT * FROM item_part_header WHERE fpft_number = '$control_number'";
    $res_check_control = $con->query($sql_check_control);

    if ($res_check_control->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "CONTROL NUMBER is already taken."]);
        exit;
    }

    // Get the item_id from item table
    $sql_find = "SELECT item_id FROM item WHERE so_number = '$so' AND item_number = '$itm'";
    $res_find = $con->query($sql_find);
    if ($res_find->num_rows > 0) {
        $row = $res_find->fetch_assoc();
        $itm_id = $row['item_id'];
    }

    // Get the remaining quantity
    $sql_rem_qty = "SELECT 
                        item.qty, 
                        IFNULL(SUM(item_part_header.qty_completed), 0) AS total_qty_completed
                    FROM 
                        item
                    LEFT JOIN 
                        item_part_header ON item.item_id = item_part_header.item_id
                    WHERE 
                        item.so_number = '$so' AND item.item_number = '$itm'
                    GROUP BY 
                        item.item_id";

    $res_rem_qty = $con->query($sql_rem_qty);
    if ($res_rem_qty->num_rows > 0) {
        $row = $res_rem_qty->fetch_assoc();
        $total_qty_completed = $row['total_qty_completed'];
        $rem_qty = $row['qty'] - $total_qty_completed;  // Remaining quantity

        // Check if partial quantity is valid
        if ($partial > $rem_qty || $partial == 0) {
            echo json_encode(["success" => false, "message" => "You have exceeded the remaining quantity of $rem_qty."]);
        } else if (empty($control_number)) {
            echo json_encode(["success" => false, "message" => "CONTROL NUMBER is empty."]);
        } else {
            // Insert into item_part_header table
            $sql_insert = "INSERT INTO item_part_header (prepared_by, date_prepared, fpft_number, item_id, remarks, enc_type, qty_completed)
                           VALUES ('$user_id', '$datetime', '$control_number', '$itm_id', '$gen_data', '$encl_data', '$partial')";
            if ($con->query($sql_insert)) {
                // Get the ID of the newly inserted header
                $header_id = $con->insert_id;

                // Recalculate remaining quantity after insertion
                $sql_rem_qty_updated = "SELECT 
                                            item.qty, 
                                            IFNULL(SUM(item_part_header.qty_completed), 0) AS total_qty_completed
                                        FROM 
                                            item
                                        LEFT JOIN 
                                            item_part_header ON item.item_id = item_part_header.item_id
                                        WHERE 
                                            item.so_number = '$so' AND item.item_number = '$itm'
                                        GROUP BY 
                                            item.item_id";
                $res_rem_qty_updated = $con->query($sql_rem_qty_updated);
                if ($res_rem_qty_updated->num_rows > 0) {
                    $row_updated = $res_rem_qty_updated->fetch_assoc();
                    $rem_qty = $row_updated['qty'] - $row_updated['total_qty_completed'];  // Updated remaining quantity
                }

                // Insert into mfg_qty_made table
                $sql_insert_mfg = "INSERT INTO mfg_qty_made (item_done, item_remaining, item_number, so_number, ctrl_num, date_fabricated, date_input) 
                                   VALUES ('$partial', '$rem_qty', '$itm', '$so', '$control_number', '$datetime', '$datetime')";
                if (!$con->query($sql_insert_mfg)) {
                    echo json_encode(["success" => false, "message" => "Error inserting data into mfg_qty_made: " . $con->error]);
                    exit;
                }

                if ($add_components === 'yes') {
                    // Insert into item_part_body with the new iph_id (header_id)
                    $sql_select_categories = "SELECT * FROM item_part_body WHERE item_id = '$itm_id' AND iph_id = '$header'";
                    $res_categories = $con->query($sql_select_categories);
                    while ($row = $res_categories->fetch_assoc()) {
                        $category_id = $row['category_id'];
                        $description = $row['description'];
                        $qty = $row['qty'];
                        $uom = $row['uom'];
                        $remarks = $row['remarks'];
                        $row_number = $row['row_number'];

                        $sql_insert_body = "INSERT INTO item_part_body (item_id, category_id, description, qty, uom, remarks, row_number, iph_id)
                                            VALUES ('$itm_id', '$category_id', '$description', '$qty', '$uom', '$remarks', '$row_number', '$header_id')";
                        if (!$con->query($sql_insert_body)) {
                            echo json_encode(["success" => false, "message" => "Error inserting category row into item_part_body: " . $con->error]);
                            exit;
                        }
                    }
                }

                // Respond with success and remaining quantity
                echo json_encode(["success" => true, "message" => "Quantity added successfully!", "remaining_qty" => $rem_qty]);
            } else {
                echo json_encode(["success" => false, "message" => "Error inserting quantity: " . $con->error]);
            }
        }
    } else {
        echo json_encode(["success" => false, "message" => "Error fetching remaining quantity."]);
    }

    exit;
}
?>
