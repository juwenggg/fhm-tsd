<?php
// fetch_item_numbers.php
require '../connection/connection.php';
header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $so_number = $_POST['so_number'] ?? '';
    
    if (empty($so_number) || $so_number === 'Select Sales Order') {
        throw new Exception('Please select a valid Sales Order number.');
    }
    
    // Modified query to fetch item details from item_bom_header
    $query = "SELECT DISTINCT item_number, bom_qty, unit_of_pcs, panel_name 
              FROM item_bom_header 
              WHERE so_number = :so_number 
              ORDER BY item_number";
              
    $stmt = $pdo->prepare($query);
    $stmt->execute(['so_number' => $so_number]);
    
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'items' => $items]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>