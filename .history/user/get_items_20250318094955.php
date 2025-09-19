<?php
require '../connection/connection.php';

$so_number = $_GET['so_number'];
$query = "SELECT DISTINCT item_number FROM item_bom_header WHERE so_number = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("s", $so_number);
$stmt->execute();
$result = $stmt->get_result();

$items = [];
while ($row = $result->fetch_assoc()) {
    $items[] = $row;
}

echo json_encode(['items' => $items]);
?>