<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['so_number']) && isset($_POST['item_number'])) {
        $so_number = mysqli_real_escape_string($con, $_POST['so_number']);
        $item_number = mysqli_real_escape_string($con, $_POST['item_number']);

        $response = [];
        $query = "
            SELECT 
                so.so_number, 
                item.item_number, 
                CASE 
                    WHEN u.department = 'spro' THEN CONCAT('S-', iph.fpft_number)
                    WHEN u.department = 'gpro' THEN CONCAT('G-', iph.fpft_number)
                    ELSE iph.fpft_number
                END AS fpft_number1, 
                iph.fpft_number,
                iph.qty_completed, 
                item.qty AS overall_qty,
                   u.user_id, u.fullname AS prepared_by, iph.date_prepared, iph.id, iph.qa_status,
                   CASE iph.isEnclOnly
					WHEN 0 THEN 'Enclosure Only'
					WHEN 1 THEN 'Elements Only'
					WHEN 2 THEN 'Enclosure with Elements'
					END as enclosure_type
            FROM so_number AS so
            LEFT JOIN item ON so.so_number = item.so_number    
            LEFT JOIN item_part_header AS iph ON item.item_id = iph.item_id
            LEFT JOIN user AS u ON iph.prepared_by = u.user_id
            WHERE is_fpft_created = 'yes' AND qa_status IN ('pending', 'returned' )
            AND so.so_number = '$so_number' AND item.item_number = '$item_number'
            ORDER BY iph.id DESC;
        ";

        $result = mysqli_query($con, $query);

        if ($result) {
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $response[] = [
                        'id' => $row['id'],
                        'so_number' => $row['so_number'],
                        'item_number' => $row['item_number'],
                        'fpft_number' => $row['fpft_number'],
                        'overall_qty' => $row['overall_qty'],
                        'qty_completed' => $row['qty_completed'],
                        'prepared_by' => $row['prepared_by'],
                        'date_prepared' => $row['date_prepared'],
                        'qa_status' => $row['qa_status'],
                        'enclosure_type' => $row['enclosure_type'],
                        'fpft_number1' => $row['fpft_number1']

                    ];
                }
            } else {
                $response[] = ['message' => 'No data found'];
            }
        } else {
            $response[] = ['message' => 'Query error: ' . mysqli_error($con)];
        }

        echo json_encode($response);
    } else {
        echo json_encode(['message' => 'Missing parameters']);
    }
}

?>