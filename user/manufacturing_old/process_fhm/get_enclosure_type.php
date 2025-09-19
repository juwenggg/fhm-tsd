<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

if(isset($_POST['iph_id']) && !empty($_POST['iph_id'])) {
    $iph_id = mysqli_real_escape_string($con, $_POST['iph_id']);
    
    $query = "SELECT 
                CASE isEnclOnly
                    WHEN 0 THEN 'Enclosure Only'
                    WHEN 1 THEN 'Elements Only'
                    WHEN 2 THEN 'Enclosure and Elements'
                END as enclosure_type
              FROM item_part_header
              WHERE id = '$iph_id'";
    
    $result = mysqli_query($con, $query);
    
    if($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo json_encode(['enclosure_type' => $row['enclosure_type']]);
    } else {
        echo json_encode(['error' => 'No data found']);
    }
} else {
    echo json_encode(['error' => 'Invalid IPH ID']);
}
?>