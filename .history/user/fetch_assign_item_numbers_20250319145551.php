<?php
// fetch_assign_item_numbers.php
require '../connection/connection.php';

header('Content-Type: application/json');

if (!isset($_POST['so_number'])) {
    echo json_encode(['success' => false, 'message' => 'SO number is required']);
    exit;
}

$soNumber = $_POST['so_number'];

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Fetch item numbers from item_boc_header
    $stmt = $pdo->prepare("SELECT id, boc_item_no FROM item_boc_header WHERE so_number = :so_number");
    $stmt->execute(['so_number' => $soNumber]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'items' => $items]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>