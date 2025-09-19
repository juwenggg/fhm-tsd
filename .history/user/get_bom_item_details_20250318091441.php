<?php
// get_bom_item_details.php
require '../connection/connection.php';

header('Content-Type: application/json');
session_start();

if($_SESSION['department'] == "tsd") {
    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $so_number = $_POST['so_number'] ?? '';
        $item_number = $_POST['item_number'] ?? '';
        
        if (empty($so_number) || empty($item_number)) {
            throw new Exception('Missing required parameters.');
        }
        
        // Query to fetch details for the selected item
        $stmt = $pdo->prepare("
            SELECT bom_qty, unit_of_pcs, panel_name
            FROM item_bom_header 
            WHERE so_number = ? AND item_number = ?
            LIMIT 1
        ");
        
        $stmt->execute([$so_number, $item_number]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($item) {
            echo json_encode([
                'success' => true, 
                'data' => $item
            ]);
        } else {
            throw new Exception('Item details not found.');
        }
        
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