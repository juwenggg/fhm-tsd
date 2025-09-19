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

    // Check if the control number exists in item_part_header
    $check_query = "SELECT * FROM item_part_header WHERE fpft_number = '$ctrl_num'";
    $check_result = mysqli_query($con, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        // Get the existing fpft_remaining value for the given fpft_id
        $remaining_query = "SELECT fpft_remaining FROM fpft WHERE fpft_id = '$fpft_id'";
        $remaining_result = mysqli_query($con, $remaining_query);

        $remaining_qty = 0; // Default to 0 if no remaining value exists
        if ($remaining_result && mysqli_num_rows($remaining_result) > 0) {
            $remaining_row = mysqli_fetch_assoc($remaining_result);
            $remaining_qty = (float) $remaining_row['fpft_remaining'];
        }

        // Get the qty_completed from item_part_header for the control number
        $qty_query = "SELECT qty_completed FROM item_part_header WHERE fpft_number = '$ctrl_num'";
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
                $insert_query = "INSERT INTO fpft (fpft_actual, ctrl_num, pic, item_number, so_number) 
                                 VALUES ('$partial', '$ctrl_num', '$user_id', '$itm', '$so')";

                if (mysqli_query($con, $insert_query)) {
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

                    // Update item_part_header table based on the remaining quantity
                    if ($remaining_qty > 0) {
                        $qa_status = 'for testing';
                    } else {
                        $qa_status = 'completed';
                    }

                    $update_query = "UPDATE item_part_header 
                 SET qa_status = '$qa_status' 
                 WHERE fpft_number = '$ctrl_num'";

                    if (mysqli_query($con, $update_query)) {
                        $response['update_status'] = 'success';
                        $response['qa_status'] = $qa_status; // Include qa_status in the response
                    } else {
                        $response['update_status'] = 'error';
                        $response['error'] = 'Error updating item_part_header: ' . mysqli_error($con);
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
        $response['error'] = 'Control number does not exist in item_part_header.';
    }
} else {
    $response['error'] = 'Unauthorized access.';
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>