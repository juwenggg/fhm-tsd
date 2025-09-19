<?php
// get_items_by_so.php
require '../connection/connection.php';

header('Content-Type: application/json');

session_start();
if($_SESSION['department']=="tsd"){
    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $so_number = $_GET['so_number'] ?? '';
        if (empty($so_number) || $so_number === 'Select Sales Order') {
            throw new Exception('Please select a valid Sales Order number.');
        }

        // Query to get items by SO number
        $stmt = $pdo->prepare("
            SELECT item_number, bom_qty, unit_of_pcs, panel_name 
            FROM item_bom_header 
            WHERE so_number = ?
        ");
        $stmt->execute([$so_number]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true, 
            'items' => $items
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false, 
            'message' => $e->getMessage()
        ]);
    }
}
?>