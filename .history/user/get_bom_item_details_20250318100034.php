<?php
require '../connection/connection.php';

session_start();
if($_SESSION['department']=="tsd"){
    $userId = $_SESSION['id'];
    
    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $so_number = $_GET['so_number'] ?? '';
        $item_number = $_GET['item_number'] ?? '';

        $query = "SELECT bom_qty, unit_of_pcs, panel_name FROM item_bom_header 
                WHERE so_number = ? AND item_number = ?";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$so_number, $item_number]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($row ?: []); // Return an empty array if no results found
    } catch (Exception $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
}
?>
