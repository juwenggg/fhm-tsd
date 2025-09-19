<?php
session_start();
include("../../../connection/connection.php");

// Check if the request is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the data from the POST request
    $reportTo = $_POST['report_to'];
    $items = json_decode($_POST['items'], true);

    // Initialize response array
    $response = array(
        'success' => true,
        'message' => '',
        'updated' => 0,
        'status_updated' => 0, // New counter for status updates
        'debug' => [] // Add debug info
    );

    // Start a transaction
    mysqli_begin_transaction($con);

    try {
        $totalUpdated = 0;
        $statusUpdated = 0;

        // Loop through each selected item
        foreach ($items as $item) {
            $soNumber = mysqli_real_escape_string($con, $item['so_number']);
            $itemNumber = mysqli_real_escape_string($con, $item['item_number']);
            $fpftNumber = mysqli_real_escape_string($con, $item['fpft_number']);
            $type = mysqli_real_escape_string($con, $item['type']);

            // Debug info for current item
            $debugItem = [
                'so_number' => $soNumber,
                'item_number' => $itemNumber,
                'fpft_number' => $fpftNumber,
                'type' => $type,
                'qa_header_ids' => []
            ];

            // First, check if we can find the qa_header_ids for this item
            if ($type === 'missing') {
                $checkQuery = "
                    SELECT qa_header_id 
                    FROM missing_materials mm
                    JOIN item ON mm.item_id = item.item_id
                    JOIN item_part_header ON item.item_id = item_part_header.item_id
                    WHERE item.item_number = '$itemNumber'
                    AND item_part_header.fpft_number = '$fpftNumber'
                ";
            } else if ($type === 'lacking') {
                $checkQuery = "
                    SELECT qa_header_id 
                    FROM qa_body qb
                    JOIN item ON qb.item_id = item.item_id
                    JOIN item_part_header ON item.item_id = item_part_header.item_id
                    WHERE item.item_number = '$itemNumber'
                    AND item_part_header.fpft_number = '$fpftNumber'
                ";
            }

            // Execute check query
            $checkResult = mysqli_query($con, $checkQuery);
            
            if ($checkResult) {
                // Get all qa_header_ids
                while ($row = mysqli_fetch_assoc($checkResult)) {
                    $debugItem['qa_header_ids'][] = $row['qa_header_id'];
                }
                
                // Now check if any of these qa_header_ids match the so_number
                if (!empty($debugItem['qa_header_ids'])) {
                    $headerIds = implode(',', $debugItem['qa_header_ids']);
                    
                    $checkSoQuery = "
                        SELECT id, so_number, report_to
                        FROM qa_header
                        WHERE id IN ($headerIds)
                        AND so_number = '$soNumber'
                    ";
                    
                    $checkSoResult = mysqli_query($con, $checkSoQuery);
                    
                    if ($checkSoResult) {
                        $soMatches = [];
                        while ($row = mysqli_fetch_assoc($checkSoResult)) {
                            $soMatches[] = $row;
                        }
                        $debugItem['so_matches'] = $soMatches;
                    } else {
                        $debugItem['so_error'] = mysqli_error($con);
                    }
                }
            } else {
                $debugItem['error'] = mysqli_error($con);
            }

            // Add this item to debug info
            $response['debug'][] = $debugItem;

            if ($type === 'missing') {
                // Update the report_to field in qa_header table for missing items
                $query = "
                    UPDATE qa_header 
                    SET report_to = '$reportTo' 
                    WHERE so_number = '$soNumber' 
                    AND id IN (
                        SELECT qa_header_id 
                        FROM missing_materials mm
                        JOIN item ON mm.item_id = item.item_id
                        JOIN item_part_header ON item.item_id = item_part_header.item_id
                        WHERE item.item_number = '$itemNumber'
                        AND item_part_header.fpft_number = '$fpftNumber'
                    )
                ";
            } else if ($type === 'lacking') {
                // Update the report_to field in qa_header table for lacking items
                $query = "
                    UPDATE qa_header 
                    SET report_to = '$reportTo' 
                    WHERE so_number = '$soNumber' 
                    AND id IN (
                        SELECT qa_header_id 
                        FROM qa_body qb
                        JOIN item ON qb.item_id = item.item_id
                        JOIN item_part_header ON item.item_id = item_part_header.item_id
                        WHERE item.item_number = '$itemNumber'
                        AND item_part_header.fpft_number = '$fpftNumber'
                    )
                ";
            }

            // Add final query to debug
            $debugItem['update_query'] = $query;
            $response['debug'][count($response['debug']) - 1] = $debugItem;

            $result = mysqli_query($con, $query);

            if (!$result) {
                throw new Exception("Error updating record: " . mysqli_error($con));
            }

            $affected = mysqli_affected_rows($con);
            $totalUpdated += $affected;
            
            // Add affected rows to debug
            $response['debug'][count($response['debug']) - 1]['affected_rows'] = $affected;

            // Implement the requested feature: If report_to is 'mfg', update qa_status to 'pending'
            if ($reportTo === 'mfg' && $affected > 0) {
                // Update qa_status to 'pending' in item_part_header table
                $statusQuery = "
                    UPDATE item_part_header 
                    SET qa_status = 'returned' 
                    WHERE item_id = (
                        SELECT item_id 
                        FROM item 
                        WHERE item_number = '$itemNumber'
                        AND so_number = '$soNumber'
                    )
                    AND fpft_number = '$fpftNumber'
                ";

                // Add status update query to debug
                $debugItem['status_update_query'] = $statusQuery;
                $response['debug'][count($response['debug']) - 1] = $debugItem;

                $statusResult = mysqli_query($con, $statusQuery);

                if (!$statusResult) {
                    throw new Exception("Error updating status: " . mysqli_error($con));
                }

                $statusAffected = mysqli_affected_rows($con);
                $statusUpdated += $statusAffected;
                
                // Add status affected rows to debug
                $response['debug'][count($response['debug']) - 1]['status_affected_rows'] = $statusAffected;
            }
        }

        // Add total updated count to response
        $response['updated'] = $totalUpdated;
        $response['status_updated'] = $statusUpdated;

        // Check if any records were actually updated
        if ($totalUpdated == 0) {
            // No error occurred, but no records were updated
            $response['message'] = "No records were updated. The items may have already been reported.";
        } else {
            if ($reportTo === 'mfg' && $statusUpdated > 0) {
                $response['message'] = "Records updated successfully. Status set to 'pending' for $statusUpdated items.";
            } else {
                $response['message'] = "Records updated successfully.";
            }
        }

        // Commit the transaction
        mysqli_commit($con);

    } catch (Exception $e) {
        // Roll back the transaction in case of error
        mysqli_rollback($con);

        $response['success'] = false;
        $response['message'] = $e->getMessage();
    }

    // Return the response as JSON
    echo json_encode($response);

} else {
    // Return error if not a POST request
    echo json_encode(array(
        'success' => false,
        'message' => 'Invalid request method'
    ));
}
?>