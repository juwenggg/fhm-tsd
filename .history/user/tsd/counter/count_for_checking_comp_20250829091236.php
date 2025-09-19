<?php
session_start();
include("../../../connection/connection.php");

// if ($_SESSION['department'] == "tsd") {
//     $userId = $_SESSION['id'];
    
//     $count_query = "
//     SELECT 
//         COUNT(DISTINCT bbh.batch) as total_count
//     FROM 
//         boc_batch_history AS bbh
//     LEFT JOIN 
//         item_boc_body ON bbh.boc_body_id = item_boc_body.id
//     LEFT JOIN 
//         item_boc_header ON item_boc_body.header_id = item_boc_header.id
//     WHERE 
//         bbh.status = 0
        
//     ";

//     // AND item_boc_header.assigned_to = $userId
//     $count_result = mysqli_query($con, $count_query);
    
//     if (!$count_result) {
//         // Log error for debugging
//         error_log("MySQL Error: " . mysqli_error($con));
//         echo "0"; // Return 0 if there's an error
//     } else {
//         $count_row = mysqli_fetch_assoc($count_result);
//         echo $count_row['total_count'];
//     }
// } else {
//     echo "0"; // Return 0 if not TSD department
// }

if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$sql_checkSo = "SELECT 
							COUNT(DISTINCT batch) 
						FROM
							boc_batch_history 
						WHERE is_approve = 'no' 
							AND STATUS = 'pending' 
							AND item_type IS NULL ";
		$result = mysqli_query($con,$sql_checkSo);
		$row = mysqli_fetch_row($result);
		echo $row[0];
	}
?>