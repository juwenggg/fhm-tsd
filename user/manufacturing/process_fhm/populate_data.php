<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['so_number']) && isset($_POST['item_number'])) {
        $so_number = $_POST['so_number'];
        $item_number = $_POST['item_number'];  // Get the item_number sent from the client
        $hed_id = $_POST['hed_id'];

        // Prepare the SQL query to get the necessary data
        $query = "
            SELECT 
                so.so_number, 
                so.prject_name, 
                so.cust_name, 
                item.item_number,
                fpft_header.fpft_number,
                fpft_header.enc_type,
                fpft_header.remarks,
                fpft_header.qty_completed,
                SUM(CASE WHEN fpft_header.isEnclOnly != 0 THEN fpft_header.qty_completed ELSE 0 END) AS total_qty_completed,
                item.qty,
                item.qty - (SELECT SUM(CASE WHEN fpft_header.isEnclOnly != 0 THEN fpft_header.qty_completed ELSE 0 END) FROM fpft_header WHERE fpft_header.item_id = item.item_id) AS remaining_qty,
                COUNT(DISTINCT fpft_header.id) AS total_fpft,
                fpft_header.isEnclOnly,
                qa_header.gen_remarks
            FROM 
                so_number AS so
            LEFT JOIN 
                item ON so.so_number = item.so_number
            LEFT JOIN 
                fpft_header ON item.item_id = fpft_header.item_id
            LEFT JOIN
                qa_header ON fpft_header.id = qa_header.fpft_id
            WHERE 
                so.so_number = '$so_number' AND item.item_number = '$item_number' AND fpft_header.id = '$hed_id'
            GROUP BY 
                item.item_id
        ";

        // Execute the query
        $result = mysqli_query($con, $query);

        if ($result && $row = mysqli_fetch_assoc($result)) {
            // Send back the data as JSON
            $total_qty_completed = $row['total_qty_completed'];
            $qty = $row['qty'];
            $remaining_qty = $qty - $total_qty_completed;

            echo json_encode([
                'success' => true,
                'so_number' => $row['so_number'],
                'project_name' => $row['prject_name'],
                'cust_name' => $row['cust_name'],
                'item_number' => $row['item_number'],
                'fpft_number' => $row['fpft_number'],
                'enc_type' => $row['enc_type'],
                'remarks' => $row['remarks'],
                'qty_completed'=> $row['qty_completed'],
                'total_qty_completed' => $total_qty_completed,
                'remaining_qty' => $row['remaining_qty'],
                'total_fpft' => $row['total_fpft'],
                'isEnclOnly' => $row['isEnclOnly'],
                'gen_remarks' => $row['gen_remarks']

            ]);
        } else {
            // No records found for the given so_number and item_number
            echo json_encode(['success' => false]);
        }
    }
}
?>

