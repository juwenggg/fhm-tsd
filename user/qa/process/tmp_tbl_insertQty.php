<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

$response = []; // Initialize response array

if (isset($_SESSION['username']) && $_SESSION['department'] == "qa") {
    $user_id = $_SESSION['id']; // the id of the user
    $datetime = date('Y-m-d H:i:s');
    $so = $_POST['sonum'];  // SO number
    $itm = $_POST['itm'];   // Item number
    $control_number = $_POST['control_num'];  // Control number
    $encl_data = $_POST['encl_move'];  // Enclosure move
    $gen_data = $_POST['gen_move'];   // General move
    $partial = json_decode($_POST['partial_quantity'], true);  // Partial quantity
    $header = $_POST['header_id'];
    $fpft_id = $_POST['fpft_id'];
    $ctrl_num = $_POST['ctrl_num'];

    // Check if the control number exists in fpft_header
    $check_query = "SELECT * FROM fpft_header WHERE fpft_number = '$ctrl_num'";
    $check_result = mysqli_query($con, $check_query);

    // Get the item_id from item table
    $sql_find = "SELECT item_id FROM item WHERE so_number = '$so' AND item_number = '$itm'";
    $res_find = $con->query($sql_find);
    if ($res_find->num_rows > 0) {
        $row = $res_find->fetch_assoc();
        $itm_id = $row['item_id'];
    }

    if (mysqli_num_rows($check_result) > 0) {
        // Get the existing fpft_remaining value for the given fpft_id
        $remaining_query = "SELECT fpft_remaining FROM fpft WHERE fpft_id = '$fpft_id'";
        $remaining_result = mysqli_query($con, $remaining_query);

        $remaining_qty = 0; // Default to 0 if no remaining value exists
        if ($remaining_result && mysqli_num_rows($remaining_result) > 0) {
            $remaining_row = mysqli_fetch_assoc($remaining_result);
            $remaining_qty = (float) $remaining_row['fpft_remaining'];
        }

        // Get the qty_completed from fpft_header for the control number
        $qty_query = "SELECT qty_completed FROM fpft_header WHERE fpft_number = '$ctrl_num'";
        $qty_result = mysqli_query($con, $qty_query); 

        if ($qty_result) {
            $qty_row = mysqli_fetch_assoc($qty_result);
            $qty_completed = (float) $qty_row['qty_completed'];

            // Determine the maximum allowable quantity
            $max_qty = $remaining_qty > 0 ? $remaining_qty : $qty_completed;

            // Validate the user's input
            if ((float) $partial > $max_qty) {
                $response['error'] = "Input quantity exceeds the allowable limit of $max_qty.";
            } else {
                // Proceed with the insertion
                $insert_query = "INSERT INTO fpft (fpft_actual, ctrl_num, pic, item_number, so_number, date, date_input) 
                                 VALUES ('$partial', '$ctrl_num', '$user_id', '$itm', '$so', '$datetime', '$datetime')";

                if (mysqli_query($con, $insert_query)) {
                    // Get the ID of the newly inserted fpft record
                    $new_fpft_id = mysqli_insert_id($con);

                    $response['insert_status'] = 'success';
                    $response['message'] = 'Quantity for testing inserted successfully into fpft table.';

                    // Get the sum of all fpft_actual for the same control number
                    $sum_query = "SELECT SUM(fpft_actual) AS total_tested 
                                  FROM fpft 
                                  WHERE ctrl_num = '$ctrl_num'";

                    $sum_result = mysqli_query($con, $sum_query);
                    if ($sum_result) {
                        $sum_row = mysqli_fetch_assoc($sum_result);
                        $total_tested = $sum_row['total_tested'];

                        // Calculate remaining quantity
                        $remaining_qty = $qty_completed - $total_tested;

                        // Update the fpft_remaining column in the fpft table
                        $update_fpft_query = "UPDATE fpft 
                                              SET fpft_remaining = '$remaining_qty' 
                                              WHERE ctrl_num = '$ctrl_num' AND item_number = '$itm'";

                        if (mysqli_query($con, $update_fpft_query)) {
                            $response['update_status'] = 'success';
                        } else {
                            $response['update_status'] = 'error';
                            $response['error'] = 'Error updating fpft_remaining: ' . mysqli_error($con);
                        }
                    } else {
                        $response['error'] = 'Error calculating the sum of fpft_actual: ' . mysqli_error($con);
                    }
                    $update_query = "UPDATE fpft_header 
                                     SET qa_status = 'for testing' 
                                     WHERE fpft_number = '$ctrl_num'";

                    if (mysqli_query($con, $update_query)) {
                        $response['update_status'] = 'success';
                    } else {
                        $response['update_status'] = 'error';
                        $response['error'] = 'Error updating fpft_header: ' . mysqli_error($con);
                    }

                    // Check if fpft_id is NULL or empty before updating fpft_body
                    $check_fpft_query = "SELECT fpft_id FROM fpft_body WHERE fpft_header_id = '$header'";
                    $check_fpft_result = mysqli_query($con, $check_fpft_query);

                    if ($check_fpft_result) {
                        $check_fpft_row = mysqli_fetch_assoc($check_fpft_result);
                        if (empty($check_fpft_row['fpft_id']) || $check_fpft_row['fpft_id'] == NULL) {
                            // Update fpft_body table with the new fpft_id
                            $update_fpft_body_query = "UPDATE fpft_body 
                                                            SET fpft_id = '$new_fpft_id' 
                                                            WHERE fpft_header_id = '$header'";

                            if (mysqli_query($con, $update_fpft_body_query)) {
                                $response['update_fpft_body_status'] = 'success';
                            } else {
                                $response['update_fpft_body_status'] = 'error';
                                $response['error'] = 'Error updating fpft_body: ' . mysqli_error($con);
                            }
                        } else {
                            $response['update_fpft_body_status'] = 'skipped';
                            $response['message'] = 'Data send successfully! To update components, proceed to "UPDATE FPFT" tab.';

                            // Insert into fpft_body with the new fpft_header_id (header_id)
                            $sql_select_categories = "SELECT * FROM fpft_body WHERE fpft_id='$fpft_id'";
                            $res_categories = $con->query($sql_select_categories);
                            while ($row = $res_categories->fetch_assoc()) {
                                $category_id = $row['category_id'];
                                $description = $row['description'];
                                $qty = $row['qty'];
                                $uom = $row['uom'];
                                $remarks = $row['remarks'];
                                $row_number = $row['row_number'];

                                $sql_insert_body = "INSERT INTO fpft_body (item_id, category_id, description, qty, uom, remarks, row_number, fpft_header_id, fpft_id)
                                               VALUES ('$itm_id', '$category_id', '$description', '$qty', '$uom', '$remarks', '$row_number', '$header', '$new_fpft_id')";
                                if (!$con->query($sql_insert_body)) {
                                    echo json_encode(["success" => false, "message" => "Error inserting category row into fpft_body: " . $con->error]);
                                    exit;
                                }
                            }
                        }
                    } else {
                        $response['error'] = 'Error checking fpft_id in fpft_body: ' . mysqli_error($con);
                    }

                } else {
                    $response['insert_status'] = 'error';
                    $response['error'] = 'Error inserting record into fpft table: ' . mysqli_error($con);
                }
            }
        } else {
            $response['error'] = 'Error fetching qty_completed: ' . mysqli_error($con);
        }
    } else {
        // Control number does not exist
        $response['error'] = 'Control number does not exist in fpft_header.';
    }
} else {
    $response['error'] = 'Unauthorized access.';
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>