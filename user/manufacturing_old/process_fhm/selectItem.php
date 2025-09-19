<?php
session_start();
include("../../../connection/connection.php");

$so_r = stripslashes($_POST['so_return']);
$so_r = mysqli_real_escape_string($con, $so_r);

// Get the user's department from the session
$user_department = $_SESSION['department']; // Assuming department is stored in session

// Build the WHERE clause based on department
$section_condition = "";
if ($user_department == 'gpro') {
    $section_condition = "item.section = 'G-PRO'";
} elseif ($user_department == 'spro') {
    $section_condition = "item.section = 'S-PRO'";
}

// Modified SQL query with proper section filtering
$sql = "
    SELECT 
    item.item_number, 
    item.qty, 
    SUM(CASE WHEN iph.isEnclOnly != 0 THEN iph.qty_completed ELSE 0 END) AS total_qty_completed,
    item.qty - (SELECT COALESCE(SUM(CASE WHEN iph.isEnclOnly != 0 THEN iph.qty_completed ELSE 0 END), 0) FROM item_part_header iph WHERE iph.item_id = item.item_id) AS remaining_qty
FROM item
LEFT JOIN approved_item ai ON item.item_number = ai.item_number
LEFT JOIN item_part_header iph ON item.item_id = iph.item_id
WHERE 
    item.so_number = '$so_r' 
    AND item.is_dp_received = 'yes'
    AND item.qty > (SELECT COALESCE(SUM(CASE WHEN iph.isEnclOnly != 0 THEN iph.qty_completed ELSE 0 END), 0) FROM item_part_header iph WHERE iph.item_id = item.item_id)
    AND $section_condition
    AND (
        (ai.process = 'mfg' AND ai.isUploaded = 'no')
        OR  
        (ai.process = 'cad' AND ai.isUploaded = 'yes')
    )
GROUP BY 
    item.item_number, 
    item.qty
ORDER BY 
    CAST(item.item_number AS UNSIGNED) ASC
";

// HAVING item.qty > total_qty_completed

$result = mysqli_query($con, $sql);

if (!$result) {
    // Log error for debugging
    error_log("SQL Error: " . mysqli_error($con));
    echo json_encode(array('error' => 'Database query failed'));
    exit;
}

$data = array();
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = array(
            'item_select' => $row['item_number'],
            'qty' => $row['qty'],
            'remaining_qty' => $row['remaining_qty']

        );
    }
}

// Return the data as a JSON response
header('Content-Type: application/json');
echo json_encode($data);
?>