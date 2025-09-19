<?php
require '../connection/connection.php';

$so_number = $_GET['so_number'] ?? '';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $stmt = $pdo->prepare("SELECT DISTINCT item_number FROM item_bom_header WHERE so_number = ?");
    $stmt->execute([$so_number]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}