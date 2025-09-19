<?php
session_start();
include("../../../connection/connection.php");
$reportTo = $_POST['reportTo'];
$datetime = date('Y-m-d H:i:s');
$missingItems = json_decode($_POST['missingItems'], true);
$lackingItems = json_decode($_POST['lackingItems'], true);
$response = array(
    'status' => 'success',
    'message' => 'All items updated successfully',
    'fpft_counts' => array()
);
$reportToValue = '';
if ($reportTo == 'tsd') {
    $reportToValue = '2';
} elseif ($reportTo == 'qa') {
    $reportToValue = '4';
} else {
    $reportToValue = $reportTo;
}
mysqli_begin_transaction($con);
try {
    if (!empty($lackingItems)) {
        foreach ($lackingItems as $item) {
            $getItemIdQuery = "SELECT item_id FROM item WHERE so_number = ? AND item_number = ?";
            $stmt = mysqli_prepare($con, $getItemIdQuery);
            mysqli_stmt_bind_param($stmt, "ss", $item['soNumber'], $item['itemNumber']);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);
            $itemId = $row['item_id'];
            $soNumber = mysqli_real_escape_string($con, $item['soNumber']);
            $itemNumber = mysqli_real_escape_string($con, $item['itemNumber']);

            $query = "UPDATE fpft_header fh 
                      JOIN item i ON fh.item_id = i.item_id
                      SET fh.report_to = '$reportToValue', fh.qa_status = 'for checking'
                      WHERE i.so_number = '$soNumber' AND i.item_number = '$itemNumber' AND i.item_id = '$itemId'";

            if (!mysqli_query($con, $query)) {
                throw new Exception("Error updating lacking item: " . mysqli_error($con));
            }

            $updateQaHeaderQuery = "UPDATE qa_header qh 
                                   JOIN fpft_header fh ON qh.fpft_id = fh.id
                                   JOIN item i ON fh.item_id = i.item_id
                                   SET qh.report_to = '$reportToValue'
                                   WHERE i.so_number = '$soNumber' AND i.item_number = '$itemNumber' AND i.item_id = '$itemId'";

            if (!mysqli_query($con, $updateQaHeaderQuery)) {
                throw new Exception("Error updating qa header: " . mysqli_error($con));
            }
        }
    } else {
        $fpftCounts = array();
        foreach ($missingItems as $item) {
            $getItemIdQuery = "SELECT item_id FROM item WHERE so_number = ? AND item_number = ?";
            $stmt = mysqli_prepare($con, $getItemIdQuery);
            mysqli_stmt_bind_param($stmt, "ss", $item['soNumber'], $item['itemNumber']);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);
            $itemId = $row['item_id'];
            $soNumber = mysqli_real_escape_string($con, $item['soNumber']);
            $itemNumber = mysqli_real_escape_string($con, $item['itemNumber']);

            $countQuery = "SELECT COUNT(*) as fpft_count, GROUP_CONCAT(fh.fpft_number) as fpft_numbers
                           FROM fpft_header fh
                           JOIN item i ON fh.item_id = i.item_id
                           WHERE i.so_number = '$soNumber' AND i.item_number = '$itemNumber' AND i.item_id = '$itemId'";
            $countResult = mysqli_query($con, $countQuery);
            $countData = mysqli_fetch_assoc($countResult);

            $fpftCounts[] = array(
                'so_number' => $soNumber,
                'item_number' => $itemNumber,
                'fpft_count' => $countData['fpft_count'],
                'fpft_numbers' => explode(',', $countData['fpft_numbers'])
            );

            $query = "UPDATE fpft_header fh 
                      JOIN item i ON fh.item_id = i.item_id
                      SET fh.report_to = '$reportToValue', fh.date_reported = '$datetime'
                      WHERE i.so_number = '$soNumber' AND i.item_number = '$itemNumber' AND i.item_id = '$itemId'";

            if (!mysqli_query($con, $query)) {
                throw new Exception("Error updating missing item: " . mysqli_error($con));
            }

            $updateMissingMaterialsQuery = "UPDATE missing_materials mm
                                           JOIN qa_header qh ON mm.qa_header_id = qh.id
                                           JOIN fpft_header fh ON qh.fpft_id = fh.id
                                           JOIN item i ON fh.item_id = i.item_id
                                           SET mm.report_to = '$reportToValue', mm.date_reported = '$datetime'
                                           WHERE i.so_number = '$soNumber' AND i.item_number = '$itemNumber' AND i.item_id = '$itemId'";

            if (!mysqli_query($con, $updateMissingMaterialsQuery)) {
                throw new Exception("Error updating missing materials: " . mysqli_error($con));
            }
        }
        $response['fpft_counts'] = $fpftCounts;
    }

    mysqli_commit($con);

} catch (Exception $e) {
    mysqli_rollback($con);
    $response['status'] = 'error';
    $response['message'] = $e->getMessage();
}
echo json_encode($response);
?>