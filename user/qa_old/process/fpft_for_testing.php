<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");
$response = []; // Initialize response array

if (isset($_SESSION['username']) && $_SESSION['department'] == "qa") {
    $user_id = $_SESSION['id'];
    $datetime = date('Y-m-d H:i:s');

    // Decode the selected items
    $selectedItems = json_decode($_POST['selectedItems'], true);
    $encl_move = $_POST['encl_move'];
    $gen_move = $_POST['gen_move'];
    $partial_quantity = $_POST['partial_quantity'];

    try {
        // Start transaction
        mysqli_begin_transaction($con);

        $processedItems = [];
        $errorItems = [];
        $duplicatesRemoved = 0;

        foreach ($selectedItems as $item) {
            $so = $item['sonum'];
            $itm = $item['itm'];
            $ctrl_num = $item['ctrl_num'];
            $header_id = $item['header_id'];
            $fpft_id = $item['fpft_id'];

            // Prepare statement to check control number
            $stmt_check = mysqli_prepare($con, "SELECT id FROM item_part_header WHERE fpft_number = ?");
            mysqli_stmt_bind_param($stmt_check, "s", $ctrl_num);
            mysqli_stmt_execute($stmt_check);
            $result_check = mysqli_stmt_get_result($stmt_check);

            // Prepare statement to get item_id from item table
            $stmt_item = mysqli_prepare($con, "SELECT item_id FROM item WHERE so_number = ? AND item_number = ?");
            mysqli_stmt_bind_param($stmt_item, "ss", $so, $itm);
            mysqli_stmt_execute($stmt_item);
            $result_item = mysqli_stmt_get_result($stmt_item);
            $row_item = mysqli_fetch_assoc($result_item);
            $item_id = $row_item['item_id'];
            
            if (mysqli_num_rows($result_check) > 0) {
                // Update qa_status to 'for testing'
                $stmt_update = mysqli_prepare($con, "UPDATE item_part_header SET qa_status = 'for testing' WHERE fpft_number = ?");
                mysqli_stmt_bind_param($stmt_update, "s", $ctrl_num);
                
                if (!mysqli_stmt_execute($stmt_update)) {
                    throw new Exception('Error updating item_part_header for ' . $ctrl_num . ': ' . mysqli_error($con));
                }

                // Check if duplicate entry exists in qa_header
                $stmt_check_duplicate = mysqli_prepare($con, 
                    "SELECT id FROM qa_header WHERE fpft_id = ? AND so_number = ? AND item_id = ?"
                );
                mysqli_stmt_bind_param($stmt_check_duplicate, "isi", $header_id, $so, $item_id);
                mysqli_stmt_execute($stmt_check_duplicate);
                $result_duplicate = mysqli_stmt_get_result($stmt_check_duplicate);
                
                // If duplicate exists, delete it first
                if (mysqli_num_rows($result_duplicate) > 0) {
                    $stmt_delete = mysqli_prepare($con, 
                        "DELETE FROM qa_header WHERE fpft_id = ? AND so_number = ? AND item_id = ?"
                    );
                    mysqli_stmt_bind_param($stmt_delete, "isi", $header_id, $so, $item_id);
                    
                    if (!mysqli_stmt_execute($stmt_delete)) {
                        throw new Exception('Error deleting duplicate entry for ' . $ctrl_num . ': ' . mysqli_error($con));
                    }
                    $duplicatesRemoved++;
                }

                // Prepare statement to insert into qa_header
                $stmt_qa_header = mysqli_prepare($con, 
                    "INSERT INTO qa_header (fpft_id, status, so_number, item_id) 
                     VALUES (?, 'FOR_TESTING', ?, ?)"
                );
                mysqli_stmt_bind_param($stmt_qa_header, "isi", $header_id, $so, $item_id);
                
                if (!mysqli_stmt_execute($stmt_qa_header)) {
                    throw new Exception('Error inserting into qa_header for ' . $ctrl_num . ': ' . mysqli_error($con));
                }

                $processedItems[] = $ctrl_num;
            } else {
                $errorItems[] = $ctrl_num;
            }
        }

        // Commit transaction
        mysqli_commit($con);

        // Prepare response
        if (count($errorItems) > 0) {
            $response['update_status'] = 'partial_success';
            $response['message'] = 'Processed ' . count($processedItems) . ' items. ' . 
                                  ($duplicatesRemoved > 0 ? 'Removed ' . $duplicatesRemoved . ' duplicates. ' : '') .
                                  'Failed to process: ' . implode(', ', $errorItems);
        } else {
            $response['update_status'] = 'success';
            $response['message'] = 'Successfully processed ' . count($processedItems) . ' items. ' .
                                  ($duplicatesRemoved > 0 ? 'Removed ' . $duplicatesRemoved . ' duplicates.' : '');
        }
        $response['processed_items'] = $processedItems;
        $response['error_items'] = $errorItems;
        $response['duplicates_removed'] = $duplicatesRemoved;

    } catch (Exception $e) {
        // Rollback transaction
        mysqli_rollback($con);
        $response['update_status'] = 'error';
        $response['error'] = $e->getMessage();
    }
} else {
    $response['update_status'] = 'error';
    $response['error'] = 'Unauthorized access.';
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>