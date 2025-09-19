<?php
require '../connection/connection.php';

$so_number = $_GET['so_number'];
$item_number = $_GET['item_number'];
$query = "SELECT bom_qty, unit_of_pcs, panel_name FROM item_bom_header 
          WHERE so_number = ? AND item_number = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("ss", $so_number, $item_number);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode($row);
} else {
    echo json_encode([]);
}
?>