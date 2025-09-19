<?php
session_start();
include("../../../connection/connection.php");

// Get the SO number from the POST request
$so_number = isset($_POST['so_number']) ? stripslashes($_POST['so_number']) : '';
$so_number = mysqli_real_escape_string($con, $so_number);


// SQL query to fetch item details with complex conditions
$sql = "
        SELECT 
    item.item_id,
    item.item_number, 
    item.qty, 
    SUM(CASE WHEN iph.isEnclOnly != 0 THEN iph.qty_completed ELSE 0 END) AS total_qty_completed,
    item.qty - (SELECT COALESCE(SUM(CASE WHEN iph.isEnclOnly != 0 THEN iph.qty_completed ELSE 0 END), 0) 
        FROM item_part_header iph WHERE iph.item_id = item.item_id) AS remaining_qty
FROM item
LEFT JOIN approved_item ai ON item.item_number = ai.item_number
LEFT JOIN item_part_header iph ON item.item_id = iph.item_id
INNER JOIN qa_header qh ON item.item_id = qh.item_id
WHERE 
    item.so_number = '$so_number' 
    AND item.is_dp_received = 'yes'
    AND (
        (ai.process = 'mfg' AND ai.isUploaded = 'no')
        OR  
        (ai.process = 'cad' AND ai.isUploaded = 'yes')
    )
    AND qh.status = 'FOR_CHECKING'
GROUP BY 
    item.item_id,
    item.item_number, 
    item.qty
ORDER BY 
    CAST(item.item_number AS UNSIGNED) ASC
    ";

$result = mysqli_query($con, $sql);
$data = array();

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Include additional data in the response
        $data[] = array(
            'item_select' => $row['item_number'],
            'qty' => $row['qty'],
            'total_qty_completed' => $row['total_qty_completed'],
            'remaining_qty' => $row['remaining_qty']
        );
    }
}

// Return the data as a JSON response
echo json_encode($data);
?>