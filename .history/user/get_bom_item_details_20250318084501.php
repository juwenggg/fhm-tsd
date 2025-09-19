<?php
require '../connection/connection.php';

$so_number = $_GET['so_number'] ?? '';
$item_number = $_GET['item_number'] ?? '';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $stmt = $pdo->prepare("SELECT bom_qty, unit_of_pcs, panel_name FROM item_bom_header WHERE so_number = ? AND item_number = ?");
    $stmt->execute([$so_number, $item_number]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}