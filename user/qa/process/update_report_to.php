<?php
session_start();
include("../../../connection/connection.php");

// Check if the request is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the data from the POST request
    $reportTo = $_POST['report_to'];
    $items = json_decode($_POST['items'], true);
    $action = isset($_POST['action']) ? $_POST['action'] : 'update';
    $confirmed = isset($_POST['confirmed']) ? $_POST['confirmed'] : false;
    $datetime = date('Y-m-d H:i:s');

    // Initialize response array
    $response = array(
        'success' => true,
        'message' => '',
        'updated' => 0,
        'status_updated' => 0
    );

    // Map the department names to numeric values
    $reportToValue = '';
    if ($reportTo === 'mfg') {
        $reportToValue = '1';
    } elseif ($reportTo === 'tsd') {
        $reportToValue = '2';
    } elseif ($reportTo === 'delivery') {
        $reportToValue = '3';
    } else {
        // If it's already a numeric value or something else, keep it as is
        $reportToValue = $reportTo;
    }

    // Check if this is a request to get FPFT counts
    // Check if this is a request to get FPFT counts
    if ($action === 'check_fpft_counts') {
        $fpftCounts = array();

        // Loop through each selected item
        foreach ($items as $item) {
            $soNumber = mysqli_real_escape_string($con, $item['so_number']);
            $itemNumber = mysqli_real_escape_string($con, $item['item_number']);

            // Query to get all FPFT headers for this SO and item number
            $fpftQuery = "
            SELECT fh.fpft_number
            FROM fpft_header fh
            JOIN item i ON fh.item_id = i.item_id
            WHERE i.so_number = '$soNumber'
            AND i.item_number = '$itemNumber'
            ORDER BY fh.fpft_number
        ";

            $fpftResult = mysqli_query($con, $fpftQuery);

            if (!$fpftResult) {
                $response['success'] = false;
                $response['message'] = "Error fetching FPFT headers: " . mysqli_error($con);
                echo json_encode($response);
                exit;
            }

            $fpftNumbers = array();
            while ($row = mysqli_fetch_assoc($fpftResult)) {
                $fpftNumbers[] = $row['fpft_number'];
            }

            $fpftCount = count($fpftNumbers);

            // Add to the fpftCounts array
            $fpftCounts[] = array(
                'so_number' => $soNumber,
                'item_number' => $itemNumber,
                'fpft_count' => $fpftCount,
                'fpft_numbers' => $fpftNumbers
            );
        }

        // Return the counts
        $response['fpft_counts'] = $fpftCounts;
        echo json_encode($response);
        exit;
    }

    // If this is an update action, proceed with the update
    else if ($action === 'update') {
        // Start a transaction
        mysqli_begin_transaction($con);

        try {
            $totalUpdated = 0;
            $statusUpdated = 0;
            $missingMaterialsUpdated = 0;

            // Loop through each selected item
            foreach ($items as $item) {
                $soNumber = mysqli_real_escape_string($con, $item['so_number']);
                $itemNumber = mysqli_real_escape_string($con, $item['item_number']);
                $fpftNumber = mysqli_real_escape_string($con, $item['fpft_number']);
                $type = mysqli_real_escape_string($con, $item['type']);

                if ($type === 'missing') {
                    // Update the report_to field in qa_header table for missing items
                    $query = "
                        UPDATE qa_header 
                        SET report_to = '$reportToValue', date_reported = '$datetime'
                        WHERE so_number = '$soNumber' 
                        AND id IN (
                            SELECT qa_header_id 
                            FROM missing_materials mm
                            JOIN item ON mm.item_id = item.item_id
                            JOIN fpft_header ON item.item_id = fpft_header.item_id
                            WHERE item.item_number = '$itemNumber'
                            AND fpft_header.fpft_number = '$fpftNumber'
                        )
                    ";

                    // ADDITIONAL UPDATE: Also update report_to in missing_materials table
                    $missingMaterialsQuery = "
                        UPDATE missing_materials 
                        SET report_to = '$reportToValue', date_reported = '$datetime'
                        WHERE qa_header_id IN (
                            SELECT id 
                            FROM qa_header 
                            WHERE fpft_id = (
                                SELECT id 
                                FROM fpft_header 
                                WHERE fpft_number = '$fpftNumber'
                            )
                        )
                        AND item_id = (
                            SELECT item_id 
                            FROM item 
                            WHERE item_number = '$itemNumber'
                            AND so_number = '$soNumber'
                        )
                    ";

                } else if ($type === 'lacking') {
                    // Update the report_to field in qa_header table for lacking items
                    $query = "
                        UPDATE qa_header 
                        SET report_to = '$reportToValue', date_reported = '$datetime'
                        WHERE so_number = '$soNumber' 
                        AND id IN (
                            SELECT qa_header_id 
                            FROM qa_body qb
                            JOIN item ON qb.item_id = item.item_id
                            JOIN fpft_header ON item.item_id = fpft_header.item_id
                            WHERE item.item_number = '$itemNumber'
                            AND fpft_header.fpft_number = '$fpftNumber'
                        )
                    ";
                }

                $result = mysqli_query($con, $query);

                if (!$result) {
                    throw new Exception("Error updating record: " . mysqli_error($con));
                }

                $affected = mysqli_affected_rows($con);
                $totalUpdated += $affected;

                // Execute the additional missing materials update if type is missing
                if ($type === 'missing') {
                    $missingResult = mysqli_query($con, $missingMaterialsQuery);

                    if (!$missingResult) {
                        throw new Exception("Error updating missing materials: " . mysqli_error($con));
                    }

                    $missingAffected = mysqli_affected_rows($con);
                    $missingMaterialsUpdated += $missingAffected;
                }

                // Implement the requested feature: If report_to is 1 (MFG), update qa_status to 'returned'
                // Only do this if the user has confirmed via SweetAlert
                if ($reportToValue === '1' && $affected > 0 && $confirmed) {
                    // Update qa_status to 'returned' in fpft_header table
                    $statusQuery = "
                        UPDATE fpft_header 
                        SET qa_status = 'returned' 
                        WHERE item_id = (
                            SELECT item_id 
                            FROM item 
                            WHERE item_number = '$itemNumber'
                            AND so_number = '$soNumber'
                        )
                    ";

                    $statusResult = mysqli_query($con, $statusQuery);

                    if (!$statusResult) {
                        throw new Exception("Error updating status: " . mysqli_error($con));
                    }

                    $statusAffected = mysqli_affected_rows($con);
                    $statusUpdated += $statusAffected;
                }
            }

            // Add total updated count to response
            $response['updated'] = $totalUpdated;
            $response['status_updated'] = $statusUpdated;
            $response['missing_materials_updated'] = $missingMaterialsUpdated;

            // Check if any records were actually updated
            if ($totalUpdated == 0 && $missingMaterialsUpdated == 0) {
                // No error occurred, but no records were updated
                $response['message'] = "No records were updated. The items may have already been reported.";
            } else {
                $message = "Records updated successfully.";

                if ($missingMaterialsUpdated > 0) {
                    $message .= " Updated $missingMaterialsUpdated missing materials records.";
                }

                if ($reportToValue === '1' && $statusUpdated > 0) {
                    $message .= " Status set to 'returned' for $statusUpdated items.";
                }

                $response['message'] = $message;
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
    }
    // Invalid action
    else {
        echo json_encode(array(
            'success' => false,
            'message' => 'Invalid action specified'
        ));
    }
} else {
    // Return error if not a POST request
    echo json_encode(array(
        'success' => false,
        'message' => 'Invalid request method'
    ));
}
?>