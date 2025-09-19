<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['so_number'])) {
    $so_number = $_GET['so_number'];
    
    // Get the user's department from the session
    $user_department = $_SESSION['department']; // Assuming department is stored in session

    $response = [];
    
    // Modified query with all the filters from the first script
    $query = "
        SELECT 
            item.item_number, 
            item.qty
        FROM item
        LEFT JOIN approved_item ai ON item.item_number = ai.item_number
        LEFT JOIN item_part_header iph ON item.item_id = iph.item_id
        WHERE 
            item.so_number = ?
            AND item.is_dp_received = 'yes'
            AND item.is_bocUpload = 'yes'
        GROUP BY 
            item.item_number, 
            item.qty
        ORDER BY 
            CAST(item.item_number AS UNSIGNED) ASC
    ";


    // AND ai.process IN ('mfg', 'cad')
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $so_number);
    
    if (!$stmt->execute()) {
        // Log error for debugging
        error_log("SQL Error: " . $stmt->error);
        echo json_encode(array('error' => 'Database query failed'));
        exit;
    }
    
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $response[] = [
                'item_number' => $row['item_number'],
                'qty' => $row['qty']
            ];
        }
    }
    
    echo json_encode($response);
}
?>