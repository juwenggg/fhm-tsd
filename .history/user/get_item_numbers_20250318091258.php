<?php
// get_item_numbers.php
require '../connection/connection.php';

header('Content-Type: application/json');
session_start();

if($_SESSION['department'] == "tsd") {
    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $so_number = $_POST['so_number'] ?? '';
        
        if (empty($so_number) || $so_number === 'Select Sales Order') {
            throw new Exception('Please select a valid Sales Order number.');
        }
        
        // Query to fetch item numbers for the selected SO
        $stmt = $pdo->prepare("
            SELECT DISTINCT item_number FROM item_bom_header 
            WHERE so_number = ? 
            ORDER BY item_number ASC
        ");
        
        $stmt->execute([$so_number]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true, 
            'item_numbers' => $items
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false, 
            'message' => $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Unauthorized access.'
    ]);
}
?>